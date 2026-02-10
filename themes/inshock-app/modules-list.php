<?php $this->layout("_theme_app", ["head" => $head ?? ""]); ?>

<?php $this->insert("includes/header", ["student" => $student]); ?>

<main class="module-main">
    <div class="container">

        <!-- Breadcrumb Navigation -->
        <nav class="module-list-breadcrumb">
            <a href="<?= url('/app') ?>">
                <svg class="module-list-breadcrumb-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                    <polyline points="9 22 9 12 15 12 15 22"></polyline>
                </svg>
                Dashboard
            </a>
            <span class="module-list-breadcrumb-separator">/</span>
            <span class="module-list-breadcrumb-current">
                <?= htmlspecialchars($module_title ?? 'Módulo') ?>
            </span>
        </nav>

        <div class="module-tip-card d-none d-lg-flex">
            <div class="module-tip-icon"><i class="fas fa-lightbulb"></i></div>
            <p class="m-0 font-weight-bold">Ganhe DinDins(D$) assistindo as aulas e realizando as provas.</p>
        </div>

        <div class="module-hero-card">
            <div class="module-info-group">
                <div class="module-label">Módulo <?= htmlspecialchars($module_order ?? 1) ?></div>
                <h1 class="module-title"><?= htmlspecialchars($module_title ?? "Módulo") ?></h1>

                <div class="module-progress-container">
                    <div class="module-progress-track">
                        <div class="module-progress-fill" style="width: <?= round(($completed_lessons / max($module_total, 1)) * 100) ?>%"></div>
                    </div>
                    <span class="module-progress-text">
                        <?= htmlspecialchars($completed_lessons) ?>/<?= htmlspecialchars($module_total) ?> aulas concluídas
                    </span>
                </div>
            </div>

            <div class="module-reward-card">
                <div class="module-reward-icon">
                    <i class="fas fa-coins"></i>
                </div>
                <div class="module-reward-info">
                    <span class="module-reward-label">Recompensa Total</span>
                    <div class="module-reward-value">D$ <?= htmlspecialchars($module_total_reward ?? 0) ?></div>
                </div>
            </div>
        </div>

        <div class="module-tip-card d-lg-none">
            <div class="module-tip-icon"><i class="fas fa-lightbulb"></i></div>
            <p class="m-0 font-weight-bold" style="font-size: 14px;">Ganhe DinDins(D$) assistindo as aulas e realizando as provas.</p>
        </div>

        <?php if (!empty($lessons) && $completed_lessons == $module_total && !$test_completed): ?>
            <div class="module-alert-card">
                <div class="module-alert-header">
                    <div class="module-alert-icon-box"><i class="fas fa-exclamation-triangle"></i></div>
                    <div class="module-alert-content">
                        <h2 class="module-alert-title">Atenção! Falta fazer o Teste de Absorção</h2>
                        <p class="module-alert-subtitle">Você concluiu todas as <?= htmlspecialchars($module_total ?? 0) ?> aulas do módulo <?= htmlspecialchars($module_order ?? 1) ?></p>
                    </div>
                </div>

                <div class="module-requirements-list">
                    <div class="module-req-item">
                        <i class="fas fa-check-circle module-req-icon module-req-icon-success"></i>
                        <span>Realize o Teste</span>
                    </div>
                    <div class="module-req-item">
                        <i class="fas fa-bullseye module-req-icon module-req-icon-primary"></i>
                        <span>Mínimo 70% de acertos</span>
                    </div>
                    <div class="module-req-item">
                        <i class="fas fa-coins module-req-icon module-req-icon-warning"></i>
                        <span>Receba D$ <?= htmlspecialchars($module_total_reward ?? 0) ?></span>
                    </div>
                </div>

                <a href="<?= url('app/prova/' . htmlspecialchars($module_slug ?? "#")) ?>" class="btn btn-orange btn-3d btn-lg btn-block module-alert-btn">
                    FAZER TESTE DE ABSORÇÃO AGORA
                </a>
            </div>
        <?php elseif (!empty($lessons) && $completed_lessons == $module_total && $test_completed): ?>
            <div class="module-alert-card module-alert-card-success">
                <div class="module-alert-header">
                    <div class="module-alert-icon-box module-alert-icon-success"><i class="fas fa-check-circle"></i></div>
                    <div class="module-alert-content">
                        <h2 class="module-alert-title module-alert-title-success">🎉 Parabéns! Módulo Finalizado</h2>
                        <p class="module-alert-subtitle">Você concluiu todas as aulas e passou no teste de absorção do módulo <?= htmlspecialchars($module_order ?? 1) ?></p>
                    </div>
                </div>

                <div class="module-requirements-list">
                    <div class="module-req-item">
                        <i class="fas fa-check-circle module-req-icon module-req-icon-success"></i>
                        <span><?= htmlspecialchars($module_total ?? 0) ?> aulas completadas</span>
                    </div>
                    <div class="module-req-item">
                        <i class="fas fa-check-circle module-req-icon module-req-icon-success"></i>
                        <span>Teste de absorção aprovado</span>
                    </div>
                    <div class="module-req-item">
                        <i class="fas fa-coins module-req-icon module-req-icon-success"></i>
                        <span>D$ <?= htmlspecialchars($module_total_reward ?? 0) ?> ganhos!</span>
                    </div>
                </div>

                <a href="<?= url('app/modulos/' . htmlspecialchars($module_slug ?? "#") . '/review') ?>" class="btn btn-success btn-3d btn-lg btn-block module-alert-btn">
                    VER RESUMO DO MÓDULO
                </a>
            </div>
        <?php endif; ?>

        <div class="module-section-header">
            <div class="module-section-accent"></div>
            <h2 class="module-section-title">Aulas do Módulo</h2>
        </div>

        <?php if (!empty($lessons)): ?>
            <div class="module-lessons-grid">
                <?php foreach ($lessons as $lesson): ?>

                    <div class="module-lesson-card">

                        <div class="module-lesson-header">
                            <div>
                                <span class="module-lesson-number">Aula <?= htmlspecialchars($lesson->order ?? 1) ?></span>
                                <h3 class="module-lesson-title"><?= htmlspecialchars($lesson->title ?? "Aula") ?></h3>
                            </div>

                            <div class="module-lesson-mini-reward">
                                + D$ <?= htmlspecialchars($lesson->reward ?? 0) ?>
                            </div>
                        </div>

                        <p class="module-lesson-desc">
                            <?= htmlspecialchars($lesson->description ?? "") ?>
                        </p>

                        <div class="module-lesson-footer">
                            <div class="module-lesson-status">
                                <?php if ($lesson->status === "completed"): ?>
                                    <span class="module-status-completed"><i class="fas fa-check-circle"></i> Finalizada</span>
                                <?php elseif ($lesson->status === "available"): ?>
                                    <span class="module-status-available"><i class="fas fa-play-circle"></i> Disponível</span>
                                <?php else: ?>
                                    <span class="module-status-locked"><i class="fas fa-lock"></i> Bloqueada</span>
                                <?php endif; ?>
                            </div>

                            <div class="module-lesson-actions">
                                <?php if ($lesson->status === "completed"): ?>
                                    <a href="<?= url('app/aula/' . htmlspecialchars($lesson->slug ?? "#")) ?>" class="btn btn-secondary btn-sm btn-block module-lesson-btn-review" title="Revisar aula">
                                        <i class="fas fa-redo"></i> REVISAR
                                    </a>
                                <?php elseif ($lesson->status === "available"): ?>
                                    <a href="<?= url('app/aula/' . htmlspecialchars($lesson->slug ?? "#")) ?>"
                                        class="btn btn-secondary btn-3d btn-sm btn-block module-lesson-btn-watch">
                                        <i class="fas fa-play"></i>
                                        ASSISTIR
                                    </a>
                                <?php else: ?>
                                    <button class="btn btn-secondary btn-3d btn-sm btn-block module-lesson-btn-watch" disabled title="Complete a aula anterior para desbloquear">
                                        <i class="fas fa-lock"></i>
                                        BLOQUEADA
                                    </button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="module-empty-state">
                <i class="fas fa-inbox module-empty-icon"></i>
                <p class="module-empty-text">Nenhuma aula disponível para este módulo.</p>
            </div>
        <?php endif; ?>

    </div>
</main>

<?php $this->insert("includes/footer"); ?>