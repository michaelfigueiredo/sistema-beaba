<?php $this->layout("_theme_auth", ["head" => $head]); ?>

<article class="auth container">
    <div class="auth__logotipo text-center">
        <img class="img-fluid" src="<?= theme("assets/images/logotype.svg", CONF_VIEW_DEFAULT) ?>">
    </div>

    <?php if (!empty($message)) : ?>
        <div class="col-12 mb-3 mt-3">
            <?= $message; ?>
        </div>
    <?php endif; ?>

    <div class="form-group">

        <h2 class="auth__title text-center primary">Informe seu e-mail de cadastro, você receberá um e-mail com as instruções de recuperação de acesso.</h2>
        <form class="auth_form" action="<?= url("painel/forget"); ?>" method="POST" enctype="multipart/form-data">

            <?= csrf_input(); ?>
            <div class="row mb-2">
                <label class="col-xl-12 mb-4">
                    <div class="mb-2 d-flex align-items-center blue"><i class="material-icons mr-2">mail</i> Email:</div>
                    <input class="form-control" type="email" name="email" value="<?= ($auth_email ?? null); ?>" placeholder="Informe seu e-mail:" required />
                </label>

                <div class="col-xl-12 text-center mb-1">
                    <button class="btn btn-primary w-100">Recuperar senha</button>
                </div>

            </div>

        </form>

    </div>

    <div class="row">
        <div class="col-xl-12 text-center mb-4">
            <ul class="ou__list">
                <li class="ou__item">
                    <div class="ou__line"></div>
                </li>
                <li class="ou__item">
                    <p class="ou__text">OU</p>
                </li>
                <li class="ou__item">
                    <div class="ou__line"></div>
                </li>
            </ul>
        </div>
        <div class="col-xl-12 mt-2 text-center">
            <a href="<?= url("painel/login") ?>">
                <button class="btn btn-secondary w-100">Fazer login</button>
            </a>
        </div>
    </div>


</article>