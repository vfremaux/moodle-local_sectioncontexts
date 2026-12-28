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

function init_section_contexts() {
    global $DB;
    static $COURSECTXS = [];

    $sections = $DB->get_records('course_sections', []);
    foreach ($sections as $section) {
        $ctx = new StdClass;
        $ctx->contextlevel = CONTEXT_COURSE_SECTION;
        $ctx->instanceid = $section->id;
        if (!array_key_exists($section->course, $COURSECTXS)) {
            $COURSECTXS[$section->course] = $DB->get_record('context', ['instanceid' => $section->course, 'contextlevel' => CONTEXT_COURSE]);
        }
        $ctx->path = $COURSECTXS[$section->course]->path;
        $ctx->depth = $COURSECTXS[$section->course]->depth + 1;
        $ctx->locked = $COURSECTXS[$section->course]->locked;

        // First record to get ID;
        $ctx->id = $DB->insert_record('context', $ctx);

        $ctx->path .= '/'.$ctx->id;

        $DB->update_record('context', $ctx);
    }
}

function remove_section_contexts() {
    global $DB;

    $sectioncontextids = $DB->get_records_menu('context', ['contextlevel' => CONTEXT_COURSE_SECTION], 'id', 'id,id');
    $DB->delete_records('context', ['contextlevel' => CONTEXT_COURSE_SECTION]);
    if ($sectioncontextids) {
        list($insql, $params) = $DB->get_in_or_equal(array_values($sectioncontextids));
        $select = "contextid $insql";
        $DB->delete_records_select('role_capabilities', $select, $params);
    }
}

function remove_section_contexts_capabilities() {
    global $DB;

    $sectionrelatedcaps = $DB->get_records_menu('capabilities', ['contextlevel' => CONTEXT_COURSE_SECTION], 'id', 'id,name');
    $DB->delete_records('capabilities', ['contextlevel' => CONTEXT_COURSE_SECTION]);
    if ($sectionrelatedcaps) {
        list($insql, $params) = $DB->get_in_or_equal(array_values($sectionrelatedcaps));
        $select = "capability $insql";
        $DB->delete_records_select('role_capabilities', $select, $params);
    }
}