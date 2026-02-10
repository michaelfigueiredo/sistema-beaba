<?php $this->layout("_theme_app", ["head" => $head ?? ""]); ?>

<!-- Navbar -->
<?php $this->insert("includes/header", ["student" => $student]); ?>

<!-- Main Container -->
<div class="lesson-page-wrapper">

    <!-- Breadcrumb Navigation -->
    <nav class="lesson-breadcrumb">
        <a href="<?= url('/app') ?>">
            <svg class="lesson-breadcrumb-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                <polyline points="9 22 9 12 15 12 15 22"></polyline>
            </svg>
            Dashboard
        </a>
        <span class="lesson-breadcrumb-separator">/</span>
        <a href="<?= url("/app/modulos/" . htmlspecialchars($module_slug ?? "")) ?>">
            <?= htmlspecialchars($module_title ?? 'Módulo') ?>
        </a>
        <span class="lesson-breadcrumb-separator">/</span>
        <span class="lesson-breadcrumb-current">
            <?= htmlspecialchars($lesson_title ?? 'Aula') ?>
        </span>
    </nav>

    <!-- Breadcrumb/Voltar -->
    <div class="lesson-breadcrumb-container">
        <a href="<?= url("/app/modulos/" . htmlspecialchars($module_slug ?? "")) ?>" class="lesson-back-link">
            <i class="fas fa-arrow-left"></i> Voltar para Módulo
        </a>
    </div>

    <!-- Cabeçalho da Página -->
    <div class="lesson-welcome">
        <h1>
            <span class="lesson-highlight">Módulo <?= htmlspecialchars($module_id ?? '1') ?></span> - <?= htmlspecialchars($lesson_title ?? 'Título da Aula') ?>
        </h1>
    </div>

    <!-- Card de Recompensa (LARANJA SÓLIDO) -->
    <div class="lesson-reward-card">
        <div class="lesson-reward-left">
            <div class="lesson-reward-icon">
                <i class="fas fa-coins"></i>
            </div>
            <div class="lesson-reward-text">
                <p class="lesson-reward-label">RECOMPENSA DA AULA</p>
                <p class="lesson-reward-description">
                    Complete esta aula e o teste para ganhar.
                </p>
            </div>
        </div>
        <div class="lesson-reward-amount">
            D$ <?= htmlspecialchars($lesson_reward ?? '150') ?>
        </div>
    </div>

    <!-- Vídeo Responsivo em Card -->
    <div class="lesson-video-card">
        <?php if (!empty($video_id)): ?>
            <div class="lesson-video-wrapper">
                <iframe
                    src="https://player.vimeo.com/video/<?= htmlspecialchars($video_id) ?>"
                    allow="autoplay; fullscreen; picture-in-picture"
                    allowfullscreen>
                </iframe>
            </div>
        <?php else: ?>
            <div class="lesson-video-empty">
                <i class="fas fa-tv"></i>
                <h3>Vídeo Indisponível</h3>
                <p>O conteúdo não pode ser carregado no momento.</p>
            </div>
        <?php endif; ?>
    </div>

    <!-- Grid: Conteúdo + Ação -->
    <div class="lesson-content-grid">

        <!-- Card de Descrição -->
        <div class="lesson-description-card">
            <div class="lesson-description-header">
                <h3 class="lesson-description-title">Sobre o conteúdo</h3>
            </div>
            <div class="lesson-description-body">
                <p class="lesson-description-text">
                    <?= nl2br(htmlspecialchars($lesson_description ?? 'Nesta aula, vamos abordar os conceitos fundamentais para o seu desenvolvimento financeiro. Assista ao vídeo com atenção e depois realize o teste para fixar o conhecimento.')) ?>
                </p>
            </div>
        </div>

        <!-- Card de Ação (Próximo Passo) -->
        <div class="lesson-action-card">
            <div class="lesson-action-header">
                <h3 class="lesson-action-title">Próximo Passo</h3>
            </div>
            <div class="lesson-action-body">
                <p class="lesson-action-text">
                    Já assistiu tudo? Retorne ao módulo para continuar com as outras aulas.
                </p>
            </div>
            <div class="lesson-action-footer">
                <?php if (!empty($video_id)): ?>
                    <a href="<?= url("/app/modulos/" . htmlspecialchars($module_slug ?? "")) ?>"
                        class="btn btn-primary btn-md btn-block">
                        <i class="fas fa-arrow-left"></i>
                        VOLTAR AO MÓDULO
                    </a>
                <?php else: ?>
                    <button class="btn btn-pink btn-md btn-block" disabled>
                        <i class="fas fa-lock"></i>
                        AULA BLOQUEADA
                    </button>
                <?php endif; ?>
            </div>
        </div>

    </div>

</div>

<!-- Dados da Aula para JavaScript -->
<!-- Hidden inputs para lessons.js -->
<input type="hidden" name="lesson_slug" value="<?= htmlspecialchars($lesson_slug ?? '') ?>">
<input type="hidden" name="lesson_id" value="<?= htmlspecialchars($lesson_id ?? '') ?>">
<input type="hidden" name="module_id" value="<?= htmlspecialchars($module_id ?? '') ?>">

<script>
    window.LESSON_DATA = {
        lessonId: <?= isset($lesson_id) ? json_encode($lesson_id) : '"MISSING"' ?>,
        lessonSlug: <?= isset($lesson_slug) ? json_encode($lesson_slug) : '"MISSING"' ?>,
        moduleId: <?= isset($module_id) ? json_encode($module_id) : '"MISSING"' ?>,
        moduleSlug: <?= isset($module_slug) ? json_encode($module_slug) : '"MISSING"' ?>,
        videoId: <?= isset($video_id) ? json_encode($video_id) : 'null' ?>
    };
</script>

<?php $this->insert("includes/footer"); ?>
