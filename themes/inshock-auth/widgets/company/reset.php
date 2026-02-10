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
        <h2 class="auth__title text-center">Você solicitou uma nova senha? Informe e repita uma nova senha para recuperar seu acesso.</h2>
        <form class="auth_form" action="<?= url("painel/reset"); ?>" method="POST">
            <?= csrf_input(); ?>
            <input type="hidden" name="email_encoded" value="<?= $email_encoded ?? ''; ?>">
            <input type="hidden" name="code" value="<?= $code ?? ''; ?>">
            <div class="row">
                <label class="col-xl-12 mb-4">
                    <span class="d-block mb-2 icon-envelope">Nova Senha:</span>
                    <input class="form-control" type="password" name="password" placeholder="Nova senha:" required />
                </label>
                <label class="col-xl-12">
                    <span class="mb-2 d-block unlock-alt">Repita a nova senha:</span>
                    <input class="form-control" type="password" name="password_confirm" placeholder="Repita a nova senha:" required />
                </label>
                <div class="col-xl-12 text-center mt-4">
                    <button class="btn btn-primary w-100">Alterar senha</button>
                </div>
            </div>
        </form>
    </div>
</article>