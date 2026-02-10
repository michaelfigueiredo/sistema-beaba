<nav class="dashboard-navbar">
    <div class="dashboard-navbar-container">
        <div>
            <a href="<?= url("/app") ?>" class="dashboard-logo-link">
                <img src="<?= theme("/assets/images/logotype.svg", CONF_VIEW_DEFAULT); ?>" alt="Beabá do DinDin" class="dashboard-logo">
            </a>
        </div>
        <ul class="dashboard-nav-links">
            <li><a href="<?= url() ?>/app/educacao-financeira" class="dashboard-nav-link">Educação Financeira</a></li>
            <li><a href="<?= url() ?>/app/como-funciona" class="dashboard-nav-link">Como Funciona</a></li>
            <li><a href="<?= url() ?>/app/ranking" class="dashboard-nav-link">Ranking</a></li>
        </ul>
        <div class="dashboard-user-section">
            <button class="dashboard-theme-toggle" id="themeToggle" aria-label="Alternar tema">
                <i class="fas fa-moon"></i>
            </button>
            <?php
                $studentName = (!empty($student) && !empty($student->name))
                    ? htmlspecialchars($student->name)
                    : ((!empty($user) && !empty($user->name)) ? htmlspecialchars($user->name) : 'Aluno');
                $avatarInitials = strtoupper(substr($studentName, 0, 2));
            ?>
            <a href="<?= url() ?>/app/perfil" class="dashboard-user-name" style="text-decoration: none; color: inherit;">
                <?= $studentName ?>
            </a>
            <a href="<?= url() ?>/app/perfil" class="dashboard-user-avatar" style="text-decoration: none;">
                <?= $avatarInitials ?>
            </a>
        </div>
    </div>
</nav>