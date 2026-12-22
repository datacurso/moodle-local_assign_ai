@local @local_assign_ai @local_assign_ai_skipped @javascript
Feature: Attached files the AI could not read
  In order not to grade work the AI has not fully read
  As a teacher
  I need to be told which files were left out before the grade is saved

  Background:
    Given the following "courses" exist:
      | fullname | shortname | category |
      | Course 1 | C1        | 0        |
    And the following "activities" exist:
      | activity | course | name        | idnumber | assignfeedback_comments_enabled | assignsubmission_file_enabled | assignsubmission_file_maxfiles | assignsubmission_file_maxsizebytes |
      | assign   | C1     | Test assign | assign1  | 1                               | 1                             | 5                              | 1000000                            |
    And the following "users" exist:
      | username | firstname | lastname | email                |
      | teacher1 | Teacher   | One      | teacher1@example.com |
      | student1 | Student   | One      | student1@example.com |
      | student2 | Student   | Two      | student2@example.com |
    And the following "course enrolments" exist:
      | user     | course | role           |
      | teacher1 | C1     | editingteacher |
      | student1 | C1     | student        |
      | student2 | C1     | student        |
    And the AI services of local_assign_ai are unreachable

  Scenario: The details window names the file before the review is approved
    Given the following "local_assign_ai > pending records" exist:
      | assign  | user     | status  |
      | assign1 | student1 | initial |
    And the AI review of "student1" in "assign1" did not read the file "plan &lt;b&gt;v2.xlsx"
    And I am on the "assign1" "local_assign_ai > review" page logged in as "teacher1"
    When I click on "View details" "button" in the "Student One" "table_row"
    Then I should see "The AI could not read these files and did not consider them: plan &lt;b&gt;v2.xlsx. Review them yourself before grading." in the ".modal-dialog" "css_element"
    And "Save and Approve" "button" should exist in the ".modal-dialog" "css_element"

  Scenario: Approve all leaves the review with an unread file pending and says so
    Given the following "local_assign_ai > pending records" exist:
      | assign  | user     | status  | grade | message                |
      | assign1 | student1 | pending | 85    | Great analysis.        |
      | assign1 | student2 | initial |       |                        |
    And the AI review of "student2" in "assign1" did not read the file "data.xlsx"
    And I am on the "assign1" "local_assign_ai > review" page logged in as "teacher1"
    When I click on "Approve all" "button"
    And I click on "Continue" "button" in the "Confirm" "dialogue"
    Then I should see "1 review(s) were not approved because the AI could not read some attached files."
    And I should see "data.xlsx" in the "Student Two" "table_row"
    And the AI review of "student1" in "assign1" should have status "approve"
    And the AI review of "student2" in "assign1" should have status "pending"

  Scenario: The grading page shows the notice with the injected suggestion
    Given the following "local_assign_ai > pending records" exist:
      | assign  | user     | status  |
      | assign1 | student2 | initial |
    And the AI review of "student2" in "assign1" did not read the file "data.xlsx"
    When I am on the "assign1 > student2" "local_assign_ai > grader" page logged in as "teacher1"
    Then I should see "The AI could not read these files and did not consider them: data.xlsx. Review them yourself before grading."
    And the field "Grade out of 100" matches value "70"

  Scenario: A review that finishes while the page is open shows the notice without reloading
    Given the following "local_assign_ai > pending records" exist:
      | assign  | user     | status     |
      | assign1 | student1 | processing |
    And I am on the "assign1" "local_assign_ai > review" page logged in as "teacher1"
    And I should see "Processing" in the "Student One" "table_row"
    And I should not see "The AI could not read these files"
    When the AI review of "student1" in "assign1" finishes without reading the file "data.xlsx"
    Then I should see "The AI could not read these files and did not consider them: data.xlsx." in the "Student One" "table_row"
