<?php $this->layout("_theme_app", ["head" => $head ?? ""]); ?>

<!-- Header -->
<?php $this->insert("includes/header"); ?>

<!-- Main Container -->
<main class="pais-main">
    <div class="pais-container">

        <!-- Breadcrumb Navigation -->
        <nav class="pais-breadcrumb">
            <a href="<?= url('/app') ?>">
                <svg class="pais-breadcrumb-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                    <polyline points="9 22 9 12 15 12 15 22"></polyline>
                </svg>
                Dashboard
            </a>
            <span class="pais-breadcrumb-separator">/</span>
            <span class="pais-breadcrumb-current">
                Área dos Pais
            </span>
        </nav>

        <!-- Page Header -->
        <div class="pais-header">
            <div class="pais-header-icon">
                <i class="fas fa-people-group"></i>
            </div>
            <div class="pais-header-content">
                <h1 class="pais-title">Área dos Pais</h1>
                <p class="pais-subtitle">Conteúdo focado em como você pode ajudar na jornada de educação financeira do seu filho</p>
            </div>
        </div>

        <!-- Welcome Section -->
        <div class="pais-welcome-card">
            <div class="pais-welcome-content">
                <h2 class="pais-welcome-title">Bem-vindo à Área dos Pais!</h2>
                <p class="pais-welcome-text">
                    Aqui você encontrará conteúdo educativo, dicas práticas e estratégias para ajudar seu filho
                    a desenvolver uma relação saudável com dinheiro desde cedo. Juntos, vamos preparar a próxima
                    geração para tomar decisões financeiras inteligentes.
                </p>
            </div>
        </div>

        <!-- Tips Section -->
        <div class="pais-tips-section">
            <h2 class="pais-section-title">Dicas de Educação Financeira</h2>

            <div class="pais-tips-grid">
                <!-- Dica #1: Mesada -->
                <a href="<?= url('/app/pais/mesada') ?>" class="pais-tip-card pais-tip-card-link">
                    <div class="pais-tip-icon">
                        <i class="fas fa-piggy-bank"></i>
                    </div>
                    <div class="pais-tip-content">
                        <h3 class="pais-tip-title">Mesada</h3>
                        <p class="pais-tip-description">
                            Aprenda como implementar um sistema de mesada eficaz que ensine seu filho
                            sobre responsabilidade financeira e planejamento.
                        </p>
                    </div>
                    <button class="pais-tip-btn pais-tip-btn-primary" type="button">
                        <i class="fas fa-arrow-right"></i> Explorar
                    </button>
                </a>

                <!-- Dica #2: Poupança -->
                <a href="<?= url('/app/pais/poupanca') ?>" class="pais-tip-card pais-tip-card-link">
                    <div class="pais-tip-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <div class="pais-tip-content">
                        <h3 class="pais-tip-title">Poupança</h3>
                        <p class="pais-tip-description">
                            Descubra estratégias para incentivar seu filho a poupar dinheiro e alcançar
                            objetivos de curto e longo prazo.
                        </p>
                    </div>
                    <button class="pais-tip-btn pais-tip-btn-secondary" type="button">
                        <i class="fas fa-arrow-right"></i> Explorar
                    </button>
                </a>

                <!-- Dica #3: Planejamento -->
                <a href="<?= url('/app/pais/planejamento') ?>" class="pais-tip-card pais-tip-card-link">
                    <div class="pais-tip-icon">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                    <div class="pais-tip-content">
                        <h3 class="pais-tip-title">Planejamento</h3>
                        <p class="pais-tip-description">
                            Técnicas e ferramentas para ajudar seu filho a fazer um orçamento e planejar
                            seus gastos de forma inteligente.
                        </p>
                    </div>
                    <button class="pais-tip-btn pais-tip-btn-success" type="button">
                        <i class="fas fa-arrow-right"></i> Explorar
                    </button>
                </a>
            </div>
        </div>

        <!-- Back Button -->
        <div class="pais-footer-actions">
            <a href="<?= url('/app/dashboard') ?>" class="btn btn-secondary btn-lg">
                <i class="fas fa-arrow-left"></i> Voltar ao Dashboard
            </a>
        </div>

    </div>
</main>

<!-- Footer -->
<?php $this->insert("includes/footer"); ?>
