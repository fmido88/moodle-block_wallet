<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

namespace block_wallet;

use enrol_wallet\local\config;
use enrol_wallet\local\wallet\balance_op;

/**
 * Tests of the Wallet Balance block.
 *
 * @package    block_wallet
 * @category   test
 * @copyright  2026 Mohammad Farouk <phun.for.physics@gmail.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \block_wallet
 */
#[\PHPUnit\Framework\Attributes\CoversClass(\block_wallet::class)]
final class content_test extends \advanced_testcase {
    /**
     * The course that holds the block.
     * @var \stdClass
     */
    private \stdClass $course;

    /**
     * Prepare a course page and the wallet settings.
     */
    protected function setUp(): void {
        global $OUTPUT, $PAGE;
        parent::setUp();
        $this->resetAfterTest();

        $this->course = $this->getDataGenerator()->create_course();

        config::make()->currency = 'EGP';
        // Fixed value coupons, the only top up option that needs no payment account.
        config::make()->coupons = '1';

        $PAGE->set_url('/course/view.php', ['id' => $this->course->id]);
        $PAGE->set_course($this->course);
        // The block passes $OUTPUT to the renderables, so it must be a real renderer.
        $OUTPUT = $PAGE->get_renderer('core');
    }

    /**
     * Add a wallet block to the course and load it.
     *
     * @param  string|null    $title The title saved in the instance configuration, null for no configuration.
     * @return \block_wallet
     */
    private function create_block(?string $title = null): \block_wallet {
        $record = ['parentcontextid' => \context_course::instance($this->course->id)->id];

        if ($title !== null) {
            $record['configdata'] = base64_encode(serialize((object)['title' => $title]));
        }

        $instance = $this->getDataGenerator()->create_block('wallet', $record);

        return block_instance_by_id($instance->id);
    }

    /**
     * Create a user who holds only the given capabilities in a context and log in as them.
     *
     * @param  string[]  $capabilities
     * @param  \context  $context
     * @return \stdClass
     */
    private function set_user_with_capabilities(array $capabilities, \context $context): \stdClass {
        $user = $this->getDataGenerator()->create_and_enrol($this->course);
        $roleid = $this->getDataGenerator()->create_role();

        foreach ($capabilities as $capability) {
            assign_capability($capability, CAP_ALLOW, $roleid, \context_system::instance());
        }

        role_assign($roleid, $user->id, $context);
        $this->setUser($user);

        return $user;
    }

    /**
     * A normal user sees their own balance and the top up options.
     */
    public function test_content_for_normal_user(): void {
        $user = $this->getDataGenerator()->create_and_enrol($this->course);
        (new balance_op($user->id))->credit(150);
        $this->setUser($user);

        $html = $this->create_block()->get_content()->text;

        $this->assertStringContainsString(get_string('youhavebalance', 'enrol_wallet'), $html);
        $this->assertStringContainsString('150.00 EGP', $html);
        $this->assertStringContainsString(get_string('transactions', 'enrol_wallet'), $html);
        $this->assertStringContainsString(get_string('topupbycoupon', 'enrol_wallet'), $html);
        $this->assertStringContainsString('name="coupon"', $html);
        // No charging form.
        $this->assertStringNotContainsString('name="userlist"', $html);
    }

    /**
     * Without any enabled way of topping up only the balance is displayed.
     */
    public function test_content_without_topup_options(): void {
        config::make()->coupons = '';
        $this->setUser($this->getDataGenerator()->create_and_enrol($this->course));

        $html = $this->create_block()->get_content()->text;

        $this->assertStringContainsString('0.00 EGP', $html);
        $this->assertStringNotContainsString('name="coupon"', $html);
        $this->assertStringNotContainsString(get_string('topupbycoupon', 'enrol_wallet'), $html);
    }

