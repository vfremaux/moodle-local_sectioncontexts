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

/**
 * Hooks implementation.
 *
 * @package    local_sectioncontexts
 * @copyright Valery Fremaux
 * @license http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_sectioncontexts\hook\output;

// Abusive PSR12 rule : adds useless spaces in string concatenation.
// phpcs:disable PSR12.Operators.OperatorSpacing.NoSpaceBefore
// phpcs:disable PSR12.Operators.OperatorSpacing.NoSpaceAfter
// phpcs:disable moodle.Commenting.ValidTags.Invalid

defined('MOODLE_INTERNAL') || die();

require_once($CFG->dirroot.'/local/sectioncontexts/accesslib.php');

/**
 * After config class.
 */
class after_config {

    /**
     * Hook does nothing in itself, but ensures the local_sectioncontexts/accesslib.php is loaded
     * in early stages for constant definitions.
     * @SuppressWarnings(PHPMD.UnusedFormalParameter)
     */
    public static function callback(\core\hook\output\after_config $hook): void {
        assert(1);
    }
}
