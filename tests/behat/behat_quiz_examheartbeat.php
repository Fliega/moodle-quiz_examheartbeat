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

// NOTE: no MOODLE_INTERNAL test here, this file may be required by behat before including /config.php.

require_once(__DIR__ . '/../../../../../../lib/behat/behat_base.php');

/**
 * Behat pages for the Exam Heartbeat entry in the quiz Results menu.
 *
 * @package    quiz_examheartbeat
 * @category   test
 * @author     Fliega (https://github.com/Fliega)
 * @copyright  2026 Fliega
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class behat_quiz_examheartbeat extends behat_base {
    /**
     * Converts a page name into a URL, for "I am on the "Final exam" "quiz_examheartbeat > Report" page".
     *
     * @param string $type The page: Report, as opened from the Results menu.
     * @param string $identifier The name of the quiz.
     * @return moodle_url
     */
    protected function resolve_page_instance_url(string $type, string $identifier): moodle_url {
        global $DB;

        if (strtolower($type) !== 'report') {
            throw new Exception("Unrecognised page type '{$type}'.");
        }

        $quiz = $DB->get_record('quiz', ['name' => $identifier], 'id', MUST_EXIST);
        return new moodle_url('/mod/quiz/report.php', ['q' => $quiz->id, 'mode' => 'examheartbeat']);
    }
}
