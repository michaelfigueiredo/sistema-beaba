<?php $this->layout("_theme_company", ["head" => $head]); ?>

<section class="dashboard-section mb-2">
    <div class="section-header d-flex justify-content-between align-items-center">
        <h2 class="section-title">Perfil do Aluno</h2>
        <a href="<?= url("/painel/alunos"); ?>" class="btn btn-secondary btn-sm">
            Voltar
        </a>
    </div>
</section>

<div class="line"></div>

<section class="section-student">
    <div class="card shadow-default mb-3">
        <div class="card-body d-flex align-items-center">
            <div class="mr-3">
                <?php if (!empty($student->avatar)): ?>
                    <img src="<?= image($student->avatar, 300); ?>"
                         alt="Avatar de <?= htmlspecialchars($student->name, ENT_QUOTES, 'UTF-8'); ?>"
                         class="img-thumbnail" style="width:96px;height:96px;object-fit:cover;">
                <?php else: ?>
                    <img src="<?= theme("/assets/images/logotype-short.svg", CONF_VIEW_DEFAULT); ?>"
                         alt="Avatar de <?= htmlspecialchars($student->name, ENT_QUOTES, 'UTF-8'); ?>"
                         class="img-thumbnail" style="width:96px;height:96px;object-fit:cover;">
                <?php endif; ?>
            </div>
            <div>
                <h3 class="mb-1"><?= htmlspecialchars($student->name, ENT_QUOTES, 'UTF-8'); ?></h3>
                <p class="mb-1 text-muted">Responsável: <?= htmlspecialchars($student->guardian, ENT_QUOTES, 'UTF-8'); ?></p>
                <p class="mb-1 text-muted">Série/Ano: <?= htmlspecialchars($student->classroom, ENT_QUOTES, 'UTF-8'); ?></p>
                <small class="text-muted">Criado em <?= date("d/m/Y H:i", strtotime($student->created_at)); ?></small>
            </div>
        </div>
    </div>

    <div class="card shadow-default mb-3">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Progresso</h5>
        </div>
        <div class="card-body">
            <?php
                $progress = isset($student->stats->current_progress) ? (int)$student->stats->current_progress : 0;
                $progress = max(0, min(100, $progress));
            ?>
            <div class="d-flex align-items-center mb-2">
                <div class="progress flex-grow-1" style="height:20px;">
                    <div class="progress-bar bg-success"
                        role="progressbar"
                        style="width: <?= $progress; ?>%;"
                        aria-valuenow="<?= $progress; ?>"
                        aria-valuemin="0"
                        aria-valuemax="100">
                        <?= $progress; ?>%
                    </div>
                </div>
            </div>
            <p class="mb-0">Concluiu <strong><?= $student->stats->completed_courses ?? 0; ?></strong> cursos</p>
            <small class="text-muted">Matriculado desde <?= $student->stats->enrolled_since ?? "-"; ?></small>
        </div>
    </div>

    <div class="card shadow-default">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Outras Informações</h5>
        </div>
        <div class="card-body">
            <p><strong>ID:</strong> <?= $student->id; ?></p>
            <p><strong>Última atualização:</strong> <?= !empty($student->updated_at) ? date("d/m/Y H:i", strtotime($student->updated_at)) : "-"; ?></p>
            <?php if (!empty($student->deleted_at)): ?>
                <p class="text-danger"><strong>Excluído em:</strong> <?= date("d/m/Y H:i", strtotime($student->deleted_at)); ?></p>
            <?php endif; ?>
        </div>
    </div>
</section>
