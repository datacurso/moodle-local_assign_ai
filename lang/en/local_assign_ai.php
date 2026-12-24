<?php
// This file is part of Moodle - https://moodle.org/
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
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

/**
 * Plugin strings are defined here.
 *
 * @package     local_assign_ai
 * @category    string
 * @copyright   2025 Datacurso
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['actions'] = 'Actions';
$string['ai_response_language'] = 'AI response language';
$string['ai_response_language_help'] = 'Select the language in which the AI will respond when reviewing this assignment.';
$string['aiconfigheader'] = 'Datacurso Assign AI';
$string['aiprompt'] = 'Give instructions to the AI';
$string['aiprompt_help'] = 'Additional instructions sent to the AI as part of the "prompt" field.';
$string['aistatus'] = 'AI Status';
$string['aistatus_initial_help'] = 'Send the submission to AI to generate a proposal.';
$string['aistatus_initial_short'] = 'Pending AI review';
$string['aistatus_pending_help'] = 'AI proposal ready. Open the details to edit or approve it. If the assignment has its feedback comments disabled, use Grade instead.';
$string['aistatus_pending_short'] = 'Pending approval';
$string['aistatus_processing_help'] = 'AI is currently processing this submission. This may take a while.';
$string['aistatus_queued_help'] = 'This submission has been queued and will start processing soon.';
$string['aistatus_queued_short'] = 'queued';
$string['aistatus_waitinglimit_short'] = 'waiting for limit';
$string['aitaskdone'] = 'AI processing complete. Total submissions processed: {$a}';
$string['aitaskstart'] = 'Processing AI submissions for course: {$a}';
$string['aitaskuserqueued'] = 'Submission queued for user ID {$a->id} ({$a->name})';
$string['aiunavailable'] = 'Assign AI is currently disabled for this course.';
$string['altlogo'] = 'Datacurso logo';
$string['approveall'] = 'Approve all';
$string['approveall_skipped'] = '{$a} review(s) were not approved because the AI could not read some attached files. Open each one, read the files and approve it yourself. If the assignment has its feedback comments disabled, use Grade instead.';
$string['approveall_unredacted'] = '{$a} of the approved review(s) were made without hiding the student\'s name from the AI.';
$string['assign_ai:changestatus'] = 'Change AI approval status';
$string['assign_ai:managetenantsettings'] = 'Manage tenant settings for Assign AI';
$string['assign_ai:review'] = 'Review AI suggestions for assignments';
$string['assign_ai:viewdetails'] = 'View AI feedback details';
$string['attemptnumber'] = 'Attempt';
$string['autograde'] = 'Auto-approve AI feedback';
$string['autograde_help'] = 'When enabled, AI-generated grades and comments are applied automatically to student submissions without requiring manual approval.';
$string['autogradegrader'] = 'Recorded grader for auto approvals';
$string['autogradegrader_help'] = 'Select the user who will be recorded as the grader whenever AI feedback is auto approved. Only users who can grade assignments in this course are listed.';
$string['autogradeheld_body'] = 'The AI grade for the assignment "{$a->assignment}" (student: {$a->student}) was not published. {$a->error}';
$string['autogradeheld_subject'] = 'AI grade waiting for your review: {$a}';
$string['backtocourse'] = 'Back to course';
$string['backtoreview'] = 'Back to AI review';
$string['confirm_approve_all'] = 'Approve every AI proposal currently pending and apply its grades/comments to students. Do you want to continue?';
$string['confirm_cancel_review'] = 'Cancel this AI review? It will return to the pending state so you can retry it.';
$string['confirm_review_all'] = 'Send every submission marked "Pending AI review" to the AI and start processing. This may take a few minutes. Do you want to continue?';
$string['current'] = 'Current';
$string['defaultautograde'] = 'Auto-approve AI feedback by default';
$string['defaultautograde_desc'] = 'Defines the default value for new assignments.';
$string['defaultdelayminutes'] = 'Delay time by default (minutes)';
$string['defaultdelayminutes_desc'] = 'Default wait time used when delayed review is enabled.';
$string['defaultenableai'] = 'Enable AI';
$string['defaultenableai_desc'] = 'Controls global AI availability for assignments. If disabled, AI is paused for all assignments without modifying their stored configuration; when re-enabled, every assignment resumes with its original settings.';
$string['defaultprompt'] = 'Give instructions to the AI by default';
$string['defaultprompt_desc'] = 'This text is used as the default and sent in the "prompt" field. It can be overridden per assignment.';
$string['defaultusedelay'] = 'Use delayed review by default';
$string['defaultusedelay_desc'] = 'Defines whether delayed review is enabled by default in new assignments.';
$string['delayminutes'] = 'Delay time (minutes)';
$string['delayminutes_help'] = 'Number of minutes to wait after the student posts before executing the AI review.';
$string['downloadlog'] = 'Download log';
$string['edited'] = 'Edited';
$string['editgrade'] = 'Edit grade';
$string['editingtenant'] = 'You are editing the global configuration of the tenant: {$a}';
$string['email'] = 'Email';
$string['enableai'] = 'Enable AI';
$string['enableai_global_disabled_notice'] = 'AI activation for this assignment is unavailable because it has been globally disabled by an administrator.';
$string['enableai_help'] = 'If disabled, the rest of the options in this section are hidden for this assignment.';
$string['error_advancedresponsemissing'] = 'The assignment is graded with an advanced method ({$a}) but the AI response contains no data for it. The grade was not applied.';
$string['error_file_too_large'] = 'The file "{$a->file}" ({$a->size} MB) exceeds the maximum size allowed for a single file in AI review ({$a->limit} MB). Ask the student to reduce its size (for example, export the PDF at a lower quality) and submit it again.';
$string['error_generic'] = 'The AI review failed. Check the AI history log for details.';
$string['error_guidemismatch'] = 'The AI response does not match the marking guide of this assignment. The grade was not applied. Unmatched criteria: {$a}';
$string['error_inconsistent_evaluation'] = 'The AI evaluations of this submission were inconsistent; grade it manually.';
$string['error_needsreview_generic'] = 'The AI could not grade this submission; grade it manually.';
$string['error_payload_too_large'] = 'The submitted files ({$a->total} MB) exceed the maximum size allowed for AI review ({$a->limit} MB). Ask the student to reduce their size.';
$string['error_processing_timeout'] = 'Processing timed out without a response; please retry.';
$string['error_rubricmismatch'] = 'The AI response does not match the rubric of this assignment. The grade was not applied. Unmatched criteria: {$a}';
$string['error_service_payload_rejected'] = 'The AI service rejected the submitted files because they are too large. Ask the student to reduce their size (for example, lower the quality of images or PDFs) and submit them again.';
$string['error_student_inactive'] = 'The student is no longer active in this activity (not enrolled, enrolment or account suspended), so the submission was not sent to the AI.';
$string['error_unreadable_file'] = 'The AI could not read the submitted file; grade it manually.';
$string['errordigest_footer'] = 'You receive this message because your address is listed in the Assign AI error notification settings.';
$string['errordigest_group'] = '{$a->course} / {$a->activity} - {$a->kind}: {$a->count} submission(s)';
$string['errordigest_intro'] = 'The following AI review errors need attention:';
$string['errordigest_kind_failed'] = 'AI review failed';
$string['errordigest_kind_filetoolarge'] = 'A file is too large';
$string['errordigest_kind_inconsistent'] = 'Inconsistent AI evaluations, manual review needed';
$string['errordigest_kind_payloadtoolarge'] = 'Submitted files too large';
$string['errordigest_kind_servicerejected'] = 'AI service rejected the files as too large';
$string['errordigest_kind_unreadable'] = 'Unreadable file, manual review needed';
$string['errordigest_more'] = '... and {$a} more group(s) that will be reported in the next summary.';
$string['errordigest_subject'] = '{$a->site}: {$a->count} AI review error(s) need attention';
$string['errornotifyemails'] = 'Notification email addresses';
$string['errornotifyemails_desc'] = 'One email address per line (commas and semicolons are also accepted), up to 10. Each address receives its own separate email, so addresses are not exposed to each other. The summary is sent every 10 minutes and only when there are new errors. It contains only the course, the activity, the type of error, the number of affected submissions and a link to the AI history.';
$string['errornotifyemails_invalid'] = 'These addresses are not valid: {$a}';
$string['errornotifyemails_toomany'] = 'Too many addresses: at most {$a} are allowed.';
$string['errornotifyenabled'] = 'Email AI error summaries';
$string['errornotifyenabled_desc'] = 'Send administrators a summary of AI errors by email, grouped by course and activity, at most every 10 minutes. It covers final failures and submissions that need a manual review. No student names, file names or error details are included.';
$string['errorparsingguide'] = 'Error parsing assessment_guide_response: {$a}';
$string['errorparsingrubric'] = 'Error parsing rubric_response: {$a}';
$string['eventsubmissionsenttoai'] = 'Submission sent to the AI service';
$string['eventsubmissionsenttoai_desc'] = 'The user with id \'{$a->userid}\' sent the submission of the user with id \'{$a->relateduserid}\' to the AI service endpoint \'{$a->endpoint}\' in the assignment with course module id \'{$a->cmid}\'. Result: {$a->result}.';
$string['feedbackcomments'] = 'Comments';
$string['feedbackcommentsfull'] = 'Feedback comments';
$string['fullname'] = 'Full name';
$string['grade'] = 'Grade';
$string['gradesuccess'] = 'Grade successfully injected';
$string['gradingfailed_body'] = 'The AI grading for the assignment "{$a->assignment}" (student: {$a->student}) failed and the automatic retries are exhausted. Last error: {$a->error}';
$string['gradingfailed_subject'] = 'AI grading failed: {$a}';
$string['invalidpendingrecord'] = 'The AI record does not belong to this assignment.';
$string['lastmodified'] = 'Last modified';
$string['limitwait_after'] = 'after {$a}';
$string['limitwait_body'] = 'The AI reviews of the assignment "{$a->assignment}" reached the AI request limit. The pending submissions were not marked as failed: they wait and are sent again automatically {$a->when}. You can see them with the status "waiting for limit" on the review page.';
$string['limitwait_link'] = 'Open the review page';
$string['limitwait_status'] = 'Waiting for the AI request limit. It will be tried again automatically {$a}.';
$string['limitwait_subject'] = 'AI review on hold: {$a}';
$string['log'] = 'Log';
$string['logdetails'] = 'AI log details';
$string['logerror'] = 'Error';
$string['logfailed'] = 'Failed';
$string['logrubriccriterionbyid'] = 'matched by id ({$a})';
$string['logrubriccriterionbyname'] = 'matched by name (criterion id {$a})';
$string['logrubriccriterionnotmatched'] = 'NOT matched';
$string['logrubricdiagfailed'] = 'Rubric matching diagnostics could not be generated.';
$string['logrubricfailurereason'] = 'reason: {$a}';
$string['logrubricinvalidjson'] = 'The stored rubric JSON is invalid:';
$string['logrubricjson'] = 'Rubric JSON (AI response)';
$string['logrubriclevelbyid'] = 'level id {$a}';
$string['logrubriclevelbypoints'] = 'level id {$a} (matched by points)';
$string['logrubriclevelnotmatched'] = 'level NOT matched';
$string['logrubricmatchfailed'] = 'Rubric match: FAILED ({$a->matched}/{$a->total})';
$string['logrubricmatchok'] = 'Rubric match: OK ({$a->matched}/{$a->total})';
$string['logrubricmodelegacy'] = 'Matching mode: legacy (record without ids, stored by an older plugin or AI service version)';
$string['logrubricmodestrict'] = 'Matching mode: strict (the record includes Moodle ids)';
$string['logrubricnodefinition'] = 'No rubric definition is available for matching; showing the stored JSON only.';
$string['logsuccess'] = 'Success';
$string['manytasksreviewed'] = '{$a} tasks reviewed';
$string['messageprovider:gradingfailed'] = 'AI grading failure notifications';
$string['missingtaskparams'] = 'Missing task parameters. Unable to start AI batch processing.';
$string['modaltitle'] = 'AI Feedback';
$string['namesnothidden_notice'] = 'The names and e-mail addresses could not be hidden before the AI read this work. Check the result yourself before approving or grading.';
$string['nopermissiontochangestatus'] = 'You do not have permission to save or approve changes to AI reviews. You can only view the details.';
$string['norecords'] = 'No records found';
$string['nostatus'] = 'No feedback';
$string['nosubmissions'] = 'No submissions found to process.';
$string['notasksfound'] = 'No tasks to review';
$string['notenantselected'] = 'No tenant is selected. Use the tenant switcher to choose the tenant to configure. Until then the values shown are the plugin defaults and they cannot be saved.';
$string['onetaskreviewed'] = '1 task reviewed';
$string['overredacted_notice'] = 'The AI service hid an unusually large part of this work while protecting the student\'s name, so the result may not reflect what was written. Read the submission yourself before grading.';
$string['pluginname'] = 'Assign AI';
$string['privacy:metadata:datacurso_ai'] = 'Submission data is sent to the Datacurso AI provider to generate grades and feedback. Only the fields listed here leave the site, and identifiers are pseudonymised or replaced by neutral values, except that the names of the student are sent with the submission text or files, only so that the service can hide them. The retention period and the storage location of this data are governed by the Datacurso AI service: Data Curso LLC processes this data on behalf of the site, through the Datacurso AI Provider. The service does not store submissions: it processes them in memory and passes them to the external AI model, whose retention follows its own terms. What is kept is linked to the pseudonym sent with the request: the limit counters until their window ends, the requests without a valid signature for 90 days, and the consumption detail, which loses the pseudonym at 90 days and is deleted at 400 days. The Datacurso AI Provider erases and exports these records through the Moodle Privacy API. The credit ledger of the licence shop is kept while the licence exists; its access or erasure is requested from Datacurso support at https://shop.datacurso.com.';
$string['privacy:metadata:datacurso_ai:assessment_guide'] = 'The marking guide definition (criteria, descriptions and maximum scores), when the assignment uses one.';
$string['privacy:metadata:datacurso_ai:assignment_activity_instructions'] = 'The activity instructions written by the teacher.';
$string['privacy:metadata:datacurso_ai:assignment_description'] = 'The assignment description written by the teacher.';
$string['privacy:metadata:datacurso_ai:assignment_title'] = 'A neutral placeholder ([ASSIGNMENT]) instead of the assignment name.';
$string['privacy:metadata:datacurso_ai:course'] = 'A neutral placeholder ([COURSE]) instead of the course name.';
$string['privacy:metadata:datacurso_ai:course_id'] = 'A neutral value (0) instead of the course id.';
$string['privacy:metadata:datacurso_ai:lang'] = 'The language requested for the feedback.';
$string['privacy:metadata:datacurso_ai:maximum_grade'] = 'The maximum grade, or the number of scale points.';
$string['privacy:metadata:datacurso_ai:prompt'] = 'The additional grading instructions written by the teacher for the assignment.';
$string['privacy:metadata:datacurso_ai:redaction_terms'] = 'The names of the student, sent with the submission text or files and only so that the service can hide them in memory before the AI model reads the work; they are not kept. E-mail addresses written in the text are hidden too. Names visible in images, scanned pages, audio and video, and usernames or ID numbers written in the text, are not hidden.';
$string['privacy:metadata:datacurso_ai:rubric'] = 'The rubric definition (criteria and levels), when the assignment uses one.';
$string['privacy:metadata:datacurso_ai:student_name'] = 'A placeholder ([STUDENT_NAME]) instead of the student\'s full name.';
$string['privacy:metadata:datacurso_ai:submission_assign'] = 'The online text of the submission.';
$string['privacy:metadata:datacurso_ai:submission_files'] = 'The files attached to the submission, only when the student uploaded files, under neutral file names. Text in PDF, word processing and presentation documents and in text files is redacted; images, scanned pages, pictures inside documents, audio and video are not. Spreadsheets are redacted in the same way when the service can convert them, and are not sent otherwise; archives and files that cannot be read are not sent to the AI model.';
$string['privacy:metadata:datacurso_ai:tenant_id'] = 'The number of the Workplace tenant whose licence the request uses. The shared Datacurso connection (aiprovider_datacurso) adds it to the request; this plugin does not set it.';
$string['privacy:metadata:datacurso_ai:userid'] = 'A pseudonymous, site-scoped token derived from the reviewer (teacher or grader) identifier; the raw Moodle user id is not sent. The owner of this pseudonym is the teacher who requested the review (or the configured grader), not the student; the student\'s identifier is used only as a last resort when there is neither.';
$string['privacy:metadata:local_assign_ai_config'] = 'Stores the per-assignment AI configuration.';
$string['privacy:metadata:local_assign_ai_config:assignmentid'] = 'The assignment the configuration belongs to.';
$string['privacy:metadata:local_assign_ai_config:autograde'] = 'Whether AI-generated grades and feedback are applied automatically without teacher approval.';
$string['privacy:metadata:local_assign_ai_config:delayminutes'] = 'The number of minutes to wait before sending a submission to the AI service.';
$string['privacy:metadata:local_assign_ai_config:enableai'] = 'Whether AI review is enabled for the assignment.';
$string['privacy:metadata:local_assign_ai_config:graderid'] = 'The user recorded as grader for AI-applied grades.';
$string['privacy:metadata:local_assign_ai_config:lang'] = 'The language requested for the AI-generated feedback.';
$string['privacy:metadata:local_assign_ai_config:prompt'] = 'The additional grading instructions written by the teacher and sent to the AI service.';
$string['privacy:metadata:local_assign_ai_config:timecreated'] = 'The time the configuration was created.';
$string['privacy:metadata:local_assign_ai_config:timemodified'] = 'The time the configuration was last modified.';
$string['privacy:metadata:local_assign_ai_config:usedelay'] = 'Whether AI processing of submissions is delayed.';
$string['privacy:metadata:local_assign_ai_config:usermodified'] = 'The user who last modified the configuration.';
$string['privacy:metadata:local_assign_ai_pending'] = 'Stores AI-generated feedback pending approval.';
$string['privacy:metadata:local_assign_ai_pending:approval_token'] = 'Unique token used to track approvals.';
$string['privacy:metadata:local_assign_ai_pending:assessment_guide_response'] = 'The AI-generated marking guide feedback.';
$string['privacy:metadata:local_assign_ai_pending:assignmentid'] = 'The assignment this AI feedback belongs to.';
$string['privacy:metadata:local_assign_ai_pending:attemptnumber'] = 'The submission attempt number this AI feedback relates to.';
$string['privacy:metadata:local_assign_ai_pending:courseid'] = 'The course associated with this feedback.';
$string['privacy:metadata:local_assign_ai_pending:edited'] = 'Whether this evaluation reflects a student edit of the submission.';
$string['privacy:metadata:local_assign_ai_pending:errormessage'] = 'The error reported when AI processing failed.';
$string['privacy:metadata:local_assign_ai_pending:errornotifiedtime'] = 'The time when this record was last included in the administrator error summary email.';
$string['privacy:metadata:local_assign_ai_pending:grade'] = 'The AI-generated proposed grade.';
$string['privacy:metadata:local_assign_ai_pending:message'] = 'The feedback message generated by AI.';
$string['privacy:metadata:local_assign_ai_pending:rubric_response'] = 'The AI-generated rubric feedback.';
$string['privacy:metadata:local_assign_ai_pending:status'] = 'The approval status of the feedback.';
$string['privacy:metadata:local_assign_ai_pending:submissionid'] = 'The submission attempt this AI feedback was generated for.';
$string['privacy:metadata:local_assign_ai_pending:submissionmodified'] = 'The submission modification time captured when this AI feedback was generated.';
$string['privacy:metadata:local_assign_ai_pending:title'] = 'The title of the generated feedback.';
$string['privacy:metadata:local_assign_ai_pending:userid'] = 'The user for whom the AI feedback was generated.';
$string['privacy:metadata:local_assign_ai_queue'] = 'Queues delayed AI processing tasks.';
$string['privacy:metadata:local_assign_ai_queue:payload'] = 'The task payload, which includes the user and course module identifiers of the submission to process.';
$string['processed'] = '{$a} submission(s) processed successfully.';
$string['processing'] = 'Processing';
$string['processingerror'] = 'An error occurred while processing the AI review.';
$string['promptdefaulttext'] = 'Respond with an empathetic and motivating tone';
$string['providerupdaterequired'] = 'Assign AI is not available right now. Please contact the site administrator.';
$string['providerupdaterequired_admin'] = 'Assign AI needs the Datacurso AI provider (aiprovider_datacurso) 1.7.0 or later. The installed version is older, so Assign AI is paused while the rest of the site keeps working. Update the Datacurso AI provider to install and use Assign AI.';
$string['qualify'] = 'Grade';
$string['queued'] = 'Queued';
$string['reloadpage'] = 'Please reload the page to see the updated results.';
$string['require_approval'] = 'Review AI Response';
$string['retry'] = 'Retry';
$string['retryallfailed'] = 'Retry failed';
$string['retryallqueued'] = '{$a} failed review(s) re-queued.';
$string['retryqueued'] = 'Review re-queued; it will be processed shortly.';
$string['review'] = 'Review';
$string['reviewaidisabled'] = 'AI review is disabled for this assignment.';
$string['reviewall'] = 'Review all';
$string['reviewcancelled'] = 'AI review cancelled.';
$string['reviewhistory'] = 'AI review history';
$string['reviewnotsubmitted'] = 'The submission attempt is not in a submitted state, so it cannot be reviewed by AI.';
$string['reviewwithai'] = 'Review with AI';
$string['rubricfailed'] = 'Failed to inject rubric after 20 attempts';
$string['rubricmustarray'] = 'rubric_response must be an array';
$string['rubricsuccess'] = 'Rubric successfully injected';
$string['save'] = 'Save';
$string['saveapprove'] = 'Save and Approve';
$string['skippedfiles_generic'] = 'The AI could not read some of the attached files and did not consider them. Review the files of the submission yourself before grading.';
$string['skippedfiles_notice'] = 'The AI could not read these files and did not consider them: {$a}. Review them yourself before grading.';
$string['status'] = 'Status';
$string['statusapprove'] = 'Approved';
$string['statuserror'] = 'Error';
$string['statuspending'] = 'Pending';
$string['statusrejected'] = 'Rejected';
$string['statussuperseded'] = 'Superseded (previous attempt)';
$string['submission_draft'] = 'Draft';
$string['submission_new'] = 'New';
$string['submission_none'] = 'No submission';
$string['submission_submitted'] = 'Submitted';
$string['submittedfiles'] = 'Submitted files';
$string['superseded'] = 'Superseded';
$string['task_process_ai_queue'] = 'Process delayed Assign AI queue';
$string['task_reap_stuck'] = 'Reap stuck AI submissions';
$string['task_retry_failed'] = 'Retry failed AI submissions';
$string['task_send_error_digest'] = 'Send AI error digest';
$string['task_skipped_plugindisabled'] = 'Assign AI is disabled in the Datacurso AI provider; the task is skipped.';
$string['task_skipped_providerupdaterequired'] = 'Assign AI needs the Datacurso AI provider 1.7.0 or later; the task is skipped until the provider is updated.';
$string['unexpectederror'] = 'An unexpected error occurred: {$a}';
$string['usedelay'] = 'Use delayed review';
$string['usedelay_help'] = 'If enabled, AI review will be executed after a configurable delay instead of immediately.';
$string['validity'] = 'Validity';
$string['viewaifeedback'] = 'View AI feedback';
$string['viewdetails'] = 'View details';
$string['viewlog'] = 'View log';
