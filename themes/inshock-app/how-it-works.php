<?php $this->layout("_theme_app", ["head" => $head ?? ""]); ?>

<!-- Navbar -->
<?php $this->insert("includes/header", ["student" => $student]); ?>

<!-- Breadcrumb Navigation -->
<nav class="howItWorks-breadcrumb">
    <a href="<?= url('/app') ?>">
        <svg class="howItWorks-breadcrumb-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
            <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
            <polyline points="9 22 9 12 15 12 15 22"></polyline>
        </svg>
        Dashboard
    </a>
    <span class="howItWorks-breadcrumb-separator">/</span>
    <span class="howItWorks-breadcrumb-current">
        Como Funciona
    </span>
</nav>

<!-- Main Content -->
<main class="howItWorks-main">
    <!-- Hero Section -->
    <section class="howItWorks-hero">
        <div class="container">
            <p class="howItWorks-hero-label">GUIA COMPLETO</p>
            <h1 class="howItWorks-hero-title">Como Funciona</h1>
            <p class="howItWorks-hero-subtitle">
                Entenda cada passo da sua jornada de educação financeira e comece a ganhar DinDins!
            </p>
        </div>
    </section>

    <!-- DEFINIÇÃO E PROPÓSITO SECTION -->
    <section class="howItWorks-definition">
        <div class="container">
            <div class="card howItWorks-definition-card">
                <div class="howItWorks-definition-icon">📚</div>
                <div class="howItWorks-definition-content">
                    <h2 class="howItWorks-definition-title">Definição e Propósito</h2>
                    <div class="howItWorks-definition-text">
                        <p>
                            <strong>Nome:</strong> <?= htmlspecialchars($platform['name']) ?>
                        </p>
                        <p>
                            <strong>Público-alvo:</strong> <?= htmlspecialchars($platform['audience']) ?>
                        </p>
                        <p>
                            <strong>Objetivo:</strong> <?= htmlspecialchars($platform['objective']) ?>
                        </p>
                        <p class="howItWorks-promise">
                            "<?= htmlspecialchars($platform['promise']) ?>"
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- PILARES SECTION -->
    <section class="howItWorks-pillars">
        <div class="container">
            <h2 class="howItWorks-section-title">Os 6 Pilares de Educação Financeira</h2>
            <div class="grid grid-cols-3 gap-6">
                <?php
                    $pillarEmojis = ['📖', '🎯', '💡', '📋', '🛍️', '🛡️'];
                    $pillarColors = ['orange', 'cyan', 'purple', 'blue', 'pink', 'indigo'];
                ?>
                <?php foreach ($pillars as $index => $pillar): ?>
                    <div class="card howItWorks-pillar-card">
                        <div class="howItWorks-pillar-icon howItWorks-pillar-color--<?= $pillarColors[$index] ?>">
                            <?= $pillarEmojis[$index] ?>
                        </div>
                        <h3 class="howItWorks-pillar-title"><?= htmlspecialchars($pillar['title']) ?></h3>
                        <p class="howItWorks-pillar-description"><?= htmlspecialchars($pillar['description']) ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- JORNADA SECTION -->
    <section class="howItWorks-journey-section">
        <div class="container">
            <h2 class="howItWorks-section-title howItWorks-section-title--center">Sua Jornada em 5 Passos</h2>
            <div class="howItWorks-journey">
                <?php
                    $journeyEmojis = ['📊', '📚', '🎥', '📝', '💰'];
                ?>
                <?php foreach ($journey_steps as $index => $step): ?>
                    <div class="howItWorks-journey-step">
                        <div class="howItWorks-journey-number">
                            <span><?= $step['number'] ?></span>
                        </div>
                        <div class="card howItWorks-journey-card">
                            <div class="howItWorks-journey-emoji"><?= $journeyEmojis[$index] ?></div>
                            <h3 class="howItWorks-journey-title"><?= htmlspecialchars($step['title']) ?></h3>
                            <p class="howItWorks-journey-text"><?= htmlspecialchars($step['description']) ?></p>
                        </div>
                    </div>
                    <?php if ($index < count($journey_steps) - 1): ?>
                        <div class="howItWorks-journey-arrow">↓</div>
                    <?php endif; ?>
                <?php endforeach; ?>

                <!-- Final message -->
                <div class="card howItWorks-journey-final">
                    <div class="howItWorks-journey-final-icon">🏆</div>
                    <p class="howItWorks-journey-final-text">Continue Aprendendo e Ganhando!</p>
                </div>
            </div>
        </div>
    </section>

    <!-- RECOMPENSAS SECTION -->
    <section class="howItWorks-rewards-section">
        <div class="container">
            <div class="howItWorks-rewards-card">
                <div class="howItWorks-rewards-content">
                    <div class="howItWorks-rewards-header">
                        <span class="howItWorks-rewards-emoji">💰</span>
                        <h2 class="howItWorks-section-title">Sistema de Recompensas</h2>
                    </div>
                    <div class="howItWorks-rewards-list">
                        <?php foreach ($rewards as $reward): ?>
                            <div class="howItWorks-reward-item">
                                <div class="howItWorks-reward-check">✓</div>
                                <div>
                                    <h3 class="howItWorks-reward-title"><?= htmlspecialchars($reward['title']) ?></h3>
                                    <p class="howItWorks-reward-text"><?= htmlspecialchars($reward['description']) ?></p>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="howItWorks-rewards-symbol">D$</div>
            </div>
        </div>
    </section>

    <!-- RECURSOS SECTION -->
    <section class="howItWorks-resources">
        <div class="container">
            <h2 class="howItWorks-section-title">Recursos Disponíveis</h2>
            <div class="grid grid-cols-3 gap-6">
                <?php
                    $featureEmojis = ['💳', '📈', '🔍', '📅', '💎', '🔒'];
                ?>
                <?php foreach ($features as $index => $feature): ?>
                    <div class="card howItWorks-feature-card">
                        <div class="howItWorks-feature-icon">
                            <?= $featureEmojis[$index] ?? '⚡' ?>
                        </div>
                        <h3 class="howItWorks-feature-title"><?= htmlspecialchars($feature['title']) ?></h3>
                        <p class="howItWorks-feature-text"><?= htmlspecialchars($feature['description']) ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- DICAS E FAQ SECTION -->
    <section class="howItWorks-two-columns">
        <div class="container">
            <div class="grid grid-cols-2 gap-6">
                <!-- Dicas -->
                <div class="card howItWorks-column">
                    <h2 class="howItWorks-column-title">Dicas de Aproveitamento</h2>
                    <div class="howItWorks-accordion" data-accordion-group="tips">
                        <?php foreach ($tips as $index => $tip): ?>
                            <div class="howItWorks-accordion-item">
                                <button class="howItWorks-accordion-btn" data-accordion-id="tip-<?= $index ?>" aria-expanded="false">
                                    <span class="howItWorks-accordion-title"><?= htmlspecialchars($tip['title']) ?></span>
                                    <svg class="howItWorks-accordion-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <polyline points="6 9 12 15 18 9"></polyline>
                                    </svg>
                                </button>
                                <div class="howItWorks-accordion-content" id="tip-<?= $index ?>">
                                    <div class="howItWorks-accordion-text"><?= htmlspecialchars($tip['content']) ?></div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- FAQ -->
                <div class="card howItWorks-column">
                    <h2 class="howItWorks-column-title">Perguntas Frequentes</h2>
                    <div class="howItWorks-accordion" data-accordion-group="faq">
                        <?php foreach ($faq as $index => $item): ?>
                            <div class="howItWorks-accordion-item">
                                <button class="howItWorks-accordion-btn" data-accordion-id="faq-<?= $index ?>" aria-expanded="false">
                                    <span class="howItWorks-accordion-title"><?= htmlspecialchars($item['question']) ?></span>
                                    <svg class="howItWorks-accordion-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <polyline points="6 9 12 15 18 9"></polyline>
                                    </svg>
                                </button>
                                <div class="howItWorks-accordion-content" id="faq-<?= $index ?>">
                                    <div class="howItWorks-accordion-text"><?= htmlspecialchars($item['answer']) ?></div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA SECTION -->
    <section class="howItWorks-cta">
        <div class="container">
            <div class="howItWorks-cta-card">
                <h2 class="howItWorks-cta-title">Pronto para começar?</h2>
                <p class="howItWorks-cta-subtitle">Crie sua conta ou entre no painel e comece sua jornada de educação financeira agora!</p>
                <div class="howItWorks-cta-buttons">
                    <a href="/app/login" class="btn btn-primary btn-lg">COMEÇAR AGORA</a>
                    <a href="/app/dashboard" class="btn btn-secondary btn-lg">ACESSAR DASHBOARD</a>
                </div>
            </div>
        </div>
    </section>
</main>

<?php $this->insert("includes/footer"); ?>