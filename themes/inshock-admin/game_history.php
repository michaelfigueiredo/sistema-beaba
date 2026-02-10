<?php $this->layout("_theme_admin", ["head" => $head]); ?>

<section class="dashboard-section mb-2">
    <div class="section-header d-flex justify-content-between align-items-center">
        <h2 class="section-title">Histórico de Rendimentos - Beabá Invest</h2>
        <a href="<?= url("/admin/game"); ?>" class="btn btn-secondary btn-sm">
            <span class="material-icons mr-1" style="vertical-align: middle; font-size: 16px;">arrow_back</span>
            Voltar ao Tabuleiro
        </a>
    </div>
</section>

<!-- Filtros -->
<section class="mb-3">
    <div class="card shadow-default">
        <div class="card-header bg-light">
            <h6 class="mb-0">Filtros</h6>
        </div>
        <div class="card-body">
            <form id="filterForm" class="row">
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="filter_event_type">Tipo de Evento</label>
                        <select class="form-control" name="event_type" id="filter_event_type">
                            <option value="">Todos</option>
                            <option value="dice_roll" <?= ($filters['event_type'] ?? '') === 'dice_roll' ? 'selected' : ''; ?>>Dados Rolados</option>
                            <option value="buy_asset" <?= ($filters['event_type'] ?? '') === 'buy_asset' ? 'selected' : ''; ?>>Compra de Ativo</option>
                            <option value="collect_income" <?= ($filters['event_type'] ?? '') === 'collect_income' ? 'selected' : ''; ?>>Coleta de Rendimentos</option>
                            <option value="week_advance" <?= ($filters['event_type'] ?? '') === 'week_advance' ? 'selected' : ''; ?>>Avanço de Semana</option>
                            <option value="luck_event" <?= ($filters['event_type'] ?? '') === 'luck_event' ? 'selected' : ''; ?>>Evento de Sorte</option>
                            <option value="setback_event" <?= ($filters['event_type'] ?? '') === 'setback_event' ? 'selected' : ''; ?>>Evento de Revés</option>
                            <option value="invest_fund" <?= ($filters['event_type'] ?? '') === 'invest_fund' ? 'selected' : ''; ?>>Investimento em Fundo</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="filter_date_start">Data Início</label>
                        <input type="date" class="form-control" name="date_start" id="filter_date_start" value="<?= $filters['date_start'] ?? ''; ?>">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="filter_date_end">Data Fim</label>
                        <input type="date" class="form-control" name="date_end" id="filter_date_end" value="<?= $filters['date_end'] ?? ''; ?>">
                    </div>
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <div class="form-group w-100">
                        <button type="submit" class="btn btn-primary btn-block">
                            <span class="material-icons mr-1" style="vertical-align: middle; font-size: 16px;">search</span>
                            Filtrar
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>

<!-- Tabela de Histórico -->
<section class="section-table">
    <div class="card shadow-default">
        <div class="card-body table-responsive">
            <table id="historyTable" class="table table-striped w-100">
                <thead class="bg-primary text-white">
                    <tr>
                        <th>ID</th>
                        <th>Sessão</th>
                        <th>Tipo</th>
                        <th>Descrição</th>
                        <th>Semana</th>
                        <th>Saldo Antes</th>
                        <th>Saldo Depois</th>
                        <th>Valor</th>
                        <th>Data/Hora</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($history)): ?>
                        <?php foreach ($history as $item): ?>
                            <tr>
                                <td><?= $item->id; ?></td>
                                <td><?= $item->session_id; ?></td>
                                <td>
                                    <?php
                                    $typeLabels = [
                                        'dice_roll' => ['label' => 'Dados', 'class' => 'secondary'],
                                        'buy_asset' => ['label' => 'Compra', 'class' => 'primary'],
                                        'collect_income' => ['label' => 'Coleta', 'class' => 'success'],
                                        'week_advance' => ['label' => 'Semana', 'class' => 'info'],
                                        'luck_event' => ['label' => 'Sorte', 'class' => 'warning'],
                                        'setback_event' => ['label' => 'Revés', 'class' => 'danger'],
                                        'invest_fund' => ['label' => 'Investimento', 'class' => 'dark'],
                                    ];
                                    $type = $typeLabels[$item->event_type] ?? ['label' => $item->event_type, 'class' => 'secondary'];
                                    ?>
                                    <span class="badge badge-<?= $type['class']; ?>"><?= $type['label']; ?></span>
                                </td>
                                <td><?= htmlspecialchars($item->description ?? '-'); ?></td>
                                <td><?= $item->week_number; ?></td>
                                <td>D$ <?= number_format($item->balance_before ?? 0, 2, ',', '.'); ?></td>
                                <td>D$ <?= number_format($item->balance_after ?? 0, 2, ',', '.'); ?></td>
                                <td>
                                    <?php if (($item->amount_involved ?? 0) != 0): ?>
                                        <span class="<?= $item->amount_involved > 0 ? 'text-success' : 'text-danger'; ?>">
                                            <?= $item->amount_involved > 0 ? '+' : ''; ?>D$ <?= number_format($item->amount_involved, 2, ',', '.'); ?>
                                        </span>
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                </td>
                                <td><?= date("d/m/Y H:i", strtotime($item->created_at)); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>

<!-- Resumo Estatístico -->
<section class="mt-4">
    <div class="row">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body text-center">
                    <h3 id="statTotal"><?= count($history ?? []); ?></h3>
                    <p class="mb-0">Total de Eventos</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body text-center">
                    <?php
                    $weekAdvances = array_filter($history ?? [], fn($h) => $h->event_type === 'week_advance');
                    ?>
                    <h3><?= count($weekAdvances); ?></h3>
                    <p class="mb-0">Atualizações de Semana</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body text-center">
                    <?php
                    $buys = array_filter($history ?? [], fn($h) => $h->event_type === 'buy_asset');
                    ?>
                    <h3><?= count($buys); ?></h3>
                    <p class="mb-0">Compras de Ativos</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-dark">
                <div class="card-body text-center">
                    <?php
                    $collects = array_filter($history ?? [], fn($h) => $h->event_type === 'collect_income');
                    ?>
                    <h3><?= count($collects); ?></h3>
                    <p class="mb-0">Coletas de Rendimento</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php $this->start("scripts"); ?>
<script src="<?= theme("/assets/js/game.js", CONF_VIEW_ADMIN); ?>"></script>
<script>
$(document).ready(function () {
    // DataTable para histórico
    $('#historyTable').DataTable({
        language: { url: "//cdn.datatables.net/plug-ins/1.10.25/i18n/Portuguese-Brasil.json" },
        responsive: true,
        pageLength: 25,
        order: [[0, 'desc']]
    });

    // Submit do filtro
    $('#filterForm').on('submit', function(e) {
        e.preventDefault();
        const params = new URLSearchParams($(this).serialize()).toString();
        window.location.href = `${baseUrl}/admin/game/historico?${params}`;
    });
});
</script>
<?php $this->end(); ?>
