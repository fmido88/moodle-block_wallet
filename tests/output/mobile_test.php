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

namespace block_wallet\output;

use enrol_wallet\local\config;

/**
 * Tests of the wallet block in the Moodle app.
 *
 * @package    block_wallet
 * @category   test
 * @copyright  2026 Mohammad Farouk <phun.for.physics@gmail.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \block_wallet\output\mobile
 */
#[\PHPUnit\Framework\Attributes\CoversClass(\block_wallet\output\mobile::class)]
final class mobile_test extends \advanced_testcase {
    /**
     * The block shows the balance of the current user only, and nothing to guests.
     */
    public function test_mobile_block(): void {
        $this->resetAfterTest();
        config::make()->currency = 'EGP';

        $generator = $this->getDataGenerator();
        $user = $generator->create_user();
        $other = $generator->create_user();
        $wallet = $generator->get_plugin_generator('enrol_wallet');
        $wallet->create_wallet_balance(['userid' => $user->id, 'balance' => 75]);
        $wallet->create_wallet_balance(['userid' => $other->id, 'balance' => 912]);

        $this->setUser($user);
        $html = mobile::mobile_block(['userid' => $other->id])['templates'][0]['html'];
        $this->assertStringContainsString('75.00 EGP', $html);
        $this->assertStringNotContainsString('912', $html);
        $this->assertStringContainsString('method="mobile_wallet"', $html);

        $this->setGuestUser();
        $this->assertSame('', mobile::mobile_block()['templates'][0]['html']);
    }
}
