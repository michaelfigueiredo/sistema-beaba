<?php $this->layout("_theme_company", ["head" => $head]); ?>

<section class="dashboard-section mb-2">
    <div class="section-header d-flex justify-content-between align-items-center">
        <h2 class="section-title">
            <span class="material-icons mr-2" style="vertical-align: middle;">sports_esports</span>
            Beaba Invest - Gestao de Carteiras
        </h2>
    </div>
</section>

<div class="line"></div>

<!-- Resumo Geral -->
<section class="game-summary mb-4">
    <div class="row">
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="small-box bg-info">
                <div class="inner">
                    <h3 id="total-students"><?= count($students); ?></h3>
                    <p>Total de Alunos</p>
                </div>
                <div class="icon">
                    <span class="material-icons">groups</span>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="small-box bg-success">
                <div class="inner">
                    <h3 id="total-balance">D$ <?= number_format(array_sum(array_column($students, 'balance')), 2, ',', '.'); ?></h3>
                    <p>Saldo Total</p>
                </div>
                <div class="icon">
                    <span class="material-icons">account_balance_wallet</span>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="small-box bg-warning">
                <div class="inner">
                    <h3 id="total-invested">D$ <?= number_format(array_sum(array_column($students, 'invested')), 2, ',', '.'); ?></h3>
                    <p>Total Investido</p>
                </div>
                <div class="icon">
                    <span class="material-icons">trending_up</span>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="small-box bg-danger">
                <div class="inner">
                    <h3 id="total-pending">D$ <?= number_format(array_sum(array_column($students, 'pending_income')), 2, ',', '.'); ?></h3>
                    <p>Rendimentos Pendentes</p>
                </div>
                <div class="icon">
                    <span class="material-icons">schedule</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Filtros -->
<section class="game-filters mb-3">
    <div class="card shadow-default">
        <div class="card-body">
            <div class="row align-items-end">
                <div class="col-md-4">
                    <div class="form-group mb-0">
                        <label for="filter-classroom">Filtrar por Turma</label>
                        <select class="form-control" id="filter-classroom">
                            <option value="">Todas as Turmas</option>
                            <?php foreach ($classrooms as $classroom): ?>
                                <option value="<?= htmlspecialchars($classroom->name, ENT_QUOTES, 'UTF-8'); ?>"><?= $classroom->name; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group mb-0">
                        <label for="filter-search">Buscar Aluno</label>
                        <input type="text" class="form-control" id="filter-search" placeholder="Digite o nome do aluno...">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group mb-0">
                        <label for="filter-status">Status</label>
                        <select class="form-control" id="filter-status">
                            <option value="">Todos</option>
                            <option value="com-sessao">Com Sessao Ativa</option>
                            <option value="sem-sessao">Sem Sessao</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Tabela de Alunos -->
<section class="section-table">
    <div class="card shadow-default">
        <div class="card-body table-responsive">
            <table id="gameStudentsTable" class="table table-striped table-hover w-100">
                <thead class="bg-primary text-white">
                    <tr>
                        <th>Aluno</th>
                        <th>Turma</th>
                        <th>Saldo (D$)</th>
                        <th>Investido (D$)</th>
                        <th>Pendente (D$)</th>
                        <th>Semana</th>
                        <th>Status</th>
                        <th>Acoes</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($students)): ?>
                        <?php foreach ($students as $student): ?>
                            <tr data-classroom="<?= htmlspecialchars($student['classroom'], ENT_QUOTES, 'UTF-8'); ?>"
                                data-name="<?= htmlspecialchars(strtolower($student['name']), ENT_QUOTES, 'UTF-8'); ?>"
                                data-status="<?= $student['has_session'] ? 'com-sessao' : 'sem-sessao'; ?>">
                                <td>
                                    <strong><?= htmlspecialchars($student['name'], ENT_QUOTES, 'UTF-8'); ?></strong>
                                </td>
                                <td><?= htmlspecialchars($student['classroom'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td class="text-success font-weight-bold">
                                    D$ <?= number_format($student['balance'], 2, ',', '.'); ?>
                                </td>
                                <td class="text-warning">
                                    D$ <?= number_format($student['invested'], 2, ',', '.'); ?>
                                </td>
                                <td class="text-info">
                                    D$ <?= number_format($student['pending_income'], 2, ',', '.'); ?>
                                </td>
                                <td>
                                    <?php if ($student['has_session']): ?>
                                        <span class="badge badge-primary">Semana <?= $student['current_week']; ?></span>
                                    <?php else: ?>
                                        <span class="badge badge-secondary">-</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($student['has_session']): ?>
                                        <span class="badge badge-success">Ativo</span>
                                    <?php else: ?>
                                        <span class="badge badge-secondary">Inativo</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href="<?= url("/painel/game/aluno/" . $student['id']); ?>"
                                       class="btn btn-sm btn-primary"
                                       data-toggle="tooltip"
                                       title="Gerenciar Aluno">
                                        <span class="material-icons" style="font-size: 18px;">settings</span>
                                    </a>
                                    <button type="button"
                                            class="btn btn-sm btn-success btn-quick-credit"
                                            data-id="<?= $student['id']; ?>"
                                            data-name="<?= htmlspecialchars($student['name'], ENT_QUOTES, 'UTF-8'); ?>"
                                            data-toggle="tooltip"
                                            title="Credito Rapido">
                                        <span class="material-icons" style="font-size: 18px;">add</span>
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                <span class="material-icons" style="font-size: 48px;">info</span>
                                <p class="mt-2">Nenhum aluno encontrado.</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>

<!-- Modal de Credito Rapido -->
<div class="modal fade" id="quickCreditModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">
                    <span class="material-icons mr-2" style="vertical-align: middle;">add_circle</span>
                    Credito Rapido
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Fechar">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="quickCreditForm">
                <div class="modal-body">
                    <input type="hidden" name="student_id" id="quick_credit_student_id">

                    <div class="alert alert-info">
                        <strong>Aluno:</strong> <span id="quick_credit_student_name"></span>
                    </div>

                    <div class="form-group">
                        <label for="quick_credit_amount">Valor (D$)</label>
                        <input type="number"
                               class="form-control form-control-lg"
                               name="amount"
                               id="quick_credit_amount"
                               min="0.01"
                               step="0.01"
                               placeholder="0,00"
                               required>
                    </div>

                    <div class="form-group">
                        <label for="quick_credit_reason">Motivo</label>
                        <input type="text"
                               class="form-control"
                               name="reason"
                               id="quick_credit_reason"
                               placeholder="Ex: Bonus de participacao"
                               maxlength="255">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-success">
                        <span class="material-icons mr-1" style="vertical-align: middle;">check</span>
                        Creditar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php $this->start("scripts"); ?>
<script src="<?= theme("/assets/js/game.js", CONF_VIEW_COMPANY); ?>"></script>
<?php $this->stop(); ?>
