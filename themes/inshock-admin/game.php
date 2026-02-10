<?php $this->layout("_theme_admin", ["head" => $head]); ?>

<section class="dashboard-section mb-2">
    <div class="section-header d-flex justify-content-between align-items-center">
        <h2 class="section-title">Beabá Invest - Gestão do Tabuleiro</h2>
        <button id="btnAddAsset" class="btn btn-primary btn-sm">
            Novo Ativo
        </button>
    </div>
</section>

<!-- Tabs de navegação -->
<ul class="nav nav-tabs mb-3" id="gameTab" role="tablist">
    <li class="nav-item">
        <a class="nav-link active" id="assets-tab" data-toggle="tab" href="#assets" role="tab">
            <span class="material-icons mr-1" style="vertical-align: middle; font-size: 18px;">grid_on</span>
            Ativos do Tabuleiro
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" id="funds-tab" data-toggle="tab" href="#funds" role="tab">
            <span class="material-icons mr-1" style="vertical-align: middle; font-size: 18px;">account_balance</span>
            Fundos de Investimento
        </a>
    </li>
</ul>

<div class="tab-content" id="gameTabContent">
    <!-- Tab Ativos -->
    <div class="tab-pane fade show active" id="assets" role="tabpanel">
        <section class="section-table">
            <div class="card shadow-default">
                <div class="card-body table-responsive">
                    <table id="assetsTable" class="table table-striped w-100">
                        <thead class="bg-primary text-white">
                            <tr>
                                <th>Posição</th>
                                <th>Tipo</th>
                                <th>Nome</th>
                                <th>Ícone</th>
                                <th>Categoria</th>
                                <th>Preço</th>
                                <th>Rend. %</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($assets)): ?>
                                <?php foreach ($assets as $asset): ?>
                                    <tr>
                                        <td><?= $asset->position; ?></td>
                                        <td>
                                            <span class="badge badge-<?= $asset->type === 'ativo' ? 'primary' : ($asset->type === 'sorte' ? 'success' : ($asset->type === 'reves' ? 'danger' : ($asset->type === 'banco' ? 'warning' : 'secondary'))) ?>">
                                                <?= ucfirst($asset->type); ?>
                                            </span>
                                        </td>
                                        <td><?= htmlspecialchars($asset->name); ?></td>
                                        <td style="font-size: 20px;"><?= $asset->icon; ?></td>
                                        <td><?= $asset->category ?? '-'; ?></td>
                                        <td><?= $asset->purchase_price ? 'D$ ' . number_format($asset->purchase_price, 2, ',', '.') : '-'; ?></td>
                                        <td><?= $asset->weekly_yield_percent ? number_format($asset->weekly_yield_percent, 2, ',', '.') . '%' : '-'; ?></td>
                                        <td class="section-right">
                                            <a class="edit-asset"
                                                data-id="<?= $asset->position; ?>"
                                                data-toggle="tooltip"
                                                data-placement="top"
                                                title="Editar Ativo">
                                                <i class="material-icons">edit</i>
                                            </a>
                                            <a class="delete-asset ml-2"
                                                data-id="<?= $asset->position; ?>"
                                                data-name="<?= htmlspecialchars($asset->name); ?>"
                                                data-toggle="tooltip"
                                                data-placement="top"
                                                title="Excluir Ativo">
                                                <i class="material-icons">delete</i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </div>

    <!-- Tab Fundos -->
    <div class="tab-pane fade" id="funds" role="tabpanel">
        <section class="section-table">
            <div class="card shadow-default">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Configuração dos Fundos de Investimento</h5>
                </div>
                <div class="card-body table-responsive">
                    <p class="text-muted mb-3">Configure os percentuais de rendimento mínimo e máximo para cada tipo de fundo. Os rendimentos são calculados diariamente pelo cronjob.</p>
                    <table id="fundsTable" class="table table-striped w-100">
                        <thead class="bg-info text-white">
                            <tr>
                                <th>ID</th>
                                <th>Slug</th>
                                <th>Nome</th>
                                <th>Descrição</th>
                                <th>Rend. Mín. %</th>
                                <th>Rend. Máx. %</th>
                                <th>Nível Risco</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($funds)): ?>
                                <?php foreach ($funds as $fund): ?>
                                    <tr>
                                        <td><?= $fund->id; ?></td>
                                        <td><code><?= $fund->slug; ?></code></td>
                                        <td><?= htmlspecialchars($fund->name); ?></td>
                                        <td><?= htmlspecialchars($fund->description ?? '-'); ?></td>
                                        <td class="<?= $fund->min_yield_percent < 0 ? 'text-danger' : 'text-success' ?>">
                                            <?= number_format($fund->min_yield_percent, 2, ',', '.'); ?>%
                                        </td>
                                        <td class="<?= $fund->max_yield_percent < 0 ? 'text-danger' : 'text-success' ?>">
                                            <?= number_format($fund->max_yield_percent, 2, ',', '.'); ?>%
                                        </td>
                                        <td>
                                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                                <span class="material-icons" style="font-size: 14px; color: <?= $i <= ($fund->risk_level ?? 1) ? '#f39c12' : '#ddd' ?>;">star</span>
                                            <?php endfor; ?>
                                        </td>
                                        <td class="section-right">
                                            <a class="edit-fund"
                                                data-id="<?= $fund->id; ?>"
                                                data-toggle="tooltip"
                                                data-placement="top"
                                                title="Editar Fundo">
                                                <i class="material-icons">edit</i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </div>