    /**
     * A user who can credit and debit others gets the charging form instead of the top up options.
     */
    public function test_content_for_charger(): void {
        $this->set_user_with_capabilities(['enrol/wallet:creditdebit'], \context_system::instance());

        $html = $this->create_block()->get_content()->text;

        $this->assertStringContainsString('name="userlist"', $html);
        $this->assertStringContainsString('name="op"', $html);
        $this->assertStringContainsString('name="value"', $html);
        $this->assertStringNotContainsString('name="coupon"', $html);
        // Without the capability to view coupons there are no coupon links.
        $this->assertStringNotContainsString(get_string('coupon_table', 'enrol_wallet'), $html);
    }

    /**
     * The charger gets the coupon links when allowed to view the coupons.
     */
    public function test_coupon_links_for_charger(): void {
        $this->set_user_with_capabilities(
            ['enrol/wallet:creditdebit', 'enrol/wallet:viewcoupon'],
            \context_system::instance()
        );

        $html = $this->create_block()->get_content()->text;

        $this->assertStringContainsString(get_string('coupon_table', 'enrol_wallet'), $html);
        $this->assertStringContainsString(get_string('coupon_usage', 'enrol_wallet'), $html);
        $this->assertStringNotContainsString(get_string('coupon_generation', 'enrol_wallet'), $html);
    }

    /**
     * The charging capability is checked at the site level, a course role is not enough.
     */
    public function test_course_level_capability_gives_no_charger_form(): void {
        $this->set_user_with_capabilities(['enrol/wallet:creditdebit'], \context_course::instance($this->course->id));

        $html = $this->create_block()->get_content()->text;

        $this->assertStringNotContainsString('name="userlist"', $html);
        $this->assertStringContainsString('name="coupon"', $html);
    }

    /**
     * Guests get no content.
     */
    public function test_no_content_for_guest(): void {
        $this->setGuestUser();
        $this->assertNull($this->create_block()->get_content());
    }

    /**
     * Visitors who are not logged in get no content.
     */
    public function test_no_content_when_not_logged_in(): void {
        $this->setUser(null);
        $this->assertNull($this->create_block()->get_content());
    }

    /**
     * The title comes from the instance configuration, with the plugin name as a fallback.
     */
    public function test_title(): void {
        $pluginname = get_string('pluginname', 'block_wallet');

        $this->assertSame($pluginname, $this->create_block()->title);
        $this->assertSame($pluginname, $this->create_block('')->title);
        $this->assertSame('My money', $this->create_block('My money')->title);
    }

    /**
     * More than one wallet block can be added to a page.
     */
    public function test_instance_allow_multiple(): void {
        $this->assertTrue($this->create_block()->instance_allow_multiple());
    }

    /**
     * The capabilities of db/access.php are installed.
     */
    public function test_capabilities_are_defined(): void {
        $expected = [
            'block/wallet:addinstance'   => CONTEXT_BLOCK,
            'block/wallet:view'          => CONTEXT_SYSTEM,
            'block/wallet:myaddinstance' => CONTEXT_BLOCK,
        ];

        foreach ($expected as $name => $contextlevel) {
            $capability = get_capability_info($name);
            $this->assertNotEmpty($capability, $name);
            $this->assertSame('block_wallet', $capability->component);
            $this->assertEquals($contextlevel, $capability->contextlevel, $name);
        }
    }

    /**
     * Managers and editing teachers get the block capabilities, students do not.
     */
    public function test_capabilities_of_roles(): void {
        $context = \context_course::instance($this->course->id);
        $manager = $this->getDataGenerator()->create_and_enrol($this->course, 'manager');
        $teacher = $this->getDataGenerator()->create_and_enrol($this->course, 'editingteacher');
        $student = $this->getDataGenerator()->create_and_enrol($this->course, 'student');

        foreach (['block/wallet:addinstance', 'block/wallet:view', 'block/wallet:myaddinstance'] as $capability) {
            $this->assertTrue(has_capability($capability, $context, $manager), $capability);
            $this->assertTrue(has_capability($capability, $context, $teacher), $capability);
            $this->assertFalse(has_capability($capability, $context, $student), $capability);
        }
    }
}
