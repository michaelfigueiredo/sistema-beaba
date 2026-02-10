<?php $this->layout("_theme_company", ["head" => $head]); ?>

<section class="dashboard-section mb-2">
    <div class="section-header d-flex justify-content-between align-items-center">
        <div>
            <a href="<?= url("/painel/game"); ?>" class="btn btn-outline-secondary btn-sm mr-2">
                <span class="material-icons" style="vertical-align: middle;">arrow_back</span>
                Voltar
            </a>
            <h2 class="section-title d-inline-block mb-0">
                <span class="material-icons mr-2" style="vertical-align: middle;">person</span>
                <?= htmlspecialchars($student->name, ENT_QUOTES, 'UTF-8'); ?>
            </h2>
            <small class="text-muted ml-2"><?= $classroom; ?></small>
        </div>
    </div>
</section>

<div class="line"></div>

<!-- Dados ocultos para JS -->
<input type="hidden" id="student_id" value="<?= $student->id; ?>">

<!-- Cards de Resumo -->
<section class="game-student-summary mb-4">
    <div class="row">
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card bg-success text-white h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="text-uppercase">Saldo Carteira</h6>
                            <h3 class="mb-0" id="display-balance">D$ <?= $wallet ? number_format((float)$wallet->balance_ds, 2, ',', '.') : '0,00'; ?></h3>
                        </div>
                        <div class="icon-box">
                            <span class="material-icons" style="font-size: 48px; opacity: 0.5;">account_balance_wallet</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card bg-warning text-white h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="text-uppercase">Total Investido</h6>
                            <h3 class="mb-0" id="display-invested">D$ <?= $session ? number_format((float)$session->investment_total, 2, ',', '.') : '0,00'; ?></h3>
                        </div>
                        <div class="icon-box">
                            <span class="material-icons" style="font-size: 48px; opacity: 0.5;">trending_up</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card bg-info text-white h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="text-uppercase">Rendimentos Pendentes</h6>
                            <h3 class="mb-0" id="display-pending">D$ <?= $session ? number_format((float)$session->pending_income, 2, ',', '.') : '0,00'; ?></h3>
                        </div>
                        <div class="icon-box">
                            <span class="material-icons" style="font-size: 48px; opacity: 0.5;">schedule</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card bg-primary text-white h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="text-uppercase">Semana Atual</h6>
                            <h3 class="mb-0" id="display-week"><?= $session ? (int)$session->current_week : '0'; ?></h3>
                        </div>
                        <div class="icon-box">
                            <span class="material-icons" style="font-size: 48px; opacity: 0.5;">event</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Abas de Conteudo -->
