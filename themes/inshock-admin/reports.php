<?php $this->layout("_theme_admin", ["head" => $head]); ?>

<section class="dashboard-section mb-2">
    <div class="section-header d-flex justify-content-between align-items-center">
        <h2 class="section-title">Relatórios Globais</h2>
    </div>
</section>

<section class="reports-section">
    <div class="row">
        <!-- Engajamento Geral -->
        <div class="col-md-6">
            <div class="card shadow-default">
                <div class="card-header bg-primary text-white">
                    <h3 class="card-title">Engajamento Geral</h3>
                </div>
                <div class="card-body">
                    <canvas id="engagementChart" style="height:300px"></canvas>
                </div>
            </div>
        </div>

        <!-- Ranking Consolidado -->
        <div class="col-md-6">
            <div class="card shadow-default">
                <div class="card-header bg-secondary text-white">
                    <h3 class="card-title">Ranking Consolidado</h3>
                </div>
                <div class="card-body">
                    <table id="rankingTable" class="table table-striped w-100">
                        <thead class="bg-primary text-white">
                            <tr>
                                <th>Posição</th>
                                <th>Escola</th>
                                <th>Pontuação</th>
                                <th>Município</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($ranking)): ?>
                                <?php foreach ($ranking as $idx => $row): ?>
                                    <tr>
                                        <td><?= $idx+1; ?>º</td>
                                        <td><?= $row->nome; ?></td>
                                        <td><?= $row->points; ?></td>
                                        <td><?= $row->municipality; ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" class="text-center text-muted">Nenhum dado disponível</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Exportações -->
    <div class="row mt-3">
        <div class="col-md-12">
            <div class="card shadow-default">
                <div class="card-header bg-dark text-white d-flex justify-content-between">
                    <h3 class="card-title">Exportações</h3>
                </div>
                <div class="card-body">
                    <p class="mb-2">Baixar relatórios consolidados:</p>
                    <a href="<?= url('/admin/reports/export?type=bncc'); ?>" class="btn btn-primary btn-sm mr-2">
                        <i class="fas fa-file-download"></i> Exportar BNCC
                    </a>
                    <a href="<?= url('/admin/reports/export?type=enef'); ?>" class="btn btn-secondary btn-sm">
                        <i class="fas fa-file-download"></i> Exportar ENEF
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>


<?php $this->start("scripts"); ?>
    <script>
        // Passa os dados do PHP para o JS
        window.reportsData = {
            engagement_labels: <?= json_encode($engagement_labels ?? []); ?>,
            engagement_data: <?= json_encode($engagement_data ?? []); ?>
        };
    </script>
<?php $this->end(); ?>