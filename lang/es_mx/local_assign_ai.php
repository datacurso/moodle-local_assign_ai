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

$string['actions'] = 'Acciones';
$string['ai_response_language'] = 'Idioma de respuesta de la IA';
$string['ai_response_language_help'] = 'Selecciona el idioma en el que la IA responderá al revisar esta tarea.';
$string['aiconfigheader'] = 'Datacurso Tareas IA';
$string['aiprompt'] = 'Dale indicaciones a la IA';
$string['aiprompt_help'] = 'Indicaciones adicionales que se envían a la IA en el campo "prompt".';
$string['aistatus'] = 'Estado IA';
$string['aistatus_initial_help'] = 'Envía la entrega a la IA para que genere una propuesta.';
$string['aistatus_initial_short'] = 'Pendiente de revisión IA';
$string['aistatus_pending_help'] = 'La propuesta de la IA está lista. Abre los detalles para editarla o aprobarla. Si la tarea tiene desactivados los comentarios de retroalimentación, usa Calificar.';
$string['aistatus_pending_short'] = 'Pendiente de aprobación';
$string['aistatus_processing_help'] = 'La IA está procesando esta entrega. Esto puede tardar un poco.';
$string['aistatus_queued_help'] = 'Esta entrega se ha puesto en cola y comenzará a procesarse pronto.';
$string['aistatus_queued_short'] = 'en cola';
$string['aistatus_waitinglimit_short'] = 'esperando el límite';
$string['aitaskdone'] = 'Procesamiento de IA completado. Total de envíos procesados: {$a}';
$string['aitaskstart'] = 'Procesando envíos de IA para el curso: {$a}';
$string['aitaskuserqueued'] = 'Envío en cola para el usuario con ID {$a->id} ({$a->name})';
$string['aiunavailable'] = 'Assign AI está deshabilitado actualmente para este curso.';
$string['altlogo'] = 'Logo Datacurso';
$string['approveall'] = 'Aprobar todos';
$string['approveall_skipped'] = '{$a} revisión(es) no se aprobaron porque la IA no pudo leer algunos archivos adjuntos. Abre cada una, lee los archivos y apruébala. Si la tarea tiene desactivados los comentarios de retroalimentación, usa Calificar.';
$string['approveall_unredacted'] = '{$a} de las revisiones aprobadas se hicieron sin ocultar a la IA el nombre del estudiante.';
$string['assign_ai:changestatus'] = 'Cambiar el estado de aprobación de IAs';
$string['assign_ai:managetenantsettings'] = 'Gestionar la configuración de Assign AI del tenant';
$string['assign_ai:review'] = 'Revisar las sugerencias de IA para las tareas';
$string['assign_ai:viewdetails'] = 'Ver detalles de comentarios de IA';
$string['attemptnumber'] = 'Intento';
$string['autograde'] = 'Aprobar automáticamente la retroalimentación de IA';
$string['autograde_help'] = 'Si está habilitado, las calificaciones y comentarios generados por la IA se aplican automáticamente a los envíos del estudiante sin que el docente intervenga.';
$string['autogradegrader'] = 'Usuario calificador para aprobaciones automáticas';
$string['autogradegrader_help'] = 'Selecciona al usuario que se registrará como calificador cuando la retroalimentación de IA se apruebe automáticamente. Solo se listan usuarios con permiso para calificar en este curso.';
$string['autogradeheld_body'] = 'No se publicó la calificación de IA de la tarea "{$a->assignment}" (estudiante: {$a->student}). {$a->error}';
$string['autogradeheld_subject'] = 'Calificación de IA pendiente de tu revisión: {$a}';
$string['backtocourse'] = 'Regresar al curso';
$string['backtoreview'] = 'Volver a Revisión con IA';
$string['confirm_approve_all'] = 'Aprobar todas las propuestas de IA pendientes y aplicar sus calificaciones/comentarios a los estudiantes. No se puede deshacer desde aquí. ¿Deseas continuar?';
$string['confirm_cancel_review'] = '¿Cancelar esta revisión de IA? Volverá al estado pendiente para que puedas reintentarla.';
$string['confirm_review_all'] = 'Enviar todas las entregas marcadas como "Pendiente de revisión IA" a la IA y comenzar el procesamiento. Esto puede tardar unos minutos. ¿Deseas continuar?';
$string['current'] = 'Actual';
$string['defaultautograde'] = 'Aprobar automáticamente la retroalimentación de IA por defecto';
$string['defaultautograde_desc'] = 'Define el valor por defecto para tareas nuevas.';
$string['defaultdelayminutes'] = 'Tiempo de espera por defecto (minutos)';
$string['defaultdelayminutes_desc'] = 'Tiempo de espera por defecto cuando la revisión diferida está habilitada.';
$string['defaultenableai'] = 'Habilitar IA';
$string['defaultenableai_desc'] = 'Controla la disponibilidad global de IA en las tareas. Si se deshabilita, la IA se pausa en todas las tareas sin modificar su configuración almacenada; al volver a habilitarla, cada tarea retoma su configuración original.';
$string['defaultprompt'] = 'Dale indicaciones a la IA por defecto';
$string['defaultprompt_desc'] = 'Este texto se usará por defecto.';
$string['defaultusedelay'] = 'Usar revisión diferida por defecto';
$string['defaultusedelay_desc'] = 'Define si la revisión diferida queda habilitada por defecto en tareas nuevas.';
$string['delayminutes'] = 'Tiempo de espera (minutos)';
$string['delayminutes_help'] = 'Cantidad de minutos que se debe esperar después de que el estudiante publique antes de ejecutar la revisión con IA.';
$string['downloadlog'] = 'Descargar registro';
$string['edited'] = 'Editado';
$string['editgrade'] = 'Editar calificación';
$string['editingtenant'] = 'Estás editando la configuración global del tenant: {$a}';
$string['email'] = 'Correo electrónico';
$string['enableai'] = 'Habilitar IA';
$string['enableai_global_disabled_notice'] = 'La activación de IA para esta tarea no está disponible porque un administrador la ha deshabilitado de manera global.';
$string['enableai_help'] = 'Si está deshabilitado, no se mostrarán las demás opciones de esta sección para esta tarea.';
$string['error_advancedresponsemissing'] = 'La tarea se califica con un método avanzado ({$a}) pero la respuesta de la IA no contiene datos para ese método. La calificación no se aplicó.';
$string['error_file_too_large'] = 'El archivo "{$a->file}" ({$a->size} MB) supera el tamaño máximo permitido por archivo para la revisión con IA ({$a->limit} MB). Pide al estudiante que reduzca su tamaño (por ejemplo, exportando el PDF con una calidad menor) y que lo entregue de nuevo.';
$string['error_generic'] = 'La revisión con IA falló. Consulta el registro del historial de IA para más detalles.';
$string['error_guidemismatch'] = 'La respuesta de la IA no coincide con la guía de evaluación de esta tarea. La calificación no se aplicó. Criterios sin coincidencia: {$a}';
$string['error_inconsistent_evaluation'] = 'Las evaluaciones de la IA de esta entrega fueron inconsistentes; revísala manualmente.';
$string['error_needsreview_generic'] = 'La IA no pudo evaluar esta entrega; revísala manualmente.';
$string['error_payload_too_large'] = 'Los archivos entregados ({$a->total} MB) superan el tamaño máximo permitido para la revisión con IA ({$a->limit} MB). Pide al estudiante que reduzca su tamaño.';
$string['error_processing_timeout'] = 'El procesamiento superó el tiempo límite sin respuesta; reinténtalo.';
$string['error_rubricmismatch'] = 'La respuesta de la IA no coincide con la rúbrica de esta tarea. La calificación no se aplicó. Criterios sin coincidencia: {$a}';
$string['error_service_payload_rejected'] = 'El servicio de IA rechazó los archivos entregados porque son demasiado grandes. Pide al estudiante que reduzca su tamaño (por ejemplo, bajando la calidad de las imágenes o los PDF) y que los entregue de nuevo.';
$string['error_student_inactive'] = 'El estudiante ya no está activo en esta actividad (sin inscripción, o con la inscripción o la cuenta suspendida), por lo que la entrega no se envió a la IA.';
$string['error_unreadable_file'] = 'La IA no pudo leer el archivo entregado; revísalo manualmente.';
$string['errordigest_footer'] = 'Recibes este mensaje porque tu dirección figura en la configuración de notificación de errores de Assign AI.';
$string['errordigest_group'] = '{$a->course} / {$a->activity} - {$a->kind}: {$a->count} entrega(s)';
$string['errordigest_intro'] = 'Los siguientes errores de revisión con IA requieren atención:';
$string['errordigest_kind_failed'] = 'Falló la revisión con IA';
$string['errordigest_kind_filetoolarge'] = 'Un archivo es demasiado grande';
$string['errordigest_kind_inconsistent'] = 'Evaluaciones de IA inconsistentes, requiere revisión manual';
$string['errordigest_kind_payloadtoolarge'] = 'Archivos entregados demasiado grandes';
$string['errordigest_kind_servicerejected'] = 'El servicio de IA rechazó los archivos por ser demasiado grandes';
$string['errordigest_kind_unreadable'] = 'Archivo ilegible, requiere revisión manual';
$string['errordigest_more'] = '... y {$a} grupo(s) más que se informarán en el próximo resumen.';
$string['errordigest_subject'] = '{$a->site}: {$a->count} error(es) de revisión con IA requieren atención';
$string['errornotifyemails'] = 'Correos electrónicos de notificación';
$string['errornotifyemails_desc'] = 'Una dirección de correo por línea (también se aceptan comas y punto y coma), hasta 10. Cada dirección recibe su propio correo por separado, por lo que las direcciones no se exponen entre sí. El resumen se envía cada 10 minutos y solo cuando hay errores nuevos. Contiene únicamente el curso, la actividad, el tipo de error, el número de entregas afectadas y un enlace al historial de IA.';
$string['errornotifyemails_invalid'] = 'Estas direcciones no son válidas: {$a}';
$string['errornotifyemails_toomany'] = 'Demasiadas direcciones: se permiten como máximo {$a}.';
$string['errornotifyenabled'] = 'Enviar por correo resúmenes de errores de IA';
$string['errornotifyenabled_desc'] = 'Envía a los administradores por correo un resumen de los errores de IA, agrupados por curso y actividad, como máximo cada 10 minutos. Incluye los fallos definitivos y las entregas que requieren revisión manual. No se incluyen nombres de estudiantes, nombres de archivos ni detalles del error.';
$string['errorparsingguide'] = 'Error al analizar la respuesta de la guía de evaluación: {$a}';
$string['errorparsingrubric'] = 'Error al analizar la respuesta de la rúbrica: {$a}';
$string['eventsubmissionsenttoai'] = 'Entrega enviada al servicio de IA';
$string['eventsubmissionsenttoai_desc'] = 'El usuario con id \'{$a->userid}\' envió la entrega del usuario con id \'{$a->relateduserid}\' al endpoint del servicio de IA \'{$a->endpoint}\' en la tarea con id de módulo de curso \'{$a->cmid}\'. Resultado: {$a->result}.';
$string['feedbackcomments'] = 'Comentarios';
$string['feedbackcommentsfull'] = 'Comentarios de retroalimentación';
$string['fullname'] = 'Nombre completo';
$string['grade'] = 'Calificación';
$string['gradesuccess'] = 'Calificación inyectada con éxito';
$string['gradingfailed_body'] = 'La calificación por IA de la tarea "{$a->assignment}" (estudiante: {$a->student}) falló y se agotaron los reintentos automáticos. Último error: {$a->error}';
$string['gradingfailed_subject'] = 'Falló la calificación por IA: {$a}';
$string['invalidpendingrecord'] = 'El registro de IA no pertenece a esta tarea.';
$string['lastmodified'] = 'Última modificación';
$string['limitwait_after'] = 'después del {$a}';
$string['limitwait_body'] = 'Las revisiones con IA de la tarea "{$a->assignment}" alcanzaron el límite de solicitudes de IA. Las entregas pendientes no se marcaron como fallidas: esperan y se envían de nuevo automáticamente {$a->when}. Puedes verlas con el estado "esperando el límite" en la página de revisión.';
$string['limitwait_link'] = 'Abrir la página de revisión';
$string['limitwait_status'] = 'Esperando el límite de solicitudes de IA. Se intentará de nuevo automáticamente {$a}.';
$string['limitwait_subject'] = 'Revisión con IA en espera: {$a}';
$string['log'] = 'Registro';
$string['logdetails'] = 'Detalle del registro de IA';
$string['logerror'] = 'Error';
$string['logfailed'] = 'Fallido';
$string['logrubriccriterionbyid'] = 'coincide por id ({$a})';
$string['logrubriccriterionbyname'] = 'coincide por nombre (id de criterio {$a})';
$string['logrubriccriterionnotmatched'] = 'SIN coincidencia';
$string['logrubricdiagfailed'] = 'No se pudo generar el diagnóstico de coincidencia de la rúbrica.';
$string['logrubricfailurereason'] = 'motivo: {$a}';
$string['logrubricinvalidjson'] = 'El JSON de rúbrica almacenado no es válido:';
$string['logrubricjson'] = 'JSON de rúbrica (respuesta de la IA)';
$string['logrubriclevelbyid'] = 'id de nivel {$a}';
$string['logrubriclevelbypoints'] = 'id de nivel {$a} (coincide por puntos)';
$string['logrubriclevelnotmatched'] = 'nivel SIN coincidencia';
$string['logrubricmatchfailed'] = 'Coincidencia de rúbrica: FALLIDA ({$a->matched}/{$a->total})';
$string['logrubricmatchok'] = 'Coincidencia de rúbrica: OK ({$a->matched}/{$a->total})';
$string['logrubricmodelegacy'] = 'Modo de coincidencia: heredado (registro sin ids, guardado por una versión anterior del plugin o del servicio de IA)';
$string['logrubricmodestrict'] = 'Modo de coincidencia: estricto (el registro incluye ids de Moodle)';
$string['logrubricnodefinition'] = 'No hay una definición de rúbrica disponible para la coincidencia; solo se muestra el JSON almacenado.';
$string['logsuccess'] = 'Éxito';
$string['manytasksreviewed'] = 'Se revisaron {$a} tareas';
$string['messageprovider:gradingfailed'] = 'Notificaciones de fallos de calificación por IA';
$string['missingtaskparams'] = 'Faltan parámetros de la tarea. No se puede iniciar el procesamiento por lotes de IA.';
$string['modaltitle'] = 'Retroalimentación IA';
$string['namesnothidden_notice'] = 'No se pudieron ocultar los nombres ni las direcciones de correo antes de que la IA leyera este trabajo. Revisa el resultado antes de aprobar o calificar.';
$string['nopermissiontochangestatus'] = 'No tienes permisos para guardar o aprobar cambios en las revisiones de IA. Solo puedes ver los detalles.';
$string['norecords'] = 'No se encontraron registros';
$string['nostatus'] = 'Sin retroalimentación';
$string['nosubmissions'] = 'No se encontraron entregas para procesar.';
$string['notasksfound'] = 'No hay tarea para revisar';
$string['notenantselected'] = 'No hay ningún tenant seleccionado. Usa el selector de tenant para elegir el tenant que quieres configurar. Mientras tanto, los valores mostrados son los predeterminados del plugin y no se pueden guardar.';
$string['onetaskreviewed'] = 'Se revisó 1 tarea';
$string['overredacted_notice'] = 'El servicio de IA ocultó una parte inusualmente grande de este trabajo al proteger el nombre del estudiante, así que el resultado puede no reflejar lo escrito. Lee la entrega antes de calificar.';
$string['pluginname'] = 'Tareas IA';
$string['privacy:metadata:datacurso_ai'] = 'Los datos de la entrega se envían al proveedor de IA Datacurso para generar calificaciones y retroalimentación. Solo salen del sitio los campos listados aquí, y los identificadores se seudonimizan o se sustituyen por valores neutros, salvo que los nombres del estudiante se envían junto con el texto o los archivos de la entrega, solo para que el servicio pueda ocultarlos. El período de conservación y la ubicación de almacenamiento de estos datos los rige el servicio de IA de Datacurso: Data Curso LLC trata estos datos por cuenta del sitio, a través del Datacurso AI Provider. El servicio no almacena entregas: las procesa en memoria y las pasa al modelo de IA externo, cuya conservación sigue sus propias condiciones. Lo que se guarda queda asociado al seudónimo enviado con la solicitud: los contadores de los límites hasta que termina su ventana, las solicitudes sin firma válida durante 90 días y el detalle de consumo, que pierde el seudónimo a los 90 días y se elimina a los 400 días. El Datacurso AI Provider borra y exporta esos registros mediante la API de privacidad de Moodle. El libro de créditos de la tienda de licencias se conserva mientras exista la licencia; su acceso o supresión se solicita al soporte de Datacurso en https://shop.datacurso.com.';
$string['privacy:metadata:datacurso_ai:assessment_guide'] = 'La definición de la guía de evaluación (criterios, descripciones y puntajes máximos), cuando la tarea usa una.';
$string['privacy:metadata:datacurso_ai:assignment_activity_instructions'] = 'Las instrucciones de la actividad escritas por el docente.';
$string['privacy:metadata:datacurso_ai:assignment_description'] = 'La descripción de la tarea escrita por el docente.';
$string['privacy:metadata:datacurso_ai:assignment_title'] = 'Un marcador neutro ([ASSIGNMENT]) en lugar del nombre de la tarea.';
$string['privacy:metadata:datacurso_ai:course'] = 'Un marcador neutro ([COURSE]) en lugar del nombre del curso.';
$string['privacy:metadata:datacurso_ai:course_id'] = 'Un valor neutro (0) en lugar del id del curso.';
$string['privacy:metadata:datacurso_ai:lang'] = 'El idioma solicitado para la retroalimentación.';
$string['privacy:metadata:datacurso_ai:maximum_grade'] = 'La calificación máxima, o el número de puntos de la escala.';
$string['privacy:metadata:datacurso_ai:prompt'] = 'Las instrucciones adicionales de calificación escritas por el docente para la tarea.';
$string['privacy:metadata:datacurso_ai:redaction_terms'] = 'Los nombres del estudiante, enviados junto con el texto o los archivos de la entrega y solo para que el servicio los oculte en memoria antes de que el modelo de IA lea el trabajo; no se conservan. También se ocultan las direcciones de correo escritas en el texto. No se ocultan los nombres visibles en imágenes, páginas escaneadas, audio y video, ni los nombres de usuario o números de identificación escritos en el texto.';
$string['privacy:metadata:datacurso_ai:rubric'] = 'La definición de la rúbrica (criterios y niveles), cuando la tarea usa una.';
$string['privacy:metadata:datacurso_ai:student_name'] = 'Un marcador ([STUDENT_NAME]) en lugar del nombre completo del estudiante.';
$string['privacy:metadata:datacurso_ai:submission_assign'] = 'El texto en línea de la entrega.';
$string['privacy:metadata:datacurso_ai:submission_files'] = 'Los archivos adjuntos a la entrega, solo cuando el estudiante subió archivos, con nombres de archivo neutros. Se tacha el texto de los PDF, documentos de texto, presentaciones y archivos de texto; no se tachan las imágenes, las páginas escaneadas, las imágenes dentro de documentos, el audio ni el video. Las hojas de cálculo se tachan igual cuando el servicio puede convertirlas y, si no, no se envían; los archivos comprimidos y los archivos que no se pueden leer no se envían al modelo de IA.';
$string['privacy:metadata:datacurso_ai:tenant_id'] = 'El número del tenant de Workplace cuya licencia usa la solicitud. Lo añade la conexión compartida de Datacurso (aiprovider_datacurso); este plugin no lo establece.';
$string['privacy:metadata:datacurso_ai:userid'] = 'Un token seudónimo, limitado al sitio, derivado del identificador del revisor (docente o calificador); el id de usuario de Moodle no se envía. El titular de este seudónimo es el docente que pidió la revisión (o el calificador configurado), no el estudiante; el identificador del estudiante se usa solo como último recurso cuando no hay ninguno de los dos.';
$string['privacy:metadata:local_assign_ai_config'] = 'Almacena la configuración de IA por tarea.';
$string['privacy:metadata:local_assign_ai_config:assignmentid'] = 'La tarea a la que pertenece la configuración.';
$string['privacy:metadata:local_assign_ai_config:autograde'] = 'Si las calificaciones y la retroalimentación generadas por la IA se aplican automáticamente sin aprobación del docente.';
$string['privacy:metadata:local_assign_ai_config:delayminutes'] = 'El número de minutos de espera antes de enviar una entrega al servicio de IA.';
$string['privacy:metadata:local_assign_ai_config:enableai'] = 'Si la revisión con IA está habilitada para la tarea.';
$string['privacy:metadata:local_assign_ai_config:graderid'] = 'El usuario registrado como calificador para las notas aplicadas por la IA.';
$string['privacy:metadata:local_assign_ai_config:lang'] = 'El idioma solicitado para la retroalimentación generada por la IA.';
$string['privacy:metadata:local_assign_ai_config:prompt'] = 'Las instrucciones adicionales de calificación escritas por el docente y enviadas al servicio de IA.';
$string['privacy:metadata:local_assign_ai_config:timecreated'] = 'La fecha de creación de la configuración.';
$string['privacy:metadata:local_assign_ai_config:timemodified'] = 'La fecha de la última modificación de la configuración.';
$string['privacy:metadata:local_assign_ai_config:usedelay'] = 'Si el procesamiento con IA de las entregas se retrasa.';
$string['privacy:metadata:local_assign_ai_config:usermodified'] = 'El usuario que modificó por última vez la configuración.';
$string['privacy:metadata:local_assign_ai_pending'] = 'Almacena las retroalimentaciones generadas por IA pendientes de aprobación.';
$string['privacy:metadata:local_assign_ai_pending:approval_token'] = 'Token único utilizado para el seguimiento de aprobaciones.';
$string['privacy:metadata:local_assign_ai_pending:assessment_guide_response'] = 'La retroalimentación de guía de evaluación generada por la IA.';
$string['privacy:metadata:local_assign_ai_pending:assignmentid'] = 'La tarea a la que corresponde esta retroalimentación de IA.';
$string['privacy:metadata:local_assign_ai_pending:attemptnumber'] = 'El número de intento del envío al que corresponde esta retroalimentación de IA.';
$string['privacy:metadata:local_assign_ai_pending:courseid'] = 'El curso asociado a esta retroalimentación.';
$string['privacy:metadata:local_assign_ai_pending:edited'] = 'Si esta evaluación corresponde a una edición del envío por parte del estudiante.';
$string['privacy:metadata:local_assign_ai_pending:errormessage'] = 'El error reportado cuando falló el procesamiento de IA.';
$string['privacy:metadata:local_assign_ai_pending:errornotifiedtime'] = 'Momento en que este registro se incluyó por última vez en el correo de resumen de errores para administradores.';
$string['privacy:metadata:local_assign_ai_pending:grade'] = 'La calificación propuesta generada por la IA.';
$string['privacy:metadata:local_assign_ai_pending:message'] = 'El mensaje de retroalimentación generado por la IA.';
$string['privacy:metadata:local_assign_ai_pending:rubric_response'] = 'La retroalimentación de rúbrica generada por la IA.';
$string['privacy:metadata:local_assign_ai_pending:status'] = 'El estado de aprobación de la retroalimentación.';
$string['privacy:metadata:local_assign_ai_pending:submissionid'] = 'El envío (intento) para el que se generó esta retroalimentación de IA.';
$string['privacy:metadata:local_assign_ai_pending:submissionmodified'] = 'La fecha de modificación del envío capturada al generar esta retroalimentación de IA.';
$string['privacy:metadata:local_assign_ai_pending:title'] = 'El título de la retroalimentación generada.';
$string['privacy:metadata:local_assign_ai_pending:userid'] = 'El usuario para quien se generó la retroalimentación de la IA.';
$string['privacy:metadata:local_assign_ai_queue'] = 'Encola tareas de procesamiento de IA diferido.';
$string['privacy:metadata:local_assign_ai_queue:payload'] = 'El contenido de la tarea, que incluye los identificadores de usuario y de módulo del curso de la entrega a procesar.';
$string['processed'] = 'Se procesaron correctamente {$a} entrega(s).';
$string['processing'] = 'Procesando';
$string['processingerror'] = 'Ocurrió un error al procesar la revisión con IA.';
$string['promptdefaulttext'] = 'Responde con tono empático y motivador';
$string['providerupdaterequired'] = 'Tareas IA no está disponible en este momento. Contacta al administrador del sitio.';
$string['providerupdaterequired_admin'] = 'Tareas IA necesita el proveedor de IA Datacurso (aiprovider_datacurso) 1.7.0 o posterior. La versión instalada es anterior, así que Tareas IA está en pausa y el resto del sitio sigue funcionando. Actualiza el proveedor de IA Datacurso para instalar y usar Tareas IA.';
$string['qualify'] = 'Calificar';
$string['queued'] = 'Todas las entregas han sido enviadas a la cola para revisión con IA. Serán procesadas en breve.';
$string['reloadpage'] = 'Recarga la página para ver los resultados actualizados.';
$string['require_approval'] = 'Revisar respuesta IA';
$string['retry'] = 'Reintentar';
$string['retryallfailed'] = 'Reintentar fallidos';
$string['retryallqueued'] = '{$a} revisión(es) fallida(s) reencolada(s).';
$string['retryqueued'] = 'Revisión reencolada; se procesará en breve.';
$string['review'] = 'Revisar';
$string['reviewaidisabled'] = 'La revisión con IA está desactivada para esta tarea.';
$string['reviewall'] = 'Revisar todos';
$string['reviewcancelled'] = 'Revisión de IA cancelada.';
$string['reviewhistory'] = 'Historial de revisión con IA';
$string['reviewnotsubmitted'] = 'El intento del envío no está en estado enviado, por lo que la IA no puede revisarlo.';
$string['reviewwithai'] = 'Revisión con IA';
$string['rubricfailed'] = 'No se logró inyectar la rúbrica después de 20 intentos';
$string['rubricmustarray'] = 'La respuesta a la rúbrica debe ser una matriz.';
$string['rubricsuccess'] = 'Rúbrica inyectada con éxito';
$string['save'] = 'Guardar';
$string['saveapprove'] = 'Guardar y Aprobar';
$string['skippedfiles_generic'] = 'La IA no pudo leer algunos de los archivos adjuntos y no los tuvo en cuenta. Revisa los archivos de la entrega antes de calificar.';
$string['skippedfiles_notice'] = 'La IA no pudo leer estos archivos y no los tuvo en cuenta: {$a}. Revísalos antes de calificar.';
$string['status'] = 'Estado';
$string['statusapprove'] = 'Aprobado';
$string['statuserror'] = 'Error';
$string['statuspending'] = 'Pendiente';
$string['statusrejected'] = 'Rechazado';
$string['statussuperseded'] = 'Reemplazado (intento anterior)';
$string['submission_draft'] = 'Borrador';
$string['submission_new'] = 'Nuevo';
$string['submission_none'] = 'Sin entrega';
$string['submission_submitted'] = 'Enviado';
$string['submittedfiles'] = 'Archivos enviados';
$string['superseded'] = 'Reemplazado';
$string['task_process_ai_queue'] = 'Procesar cola diferida de Assign AI';
$string['task_reap_stuck'] = 'Marcar revisiones de IA atascadas';
$string['task_retry_failed'] = 'Reintentar revisiones de IA fallidas';
$string['task_send_error_digest'] = 'Enviar resumen de errores de IA';
$string['task_skipped_plugindisabled'] = 'Tareas IA está deshabilitado en el proveedor de IA Datacurso; se omite la tarea.';
$string['task_skipped_providerupdaterequired'] = 'Tareas IA necesita el proveedor de IA Datacurso 1.7.0 o posterior; se omite la tarea hasta que se actualice el proveedor.';
$string['unexpectederror'] = 'Ocurrió un error inesperado: {$a}';
$string['usedelay'] = 'Usar revisión diferida';
$string['usedelay_help'] = 'Si está activado, la revisión con IA se ejecutará después de un tiempo de espera configurable en lugar de ejecutarse inmediatamente.';
$string['validity'] = 'Vigencia';
$string['viewaifeedback'] = 'Ver AI feedback';
$string['viewdetails'] = 'Ver detalles';
$string['viewlog'] = 'Ver registro';
