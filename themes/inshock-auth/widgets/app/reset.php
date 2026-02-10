<?php $this->layout("_theme_auth", ["head" => $head]); ?>

<link rel="stylesheet" href="<?= theme("/assets/css/login.css", CONF_VIEW_AUTH); ?>">

<div class="auth-login-container">
    <div class="auth-login-card">
        <!-- Logo -->
        <div class="auth-login-logo">
            <img src="<?= theme("assets/images/logotype.svg", CONF_VIEW_DEFAULT); ?>" alt="Beabá do Dindin">
        </div>

        <!-- Título -->
        <h1 class="auth-login-title">Redefinir Senha</h1>
        <p class="auth-login-subtitle">Digite sua nova senha nos campos abaixo</p>

        <!-- Mensagem Flash -->
        <?php if ($message): ?>
            <div class="auth-login-message">
                <?= $message; ?>
            </div>
        <?php endif; ?>

        <!-- Formulário -->
        <form action="<?= url("/app/reset"); ?>" id="reset-form" class="auth-login-form">
            <?= csrf_input(); ?>
            <input type="hidden" name="email_encoded" value="<?= htmlspecialchars($email_encoded ?? ''); ?>">
            <input type="hidden" name="code" value="<?= htmlspecialchars($code ?? ''); ?>">

            <!-- Campo de Nova Senha -->
            <div class="auth-login-form-group">
                <label for="password" class="auth-login-label">Nova Senha</label>
                <div class="auth-login-input-wrapper">
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="auth-login-input"
                        placeholder="Digite sua nova senha"
                        required
                        autocomplete="new-password">
                    <i class="material-icons auth-login-input-icon">lock</i>
                </div>
            </div>

            <!-- Campo de Confirmar Senha -->
            <div class="auth-login-form-group">
                <label for="password_confirm" class="auth-login-label">Confirmar Senha</label>
                <div class="auth-login-input-wrapper">
                    <input
                        type="password"
                        id="password_confirm"
                        name="password_confirm"
                        class="auth-login-input"
                        placeholder="Confirme sua nova senha"
                        required
                        autocomplete="new-password">
                    <i class="material-icons auth-login-input-icon">lock</i>
                </div>
            </div>

            <!-- Botão Submit -->
            <button type="submit" class="auth-login-submit">Alterar Senha</button>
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