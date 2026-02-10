<?php $this->layout("_theme_app", ["head" => $head ?? ""]); ?>

<!-- Navbar -->
<?php $this->insert("includes/header", ["student" => $student]); ?>

<!-- Main Container -->
<div class="profile-container">

    <!-- Breadcrumb Navigation -->
    <nav class="profile-breadcrumb">
        <a href="<?= url('/app') ?>">
            <svg class="profile-breadcrumb-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                <polyline points="9 22 9 12 15 12 15 22"></polyline>
            </svg>
            Dashboard
        </a>
        <span class="profile-breadcrumb-separator">/</span>
        <span class="profile-breadcrumb-current">
            Meu Perfil
        </span>
    </nav>
    <!-- Page Header -->
    <div class="profile-page-header">
        <h1 class="profile-page-title">Meu Perfil</h1>
        <p class="profile-page-subtitle">Gerencie suas informações pessoais e acompanhe seu progresso.</p>
    </div>

    <!-- Content Grid -->
    <div class="profile-content-grid">
        <!-- Left Column -->
        <div class="profile-left-column">
            <!-- Student Data Card -->
            <div class="card profile-card">
                <h2 class="profile-card-title">Dados do Estudante</h2>
                <div class="profile-student-info">
                    <div class="profile-student-avatar-wrapper">
                        <img src="avatar.jpg" alt="<?= htmlspecialchars($student->name ?? 'Aluno') ?>" class="profile-student-avatar">
                    </div>
                    <div class="profile-student-details">
                        <div class="profile-label">NOME</div>
                        <div class="profile-value"><?= htmlspecialchars($student->name ?? 'Aluno') ?></div>
                        <div class="profile-label profile-label-spacing">E-MAIL</div>
                        <div class="profile-value"><?= htmlspecialchars($student->email ?? '') ?></div>
                    </div>
                    <button class="profile-edit-icon">✏️</button>
                </div>
            </div>

            <!-- Responsible Data Card -->
            <div class="card profile-card">
                <h2 class="profile-card-title">Dados do Responsável</h2>
                <div class="profile-info-group">
                    <div class="profile-label">NOME</div>
                    <div class="profile-value"><?= htmlspecialchars($guardian->name ?? 'Não informado') ?></div>
                </div>
                <div class="profile-info-group">
                    <div class="profile-label">E-MAIL</div>
                    <div class="profile-value"><?= htmlspecialchars($guardian->email ?? 'Não informado') ?></div>
                </div>
                <div class="profile-info-group">
                    <div class="profile-label">TELEFONE</div>
                    <div class="profile-value"><?= !empty($guardian->whatsapp) ? format_phone($guardian->whatsapp) : 'Não informado' ?></div>
                </div>
                <button class="btn btn-orange btn-block btn-md profile-edit-btn" id="openGuardianModal">EDITAR</button>
            </div>

            <!-- Security Card -->
            <div class="card profile-card">
                <h2 class="profile-card-title">Segurança</h2>
                <div class="profile-security-section">
                    <div class="profile-label profile-label-mb">SENHA</div>
                    <div class="profile-password-display">
                        <span class="profile-password-dots">••••••••</span>
                        <button class="btn btn-primary btn-sm profile-change-password" id="openSecurityModal">ALTERAR SENHA</button>
                    </div>
                    <p class="profile-security-hint">Por segurança, altere sua senha regularmente. Use uma combinação de letras, números e símbolos.</p>
                </div>
            </div>
        </div>

        <!-- Right Column -->
        <div class="profile-right-column">
            <!-- Engagement History Card -->
            <div class="card profile-card">
                <h2 class="profile-card-title">Histórico de Engajamento</h2>

                <div class="profile-stats-grid">
                    <div class="profile-stat-box profile-stat-cyan">
                        <div class="profile-stat-icon">🎓</div>
                        <div class="profile-stat-content">
                            <div class="profile-stat-value"><?= $user_stats->lessons_completed ?></div>
                            <div class="profile-stat-label">Aulas Concluídas</div>
                        </div>
                    </div>

                    <div class="profile-stat-box profile-stat-purple">
                        <div class="profile-stat-icon">📝</div>
                        <div class="profile-stat-content">
                            <div class="profile-stat-value"><?= $user_stats->tests_passed ?></div>
                            <div class="profile-stat-label">Provas Aprovadas</div>
                        </div>
                    </div>

                    <div class="profile-stat-box profile-stat-cyan">
                        <div class="profile-stat-icon">🏦</div>
                        <div class="profile-stat-content">
                            <div class="profile-stat-value">D$ <?= number_format($user_stats->wallet_balance, 2, ',', '.') ?></div>
                            <div class="profile-stat-label">Saldo na Carteira</div>
                        </div>
                    </div>

                    <div class="profile-stat-box profile-stat-purple">
                        <div class="profile-stat-icon">⭐</div>
                        <div class="profile-stat-content">
                            <div class="profile-stat-value"><?= $user_stats->average_score ?>%</div>
                            <div class="profile-stat-label">Média de Pontos</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Activities Card -->
            <div class="card profile-card">
                <h2 class="profile-card-title">Atividades Recentes</h2>

                <div class="profile-logs-wrapper">
                    <?php if (!empty($recent_activities)): ?>
                        <div class="profile-logs-list">
                            <?php foreach ($recent_activities as $activity): ?>
                                <div class="profile-log-item">
                                    <div class="profile-log-type">
                                        <span class="profile-log-icon"><?= $activity->icon ?></span>
                                    </div>
                                    <div class="profile-log-info">
                                        <div class="profile-log-title"><?= htmlspecialchars($activity->title) ?></div>
                                        <div class="profile-log-description"><?= htmlspecialchars($activity->description) ?></div>
                                    </div>
                                    <div class="profile-log-date">
                                        <?php
                                            $date = new DateTime($activity->date);
                                            echo $date->format('d/m/Y H:i');
                                        ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="profile-empty-state">
                            <p>Nenhuma atividade registrada</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Logout Section -->
    <div class="profile-logout-section">
        <span class="profile-logout-text">Deseja encerrar sua sessão?</span>
        <a href="<?= url('/app/sair') ?>" class="btn btn-primary btn-md profile-logout-btn">
            🚪 SAIR DO BEABÁ DO DINDIN
        </a>
    </div>
