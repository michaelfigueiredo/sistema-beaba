<?php $this->layout("_theme_company", ["head" => $head]); ?>

<section class="dashboard-section mb-2">
    <div class="section-header d-flex justify-content-between align-items-center">
        <h2 class="section-title">Gestão de Professores</h2>
        <button id="btnAddTeacher" class="btn btn-primary btn-sm">
            Novo Professor
        </button>
    </div>
</section>

<div class="line"></div>

<section class="section-table">
    <div class="card shadow-default">
        <div class="card-body table-responsive">
            <table id="teachersTable" class="table table-striped w-100">
                <thead class="bg-primary text-white">
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>E-mail</th>
                        <th>Telefone</th>
                        <th>Especialização</th>
                        <th>Criado em</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($teachers)): ?>
                        <?php foreach ($teachers as $teacher): ?>
                            <tr>
                                <td><?= $teacher->id; ?></td>
                                <td><?= $teacher->name; ?></td>
                                <td><?= $teacher->email; ?></td>
                                <td><?= $teacher->phone ?? '-'; ?></td>
                                <td><?= $teacher->specialization ?? '-'; ?></td>
                                <td><?= date("d/m/Y H:i", strtotime($teacher->created_at)); ?></td>
                                <td class="section-right">
                                    <a class="edit-teacher ml-2"
                                       data-id="<?= $teacher->id; ?>"
                                       data-toggle="tooltip"
                                       data-placement="top"
                                       title="Editar Professor">
                                        <i class="material-icons">edit</i>
                                    </a>
                                    <a class="delete-teacher ml-2"
                                       data-id="<?= $teacher->id; ?>"
                                       data-name="<?= $teacher->name; ?>"
                                       data-toggle="tooltip"
                                       data-placement="top"
                                       title="Excluir Professor">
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
</section>

<!-- Modal de Formulário -->
<div class="modal fade" id="teacherModal" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title">Professor</h5>
        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Fechar">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form id="teacherForm">
        <?= csrf_input(); ?>
        <div class="modal-body">
            <input type="hidden" name="id" id="teacher_id">
            <input type="hidden" name="school_id" value="<?= $user->school_id ?? 0; ?>">

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="teacher_name">Nome Completo*</label>
                        <input type="text" class="form-control" name="name" id="teacher_name" placeholder="Nome do professor" maxlength="255" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="teacher_email">E-mail*</label>
                        <input type="email" class="form-control" name="email" id="teacher_email" placeholder="email@exemplo.com" maxlength="255" required>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="teacher_phone">Telefone</label>
                        <input type="text" class="form-control" name="phone" id="teacher_phone" placeholder="(00) 00000-0000" maxlength="32">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="teacher_specialization">Especialização</label>
                        <input type="text" class="form-control" name="specialization" id="teacher_specialization" placeholder="Ex: Matemática, Língua Portuguesa" maxlength="255">
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label for="teacher_bio">Biografia/Descrição</label>
                <textarea class="form-control" name="bio" id="teacher_bio" rows="3" placeholder="Breve descrição do professor"></textarea>
            </div>

            <!-- Campo senha apenas para criação -->
            <div id="passwordFieldGroup" class="form-group" style="display:none;">
                <label for="teacher_password">Senha de Acesso*</label>
                <div class="input-group">
                    <input type="text" class="form-control" name="password_hash" id="teacher_password" placeholder="Senha gerada automaticamente" readonly>
                    <div class="input-group-append">
                        <a class="btn btn-primary w-100" id="generatePassword" title="Gerar Senha">Gerar Senha</a>
                    </div>
                </div>
                <small class="form-text text-muted">Esta senha será enviada por e-mail ao professor.</small>
            </div>
        </div>
        <div class="modal-footer d-flex justify-content-between align-items-center">
          <small class="text-muted" id="teacher_updated_at"></small>
          <div>
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
            <button type="submit" class="btn btn-primary">Salvar</button>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>