<section class="game-student-tabs">
    <ul class="nav nav-tabs" id="gameTabs" role="tablist">
        <li class="nav-item">
            <a class="nav-link active" id="wallet-tab" data-toggle="tab" href="#wallet" role="tab">
                <span class="material-icons mr-1" style="vertical-align: middle;">account_balance_wallet</span>
                Carteira
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" id="assets-tab" data-toggle="tab" href="#assets" role="tab">
                <span class="material-icons mr-1" style="vertical-align: middle;">inventory_2</span>
                Ativos (<?= count($assets); ?>)
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" id="investments-tab" data-toggle="tab" href="#investments" role="tab">
                <span class="material-icons mr-1" style="vertical-align: middle;">pie_chart</span>
                Investimentos
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" id="history-tab" data-toggle="tab" href="#history" role="tab">
                <span class="material-icons mr-1" style="vertical-align: middle;">history</span>
                Historico
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" id="yields-tab" data-toggle="tab" href="#yields" role="tab">
                <span class="material-icons mr-1" style="vertical-align: middle;">show_chart</span>
                Rendimentos
            </a>
        </li>
    </ul>

    <div class="tab-content" id="gameTabsContent">
        <!-- Aba Carteira -->
        <div class="tab-pane fade show active" id="wallet" role="tabpanel">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <!-- Creditar -->
                        <div class="col-md-6">
                            <div class="card border-success mb-3">
                                <div class="card-header bg-success text-white">
                                    <span class="material-icons mr-1" style="vertical-align: middle;">add_circle</span>
                                    Creditar Valor
                                </div>
                                <div class="card-body">
                                    <form id="creditWalletForm">
                                        <div class="form-group">
                                            <label for="credit_amount">Valor (D$)</label>
                                            <input type="number" class="form-control" id="credit_amount" name="amount" min="0.01" step="0.01" placeholder="0,00" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="credit_reason">Motivo</label>
                                            <input type="text" class="form-control" id="credit_reason" name="reason" placeholder="Ex: Bonus de atividade" maxlength="255">
                                        </div>
                                        <button type="submit" class="btn btn-success btn-block">
                                            <span class="material-icons mr-1" style="vertical-align: middle;">check</span>
                                            Creditar
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- Debitar -->
                        <div class="col-md-6">
                            <div class="card border-danger mb-3">
                                <div class="card-header bg-danger text-white">
                                    <span class="material-icons mr-1" style="vertical-align: middle;">remove_circle</span>
                                    Debitar Valor
                                </div>
                                <div class="card-body">
                                    <form id="debitWalletForm">
                                        <div class="form-group">
                                            <label for="debit_amount">Valor (D$)</label>
                                            <input type="number" class="form-control" id="debit_amount" name="amount" min="0.01" step="0.01" placeholder="0,00" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="debit_reason">Motivo</label>
                                            <input type="text" class="form-control" id="debit_reason" name="reason" placeholder="Ex: Correcao de saldo" maxlength="255">
                                        </div>
                                        <button type="submit" class="btn btn-danger btn-block">
                                            <span class="material-icons mr-1" style="vertical-align: middle;">check</span>
                                            Debitar
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Aba Ativos -->
        <div class="tab-pane fade" id="assets" role="tabpanel">
            <div class="card">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <span>
                        <span class="material-icons mr-1" style="vertical-align: middle;">inventory_2</span>
                        Ativos do Aluno
                    </span>
                    <button type="button" class="btn btn-light btn-sm" data-toggle="modal" data-target="#addAssetModal">
                        <span class="material-icons mr-1" style="vertical-align: middle;">add</span>
                        Adicionar Ativo
                    </button>
                </div>
                <div class="card-body">
                    <?php if (!empty($assets)): ?>
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th>Ativo</th>
                                        <th>Preco Compra</th>
                                        <th>Rendimento Semanal</th>
                                        <th>% Semanal</th>
                                        <th>Semana Compra</th>
                                        <th>Acoes</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($assets as $asset): ?>
                                        <tr data-asset-id="<?= $asset->id; ?>">
                                            <td><strong><?= htmlspecialchars($asset->asset_name, ENT_QUOTES, 'UTF-8'); ?></strong></td>
                                            <td>D$ <?= number_format((float)$asset->purchase_price, 2, ',', '.'); ?></td>
                                            <td class="text-success">D$ <?= number_format((float)$asset->weekly_income, 2, ',', '.'); ?></td>
                                            <td><?= number_format((float)$asset->weekly_yield_percent, 2, ',', '.'); ?>%</td>
                                            <td>Semana <?= (int)$asset->purchased_at_week; ?></td>
                                            <td>
                                                <button type="button" class="btn btn-sm btn-info btn-transfer-asset" data-id="<?= $asset->id; ?>" data-name="<?= htmlspecialchars($asset->asset_name, ENT_QUOTES, 'UTF-8'); ?>" data-toggle="tooltip" title="Transferir">
                                                    <span class="material-icons" style="font-size: 16px;">swap_horiz</span>
                                                </button>
                                                <button type="button" class="btn btn-sm btn-danger btn-remove-asset" data-id="<?= $asset->id; ?>" data-name="<?= htmlspecialchars($asset->asset_name, ENT_QUOTES, 'UTF-8'); ?>" data-toggle="tooltip" title="Remover">
                                                    <span class="material-icons" style="font-size: 16px;">delete</span>
                                                </button>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-5">
                            <span class="material-icons text-muted" style="font-size: 64px;">inventory_2</span>
                            <p class="text-muted mt-2">Este aluno ainda nao possui ativos.</p>
                            <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#addAssetModal">
                                <span class="material-icons mr-1" style="vertical-align: middle;">add</span>
                                Adicionar Primeiro Ativo
                            </button>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Aba Investimentos -->
        <div class="tab-pane fade" id="investments" role="tabpanel">
            <div class="card">
                <div class="card-header bg-warning text-dark">
                    <span class="material-icons mr-1" style="vertical-align: middle;">pie_chart</span>
                    Carteira de Investimentos
                </div>
                <div class="card-body">
                    <?php if ($session): ?>
                        <form id="investmentsForm">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="inv_renda_fixa">
                                            <span class="badge badge-success">Baixo Risco</span>
                                            Renda Fixa (Selic)
                                        </label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">D$</span>
                                            </div>
                                            <input type="number" class="form-control" id="inv_renda_fixa" name="renda_fixa" min="0" step="0.01" value="<?= number_format((float)$session->investment_renda_fixa, 2, '.', ''); ?>">
                                        </div>
                                        <small class="text-muted">Rendimento: 0.5% a 1.0% por semana</small>
                                    </div>

                                    <div class="form-group">
                                        <label for="inv_multimercado">
                                            <span class="badge badge-warning">Medio Risco</span>
                                            Multimercado
                                        </label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">D$</span>
                                            </div>
                                            <input type="number" class="form-control" id="inv_multimercado" name="multimercado" min="0" step="0.01" value="<?= number_format((float)$session->investment_multimercado, 2, '.', ''); ?>">
                                        </div>
                                        <small class="text-muted">Rendimento: 0% a 2.0% por semana</small>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="inv_renda_variavel">
                                            <span class="badge badge-danger">Alto Risco</span>
                                            Renda Variavel (B3)
                                        </label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">D$</span>
                                            </div>
                                            <input type="number" class="form-control" id="inv_renda_variavel" name="renda_variavel" min="0" step="0.01" value="<?= number_format((float)$session->investment_renda_variavel, 2, '.', ''); ?>">
                                        </div>
                                        <small class="text-muted">Rendimento: -2.0% a 4.0% por semana</small>
                                    </div>

                                    <div class="form-group">
                                        <label for="inv_cambial">
                                            <span class="badge badge-danger">Alto Risco</span>
                                            Cambial (Dolar)
                                        </label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">D$</span>
                                            </div>
                                            <input type="number" class="form-control" id="inv_cambial" name="cambial" min="0" step="0.01" value="<?= number_format((float)$session->investment_cambial, 2, '.', ''); ?>">
                                        </div>
                                        <small class="text-muted">Rendimento: -1.0% a 3.0% por semana</small>
                                    </div>
                                </div>
                            </div>

                            <hr>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="alert alert-info">
                                        <strong>Total Investido:</strong>
                                        <span id="inv_total_display">D$ <?= number_format((float)$session->investment_total, 2, ',', '.'); ?></span>
                                    </div>
                                </div>
                                <div class="col-md-6 text-right">
                                    <button type="submit" class="btn btn-warning">
                                        <span class="material-icons mr-1" style="vertical-align: middle;">save</span>
                                        Salvar Alteracoes
                                    </button>
                                </div>
                            </div>
                        </form>
                    <?php else: ?>
                        <div class="text-center py-5">
                            <span class="material-icons text-muted" style="font-size: 64px;">pie_chart</span>
                            <p class="text-muted mt-2">Este aluno ainda nao possui sessao ativa no jogo.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Aba Historico -->
        <div class="tab-pane fade" id="history" role="tabpanel">
            <div class="card">
                <div class="card-header bg-secondary text-white d-flex justify-content-between align-items-center">
                    <span>
                        <span class="material-icons mr-1" style="vertical-align: middle;">history</span>
                        Historico de Transacoes
                    </span>
                    <select class="form-control form-control-sm" id="history_filter" style="width: auto;">
                        <option value="">Todos os Tipos</option>
                        <option value="dice_roll">Jogada de Dados</option>
                        <option value="buy_asset">Compra de Ativo</option>
                        <option value="collect_income">Coleta de Rendimentos</option>
                        <option value="week_advance">Avanco de Semana</option>
                        <option value="luck_event">Evento de Sorte</option>
                        <option value="setback_event">Evento de Reves</option>
                        <option value="invest_fund">Investimento em Fundo</option>
                    </select>
                </div>
                <div class="card-body">
                    <div class="table-responsive" id="history_container">
                        <?php if (!empty($history)): ?>
                            <table class="table table-striped table-sm">
                                <thead>
                                    <tr>
                                        <th>Tipo</th>
                                        <th>Descricao</th>
                                        <th>Semana</th>
                                        <th>Saldo Antes</th>
                                        <th>Saldo Depois</th>
                                        <th>Data/Hora</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($history as $item): ?>
                                        <tr>
                                            <td>
                                                <?php
                                                $typeLabels = [
                                                    'dice_roll' => '<span class="badge badge-primary">Dados</span>',
                                                    'buy_asset' => '<span class="badge badge-success">Compra</span>',
                                                    'collect_income' => '<span class="badge badge-info">Coleta</span>',
                                                    'week_advance' => '<span class="badge badge-secondary">Semana</span>',
                                                    'luck_event' => '<span class="badge badge-warning">Sorte</span>',
                                                    'setback_event' => '<span class="badge badge-danger">Reves</span>',
                                                    'invest_fund' => '<span class="badge badge-dark">Invest.</span>',
                                                    'admin_credit' => '<span class="badge badge-success">Credito Admin</span>',
                                                    'admin_debit' => '<span class="badge badge-danger">Debito Admin</span>',
                                                    'admin_add_asset' => '<span class="badge badge-info">Ativo Add</span>',
                                                    'admin_remove_asset' => '<span class="badge badge-warning">Ativo Rem</span>',
                                                    'admin_transfer_asset_out' => '<span class="badge badge-secondary">Transf. Saida</span>',
                                                    'admin_transfer_asset_in' => '<span class="badge badge-secondary">Transf. Entrada</span>',
                                                    'admin_update_investments' => '<span class="badge badge-dark">Invest. Admin</span>',
                                                ];
                                                echo $typeLabels[$item->event_type] ?? '<span class="badge badge-light">' . $item->event_type . '</span>';
                                                ?>
                                            </td>
                                            <td><?= htmlspecialchars($item->description, ENT_QUOTES, 'UTF-8'); ?></td>
                                            <td><?= (int)$item->week_number; ?></td>
                                            <td>D$ <?= number_format((float)$item->balance_before, 2, ',', '.'); ?></td>
                                            <td>D$ <?= number_format((float)$item->balance_after, 2, ',', '.'); ?></td>
                                            <td><?= date("d/m/Y H:i", strtotime($item->created_at)); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        <?php else: ?>
                            <div class="text-center py-5">
                                <span class="material-icons text-muted" style="font-size: 64px;">history</span>
                                <p class="text-muted mt-2">Nenhum historico encontrado.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Aba Rendimentos -->
        <div class="tab-pane fade" id="yields" role="tabpanel">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <span class="material-icons mr-1" style="vertical-align: middle;">show_chart</span>
                    Historico de Rendimentos (Cron)
                </div>
                <div class="card-body">
                    <div id="yields_container">
                        <div class="text-center py-3">
                            <div class="spinner-border text-primary" role="status">
                                <span class="sr-only">Carregando...</span>
                            </div>
                            <p class="mt-2">Carregando historico de rendimentos...</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Modal Adicionar Ativo -->
