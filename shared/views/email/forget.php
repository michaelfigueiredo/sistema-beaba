<?php $this->layout("_theme"); ?>

<h2 style="text-align: left;">Olá, <?= $first_name; ?>!</h2>
<p style="text-align: left;">Você solicitou a recuperação de senha no site <?= CONF_SITE_NAME; ?>.</p>

<p style="text-align: left;">Para redefinir sua senha, clique no botão abaixo:</p>

<p style="text-align: left;">
    <a href="<?= $forget_link; ?>" class="btn" title="Recuperar Senha">Criar nova senha</a>
</p>

<p style="text-align: left; font-size: 14px; color: #6b7280; margin-top: 24px;">
    Se o botão não funcionar, copie e cole o link abaixo no seu navegador:
</p>
<p style="text-align: left; font-size: 12px; color: #9ca3af; word-break: break-all;">
    <?= $forget_link; ?>
</p>