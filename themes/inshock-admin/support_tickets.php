<?php $this->layout("_theme_admin", ["head" => $head]); ?>

<!--
    Página de Gestão de Tickets de Suporte
    - Lista tickets com filtros (escola, status, papel do solicitante).
    - Modal para criar/editar ticket.
    - Modal para visualizar e adicionar mensagens.
    - Todos os textos e comentários em PT-BR.
-->

<section class="dashboard-section mb-2">
    <div class="section-header d-flex justify-content-between align-items-center">
        <h2 class="section-title">Tickets de Suporte</h2>

        <div class="d-flex align-items-center">
            <!-- Filtros rápidos -->
            <form id="filtersForm" class="form-inline mr-2" method="get" action="<?= url('/admin/suporte'); ?>">
                <div class="form-group mr-2">
                    <label for="f_school_id" class="mr-1">Escola</label>
                    <input type="number"
                           class="form-control form-control-sm"
                           id="f_school_id"
                           name="school_id"
                           min="1"
                           value="<?= (int)($filters['school_id'] ?? 0); ?>"
                           placeholder="ID">
                </div>

                <div class="form-group mr-2">
                    <label for="f_status" class="mr-1">Status</label>
                    <?php
                    $statusOpt = ['' => 'Todos', 'open' => 'Aberto', 'pending' => 'Pendente', 'closed' => 'Fechado'];
                    $statusSel = (string)($filters['status'] ?? '');
                    ?>
                    <select class="form-control form-control-sm" id="f_status" name="status">
                        <?php foreach ($statusOpt as $k => $v): ?>
                            <option value="<?= $k; ?>" <?= $statusSel === $k ? 'selected' : ''; ?>><?= $v; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group mr-2">
                    <label for="f_role" class="mr-1">Papel</label>
                    <?php
                    $roleOpt = ['' => 'Todos', 'admin' => 'Admin', 'gestor_escola' => 'Gestor Escola', 'responsavel' => 'Responsável'];
                    $roleSel = (string)($filters['requester_role'] ?? '');
                    ?>
                    <select class="form-control form-control-sm" id="f_role" name="requester_role">
                        <?php foreach ($roleOpt as $k => $v): ?>
                            <option value="<?= $k; ?>" <?= $roleSel === $k ? 'selected' : ''; ?>><?= $v; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <button class="btn btn-outline-primary btn-sm" type="submit">
                    Filtrar
                </button>
            </form>

            <button id="btnAddTicket" class="btn btn-primary btn-sm">
                Novo Ticket
            </button>
        </div>
    </div>
</section>

<div class="line"></div>

<section class="section-table">
    <div class="card shadow-default">
        <div class="card-body table-responsive">
            <!-- Tabela principal de tickets -->
            <table id="ticketsTable" class="table table-striped w-100">
                <thead class="bg-primary text-white">
                    <tr>
                        <th>ID</th>
                        <th>Escola</th>
                        <th>Solicitante</th>
                        <th>Status</th>
                        <th>Mensagens</th>
                        <th>Criado em</th>
                        <th>Atualizado em</th>
                        <th class="text-right">Ações</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (!empty($tickets)): ?>
                    <?php foreach ($tickets as $t): ?>
                        <?php
                        $msgs = json_decode($t->messages ?? "[]", true) ?: [];
                        $msgCount = count($msgs);
                        $status = (string)($t->status ?? 'open');
                        $badgeClass = [
                            'open' => 'badge-info',
                            'pending' => 'badge-warning',
                            'closed' => 'badge-secondary'
                        ][$status] ?? 'badge-light';
                        $statusLabel = [
                            'open' => 'Aberto',
                            'pending' => 'Pendente',
                            'closed' => 'Fechado'
                        ][$status] ?? ucfirst($status);
                        $roleLabel = [
                            'admin' => 'Admin',
                            'gestor_escola' => 'Gestor Escola',
                            'responsavel' => 'Responsável'
                        ][$t->requester_role ?? ''] ?? ($t->requester_role ?? '');
                        ?>
                        <tr>
                            <td>#<?= (int)$t->id; ?></td>
                            <td>#<?= (int)$t->school_id; ?></td>
                            <td><span class="badge badge-light"><?= htmlspecialchars($roleLabel, ENT_QUOTES, 'UTF-8'); ?></span></td>
                            <td><span class="badge <?= $badgeClass; ?>"><?= $statusLabel; ?></span></td>
                            <td>
                                <button type="button"
                                        class="btn btn-sm btn-outline-secondary open-messages"
                                        data-id="<?= (int)$t->id; ?>"
                                        data-toggle="tooltip"
                                        title="Abrir mensagens">
                                    <?= $msgCount; ?> mensagens
                                </button>
                            </td>
                            <td><?= date("d/m/Y H:i", strtotime($t->created_at)); ?></td>
                            <td><?= date("d/m/Y H:i", strtotime($t->updated_at)); ?></td>
                            <td class="text-right">
                                <div class="btn-group btn-group-sm" role="group">
                                    <button class="btn btn-outline-primary edit-ticket"
                                            data-id="<?= (int)$t->id; ?>"
                                            title="Editar">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn btn-outline-danger delete-ticket"
                                            data-id="<?= (int)$t->id; ?>"
                                            data-title="Ticket #<?= (int)$t->id; ?>"
                                            title="Excluir">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                    <div class="btn-group btn-group-sm" role="group">
                                        <button id="btnStatusDrop<?= (int)$t->id; ?>" type="button" class="btn btn-outline-dark dropdown-toggle"
                                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            Status
                                        </button>
                                        <div class="dropdown-menu" aria-labelledby="btnStatusDrop<?= (int)$t->id; ?>">
                                            <a class="dropdown-item set-status" href="#" data-id="<?= (int)$t->id; ?>" data-status="open">Aberto</a>
                                            <a class="dropdown-item set-status" href="#" data-id="<?= (int)$t->id; ?>" data-status="pending">Pendente</a>
                                            <a class="dropdown-item set-status" href="#" data-id="<?= (int)$t->id; ?>" data-status="closed">Fechado</a>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>

