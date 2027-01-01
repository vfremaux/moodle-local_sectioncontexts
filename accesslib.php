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
// phpcs:disable moodle.Commenting.ValidTags.Invalid

// EXPER+.
/**
 * Course section context level - one instance for each course section.
 *
 * @package local_sectioncontexts
 * @copyright Valery Fremaux
 * @license http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
if (!defined('CONTEXT_COURSE_SECTION')) {
    define('CONTEXT_COURSE_SECTION', 60);
}
// EXPER.

/**
 * Local functions for this module
 *
 * @package    report_trainingsessions
 * @author     Valery Fremaux (valery.fremaux@gmail.com)
 * @version    moodle 2.x
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Course section context class
 *
 * @package   local_sectioncontexts
 * @category  access
 * @copyright Valery Fremaux
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @since     Moodle 2.2
 * @SuppressWarnings(PHPMD.BooleanArgumentFlag)
 */
class context_course_section extends context {
    /** @var object Course. */
    protected $course;

    /** @var mixed Section. */
    protected $section;

    /**
     * Please use context_course::instance($courseid) if you need the instance of context.
     * Alternatively if you know only the context id use context::instance_by_id($contextid)
     *
     * @param stdClass $record
     */
    protected function __construct(stdClass $record) {
        parent::__construct($record);
        if ($record->contextlevel != CONTEXT_COURSE_SECTION) {
            throw new coding_exception('Invalid $record->contextlevel in context_course_section constructor.');
        }
    }

    /**
     * Returns human readable context level name.
     *
     * @static
     * @return string the human readable context level name.
     */
    public static function get_level_name() {
        return get_string('course_section');
    }

    /**
     * Returns human readable context identifier.
     *
     * @param boolean $withprefix whether to prefix the name of the context with Course
     * @param boolean $short whether to use the short name of the thing.
     * @return string the human readable context name.
     * @SuppressWarnings(PHPMD.UnusedFormalParameter)
     */
    public function get_context_name($withprefix = true, $short = false, $escape = true) {

        if (!isset($this->course)) {
            [$section, $course] = $this->internals();
            $this->section = $section;
            $this->course = $course;
        }

        $name = '';
        if ($this->_instanceid == SITEID) {
            $name = get_string('frontpage', 'admin');
        } else {
            if ($withprefix) {
                $name = get_string('section', 'local_sectioncontexts').': ';
            }
            if (!$escape) {
                $name .= format_string($this->course->shortname.'§'.$this->section->name, true, [
                    'context' => $this,
                    'escape' => false,
                ]);
            } else {
                $name .= format_string($this->course->shortname.'§'.$this->section->name, true, ['context' => $this]);
            }
        }
        return $name;
    }

    /**
     * Returns the most relevant URL for this context.
     *
     * @return moodle_url
     */
    public function get_url() {
        if ($this->_instanceid != SITEID) {
            return new moodle_url('/course/view.php', ['id' => $this->course->id, 'section' => $this->_instanceid]);
        }

        return new moodle_url('/');
    }

    /**
     * Returns array of relevant context capability records.
     *
     * @return array
     */
    public function get_capabilities(string $sort = self::DEFAULT_CAPABILITY_SORT) {
        global $DB;

        $sort = 'ORDER BY contextlevel,component,name';   // To group them sensibly for display.

        $params = [];
        $sql = "SELECT *
                  FROM {capabilities}
                 WHERE contextlevel IN (".CONTEXT_COURSE_SECTION.",".CONTEXT_MODULE.",".CONTEXT_BLOCK.")";

        return $DB->get_records_sql($sql.' '.$sort, $params);
    }

    /**
     * Is this context part of any course? If yes return course context.
     *
     * @param bool $strict true means throw exception if not found, false means return false if not found
     * @return context_course context of the enclosing course, null if not found or exception
     * @SuppressWarnings(PHPMD.UnusedFormalParameter)
     */
    public function get_course_context($strict = true) {
        if (!isset($this->course)) {
            [$section, $course] = $this->internals();
            $this->course = $course;
            $this->section = $section;
        }
        return context_course::instance($this->get_course()->id);
    }

    /**
     * Get course.
     * @return mixed
     */
    public function get_course() {
        return $this->course;
    }

    /**
     * Get section.
     * @return mixed
     */
    public function get_section() {
        return $this->section;
    }

