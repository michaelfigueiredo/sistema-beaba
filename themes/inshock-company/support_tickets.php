<?php $this->layout("_theme_company", ["head" => $head]); ?>

<section class="dashboard-section mb-2">
    <div class="section-header d-flex justify-content-between align-items-center">
        <h2 class="section-title">Chamados de Suporte</h2>
        <div class="d-flex align-items-center">
            <select id="filterStatus" class="form-control form-control-sm mr-3" style="width: 150px;">
                <option value="">Todos os Status</option>
                <?php foreach ($statuses as $status): ?>
                    <option value="<?= $status ?>" <?= ($filter_status === $status) ? "selected" : "" ?>>
                        <?= ucfirst($status) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <button id="btnNewTicket" class="btn btn-primary btn-sm">
                Novo Ticket
            </button>
        </div>
    </div>
</section>

<div class="line"></div>

<?php if ($message): ?>
    <div class="ajax_response"><?= $message; ?></div>
<?php endif; ?>

<section class="section-table">
    <div class="card shadow-default">
        <div class="card-body table-responsive">
            <table id="ticketsTable" class="table table-striped w-100">
                <thead class="bg-primary text-white">
                    <tr>
                        <th>ID</th>
                        <th>Status</th>
                        <th>Solicitante</th>
                        <th>Última Mensagem</th>
                        <th>Criado em</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($tickets)): ?>
                        <?php foreach ($tickets as $ticket): ?>
                            <?php
                            $statusClass = match ($ticket->status) {
                                "open" => "badge-success",
                                "pending" => "badge-warning",
                                "closed" => "badge-secondary",
                                default => "badge-info"
                            };
                            
                            $statusLabel = match ($ticket->status) {
                                "open" => "Aberto",
                                "pending" => "Pendente",
                                "closed" => "Fechado",
                                default => ucfirst($ticket->status)
                            };
                            
                            $roleLabel = match ($ticket->requester_role) {
                                "admin" => "Administrador",
                                "gestor_escola" => "Gestor",
                                "responsavel" => "Responsável",
                                default => $ticket->requester_role
                            };
                            
                            // Decodificar mensagens para contar
                            $messages = json_decode($ticket->messages, true);
                            $messageCount = is_array($messages) ? count($messages) : 0;
                            ?>
                            <tr>
                                <td>#<?= $ticket->id ?></td>
                                <td>
                                    <span class="badge <?= $statusClass ?>">
                                        <?= $statusLabel ?>
                                    </span>
                                </td>
                                <td><?= "{$ticket->user} ({$roleLabel})" ?></td>
                                <td>
                                    <small class="text-muted">
                                        <?= $messageCount ?> <?= $messageCount === 1 ? 'mensagem' : 'mensagens' ?>
                                    </small>
                                </td>
                                <td><?= date("d/m/Y H:i", strtotime($ticket->created_at)) ?></td>
                                <td class="section-right">
                                    <a class="view-ticket white"
                                       href="<?= url("/painel/suporte/" . $ticket->id) ?>"
                                       data-id="<?= $ticket->id ?>"
                                       data-toggle="tooltip"
                                       data-placement="top"
                                       title="Visualizar Ticket">
                                        <i class="material-icons">visibility</i>
                                    </a>
                                    
                                    <?php if (in_array($user->role, ["admin", "gestor_escola"])): ?>
                                        <a class="edit-status ml-2"
                                           data-id="<?= $ticket->id ?>"
                                           data-status="<?= $ticket->status ?>"
                                           data-toggle="tooltip"
                                           data-placement="top"
                                           title="Alterar Status">
                                            <i class="material-icons">edit</i>
                                        </a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>

<!-- Modal: Novo Ticket -->
<div class="modal fade" id="ticketModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Novo Ticket de Suporte</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Fechar">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="ticketForm">
                <?= csrf_input() ?>
                <div class="modal-body">
                    <div class="alert alert-info">
                        <i class="material-icons align-middle">info</i>
                        Descreva detalhadamente seu problema ou dúvida. Nossa equipe responderá em breve.
                    </div>
                    
                    <div class="form-group">
                        <label for="ticket_message">Mensagem <span class="text-danger">*</span></label>
                        <textarea class="form-control" 
                                  name="message" 
                                  id="ticket_message" 
                                  rows="6" 
                                  placeholder="Descreva o problema ou dúvida..."
                                  required></textarea>
                        <small class="form-text text-muted">Mínimo 10 caracteres</small>
                    </div>
                </div>
                <div class="modal-footer d-flex justify-content-between align-items-center">
                    <small class="text-muted"></small>
                    <div>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary">Enviar Ticket</button>
                    </div>
                </div>
            </form>
        </div>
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