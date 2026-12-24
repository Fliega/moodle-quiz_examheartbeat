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

namespace quiz_examheartbeat;

use mod_quiz\local\reports\report_base;
use PHPUnit\Framework\Attributes\CoversClass;

/**
 * Tests for the entry in the quiz Results menu.
 *
 * @package    quiz_examheartbeat
 * @author     Fliega (https://github.com/Fliega)
 * @copyright  2026 Fliega
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[CoversClass(\quiz_examheartbeat_report::class)]
final class report_test extends \advanced_testcase {
    #[\Override]
    public static function setUpBeforeClass(): void {
        global $CFG;

        parent::setUpBeforeClass();
        require_once($CFG->dirroot . '/mod/quiz/report/examheartbeat/report.php');
    }

    /**
     * Creates a quiz and somebody with a role in its course, and logs them in.
     *
     * @param string $role Short name of the role.
     * @return array The quiz, the course module and the course.
     */
    private function create_quiz_as(string $role): array {
        $this->resetAfterTest();
        $course = $this->getDataGenerator()->create_course();
        $quiz = $this->getDataGenerator()->create_module('quiz', ['course' => $course->id]);
        $this->setUser($this->getDataGenerator()->create_and_enrol($course, $role));

        return [$quiz, get_coursemodule_from_instance('quiz', $quiz->id), $course];
    }

    /**
     * The report builds on the class that the quiz expects.
     */
    public function test_base_class(): void {
        $this->assertInstanceOf(report_base::class, new \quiz_examheartbeat_report());
        $this->assertDebuggingNotCalled();
    }

    /**
     * Teachers are sent on to the dashboard.
     */
    public function test_teacher_is_redirected(): void {
        [$quiz, $cm, $course] = $this->create_quiz_as('editingteacher');

        $this->expectExceptionMessage('Unsupported redirect detected');
        (new \quiz_examheartbeat_report())->display($quiz, $cm, $course);
    }

    /**
     * Students have no access.
     */
    public function test_student_has_no_access(): void {
        [$quiz, $cm, $course] = $this->create_quiz_as('student');

        $this->expectException(\required_capability_exception::class);
        (new \quiz_examheartbeat_report())->display($quiz, $cm, $course);
    }
}
