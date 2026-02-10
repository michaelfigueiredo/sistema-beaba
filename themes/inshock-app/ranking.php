<?php $this->layout("_theme_app", ["head" => $head ?? ""]); ?>

<!-- Navbar -->
<?php $this->insert("includes/header", ["student" => $student]); ?>

<!-- Load Icons Library -->
<?= $this->insert("includes/modules-icons"); ?>

<!-- MAIN CONTENT -->
<main class="ranking-main">

    <!-- BREADCRUMB -->
    <nav class="breadcrumb-nav">
        <a href="<?= url('/app') ?>">
            <svg class="icon-modules icon-modules--sm icon-modules--orange" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                <polyline points="9 22 9 12 15 12 15 22"></polyline>
            </svg>
            Dashboard
        </a>
        <span>/</span>
        <span style="color: var(--modules-text); font-weight: 700;">Ranking</span>
    </nav>

    <!-- PAGE HEADER -->
    <div class="ranking-header">
        <div>
            <h1 class="ranking-title">Ranking dos Estudantes</h1>
            <p class="ranking-subtitle">Veja os melhores estudantes da plataforma.</p>
        </div>
    </div>

    <!-- TOP 20 RANKING SECTION -->
    <section class="ranking-section">
        <h2 class="ranking-section-title">Top 20 Estudantes</h2>

        <!-- DEBUG: Mostrar dados brutos -->
        <script>
            console.log("Ranking Data:", <?= json_encode($ranking_list ?? []) ?>);
        </script>

        <?php if (!empty($ranking_list)): ?>
            <div class="ranking-list">

                <?php foreach ($ranking_list as $index => $student): ?>
                    <?php
                        $position = $index + 1;
                        $is_current = !empty($current_user_id) && (int)$student->id === (int)$current_user_id;
                        $medal_class = '';
                        $medal_color = 'orange';

                        if ($position === 1) {
                            $medal_class = 'medal-gold';
                            $medal_color = 'orange';
                        } elseif ($position === 2) {
                            $medal_class = 'medal-silver';
                            $medal_color = 'gray';
                        } elseif ($position === 3) {
                            $medal_class = 'medal-bronze';
                            $medal_color = 'orange';
                        }
                    ?>

                    <article class="ranking-card <?php if ($is_current) echo 'ranking-card--highlighted'; ?>">
                        <!-- Position Badge -->
                        <div class="position-section">
                            <?php if ($medal_class): ?>
                                <div class="medal <?= $medal_class ?>">
                                    <span class="medal-icon"><?= icon_module('trophy', 'lg', $medal_color) ?></span>
                                    <span class="medal-position"><?= $position ?></span>
                                </div>
                            <?php else: ?>
                                <div class="position-number">
                                    #<?= $position ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Student Info -->
                        <div class="student-info">
                            <h3 class="student-name">
                                <?= htmlspecialchars($student->name ?? 'Estudante') ?>
                                <?php if ($is_current): ?>
                                    <span class="badge-current">Você</span>
                                <?php endif; ?>
                            </h3>
                            <p class="student-subtitle">Posição #<?= $position ?></p>
                        </div>

                        <!-- Student Stats -->
                        <div class="student-stats">
                            <div class="stat">
                                <span class="stat-icon">
                                    <?= icon_meta('lessons', 'sm', 'orange') ?>
                                </span>
                                <span class="stat-label">Aulas</span>
                                <span class="stat-value"><?= $student->lessons_completed ?? 0 ?></span>
                            </div>
                            <div class="stat">
                                <span class="stat-icon">
                                    <?= icon_status('completed', 'sm') ?>
                                </span>
                                <span class="stat-label">Provas</span>
                                <span class="stat-value"><?= $student->tests_passed ?? 0 ?></span>
                            </div>
                            <div class="stat">
                                <span class="stat-icon">
                                    <?= icon_meta('reward', 'sm', 'orange') ?>
                                </span>
                                <span class="stat-label">Pontos</span>
                                <span class="stat-value"><?= number_format($student->total_points ?? 0, 0, ',', '.') ?></span>
                            </div>
                        </div>

                        <!-- Progress Bar -->
                        <div class="ranking-progress">
                            <div class="progress-header">
                                <span class="progress-label-small">Progresso</span>
                                <span class="progress-percent"><?= number_format($student->progress ?? 0, 1, ',', '.') ?>%</span>
                            </div>
                            <div class="progress-bar-small">
                                <div class="progress-fill-small" style="width: <?= $student->progress ?? 0 ?>%"></div>
                            </div>
                        </div>

                        <?php if ($is_current): ?>
                            <div class="current-user-badge">Seu Perfil</div>
                        <?php endif; ?>
                    </article>

                <?php endforeach; ?>

            </div>
        <?php else: ?>
            <div class="no-ranking">
                <p>Nenhum ranking disponível no momento.</p>
            </div>
        <?php endif; ?>
    </section>

</main>

<!-- Load Styles -->
<link rel="stylesheet" href="<?= theme('/assets/css/ranking.css', CONF_VIEW_APP) ?>">

<!-- Load Scripts -->
<script src="<?= theme('/assets/js/ranking.js', CONF_VIEW_APP) ?>"></script>

<!-- Footer -->
<?php $this->insert("includes/footer"); ?>
