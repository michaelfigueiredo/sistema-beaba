<?php $this->layout("_theme_company", ["head" => $head]); ?>

<section class="dashboard-section mb-2">
    <div class="section-header d-flex justify-content-between align-items-center">
        <div>
            <h2 class="section-title">Ticket #<?= $ticket_data["id"] ?></h2>
            <small class="text-muted">
                Criado <?= $ticket_data["created_at_relative"] ?>
            </small>
        </div>
        <div>
            <?php if ($can_edit_status): ?>
                <button class="btn btn-warning btn-sm mr-2 edit-status" 
                        data-id="<?= $ticket->id ?>"
                        data-status="<?= $ticket->status ?>">
                    <i class="material-icons align-middle" style="font-size: 16px;">edit</i>
                    Alterar Status
                </button>
            <?php endif; ?>
            <a href="<?= url("/painel/suporte") ?>" class="btn btn-secondary btn-sm">
                <i class="material-icons align-middle" style="font-size: 16px;">arrow_back</i>
                Voltar
            </a>
        </div>
    </div>
</section>

<div class="line"></div>

<?php if ($message): ?>
    <div class="ajax_response"><?= $message; ?></div>
<?php endif; ?>

<div class="row">
    <!-- Coluna Esquerda: Informações do Ticket -->
    <div class="col-md-4">
        <div class="card shadow-default mb-3">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Informações do Ticket</h5>
            </div>
            <div class="card-body">
                <div class="info-item mb-3">
                    <label class="font-weight-bold text-muted d-block mb-1">
                        <i class="material-icons align-middle" style="font-size: 18px;"><?= $ticket_data["status"]["icon"] ?></i>
                        Status
                    </label>
                    <span class="badge <?= $ticket_data["status"]["class"] ?> p-2" style="font-size: 14px;">
                        <?= $ticket_data["status"]["label"] ?>
                    </span>
                </div>
                
                <div class="info-item mb-3">
                    <label class="font-weight-bold text-muted d-block mb-1">
                        <i class="material-icons align-middle" style="font-size: 18px;"><?= $ticket_data["requester"]["icon"] ?></i>
                        Solicitante
                    </label>
                    <span><?= $ticket_data["requester"]["label"] ?></span>
                </div>
                
                <div class="info-item mb-3">
                    <label class="font-weight-bold text-muted d-block mb-1">
                        <i class="material-icons align-middle" style="font-size: 18px;">event</i>
                        Criado em
                    </label>
                    <span><?= $ticket_data["created_at"] ?></span>
                    <small class="d-block text-muted"><?= $ticket_data["created_at_relative"] ?></small>
                </div>
                
                <div class="info-item">
                    <label class="font-weight-bold text-muted d-block mb-1">
                        <i class="material-icons align-middle" style="font-size: 18px;">update</i>
                        Última atualização
                    </label>
                    <span><?= $ticket_data["updated_at"] ?></span>
                    <small class="d-block text-muted"><?= $ticket_data["updated_at_relative"] ?></small>
                </div>
            </div>
        </div>
    </div>

    <!-- Coluna Direita: Histórico de Mensagens -->
    <div class="col-md-8">
        <div class="card shadow-default mb-3">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="material-icons align-middle mr-1">forum</i>
                    Histórico de Mensagens
                </h5>
                <span class="badge badge-light px-3 py-2">
                    <?= $messages_count ?> <?= $messages_count === 1 ? 'mensagem' : 'mensagens' ?>
                </span>
            </div>
            <div class="card-body p-0">
                <div class="messages-timeline" style="max-height: 600px; overflow-y: auto; padding: 20px;">
                    <?php if (!empty($messages)): ?>
                        <?php foreach ($messages as $msg): ?>
                            <div class="message-item position-relative <?= !$msg["is_last"] ? 'mb-4' : '' ?>" data-index="<?= $msg["index"] ?>">
                                <!-- Timeline Line -->
                                <?php if (!$msg["is_last"]): ?>
                                    <div class="timeline-line position-absolute bg-<?= $msg["author_color"] ?>" 
                                         style="left: 23px; top: 48px; width: 2px; height: calc(100% + 16px); opacity: 0.3;">
                                    </div>
                                <?php endif; ?>
                                
                                <div class="d-flex">
                                    <!-- Avatar -->
                                    <div class="message-avatar-wrapper position-relative" style="min-width: 48px;">
                                        <div class="message-avatar bg-<?= $msg["author_color"] ?> text-white rounded-circle d-flex align-items-center justify-content-center shadow-sm" 
                                             style="width: 48px; height: 48px; position: relative; z-index: 2;">
                                            <i class="material-icons" style="font-size: 24px;"><?= $msg["author_icon"] ?></i>
                                        </div>
                                        <?php if ($msg["is_first"]): ?>
                                            <span class="badge badge-<?= $msg["author_color"] ?> badge-sm position-absolute" 
                                                  style="top: -5px; right: -5px; font-size: 9px; padding: 2px 5px;"
                                                  title="Primeira mensagem">
                                                <i class="material-icons" style="font-size: 10px;">star</i>
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <!-- Conteúdo -->
                                    <div class="message-content-wrapper flex-grow-1 ml-3">
                                        <div class="message-header d-flex justify-content-between align-items-start mb-2">
                                            <div>
                                                <h6 class="mb-0 font-weight-bold text-<?= $msg["author_color"] ?>">
                                                    <?= $msg["author_name"] ?>
                                                    <span class="badge badge-outline-<?= $msg["author_color"] ?> badge-sm ml-2" style="font-weight: normal; font-size: 10px;">
                                                        <?= $msg["author_label"] ?>
                                                    </span>
                                                </h6>
                                                <small class="text-muted d-flex align-items-center mt-1">
                                                    <i class="material-icons mr-1" style="font-size: 14px;">schedule</i>
                                                    <?= $msg["created_at"] ?>
                                                    <span class="mx-1">•</span>
                                                    <?= $msg["created_at_relative"] ?>
                                                </small>
                                            </div>
                                        </div>
                                        
                                        <div class="message-body bg-light border border-<?= $msg["author_color"] ?> rounded p-2 shadow-sm" 
                                             style="border-left-width: 3px !important;">
                                            <div class="message-text" style="line-height: 1.6;">
                                                <?= nl2br(htmlspecialchars($msg["text"])) ?>
                                            </div>
                                            
                                            <?php if ($msg["has_meta"]): ?>
                                                <div class="message-meta mt-2 pt-2 border-top">
                                                    <small class="text-muted">
                                                        <i class="material-icons align-middle" style="font-size: 12px;">info</i>
                                                        Metadados adicionais disponíveis
                                                    </small>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                        
                        <!-- Fim do histórico -->
                        <div class="text-center py-3">
                            <div class="d-inline-flex align-items-center text-muted">
                                <div style="height: 1px; width: 40px; background: currentColor; opacity: 0.3;"></div>
                                <small class="mx-3">
                                    <i class="material-icons align-middle" style="font-size: 16px;">check_circle</i>
                                    Fim do histórico
                                </small>
                                <div style="height: 1px; width: 40px; background: currentColor; opacity: 0.3;"></div>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="text-center text-muted py-5">
                            <div class="empty-state">
                                <i class="material-icons mb-3" style="font-size: 80px; opacity: 0.2;">chat_bubble_outline</i>
                                <h5 class="text-muted">Nenhuma mensagem ainda</h5>
                                <p class="mb-0">Esta conversa não possui mensagens.</p>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Nova Resposta -->
        <?php if ($can_reply): ?>
            <div class="card shadow-default">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">
                        <i class="material-icons align-middle">reply</i>
                        Adicionar Resposta
                    </h5>
                </div>
                <form id="replyForm" class="card-body">
                    <?= csrf_input() ?>
                    <input type="hidden" name="ticket_id" value="<?= $ticket->id ?>">
                    
                    <div class="form-group">
                        <label for="reply_message">Sua mensagem</label>
                        <textarea class="form-control" 
                                  name="message" 
                                  id="reply_message" 
                                  rows="4" 
                                  placeholder="Digite sua mensagem..."
                                  required></textarea>
                    </div>
                    
                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-success">
                            <i class="material-icons align-middle" style="font-size: 16px;">send</i>
                            Enviar Resposta
                        </button>
                    </div>
                </form>
            </div>
        <?php else: ?>
            <div class="alert alert-info d-flex align-items-center">
                <i class="material-icons mr-2">info</i>
                <span>Este ticket está fechado. Entre em contato com o suporte para reabri-lo.</span>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Modal: Alterar Status -->
<div class="modal fade" id="statusModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Alterar Status do Ticket</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Fechar">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="statusForm">
                <?= csrf_input() ?>
                <input type="hidden" name="id" id="status_ticket_id">
                
                <div class="modal-body">
                    <div class="form-group">
                        <label for="ticket_status">Novo Status</label>
                        <select class="form-control" name="status" id="ticket_status" required>
                            <option value="open">Aberto</option>
                            <option value="pending">Pendente</option>
                            <option value="closed">Fechado</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer d-flex justify-content-between align-items-center">
                    <small class="text-muted" id="status_updated_at"></small>
                    <div>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary">Salvar</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>