<div class="modal fade" id="addAssetModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">
                    <span class="material-icons mr-2" style="vertical-align: middle;">add_circle</span>
                    Adicionar Ativo
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Fechar">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="addAssetForm">
                <div class="modal-body">
                    <div class="form-group">
                        <label for="add_asset_select">Selecione o Ativo</label>
                        <select class="form-control" id="add_asset_select" name="board_position_id" required>
                            <option value="">-- Selecione um ativo --</option>
                            <?php foreach ($board_items as $item): ?>
                                <option value="<?= $item->position; ?>" data-price="<?= $item->purchase_price; ?>" data-yield="<?= $item->weekly_yield_percent; ?>">
                                    <?= htmlspecialchars($item->name, ENT_QUOTES, 'UTF-8'); ?> - D$ <?= number_format((float)$item->purchase_price, 2, ',', '.'); ?> (<?= $item->weekly_yield_percent; ?>% p/ semana)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div id="add_asset_preview" class="alert alert-info" style="display: none;">
                        <strong>Ativo Selecionado:</strong>
                        <div class="mt-2">
                            <span>Preco: <strong id="preview_price">-</strong></span> |
                            <span>Rendimento: <strong id="preview_yield">-</strong>% por semana</span>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">
                        <span class="material-icons mr-1" style="vertical-align: middle;">check</span>
                        Adicionar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Transferir Ativo -->
