<?php $this->layout("_theme_company", ["head" => $head]); ?>

<section class="content-header">
    <div class="container-fluid d-flex justify-content-between align-items-center">
        <h1 class="mb-0">Relatórios</h1>
    </div>
</section>

<section class="content">
    <div class="container-fluid">

        <!-- Relatórios por Turma -->
        <div class="card card-outline card-primary mb-4">
            <div class="card-header">
                <h3 class="card-title">
                    <span class="material-icons mr-1">groups</span> Relatórios por Turma
                </h3>
            </div>
            <div class="card-body">
                <table id="classroomReportsTable" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Turma</th>
                            <th>Qtd. Alunos</th>
                            <th>Progresso Médio</th>
                            <th>Provas Aprovadas</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($classroomReports)): ?>
                            <?php foreach ($classroomReports as $report): ?>
                                <?php $this->insert("includes/reports-item", ["report" => $report]); ?>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Engajamento por Período -->
        <div class="card card-outline card-success mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title">
                    <span class="material-icons mr-1">query_stats</span> Engajamento por Período
                </h3>
                <select id="filterPeriod" class="form-control w-auto">
                    <option value="semana">Última Semana</option>
                    <option value="mes">Último Mês</option>
                </select>
            </div>
            <div class="card-body">
                <canvas id="engagementChart"
                    data-labels='<?= htmlspecialchars(json_encode($engagement["labels"]), ENT_QUOTES, 'UTF-8'); ?>'
                    data-data='<?= htmlspecialchars(json_encode($engagement["data"]), ENT_QUOTES, 'UTF-8'); ?>'
                    style="height: 300px;">
                </canvas>
            </div>
        </div>

        <!-- Exportações BNCC/ENEF -->
        <div class="card card-outline card-warning mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title">
                    <span class="material-icons mr-1">file_download</span> Exportações BNCC/ENEF
                </h3>
                <div>
                    <button id="btnExportBNCC" class="btn btn-sm btn-primary">
                        <span class="material-icons">file_present</span> Exportar BNCC
                    </button>
                    <button id="btnExportENEF" class="btn btn-sm btn-secondary">
                        <span class="material-icons">file_present</span> Exportar ENEF
                    </button>
                </div>
            </div>
            <div class="card-body">
                <table id="exportsTable" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Arquivo</th>
                            <th>Tipo</th>
                            <th>Gerado em</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($bnccExports)): ?>
                            <?php foreach ($bnccExports as $export): ?>
                                <?php $this->insert("includes/reports-export-item", ["export" => $export]); ?>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</section>