    /**
     * Returns course context instance.
     *
     * @static
     * @param int $courseid id from {course} table
     * @param int $strictness
     * @return context_course context instance
     * @SuppressWarnings(PHPMD.UnusedFormalParameter)
     */
    public static function instance($sectionid, $strictness = MUST_EXIST) {
        global $DB;

        if ($context = context::cache_get(CONTEXT_COURSE_SECTION, $sectionid)) {
            return $context;
        }

        [$section, $course] = self::static_internals($sectionid);

        if (!$section) {
            return false;
        }

        if (!$record = $DB->get_record('context', ['contextlevel' => CONTEXT_COURSE_SECTION, 'instanceid' => $sectionid])) {
            $parentcontext = context_course::instance($section->course);
            $record = context::insert_context_record(CONTEXT_COURSE_SECTION, $section->id, $parentcontext->path);
        }

        if ($record) {
            $context = new context_course_section($record);
            $context->section = $section;
            $context->course = $course;
            context::cache_add($context);
            return $context;
        }

        return false;
    }

    /**
     * Internals.
     * @param int $sectionid
     * @return array
     */
    protected function internals($sectionid = 0) {
        global $DB;

        if ($sectionid == 0) {
            $sectionid = $this->instanceid;
        }
        $section = $DB->get_record('course_sections', ['id' => $sectionid], 'id,course,name');
        if (!$section) {
            return [null, null];
        }
        $course = $DB->get_record('course', ['id' => $section->course]);
        return [$section, $course];
    }

    /**
     * Static internals.
     * @param int $sectionid
     * @return array
     */
    protected static function static_internals($sectionid) {
        global $DB;

        $section = $DB->get_record('course_sections', ['id' => $sectionid], 'id,course,name');
        if (!$section) {
            return [null, null];
        }
        $course = $DB->get_record('course', ['id' => $section->course]);
        return [$section, $course];
    }

    /**
     * Create missing context instances at course context level
     * @static
     */
    protected static function create_level_instances() {
        global $DB;

        $sql = "SELECT ".CONTEXT_COURSE_SECTION.", s.id
                  FROM {course_sections} s
                 WHERE NOT EXISTS (SELECT 'x'
                                     FROM {context} cx
                                    WHERE s.id = cx.instanceid AND cx.contextlevel=".CONTEXT_COURSE_SECTION.")";
        $contextdata = $DB->get_recordset_sql($sql);
        foreach ($contextdata as $context) {
            context::insert_context_record(CONTEXT_COURSE_SECTION, $context->id, null);
        }
        $contextdata->close();
    }

    /**
     * Returns sql necessary for purging of stale context instances.
     *
     * @static
     * @return string cleanup SQL
     */
    protected static function get_cleanup_sql() {
        $sql = "
                  SELECT c.*
                    FROM {context} c
         LEFT OUTER JOIN {course_sections} cos ON c.instanceid = cos.id
                   WHERE cos.id IS NULL AND c.contextlevel = ".CONTEXT_COURSE_SECTION."
               ";

        return $sql;
    }

    /**
     * Rebuild context paths and depths at course context level.
     *
     * @static
     * @param bool $force
     */
    protected static function build_paths($force) {
        global $DB;

        if (
            $force || $DB->record_exists_select(
                'context',
                "contextlevel = ".CONTEXT_COURSE_SECTION." AND (depth = 0 OR path IS NULL)"
            )
        ) {
            if ($force) {
                $ctxemptyclause = '';
            } else {
                $ctxemptyclause = "AND (ctx.path IS NULL OR ctx.depth = 0)";
            }

            // Standard course sections.
            $sql = "INSERT INTO {context_temp} (id, path, depth, locked)
                    SELECT ctx.id, ".$DB->sql_concat('pctx.path', "'/'", 'ctx.id').", pctx.depth+1, ctx.locked
                      FROM {context} ctx
                      JOIN {course_sections} s
                        ON (s.id = ctx.instanceid AND ctx.contextlevel = ".CONTEXT_COURSE_SECTION." AND s.course <> 0)
                      JOIN {context} pctx ON (pctx.instanceid = s.course AND pctx.contextlevel = ".CONTEXT_COURSE.")
                     WHERE pctx.path IS NOT NULL AND pctx.depth > 0
                           $ctxemptyclause";
            $trans = $DB->start_delegated_transaction();
            $DB->delete_records('context_temp');
            $DB->execute($sql);
            context::merge_context_temp_table();
            $DB->delete_records('context_temp');
            $trans->allow_commit();
        }
    }
}
