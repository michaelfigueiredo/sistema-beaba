<?php $this->layout("_theme_company", ["head" => $head]); ?>

<section class="content-header">
    <div class="container-fluid d-flex justify-content-between align-items-center">
        <h1 class="mb-0">Gestão de Créditos IA</h1>
        <div>
            <button id="btnGrantCredits" class="btn btn-primary">
                <span class="material-icons mr-1">add_card</span> Conceder Créditos
            </button>
        </div>
    </div>
</section>

<section class="content">
    <div class="container-fluid">

        <!-- Card de saldo -->
        <div class="card card-outline card-success mb-4">
            <div class="card-body text-center">
                <h3>Saldo de Créditos IA</h3>
                <p class="display-4 text-success">
                    <span class="material-icons md-36">account_balance_wallet</span>
                    <?= $balance ?? 0; ?>
                </p>
            </div>
        </div>

        <!-- Histórico de concessões -->
        <div class="card card-outline card-primary">
            <div class="card-header">
                <h3 class="card-title">Histórico de Concessões</h3>
            </div>
            <div class="card-body">
                <table id="iaCreditsTable" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Data</th>
                            <th>Aluno</th>
                            <th>Quantidade</th>
                            <th>Gestor Responsável</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($history)): ?>
                            <?php foreach ($history as $row): ?>
                                <?php $this->insert("includes/credits-item", ["row" => $row]); ?>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</section>

<?php $this->insert("includes/credits-modal-form"); ?>
