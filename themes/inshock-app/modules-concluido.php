<?php $this->layout("_theme_app", ["head" => $head ?? ""]); ?>

<!-- Navbar -->
<nav class="modulo-concluido-navbar">
    <div class="modulo-concluido-navbar-container">
        <div class="modulo-concluido-logo">
            <img src="logo.svg" alt="Beabá do DinDin">
        </div>
        <ul class="modulo-concluido-nav-links">
            <li><a href="#" class="modulo-concluido-nav-link">Educação Financeira</a></li>
            <li><a href="#" class="modulo-concluido-nav-link">Como Funciona</a></li>
            <li><a href="#" class="modulo-concluido-nav-link">Ranking</a></li>
        </ul>
        <div class="modulo-concluido-user-section">
            <button class="modulo-concluido-theme-toggle">🌙</button>
            <span class="modulo-concluido-user-name">Michael Campos</span>
            <div class="modulo-concluido-user-avatar">MC</div>
        </div>
    </div>
</nav>

<!-- Main Container -->
<div class="modulo-concluido-container">
    <!-- Back Link -->
    <a href="#" class="modulo-concluido-back-link">← Voltar para o Dashboard</a>

    <!-- Module Header -->
    <div class="modulo-concluido-header">
        <div class="modulo-concluido-header-icon">
            <svg width="48" height="48" viewBox="0 0 48 48" fill="none">
                <circle cx="24" cy="24" r="20" stroke="currentColor" stroke-width="3" />
                <path d="M24 14V24L30 30" stroke="currentColor" stroke-width="3" stroke-linecap="round" />
            </svg>
        </div>
        <div class="modulo-concluido-header-content">
            <div class="modulo-concluido-module-label">MÓDULO 2</div>
            <h1 class="modulo-concluido-module-title">O Mundo Mágico do DinDin</h1>
        </div>
        <div class="modulo-concluido-header-reward">
            <div class="modulo-concluido-reward-label">Recompensa</div>
            <div class="modulo-concluido-reward-value">D$ 200</div>
        </div>
    </div>

    <!-- Alert Box -->
    <div class="modulo-concluido-alert">
        <div class="modulo-concluido-alert-icon">⚠️</div>
        <div class="modulo-concluido-alert-content">
            <h2 class="modulo-concluido-alert-title">Atenção! Falta fazer o Teste de Absorção</h2>
            <p class="modulo-concluido-alert-text">
                Você concluiu todas as <strong>1 aulas</strong> do módulo 2. Para desbloquear o próximo módulo e receber
                sua recompensa, você precisa fazer o teste e obter uma pontuação mínima de <strong>70% de
                    acertos</strong>. O valor de <strong>D$ 200</strong> será creditado somente após a aprovação.
            </p>
            <button class="btn btn-primary btn-3d modulo-concluido-alert-btn">
                FAZER TESTE DE ABSORÇÃO AGORA
            </button>
        </div>
    </div>

    <!-- Completed Lessons Section -->
    <section class="modulo-concluido-lessons-section">
        <h2 class="modulo-concluido-section-title">Aulas Concluídas</h2>

        <div class="modulo-concluido-lesson-card">
            <div class="modulo-concluido-lesson-header">
                <div class="modulo-concluido-lesson-number">AULA 2</div>
                <div class="modulo-concluido-lesson-status">
                    <span class="modulo-concluido-lesson-status-icon">✓</span>
                    <span class="modulo-concluido-lesson-status-text">AULA FINALIZADA</span>
                </div>
            </div>
            <h3 class="modulo-concluido-lesson-title">O Mundo Mágico do DinDin</h3>
            <p class="modulo-concluido-lesson-description">
                Descubra o mundo mágico do dinheiro e aprenda como gastar, guardar e investir pode virar um superpoder para realizar seus sonhos e ajudar os outros!
            </p>
            <div class="modulo-concluido-lesson-reward">D$ 200</div>
        </div>
    </section>
</div>

<!-- Footer -->
<footer class="modulo-concluido-footer">
    <div class="modulo-concluido-footer-container">
        <div class="modulo-concluido-footer-brand">
            <img src="logo-white.svg" alt="Beabá do DinDin" class="modulo-concluido-footer-logo">
            <p class="modulo-concluido-footer-tagline">Preparando a geração de hoje para conquistar os sonhos de amanhã.</p>
        </div>

        <div>
            <h4 class="modulo-concluido-footer-title">FALE CONOSCO</h4>
            <ul class="modulo-concluido-footer-links">
                <li><a href="tel:1192152-3222" class="modulo-concluido-footer-link">📞 (11) 92152-3222</a></li>
                <li><a href="https://instagram.com/beaba_do_dindin" class="modulo-concluido-footer-link">📷 @beaba_do_dindin</a></li>
                <li><a href="https://threads.net/@beabadodindin" class="modulo-concluido-footer-link">🧵 @beabadodindin</a></li>
                <li><a href="mailto:contato@beabadodindin.com" class="modulo-concluido-footer-link">✉️ contato@...</a></li>
            </ul>
        </div>

        <div>
            <h4 class="modulo-concluido-footer-title">LINKS RÁPIDOS</h4>
            <ul class="modulo-concluido-footer-links">
                <li><a href="#" class="modulo-concluido-footer-link">Dashboard</a></li>
                <li><a href="#" class="modulo-concluido-footer-link">Módulos</a></li>
                <li><a href="#" class="modulo-concluido-footer-link">Como Funciona</a></li>
                <li><a href="#" class="modulo-concluido-footer-link">Meu Perfil</a></li>
            </ul>
        </div>
    </div>

    <div class="modulo-concluido-footer-bottom">
        © 2026 Beabá do DinDin. Todos os direitos reservados.
    </div>
</footer>