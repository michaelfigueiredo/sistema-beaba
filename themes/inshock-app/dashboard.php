<?php $this->layout("_theme_app", ["head" => $head ?? ""]); ?>

<!-- Navbar -->
<?php $this->insert("includes/header", ["student" => $student]); ?>

<!-- Main Container -->
<div class="dash-container">
    <!-- Welcome Section -->
    <div class="dash-welcome">
        <h1>Olá, <span class="dash-highlight"><?= htmlspecialchars($student->name ?? $user->name ?? 'Aluno') ?>!</span></h1>
    </div>

    <!-- Top Cards -->
    <div class="dash-top-cards">
        <!-- Wallet Card -->
        <div class="dash-wallet-card">
            <div class="dash-wallet-label">SALDO DISPONÍVEL</div>
            <div class="dash-wallet-amount">
                <i class="fas fa-wallet dash-wallet-icon"></i>
                D$ <?= number_format($balance ?? 0, 2, ',', '.') ?>
            </div>
            <div class="dash-wallet-description">Ganhe Dindins assistindo as aulas e realizando as provas.</div>
        </div>

        <!-- Progress Card -->
        <a href="<?= url('/app/progresso') ?>" class="dash-stat-card dash-stat-card-link">
            <div class="dash-stat-icon"><i class="fas fa-chart-line"></i></div>
            <div class="dash-stat-title">Progresso Geral</div>
            <div class="dash-stat-value"><?= (int)($total_progress ?? 0) ?>%</div>
            <div class="dash-stat-description">Você completou <?= (int)($total_progress ?? 0) ?>% dos módulos. Continue avançando!</div>
        </a>

        <!-- Games Card - Beabá Invest -->
        <a href="<?= url('/app/game') ?>" class="dash-stat-card dash-stat-card-link">
            <div class="dash-stat-icon"><i class="fas fa-gamepad"></i></div>
            <div class="dash-stat-title">Beabá Invest</div>
            <div class="dash-stat-value">Jogue Agora</div>
            <div class="dash-stat-description">Aprenda investimentos enquanto se diverte no nosso jogo educativo de estratégia financeira.</div>
        </a>

        <!-- Parents Area Card -->
        <a href="<?= url('/app/pais') ?>" class="dash-stat-card dash-stat-card-link">
            <div class="dash-stat-icon"><i class="fas fa-people-group"></i></div>
            <div class="dash-stat-title">Área dos Pais</div>
            <div class="dash-stat-value">3 disponíveis</div>
            <div class="dash-stat-description">Conteúdo focado em como os pais podem ajudar na jornada de educação financeira.</div>
        </a>

    </div>

    <!-- Main Content Grid -->
    <div class="dash-section-grid">
        <!-- Modules Section -->
        <div>
            <h2 class="dash-section-title">Módulos de Aprendizado</h2>
            <div class="dash-modules-grid">
                <?php if (!empty($modules)): ?>
                    <?php foreach ($modules as $module): ?>
                        <?php
                            $isCompleted = $module->status === 'completed';
                            $isBlocked = $module->status === 'locked';
                            $lessonsCount = !empty($module->lessons) ? count($module->lessons) : 0;
                            $completedLessonsCount = 0;

                            if (!empty($module->lessons)) {
                                foreach ($module->lessons as $lesson) {
                                    if ($lesson->is_completed) {
                                        $completedLessonsCount++;
                                    }
                                }
                            }
                        ?>
                        <!-- Module Card -->
                        <div class="dash-module-card <?= $isCompleted ? 'dash-module-completed' : ($isBlocked ? 'dash-module-blocked' : '') ?>">
                            <span class="dash-module-badge <?= $isCompleted ? 'dash-badge-completed' : ($isBlocked ? 'dash-badge-blocked' : 'dash-badge-progress') ?>">
                                <?php if ($isBlocked): ?>
                                    <i class="fas fa-lock"></i>
                                <?php endif; ?>
                                MÓDULO <?= htmlspecialchars($module->order) ?>
                            </span>
                            <h3 class="dash-module-title"><?= htmlspecialchars($module->title ?? 'Módulo') ?></h3>

                            <?php if (!empty($module->lessons)): ?>
                                <div class="dash-module-lessons">
                                    <div class="dash-module-lessons-title"><?= $lessonsCount ?> AULAS</div>
                                    <?php foreach ($module->lessons as $lesson): ?>
                                        <div class="dash-module-lesson-item">
                                            <div class="dash-module-lesson-check <?= !$lesson->is_completed ? 'dash-lesson-incomplete' : '' ?>">
                                                <?php if ($lesson->is_completed): ?><i class="fas fa-check"></i><?php endif; ?>
                                            </div>
                                            <span><?= htmlspecialchars($lesson->title ?? 'Aula') ?></span>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>

                            <?php if ($isCompleted): ?>
                                <div class="dash-module-congrats">
                                    <i class="fas fa-trophy"></i> PARABÉNS!
                                </div>

                                <div class="dash-module-reward">
                                    <div class="dash-module-reward-label">VOCÊ GANHOU</div>
                                    <div class="dash-module-reward-value">
                                        💰 R$ <?= htmlspecialchars($module->reward ?? 0) ?>
                                    </div>
                                </div>

                                <a href="<?= url() ?>/app/modulos/<?= htmlspecialchars($module->slug) ?>/review" class="dash-module-btn dash-btn-cyan">
                                    REVISAR CONTEÚDO
                                </a>
                            <?php elseif ($isBlocked): ?>
                                <div class="dash-module-alert">
                                    <div class="dash-module-alert-title">⚠️ Módulo Bloqueado</div>
                                    <div class="dash-module-alert-text">Complete o módulo anterior para desbloquear este conteúdo.</div>
                                </div>

                                <div class="dash-module-reward-outline">
                                    <div class="dash-module-reward-label">RECOMPENSA</div>
                                    <div class="dash-module-reward-value">
                                        R$ <?= htmlspecialchars($module->reward ?? 0) ?>
                                    </div>
                                </div>

                                <button class="dash-module-btn dash-btn-pink" disabled>
                                    <i class="fas fa-lock"></i>
                                    BLOQUEADO
                                </button>
                            <?php else: ?>
                                <div class="dash-module-reward">
                                    <div class="dash-module-reward-label">RECOMPENSA</div>
                                    <div class="dash-module-reward-value">
                                        💰 R$ <?= htmlspecialchars($module->reward ?? 0) ?>
                                    </div>
                                </div>

                                <a href="<?= url() ?>/app/modulos/<?= htmlspecialchars($module->slug) ?>" class="dash-module-btn dash-btn-cyan">
                                    CONTINUAR MÓDULO
                                </a>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>Nenhum módulo disponível no momento.</p>
                <?php endif; ?>
            </div>
        </div>

        <!-- Communications Section -->
        <div>
            <h2 class="dash-section-title">Mural de Comunicados</h2>
            <div class="dash-communications">
                <h3 class="dash-communications-title">Avisos Importantes</h3>

                <?php if (!empty($news)): ?>
                    <div class="dash-communication-date">Última atualização: <?= date('d/m/Y', strtotime($news[0]->created_at ?? 'now')) ?></div>

                    <?php foreach ($news as $item): ?>
                        <div class="dash-communication-item">
                            <div class="dash-communication-header"><?= htmlspecialchars($item->title ?? '') ?></div>
                            <div class="dash-communication-text"><?= htmlspecialchars($item->description ?? '') ?></div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="dash-communication-date">Nenhum comunicado no momento</div>
                    <div class="dash-communication-item">
                        <div class="dash-communication-header">Bem-vindo ao Beabá Do Dindin!</div>
                        <div class="dash-communication-text">Fique atento a este espaço para receber novos comunicados e avisos importantes.</div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php $this->insert("includes/footer"); ?>