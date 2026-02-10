<?php $this->layout("_theme_admin", ["head" => $head]); ?>

<section class="dashboard-section mb-2">
    <div class="section-header d-flex justify-content-between align-items-center">
        <h2 class="section-title">Gestão de Usuários</h2>
        <button id="btnAddUser" class="btn btn-primary btn-sm">
            Novo Usuário
        </button>
    </div>
</section>

<section class="section-table">
    <div class="card shadow-default">
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-4"></div>
                <div class="col-md-4"></div>
                <div class="col-md-4">
                    <label for="filterRole">Filtrar por Perfil:</label>
                    <select id="filterRole" class="form-control">
                        <option value="">Todos os Perfis</option>
                        <?php foreach(\Source\Models\System\User\ModelUser::getRoles() as $k => $v): ?>
                            <option value="<?= ucfirst($k); ?>"><?= $v; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="table-responsive">
                <table id="usersTable" class="table table-striped w-100">
                <thead class="bg-primary text-white">
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>E-mail</th>
                        <th>Perfil</th>
                        <th>Escola</th><!-- Nome da escola (1:1) -->
                        <th>Último Login</th>
                        <th>Criado em</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($users)): ?>
                        <?php foreach ($users as $user): ?>
                            <tr>
                                <td><?= $user->id; ?></td>
                                <td><?= $user->name; ?></td>
                                <td><?= $user->email; ?></td>
                                <td>
                                    <?php
                                    $badgeClass = 'badge-secondary';
                                    if ($user->role === 'admin') {
                                        $badgeClass = 'badge-danger';
                                    } elseif ($user->role === 'gestor_escola') {
                                        $badgeClass = 'badge-primary';
                                    } elseif ($user->role === 'professor') {
                                        $badgeClass = 'badge-info';
                                    }
                                    ?>
                                    <span class="badge <?= $badgeClass; ?>">
                                        <?= ucfirst($user->role); ?>
                                    </span>
                                </td>
                                <td>
                                    <?php
                                    // Renderização tolerante: usa "school_name" (string) se vier do controlador,
                                    // ou tenta ler de $user->school->name, senão exibe traço.
                                    $schoolLabel = '<span class="text-muted">—</span>';
                                    if (!empty($user->school_name)) {
                                        $schoolLabel = htmlspecialchars($user->school_name);
                                    }

                                    echo $schoolLabel;
                                    ?>
                                </td>
                                <td><?= $user->last_login_at ?? '<span class="text-muted">Nunca</span>'; ?></td>
                                <td><?= date("d/m/Y H:i", strtotime($user->created_at)); ?></td>
                                <td class="section-right">
                                    <a class="edit-user" 
                                        data-id="<?= $user->id; ?>"
                                        data-toggle="tooltip" 
                                        data-placement="top" 
                                        title="Editar Usuário">
                                        <i class="material-icons">edit</i>
                                    </a>
                                    <a class="delete-user ml-2" 
                                        data-id="<?= $user->id; ?>"
                                        data-email="<?= $user->email; ?>"
                                        data-toggle="tooltip" 
                                        data-placement="top" 
                                        title="Excluir Usuário">
                                        <i class="material-icons">delete</i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
            </div>
        </div>
    </div>
</section>

<!-- Modal de Formulário -->
<div class="modal fade" id="userModal" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title">Usuário</h5>
        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Fechar">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form id="userForm">
        <?= csrf_input(); ?>
        <div class="modal-body">
            <input type="hidden" name="id" id="user_id">

            <div class="form-group">
                <label for="name">Nome</label>
                <input type="text" class="form-control" name="name" id="name" placeholder="Ex. João da Silva" maxlength="255" required>
            </div>

            <div class="form-group">
                <label for="email">E-mail</label>
                <input type="email" class="form-control" name="email" id="email" placeholder="Ex. beabadoindin@example.com" maxlength="255" required>
            </div>

            <div class="form-group">
                <label for="role">Perfil</label>
                <select class="form-control" name="role" id="role" required>
                    <?php foreach(\Source\Models\System\User\ModelUser::getRoles() as $k => $v): ?>
                        <option value="<?= $k; ?>"><?= $v; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Seleção de escola (um-para-um) -->
            <div class="form-group">
                <label for="school_id">Escola</label>
                <select class="form-control" name="school_id" id="school_id">
                    <option value="">— Selecione uma escola —</option>
                    <?php if (!empty($schools) && is_array($schools)): ?>
                        <?php foreach ($schools as $school): ?>
                            <option value="<?= $school->id; ?>"><?= htmlspecialchars($school->name); ?></option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>
                <small class="form-text text-muted">
                    Selecione a escola vinculada ao usuário (obrigatório apenas para Gestor de Escola e Responsável).
                </small>
            </div>

            <div class="form-group">
              <div class="row">
                <div class="col-9">
                  <label for="password">Senha (somente para inclusão/alteração)</label>
                  <input type="text" class="form-control" name="password_hash" id="password" placeholder="Ex. Q5r!9m#V2p_7Lz?Bk4@" autocomplete="new-password">
                </div>
                <div class="col-3">
                  <label>&nbsp;</label>
                  <a class="btn btn-primary w-100" id="generatePassword" title="Gerar Senha">Gerar Senha</a>
                </div>
              </div>
            </div>

            <!-- Campos do Aluno (visíveis apenas quando perfil = responsável) -->
            <div id="studentFields" style="display: none;">
                <hr class="my-4">
                <legend class="w-auto px-2">Dados do Aluno</legend>
                <small class="form-text text-muted mb-3">
                    Quando o perfil é <strong>Responsável</strong>, é necessário cadastrar os dados do aluno vinculado.
                </small>

                <div class="form-group">
                    <label for="student_name">Nome do Aluno</label>
                    <input type="text" class="form-control" name="student[name]" id="student_name" placeholder="Ex. João da Silva" maxlength="255">
                </div>

                <div class="form-group">
                    <label for="student_classroom_id">Série/Ano do Aluno</label>
                    <select class="form-control" name="student[classroom_id]" id="student_classroom_id">
                        <option value="">-- Primeiro selecione uma escola --</option>
                    </select>
                    <small class="form-text text-muted">
                        As turmas serão carregadas após selecionar a escola acima.
                    </small>
                </div>
            </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
          <button type="submit" class="btn btn-primary">Salvar</button>
        </div>
      </form>
    </div>
  </div>
</div>