</div>

<!-- Security Change Password Modal -->
<div class="security-modal-overlay" id="securityModalOverlay">
    <div class="security-modal">
        <div class="security-modal-header">
            <h2 class="security-modal-title">
                <i class="fas fa-lock"></i> Alterar Senha
            </h2>
            <button class="security-modal-close" id="closeSecurityModal">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <form class="security-modal-body" id="changePasswordForm" method="POST" action="<?= url('/app/perfil/alterar-senha') ?>">
            <?= csrf_input() ?>

            <!-- Current Password -->
            <div class="security-form-group">
                <label for="current_password" class="security-form-label">Senha Atual</label>
                <div class="security-input-wrapper">
                    <input
                        type="password"
                        id="current_password"
                        name="current_password"
                        class="security-form-input"
                        placeholder="Digite sua senha atual"
                        required
                    >
                    <button type="button" class="security-toggle-password" data-target="current_password">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
                <small class="security-form-help"></small>
            </div>

            <!-- New Password -->
            <div class="security-form-group">
                <label for="new_password" class="security-form-label">Nova Senha</label>
                <div class="security-input-wrapper">
                    <input
                        type="password"
                        id="new_password"
                        name="new_password"
                        class="security-form-input"
                        placeholder="Digite uma nova senha"
                        required
                    >
                    <button type="button" class="security-toggle-password" data-target="new_password">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
                <small class="security-form-help">Mínimo 8 caracteres, letras, números e símbolos</small>
            </div>

            <!-- Confirm Password -->
            <div class="security-form-group">
                <label for="confirm_password" class="security-form-label">Confirmar Senha</label>
                <div class="security-input-wrapper">
                    <input
                        type="password"
                        id="confirm_password"
                        name="confirm_password"
                        class="security-form-input"
                        placeholder="Confirme a nova senha"
                        required
                    >
                    <button type="button" class="security-toggle-password" data-target="confirm_password">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
                <small class="security-form-help"></small>
            </div>

            <!-- Password Requirements -->
            <div class="security-requirements">
                <p class="security-requirements-title">Requisitos de Segurança:</p>
                <ul class="security-requirements-list">
                    <li id="req-length"><i class="fas fa-circle"></i> Mínimo 8 caracteres</li>
                    <li id="req-uppercase"><i class="fas fa-circle"></i> Pelo menos 1 letra maiúscula</li>
                    <li id="req-lowercase"><i class="fas fa-circle"></i> Pelo menos 1 letra minúscula</li>
                    <li id="req-number"><i class="fas fa-circle"></i> Pelo menos 1 número</li>
                    <li id="req-special"><i class="fas fa-circle"></i> Pelo menos 1 caractere especial (!@#$%^&*)</li>
                </ul>
            </div>

            <!-- Modal Footer -->
            <div class="security-modal-footer">
                <button type="button" class="btn btn-secondary btn-lg" id="cancelSecurityModal">
                    Cancelar
                </button>
                <button type="submit" class="btn btn-primary btn-lg">
                    <i class="fas fa-check"></i> Alterar Senha
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Guardian Edit Modal -->
<div class="guardian-modal-overlay" id="guardianModalOverlay">
    <div class="guardian-modal">
        <div class="guardian-modal-header">
            <h2 class="guardian-modal-title">
                <i class="fas fa-user-edit"></i> Editar Dados do Responsável
            </h2>
            <button class="guardian-modal-close" id="closeGuardianModal">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <form class="guardian-modal-body" id="guardianForm" method="POST" action="<?= url('/app/perfil/atualizar-responsavel') ?>">
            <?= csrf_input() ?>

            <!-- Email hidden (não será editado) -->
            <input type="hidden" name="email" id="guardianEmailHidden" value="<?= htmlspecialchars($guardian->email ?? '') ?>">

            <!-- Guardian Name -->
            <div class="guardian-form-group">
                <label for="guardian_name" class="guardian-form-label">Nome Completo</label>
                <input
                    type="text"
                    id="guardian_name"
                    name="name"
                    class="guardian-form-input"
                    placeholder="Digite o nome completo"
                    value="<?= htmlspecialchars($guardian->name ?? '') ?>"
                    required
                >
                <small class="guardian-form-help"></small>
            </div>

            <!-- Guardian Email (Read-only) -->
            <div class="guardian-form-group">
                <label for="guardian_email" class="guardian-form-label">E-mail</label>
                <input
                    type="email"
                    id="guardian_email"
                    name="email"
                    class="guardian-form-input"
                    placeholder="Digite o e-mail"
                    value="<?= htmlspecialchars($guardian->email ?? '') ?>"
                    disabled
                >
                <small class="guardian-form-help">Campo bloqueado. Contate o suporte para alterar o e-mail.</small>
            </div>

            <!-- Guardian Phone -->
            <div class="guardian-form-group">
                <label for="guardian_phone" class="guardian-form-label">Telefone/WhatsApp</label>
                <input
                    type="tel"
                    id="guardian_phone"
                    name="phone"
                    class="guardian-form-input"
                    placeholder="(11) 98765-4321"
                    value="<?= htmlspecialchars($guardian->whatsapp ?? '') ?>"
                >
                <small class="guardian-form-help">Formato: (11) 98765-4321</small>
            </div>

            <!-- Modal Footer -->
            <div class="guardian-modal-footer">
                <button type="button" class="btn btn-secondary btn-lg" id="cancelGuardianModal">
                    Cancelar
                </button>
                <button type="submit" class="btn btn-primary btn-lg">
                    <i class="fas fa-check"></i> Salvar Alterações
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Footer -->
<?php $this->insert("includes/footer"); ?>
