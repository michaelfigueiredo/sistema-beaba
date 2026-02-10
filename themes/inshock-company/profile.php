<?php $this->layout("_theme_company", ["head" => $head]); ?>

<section class="content-header">
    <div class="container-fluid">
        <h1>👤 Perfil do Administrador</h1>
    </div>
</section>

<section class="content">
    <div class="container-fluid">

        <!-- Informações da Escola -->
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-primary">
                        <h3 class="card-title">🏫 Informações da Escola</h3>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-sm-4">
                                <strong>Nome da Escola:</strong>
                            </div>
                            <div class="col-sm-8">
                                <p><?= htmlspecialchars($school->name ?? 'N/A'); ?></p>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-sm-4">
                                <strong>CNPJ:</strong>
                            </div>
                            <div class="col-sm-8">
                                <p><?= htmlspecialchars($school->cnpj ?? 'N/A'); ?></p>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-sm-4">
                                <strong>Telefone:</strong>
                            </div>
                            <div class="col-sm-8">
                                <p><?= htmlspecialchars($school->phone ?? 'N/A'); ?></p>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm-4">
                                <strong>Email:</strong>
                            </div>
                            <div class="col-sm-8">
                                <p><?= htmlspecialchars($school->email ?? 'N/A'); ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Informações do Usuário (Somente Leitura) -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-success">
                        <h3 class="card-title">👨‍💼 Informações do Usuário</h3>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-sm-4">
                                <strong>Função:</strong>
                            </div>
                            <div class="col-sm-8">
                                <p>
                                    <?php if ($user->role === 'admin'): ?>
                                        <span class="badge badge-danger">Administrador</span>
                                    <?php elseif ($user->role === 'gestor_escola'): ?>
                                        <span class="badge badge-primary">Gerente da Escola</span>
                                    <?php else: ?>
                                        <span class="badge badge-secondary"><?= htmlspecialchars($user->role); ?></span>
                                    <?php endif; ?>
                                </p>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-sm-4">
                                <strong>Criado em:</strong>
                            </div>
                            <div class="col-sm-8">
                                <p><?= date('d/m/Y H:i', strtotime($user->created_at ?? date('Y-m-d H:i:s'))); ?></p>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm-4">
                                <strong>Status:</strong>
                            </div>
                            <div class="col-sm-8">
                                <p>
                                    <span class="badge badge-success">✓ Ativo</span>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Formulário de Edição -->
        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header bg-info">
                        <h3 class="card-title">✏️ Editar Perfil</h3>
                    </div>
                    <form method="POST" action="<?= url("/painel/perfil/atualizar"); ?>" class="card-body">
                        <?= csrf_input() ?>

                        <!-- Nome -->
                        <div class="form-group mb-3">
                            <label for="name" class="form-label"><strong>Nome Completo</strong></label>
                            <input
                                type="text"
                                id="name"
                                name="name"
                                class="form-control"
                                value="<?= htmlspecialchars($user->name ?? ''); ?>"
                                required
                            >
                        </div>

                        <!-- Email -->
                        <div class="form-group mb-3">
                            <label for="email" class="form-label"><strong>Email</strong></label>
                            <input
                                type="email"
                                id="email"
                                name="email"
                                class="form-control"
                                value="<?= htmlspecialchars($user->email ?? ''); ?>"
                                required
                            >
                        </div>

                        <!-- Senha -->
                        <div class="form-group mb-3">
                            <label for="password" class="form-label"><strong>Nova Senha (deixe em branco para manter a atual)</strong></label>
                            <input
                                type="password"
                                id="password"
                                name="password"
                                class="form-control"
                                placeholder="Mínimo 8 caracteres"
                            >
                            <small class="form-text text-muted">Se preenchido, deve ter no mínimo 8 caracteres</small>
                        </div>

                        <!-- Botões -->
                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary">
                                <i class="material-icons" style="vertical-align: middle; font-size: 18px;">save</i>
                                Salvar Alterações
                            </button>
                            <a href="<?= url("/painel"); ?>" class="btn btn-secondary">
                                <i class="material-icons" style="vertical-align: middle; font-size: 18px;">close</i>
                                Cancelar
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
</section>

<?php $this->start("scripts"); ?>
<?php $this->stop(); ?>
