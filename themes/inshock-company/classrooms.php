<?php $this->layout("_theme_company", ["head" => $head]); ?>

<section class="dashboard-section mb-2">
    <div class="section-header d-flex justify-content-between align-items-center">
        <h2 class="section-title">Gestão de Turmas</h2>
        <button id="btnAddClassroom" class="btn btn-primary btn-sm">
            Nova Turma
        </button>
    </div>
</section>

<div class="line"></div>

<section class="section-table">
    <div class="card shadow-default">
        <div class="card-body table-responsive">
            <table id="classroomsTable" class="table table-striped w-100">
                <thead class="bg-primary text-white">
                    <tr>
                        <th>ID</th>
                        <th>Nome da Turma</th>
                        <th>Série/Ano</th>
                        <th>Total de alunos</th>
                        <th>Criado em</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($classrooms)): ?>
                        <?php foreach ($classrooms as $classroom): ?>
                            <tr>
                                <td><?= $classroom->id; ?></td>
                                <td><?= $classroom->name; ?></td>
                                <td><?= $classroom->grade_year; ?></td>
                                <td><?= $classroom->students; ?></td>
                                <td><?= date("d/m/Y H:i", strtotime($classroom->created_at)); ?></td>
                                <td class="section-right">
                                    <a class="view-classroom white"
                                       href="<?= url("/painel/turmas/" . $classroom->id); ?>"
                                       data-id="<?= $classroom->id; ?>"
                                       data-toggle="tooltip"
                                       data-placement="top"
                                       title="Visualizar Turma">
                                        <i class="material-icons">visibility</i>
                                    </a>
                                    <a class="edit-classroom ml-2"
                                       data-id="<?= $classroom->id; ?>"
                                       data-toggle="tooltip"
                                       data-placement="top"
                                       title="Editar Turma">
                                        <i class="material-icons">edit</i>
                                    </a>
                                    <a class="delete-classroom ml-2"
                                       data-id="<?= $classroom->id; ?>"
                                       data-name="<?= $classroom->name; ?>"
                                       data-toggle="tooltip"
                                       data-placement="top"
                                       title="Excluir Turma">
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
<div class="modal fade" id="classroomModal" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title">Turma</h5>
        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Fechar">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form id="classroomForm">
        <?= csrf_input(); ?>
        <div class="modal-body">
            <input type="hidden" name="id" id="classroom_id">
            
            <div class="form-group">
                <label for="classroom_name">Nome da Turma</label>
                <input type="text" class="form-control" name="name" id="classroom_name" placeholder="Ex. 5º A" maxlength="255" required>
            </div>

            <div class="form-group">
                <label for="grade_year">Série/Ano</label>
                <input type="text" class="form-control" name="grade_year" id="grade_year" placeholder="Ex. 5º Ano" maxlength="20" required>
            </div>
        </div>
        <div class="modal-footer d-flex justify-content-between align-items-center">
          <small class="text-muted" id="classroom_updated_at"></small>
          <div>
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
            <button type="submit" class="btn btn-primary">Salvar</button>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>

