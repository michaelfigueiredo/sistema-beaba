<?php $this->layout("_theme_admin", ["head" => $head]); ?>

<section class="dashboard-section mb-2">
    <div class="section-header d-flex justify-content-between align-items-center">
        <h2 class="section-title">Gestão de Escolas</h2>
        <button id="btnAddSchool" class="btn btn-primary btn-sm">
            <i class="fas fa-plus" data-toggle="tooltip" title="Adicionar nova escola"></i> Nova Escola
        </button>
    </div>
</section>

<section class="section-table">
    <div class="card shadow-default">
        <div class="card-body table-responsive">
            <table id="schoolsTable" class="table table-striped w-100">
                <thead class="bg-primary text-white">
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>Criado em</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($schools)): ?>
                        <?php foreach ($schools as $school): ?>
                            <tr>
                                <td><?= $school->id; ?></td>
                                <td><?= $school->name; ?></td>
                                <td><?= date("d/m/Y H:i", strtotime($school->created_at)); ?></td>
                                <td class="section-right">
                                    <a class="edit-school" 
                                       data-id="<?= $school->id; ?>"
                                       data-name="<?= $school->name; ?>"
                                       data-toggle="tooltip" title="Editar Escola">
                                       <i class="material-icons">edit</i>
                                    </a>
                                    <a class="delete-school ml-2" 
                                       data-id="<?= $school->id; ?>"
                                       data-name="<?= $school->name; ?>"
                                       data-toggle="tooltip" title="Excluir Escola">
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

<!-- Modal Escola -->
<div class="modal fade" id="schoolModal" tabindex="-1" aria-labelledby="schoolModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <form id="schoolForm">
                <?= csrf_input(); ?>
                <input type="hidden" name="id" id="school_id">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="schoolModalLabel">Nova Escola</h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span>&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id" id=
                    "schoolId">
                    <div class="form-group">
                        <label for="schoolName">Nome da Escola</label>
                        <input type="text" class="form-control" id="schoolName" name="name" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Salvar</button>
                </div>
            </form>
        </div>
    </div>
</div>
