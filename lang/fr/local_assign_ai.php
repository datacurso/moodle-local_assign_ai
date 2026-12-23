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
$string['ai_response_language'] = 'Langue des réponses de l\'IA';
$string['ai_response_language_help'] = 'Sélectionnez la langue dans laquelle l\'IA répondra lors de la révision de ce devoir.';
$string['aiconfigheader'] = 'Datacurso Devoirs IA';
$string['aiprompt'] = 'Donnez des consignes à l’IA';
$string['aiprompt_help'] = 'Consignes supplémentaires envoyées à l’IA dans le champ "prompt".';
$string['aistatus'] = 'Statut IA';
$string['aistatus_initial_help'] = 'Envoyez la soumission à l\'IA pour générer une proposition.';
$string['aistatus_initial_short'] = 'Révision IA en attente';
$string['aistatus_pending_help'] = 'La proposition de l\'IA est prête. Ouvrez les détails pour la modifier ou l\'approuver. Si les commentaires de feedback du devoir sont désactivés, utilisez Noter.';
$string['aistatus_pending_short'] = 'En attente d\'approbation';
$string['aistatus_processing_help'] = 'L\'IA traite actuellement cette soumission. Cela peut prendre un moment.';
$string['aistatus_queued_help'] = 'Cette soumission a été mise en file d\'attente et sera traitée sous peu.';
$string['aistatus_queued_short'] = 'en file';
$string['aistatus_waitinglimit_short'] = 'en attente de la limite';
$string['aitaskdone'] = 'Traitement IA terminé. Total des soumissions traitées : {$a}';
$string['aitaskstart'] = 'Traitement des soumissions IA pour le cours : {$a}';
$string['aitaskuserqueued'] = 'Soumission en file d’attente pour l’utilisateur avec ID {$a->id} ({$a->name})';
$string['aiunavailable'] = 'Assign AI est actuellement désactivé pour ce cours.';
$string['altlogo'] = 'Logo Datacurso';
$string['approveall'] = 'Tout approuver';
$string['approveall_skipped'] = '{$a} évaluation(s) n’ont pas été approuvées car l’IA n’a pas pu lire certains fichiers joints. Ouvrez chacune, lisez les fichiers et approuvez-la vous-même. Si les commentaires de feedback du devoir sont désactivés, utilisez Noter.';
$string['approveall_unredacted'] = '{$a} des évaluations approuvées ont été réalisées sans masquer le nom de l’étudiant à l’IA.';
$string['assign_ai:changestatus'] = 'Modifier le statut d’approbation de l’IA';
$string['assign_ai:managetenantsettings'] = 'Gérer les paramètres Assign AI du tenant';
$string['assign_ai:review'] = 'Examiner les suggestions IA pour les devoirs';
$string['assign_ai:viewdetails'] = 'Voir les détails des commentaires IA';
$string['attemptnumber'] = 'Tentative';
$string['autograde'] = 'Approuver automatiquement le retour IA';
$string['autograde_help'] = 'Si activé, les notes et commentaires générés par l\'IA sont appliqués automatiquement aux soumissions des étudiants, sans approbation manuelle.';
$string['autogradegrader'] = 'Évaluateur enregistré pour les approbations automatiques';
$string['autogradegrader_help'] = 'Sélectionnez l\'utilisateur qui sera enregistré comme évaluateur lorsque le retour IA est approuvé automatiquement. Seuls les utilisateurs pouvant noter dans ce cours sont affichés.';
$string['autogradeheld_body'] = 'La note de l’IA du devoir « {$a->assignment} » (étudiant : {$a->student}) n’a pas été publiée. {$a->error}';
$string['autogradeheld_subject'] = 'Note de l’IA en attente de votre vérification : {$a}';
$string['backtocourse'] = 'Retour au cours';
$string['backtoreview'] = 'Retour à la révision IA';
$string['confirm_approve_all'] = 'Approuver toutes les propositions IA actuellement en attente et appliquer leurs notes/commentaires aux étudiants. Voulez-vous continuer ?';
$string['confirm_cancel_review'] = 'Annuler cette révision IA ? Elle reviendra à l’état « En attente » afin que vous puissiez la relancer.';
$string['confirm_review_all'] = 'Envoyer toutes les soumissions marquées "Révision IA en attente" à l\'IA et lancer le traitement. Cela peut prendre quelques minutes. Voulez-vous continuer ?';
$string['current'] = 'Actuel';
$string['defaultautograde'] = 'Approuver automatiquement le retour IA par défaut';
$string['defaultautograde_desc'] = 'Définit la valeur par défaut pour les nouveaux devoirs.';
$string['defaultdelayminutes'] = 'Délai d’attente par défaut (minutes)';
$string['defaultdelayminutes_desc'] = 'Délai par défaut utilisé lorsque la révision différée est activée.';
$string['defaultenableai'] = 'Activer l’IA';
$string['defaultenableai_desc'] = 'Contrôle la disponibilité globale de l’IA pour les devoirs. Si désactivée, l’IA est mise en pause pour tous les devoirs sans modifier leur configuration enregistrée ; une fois réactivée, chaque devoir reprend avec sa configuration d’origine.';
$string['defaultprompt'] = 'Donnez des consignes à l’IA par défaut';
$string['defaultprompt_desc'] = 'Ce texte est utilisé par défaut et envoyé dans le champ "prompt". Il peut être surchargé pour chaque devoir.';
$string['defaultusedelay'] = 'Utiliser une révision différée par défaut';
$string['defaultusedelay_desc'] = 'Définit si la révision différée est activée par défaut pour les nouveaux devoirs.';
$string['delayminutes'] = 'Délai d’attente (minutes)';
$string['delayminutes_help'] = 'Nombre de minutes à attendre après la publication de l’étudiant avant d’exécuter la révision par IA.';
$string['downloadlog'] = 'Télécharger le journal';
$string['edited'] = 'Modifié';
$string['editgrade'] = 'Modifier la note';
$string['editingtenant'] = 'Vous modifiez la configuration globale du locataire : {$a}';
$string['email'] = 'E-mail';
$string['enableai'] = 'Activer l’IA';
$string['enableai_global_disabled_notice'] = 'L’activation de l’IA pour ce devoir n’est pas disponible, car elle a été désactivée globalement par un administrateur.';
$string['enableai_help'] = 'Si désactivé, les autres options de cette section ne sont pas affichées pour ce devoir.';
$string['error_advancedresponsemissing'] = 'Le devoir est évalué avec une méthode avancée ({$a}), mais la réponse de l’IA ne contient aucune donnée pour cette méthode. La note n’a pas été appliquée.';
$string['error_file_too_large'] = 'Le fichier « {$a->file} » ({$a->size} Mo) dépasse la taille maximale autorisée par fichier pour la révision par IA ({$a->limit} Mo). Demandez à l\'étudiant d\'en réduire la taille (par exemple, en exportant le PDF avec une qualité inférieure) et de le soumettre à nouveau.';
$string['error_generic'] = 'La révision par IA a échoué. Consultez le journal de l’historique IA pour plus de détails.';
$string['error_guidemismatch'] = 'La réponse de l’IA ne correspond pas au guide d’évaluation de ce devoir. La note n’a pas été appliquée. Critères sans correspondance : {$a}';
$string['error_inconsistent_evaluation'] = 'Les évaluations de l\'IA pour cette remise étaient incohérentes ; notez-la manuellement.';
$string['error_needsreview_generic'] = 'L\'IA n\'a pas pu évaluer cette remise ; notez-la manuellement.';
$string['error_payload_too_large'] = 'Les fichiers soumis ({$a->total} Mo) dépassent la taille maximale autorisée pour la révision par IA ({$a->limit} Mo). Demandez à l\'étudiant de réduire leur taille.';
$string['error_processing_timeout'] = 'Le traitement a expiré sans réponse ; veuillez réessayer.';
$string['error_rubricmismatch'] = 'La réponse de l’IA ne correspond pas à la grille d’évaluation de ce devoir. La note n’a pas été appliquée. Critères sans correspondance : {$a}';
$string['error_service_payload_rejected'] = 'Le service d\'IA a rejeté les fichiers soumis car ils sont trop volumineux. Demandez à l\'étudiant d\'en réduire la taille (par exemple, en diminuant la qualité des images ou des PDF) et de les soumettre à nouveau.';
$string['error_student_inactive'] = 'L\'étudiant n\'est plus actif dans cette activité (non inscrit, ou inscription ou compte suspendu) : le travail n\'a pas été envoyé à l\'IA.';
$string['error_unreadable_file'] = 'L\'IA n\'a pas pu lire le fichier soumis ; notez la remise manuellement.';
$string['errordigest_footer'] = 'Vous recevez ce message car votre adresse figure dans les paramètres de notification des erreurs d’Assign AI.';
$string['errordigest_group'] = '{$a->course} / {$a->activity} - {$a->kind} : {$a->count} remise(s)';
$string['errordigest_intro'] = 'Les erreurs de révision IA suivantes nécessitent votre attention :';
$string['errordigest_kind_failed'] = 'Échec de la révision IA';
$string['errordigest_kind_filetoolarge'] = 'Un fichier est trop volumineux';
$string['errordigest_kind_inconsistent'] = 'Évaluations IA incohérentes, révision manuelle nécessaire';
$string['errordigest_kind_payloadtoolarge'] = 'Fichiers remis trop volumineux';
$string['errordigest_kind_servicerejected'] = 'Le service IA a rejeté les fichiers car trop volumineux';
$string['errordigest_kind_unreadable'] = 'Fichier illisible, révision manuelle nécessaire';
$string['errordigest_more'] = '... et {$a} autre(s) groupe(s) qui seront signalés dans le prochain résumé.';
$string['errordigest_subject'] = '{$a->site} : {$a->count} erreur(s) de révision IA nécessitent votre attention';
$string['errornotifyemails'] = 'Adresses e-mail de notification';
$string['errornotifyemails_desc'] = 'Une adresse e-mail par ligne (les virgules et points-virgules sont aussi acceptés), jusqu’à 10. Chaque adresse reçoit son propre e-mail séparé ; les adresses ne sont donc pas exposées les unes aux autres. Le résumé est envoyé toutes les 10 minutes et uniquement lorsqu’il y a de nouvelles erreurs. Il contient seulement le cours, l’activité, le type d’erreur, le nombre de remises concernées et un lien vers l’historique IA.';
$string['errornotifyemails_invalid'] = 'Ces adresses ne sont pas valides : {$a}';
$string['errornotifyemails_toomany'] = 'Trop d’adresses : {$a} au maximum sont autorisées.';
$string['errornotifyenabled'] = 'Envoyer par e-mail des résumés des erreurs IA';
$string['errornotifyenabled_desc'] = 'Envoie aux administrateurs par e-mail un résumé des erreurs IA, regroupées par cours et activité, au plus toutes les 10 minutes. Il couvre les échecs définitifs et les remises nécessitant une révision manuelle. Aucun nom d’étudiant, nom de fichier ni détail d’erreur n’est inclus.';
$string['errorparsingguide'] = 'Erreur lors de l’analyse de la réponse du guide d’évaluation : {$a}';
$string['errorparsingrubric'] = 'Erreur lors de l’analyse de la réponse de la grille : {$a}';
$string['eventsubmissionsenttoai'] = 'Remise envoyée au service d\'IA';
$string['eventsubmissionsenttoai_desc'] = 'L\'utilisateur avec l\'identifiant \'{$a->userid}\' a envoyé la remise de l\'utilisateur avec l\'identifiant \'{$a->relateduserid}\' au point de terminaison \'{$a->endpoint}\' du service d\'IA dans le devoir avec l\'identifiant de module de cours \'{$a->cmid}\'. Résultat : {$a->result}.';
$string['feedbackcomments'] = 'Commentaires';
$string['feedbackcommentsfull'] = 'Commentaires de retour';
$string['fullname'] = 'Nom complet';
$string['grade'] = 'Note';
$string['gradesuccess'] = 'Note injectée avec succès';
$string['gradingfailed_body'] = 'L’évaluation par IA du devoir « {$a->assignment} » (étudiant : {$a->student}) a échoué et les nouvelles tentatives automatiques sont épuisées. Dernière erreur : {$a->error}';
$string['gradingfailed_subject'] = 'Échec de l’évaluation par IA : {$a}';
$string['invalidpendingrecord'] = 'L’enregistrement IA n’appartient pas à ce devoir.';
$string['lastmodified'] = 'Dernière modification';
$string['limitwait_after'] = 'après {$a}';
$string['limitwait_body'] = 'Les évaluations IA du devoir "{$a->assignment}" ont atteint la limite de requêtes IA. Les remises en attente n\'ont pas été marquées comme échouées : elles attendent et seront renvoyées automatiquement {$a->when}. Vous les voyez avec le statut "en attente de la limite" sur la page de révision.';
$string['limitwait_link'] = 'Ouvrir la page de révision';
$string['limitwait_status'] = 'En attente de la limite de requêtes IA. Un nouvel essai aura lieu automatiquement {$a}.';
$string['limitwait_subject'] = 'Évaluation IA en attente : {$a}';
$string['log'] = 'Journal';
$string['logdetails'] = 'Détails du journal IA';
$string['logerror'] = 'Erreur';
$string['logfailed'] = 'Échec';
$string['logrubriccriterionbyid'] = 'correspondance par id ({$a})';
$string['logrubriccriterionbyname'] = 'correspondance par nom (id du critère {$a})';
$string['logrubriccriterionnotmatched'] = 'AUCUNE correspondance';
$string['logrubricdiagfailed'] = 'Le diagnostic de correspondance de la grille d\'évaluation n\'a pas pu être généré.';
$string['logrubricfailurereason'] = 'raison : {$a}';
$string['logrubricinvalidjson'] = 'Le JSON de grille d\'évaluation stocké n\'est pas valide :';
$string['logrubricjson'] = 'JSON de la grille d\'évaluation (réponse de l\'IA)';
$string['logrubriclevelbyid'] = 'id de niveau {$a}';
$string['logrubriclevelbypoints'] = 'id de niveau {$a} (correspondance par points)';
$string['logrubriclevelnotmatched'] = 'niveau SANS correspondance';
$string['logrubricmatchfailed'] = 'Correspondance de la grille : ÉCHEC ({$a->matched}/{$a->total})';
$string['logrubricmatchok'] = 'Correspondance de la grille : OK ({$a->matched}/{$a->total})';
$string['logrubricmodelegacy'] = 'Mode de correspondance : hérité (enregistrement sans ids, enregistré par une version antérieure du plugin ou du service d\'IA)';
$string['logrubricmodestrict'] = 'Mode de correspondance : strict (l\'enregistrement inclut des ids Moodle)';
$string['logrubricnodefinition'] = 'Aucune définition de grille d\'évaluation n\'est disponible pour la correspondance ; seul le JSON stocké est affiché.';
$string['logsuccess'] = 'Succès';
$string['manytasksreviewed'] = '{$a} tâches examinées';
$string['messageprovider:gradingfailed'] = 'Notifications d’échec de l’évaluation par IA';
$string['missingtaskparams'] = 'Paramètres de tâche manquants. Impossible de démarrer le traitement IA en lot.';
$string['modaltitle'] = 'Retour IA';
$string['namesnothidden_notice'] = 'Les noms et les adresses e-mail n’ont pas pu être masqués avant que l’IA lise ce travail. Vérifiez vous-même le résultat avant d’approuver ou de noter.';
$string['nopermissiontochangestatus'] = 'Vous n’avez pas l’autorisation d’enregistrer ou d’approuver les modifications des révisions IA. Vous pouvez uniquement consulter les détails.';
$string['norecords'] = 'Aucun enregistrement trouvé';
$string['nostatus'] = 'Aucun retour';
$string['nosubmissions'] = 'Aucune soumission trouvée à traiter.';
$string['notasksfound'] = 'Aucune tâche à examiner';
$string['notenantselected'] = 'Aucun locataire n’est sélectionné. Utilisez le sélecteur de locataire pour choisir le locataire à configurer. D’ici là, les valeurs affichées sont celles par défaut du plugin et elles ne peuvent pas être enregistrées.';
$string['onetaskreviewed'] = '1 tâche examinée';
$string['overredacted_notice'] = 'Le service d’IA a masqué une partie anormalement grande de ce travail en protégeant le nom de l’étudiant ; le résultat peut donc ne pas refléter ce qui a été écrit. Lisez la remise avant de noter.';
$string['pluginname'] = 'Assignment IA';
$string['privacy:metadata:datacurso_ai'] = 'Les données de la remise sont envoyées au fournisseur d’IA Datacurso pour générer notes et retours. Seuls les champs listés ici quittent le site, et les identifiants sont pseudonymisés ou remplacés par des valeurs neutres, sauf que les noms de l’étudiant sont envoyés avec le texte ou les fichiers de la remise, uniquement pour que le service puisse les masquer. La durée de conservation et le lieu de stockage de ces données sont régis par le service d’IA de Datacurso : Data Curso LLC traite ces données pour le compte du site, via le Datacurso AI Provider. Le service ne stocke pas les remises : il les traite en mémoire et les transmet au modèle d’IA externe, dont la conservation suit ses propres conditions. Ce qui est conservé est lié au pseudonyme envoyé avec la demande : les compteurs des limites jusqu’à la fin de leur fenêtre, les requêtes sans signature valide pendant 90 jours et le détail de consommation, qui perd le pseudonyme à 90 jours et est supprimé à 400 jours. Le Datacurso AI Provider efface et exporte ces enregistrements via l’API de confidentialité de Moodle. Le registre de crédits de la boutique de licences est conservé tant que la licence existe ; son accès ou son effacement se demande au support de Datacurso sur https://shop.datacurso.com.';
$string['privacy:metadata:datacurso_ai:assessment_guide'] = 'La définition du guide d’évaluation (critères, descriptions et notes maximales), lorsque le devoir en utilise un.';
$string['privacy:metadata:datacurso_ai:assignment_activity_instructions'] = 'Les consignes de l’activité rédigées par l’enseignant.';
$string['privacy:metadata:datacurso_ai:assignment_description'] = 'La description du devoir rédigée par l’enseignant.';
$string['privacy:metadata:datacurso_ai:assignment_title'] = 'Un marqueur neutre ([ASSIGNMENT]) à la place du nom du devoir.';
$string['privacy:metadata:datacurso_ai:course'] = 'Un marqueur neutre ([COURSE]) à la place du nom du cours.';
$string['privacy:metadata:datacurso_ai:course_id'] = 'Une valeur neutre (0) à la place de l’identifiant du cours.';
$string['privacy:metadata:datacurso_ai:lang'] = 'La langue demandée pour le retour.';
$string['privacy:metadata:datacurso_ai:maximum_grade'] = 'La note maximale, ou le nombre de points de l’échelle.';
$string['privacy:metadata:datacurso_ai:prompt'] = 'Les consignes de notation supplémentaires rédigées par l’enseignant pour le devoir.';
$string['privacy:metadata:datacurso_ai:redaction_terms'] = 'Les noms de l’étudiant, envoyés avec le texte ou les fichiers de la remise et seulement pour que le service les masque en mémoire avant que le modèle d’IA lise le travail ; ils ne sont pas conservés. Les adresses e-mail écrites dans le texte sont également masquées. Les noms visibles dans les images, les pages numérisées, l’audio et la vidéo, ainsi que les identifiants ou numéros d’identification écrits dans le texte, ne sont pas masqués.';
$string['privacy:metadata:datacurso_ai:rubric'] = 'La définition de la grille critériée (critères et niveaux), lorsque le devoir en utilise une.';
$string['privacy:metadata:datacurso_ai:student_name'] = 'Un marqueur ([STUDENT_NAME]) à la place du nom complet de l’étudiant.';
$string['privacy:metadata:datacurso_ai:submission_assign'] = 'Le texte en ligne de la remise.';
$string['privacy:metadata:datacurso_ai:submission_files'] = 'Les fichiers joints à la remise, uniquement lorsque l’étudiant a déposé des fichiers, sous des noms neutres. Le texte des PDF, documents de traitement de texte, présentations et fichiers texte est caviardé ; les images, pages numérisées, images dans les documents, l’audio et la vidéo ne le sont pas. Les feuilles de calcul sont caviardées de la même façon lorsque le service peut les convertir et, sinon, ne sont pas envoyées ; les archives et fichiers illisibles ne sont pas envoyés au modèle d’IA.';
$string['privacy:metadata:datacurso_ai:tenant_id'] = 'Le numéro du locataire Workplace dont la requête utilise la licence. La connexion Datacurso partagée (aiprovider_datacurso) l’ajoute à la requête ; ce plugin ne le définit pas.';
$string['privacy:metadata:datacurso_ai:userid'] = 'Un jeton pseudonyme, propre au site, dérivé de l’identifiant du réviseur (enseignant ou évaluateur) ; l’identifiant utilisateur Moodle n’est pas envoyé. Le titulaire de ce pseudonyme est l’enseignant qui a demandé la révision (ou l’évaluateur configuré), et non l’étudiant ; l’identifiant de l’étudiant n’est utilisé qu’en dernier recours, faute de l’un et de l’autre.';
$string['privacy:metadata:local_assign_ai_config'] = 'Stocke la configuration IA par devoir.';
$string['privacy:metadata:local_assign_ai_config:assignmentid'] = 'Le devoir auquel appartient la configuration.';
$string['privacy:metadata:local_assign_ai_config:autograde'] = 'Si les notes et les commentaires générés par l’IA sont appliqués automatiquement sans validation de l’enseignant.';
$string['privacy:metadata:local_assign_ai_config:delayminutes'] = 'Le nombre de minutes d’attente avant l’envoi d’une remise au service d’IA.';
$string['privacy:metadata:local_assign_ai_config:enableai'] = 'Si la révision par l’IA est activée pour le devoir.';
$string['privacy:metadata:local_assign_ai_config:graderid'] = 'L’utilisateur enregistré comme évaluateur pour les notes appliquées par l’IA.';
$string['privacy:metadata:local_assign_ai_config:lang'] = 'La langue demandée pour les commentaires générés par l’IA.';
$string['privacy:metadata:local_assign_ai_config:prompt'] = 'Les consignes d’évaluation supplémentaires rédigées par l’enseignant et envoyées au service d’IA.';
$string['privacy:metadata:local_assign_ai_config:timecreated'] = 'La date de création de la configuration.';
$string['privacy:metadata:local_assign_ai_config:timemodified'] = 'La date de dernière modification de la configuration.';
$string['privacy:metadata:local_assign_ai_config:usedelay'] = 'Si le traitement des remises par l’IA est différé.';
$string['privacy:metadata:local_assign_ai_config:usermodified'] = 'L’utilisateur ayant modifié la configuration en dernier.';
$string['privacy:metadata:local_assign_ai_pending'] = 'Stocke les retours IA en attente d’approbation.';
$string['privacy:metadata:local_assign_ai_pending:approval_token'] = 'Jeton unique utilisé pour le suivi des approbations.';
$string['privacy:metadata:local_assign_ai_pending:assessment_guide_response'] = 'Le retour du guide d’évaluation généré par l’IA.';
$string['privacy:metadata:local_assign_ai_pending:assignmentid'] = 'Le devoir auquel ce retour IA correspond.';
$string['privacy:metadata:local_assign_ai_pending:attemptnumber'] = 'Le numéro de la tentative de soumission auquel se rapporte ce retour IA.';
$string['privacy:metadata:local_assign_ai_pending:courseid'] = 'Le cours associé à ce retour.';
$string['privacy:metadata:local_assign_ai_pending:edited'] = 'Indique si cette évaluation reflète une modification de la soumission par l’étudiant.';
$string['privacy:metadata:local_assign_ai_pending:errormessage'] = 'L’erreur signalée lorsque le traitement IA a échoué.';
$string['privacy:metadata:local_assign_ai_pending:errornotifiedtime'] = 'Moment où cet enregistrement a été inclus pour la dernière fois dans l’e-mail de résumé des erreurs pour les administrateurs.';
$string['privacy:metadata:local_assign_ai_pending:grade'] = 'La note proposée générée par l’IA.';
$string['privacy:metadata:local_assign_ai_pending:message'] = 'Le message de retour généré par l’IA.';
$string['privacy:metadata:local_assign_ai_pending:rubric_response'] = 'Le retour de grille généré par l’IA.';
$string['privacy:metadata:local_assign_ai_pending:status'] = 'Statut d’approbation du retour.';
$string['privacy:metadata:local_assign_ai_pending:submissionid'] = 'La tentative de soumission pour laquelle ce retour IA a été généré.';
$string['privacy:metadata:local_assign_ai_pending:submissionmodified'] = 'La date de modification de la soumission enregistrée lors de la génération de ce retour IA.';
$string['privacy:metadata:local_assign_ai_pending:title'] = 'Titre du retour généré.';
$string['privacy:metadata:local_assign_ai_pending:userid'] = 'L’utilisateur pour lequel le retour IA a été généré.';
$string['privacy:metadata:local_assign_ai_queue'] = 'Met en file d’attente les tâches de traitement IA différé.';
$string['privacy:metadata:local_assign_ai_queue:payload'] = 'Les données de la tâche, incluant les identifiants d’utilisateur et de module de cours de la remise à traiter.';
$string['processed'] = '{$a} soumission(s) traitée(s) avec succès.';
$string['processing'] = 'Traitement en cours';
$string['processingerror'] = 'Une erreur s’est produite lors du traitement IA.';
$string['promptdefaulttext'] = 'Réponds avec un ton empathique et motivant';
$string['providerupdaterequired'] = 'Assignment IA n\'est pas disponible pour le moment. Veuillez contacter l\'administrateur du site.';
$string['providerupdaterequired_admin'] = 'Assignment IA nécessite le fournisseur d\'IA Datacurso (aiprovider_datacurso) 1.7.0 ou ultérieur. La version installée est plus ancienne : Assignment IA est en pause et le reste du site continue de fonctionner. Mettez à jour le fournisseur d\'IA Datacurso pour installer et utiliser Assignment IA.';
$string['qualify'] = 'Noter';
$string['queued'] = 'Toutes les soumissions ont été placées en file d’attente pour révision IA. Elles seront traitées sous peu.';
$string['reloadpage'] = 'Rechargez la page pour voir les résultats mis à jour.';
$string['require_approval'] = 'Vérifier la réponse de l’IA';
$string['retry'] = 'Réessayer';
$string['retryallfailed'] = 'Réessayer les échecs';
$string['retryallqueued'] = '{$a} révision(s) en échec remise(s) en file d’attente.';
$string['retryqueued'] = 'Révision remise en file d’attente ; elle sera traitée sous peu.';
$string['review'] = 'Examiner';
$string['reviewaidisabled'] = 'La révision IA est désactivée pour ce devoir.';
$string['reviewall'] = 'Tout examiner';
$string['reviewcancelled'] = 'Révision IA annulée.';
$string['reviewhistory'] = 'Historique de révision IA';
$string['reviewnotsubmitted'] = 'La tentative de soumission n’est pas à l’état « Soumis » ; elle ne peut donc pas être révisée par l’IA.';
$string['reviewwithai'] = 'Révision IA';
$string['rubricfailed'] = 'Impossible d’injecter la grille après 20 tentatives';
$string['rubricmustarray'] = 'La réponse de la grille doit être un tableau.';
$string['rubricsuccess'] = 'Grille injectée avec succès';
$string['save'] = 'Enregistrer';
$string['saveapprove'] = 'Enregistrer et approuver';
$string['skippedfiles_generic'] = 'L’IA n’a pas pu lire certains des fichiers joints et ne les a pas pris en compte. Vérifiez vous-même les fichiers de la remise avant de noter.';
$string['skippedfiles_notice'] = 'L’IA n’a pas pu lire ces fichiers et ne les a pas pris en compte : {$a}. Vérifiez-les vous-même avant de noter.';
$string['status'] = 'Statut';
$string['statusapprove'] = 'Approuvé';
$string['statuserror'] = 'Erreur';
$string['statuspending'] = 'En attente';
$string['statusrejected'] = 'Rejeté';
$string['statussuperseded'] = 'Remplacé (tentative précédente)';
$string['submission_draft'] = 'Brouillon';
$string['submission_new'] = 'Nouveau';
$string['submission_none'] = 'Aucune soumission';
$string['submission_submitted'] = 'Soumis';
$string['submittedfiles'] = 'Fichiers soumis';
$string['superseded'] = 'Remplacé';
$string['task_process_ai_queue'] = 'Traiter la file d’attente différée d’Assign AI';
$string['task_reap_stuck'] = 'Nettoyer les soumissions IA bloquées';
$string['task_retry_failed'] = 'Réessayer les soumissions IA en échec';
$string['task_send_error_digest'] = 'Envoyer le résumé des erreurs IA';
$string['task_skipped_plugindisabled'] = 'Assignment IA est désactivé dans le fournisseur d\'IA Datacurso ; la tâche est ignorée.';
$string['task_skipped_providerupdaterequired'] = 'Assignment IA nécessite le fournisseur d\'IA Datacurso 1.7.0 ou ultérieur ; la tâche est ignorée jusqu\'à la mise à jour du fournisseur.';
$string['unexpectederror'] = 'Erreur inattendue : {$a}';
$string['usedelay'] = 'Utiliser une révision différée';
$string['usedelay_help'] = 'Si activé, la révision par IA sera exécutée après un délai configurable au lieu d’être exécutée immédiatement.';
$string['validity'] = 'Validité';
$string['viewaifeedback'] = 'Voir le retour IA';
$string['viewdetails'] = 'Voir les détails';
$string['viewlog'] = 'Voir le journal';
