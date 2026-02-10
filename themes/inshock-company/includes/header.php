<?php $user = user(); ?>
<?php $company = schoolUser(); ?>

<header class="page-header">
    <div class="header-wrapper">
        <!-- Campo de busca -->
        <div class="header-search"></div>

        <!-- Perfil do usuário -->
        <div class="header-user">
            <a href="<?= url("/painel/perfil"); ?>" class="user-info user-profile-link">
                <strong class="user-name"><?= $user->name; ?></strong>
                <p class="text-small light"><?= $company->name; ?></p>
            </a>
            <img src="<?= theme("assets/images/user.svg", CONF_VIEW_DEFAULT); ?>" alt="Perfil" class="user-icon" />
        </div>
    </div>
</header>
