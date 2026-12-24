# Privacy: data sent to the AI provider

This document describes what leaves the Moodle site when Assign AI asks the Datacurso AI
service to review a submission, why each field is needed, and how personal data is minimised
before the transfer. It complements the Moodle Privacy API metadata declared in
`classes/privacy/provider.php` and the payload examples in [ai_payloads.md](./ai_payloads.md).

## Purpose of the transfer

The plugin sends one request per submission review to the Datacurso AI service
(`POST /assign/answer`) so that the service can propose a grade and feedback for that
submission against the assignment's instructions, rubric or marking guide. No other
processing purpose exists: the plugin does not send data for training, analytics or
marketing.

## Outbound field allowlist

The outbound boundary is `\local_assign_ai\local\payload_anonymizer::anonymize()`. It is
applied to every payload before the HTTP client is called and enforces the allowlist below
(`payload_anonymizer::ALLOWED_FIELDS`, owned and applied by the plugin): **any key not
listed here is dropped**, so the
outbound contract cannot grow silently when the internal payload builder changes.

| Field | Justification |
| --- | --- |
| `course_id` | **Neutral value** `0`; the service schema still requires the key, but the real course id is not needed to grade and is not sent. |
| `course` | **Placeholder** `[COURSE]`; the real course name is not needed to grade and is not sent. |
| `assignment_title` | **Placeholder** `[ASSIGNMENT]`; the real assignment name is not needed to grade and is not sent. |
| `assignment_description` | Assignment description written by the teacher; defines what is being assessed. |
| `assignment_activity_instructions` | Activity instructions written by the teacher; defines what is being assessed. |
| `rubric` | The rubric definition (criteria and levels), when the assignment uses one; required to grade per criterion. |
| `assessment_guide` | The marking guide definition, when the assignment uses one; required to grade per criterion. |
| `userid` | **Pseudonymised** reviewer token (see below); used by the service for per-user consumption and rate limiting. |
| `student_name` | **Placeholder** `[STUDENT_NAME]` (see below); lets the feedback address the student by name once it is back on the site. |
| `submission_assign` | The student's online text submission; it is the object of grading. |
| `submission_files` | The student's uploaded files; they are the object of grading (see below). |
| `redaction_terms` | **Names of the student**, when the request carries submission text or files, so the service can hide them (see below). Empty otherwise. |
| `maximum_grade` | Maximum grade or number of scale points; bounds the proposed grade. |
| `prompt` | Additional grading instructions written by the teacher for this assignment. |
| `lang` | Language requested for the generated feedback. |

Every field above is also declared, under the same key, in the external location
`datacurso_ai` of the Privacy API (`classes/privacy/provider.php`); a unit test fails when a
whitelisted field is not declared or a declared field is not whitelisted.

## Pseudonymised and anonymised fields

- `userid` is **not** the Moodle user id. It is the reviewer id (the teacher who triggered
  the review, otherwise the configured grader, otherwise the student as last resort)
  replaced by a stable, non-reversible, site-scoped token. The pseudonymisation is delegated
  to the provider's shared helper `\aiprovider_datacurso\local\outbound_privacy::pseudonymise_userid()`
  (called through `pseudonymise_userid_value()`, aiprovider_datacurso 1.6.0 or later), so the
  whole Datacurso suite derives the same per-user token with one formula: an HMAC-SHA256 of
  the reviewer id keyed with a per-site secret owned by aiprovider_datacurso and never sent to
  the services, truncated to 32 hex characters. The same user on the same site always yields
  the same token, so the provider can keep per-user accounting, but the raw id cannot be
  recovered from it and tokens cannot be correlated across sites. The plugin resolves the
  pseudonymiser through the DI container (port `\local_assign_ai\local\userid_pseudonymiser`,
  bound in `db/hooks.php`); the production adapter `provider_pseudonymiser` delegates to the
  provider, and the anonymiser unit tests bind a fake so they do not depend on the installed provider version. The
  provider's HTTP client applies the same helper again, so a raw id can never leave even if a
  caller bypasses the plugin boundary.
