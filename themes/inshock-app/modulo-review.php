<?php $this->layout("_theme_app", ["head" => $head ?? ""]); ?>

<!-- Navbar -->
<?php $this->insert("includes/header", ["student" => $student]); ?>

<!-- Breadcrumb -->
<nav class="modulo-review-breadcrumb">
    <a href="<?= url('/app') ?>">
        <svg class="modulo-review-breadcrumb-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
            <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
            <polyline points="9 22 9 12 15 12 15 22"></polyline>
        </svg>
        Dashboard
    </a>
    <span class="modulo-review-breadcrumb-separator">/</span>
    <span class="modulo-review-breadcrumb-current">
        <?= htmlspecialchars($module_title ?? 'Revisão') ?>
    </span>
</nav>

<!-- Main Container -->
<div class="modulo-review-container">

    <!-- Header Section with Title and Reward -->
    <div class="modulo-review-header-section">
        <div class="modulo-review-header-content">
            <h1 class="modulo-review-title"><?= htmlspecialchars($module_title ?? 'Revisão do Módulo') ?></h1>
            <p class="modulo-review-subtitle">Parabéns! Você completou este módulo. Aqui estão seus próximos passos.</p>
        </div>
        <?php if (!empty($module_reward)): ?>
            <div class="modulo-review-reward-badge">
                <span class="modulo-review-reward-label">Recompensa</span>
                <span class="modulo-review-reward-value">
                    <i class="fas fa-coins"></i> D$ <?= htmlspecialchars($module_reward) ?>
                </span>
            </div>
        <?php endif; ?>
    </div>

    <!-- Top Resources Grid (3 columns) -->
    <div class="modulo-review-top-resources">
        <!-- Game Card -->
        <a href="<?= url('/app/game') ?>" class="modulo-review-resource-card modulo-review-resource-card-link">
            <div class="modulo-review-resource-icon">
                <i class="fas fa-gamepad"></i>
            </div>
            <div class="modulo-review-resource-content">
                <h3 class="modulo-review-resource-title">Game</h3>
                <p class="modulo-review-resource-description">Pratique de forma divertida reforçando o aprendizado</p>
            </div>
            <button class="modulo-review-resource-btn modulo-review-resource-btn-primary" type="button">
                <i class="fas fa-arrow-right"></i> Jogar
            </button>
        </a>

        <!-- Dica Card -->
        <a href="<?= url('/app/dicas/' . htmlspecialchars($module_slug ?? '')) ?>" class="modulo-review-resource-card modulo-review-resource-card-link">
            <div class="modulo-review-resource-icon">
                <i class="fas fa-lightbulb"></i>
            </div>
            <div class="modulo-review-resource-content">
                <h3 class="modulo-review-resource-title">Dica</h3>
                <p class="modulo-review-resource-description">Dicas práticas e insights de especialistas</p>
            </div>
            <button class="modulo-review-resource-btn modulo-review-resource-btn-secondary" type="button">
                <i class="fas fa-arrow-right"></i> Ler
            </button>
        </a>

        <!-- Avaliar Card -->
        <div class="modulo-review-resource-card modulo-review-resource-card-button" id="rateModuleBtn">
            <div class="modulo-review-resource-icon">
                <i class="fas fa-star"></i>
            </div>
            <div class="modulo-review-resource-content">
                <h3 class="modulo-review-resource-title">Avaliar</h3>
                <p class="modulo-review-resource-description">Compartilhe sua avaliação sobre este módulo</p>
            </div>
            <button class="modulo-review-resource-btn modulo-review-resource-btn-success" type="button">
                <i class="fas fa-arrow-right"></i> Avaliar
            </button>
        </div>
    </div>

    <!-- Two Column Layout: Lessons + Test -->
    <div class="modulo-review-main-grid">

        <!-- Left Column: Lessons -->
        <div class="modulo-review-lessons-section">
            <h2 class="modulo-review-section-title">
                <i class="fas fa-book-open"></i> Aulas do Módulo
            </h2>
            <div class="modulo-review-lessons-grid">
                <?php if (!empty($lessons)): ?>
                    <?php foreach ($lessons as $lesson): ?>
                        <div class="modulo-review-lesson-card <?= $lesson->is_completed ? 'completed' : '' ?>">
                            <!-- Lesson Badge -->
                            <div class="modulo-review-lesson-badge-status">
                                <?php if ($lesson->is_completed): ?>
                                    <span class="badge badge-success" title="Aula concluída">
                                        <i class="fas fa-check-circle"></i> CONCLUÍDO
                                    </span>
                                <?php else: ?>
                                    <span class="badge badge-info" title="Aula em vídeo">
                                        <i class="fas fa-video"></i> VÍDEO
                                    </span>
                                <?php endif; ?>
                            </div>

                            <!-- Lesson Header -->
                            <div class="modulo-review-lesson-header">
                                <div class="modulo-review-lesson-icon">
                                    <i class="fas fa-play-circle"></i>
                                </div>
                                <div class="modulo-review-lesson-info">
                                    <h3 class="modulo-review-lesson-title">
                                        <?= htmlspecialchars($lesson->title ?? 'Aula') ?>
                                    </h3>
                                    <p class="modulo-review-lesson-description">
                                        <?= htmlspecialchars($lesson->description ?? 'Aula do módulo') ?>
                                    </p>
                                    <!-- Completion timestamp -->
                                    <?php if ($lesson->is_completed && !empty($lesson->completed_at)): ?>
                                        <p class="modulo-review-lesson-completion-date">
                                            <i class="fas fa-calendar-check"></i>
                                            <span><?= date('d/m H:i', strtotime($lesson->completed_at)) ?></span>
                                        </p>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <!-- Lesson Actions -->
                            <div class="modulo-review-lesson-actions">
                                <a
                                    href="<?= url('/app/aula/' . htmlspecialchars($lesson->slug ?? '')) ?>"
                                    class="btn btn-sm btn-secondary"
                                    title="<?= $lesson->is_completed ? 'Revisar aula' : 'Fazer aula' ?>"
                                >
                                    <?php if ($lesson->is_completed): ?>
                                        <i class="fas fa-redo"></i> REVISAR
                                    <?php else: ?>
                                        <i class="fas fa-play"></i> FAZER AULA
                                    <?php endif; ?>
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="empty-state">
                        <p class="empty-state-message">
                            <i class="fas fa-inbox"></i> Nenhuma aula disponível.
                        </p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Right Column: Test (Sticky) -->
        <div class="modulo-review-test-section">
            <div class="modulo-review-test-card modulo-review-test-sticky">
                <div class="modulo-review-test-header">
                    <h3 class="modulo-review-test-title">
                        <i class="fas fa-clipboard-check"></i> Teste de Absorção
                    </h3>
                </div>

                <?php if (!empty($test_result)): ?>
                    <!-- Test Passed/Approved -->
                    <div class="modulo-review-test-result <?= $test_result->passed ? 'passed' : 'failed' ?>">
                        <div class="modulo-review-test-score">
                            <span class="modulo-review-test-label">Sua Pontuação</span>
                            <span class="modulo-review-test-value"><?= (float)($test_result->percentage ?? 0) ?>%</span>
                        </div>
                        <p class="modulo-review-test-status">
                            <?php if ($test_result->passed): ?>
                                <i class="fas fa-check-circle"></i> Aprovado!
                            <?php else: ?>
                                <i class="fas fa-times-circle"></i> Não aprovado
                            <?php endif; ?>
                        </p>
                        <?php if (!$test_result->passed): ?>
                            <a href="<?= url('/app/prova/' . htmlspecialchars($module_slug ?? '')) ?>" class="modulo-review-test-btn">
                                <i class="fas fa-redo"></i> TENTAR NOVAMENTE
                            </a>
                        <?php endif; ?>
                    </div>
                <?php elseif ($test_locked ?? false): ?>
                    <!-- Test Locked - Not All Lessons Completed -->
                    <div class="modulo-review-test-locked">
                        <div class="modulo-review-test-locked-icon">
                            <i class="fas fa-lock"></i>
                        </div>
                        <p class="modulo-review-test-locked-title">Teste Bloqueado</p>
                        <p class="modulo-review-test-locked-text">
                            Complete todas as aulas para desbloquear
                        </p>
                        <div class="modulo-review-test-locked-progress">
                            <?php
                                $completedCount = 0;
                                foreach ($lessons as $lesson) {
                                    if ($lesson->is_completed) {
                                        $completedCount++;
                                    }
                                }
                                $totalCount = count($lessons);
                                $percentComplete = $totalCount > 0 ? round(($completedCount / $totalCount) * 100) : 0;
                            ?>
                            <div class="modulo-review-test-locked-bar">
                                <div class="modulo-review-test-locked-fill" style="width: <?= $percentComplete ?>%"></div>
                            </div>
                            <p class="modulo-review-test-locked-status"><?= $completedCount ?>/<?= $totalCount ?> concluídas</p>
                        </div>
                        <button class="modulo-review-test-btn" disabled title="Complete todas as aulas para desbloquear">
                            <i class="fas fa-lock"></i> BLOQUEADO
                        </button>
                    </div>
                <?php else: ?>
                    <!-- Test Not Started -->
                    <div class="modulo-review-test-empty">
                        <div class="modulo-review-test-empty-icon">
                            <i class="fas fa-play-circle"></i>
                        </div>
                        <p class="modulo-review-test-empty-text">Você ainda não realizou este teste</p>
                        <a href="<?= url('/app/prova/' . htmlspecialchars($module_slug ?? '')) ?>" class="modulo-review-test-btn">
                            <i class="fas fa-play-circle"></i> FAZER TESTE
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>

    </div>

</div>

<!-- Footer -->
<?php $this->insert("includes/footer"); ?>
