<?php $this->layout("_theme_admin", ["head" => $head]); ?>

<section class="dashboard-section mb-2">
    <div class="section-header d-flex justify-content-between align-items-center">
        <h2 class="section-title">Meu Perfil</h2>
    </div>
</section>

<div class="row">
    <!-- Coluna da Foto de Perfil -->
    <div class="col-md-4">
        <section class="section-profile-photo">
            <div class="card shadow-default">
                <div class="card-body-profile text-center">
                    <h5 class="card-title mb-4">Foto de Perfil</h5>

                    <div class="profile-content">
                        <div class="profile-photo-container mb-3">
                        <?php
                        $photoUrl = !empty($user->photo)
                            ? image($user->photo, 300)
                            : theme("assets/images/user.svg", CONF_VIEW_DEFAULT);
                        ?>
                        <img id="profilePhoto" src="<?= $photoUrl; ?>" alt="Foto de perfil" class="profile-photo">
                    </div>

                    <form id="photoForm" enctype="multipart/form-data">
                        <?= csrf_input(); ?>
                        <div class="form-group">
                            <label for="photo" class="btn btn-primary">
                                <span class="material-icons">photo_camera</span>
                                Escolher Foto
                            </label>
                            <input type="file" class="d-none" name="photo" id="photo" accept="image/jpeg,image/jpg,image/png,image/gif,image/webp">
                        </div>
                    </form>

                    <?php if (!empty($user->photo)): ?>
                    <button id="btnRemovePhoto" class="btn btn-danger mt-2">
                        <span class="material-icons">delete</span>
                        Remover Foto
                    </button>
                    <?php endif; ?>

                        <small class="text-muted d-block mt-3">
                            Formatos permitidos: JPG, PNG, GIF, WEBP<br>
                            Tamanho máximo: 5MB
                        </small>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <!-- Coluna dos Formulários -->
    <div class="col-md-8">
        <!-- Informações Básicas -->
        <section class="section-profile-info mb-3">
            <div class="card shadow-default">
                <div class="card-body-profile">
                    <h5 class="card-title mb-4">Informações Básicas</h5>

                    <div class="card-content">
                        <form id="nameForm">
                            <?= csrf_input(); ?>
                            <div class="form-group">
                                <label for="name">Nome Completo</label>
                                <input type="text" class="form-control" name="name" id="name" value="<?= $user->name; ?>" placeholder="Digite seu nome completo" maxlength="255" required>
                            </div>
    
                            <div class="form-group">
                                <label for="email">E-mail</label>
                                <input type="email" class="form-control" id="email" value="<?= $user->email; ?>" disabled>
                                <small class="text-muted">O e-mail não pode ser alterado</small>
                            </div>
    
                            <div class="form-group">
                                <label for="role">Perfil</label>
                                <input type="text" class="form-control" id="role" value="<?= ucfirst($user->role); ?>" disabled>
                                <small class="text-muted">O perfil não pode ser alterado</small>
                            </div>
    
                            <button type="submit" class="btn btn-primary">
                                <span class="material-icons">save</span>
                                Salvar Nome
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </section>

        <!-- Alterar Senha -->
        <section class="section-profile-password">
            <div class="card shadow-default">
                <div class="card-body-profile">
                    <h5 class="card-title mb-4">Alterar Senha</h5>

                    <div class="card-content">
                        <form id="passwordForm">
                        <?= csrf_input(); ?>
                        <div class="form-group">
                            <label for="password_current">Senha Atual</label>
                            <input type="password" class="form-control" name="password_current" id="password_current" placeholder="Digite sua senha atual" required>
                        </div>

                        <div class="form-group">
                            <label for="password_new">Nova Senha</label>
                            <input type="password" class="form-control" name="password_new" id="password_new" placeholder="Digite a nova senha" required>
                            <small class="text-muted">
                                A senha deve ter entre <?= CONF_PASSWD_MIN_LEN; ?> e <?= CONF_PASSWD_MAX_LEN; ?> caracteres
                            </small>
                        </div>

                        <div class="form-group">
                            <label for="password_confirm">Confirmar Nova Senha</label>
                            <input type="password" class="form-control" name="password_confirm" id="password_confirm" placeholder="Confirme a nova senha" required>
                        </div>

                        <div class="alert alert-info">
                            <span class="material-icons">info</span>
                            Após alterar sua senha, você receberá um e-mail de confirmação com a nova senha.
                        </div>

                            <button type="submit" class="btn btn-primary">
                                <span class="material-icons">lock</span>
                                Alterar Senha
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>

<style>
/* Estilos do Perfil */
.card-title {
    font-size: 1.25rem;
    font-weight: 600;
    color: #111827;
    display: block;
    margin-bottom: 1.5rem !important;
    padding-bottom: 0.75rem;
    border-bottom: 2px solid #e5e7eb;
}

.profile-content,
.card-content {
    display: block;
    margin-top: 1rem;
}

.profile-photo-container {
    width: 200px;
    height: 200px;
    margin: 1.5rem auto 1rem;
    border-radius: 50%;
    overflow: hidden;
    border: 4px solid #e5e7eb;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    display: block;
}

.profile-photo {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.btn .material-icons {
    font-size: 18px;
    vertical-align: middle;
    margin-right: 4px;
}

.alert {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-top: 1rem;
}

.alert .material-icons {
    font-size: 20px;
}

.card {
    margin-bottom: 20px;
}

.form-group {
    margin-bottom: 1.25rem;
}

.form-group label {
    font-weight: 600;
    color: #374151;
    margin-bottom: 8px;
    display: block;
}

.shadow-default {
    box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
}

/* Garantir que botões fiquem em linha própria */
button[type="submit"] {
    margin-top: 1rem;
}

/* Espaçamento adicional para textos informativos */
small.text-muted {
    margin-top: 1rem;
}
</style>

<script src="<?= theme("/assets/js/profile.js", CONF_VIEW_APP); ?>"></script>