</div>


<!-- Modal de Ativo -->
<div class="modal fade" id="assetModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Ativo do Tabuleiro</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Fechar">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="assetForm">
                <?= csrf_input(); ?>
                <div class="modal-body">
                    <input type="hidden" name="id" id="asset_id">

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="position">Posição *</label>
                                <input type="number" class="form-control" name="position" id="position" placeholder="Ex: 1, 2, 3..." min="0" required>
                                <small class="text-muted">Identificador único da casa no tabuleiro</small>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="type">Tipo *</label>
                                <select class="form-control" name="type" id="type" required>
                                    <option value="">Selecione...</option>
                                    <option value="inicio">Início</option>
                                    <option value="ativo">Ativo (Comprável)</option>
                                    <option value="sorte">Sorte</option>
                                    <option value="reves">Revés</option>
                                    <option value="banco">Banco</option>
                                    <option value="neutro">Neutro</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="icon">
                                    Ícone
                                    <a href="https://fontawesome.com/search#icongrid" target="_blank" class="ml-2" data-toggle="tooltip" data-placement="top" title="Buscar ícones no Font Awesome">
                                        <i class="material-icons" style="font-size: 16px; vertical-align: middle;">open_in_new</i>
                                    </a>
                                </label>
                                <input type="text" class="form-control" name="icon" id="icon" placeholder="Emoji ou classe FA">
                                <small class="text-muted">Ex: 📊 ou fa-solid fa-chart-line</small>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="name">Nome *</label>
                        <input type="text" class="form-control" name="name" id="name" placeholder="Ex: Tesouro Direto" maxlength="255" required>
                    </div>

                    <div class="form-group">
                        <label for="category">Categoria</label>
                        <input type="text" class="form-control" name="category" id="category" placeholder="Ex: Renda Fixa, Ações, etc.">
                    </div>

                    <div class="row" id="assetFields">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="purchase_price">Preço de Compra (D$)</label>
                                <input type="number" step="0.01" class="form-control" name="purchase_price" id="purchase_price" placeholder="Ex: 100.00">
                                <small class="text-muted">Obrigatório para tipo "Ativo"</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="weekly_yield_percent">Rendimento Semanal (%)</label>
                                <input type="number" step="0.01" class="form-control" name="weekly_yield_percent" id="weekly_yield_percent" placeholder="Ex: 2.50">
                                <small class="text-muted">Obrigatório para tipo "Ativo"</small>
                            </div>
                        </div>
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


<!-- Modal de Fundo -->
<div class="modal fade" id="fundModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title">Configuração do Fundo</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Fechar">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="fundForm">
                <?= csrf_input(); ?>
                <div class="modal-body">
                    <input type="hidden" name="id" id="fund_id">

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="fund_slug">Slug</label>
                                <input type="text" class="form-control" id="fund_slug" disabled>
                                <small class="text-muted">O slug não pode ser alterado</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="fund_name">Nome *</label>
                                <input type="text" class="form-control" name="name" id="fund_name" placeholder="Ex: Renda Fixa" required>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="fund_description">Descrição</label>
                        <textarea class="form-control" name="description" id="fund_description" rows="2" placeholder="Descrição do fundo"></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="min_yield_percent">Rendimento Mínimo (%) *</label>
                                <input type="number" step="0.01" class="form-control" name="min_yield_percent" id="min_yield_percent" placeholder="-2.00" required>
                                <small class="text-muted">Pode ser negativo</small>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="max_yield_percent">Rendimento Máximo (%) *</label>
                                <input type="number" step="0.01" class="form-control" name="max_yield_percent" id="max_yield_percent" placeholder="4.00" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="risk_level">Nível de Risco (1-5)</label>
                                <select class="form-control" name="risk_level" id="risk_level">
                                    <option value="1">1 - Muito Baixo</option>
                                    <option value="2">2 - Baixo</option>
                                    <option value="3">3 - Médio</option>
                                    <option value="4">4 - Alto</option>
                                    <option value="5">5 - Muito Alto</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="alert alert-info">
                        <strong>Como funciona:</strong> O rendimento diário é sorteado entre o mínimo e o máximo configurados. Ex: Se min = 0.5% e max = 1.0%, cada dia terá um rendimento aleatório entre esses valores.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-info">Salvar</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php $this->start("scripts"); ?>
<script src="<?= theme("/assets/js/game.js", CONF_VIEW_ADMIN); ?>"></script>
<?php $this->end(); ?>
