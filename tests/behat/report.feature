@mod @mod_quiz @quiz @quiz_examheartbeat
Feature: Open Exam Heartbeat from the quiz results
  In order to watch an exam
  As a teacher
  I need to get from the Results menu of a quiz to the exam dashboard

  Scenario: A teacher finds Exam Heartbeat in the Results menu and opens it
    Given the following "users" exist:
      | username | firstname | lastname |
      | teacher1 | Terry     | Teacher  |
    And the following "courses" exist:
      | fullname | shortname |
      | Biology  | BIO       |
    And the following "course enrolments" exist:
      | user     | course | role           |
      | teacher1 | BIO    | editingteacher |
    And the following "activities" exist:
      | activity | name       | course |
      | quiz     | Final exam | BIO    |
    When I am on the "Final exam" "mod_quiz > Grades report" page logged in as "teacher1"
    Then I should see "Exam Heartbeat"
    And I am on the "Final exam" "quiz_examheartbeat > Report" page
    And "body.ehb-page" "css_element" should exist
    And I should see "Final exam"
