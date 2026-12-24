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

/**
 * The wallet block in the Moodle app.
 *
 * @package    block_wallet
 * @copyright  2026 Mohammad Farouk <phun.for.physics@gmail.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class mobile {
    /**
     * The content of the block: the balance of the current user and a link to the wallet page of the app.
     *
     * @param  array $args arguments from the app
     * @return array
     */
    public static function mobile_block(array $args = []): array {
        global $OUTPUT;

        $html = '';

        if (isloggedin() && !isguestuser()) {
            $data = \enrol_wallet\output\mobile::get_balance_data();
            $html = $OUTPUT->render_from_template('block_wallet/mobile_block', $data);
        }

        return \enrol_wallet\local\utils\mobile::page($html);
    }
}
