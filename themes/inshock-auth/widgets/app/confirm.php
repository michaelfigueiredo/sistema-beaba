<?php $this->layout("_theme_auth", ["head" => $head]); ?>

<article class="auth container mb-5">
    <div class="auth__logotipo text-center">
        <img src="<?= theme("assets/images/logotipo-monsterads.svg", CONF_VIEW_APP) ?>">
    </div>

    <div class="form-group mb-2">
        <p class="text-large font-weight-bold mb-2">Falta pouco!</p>
        <p class="text-small font-weight-bold mb-2">Para utilizar a plataforma <?= CONF_SITE_NAME ?>, você precisa confirmar seu e-mail! Enviamos um e-mail com o link de confirmação.</p>
        <p class="text-small mb-5">Verifique sua caixa de entrada.</p>
        <a class="btn btn-primary" href="<?= url("/app/login"); ?>">Clique aqui para efetuar o seu login</a>
    </div>
</article>