- `course_id`, `course` and `assignment_title` are replaced by the neutral value `0` and the
  placeholders `[COURSE]` and `[ASSIGNMENT]` before sending (the service requires the three keys
  but uses the texts only as context in the prompt). The real texts are substituted back into the
  AI reply on the site. The assignment id (`assignment_id`) and the course module id (`cmi_id`)
  are not sent at all.
- `student_name` is replaced by the placeholder `[STUDENT_NAME]` before sending. The real
  name is substituted back into the AI reply (message, rubric and marking guide comments) after it
  returns (`payload_anonymizer::deanonymize_text()`). The same placeholder also replaces the full name
  when the student writes it inside the submission text (ignoring case). The placeholder and its restore are plugin-owned.

On Workplace, the AI Provider also adds `tenant_id`, the number of the tenant whose licence the request uses, to every request. The plugin does not set it.

Files are sent only when the student actually uploaded files for the submission, because
they are the object of grading; a text-only submission sends no files.

## Attachments and the student's name

The site does not rewrite the content of the submission, so:

- Each file is sent as `attachment-<n>.<ext>`; the original file name never leaves the site.
- When there is submission text or a file, the request carries `redaction_terms`: the full name in both
  orders, the name fields (first, last, middle, alternate and phonetic names) and each word and hyphen
  part of them, particles such as "de" or "van" excepted (at most 50 terms). Username, e-mail and ID
  number are not sent. The real name leaves the site only for this: the service hides these names, and
  e-mail addresses written in the text, in memory before the AI model reads the work, and does not store
  or log the terms. The plugin does not log or store them either.
- **Not hidden:** names visible in images, scanned pages, audio and video, and usernames or ID numbers
  written in the text.
- The service confirms the redaction (`redaction_applied`) and says how many matches it hid
  (`redaction_count`). Without that confirmation, or when the count is above 10 plus one per 200
  characters of work (a file that is not plain text counts as 3000), no automatic grade is published
  and the teacher is told why.
- Redacted: the online text, text and code files, and PDF, Word, PowerPoint, ODT, ODP and RTF
  documents, which reach the model as page images with the names painted over.
- **Not redacted:** images (re-encoded without metadata), scanned PDF pages, pictures inside
  documents, and audio and video, which are forwarded as they are. A name visible or audible in them
  reaches the external AI model.
- **Spreadsheets** (XLS, XLSX, ODS) are converted and redacted like the other documents when the
  service has the converter for them; otherwise they are not sent.
- **Not sent to the model:** archives, other binary files and corrupt or encrypted PDFs. The review page tells the teacher which files the AI did not consider, and an
  automatic grade is not published in that case.

## Who owns the pseudonym, and what the service keeps

- The `userid` token identifies the **teacher who requested the review** (or, for the scheduled
  automatic grading, the configured grader), not the student. The student's Moodle id is used
  only as a last resort when there is neither a teacher nor a configured grader. So the teacher
  is the owner of the pseudonym, and a deletion or export request on the service side "by
  student pseudonym" would find nothing: the student's token is not sent.
- The Datacurso AI service **does not store submissions**: the text and files are processed in
  memory for the duration of the request and passed to the external AI model. Its logs keep
  only counts, file types and sizes, and statuses; never the text, file names or student name.
  What the service keeps by pseudonym is held by the token manager: the limit counters until
  their window ends, the requests without a valid signature for 90 days, and the consumption
  detail, which loses the pseudonym at 90 days and is deleted at 400 days. The credit ledger of
  the licence shop is kept while the licence exists.
- What the external AI model retains is governed by the service's contract with its provider,
  not by this plugin.

## Provider retention, location and data subject rights

Retention periods, storage locations and the handling of data subject requests on the
provider side are governed by the Datacurso AI service, not by this plugin. Data Curso LLC
processes the data on behalf of the site, through the Datacurso AI Provider, which declares
in its Privacy API metadata what the service keeps and for how long, and erases and exports
those records. Access to the credit ledger of the licence shop, or its erasure, is requested
from Datacurso support at https://shop.datacurso.com.

On the Moodle side, the plugin keeps the AI reply, the proposed grade and the related
identifiers in its own tables; these are fully declared in the Privacy API metadata and are
exported and deleted through the standard Moodle privacy tools.
