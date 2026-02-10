<?php $this->layout("_theme_company", ["head" => $head]); ?>

<section class="content-header">
    <div class="container-fluid">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <div>
                <h1>📊 Visão Geral da Escola</h1>
                <p style="margin: 8px 0 0 0; color: #b0b0b0;">
                    <?= htmlspecialchars($school->name ?? 'Escola'); ?> •
                    <?= date('d \d\e F \d\e Y'); ?>
                </p>
            </div>
            <a href="<?= url("/painel/alunos"); ?>" class="btn btn-primary" style="display: inline-flex; align-items: center; gap: 8px;">
                <span class="material-icons" style="font-size: 20px;">add</span>
                Novo Aluno
            </a>
        </div>
    </div>
</section>

<section class="content">
    <div class="container-fluid">

        <!-- Cartões de Resumo (Primeira Fileira) -->
        <div class="row">
            <div class="col-lg-3 col-6">
                <div class="small-box bg-info">
                    <div class="inner">
                        <h3><?= $summary["totalAlunos"]; ?></h3>
                        <p>Total de Alunos</p>
                    </div>
                    <div class="icon">
                        <span class="material-icons">groups</span>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-6">
                <div class="small-box bg-success">
                    <div class="inner">
                        <h3><?= $summary["turmasAtivas"]; ?></h3>
                        <p>Turmas Ativas</p>
                    </div>
                    <div class="icon">
                        <span class="material-icons">class</span>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-6">
                <div class="small-box bg-warning">
                    <div class="inner">
                        <h3><?= $summary["progressoMedio"]; ?>%</h3>
                        <p>Progresso Médio</p>
                    </div>
                    <div class="icon">
                        <span class="material-icons">trending_up</span>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-6">
                <div class="small-box bg-primary">
                    <div class="inner">
                        <h3><?= $summary["creditosIa"]; ?></h3>
                        <p>Testes Realizados</p>
                    </div>
                    <div class="icon">
                        <span class="material-icons">assignment</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Cartões Adicionais (Segunda Fileira) -->
        <div class="row mt-2">
            <div class="col-lg-3 col-6">
                <div class="small-box bg-secondary">
                    <div class="inner">
                        <h3><?= $studentStats["alunosAtivos"]; ?></h3>
                        <p>Alunos Ativos (7 dias)</p>
                    </div>
                    <div class="icon">
                        <span class="material-icons">access_time</span>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-6">
                <div class="small-box bg-purple">
                    <div class="inner">
                        <h3><?= $studentStats["alunosMaiaDe50"]; ?></h3>
                        <p>Progresso ≥ 50%</p>
                    </div>
                    <div class="icon">
                        <span class="material-icons">check_circle</span>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-6">
                <div class="small-box bg-danger">
                    <div class="inner">
                        <h3><?= $studentStats["alunosMaiaDe80"]; ?></h3>
                        <p>Progresso ≥ 80%</p>
                    </div>
                    <div class="icon">
                        <span class="material-icons">star</span>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-6">
                <div class="small-box bg-teal">
                    <div class="inner">
                        <h3><?= count($taxaConclusao); ?></h3>
                        <p>Turmas Monitoradas</p>
                    </div>
                    <div class="icon">
                        <span class="material-icons">dashboard</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Cartões Adicionais (Terceira Fileira) -->
        <div class="row mt-2">
            <div class="col-lg-3 col-6">
                <div class="small-box bg-danger" style="opacity: 0.9;">
                    <div class="inner">
                        <h3><?= $studentStats["alunosInativos"]; ?></h3>
                        <p>Alunos Inativos</p>
                    </div>
                    <div class="icon">
                        <span class="material-icons">person_off</span>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-6">
                <div class="small-box bg-success" style="opacity: 0.85;">
                    <div class="inner">
                        <h3><?= $studentStats["taxaAtividade"]; ?>%</h3>
                        <p>Taxa de Atividade</p>
                    </div>
                    <div class="icon">
                        <span class="material-icons">trending_up</span>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-6">
                <div class="small-box bg-info" style="opacity: 0.85;">
                    <div class="inner">
                        <h3><?= $studentStats["testesRealizados"]; ?></h3>
                        <p>Total de Testes</p>
                    </div>
                    <div class="icon">
                        <span class="material-icons">quiz</span>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-6">
                <div class="small-box bg-warning" style="opacity: 0.85;">
                    <div class="inner">
                        <h3><?= $summary["turmasAtivas"] > 0 ? round(count($taxaConclusao) / $summary["turmasAtivas"] * 100) : 0; ?>%</h3>
                        <p>Cobertura de Turmas</p>
                    </div>
                    <div class="icon">
                        <span class="material-icons">percent</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Ações Rápidas -->
        <div class="row mt-4 mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-secondary">
                        <h3 class="card-title">⚡ Ações Rápidas</h3>
                    </div>
                    <div class="card-body" style="display: flex; gap: 12px; flex-wrap: wrap;">
                        <a href="<?= url("/painel/alunos"); ?>" class="btn btn-primary">
                            <span class="material-icons" style="font-size: 18px;">person_add</span>
                            Gerenciar Alunos
                        </a>
                        <a href="<?= url("/painel/turmas"); ?>" class="btn btn-info">
                            <span class="material-icons" style="font-size: 18px;">class</span>
                            Gerenciar Turmas
                        </a>
                        <a href="<?= url("/painel/professores"); ?>" class="btn btn-success">
                            <span class="material-icons" style="font-size: 18px;">school</span>
                            Gerenciar Professores
                        </a>
                        <a href="<?= url("/painel/relatorios"); ?>" class="btn btn-warning">
                            <span class="material-icons" style="font-size: 18px;">assessment</span>
                            Ver Relatórios
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Gráfico + Resumo de Engajamento -->
        <div class="card mt-2">
            <div class="card-header bg-primary">
                <h3 class="card-title">📊 Resumo de Engajamento Semanal</h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <!-- Gráfico -->
                    <div class="col-md-8">
                        <canvas id="engagementChart" style="height: 300px;"></canvas>
                    </div>
                    <!-- Tabela -->
                    <div class="col-md-4">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>Dia</th>
                                    <th>Atividades</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($engajamentoSemanal["labels"] as $i => $dia): ?>
                                    <tr>
                                        <td><strong><?= $dia; ?></strong></td>
                                        <td><span class="badge badge-primary"><?= $engajamentoSemanal["data"][$i]; ?></span></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Taxa de Conclusão por Turma -->
        <?php if (!empty($taxaConclusao)): ?>
        <div class="card mt-4">
            <div class="card-header bg-info">
                <h3 class="card-title">📈 Taxa de Conclusão por Turma</h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <?php foreach ($taxaConclusao as $turma): ?>
                    <div class="col-md-6 mb-3">
                        <div class="d-flex justify-content-between mb-2">
                            <strong><?= htmlspecialchars($turma["turma"]); ?></strong>
                            <span class="badge badge-success"><?= $turma["conclusao"]; ?>%</span>
                        </div>
                        <div class="progress">
                            <div class="progress-bar" role="progressbar"
                                 style="width: <?= $turma["conclusao"]; ?>%"
                                 aria-valuenow="<?= $turma["conclusao"]; ?>"
                                 aria-valuemin="0"
                                 aria-valuemax="100"></div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        <?php endif; ?>

    </div>
</section>

<?php $this->start("scripts"); ?>
<script src="<?= theme("/plugins/chart.js/Chart.bundle.min.js", CONF_VIEW_DEFAULT); ?>"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('engagementChart');
        if (!ctx) return;

        const labels = <?= json_encode($engajamentoSemanal["labels"]); ?>;
        const data = <?= json_encode($engajamentoSemanal["data"]); ?>;

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Atividades (Aulas + Testes)',
                    data: data,
                    borderColor: '#0066cc',
                    backgroundColor: 'rgba(0, 102, 204, 0.1)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.4,
                    pointRadius: 5,
                    pointBackgroundColor: '#0066cc',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointHoverRadius: 7
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: true,
                        labels: {
                            color: '#e0e0e0'
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            color: '#e0e0e0',
                            stepSize: 1
                        },
                        grid: {
                            color: 'rgba(224, 224, 224, 0.1)'
                        }
                    },
                    x: {
                        ticks: {
                            color: '#e0e0e0'
                        },
                        grid: {
                            color: 'rgba(224, 224, 224, 0.1)'
                        }
                    }
                }
            }
        });
    });
</script>
<?php $this->stop(); ?>
