<?php $user = user(); ?>

<header class="page-header">
    <div class="header-wrapper">
        <!-- Campo de busca -->
        <div class="header-search"></div>

        <!-- Perfil do usuário -->
        <div class="header-user">
            <div class="user-info">
                <p class="user-name p-0 m-0">
                    <a href="<?= url("/admin/perfil"); ?>" class="text-reset">
                        <?= $user->name; ?>
                    </a>
                </p>
                <div class="badge badge-secondary">
                    <?= $user->getRoles()[$user->role]; ?>
                </div>
            </div>
            <img src="<?= (!empty($user->photo)) ? image($user->photo, 300) : theme("assets/images/user.svg", CONF_VIEW_DEFAULT); ?>" alt="Perfil" class="user-icon" />
        </div>
    </div>
</header>
