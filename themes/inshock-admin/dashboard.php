<?php $this->layout("_theme_admin", ["head" => $head]); ?>

<section class="mentorias-destaque">
    <div class="section-header">
        <div class="container-fluid">
            <div class="row">
            <div class="col-lg-4 col-6">
                <!-- small box -->
                <div class="small-box bg-info">
                <div class="inner">
                    <h3><?= $cards->schools; ?></h3>
                    <p>Escolas</p>
                </div>
                <div class="icon">
                    <i class="ion ion-bag"></i>
                </div>
                <a href="<?= url("/admin/escolas"); ?>" class="small-box-footer">Ver Escolas <i class="fas fa-arrow-circle-right"></i></a>
                </div>
            </div>
            <!-- ./col -->
            <div class="col-lg-4 col-6">
                <!-- small box -->
                <div class="small-box bg-success">
                <div class="inner">
                    <h3><?= $cards->students ?? 0; ?></h3>

                    <p>Alunos Ativos</p>
                </div>
                <div class="icon">
                    <i class="ion ion-stats-bars"></i>
                </div>
                <a href="<?= url("/admin/usuarios"); ?>" class="small-box-footer">Ver Usuários <i class="fas fa-arrow-circle-right"></i></a>
                </div>
            </div>
            <!-- ./col -->
            <div class="col-lg-4 col-6">
                <!-- small box -->
                <div class="small-box bg-warning">
                <div class="inner">
                    <h3><?= $cards->tickets ?? 0; ?></h3>

                    <p>Tickets Abertos</p>
                </div>
                <div class="icon">
                    <i class="ion ion-person-add"></i>
                </div>
                <a href="<?= url("/admin/suporte"); ?>" class="small-box-footer">Ver Suporte <i class="fas fa-arrow-circle-right"></i></a>
                </div>
            </div>
            <!-- ./col -->
            </div>
        </div>
    </div>
    <div class="mentorias-grid">
        
        <!-- Resumo de Engajamento -->
        <div class="container-fluid">
            <div class="row mt-4">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header bg-primary">
                            <h3 class="card-title">Resumo de Engajamento Geral</h3>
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
                                                <th>Período</th>
                                                <th>Horas</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>Hoje</td>
                                                <td><?= $engagement['totals']['today'] ?? '0h'; ?></td>
                                            </tr>
                                            <tr>
                                                <td>Semana</td>
                                                <td><?= $engagement['totals']['week'] ?? '0h'; ?></td>
                                            </tr>
                                            <tr>
                                                <td>Mês</td>
                                                <td><?= $engagement['totals']['month'] ?? '0h'; ?></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
    </div>
</section>


<!-- Script Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('engagementChart').getContext('2d');

    // Dados REAIS do backend
    const chartLabels = <?= json_encode($engagement['chart']['labels'] ?? []); ?>;
    const chartData = <?= json_encode($engagement['chart']['data'] ?? []); ?>;

    const engagementChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: chartLabels,
            datasets: [{
                label: 'Horas de Engajamento',
                data: chartData,
                borderColor: '#007bff',
                backgroundColor: 'rgba(0, 123, 255, 0.3)',
                fill: true,
                tension: 0.3
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: true },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return 'Engajamento: ' + context.parsed.y + 'h';
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: 'Horas'
                    }
                }
            }
        }
    });
</script>