<!-- Modal: Criar/Editar Ticket -->
<div class="modal fade" id="ticketModal" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title">Ticket de Suporte</h5>
        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Fechar">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <!-- Observação: o JS decide entre /suporte/criar e /suporte/{id}/editar pela presença do campo id -->
      <form id="ticketForm" autocomplete="off">
        <?= csrf_input(); ?>
        <div class="modal-body">
            <input type="hidden" name="id" id="ticket_id">

            <div class="form-row">
                <div class="form-group col-md-4">
                    <label for="school_id">Escola</label>
                    <?php if(!empty($schools)): ?>
                        <select class="form-control" name="school_id" id="school_id" required>
                            <option value="">Selecione a escola</option>
                            <?php foreach ($schools as $school): ?>
                                <option value="<?= (int)$school->id; ?>"><?= $school->name; ?></option>
                            <?php endforeach; ?>
                        </select>
                    <?php endif; ?>
                </div>
                <div class="form-group col-md-4">
                    <label for="requester_role">Papel do Solicitante</label>
                    <select class="form-control" name="requester_role" id="requester_role" required>
                        <option value="">Selecione</option>
                        <option value="admin">Admin</option>
                        <option value="gestor_escola">Gestor Escola</option>
                        <option value="responsavel">Responsável</option>
                    </select>
                    <small class="text-muted">Quem está abrindo o ticket.</small>
                </div>
                <div class="form-group col-md-4">
                    <label for="status">Status</label>
                    <select class="form-control" name="status" id="status">
                        <option value="open">Aberto</option>
                        <option value="pending">Pendente</option>
                        <option value="closed">Fechado</option>
                    </select>
                    <small class="text-muted">Status inicial do ticket.</small>
                </div>
            </div>

            <div class="form-group">
                <label for="messages">Mensagens (JSON opcional)</label>
                <textarea class="form-control font-monospace" name="messages" id="messages" rows="6" placeholder='[
  { "author_role": "responsavel", "text": "Minha dúvida é...", "meta": {}, "created_at": "2025-01-01T12:00:00Z" }
]'></textarea>
                <small class="text-muted d-block">
                    Se preferir, deixe vazio e utilize o campo abaixo para criar a primeira mensagem.
                </small>
            </div>

            <div class="form-group">
                <label for="message_text">Primeira Mensagem (alternativa ao JSON)</label>
                <textarea class="form-control" name="message_text" id="message_text" rows="3" placeholder="Descreva o problema (opcional)"></textarea>
                <small class="text-muted">Se preenchido, criaremos automaticamente a primeira mensagem usando o papel do solicitante.</small>
            </div>

            <div class="form-group">
                <label for="message_meta">Meta da Mensagem (JSON)</label>
                <textarea class="form-control font-monospace" name="message_meta" id="message_meta" rows="3" placeholder='{"assunto":"Acesso ao portal","prioridade":"média"}'></textarea>
                <small class="text-muted">Opcional. Informações extras sobre a mensagem inicial.</small>
            </div>

            <!-- Alerta amigável para erros de validação -->
            <div id="ticketFormAlert" class="alert alert-danger d-none" role="alert">
                <span class="alert-text">Por favor, corrija os campos destacados.</span>
            </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
          <button type="submit" class="btn btn-primary">Salvar</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal: Mensagens do Ticket (visualizar e adicionar) -->
<div class="modal fade" id="messagesModal" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-dark text-white">
        <h5 class="modal-title">Mensagens do Ticket #<span id="mm_ticket_id"></span></h5>
        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Fechar">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <div class="modal-body">
        <!-- Lista de mensagens -->
        <div id="messagesList" class="table-responsive mb-3">
            <table class="table table-sm table-striped">
                <thead>
                    <tr>
                        <th>Autor</th>
                        <th></th>
                        <th>Mensagem</th>
                        <th>Quando</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Linhas serão inseridas via JS -->
                </tbody>
            </table>
        </div>

        <!-- Form para nova mensagem -->
        <form id="addMessageForm">
            <?= csrf_input(); ?>
            <input type="hidden" name="id" id="mm_id">
            <div class="form-row">
                <div class="form-group col-md-12">
                    <label for="mm_text">Mensagem</label>
                    <textarea class="form-control" id="mm_text" name="text" rows="3" required></textarea>
                </div>
            </div>
            <div class="form-group">
                <label for="mm_meta">Meta (JSON opcional)</label>
                <textarea class="form-control font-monospace" id="mm_meta" name="meta" rows="2" placeholder='{"anexo":"link.pdf"}'></textarea>
            </div>
            <div class="text-right">
                <button class="btn btn-primary" type="submit">Adicionar Mensagem</button>
            </div>
        </form>

        <div id="messagesAlert" class="alert alert-danger d-none mt-3">
            <span class="alert-text">Falha ao adicionar mensagem.</span>
        </div>
      </div>
    </div>
  </div>
</div>