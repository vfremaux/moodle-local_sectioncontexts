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

// Abusive PSR12 rule : adds useless spaces in string concatenation.
// phpcs:disable PSR12.Operators.OperatorSpacing.NoSpaceBefore
// phpcs:disable PSR12.Operators.OperatorSpacing.NoSpaceAfter

// This file may be loaded before Moodle is set up.
// phpcs:disable moodle.Files.MoodleInternal.MoodleInternalGlobalState

defined('MOODLE_EARLY_INTERNAL') || defined('MOODLE_INTERNAL') || die();

// EXPER+.
/**
 * Course section context level - one instance for each course section.
 *
 * @package local_sectioncontexts
 * @copyright Valery Fremaux
 * @license http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
define('CONTEXT_COURSE_SECTION', 60);
// EXPER.
