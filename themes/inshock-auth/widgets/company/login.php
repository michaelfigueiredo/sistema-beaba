<?php $this->layout("_theme_auth", ["head" => $head]); ?>

<?= $message ?? ""; ?>

<article class="auth container">
    <div class="auth__logotipo text-center mb-4">
        <img class="img-fluid" src="<?= theme("assets/images/logotype.svg", CONF_VIEW_DEFAULT) ?>">
    </div>

    <div class="form-group">
        <form class="auth_form" action="<?= url("/painel/login"); ?>" method="POST">
            <?= csrf_input(); ?>

            <div class="row mb-2">
                <label class="col-12 mb-4">
                    <div class="mb-2 d-flex align-items-center dark"><i class="material-icons mr-1">mail</i> Email:</div>
                    <input class="form-control" value="" type="email" name="email" value="<?= ($auth_email ?? null); ?>" placeholder="Informe seu e-mail" required />
                </label>

                <label class="col-12 mb-4">
                    <div class="mb-2 d-flex align-items-center dark"><i class=" material-icons mr-1">lock</i> Senha:</div>
                    <input class="form-control" value="" type="password" name="password" placeholder="Informe sua senha" required />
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
                        <a class="dark" title="Esqueceu a senha?" href="<?= url("/painel/forget"); ?>">Esqueceu a senha?</a>
                    </label>
                </div>
            </div>
        </form>
    </div>
</article>