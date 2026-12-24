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

$string['actions'] = 'Действия';
$string['ai_response_language'] = 'Язык ответов ИИ';
$string['ai_response_language_help'] = 'Выберите язык, на котором ИИ будет отвечать при проверке этого задания.';
$string['aiconfigheader'] = 'Datacurso Задания ИИ';
$string['aiprompt'] = 'Дайте инструкции для ИИ';
$string['aiprompt_help'] = 'Дополнительные инструкции, отправляемые ИИ в поле "prompt".';
$string['aistatus'] = 'Статус ИИ';
$string['aistatus_initial_help'] = 'Отправьте работу в ИИ, чтобы сформировать предложение.';
$string['aistatus_initial_short'] = 'Ожидает проверки ИИ';
$string['aistatus_pending_help'] = 'Предложение ИИ готово. Откройте детали, чтобы отредактировать или утвердить его. Если комментарии к заданию отключены, используйте «Оценить».';
$string['aistatus_pending_short'] = 'Ожидает утверждения';
$string['aistatus_processing_help'] = 'ИИ сейчас обрабатывает эту работу. Это может занять некоторое время.';
$string['aistatus_queued_help'] = 'Эта работа поставлена в очередь и скоро начнет обрабатываться.';
$string['aistatus_queued_short'] = 'в очереди';
$string['aistatus_waitinglimit_short'] = 'ожидает лимита';
$string['aitaskdone'] = 'Обработка ИИ завершена. Всего обработано отправок: {$a}';
$string['aitaskstart'] = 'Обработка отправок ИИ для курса: {$a}';
$string['aitaskuserqueued'] = 'Отправка в очереди для пользователя с ID {$a->id} ({$a->name})';
$string['aiunavailable'] = 'Assign AI в данный момент отключён для этого курса.';
$string['altlogo'] = 'Логотип Datacurso';
$string['approveall'] = 'Одобрить все';
$string['approveall_skipped'] = 'Не одобрено проверок: {$a}, потому что ИИ не смог прочитать часть прикреплённых файлов. Откройте каждую, прочитайте файлы и одобрите сами. Если комментарии к заданию отключены, используйте «Оценить».';
$string['approveall_unredacted'] = 'Из одобренных проверок без сокрытия имени студента от ИИ выполнено: {$a}.';
$string['assign_ai:changestatus'] = 'Изменить статус утверждения ИИ';
$string['assign_ai:managetenantsettings'] = 'Управление настройками Assign AI арендатора';
$string['assign_ai:review'] = 'Проверить предложения ИИ для заданий';
$string['assign_ai:viewdetails'] = 'Просмотреть детали комментариев ИИ';
$string['attemptnumber'] = 'Попытка';
$string['autograde'] = 'Автоодобрение обратной связи ИИ';
$string['autograde_help'] = 'Если включено, оценки и комментарии, созданные ИИ, автоматически применяются к работам студентов без ручного утверждения.';
$string['autogradegrader'] = 'Оценщик для автоматических одобрений';
$string['autogradegrader_help'] = 'Выберите пользователя, который будет записан как оценщик при автоматическом одобрении обратной связи ИИ. Показаны только пользователи, которые могут оценивать задания в этом курсе.';
$string['autogradeheld_body'] = 'Оценка ИИ по заданию «{$a->assignment}» (студент: {$a->student}) не опубликована. {$a->error}';
$string['autogradeheld_subject'] = 'Оценка ИИ ждёт вашей проверки: {$a}';
$string['backtocourse'] = 'Назад к курсу';
$string['backtoreview'] = 'Назад к проверке ИИ';
$string['confirm_approve_all'] = 'Одобрить все текущие предложения ИИ и применить их оценки/комментарии студентам. Продолжить?';
$string['confirm_cancel_review'] = 'Отменить эту проверку ИИ? Она вернётся в состояние ожидания, чтобы вы могли повторить её.';
$string['confirm_review_all'] = 'Отправить все работы со статусом "Ожидает проверки ИИ" в ИИ и запустить обработку. Это может занять несколько минут. Продолжить?';
$string['current'] = 'Текущая';
$string['defaultautograde'] = 'Автоодобрение обратной связи ИИ по умолчанию';
$string['defaultautograde_desc'] = 'Задает значение по умолчанию для новых заданий.';
$string['defaultdelayminutes'] = 'Время ожидания по умолчанию (в минутах)';
$string['defaultdelayminutes_desc'] = 'Стандартная задержка, когда включена отложенная проверка.';
$string['defaultenableai'] = 'Включить ИИ';
$string['defaultenableai_desc'] = 'Управляет глобальной доступностью ИИ для заданий. Если отключено, ИИ приостанавливается для всех заданий без изменения их сохранённой конфигурации; после повторного включения каждое задание продолжает работать с исходной конфигурацией.';
$string['defaultprompt'] = 'Дайте инструкции для ИИ по умолчанию';
$string['defaultprompt_desc'] = 'Этот текст используется по умолчанию и отправляется в поле "prompt". Его можно переопределить для каждого задания.';
$string['defaultusedelay'] = 'Использовать отложенную проверку по умолчанию';
$string['defaultusedelay_desc'] = 'Определяет, включена ли отложенная проверка по умолчанию в новых заданиях.';
$string['delayminutes'] = 'Время ожидания (в минутах)';
$string['delayminutes_help'] = 'Количество минут, которое нужно подождать после публикации ответа студентом перед запуском проверки с помощью ИИ.';
$string['downloadlog'] = 'Скачать журнал';
$string['edited'] = 'Изменено';
$string['editgrade'] = 'Изменить оценку';
$string['editingtenant'] = 'Вы редактируете глобальную конфигурацию арендатора: {$a}';
$string['email'] = 'Электронная почта';
$string['enableai'] = 'Включить ИИ';
$string['enableai_global_disabled_notice'] = 'Включение ИИ для этого задания недоступно, так как администратор глобально отключил эту возможность.';
$string['enableai_help'] = 'Если отключено, остальные параметры этого раздела для данного задания не отображаются.';
$string['error_advancedresponsemissing'] = 'Задание оценивается расширенным методом ({$a}), но ответ ИИ не содержит данных для этого метода. Оценка не была применена.';
$string['error_file_too_large'] = 'Файл "{$a->file}" ({$a->size} МБ) превышает максимально допустимый размер одного файла для проверки ИИ ({$a->limit} МБ). Попросите студента уменьшить его размер (например, экспортировать PDF с более низким качеством) и отправить снова.';
$string['error_generic'] = 'Проверка с помощью ИИ не удалась. Подробности см. в журнале истории ИИ.';
$string['error_guidemismatch'] = 'Ответ ИИ не соответствует руководству по оцениванию этого задания. Оценка не была применена. Несовпадающие критерии: {$a}';
$string['error_inconsistent_evaluation'] = 'Оценки ИИ для этой работы оказались противоречивыми; проверьте её вручную.';
$string['error_needsreview_generic'] = 'ИИ не смог оценить эту работу; проверьте её вручную.';
$string['error_payload_too_large'] = 'Отправленные файлы ({$a->total} МБ) превышают максимально допустимый размер для проверки с помощью ИИ ({$a->limit} МБ). Попросите студента уменьшить их размер.';
$string['error_processing_timeout'] = 'Время обработки истекло без ответа; повторите попытку.';
$string['error_rubricmismatch'] = 'Ответ ИИ не соответствует рубрике этого задания. Оценка не была применена. Несовпадающие критерии: {$a}';
$string['error_service_payload_rejected'] = 'Сервис ИИ отклонил отправленные файлы, так как они слишком большие. Попросите студента уменьшить их размер (например, снизить качество изображений или PDF) и отправить снова.';
$string['error_student_inactive'] = 'Студент больше не активен в этом элементе курса (не записан, запись или учётная запись приостановлена), поэтому ответ не был отправлен ИИ.';
$string['error_unreadable_file'] = 'ИИ не смог прочитать отправленный файл; проверьте его вручную.';
$string['errordigest_footer'] = 'Вы получили это сообщение, потому что ваш адрес указан в настройках уведомлений об ошибках Assign AI.';
$string['errordigest_group'] = '{$a->course} / {$a->activity} - {$a->kind}: количество работ — {$a->count}';
$string['errordigest_intro'] = 'Следующие ошибки проверки ИИ требуют внимания:';
$string['errordigest_kind_failed'] = 'Сбой проверки ИИ';
$string['errordigest_kind_filetoolarge'] = 'Файл слишком большой';
$string['errordigest_kind_inconsistent'] = 'Противоречивые оценки ИИ, требуется ручная проверка';
$string['errordigest_kind_payloadtoolarge'] = 'Отправленные файлы слишком большие';
$string['errordigest_kind_servicerejected'] = 'Сервис ИИ отклонил файлы как слишком большие';
$string['errordigest_kind_unreadable'] = 'Файл не удалось прочитать, требуется ручная проверка';
$string['errordigest_more'] = '... и ещё групп: {$a}; о них сообщим в следующей сводке.';
$string['errordigest_subject'] = '{$a->site}: ошибки проверки ИИ требуют внимания ({$a->count})';
$string['errornotifyemails'] = 'Адреса электронной почты для уведомлений';
$string['errornotifyemails_desc'] = 'Один адрес электронной почты на строку (запятые и точки с запятой тоже допускаются), не более 10. Каждый адрес получает отдельное письмо, поэтому адреса не видны друг другу. Сводка отправляется каждые 10 минут и только при наличии новых ошибок. Она содержит только курс, элемент курса, тип ошибки, число затронутых работ и ссылку на историю ИИ.';
$string['errornotifyemails_invalid'] = 'Эти адреса недействительны: {$a}';
$string['errornotifyemails_toomany'] = 'Слишком много адресов: допускается не более {$a}.';
$string['errornotifyenabled'] = 'Отправлять сводки ошибок ИИ по электронной почте';
$string['errornotifyenabled_desc'] = 'Отправляет администраторам по электронной почте сводку ошибок ИИ, сгруппированных по курсу и элементу курса, не чаще чем раз в 10 минут. Включает окончательные сбои и работы, требующие ручной проверки. Имена студентов, названия файлов и подробности ошибок не включаются.';
$string['errorparsingguide'] = 'Ошибка при разборе ответа руководства по оцениванию: {$a}';
$string['errorparsingrubric'] = 'Ошибка при разборе ответа рубрики: {$a}';
$string['eventsubmissionsenttoai'] = 'Ответ отправлен в сервис ИИ';
$string['eventsubmissionsenttoai_desc'] = 'Пользователь с id \'{$a->userid}\' отправил ответ пользователя с id \'{$a->relateduserid}\' в конечную точку сервиса ИИ \'{$a->endpoint}\' в задании с id модуля курса \'{$a->cmid}\'. Результат: {$a->result}.';
$string['feedbackcomments'] = 'Комментарии';
$string['feedbackcommentsfull'] = 'Комментарии обратной связи';
$string['fullname'] = 'Полное имя';
$string['grade'] = 'Оценка';
$string['gradesuccess'] = 'Оценка успешно добавлена';
$string['gradingfailed_body'] = 'Оценивание с помощью ИИ для задания «{$a->assignment}» (студент: {$a->student}) не удалось, автоматические повторные попытки исчерпаны. Последняя ошибка: {$a->error}';
$string['gradingfailed_subject'] = 'Сбой оценивания с помощью ИИ: {$a}';
$string['invalidpendingrecord'] = 'Запись ИИ не относится к этому заданию.';
$string['lastmodified'] = 'Последнее изменение';
$string['limitwait_after'] = 'после {$a}';
$string['limitwait_body'] = 'Проверки ИИ задания "{$a->assignment}" достигли лимита запросов ИИ. Ожидающие работы не помечены как неудачные: они ждут и будут отправлены повторно автоматически {$a->when}. Их можно увидеть со статусом "ожидает лимита" на странице проверки.';
$string['limitwait_link'] = 'Открыть страницу проверки';
$string['limitwait_status'] = 'Ожидание лимита запросов ИИ. Попытка будет повторена автоматически {$a}.';
$string['limitwait_subject'] = 'Проверка ИИ отложена: {$a}';
$string['log'] = 'Журнал';
$string['logdetails'] = 'Сведения журнала ИИ';
$string['logerror'] = 'Ошибка';
$string['logfailed'] = 'Не удалось';
$string['logrubriccriterionbyid'] = 'совпадение по id ({$a})';
$string['logrubriccriterionbyname'] = 'совпадение по названию (id критерия {$a})';
$string['logrubriccriterionnotmatched'] = 'НЕ совпадает';
$string['logrubricdiagfailed'] = 'Не удалось сформировать диагностику сопоставления рубрики.';
$string['logrubricfailurereason'] = 'причина: {$a}';
$string['logrubricinvalidjson'] = 'Сохранённый JSON рубрики недействителен:';
$string['logrubricjson'] = 'JSON рубрики (ответ ИИ)';
$string['logrubriclevelbyid'] = 'id уровня {$a}';
$string['logrubriclevelbypoints'] = 'id уровня {$a} (совпадение по баллам)';
$string['logrubriclevelnotmatched'] = 'уровень НЕ совпадает';
$string['logrubricmatchfailed'] = 'Сопоставление рубрики: ОШИБКА ({$a->matched}/{$a->total})';
$string['logrubricmatchok'] = 'Сопоставление рубрики: OK ({$a->matched}/{$a->total})';
$string['logrubricmodelegacy'] = 'Режим сопоставления: устаревший (запись без id, сохранена более старой версией плагина или сервиса ИИ)';
$string['logrubricmodestrict'] = 'Режим сопоставления: строгий (запись содержит id Moodle)';
$string['logrubricnodefinition'] = 'Определение рубрики для сопоставления недоступно; отображается только сохранённый JSON.';
$string['logsuccess'] = 'Успешно';
$string['manytasksreviewed'] = 'Проверено заданий: {$a}';
$string['messageprovider:gradingfailed'] = 'Уведомления о сбоях оценивания с помощью ИИ';
$string['missingtaskparams'] = 'Отсутствуют параметры задания. Невозможно начать пакетную обработку ИИ.';
$string['modaltitle'] = 'Обратная связь ИИ';
$string['namesnothidden_notice'] = 'Имена и адреса электронной почты не удалось скрыть до того, как ИИ прочитал эту работу. Проверьте результат сами, прежде чем одобрять или оценивать.';
$string['nopermissiontochangestatus'] = 'У вас нет прав сохранять или утверждать изменения в проверках ИИ. Вы можете только просматривать сведения.';
$string['norecords'] = 'Записей не найдено';
$string['nostatus'] = 'Нет обратной связи';
$string['nosubmissions'] = 'Не найдено отправок для обработки.';
$string['notasksfound'] = 'Нет заданий для проверки';
$string['notenantselected'] = 'Арендатор не выбран. Используйте переключатель арендаторов, чтобы выбрать арендатора для настройки. До этого отображаются значения плагина по умолчанию, и сохранить их нельзя.';
$string['onetaskreviewed'] = 'Проверено 1 задание';
$string['overredacted_notice'] = 'Защищая имя студента, служба ИИ скрыла необычно большую часть этой работы, поэтому результат может не отражать написанное. Прочитайте ответ сами, прежде чем оценивать.';
$string['pluginname'] = 'Assignment AI';
$string['privacy:metadata:datacurso_ai'] = 'Данные ответа отправляются поставщику ИИ Datacurso для формирования оценок и отзывов. За пределы сайта выходят только перечисленные здесь поля, а идентификаторы псевдонимизируются или заменяются нейтральными значениями; исключение — имена студента, которые отправляются вместе с текстом или файлами ответа только для того, чтобы сервис мог их скрыть. Срок хранения и место хранения этих данных определяются сервисом ИИ Datacurso: Data Curso LLC обрабатывает эти данные от имени сайта через Datacurso AI Provider. Сервис не хранит ответы: он обрабатывает их в памяти и передаёт внешней модели ИИ, хранение у которой определяется её собственными условиями. Сохраняемые записи связаны с псевдонимом, отправленным вместе с запросом: счётчики лимитов — до конца их периода, запросы без действительной подписи — 90 дней, а сведения о расходе через 90 дней лишаются псевдонима и через 400 дней удаляются. Datacurso AI Provider удаляет и экспортирует эти записи через API конфиденциальности Moodle. Журнал кредитов магазина лицензий хранится, пока существует лицензия; доступ к нему или его удаление запрашивается у поддержки Datacurso по адресу https://shop.datacurso.com.';
$string['privacy:metadata:datacurso_ai:assessment_guide'] = 'Определение руководства по оценке (критерии, описания и максимальные баллы), если задание его использует.';
$string['privacy:metadata:datacurso_ai:assignment_activity_instructions'] = 'Инструкции к элементу, написанные преподавателем.';
$string['privacy:metadata:datacurso_ai:assignment_description'] = 'Описание задания, написанное преподавателем.';
$string['privacy:metadata:datacurso_ai:assignment_title'] = 'Нейтральный заполнитель ([ASSIGNMENT]) вместо названия задания.';
$string['privacy:metadata:datacurso_ai:course'] = 'Нейтральный заполнитель ([COURSE]) вместо названия курса.';
$string['privacy:metadata:datacurso_ai:course_id'] = 'Нейтральное значение (0) вместо идентификатора курса.';
$string['privacy:metadata:datacurso_ai:lang'] = 'Язык, запрошенный для отзыва.';
$string['privacy:metadata:datacurso_ai:maximum_grade'] = 'Максимальная оценка или число баллов шкалы.';
$string['privacy:metadata:datacurso_ai:prompt'] = 'Дополнительные инструкции по оцениванию, написанные преподавателем для задания.';
$string['privacy:metadata:datacurso_ai:redaction_terms'] = 'Имена студента, отправляемые вместе с текстом или файлами ответа и только для того, чтобы сервис скрыл их в памяти до того, как модель ИИ прочитает работу; они не сохраняются. Адреса электронной почты, написанные в тексте, тоже скрываются. Имена на изображениях, отсканированных страницах, в аудио и видео, а также имена пользователей и идентификационные номера в тексте не скрываются.';
$string['privacy:metadata:datacurso_ai:rubric'] = 'Определение рубрики (критерии и уровни), если задание её использует.';
$string['privacy:metadata:datacurso_ai:student_name'] = 'Заполнитель ([STUDENT_NAME]) вместо полного имени студента.';
$string['privacy:metadata:datacurso_ai:submission_assign'] = 'Онлайн-текст ответа.';
$string['privacy:metadata:datacurso_ai:submission_files'] = 'Файлы, прикреплённые к ответу, только если студент загрузил файлы, под нейтральными именами. Текст в PDF, текстовых документах, презентациях и текстовых файлах закрашивается; изображения, отсканированные страницы, рисунки внутри документов, аудио и видео — нет. Электронные таблицы закрашиваются так же, когда сервис может их преобразовать, а иначе не передаются; архивы и нечитаемые файлы не передаются модели ИИ.';
$string['privacy:metadata:datacurso_ai:tenant_id'] = 'Номер тенанта Workplace, лицензию которого использует запрос. Его добавляет в запрос общее подключение Datacurso (aiprovider_datacurso); этот плагин его не задаёт.';
$string['privacy:metadata:datacurso_ai:userid'] = 'Псевдонимный токен в пределах сайта, полученный из идентификатора проверяющего (преподавателя или оценивающего); сам идентификатор пользователя Moodle не отправляется. Владелец этого псевдонима — преподаватель, запросивший проверку (или настроенный оценивающий), а не студент; идентификатор студента используется лишь в крайнем случае, когда нет ни того, ни другого.';
$string['privacy:metadata:local_assign_ai_config'] = 'Хранит настройки ИИ для каждого задания.';
$string['privacy:metadata:local_assign_ai_config:assignmentid'] = 'Задание, к которому относится настройка.';
$string['privacy:metadata:local_assign_ai_config:autograde'] = 'Применяются ли оценки и отзывы, сформированные ИИ, автоматически без подтверждения преподавателя.';
$string['privacy:metadata:local_assign_ai_config:delayminutes'] = 'Количество минут ожидания перед отправкой ответа в сервис ИИ.';
$string['privacy:metadata:local_assign_ai_config:enableai'] = 'Включена ли проверка с помощью ИИ для задания.';
$string['privacy:metadata:local_assign_ai_config:graderid'] = 'Пользователь, указанный как оценивающий для оценок, применённых ИИ.';
$string['privacy:metadata:local_assign_ai_config:lang'] = 'Язык, запрошенный для отзыва, формируемого ИИ.';
$string['privacy:metadata:local_assign_ai_config:prompt'] = 'Дополнительные инструкции по оцениванию, написанные преподавателем и отправляемые в сервис ИИ.';
$string['privacy:metadata:local_assign_ai_config:timecreated'] = 'Время создания настройки.';
$string['privacy:metadata:local_assign_ai_config:timemodified'] = 'Время последнего изменения настройки.';
$string['privacy:metadata:local_assign_ai_config:usedelay'] = 'Откладывается ли обработка ответов с помощью ИИ.';
$string['privacy:metadata:local_assign_ai_config:usermodified'] = 'Пользователь, последним изменивший настройку.';
$string['privacy:metadata:local_assign_ai_pending'] = 'Хранит обратную связь, сгенерированную ИИ, ожидающую утверждения.';
$string['privacy:metadata:local_assign_ai_pending:approval_token'] = 'Уникальный токен для отслеживания утверждений.';
$string['privacy:metadata:local_assign_ai_pending:assessment_guide_response'] = 'Обратная связь по руководству оценивания, созданная ИИ.';
$string['privacy:metadata:local_assign_ai_pending:assignmentid'] = 'Задание, к которому относится эта обратная связь ИИ.';
$string['privacy:metadata:local_assign_ai_pending:attemptnumber'] = 'Номер попытки отправки, к которой относится этот отзыв ИИ.';
$string['privacy:metadata:local_assign_ai_pending:courseid'] = 'Курс, связанный с этой обратной связью.';
$string['privacy:metadata:local_assign_ai_pending:edited'] = 'Отражает ли эта оценка редактирование отправки студентом.';
$string['privacy:metadata:local_assign_ai_pending:errormessage'] = 'Ошибка, зарегистрированная при сбое обработки ИИ.';
$string['privacy:metadata:local_assign_ai_pending:errornotifiedtime'] = 'Время, когда эта запись в последний раз была включена в письмо со сводкой ошибок для администраторов.';
$string['privacy:metadata:local_assign_ai_pending:grade'] = 'Предложенная оценка, созданная ИИ.';
$string['privacy:metadata:local_assign_ai_pending:message'] = 'Сообщение обратной связи, созданное ИИ.';
$string['privacy:metadata:local_assign_ai_pending:rubric_response'] = 'Обратная связь по рубрике, созданная ИИ.';
$string['privacy:metadata:local_assign_ai_pending:status'] = 'Статус утверждения обратной связи.';
$string['privacy:metadata:local_assign_ai_pending:submissionid'] = 'Попытка отправки, для которой был создан этот отзыв ИИ.';
$string['privacy:metadata:local_assign_ai_pending:submissionmodified'] = 'Время изменения отправки, зафиксированное при создании этого отзыва ИИ.';
$string['privacy:metadata:local_assign_ai_pending:title'] = 'Заголовок сгенерированной обратной связи.';
$string['privacy:metadata:local_assign_ai_pending:userid'] = 'Пользователь, для которого была создана обратная связь ИИ.';
$string['privacy:metadata:local_assign_ai_queue'] = 'Ставит в очередь отложенные задачи обработки ИИ.';
$string['privacy:metadata:local_assign_ai_queue:payload'] = 'Содержимое задачи, включающее идентификаторы пользователя и модуля курса обрабатываемого ответа.';
$string['processed'] = 'Успешно обработано отправок: {$a}.';
$string['processing'] = 'Обработка';
$string['processingerror'] = 'Произошла ошибка при обработке проверки ИИ.';
$string['promptdefaulttext'] = 'Отвечай в эмпатичном и мотивирующем тоне';
$string['providerupdaterequired'] = 'Assignment AI сейчас недоступен. Обратитесь к администратору сайта.';
$string['providerupdaterequired_admin'] = 'Для Assignment AI нужен поставщик ИИ Datacurso (aiprovider_datacurso) версии 1.7.0 или новее. Установлена более старая версия, поэтому Assignment AI приостановлен, а остальная часть сайта продолжает работать. Обновите поставщик ИИ Datacurso, чтобы установить и использовать Assignment AI.';
$string['qualify'] = 'Оценить';
$string['queued'] = 'Все отправки помещены в очередь для проверки ИИ. Они будут обработаны в ближайшее время.';
$string['reloadpage'] = 'Перезагрузите страницу, чтобы увидеть обновленные результаты.';
$string['require_approval'] = 'Проверить ответ ИИ';
$string['retry'] = 'Повторить';
$string['retryallfailed'] = 'Повторить неудавшиеся';
$string['retryallqueued'] = 'Повторно поставлено в очередь неудавшихся проверок: {$a}.';
$string['retryqueued'] = 'Проверка повторно поставлена в очередь; она будет обработана в ближайшее время.';
$string['review'] = 'Проверить';
$string['reviewaidisabled'] = 'Проверка ИИ отключена для этого задания.';
$string['reviewall'] = 'Проверить все';
$string['reviewcancelled'] = 'Проверка ИИ отменена.';
$string['reviewhistory'] = 'История проверки ИИ';
$string['reviewnotsubmitted'] = 'Попытка отправки не находится в состоянии «Отправлено», поэтому ИИ не может её проверить.';
$string['reviewwithai'] = 'Проверка с ИИ';
$string['rubricfailed'] = 'Не удалось вставить рубрику после 20 попыток';
$string['rubricmustarray'] = 'Ответ рубрики должен быть массивом.';
$string['rubricsuccess'] = 'Рубрика успешно вставлена';
$string['save'] = 'Сохранить';
$string['saveapprove'] = 'Сохранить и утвердить';
$string['skippedfiles_generic'] = 'ИИ не смог прочитать часть прикреплённых файлов и не учёл их. Проверьте файлы ответа сами перед выставлением оценки.';
$string['skippedfiles_notice'] = 'ИИ не смог прочитать эти файлы и не учёл их: {$a}. Проверьте их сами перед выставлением оценки.';
$string['status'] = 'Статус';
$string['statusapprove'] = 'Утверждено';
$string['statuserror'] = 'Ошибка';
$string['statuspending'] = 'Ожидает';
$string['statusrejected'] = 'Отклонено';
$string['statussuperseded'] = 'Заменено (предыдущая попытка)';
$string['submission_draft'] = 'Черновик';
$string['submission_new'] = 'Новое';
$string['submission_none'] = 'Нет отправки';
$string['submission_submitted'] = 'Отправлено';
$string['submittedfiles'] = 'Отправленные файлы';
$string['superseded'] = 'Заменено';
$string['task_process_ai_queue'] = 'Обработать отложенную очередь Assign AI';
$string['task_reap_stuck'] = 'Очистка зависших отправок ИИ';
$string['task_retry_failed'] = 'Повтор неудавшихся отправок ИИ';
$string['task_send_error_digest'] = 'Отправить сводку ошибок ИИ';
$string['task_skipped_plugindisabled'] = 'Assignment AI отключён в поставщике ИИ Datacurso; задача пропущена.';
$string['task_skipped_providerupdaterequired'] = 'Для Assignment AI нужен поставщик ИИ Datacurso версии 1.7.0 или новее; задача пропущена до обновления поставщика.';
$string['unexpectederror'] = 'Произошла непредвиденная ошибка: {$a}';
$string['usedelay'] = 'Использовать отложенную проверку';
$string['usedelay_help'] = 'Если включено, проверка с помощью ИИ будет выполнена после настраиваемой задержки, а не сразу.';
$string['validity'] = 'Актуальность';
$string['viewaifeedback'] = 'Просмотреть отзыв ИИ';
$string['viewdetails'] = 'Просмотреть детали';
$string['viewlog'] = 'Просмотреть журнал';
