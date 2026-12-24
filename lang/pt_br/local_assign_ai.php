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

$string['actions'] = 'Ações';
$string['ai_response_language'] = 'Idioma das respostas da IA';
$string['ai_response_language_help'] = 'Selecione o idioma em que a IA responderá ao revisar esta tarefa.';
$string['aiconfigheader'] = 'Datacurso Tarefas IA';
$string['aiprompt'] = 'Dê instruções para a IA';
$string['aiprompt_help'] = 'Instruções adicionais enviadas para a IA no campo "prompt".';
$string['aistatus'] = 'Status da IA';
$string['aistatus_initial_help'] = 'Envie a entrega para a IA gerar uma proposta.';
$string['aistatus_initial_short'] = 'Pendente de revisão IA';
$string['aistatus_pending_help'] = 'A proposta da IA está pronta. Abra os detalhes para editar ou aprovar. Se os comentários de feedback da tarefa estiverem desativados, use Avaliar.';
$string['aistatus_pending_short'] = 'Pendente de aprovação';
$string['aistatus_processing_help'] = 'A IA está processando esta entrega no momento. Isso pode levar algum tempo.';
$string['aistatus_queued_help'] = 'Esta entrega foi colocada na fila e começará a ser processada em breve.';
$string['aistatus_queued_short'] = 'na fila';
$string['aistatus_waitinglimit_short'] = 'aguardando o limite';
$string['aitaskdone'] = 'Processamento de IA concluído. Total de envios processados: {$a}';
$string['aitaskstart'] = 'Processando envios de IA para o curso: {$a}';
$string['aitaskuserqueued'] = 'Envio na fila para o usuário com ID {$a->id} ({$a->name})';
$string['aiunavailable'] = 'O Assign AI está desativado no momento para este curso.';
$string['altlogo'] = 'Logo Datacurso';
$string['approveall'] = 'Aprovar todos';
$string['approveall_skipped'] = '{$a} revisão(ões) não foram aprovadas porque a IA não conseguiu ler alguns arquivos anexados. Abra cada uma, leia os arquivos e aprove você mesmo. Se os comentários de feedback da tarefa estiverem desativados, use Avaliar.';
$string['approveall_unredacted'] = '{$a} das revisões aprovadas foram feitas sem ocultar da IA o nome do aluno.';
$string['assign_ai:changestatus'] = 'Alterar o status de aprovação da IA';
$string['assign_ai:managetenantsettings'] = 'Gerenciar as configurações do Assign AI do tenant';
$string['assign_ai:review'] = 'Revisar as sugestões da IA para as tarefas';
$string['assign_ai:viewdetails'] = 'Ver detalhes dos comentários da IA';
$string['attemptnumber'] = 'Tentativa';
$string['autograde'] = 'Aprovar automaticamente o feedback da IA';
$string['autograde_help'] = 'Quando ativado, as notas e comentários gerados pela IA são aplicados automaticamente às entregas dos estudantes, sem exigir aprovação manual.';
$string['autogradegrader'] = 'Avaliador registrado para aprovações automáticas';
$string['autogradegrader_help'] = 'Selecione o usuário que será registrado como avaliador sempre que o feedback da IA for aprovado automaticamente. Apenas usuários que podem avaliar tarefas neste curso são listados.';
$string['autogradeheld_body'] = 'A nota da IA da tarefa "{$a->assignment}" (aluno: {$a->student}) não foi publicada. {$a->error}';
$string['autogradeheld_subject'] = 'Nota da IA aguardando sua revisão: {$a}';
$string['backtocourse'] = 'Voltar ao curso';
$string['backtoreview'] = 'Voltar à revisão com IA';
$string['confirm_approve_all'] = 'Aprovar todas as propostas de IA atualmente pendentes e aplicar suas notas/comentários aos estudantes. Deseja continuar?';
$string['confirm_cancel_review'] = 'Cancelar esta revisão com IA? Ela voltará ao estado pendente para que você possa tentar novamente.';
$string['confirm_review_all'] = 'Enviar todas as entregas marcadas como "Pendente de revisão IA" para a IA e iniciar o processamento. Isso pode levar alguns minutos. Deseja continuar?';
$string['current'] = 'Atual';
$string['defaultautograde'] = 'Aprovar automaticamente o feedback da IA por padrão';
$string['defaultautograde_desc'] = 'Define o valor padrão para novas tarefas.';
$string['defaultdelayminutes'] = 'Tempo de espera padrão (minutos)';
$string['defaultdelayminutes_desc'] = 'Tempo de espera padrão quando a revisão atrasada estiver habilitada.';
$string['defaultenableai'] = 'Habilitar IA';
$string['defaultenableai_desc'] = 'Controla a disponibilidade global da IA para as tarefas. Se desabilitada, a IA é pausada em todas as tarefas sem modificar a configuração armazenada; ao reativá-la, cada tarefa volta a funcionar com sua configuração original.';
$string['defaultprompt'] = 'Dê instruções para a IA por padrão';
$string['defaultprompt_desc'] = 'Este texto será usado por padrão e enviado no campo "prompt". Pode ser sobrescrito em cada tarefa.';
$string['defaultusedelay'] = 'Usar revisão atrasada por padrão';
$string['defaultusedelay_desc'] = 'Define se a revisão atrasada fica habilitada por padrão em novas tarefas.';
$string['delayminutes'] = 'Tempo de espera (minutos)';
$string['delayminutes_help'] = 'Quantidade de minutos a aguardar após o aluno publicar antes de executar a revisão com IA.';
$string['downloadlog'] = 'Baixar registro';
$string['edited'] = 'Editado';
$string['editgrade'] = 'Editar nota';
$string['editingtenant'] = 'Você está editando a configuração global do tenant: {$a}';
$string['email'] = 'E-mail';
$string['enableai'] = 'Habilitar IA';
$string['enableai_global_disabled_notice'] = 'A ativação de IA para esta tarefa não está disponível porque um administrador a desabilitou globalmente.';
$string['enableai_help'] = 'Se desabilitado, as demais opções desta seção não serão exibidas para esta tarefa.';
$string['error_advancedresponsemissing'] = 'A tarefa é avaliada com um método avançado ({$a}), mas a resposta da IA não contém dados para esse método. A nota não foi aplicada.';
$string['error_file_too_large'] = 'O arquivo "{$a->file}" ({$a->size} MB) excede o tamanho máximo permitido por arquivo na revisão por IA ({$a->limit} MB). Peça ao aluno que reduza o tamanho (por exemplo, exportando o PDF com qualidade menor) e envie novamente.';
$string['error_generic'] = 'A revisão por IA falhou. Consulte o registro do histórico de IA para mais detalhes.';
$string['error_guidemismatch'] = 'A resposta da IA não corresponde ao guia de avaliação desta tarefa. A nota não foi aplicada. Critérios sem correspondência: {$a}';
$string['error_inconsistent_evaluation'] = 'As avaliações da IA deste envio foram inconsistentes; avalie-o manualmente.';
$string['error_needsreview_generic'] = 'A IA não conseguiu avaliar este envio; avalie-o manualmente.';
$string['error_payload_too_large'] = 'Os arquivos enviados ({$a->total} MB) excedem o tamanho máximo permitido para a revisão com IA ({$a->limit} MB). Peça ao aluno que reduza o tamanho.';
$string['error_processing_timeout'] = 'O processamento expirou sem resposta; tente novamente.';
$string['error_rubricmismatch'] = 'A resposta da IA não corresponde à rúbrica desta tarefa. A nota não foi aplicada. Critérios sem correspondência: {$a}';
$string['error_service_payload_rejected'] = 'O serviço de IA rejeitou os arquivos enviados porque são grandes demais. Peça ao aluno que reduza o tamanho (por exemplo, diminuindo a qualidade das imagens ou dos PDFs) e envie novamente.';
$string['error_student_inactive'] = 'O estudante não está mais ativo nesta atividade (sem inscrição, ou com inscrição ou conta suspensa), por isso o envio não foi encaminhado à IA.';
$string['error_unreadable_file'] = 'A IA não conseguiu ler o arquivo enviado; avalie o envio manualmente.';
$string['errordigest_footer'] = 'Você recebe esta mensagem porque seu endereço consta nas configurações de notificação de erros do Assign AI.';
$string['errordigest_group'] = '{$a->course} / {$a->activity} - {$a->kind}: {$a->count} envio(s)';
$string['errordigest_intro'] = 'Os seguintes erros de revisão por IA precisam de atenção:';
$string['errordigest_kind_failed'] = 'A revisão por IA falhou';
$string['errordigest_kind_filetoolarge'] = 'Um arquivo é grande demais';
$string['errordigest_kind_inconsistent'] = 'Avaliações de IA inconsistentes, requer revisão manual';
$string['errordigest_kind_payloadtoolarge'] = 'Arquivos enviados grandes demais';
$string['errordigest_kind_servicerejected'] = 'O serviço de IA rejeitou os arquivos por serem grandes demais';
$string['errordigest_kind_unreadable'] = 'Arquivo ilegível, requer revisão manual';
$string['errordigest_more'] = '... e mais {$a} grupo(s) que serão informados no próximo resumo.';
$string['errordigest_subject'] = '{$a->site}: {$a->count} erro(s) de revisão por IA precisam de atenção';
$string['errornotifyemails'] = 'Endereços de e-mail para notificação';
$string['errornotifyemails_desc'] = 'Um endereço de e-mail por linha (vírgulas e ponto e vírgula também são aceitos), até 10. Cada endereço recebe seu próprio e-mail separado, portanto os endereços não são expostos entre si. O resumo é enviado a cada 10 minutos e somente quando há novos erros. Contém apenas o curso, a atividade, o tipo de erro, o número de envios afetados e um link para o histórico de IA.';
$string['errornotifyemails_invalid'] = 'Estes endereços não são válidos: {$a}';
$string['errornotifyemails_toomany'] = 'Endereços demais: no máximo {$a} são permitidos.';
$string['errornotifyenabled'] = 'Enviar resumos de erros de IA por e-mail';
$string['errornotifyenabled_desc'] = 'Envia aos administradores por e-mail um resumo dos erros de IA, agrupados por curso e atividade, no máximo a cada 10 minutos. Inclui falhas definitivas e envios que exigem revisão manual. Não são incluídos nomes de alunos, nomes de arquivos nem detalhes do erro.';
$string['errorparsingguide'] = 'Erro ao analisar a resposta do guia de avaliação: {$a}';
$string['errorparsingrubric'] = 'Erro ao analisar a resposta da rúbrica: {$a}';
$string['eventsubmissionsenttoai'] = 'Envio enviado ao serviço de IA';
$string['eventsubmissionsenttoai_desc'] = 'O usuário com id \'{$a->userid}\' enviou o envio do usuário com id \'{$a->relateduserid}\' ao endpoint do serviço de IA \'{$a->endpoint}\' na tarefa com id de módulo do curso \'{$a->cmid}\'. Resultado: {$a->result}.';
$string['feedbackcomments'] = 'Comentários';
$string['feedbackcommentsfull'] = 'Comentários de feedback';
$string['fullname'] = 'Nome completo';
$string['grade'] = 'Nota';
$string['gradesuccess'] = 'Nota inserida com sucesso';
$string['gradingfailed_body'] = 'A avaliação por IA da tarefa "{$a->assignment}" (estudante: {$a->student}) falhou e as novas tentativas automáticas se esgotaram. Último erro: {$a->error}';
$string['gradingfailed_subject'] = 'Falha na avaliação por IA: {$a}';
$string['invalidpendingrecord'] = 'O registro de IA não pertence a esta tarefa.';
$string['lastmodified'] = 'Última modificação';
$string['limitwait_after'] = 'depois de {$a}';
$string['limitwait_body'] = 'As revisões com IA da tarefa "{$a->assignment}" atingiram o limite de solicitações de IA. Os envios pendentes não foram marcados como falhos: aguardam e são enviados novamente de forma automática {$a->when}. Você pode vê-los com o status "aguardando o limite" na página de revisão.';
$string['limitwait_link'] = 'Abrir a página de revisão';
$string['limitwait_status'] = 'Aguardando o limite de solicitações de IA. Será tentado novamente de forma automática {$a}.';
$string['limitwait_subject'] = 'Revisão com IA em espera: {$a}';
$string['log'] = 'Registro';
$string['logdetails'] = 'Detalhes do registro de IA';
$string['logerror'] = 'Erro';
$string['logfailed'] = 'Falhou';
$string['logrubriccriterionbyid'] = 'corresponde por id ({$a})';
$string['logrubriccriterionbyname'] = 'corresponde por nome (id do critério {$a})';
$string['logrubriccriterionnotmatched'] = 'SEM correspondência';
$string['logrubricdiagfailed'] = 'Não foi possível gerar o diagnóstico de correspondência da rubrica.';
$string['logrubricfailurereason'] = 'motivo: {$a}';
$string['logrubricinvalidjson'] = 'O JSON da rubrica armazenado é inválido:';
$string['logrubricjson'] = 'JSON da rubrica (resposta da IA)';
$string['logrubriclevelbyid'] = 'id do nível {$a}';
$string['logrubriclevelbypoints'] = 'id do nível {$a} (corresponde por pontos)';
$string['logrubriclevelnotmatched'] = 'nível SEM correspondência';
$string['logrubricmatchfailed'] = 'Correspondência da rubrica: FALHOU ({$a->matched}/{$a->total})';
$string['logrubricmatchok'] = 'Correspondência da rubrica: OK ({$a->matched}/{$a->total})';
$string['logrubricmodelegacy'] = 'Modo de correspondência: legado (registro sem ids, salvo por uma versão anterior do plugin ou do serviço de IA)';
$string['logrubricmodestrict'] = 'Modo de correspondência: estrito (o registro inclui ids do Moodle)';
$string['logrubricnodefinition'] = 'Nenhuma definição de rubrica está disponível para a correspondência; apenas o JSON armazenado é exibido.';
$string['logsuccess'] = 'Sucesso';
$string['manytasksreviewed'] = '{$a} tarefas revisadas';
$string['messageprovider:gradingfailed'] = 'Notificações de falha na avaliação por IA';
$string['missingtaskparams'] = 'Parâmetros da tarefa ausentes. Não é possível iniciar o processamento em lote da IA.';
$string['modaltitle'] = 'Feedback da IA';
$string['namesnothidden_notice'] = 'Não foi possível ocultar os nomes e os endereços de e-mail antes de a IA ler este trabalho. Verifique o resultado antes de aprovar ou atribuir a nota.';
$string['nopermissiontochangestatus'] = 'Você não tem permissão para salvar ou aprovar alterações nas revisões com IA. Você só pode ver os detalhes.';
$string['norecords'] = 'Nenhum registro encontrado';
$string['nostatus'] = 'Sem feedback';
$string['nosubmissions'] = 'Nenhum envio encontrado para processar.';
$string['notasksfound'] = 'Nenhuma tarefa para revisar';
$string['notenantselected'] = 'Nenhum tenant está selecionado. Use o seletor de tenant para escolher o tenant a configurar. Até lá, os valores exibidos são os padrões do plugin e não podem ser salvos.';
$string['onetaskreviewed'] = '1 tarefa revisada';
$string['overredacted_notice'] = 'O serviço de IA ocultou uma parte excepcionalmente grande deste trabalho ao proteger o nome do aluno, por isso o resultado pode não refletir o que foi escrito. Leia o envio antes de atribuir a nota.';
$string['pluginname'] = 'Assignment IA';
$string['privacy:metadata:datacurso_ai'] = 'Os dados do envio são enviados ao provedor de IA Datacurso para gerar notas e feedback. Somente os campos listados aqui saem do site, e os identificadores são pseudonimizados ou substituídos por valores neutros, exceto que os nomes do aluno são enviados junto com o texto ou os arquivos do envio, somente para que o serviço possa ocultá-los. O prazo de retenção e a localização de armazenamento desses dados são regidos pelo serviço de IA da Datacurso: a Data Curso LLC trata esses dados em nome do site, por meio do Datacurso AI Provider. O serviço não armazena envios: ele os processa em memória e os repassa ao modelo de IA externo, cuja retenção segue os seus próprios termos. O que é mantido fica associado ao pseudônimo enviado com a solicitação: os contadores dos limites até o fim da sua janela, as solicitações sem assinatura válida por 90 dias e o detalhe de consumo, que perde o pseudônimo aos 90 dias e é excluído aos 400 dias. O Datacurso AI Provider exclui e exporta esses registros por meio da API de privacidade do Moodle. O livro de créditos da loja de licenças é mantido enquanto a licença existir; o acesso ou a exclusão é solicitado ao suporte da Datacurso em https://shop.datacurso.com.';
$string['privacy:metadata:datacurso_ai:assessment_guide'] = 'A definição do guia de avaliação (critérios, descrições e pontuações máximas), quando a tarefa usa um.';
$string['privacy:metadata:datacurso_ai:assignment_activity_instructions'] = 'As instruções da atividade escritas pelo professor.';
$string['privacy:metadata:datacurso_ai:assignment_description'] = 'A descrição da tarefa escrita pelo professor.';
$string['privacy:metadata:datacurso_ai:assignment_title'] = 'Um marcador neutro ([ASSIGNMENT]) no lugar do nome da tarefa.';
$string['privacy:metadata:datacurso_ai:course'] = 'Um marcador neutro ([COURSE]) no lugar do nome do curso.';
$string['privacy:metadata:datacurso_ai:course_id'] = 'Um valor neutro (0) no lugar do id do curso.';
$string['privacy:metadata:datacurso_ai:lang'] = 'O idioma solicitado para o feedback.';
$string['privacy:metadata:datacurso_ai:maximum_grade'] = 'A nota máxima, ou o número de pontos da escala.';
$string['privacy:metadata:datacurso_ai:prompt'] = 'As instruções adicionais de avaliação escritas pelo professor para a tarefa.';
$string['privacy:metadata:datacurso_ai:redaction_terms'] = 'Os nomes do aluno, enviados junto com o texto ou os arquivos do envio e apenas para que o serviço os oculte em memória antes de o modelo de IA ler o trabalho; eles não são guardados. Os endereços de e-mail escritos no texto também são ocultados. Nomes visíveis em imagens, páginas digitalizadas, áudio e vídeo, e nomes de usuário ou números de identificação escritos no texto, não são ocultados.';
$string['privacy:metadata:datacurso_ai:rubric'] = 'A definição da rubrica (critérios e níveis), quando a tarefa usa uma.';
$string['privacy:metadata:datacurso_ai:student_name'] = 'Um marcador ([STUDENT_NAME]) no lugar do nome completo do aluno.';
$string['privacy:metadata:datacurso_ai:submission_assign'] = 'O texto online do envio.';
$string['privacy:metadata:datacurso_ai:submission_files'] = 'Os arquivos anexados ao envio, somente quando o aluno enviou arquivos, com nomes neutros. O texto de PDFs, documentos de texto, apresentações e arquivos de texto é tarjado; imagens, páginas digitalizadas, figuras dentro de documentos, áudio e vídeo não são. Planilhas são tarjadas da mesma forma quando o serviço consegue convertê-las e, caso contrário, não são enviadas; arquivos compactados e arquivos ilegíveis não são enviados ao modelo de IA.';
$string['privacy:metadata:datacurso_ai:tenant_id'] = 'O número do tenant do Workplace cuja licença a solicitação usa. A conexão compartilhada da Datacurso (aiprovider_datacurso) o adiciona à solicitação; este plugin não o define.';
$string['privacy:metadata:datacurso_ai:userid'] = 'Um token pseudônimo, restrito ao site, derivado do identificador do revisor (professor ou avaliador); o id de usuário do Moodle não é enviado. O titular deste pseudônimo é o professor que pediu a revisão (ou o avaliador configurado), não o aluno; o identificador do aluno só é usado como último recurso, quando não há nenhum dos dois.';
$string['privacy:metadata:local_assign_ai_config'] = 'Armazena a configuração de IA por tarefa.';
$string['privacy:metadata:local_assign_ai_config:assignmentid'] = 'A tarefa à qual a configuração pertence.';
$string['privacy:metadata:local_assign_ai_config:autograde'] = 'Se as notas e os feedbacks gerados pela IA são aplicados automaticamente sem aprovação do professor.';
$string['privacy:metadata:local_assign_ai_config:delayminutes'] = 'O número de minutos de espera antes de enviar um envio ao serviço de IA.';
$string['privacy:metadata:local_assign_ai_config:enableai'] = 'Se a revisão por IA está habilitada para a tarefa.';
$string['privacy:metadata:local_assign_ai_config:graderid'] = 'O usuário registrado como avaliador para notas aplicadas pela IA.';
$string['privacy:metadata:local_assign_ai_config:lang'] = 'O idioma solicitado para o feedback gerado pela IA.';
$string['privacy:metadata:local_assign_ai_config:prompt'] = 'As instruções adicionais de avaliação escritas pelo professor e enviadas ao serviço de IA.';
$string['privacy:metadata:local_assign_ai_config:timecreated'] = 'A data de criação da configuração.';
$string['privacy:metadata:local_assign_ai_config:timemodified'] = 'A data da última modificação da configuração.';
$string['privacy:metadata:local_assign_ai_config:usedelay'] = 'Se o processamento por IA dos envios é adiado.';
$string['privacy:metadata:local_assign_ai_config:usermodified'] = 'O usuário que modificou a configuração por último.';
$string['privacy:metadata:local_assign_ai_pending'] = 'Armazena os feedbacks gerados pela IA pendentes de aprovação.';
$string['privacy:metadata:local_assign_ai_pending:approval_token'] = 'Token único usado para rastrear aprovações.';
$string['privacy:metadata:local_assign_ai_pending:assessment_guide_response'] = 'O feedback do guia de avaliação gerado pela IA.';
$string['privacy:metadata:local_assign_ai_pending:assignmentid'] = 'A tarefa à qual este feedback de IA pertence.';
$string['privacy:metadata:local_assign_ai_pending:attemptnumber'] = 'O número da tentativa de envio à qual este feedback da IA se refere.';
$string['privacy:metadata:local_assign_ai_pending:courseid'] = 'O curso associado a este feedback.';
$string['privacy:metadata:local_assign_ai_pending:edited'] = 'Se esta avaliação reflete uma edição do envio pelo estudante.';
$string['privacy:metadata:local_assign_ai_pending:errormessage'] = 'O erro relatado quando o processamento da IA falhou.';
$string['privacy:metadata:local_assign_ai_pending:errornotifiedtime'] = 'Momento em que este registro foi incluído pela última vez no e-mail de resumo de erros para administradores.';
$string['privacy:metadata:local_assign_ai_pending:grade'] = 'A nota proposta gerada pela IA.';
$string['privacy:metadata:local_assign_ai_pending:message'] = 'A mensagem de feedback gerada pela IA.';
$string['privacy:metadata:local_assign_ai_pending:rubric_response'] = 'O feedback de rúbrica gerado pela IA.';
$string['privacy:metadata:local_assign_ai_pending:status'] = 'O status de aprovação do feedback.';
$string['privacy:metadata:local_assign_ai_pending:submissionid'] = 'A tentativa de envio para a qual este feedback da IA foi gerado.';
$string['privacy:metadata:local_assign_ai_pending:submissionmodified'] = 'A data de modificação do envio registrada quando este feedback da IA foi gerado.';
$string['privacy:metadata:local_assign_ai_pending:title'] = 'O título do feedback gerado.';
$string['privacy:metadata:local_assign_ai_pending:userid'] = 'O usuário para quem o feedback da IA foi gerado.';
$string['privacy:metadata:local_assign_ai_queue'] = 'Enfileira tarefas de processamento de IA com atraso.';
$string['privacy:metadata:local_assign_ai_queue:payload'] = 'O conteúdo da tarefa, que inclui os identificadores de usuário e de módulo do curso do envio a processar.';
$string['processed'] = '{$a} envio(s) processado(s) com sucesso.';
$string['processing'] = 'Processando';
$string['processingerror'] = 'Ocorreu um erro ao processar a revisão com IA.';
$string['promptdefaulttext'] = 'Responda com tom empático e motivador';
$string['providerupdaterequired'] = 'O Assignment IA não está disponível no momento. Entre em contato com o administrador do site.';
$string['providerupdaterequired_admin'] = 'O Assignment IA precisa do provedor de IA Datacurso (aiprovider_datacurso) 1.7.0 ou posterior. A versão instalada é anterior, então o Assignment IA está pausado e o restante do site continua funcionando. Atualize o provedor de IA Datacurso para instalar e usar o Assignment IA.';
$string['qualify'] = 'Avaliar';
$string['queued'] = 'Todos os envios foram colocados na fila para revisão pela IA. Serão processados em breve.';
$string['reloadpage'] = 'Recarregue a página para ver os resultados atualizados.';
$string['require_approval'] = 'Revisar resposta da IA';
$string['retry'] = 'Tentar novamente';
$string['retryallfailed'] = 'Tentar novamente os que falharam';
$string['retryallqueued'] = '{$a} revisão(ões) com falha recolocada(s) na fila.';
$string['retryqueued'] = 'Revisão recolocada na fila; será processada em breve.';
$string['review'] = 'Revisar';
$string['reviewaidisabled'] = 'A revisão com IA está desativada para esta tarefa.';
$string['reviewall'] = 'Revisar todos';
$string['reviewcancelled'] = 'Revisão com IA cancelada.';
$string['reviewhistory'] = 'Histórico de revisão com IA';
$string['reviewnotsubmitted'] = 'A tentativa de envio não está no estado enviado, portanto não pode ser revisada pela IA.';
$string['reviewwithai'] = 'Revisão com IA';
$string['rubricfailed'] = 'Falha ao injetar a rúbrica após 20 tentativas';
$string['rubricmustarray'] = 'A resposta da rúbrica deve ser uma matriz.';
$string['rubricsuccess'] = 'Rúbrica inserida com sucesso';
$string['save'] = 'Salvar';
$string['saveapprove'] = 'Salvar e Aprovar';
$string['skippedfiles_generic'] = 'A IA não conseguiu ler alguns dos arquivos anexados e não os considerou. Revise os arquivos do envio antes de avaliar.';
$string['skippedfiles_notice'] = 'A IA não conseguiu ler estes arquivos e não os considerou: {$a}. Revise-os antes de avaliar.';
$string['status'] = 'Status';
$string['statusapprove'] = 'Aprovado';
$string['statuserror'] = 'Erro';
$string['statuspending'] = 'Pendente';
$string['statusrejected'] = 'Rejeitado';
$string['statussuperseded'] = 'Substituído (tentativa anterior)';
$string['submission_draft'] = 'Rascunho';
$string['submission_new'] = 'Novo';
$string['submission_none'] = 'Sem envio';
$string['submission_submitted'] = 'Enviado';
$string['submittedfiles'] = 'Arquivos enviados';
$string['superseded'] = 'Substituído';
$string['task_process_ai_queue'] = 'Processar fila adiada do Assign AI';
$string['task_reap_stuck'] = 'Limpar envios de IA travados';
$string['task_retry_failed'] = 'Tentar novamente os envios de IA com falha';
$string['task_send_error_digest'] = 'Enviar resumo de erros de IA';
$string['task_skipped_plugindisabled'] = 'O Assignment IA está desativado no provedor de IA Datacurso; a tarefa foi ignorada.';
$string['task_skipped_providerupdaterequired'] = 'O Assignment IA precisa do provedor de IA Datacurso 1.7.0 ou posterior; a tarefa foi ignorada até que o provedor seja atualizado.';
$string['unexpectederror'] = 'Ocorreu um erro inesperado: {$a}';
$string['usedelay'] = 'Usar revisão atrasada';
$string['usedelay_help'] = 'Se ativado, a revisão com IA será executada após um tempo de espera configurável em vez de ser executada imediatamente.';
$string['validity'] = 'Vigência';
$string['viewaifeedback'] = 'Ver feedback da IA';
$string['viewdetails'] = 'Ver detalhes';
$string['viewlog'] = 'Ver registro';
