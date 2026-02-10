<?php $this->layout("_theme_company", ["head" => $head]); ?>

<section class="dashboard-section mb-2">
    <div class="section-header d-flex justify-content-between align-items-center">
        <h2 class="section-title">Gestão de Responsáveis / Alunos</h2>
        <button id="btnAddStudent" class="btn btn-primary btn-sm">
            Novo Aluno
        </button>
    </div>
</section>

<div class="line"></div>

<section class="section-table">
    <div class="card shadow-default">
        <div class="card-body table-responsive">
            <table id="studentsTable" class="table table-striped w-100">
                <thead class="bg-primary text-white">
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>Turma</th>
                        <th>Progresso</th>
                        <th>Criado em</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($students)): ?>
                        <?php foreach ($students as $student): ?>
                            <?php
                                // Ensure progress is an integer between 0 and 100
                                $progress = isset($student->progress) ? (int)$student->progress : 0;
                                $progress = max(0, min(100, $progress));
                            ?>
                            <tr>
                                <td><?= $student->id; ?></td>
                                <td><?= $student->name; ?></td>
                                <td>
                                    <select class="form-control classroom_student_id" name="classroom_student_id" data-student_id="<?= $student->id; ?>" required>
                                        <?php if(!empty($classrooms)): ?>
                                            <?php foreach ($classrooms as $classroom): ?>
                                                <?php if($classroom->id == $student->classroom_id): ?>
                                                    <option value="<?= $classroom->id; ?>" selected><?= $classroom->name; ?></option>
                                                <?php else: ?>
                                                    <option value="<?= $classroom->id; ?>"><?= $classroom->name; ?></option>
                                                <?php endif; ?>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </select>
                                </td>
                                <td style="min-width:140px;">
                                    <!-- Student progress bar (Bootstrap/AdminLTE) -->
                                    <div class="d-flex align-items-center">
                                        <div class="progress progress-sm flex-grow-1" style="height:10px;">
                                            <div class="progress-bar bg-success"
                                                role="progressbar"
                                                style="width: <?= $progress; ?>%;"
                                                aria-valuenow="<?= $progress; ?>"
                                                aria-valuemin="0"
                                                aria-valuemax="100"
                                                title="<?= $progress; ?>%">
                                            </div>
                                        </div>
                                        <small class="ml-2 text-muted" style="min-width: 38px; text-align:right;">
                                            <?= $progress; ?>%
                                        </small>
                                    </div>
                                </td>
                                <td><?= date("d/m/Y H:i", strtotime($student->created_at)); ?></td>
                                <td class="section-right">
                                    <a class="view-student white"
                                       href="<?= url("/painel/alunos/" . $student->id); ?>"
                                       data-id="<?= $student->id; ?>"
                                       data-toggle="tooltip"
                                       data-placement="top"
                                       title="Visualizar Aluno">
                                        <i class="material-icons">visibility</i>
                                    </a>
                                    <a class="edit-student ml-2"
                                       data-id="<?= $student->id; ?>"
                                       data-toggle="tooltip"
                                       data-placement="top"
                                       title="Editar Aluno">
                                        <i class="material-icons">edit</i>
                                    </a>
                                    <a class="delete-student ml-2"
                                       data-id="<?= $student->id; ?>"
                                       data-name="<?= htmlspecialchars($student->name, ENT_QUOTES, 'UTF-8'); ?>"
                                       data-toggle="tooltip"
                                       data-placement="top"
                                       title="Excluir Aluno">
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
<div class="modal fade" id="studentModal" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title">Aluno</h5>
        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Fechar">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form id="studentForm" method="POST" enctype="multipart/form-data">
        <?= csrf_input(); ?>
        <div class="modal-body">
            <input type="hidden" name="id" id="student_id">

            <!-- Name -->
            <div class="form-group">
                <label for="student_name">Nome do Aluno</label>
                <input type="text" class="form-control" name="name" id="student_name" placeholder="Ex. João da Silva" maxlength="255" required>
            </div>

            <!-- Grade/Year -->
            <div class="form-group">
                <label for="classroom_id">Série/Ano</label>
                <?php if(!empty($classrooms)): ?>
                    <select class="form-control" name="classroom_id" id="classroom_id" required>
                        <option value="">-- Selecione a série --</option>
                        <?php foreach($classrooms as $classroom): ?>
                            <option value="<?= $classroom->id; ?>"><?= $classroom->name; ?></option>
                        <?php endforeach; ?>
                    </select>
                <?php endif; ?>
            </div>

            <!-- Avatar -->
            <div class="form-group">
                <label for="student_avatar">Avatar (Selecione uma imagem)</label>
                <input type="file" class="form-control" name="avatar" id="student_avatar" accept="image/*">
                <small class="form-text text-muted">
                    Opcional. Se vazio, manteremos sem avatar. Limite de 2MB.
                </small>
            </div>

            <!-- Guardian Info -->
            <legend class="w-auto px-2 mt-5">Responsável</legend>

            <div class="form-group">
                <label for="guardian_name">Nome do Responsável</label>
                <input type="text" class="form-control" name="guardian[name]" id="guardian_name" placeholder="Ex. Maria da Silva" maxlength="255" required>
            </div>

            <div class="form-group">
                <label for="guardian_email">E-mail do Responsável</label>
                <input type="email" class="form-control" name="guardian[email]" id="guardian_email" placeholder="Ex. maria@email.com" maxlength="255" required>
            </div>

            <div class="form-group">
                <label for="guardian_whatsapp">WhatsApp do Responsável</label>
                <input type="text" class="form-control" name="guardian[whatsapp]" id="guardian_whatsapp" placeholder="Ex. (11) 91234-5678" maxlength="32">
            </div>
        </div>
        <div class="modal-footer d-flex justify-content-between align-items-center">
          <small class="text-muted" id="student_updated_at"></small>
          <div>
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
            <button type="submit" class="btn btn-primary">Salvar</button>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>
