<?php $this->layout("_theme_company", ["head" => $head]); ?>

<section class="content-header">
    <div class="container-fluid d-flex justify-content-between align-items-center">
        <h1 class="mb-0">Gestão de Missões</h1>
        <div>
            <button id="btnAddMission" class="btn btn-primary">
                <span class="material-icons mr-1">flag</span> Criar Missão
            </button>
        </div>
    </div>
</section>

<section class="content">
    <div class="container-fluid">

        <!-- Tabela de Missões -->
        <div class="card card-outline card-primary">
            <div class="card-header">
                <h3 class="card-title">Missões Cadastradas</h3>
            </div>
            <div class="card-body">
                <table id="missionsTable" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Título</th>
                            <th>Recompensa (DinDins)</th>
                            <th>Semanal?</th>
                            <th>Status</th>
                            <th>Criada em</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($missions)): ?>
                            <?php foreach ($missions as $mission): ?>
                                <?php $this->insert("includes/missions-item", ["mission" => $mission]); ?>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</section>

<?php $this->insert("includes/missions-modal-form"); ?>
