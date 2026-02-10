<?php $this->layout("_theme_auth", ["head" => $head]); ?>

<link rel="stylesheet" href="<?= theme("/assets/css/login.css", CONF_VIEW_AUTH); ?>">

<div class="auth-login-container">
    <div class="auth-login-card">
        <!-- Logo -->
        <div class="auth-login-logo">
            <img src="<?= theme("assets/images/logotype.svg", CONF_VIEW_DEFAULT); ?>" alt="Beabá do Dindin">
        </div>

        <!-- Título -->
        <h1 class="auth-login-title">Recuperar Senha</h1>
        <p class="auth-login-subtitle">Informe seu e-mail cadastrado para receber o link de recuperação</p>

        <!-- Mensagem Flash -->
        <?php if ($message): ?>
            <div class="auth-login-message">
                <?= $message; ?>
            </div>
        <?php endif; ?>

        <!-- Formulário -->
        <form action="<?= url("/app/forget"); ?>" id="forget-form" class="auth-login-form">
            <?= csrf_input(); ?>

            <!-- Campo de Email -->
            <div class="auth-login-form-group">
                <label for="email" class="auth-login-label">E-mail</label>
                <div class="auth-login-input-wrapper">
                    <input
                        type="email"
                        id="email"
                        name="email"
                        class="auth-login-input"
                        placeholder="seu.email@exemplo.com"
                        required
                        autocomplete="email">
                    <i class="material-icons auth-login-input-icon">email</i>
                </div>
            </div>

            <!-- Botão Submit -->
            <button type="submit" class="auth-login-submit">Enviar Link de Recuperação</button>
        </form>

        <!-- Footer -->
        <div class="auth-login-footer">
            <a href="<?= url("/app/login"); ?>" class="auth-login-forgot">
                <i class="material-icons" style="font-size: 16px; vertical-align: middle; margin-right: 4px;">arrow_back</i>
                Voltar para o login
            </a>
        </div>
    </div>
</div>