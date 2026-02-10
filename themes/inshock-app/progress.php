<?php $this->layout("_theme_app", ["head" => $head ?? ""]); ?>

<!-- Styles -->
<link rel="stylesheet" href="<?= theme('/assets/css/progress.css', CONF_VIEW_APP) ?>">

<!-- Header -->
<?php $this->insert("includes/header"); ?>

<!-- Main Container -->
<main class="progress-main">
    <div class="progress-container">

        <!-- Breadcrumb Navigation -->
        <nav class="progress-breadcrumb">
            <a href="<?= url('/app') ?>">
                <svg class="progress-breadcrumb-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                    <polyline points="9 22 9 12 15 12 15 22"></polyline>
                </svg>
                Dashboard
            </a>
            <span class="progress-breadcrumb-separator">/</span>
            <span class="progress-breadcrumb-current">
                Progresso Geral
            </span>
        </nav>

        <!-- Page Header -->
        <div class="progress-header">
            <div class="progress-header-icon">
                <i class="fas fa-chart-line"></i>
            </div>
            <div class="progress-header-content">
                <h1 class="progress-title">Seu Progresso Geral</h1>
                <p class="progress-subtitle">Acompanhe sua evolução na plataforma Beabá Do Dindin</p>
            </div>
        </div>

        <!-- Statistics Cards -->
        <section class="progress-stats-section">
            <div class="progress-stats-grid">
                <!-- Card 1: Progresso Geral -->
                <div class="progress-stat-card progress-stat-card-primary">
                    <div class="progress-stat-icon">
                        <i class="fas fa-chart-pie"></i>
                    </div>
                    <div class="progress-stat-content">
                        <div class="progress-stat-label">Progresso Geral</div>
                        <div class="progress-stat-value"><?= $progressPercentage ?>%</div>
                        <div class="progress-stat-details">
                            <?= $completedContentCount ?> de <?= $totalContentCount ?> concluídos
                        </div>
                    </div>
                </div>

                <!-- Card 2: Módulos Completados -->
                <div class="progress-stat-card progress-stat-card-success">
                    <div class="progress-stat-icon">
                        <i class="fas fa-trophy"></i>
                    </div>
                    <div class="progress-stat-content">
                        <div class="progress-stat-label">Módulos Completados</div>
                        <div class="progress-stat-value"><?= $completedModulesCount ?></div>
                        <div class="progress-stat-details">
                            de <?= $totalModulesCount ?> módulos
                        </div>
                    </div>
                </div>

                <!-- Card 3: Média de Pontuação -->
                <div class="progress-stat-card progress-stat-card-info">
                    <div class="progress-stat-icon">
                        <i class="fas fa-star"></i>
                    </div>
                    <div class="progress-stat-content">
                        <div class="progress-stat-label">Média de Pontuação</div>
                        <div class="progress-stat-value"><?= $averageTestScore ?>%</div>
                        <div class="progress-stat-details">
                            em <?= $passedTestsCount ?> testes aprovados
                        </div>
                    </div>
                </div>

                <!-- Card 4: Saldo D$ -->
                <div class="progress-stat-card progress-stat-card-wallet">
                    <div class="progress-stat-icon">
                        <i class="fas fa-coins"></i>
                    </div>
                    <div class="progress-stat-content">
                        <div class="progress-stat-label">Saldo Digital</div>
                        <div class="progress-stat-value">D$ <?= number_format($walletBalance, 2, ',', '.') ?></div>
                        <div class="progress-stat-details">
                            Ganho total: D$ <?= number_format($totalEarned, 2, ',', '.') ?>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Chart Section -->
        <section class="progress-chart-section">
            <h2 class="progress-section-title">Evolução nos Últimos 30 Dias</h2>
            <div class="progress-chart-container">
                <canvas id="progressChart" style="height: 300px;"></canvas>
            </div>
            <div class="progress-chart-legend">
                <span class="progress-chart-legend-item">
                    <span class="progress-chart-legend-color" style="background-color: #F26522;"></span>
                    Aulas Completadas
                </span>
                <span class="progress-chart-legend-item">
                    <span class="progress-chart-legend-color" style="background-color: #0096B4;"></span>
                    Testes Aprovados
                </span>
            </div>
        </section>

        <!-- Modules Progress Section -->
        <section class="progress-modules-section">
            <h2 class="progress-section-title">Progresso por Módulo</h2>

            <?php if (!empty($moduleProgress)): ?>
                <div class="progress-modules-grid">
                    <?php foreach ($moduleProgress as $item): ?>
                        <div class="progress-module-card progress-module-card-<?= $item['status'] ?>">
                            <div class="progress-module-header">
                                <h3 class="progress-module-title"><?= htmlspecialchars($item['module']->title) ?></h3>
                                <span class="progress-module-status">
                                    <?php
                                        $statusText = match($item['status']) {
                                            'locked' => '🔒 Bloqueado',
                                            'available' => '✓ Disponível',
                                            'ready_for_exam' => '📝 Pronto para Teste',
                                            'completed' => '✅ Concluído',
                                            default => 'Desconhecido'
                                        };
                                        echo $statusText;
                                    ?>
                                </span>
                            </div>

                            <div class="progress-module-content">
                                <!-- Progress Bar -->
                                <div class="progress-module-bar-section">
                                    <div class="progress-module-bar-label">
                                        <span>Progresso</span>
                                        <span><?= $item['progress_percent'] ?>%</span>
                                    </div>
                                    <div class="progress-module-bar">
                                        <div class="progress-module-bar-fill" style="width: <?= $item['progress_percent'] ?>%;">
                                        </div>
                                    </div>
                                </div>

                                <!-- Lessons Info -->
                                <div class="progress-module-info">
                                    <span class="progress-module-info-item">
                                        <i class="fas fa-book"></i>
                                        <?= $item['lessons_done'] ?> de <?= $item['total_lessons'] ?> aulas
                                    </span>
                                    <?php if ($item['last_event_at']): ?>
                                        <span class="progress-module-info-item">
                                            <i class="far fa-clock"></i>
                                            <?= date('d/m/Y', strtotime($item['last_event_at'])) ?>
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="progress-empty-state">
                    <i class="fas fa-inbox"></i>
                    <p>Nenhum módulo encontrado</p>
                </div>
            <?php endif; ?>
        </section>

        <!-- Timeline Section -->
        <section class="progress-timeline-section">
            <h2 class="progress-section-title">Atividades Recentes</h2>

            <?php if (!empty($timeline)): ?>
                <div class="progress-timeline">
                    <?php foreach ($timeline as $activity): ?>
                        <div class="progress-timeline-item progress-timeline-item-<?= $activity['type'] ?>">
                            <div class="progress-timeline-icon">
                                <i class="fas <?= $activity['icon'] ?>"></i>
                            </div>
                            <div class="progress-timeline-content">
                                <div class="progress-timeline-header">
                                    <div class="progress-timeline-title"><?= $activity['title'] ?></div>
                                    <?php if ($activity['type'] === 'test' && isset($activity['statusClass'])): ?>
                                        <span class="progress-timeline-badge progress-timeline-badge-<?= $activity['statusClass'] ?>">
                                            <?= $activity['score'] ?>%
                                        </span>
                                    <?php endif; ?>
                                </div>
                                <div class="progress-timeline-description">
                                    <?= $activity['description'] ?>
                                </div>
                                <div class="progress-timeline-module">
                                    <i class="fas fa-cube"></i> <?= $activity['module'] ?>
                                </div>
                                <div class="progress-timeline-date">
                                    <i class="far fa-clock"></i>
                                    <?php
                                        $date = new DateTime($activity['date']);
                                        echo $date->format('d/m/Y \à\s H:i');
                                    ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="progress-empty-state">
                    <i class="fas fa-history"></i>
                    <p>Nenhuma atividade registrada</p>
                </div>
            <?php endif; ?>
        </section>

        <!-- Back Button -->
        <div class="progress-footer-actions">
            <a href="<?= url('/app/dashboard') ?>" class="btn btn-secondary btn-lg">
                <i class="fas fa-arrow-left"></i> Voltar ao Dashboard
            </a>
        </div>

    </div>
</main>

<!-- Footer -->
<?php $this->insert("includes/footer"); ?>

<!-- Pass chart data to JS -->
<script>
    window.progressChartData = <?= json_encode($chartData ?? ['labels' => [], 'lessons' => [], 'tests' => []]) ?>;
    console.log('Chart data loaded:', window.progressChartData);
</script>

<!-- Load Scripts -->
<script src="<?= theme('/assets/js/progress.js', CONF_VIEW_APP) ?>"></script>