<div class="modal fade" id="transferAssetModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title">
                    <span class="material-icons mr-2" style="vertical-align: middle;">swap_horiz</span>
                    Transferir Ativo
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Fechar">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="transferAssetForm">
                <input type="hidden" name="asset_id" id="transfer_asset_id">
                <input type="hidden" name="from_student_id" value="<?= $student->id; ?>">
                <div class="modal-body">
                    <div class="alert alert-info">
                        <strong>Ativo:</strong> <span id="transfer_asset_name"></span>
                    </div>

                    <div class="form-group">
                        <label for="transfer_to_student">Transferir para</label>
                        <select class="form-control" id="transfer_to_student" name="to_student_id" required>
                            <option value="">-- Selecione um aluno --</option>
                            <?php foreach ($all_students as $s): ?>
                                <option value="<?= $s->id; ?>"><?= htmlspecialchars($s->name, ENT_QUOTES, 'UTF-8'); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-info">
                        <span class="material-icons mr-1" style="vertical-align: middle;">check</span>
                        Transferir
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Confirmar Remocao -->
<div class="modal fade" id="removeAssetModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">
                    <span class="material-icons mr-2" style="vertical-align: middle;">warning</span>
                    Confirmar Remocao
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Fechar">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="removeAssetForm">
                <input type="hidden" name="asset_id" id="remove_asset_id">
                <input type="hidden" name="student_id" value="<?= $student->id; ?>">
                <div class="modal-body">
                    <p>Tem certeza que deseja remover o ativo <strong id="remove_asset_name"></strong>?</p>
                    <p class="text-danger">Esta acao nao pode ser desfeita.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-danger">
                        <span class="material-icons mr-1" style="vertical-align: middle;">delete</span>
                        Remover
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
