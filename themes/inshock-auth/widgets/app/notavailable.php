<?php $this->layout("_theme_auth", ["head" => $head]); ?>

<article class="auth container">
    <div class="auth__logotipo text-center">
        <img src="<?= theme("assets/images/logotipo-hinode.png", CONF_VIEW_APP) ?>">
    </div>

    <?php if (!empty($message)) : ?>
        <div class="col-12 mb-3 mt-3">
            <?= $message; ?>
        </div>
    <?php endif; ?>

    <div class="form-group">
        <form class="auth_form" action="<?= url("/app/login"); ?>" method="POST">
            <?= csrf_input(); ?>

            <div class="row mb-2">

                <label class="col-12 mb-4">
                    <div class="mb-2 d-flex align-items-center dark"><i class="material-icons mr-2">mail</i> Email:</div>
                    <input class="form-control" type="email" name="email" value="<?= ($auth_email ?? null); ?>" placeholder="Informe seu e-mail:" required />
                </label>

                <label class="col-12 mb-4">
                    <div class="mb-2 d-flex align-items-center dark"><i class=" material-icons mr-2">lock</i> Senha:</div>
                    <input class="form-control" type="password" name="password" placeholder="Informe sua senha:" required />
                </label>

                <div class="col-12 text-center mb-2">
                    <button class="btn btn-primary w-100">Acessar plataforma</button>
                </div>

                <div class="col-12 mt-3">
                    <label class="float-left">
                        <input type="checkbox" <?= (!empty($auth_email) ? "checked" : ""); ?> name="save_inputs" />
                        <span>Lembrar E-mail?</span>
                    </label>

                    <label class="float-right">
                        <a class="dark" title="Esqueceu a senha?" href="<?= url("/app/recuperar-senha"); ?>">Esqueceu a senha?</a>
                    </label>
                </div>
            </div>

        </form>

    </div>

    <div class="row">
        <div class="col-12 text-center mb-4">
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
    </div>

    <div class="row">
        <div class="col-12">
            <a href="<?= url("/app/cadastro") ?>">
                <button class="btn btn-secondary w-100">Realizar cadastro</button>
            </a>
        </div>
    </div>


</article>