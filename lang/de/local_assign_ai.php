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

$string['actions'] = 'Aktionen';
$string['ai_response_language'] = 'Sprache der KI-Antworten';
$string['ai_response_language_help'] = 'Wählen Sie die Sprache aus, in der die KI bei der Überprüfung dieser Aufgabe antworten soll.';
$string['aiconfigheader'] = 'Datacurso Aufgaben-KI';
$string['aiprompt'] = 'Gib der KI Anweisungen';
$string['aiprompt_help'] = 'Zusätzliche Hinweise, die im Feld "prompt" an die KI gesendet werden.';
$string['aistatus'] = 'KI-Status';
$string['aistatus_initial_help'] = 'Senden Sie die Abgabe an die KI, um einen Vorschlag zu erstellen.';
$string['aistatus_initial_short'] = 'Ausstehende KI-Prüfung';
$string['aistatus_pending_help'] = 'Der KI-Vorschlag ist bereit. Öffnen Sie die Details, um ihn zu bearbeiten oder zu genehmigen. Wenn die Feedback-Kommentare der Aufgabe deaktiviert sind, verwenden Sie stattdessen Bewerten.';
$string['aistatus_pending_short'] = 'Ausstehende Genehmigung';
$string['aistatus_processing_help'] = 'Die KI verarbeitet diese Abgabe gerade. Das kann etwas dauern.';
$string['aistatus_queued_help'] = 'Diese Abgabe wurde in die Warteschlange gestellt und wird bald verarbeitet.';
$string['aistatus_queued_short'] = 'in Warteschlange';
$string['aistatus_waitinglimit_short'] = 'wartet auf Limit';
$string['aitaskdone'] = 'KI-Verarbeitung abgeschlossen. Insgesamt verarbeitete Einreichungen: {$a}';
$string['aitaskstart'] = 'KI-Einreichungen für den Kurs werden verarbeitet: {$a}';
$string['aitaskuserqueued'] = 'Einreichung in der Warteschlange für Benutzer mit ID {$a->id} ({$a->name})';
$string['aiunavailable'] = 'Assign AI ist für diesen Kurs derzeit deaktiviert.';
$string['altlogo'] = 'Datacurso-Logo';
$string['approveall'] = 'Alle genehmigen';
$string['approveall_skipped'] = '{$a} Überprüfung(en) wurden nicht genehmigt, weil die KI einige angehängte Dateien nicht lesen konnte. Öffnen Sie jede, lesen Sie die Dateien und genehmigen Sie sie selbst. Wenn die Feedback-Kommentare der Aufgabe deaktiviert sind, verwenden Sie stattdessen Bewerten.';
$string['approveall_unredacted'] = '{$a} der genehmigten Überprüfungen wurden erstellt, ohne den Namen der Person vor der KI zu verbergen.';
$string['assign_ai:changestatus'] = 'KI-Genehmigungsstatus ändern';
$string['assign_ai:managetenantsettings'] = 'Mandanteneinstellungen für Assign AI verwalten';
$string['assign_ai:review'] = 'KI-Vorschläge für Aufgaben überprüfen';
$string['assign_ai:viewdetails'] = 'KI-Kommentardetails anzeigen';
$string['attemptnumber'] = 'Versuch';
$string['autograde'] = 'KI-Feedback automatisch genehmigen';
$string['autograde_help'] = 'Wenn aktiviert, werden von der KI erzeugte Bewertungen und Kommentare automatisch auf die Abgaben der Teilnehmenden angewendet, ohne manuelle Genehmigung.';
$string['autogradegrader'] = 'Erfasster Bewertender für automatische Genehmigungen';
$string['autogradegrader_help'] = 'Wählen Sie den Benutzer aus, der als Bewertender eingetragen wird, wenn KI-Feedback automatisch genehmigt wird. Es werden nur Benutzer mit Bewertungsrecht in diesem Kurs angezeigt.';
$string['autogradeheld_body'] = 'Die KI-Bewertung der Aufgabe "{$a->assignment}" (Person: {$a->student}) wurde nicht veröffentlicht. {$a->error}';
$string['autogradeheld_subject'] = 'KI-Bewertung wartet auf Ihre Prüfung: {$a}';
$string['backtocourse'] = 'Zurück zum Kurs';
$string['backtoreview'] = 'Zurück zur KI-Überprüfung';
$string['confirm_approve_all'] = 'Alle aktuell ausstehenden KI-Vorschläge genehmigen und deren Bewertungen/Kommentare auf Studierende anwenden. Möchten Sie fortfahren?';
$string['confirm_cancel_review'] = 'Diese KI-Überprüfung abbrechen? Sie kehrt in den Status „Ausstehend“ zurück, damit Sie sie erneut versuchen können.';
$string['confirm_review_all'] = 'Alle als "Ausstehende KI-Prüfung" markierten Abgaben an die KI senden und die Verarbeitung starten. Dies kann einige Minuten dauern. Möchten Sie fortfahren?';
$string['current'] = 'Aktuell';
$string['defaultautograde'] = 'KI-Feedback standardmäßig automatisch genehmigen';
$string['defaultautograde_desc'] = 'Legt den Standardwert für neue Aufgaben fest.';
$string['defaultdelayminutes'] = 'Standardwartezeit (Minuten)';
$string['defaultdelayminutes_desc'] = 'Standardwartezeit, wenn verzögerte Überprüfung aktiviert ist.';
$string['defaultenableai'] = 'KI aktivieren';
$string['defaultenableai_desc'] = 'Steuert die globale Verfügbarkeit von KI für Aufgaben. Wenn deaktiviert, wird die KI in allen Aufgaben pausiert, ohne deren gespeicherte Konfiguration zu verändern; nach dem erneuten Aktivieren arbeitet jede Aufgabe wieder mit ihrer ursprünglichen Konfiguration.';
$string['defaultprompt'] = 'Gib der KI standardmäßig Anweisungen';
$string['defaultprompt_desc'] = 'Dieser Text wird als Standard verwendet und im Feld "prompt" gesendet. Er kann pro Aufgabe überschrieben werden.';
$string['defaultusedelay'] = 'Verzögerte Überprüfung standardmäßig verwenden';
$string['defaultusedelay_desc'] = 'Legt fest, ob verzögerte Überprüfung bei neuen Aufgaben standardmäßig aktiviert ist.';
$string['delayminutes'] = 'Wartezeit (Minuten)';
$string['delayminutes_help'] = 'Anzahl der Minuten, die nach dem Beitrag des Teilnehmers gewartet werden soll, bevor die KI-Überprüfung ausgeführt wird.';
$string['downloadlog'] = 'Protokoll herunterladen';
$string['edited'] = 'Bearbeitet';
$string['editgrade'] = 'Bewertung bearbeiten';
$string['editingtenant'] = 'Sie bearbeiten die globale Konfiguration des Mandanten: {$a}';
$string['email'] = 'E-Mail';
$string['enableai'] = 'KI aktivieren';
$string['enableai_global_disabled_notice'] = 'Die Aktivierung der KI für diese Aufgabe ist nicht verfügbar, da sie von einer Administratorin bzw. einem Administrator global deaktiviert wurde.';
$string['enableai_help'] = 'Wenn deaktiviert, werden die übrigen Optionen dieses Abschnitts für diese Aufgabe nicht angezeigt.';
$string['error_advancedresponsemissing'] = 'Die Aufgabe wird mit einer erweiterten Methode ({$a}) bewertet, aber die KI-Antwort enthält keine Daten dafür. Die Bewertung wurde nicht übernommen.';
$string['error_file_too_large'] = 'Die Datei "{$a->file}" ({$a->size} MB) überschreitet die maximal zulässige Größe pro Datei für die KI-Bewertung ({$a->limit} MB). Bitten Sie die Studierenden, die Dateigröße zu verringern (z. B. das PDF mit geringerer Qualität zu exportieren), und erneut einzureichen.';
$string['error_generic'] = 'Die KI-Überprüfung ist fehlgeschlagen. Weitere Details finden Sie im KI-Verlaufsprotokoll.';
$string['error_guidemismatch'] = 'Die KI-Antwort stimmt nicht mit der Bewertungsrichtlinie dieser Aufgabe überein. Die Bewertung wurde nicht übernommen. Nicht übereinstimmende Kriterien: {$a}';
$string['error_inconsistent_evaluation'] = 'Die KI-Bewertungen dieser Abgabe waren inkonsistent; bewerten Sie sie manuell.';
$string['error_needsreview_generic'] = 'Die KI konnte diese Abgabe nicht bewerten; bewerten Sie sie manuell.';
$string['error_payload_too_large'] = 'Die eingereichten Dateien ({$a->total} MB) überschreiten die maximal zulässige Größe für die KI-Bewertung ({$a->limit} MB). Bitten Sie die Studierenden, die Dateigröße zu verringern.';
$string['error_processing_timeout'] = 'Die Verarbeitung hat das Zeitlimit ohne Antwort überschritten; bitte erneut versuchen.';
$string['error_rubricmismatch'] = 'Die KI-Antwort stimmt nicht mit der Rubrik dieser Aufgabe überein. Die Bewertung wurde nicht übernommen. Nicht übereinstimmende Kriterien: {$a}';
$string['error_service_payload_rejected'] = 'Der KI-Dienst hat die eingereichten Dateien abgelehnt, weil sie zu groß sind. Bitten Sie die Studierenden, die Dateigröße zu verringern (z. B. durch geringere Qualität von Bildern oder PDFs), und erneut einzureichen.';
$string['error_student_inactive'] = 'Die/der Lernende ist in dieser Aktivität nicht mehr aktiv (nicht eingeschrieben oder Einschreibung bzw. Konto gesperrt), daher wurde die Abgabe nicht an die KI gesendet.';
$string['error_unreadable_file'] = 'Die KI konnte die eingereichte Datei nicht lesen; bewerten Sie die Abgabe manuell.';
$string['errordigest_footer'] = 'Sie erhalten diese Nachricht, weil Ihre Adresse in den Einstellungen für Assign-AI-Fehlerbenachrichtigungen eingetragen ist.';
$string['errordigest_group'] = '{$a->course} / {$a->activity} - {$a->kind}: {$a->count} Abgabe(n)';
$string['errordigest_intro'] = 'Die folgenden KI-Prüfungsfehler erfordern Aufmerksamkeit:';
$string['errordigest_kind_failed'] = 'KI-Prüfung fehlgeschlagen';
$string['errordigest_kind_filetoolarge'] = 'Eine Datei ist zu groß';
$string['errordigest_kind_inconsistent'] = 'Inkonsistente KI-Bewertungen, manuelle Prüfung erforderlich';
$string['errordigest_kind_payloadtoolarge'] = 'Abgegebene Dateien zu groß';
$string['errordigest_kind_servicerejected'] = 'Der KI-Dienst hat die Dateien als zu groß abgelehnt';
$string['errordigest_kind_unreadable'] = 'Datei nicht lesbar, manuelle Prüfung erforderlich';
$string['errordigest_more'] = '... und {$a} weitere Gruppe(n), über die in der nächsten Zusammenfassung berichtet wird.';
$string['errordigest_subject'] = '{$a->site}: {$a->count} KI-Prüfungsfehler erfordern Aufmerksamkeit';
$string['errornotifyemails'] = 'E-Mail-Adressen für Benachrichtigungen';
$string['errornotifyemails_desc'] = 'Eine E-Mail-Adresse pro Zeile (Kommas und Semikolons werden ebenfalls akzeptiert), bis zu 10. Jede Adresse erhält eine eigene separate E-Mail, sodass die Adressen einander nicht angezeigt werden. Die Zusammenfassung wird alle 10 Minuten gesendet, und nur wenn es neue Fehler gibt. Sie enthält nur den Kurs, die Aktivität, die Fehlerart, die Anzahl betroffener Abgaben und einen Link zum KI-Verlauf.';
$string['errornotifyemails_invalid'] = 'Diese Adressen sind ungültig: {$a}';
$string['errornotifyemails_toomany'] = 'Zu viele Adressen: Es sind höchstens {$a} erlaubt.';
$string['errornotifyenabled'] = 'KI-Fehlerzusammenfassungen per E-Mail senden';
$string['errornotifyenabled_desc'] = 'Sendet Administratoren höchstens alle 10 Minuten eine E-Mail mit einer Zusammenfassung der KI-Fehler, gruppiert nach Kurs und Aktivität. Sie umfasst endgültige Fehler und Abgaben, die manuell geprüft werden müssen. Es werden keine Namen von Studierenden, keine Dateinamen und keine Fehlerdetails aufgeführt.';
$string['errorparsingguide'] = 'Fehler beim Analysieren der Antwort der Bewertungsrichtlinie: {$a}';
$string['errorparsingrubric'] = 'Fehler beim Analysieren der Rubrik-Antwort: {$a}';
$string['eventsubmissionsenttoai'] = 'Abgabe an den KI-Dienst gesendet';
$string['eventsubmissionsenttoai_desc'] = 'Die Person mit der ID \'{$a->userid}\' hat die Abgabe der Person mit der ID \'{$a->relateduserid}\' an den Endpunkt \'{$a->endpoint}\' des KI-Dienstes in der Aufgabe mit der Kursmodul-ID \'{$a->cmid}\' gesendet. Ergebnis: {$a->result}.';
$string['feedbackcomments'] = 'Kommentare';
$string['feedbackcommentsfull'] = 'Feedback-Kommentare';
$string['fullname'] = 'Vollständiger Name';
$string['grade'] = 'Bewertung';
$string['gradesuccess'] = 'Bewertung erfolgreich eingefügt';
$string['gradingfailed_body'] = 'Die KI-Bewertung für die Aufgabe "{$a->assignment}" (Teilnehmer/in: {$a->student}) ist fehlgeschlagen und die automatischen Wiederholungen sind ausgeschöpft. Letzter Fehler: {$a->error}';
$string['gradingfailed_subject'] = 'KI-Bewertung fehlgeschlagen: {$a}';
$string['invalidpendingrecord'] = 'Der KI-Datensatz gehört nicht zu dieser Aufgabe.';
$string['lastmodified'] = 'Zuletzt geändert';
$string['limitwait_after'] = 'nach {$a}';
$string['limitwait_body'] = 'Die KI-Bewertungen der Aufgabe "{$a->assignment}" haben das KI-Anfragelimit erreicht. Die ausstehenden Abgaben wurden nicht als fehlgeschlagen markiert: Sie warten und werden {$a->when} automatisch erneut gesendet. Sie sind auf der Bewertungsseite mit dem Status "wartet auf Limit" sichtbar.';
$string['limitwait_link'] = 'Bewertungsseite öffnen';
$string['limitwait_status'] = 'Wartet auf das KI-Anfragelimit. Es wird {$a} automatisch erneut versucht.';
$string['limitwait_subject'] = 'KI-Bewertung wartet: {$a}';
$string['log'] = 'Protokoll';
$string['logdetails'] = 'KI-Protokolldetails';
$string['logerror'] = 'Fehler';
$string['logfailed'] = 'Fehlgeschlagen';
$string['logrubriccriterionbyid'] = 'Übereinstimmung per ID ({$a})';
$string['logrubriccriterionbyname'] = 'Übereinstimmung per Name (Kriterium-ID {$a})';
$string['logrubriccriterionnotmatched'] = 'KEINE Übereinstimmung';
$string['logrubricdiagfailed'] = 'Die Diagnose der Rubrik-Zuordnung konnte nicht erstellt werden.';
$string['logrubricfailurereason'] = 'Grund: {$a}';
$string['logrubricinvalidjson'] = 'Das gespeicherte Rubrik-JSON ist ungültig:';
$string['logrubricjson'] = 'Rubrik-JSON (KI-Antwort)';
$string['logrubriclevelbyid'] = 'Stufen-ID {$a}';
$string['logrubriclevelbypoints'] = 'Stufen-ID {$a} (Übereinstimmung per Punkte)';
$string['logrubriclevelnotmatched'] = 'Stufe OHNE Übereinstimmung';
$string['logrubricmatchfailed'] = 'Rubrik-Zuordnung: FEHLGESCHLAGEN ({$a->matched}/{$a->total})';
$string['logrubricmatchok'] = 'Rubrik-Zuordnung: OK ({$a->matched}/{$a->total})';
$string['logrubricmodelegacy'] = 'Zuordnungsmodus: Alt (Datensatz ohne IDs, gespeichert von einer älteren Version des Plugins oder des KI-Dienstes)';
$string['logrubricmodestrict'] = 'Zuordnungsmodus: strikt (der Datensatz enthält Moodle-IDs)';
$string['logrubricnodefinition'] = 'Es ist keine Rubrik-Definition für die Zuordnung verfügbar; es wird nur das gespeicherte JSON angezeigt.';
$string['logsuccess'] = 'Erfolgreich';
$string['manytasksreviewed'] = '{$a} Aufgaben überprüft';
$string['messageprovider:gradingfailed'] = 'Benachrichtigungen über fehlgeschlagene KI-Bewertungen';
$string['missingtaskparams'] = 'Aufgabenparameter fehlen. KI-Batchverarbeitung kann nicht gestartet werden.';
$string['modaltitle'] = 'KI-Feedback';
$string['namesnothidden_notice'] = 'Die Namen und E-Mail-Adressen konnten nicht verborgen werden, bevor die KI diese Arbeit gelesen hat. Prüfen Sie das Ergebnis selbst, bevor Sie genehmigen oder bewerten.';
$string['nopermissiontochangestatus'] = 'Sie haben keine Berechtigung, Änderungen an KI-Überprüfungen zu speichern oder zu genehmigen. Sie können nur die Details ansehen.';
$string['norecords'] = 'Keine Datensätze gefunden';
$string['nostatus'] = 'Kein Feedback';
$string['nosubmissions'] = 'Keine Einreichungen zum Verarbeiten gefunden.';
$string['notasksfound'] = 'Keine Aufgaben zur Überprüfung gefunden';
$string['notenantselected'] = 'Es ist kein Mandant ausgewählt. Wählen Sie mit der Mandantenauswahl den zu konfigurierenden Mandanten aus. Bis dahin sind die angezeigten Werte die Plugin-Standardwerte und können nicht gespeichert werden.';
$string['onetaskreviewed'] = '1 Aufgabe überprüft';
$string['overredacted_notice'] = 'Der KI-Dienst hat beim Schutz des Namens einen ungewöhnlich großen Teil dieser Arbeit verborgen, sodass das Ergebnis möglicherweise nicht dem Geschriebenen entspricht. Lesen Sie die Abgabe selbst, bevor Sie bewerten.';
$string['pluginname'] = 'Assignment AI';
$string['privacy:metadata:datacurso_ai'] = 'Die Abgabedaten werden zur Erstellung von Bewertungen und Feedback an den KI-Anbieter Datacurso gesendet. Nur die hier aufgeführten Felder verlassen die Website, und Kennungen werden pseudonymisiert oder durch neutrale Werte ersetzt; allerdings werden die Namen der Person zusammen mit dem Text oder den Dateien der Abgabe gesendet, ausschließlich damit der Dienst sie verbergen kann. Die Aufbewahrungsdauer und der Speicherort dieser Daten unterliegen dem KI-Dienst von Datacurso: Data Curso LLC verarbeitet diese Daten im Auftrag der Website über den Datacurso AI Provider. Der Dienst speichert keine Abgaben: Er verarbeitet sie im Arbeitsspeicher und gibt sie an das externe KI-Modell weiter, dessen Aufbewahrung sich nach dessen eigenen Bedingungen richtet. Gespeichert wird Folgendes, verknüpft mit dem Pseudonym, das mit der Anfrage gesendet wird: die Limitzähler bis zum Ende ihres Zeitfensters, Anfragen ohne gültige Signatur 90 Tage und die Verbrauchsdetails, die nach 90 Tagen das Pseudonym verlieren und nach 400 Tagen gelöscht werden. Der Datacurso AI Provider löscht und exportiert diese Datensätze über die Datenschutz-API von Moodle. Das Guthabenverzeichnis des Lizenzshops wird aufbewahrt, solange die Lizenz besteht; Auskunft oder Löschung wird beim Datacurso-Support unter https://shop.datacurso.com beantragt.';
$string['privacy:metadata:datacurso_ai:assessment_guide'] = 'Die Definition des Bewertungsleitfadens (Kriterien, Beschreibungen und maximale Punktzahlen), sofern die Aufgabe einen verwendet.';
$string['privacy:metadata:datacurso_ai:assignment_activity_instructions'] = 'Die von der Lehrkraft verfassten Anweisungen zur Aktivität.';
$string['privacy:metadata:datacurso_ai:assignment_description'] = 'Die von der Lehrkraft verfasste Aufgabenbeschreibung.';
$string['privacy:metadata:datacurso_ai:assignment_title'] = 'Ein neutraler Platzhalter ([ASSIGNMENT]) anstelle des Aufgabennamens.';
$string['privacy:metadata:datacurso_ai:course'] = 'Ein neutraler Platzhalter ([COURSE]) anstelle des Kursnamens.';
$string['privacy:metadata:datacurso_ai:course_id'] = 'Ein neutraler Wert (0) anstelle der Kurs-ID.';
$string['privacy:metadata:datacurso_ai:lang'] = 'Die für das Feedback angeforderte Sprache.';
$string['privacy:metadata:datacurso_ai:maximum_grade'] = 'Die Höchstbewertung oder die Anzahl der Skalenpunkte.';
$string['privacy:metadata:datacurso_ai:prompt'] = 'Die zusätzlichen Bewertungsanweisungen, die die Lehrkraft für die Aufgabe verfasst hat.';
$string['privacy:metadata:datacurso_ai:redaction_terms'] = 'Die Namen der Person, zusammen mit dem Text oder den Dateien der Abgabe gesendet und nur, damit der Dienst sie im Arbeitsspeicher verbirgt, bevor das KI-Modell die Arbeit liest; sie werden nicht gespeichert. Auch im Text stehende E-Mail-Adressen werden verborgen. Namen in Bildern, gescannten Seiten, Audio und Video sowie im Text stehende Anmeldenamen oder ID-Nummern werden nicht verborgen.';
$string['privacy:metadata:datacurso_ai:rubric'] = 'Die Definition der Rubrik (Kriterien und Stufen), sofern die Aufgabe eine verwendet.';
$string['privacy:metadata:datacurso_ai:student_name'] = 'Ein Platzhalter ([STUDENT_NAME]) anstelle des vollständigen Namens der Person.';
$string['privacy:metadata:datacurso_ai:submission_assign'] = 'Der Online-Text der Abgabe.';
$string['privacy:metadata:datacurso_ai:submission_files'] = 'Die der Abgabe angehängten Dateien, nur wenn die Person Dateien hochgeladen hat, unter neutralen Dateinamen. Text in PDF-, Textverarbeitungs- und Präsentationsdokumenten sowie in Textdateien wird geschwärzt; Bilder, gescannte Seiten, Bilder in Dokumenten, Audio und Video nicht. Tabellen werden ebenso geschwärzt, wenn der Dienst sie konvertieren kann, und andernfalls nicht gesendet; Archive und nicht lesbare Dateien werden nicht an das KI-Modell gesendet.';
$string['privacy:metadata:datacurso_ai:tenant_id'] = 'Die Nummer des Workplace-Mandanten, dessen Lizenz die Anfrage verwendet. Die gemeinsame Datacurso-Verbindung (aiprovider_datacurso) fügt sie der Anfrage hinzu; dieses Plugin setzt sie nicht.';
$string['privacy:metadata:datacurso_ai:userid'] = 'Ein pseudonymes, auf die Website beschränktes Token, das aus der Kennung der prüfenden Person (Lehrende/r oder Bewerter/in) abgeleitet wird; die Moodle-Nutzer-ID selbst wird nicht gesendet. Inhaber dieses Pseudonyms ist die Lehrkraft, die die Prüfung angefordert hat (oder der konfigurierte Bewerter), nicht die lernende Person; deren Kennung wird nur als letzter Ausweg verwendet, wenn keines von beiden vorhanden ist.';
$string['privacy:metadata:local_assign_ai_config'] = 'Speichert die KI-Konfiguration je Aufgabe.';
$string['privacy:metadata:local_assign_ai_config:assignmentid'] = 'Die Aufgabe, zu der die Konfiguration gehört.';
$string['privacy:metadata:local_assign_ai_config:autograde'] = 'Ob KI-generierte Bewertungen und Rückmeldungen ohne Freigabe durch Lehrende automatisch übernommen werden.';
$string['privacy:metadata:local_assign_ai_config:delayminutes'] = 'Die Anzahl der Minuten, die vor dem Senden einer Abgabe an den KI-Dienst gewartet wird.';
$string['privacy:metadata:local_assign_ai_config:enableai'] = 'Ob die KI-Überprüfung für die Aufgabe aktiviert ist.';
$string['privacy:metadata:local_assign_ai_config:graderid'] = 'Die als Bewerter/in für KI-Bewertungen erfasste Person.';
$string['privacy:metadata:local_assign_ai_config:lang'] = 'Die für die KI-generierte Rückmeldung angeforderte Sprache.';
$string['privacy:metadata:local_assign_ai_config:prompt'] = 'Die von Lehrenden verfassten zusätzlichen Bewertungsanweisungen, die an den KI-Dienst gesendet werden.';
$string['privacy:metadata:local_assign_ai_config:timecreated'] = 'Der Zeitpunkt, zu dem die Konfiguration erstellt wurde.';
$string['privacy:metadata:local_assign_ai_config:timemodified'] = 'Der Zeitpunkt der letzten Änderung der Konfiguration.';
$string['privacy:metadata:local_assign_ai_config:usedelay'] = 'Ob die KI-Verarbeitung von Abgaben verzögert wird.';
$string['privacy:metadata:local_assign_ai_config:usermodified'] = 'Die Person, die die Konfiguration zuletzt geändert hat.';
$string['privacy:metadata:local_assign_ai_pending'] = 'Speichert KI-generiertes Feedback, das auf Genehmigung wartet.';
$string['privacy:metadata:local_assign_ai_pending:approval_token'] = 'Einzigartiges Token zur Verfolgung von Genehmigungen.';
$string['privacy:metadata:local_assign_ai_pending:assessment_guide_response'] = 'Das von der KI generierte Feedback zur Bewertungsrichtlinie.';
$string['privacy:metadata:local_assign_ai_pending:assignmentid'] = 'Die Aufgabe, zu der dieses KI-Feedback gehört.';
$string['privacy:metadata:local_assign_ai_pending:attemptnumber'] = 'Die Nummer des Abgabeversuchs, auf den sich dieses KI-Feedback bezieht.';
$string['privacy:metadata:local_assign_ai_pending:courseid'] = 'Der Kurs, der mit diesem Feedback verknüpft ist.';
$string['privacy:metadata:local_assign_ai_pending:edited'] = 'Ob diese Bewertung eine Bearbeitung der Abgabe durch die Studierenden widerspiegelt.';
$string['privacy:metadata:local_assign_ai_pending:errormessage'] = 'Der gemeldete Fehler, wenn die KI-Verarbeitung fehlgeschlagen ist.';
$string['privacy:metadata:local_assign_ai_pending:errornotifiedtime'] = 'Zeitpunkt, zu dem dieser Datensatz zuletzt in die Fehlerzusammenfassungs-E-Mail für Administratoren aufgenommen wurde.';
$string['privacy:metadata:local_assign_ai_pending:grade'] = 'Die von der KI vorgeschlagene Bewertung.';
$string['privacy:metadata:local_assign_ai_pending:message'] = 'Die von der KI generierte Feedbacknachricht.';
$string['privacy:metadata:local_assign_ai_pending:rubric_response'] = 'Das von der KI generierte Rubrik-Feedback.';
$string['privacy:metadata:local_assign_ai_pending:status'] = 'Genehmigungsstatus des Feedbacks.';
$string['privacy:metadata:local_assign_ai_pending:submissionid'] = 'Der Abgabeversuch, für den dieses KI-Feedback erstellt wurde.';
$string['privacy:metadata:local_assign_ai_pending:submissionmodified'] = 'Der Änderungszeitpunkt der Abgabe, der bei der Erstellung dieses KI-Feedbacks erfasst wurde.';
$string['privacy:metadata:local_assign_ai_pending:title'] = 'Titel des generierten Feedbacks.';
$string['privacy:metadata:local_assign_ai_pending:userid'] = 'Der Benutzer, für den das KI-Feedback generiert wurde.';
$string['privacy:metadata:local_assign_ai_queue'] = 'Stellt verzögerte KI-Verarbeitungsaufgaben in die Warteschlange.';
$string['privacy:metadata:local_assign_ai_queue:payload'] = 'Die Aufgabendaten, einschließlich der Benutzer- und Kursmodulkennungen der zu verarbeitenden Abgabe.';
$string['processed'] = '{$a} Einreichung(en) erfolgreich verarbeitet.';
$string['processing'] = 'Verarbeitung läuft';
$string['processingerror'] = 'Fehler bei der KI-Überprüfung aufgetreten.';
$string['promptdefaulttext'] = 'Antworte in einem empathischen und motivierenden Ton';
$string['providerupdaterequired'] = 'Assignment AI ist derzeit nicht verfügbar. Bitte wenden Sie sich an die Administration der Website.';
$string['providerupdaterequired_admin'] = 'Assignment AI benötigt den Datacurso-KI-Anbieter (aiprovider_datacurso) 1.7.0 oder neuer. Die installierte Version ist älter, daher ist Assignment AI pausiert, während der Rest der Website weiter funktioniert. Aktualisieren Sie den Datacurso-KI-Anbieter, um Assignment AI zu installieren und zu nutzen.';
$string['qualify'] = 'Bewerten';
$string['queued'] = 'Alle Einreichungen wurden zur KI-Überprüfung in die Warteschlange gestellt. Sie werden in Kürze verarbeitet.';
$string['reloadpage'] = 'Seite neu laden, um die aktualisierten Ergebnisse zu sehen.';
$string['require_approval'] = 'KI-Antwort überprüfen';
$string['retry'] = 'Erneut versuchen';
$string['retryallfailed'] = 'Fehlgeschlagene erneut versuchen';
$string['retryallqueued'] = '{$a} fehlgeschlagene Überprüfung(en) erneut in die Warteschlange gestellt.';
$string['retryqueued'] = 'Überprüfung erneut in die Warteschlange gestellt; sie wird in Kürze verarbeitet.';
$string['review'] = 'Überprüfen';
$string['reviewaidisabled'] = 'Die KI-Überprüfung ist für diese Aufgabe deaktiviert.';
$string['reviewall'] = 'Alle überprüfen';
$string['reviewcancelled'] = 'KI-Überprüfung abgebrochen.';
$string['reviewhistory'] = 'Verlauf der KI-Überprüfung';
$string['reviewnotsubmitted'] = 'Der Abgabeversuch befindet sich nicht im Status „Eingereicht“ und kann daher nicht von der KI überprüft werden.';
$string['reviewwithai'] = 'KI-Überprüfung';
$string['rubricfailed'] = 'Rubrik konnte nach 20 Versuchen nicht eingefügt werden';
$string['rubricmustarray'] = 'Die Rubrik-Antwort muss ein Array sein.';
$string['rubricsuccess'] = 'Rubrik erfolgreich eingefügt';
$string['save'] = 'Speichern';
$string['saveapprove'] = 'Speichern und genehmigen';
$string['skippedfiles_generic'] = 'Die KI konnte einige der angehängten Dateien nicht lesen und hat sie nicht berücksichtigt. Prüfen Sie die Dateien der Abgabe selbst, bevor Sie bewerten.';
$string['skippedfiles_notice'] = 'Die KI konnte diese Dateien nicht lesen und hat sie nicht berücksichtigt: {$a}. Prüfen Sie sie selbst, bevor Sie bewerten.';
$string['status'] = 'Status';
$string['statusapprove'] = 'Genehmigt';
$string['statuserror'] = 'Fehler';
$string['statuspending'] = 'Ausstehend';
$string['statusrejected'] = 'Abgelehnt';
$string['statussuperseded'] = 'Ersetzt (vorheriger Versuch)';
$string['submission_draft'] = 'Entwurf';
$string['submission_new'] = 'Neu';
$string['submission_none'] = 'Keine Einreichung';
$string['submission_submitted'] = 'Eingereicht';
$string['submittedfiles'] = 'Eingereichte Dateien';
$string['superseded'] = 'Ersetzt';
$string['task_process_ai_queue'] = 'Verzögerte Warteschlange von Assign AI verarbeiten';
$string['task_reap_stuck'] = 'Hängengebliebene KI-Einreichungen bereinigen';
$string['task_retry_failed'] = 'Fehlgeschlagene KI-Einreichungen erneut versuchen';
$string['task_send_error_digest'] = 'KI-Fehlerzusammenfassung senden';
$string['task_skipped_plugindisabled'] = 'Assignment AI ist im Datacurso-KI-Anbieter deaktiviert; die Aufgabe wird übersprungen.';
$string['task_skipped_providerupdaterequired'] = 'Assignment AI benötigt den Datacurso-KI-Anbieter 1.7.0 oder neuer; die Aufgabe wird übersprungen, bis der Anbieter aktualisiert ist.';
$string['unexpectederror'] = 'Unerwarteter Fehler: {$a}';
$string['usedelay'] = 'Verzögerte Überprüfung verwenden';
$string['usedelay_help'] = 'Wenn aktiviert, wird die KI-Überprüfung nach einer konfigurierbaren Wartezeit ausgeführt, anstatt sofort zu starten.';
$string['validity'] = 'Gültigkeit';
$string['viewaifeedback'] = 'KI-Feedback anzeigen';
$string['viewdetails'] = 'Details anzeigen';
$string['viewlog'] = 'Protokoll anzeigen';
