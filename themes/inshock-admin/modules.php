<?php $this->layout("_theme_admin", ["head" => $head]); ?>

<section class="dashboard-section mb-2">
    <div class="section-header d-flex justify-content-between align-items-center">
        <h2 class="section-title">Gestão de Módulos</h2>
        <button id="btnAddModule" class="btn btn-primary btn-sm">
            Novo Módulo
        </button>
    </div>
</section>

<section class="section-table">
    <div class="card shadow-default">
        <div class="card-body table-responsive">
            <table id="modulesTable" class="table table-striped w-100">
                <thead class="bg-primary text-white">
                    <tr>
                        <th>ID</th>
                        <th>Ordenação</th>
                        <th>Título</th>
                        <th>Recompensa</th>
                        <th>Criado em</th>
                        <th>Atualizado em</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($modules)): ?>
                        <?php foreach ($modules as $module): ?>
                            <tr>
                                <td><?= $module->id; ?></td>
                                <td><?= $module->ordination ?? "N/A"; ?></td>
                                <td><?= $module->title; ?></td>
                                <td><?= $module->reward; ?></td>
                                <td><?= date("d/m/Y H:i", strtotime($module->created_at)); ?></td>
                                <td><?= date("d/m/Y H:i", strtotime($module->updated_at)); ?></td>
                                <td class="section-right">
                                    <a class="edit-module" 
                                        data-id="<?= $module->id; ?>"
                                        data-toggle="tooltip" 
                                        data-placement="top" 
                                        title="Editar Módulo">
                                        <i class="material-icons">edit</i>
                                    </a>
                                    <a class="delete-module ml-2" 
                                        data-id="<?= $module->id; ?>"
                                        data-title="<?= htmlspecialchars($module->title); ?>"
                                        data-toggle="tooltip" 
                                        data-placement="top" 
                                        title="Excluir Módulo">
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
<div class="modal fade" id="moduleModal" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title">Módulo</h5>
        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Fechar">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form id="moduleForm">
        <?= csrf_input(); ?>
        <div class="modal-body">
            <input type="hidden" name="id" id="module_id">

            <div class="form-group">
                <label for="title">Título</label>
                <input type="text" class="form-control" name="title" id="title" placeholder="Ex. Matemática Básica" maxlength="255" required>
            </div>

            <div class="form-group">
                <label for="ordination">Ordenação</label>
                <input type="number" class="form-control" name="ordination" id="ordination" placeholder="Ex. 1,2,3..." required>
            </div>

            <div class="form-group">
                <label for="reward">Recompensa</label>
                <input type="number" class="form-control" name="reward" id="reward" placeholder="Ex. 600" required>
            </div>

            <div class="form-group">
                <label for="bncc_objectives">Objetivos BNCC</label>
                <textarea class="form-control" name="bncc_objectives" id="bncc_objectives" rows="4" placeholder="Descreva os objetivos do módulo (opcional)"></textarea>
                <p class="text-muted mt-1">* Separados por barras ( / )</p>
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
