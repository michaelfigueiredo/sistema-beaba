<?php $this->layout("_theme_admin", ["head" => $head]); ?>

<section class="dashboard-section mb-2">
    <div class="section-header d-flex justify-content-between align-items-center">
        <h2 class="section-title">Gestão de Licenças</h2>
        <button id="btnAddLicense" class="btn btn-primary btn-sm">
            <i class="fas fa-plus"></i> Nova Licença
        </button>
    </div>
</section>

<section class="section-table">
    <div class="card shadow-default">
        <div class="card-body table-responsive">
            <table id="licensesTable" class="table table-striped w-100">
                <thead class="bg-primary text-white">
                    <tr>
                        <th>ID</th>
                        <th>Escola</th>
                        <th>Plano</th>
                        <th>Estudantes</th>
                        <th>Criado em</th>
                        <th>Status</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($licenses)): ?>
                        <?php foreach ($licenses as $license): ?>
                            <tr>
                                <td><?= $license->id; ?></td>
                                <td><?= $license->school_name; ?></td>
                                <td>
                                    <span data-toggle="tooltip" data-placement="top" title="Preço: R$ <?= $license->plan_price; ?>">
                                        <?= $license->plan_name; ?>
                                    </span>
                                </td>
                                <td><?= $license->students; ?></td>
                                <td><?= date("d/m/Y", strtotime($license->start_at)); ?></td>
                                <td>
                                    <span class="badge 
                                        <?= $license->status === 'active' ? 'badge-success' : 'badge-danger'; ?>">
                                        <?= $license->status === 'active' ? 'Ativa' : 'Inativa'; ?>
                                    </span>
                                </td>
                                <td class="text-right">
                                    <a class="edit-license cursor-pointer" 
                                       data-id="<?= $license->id; ?>"
                                       data-toggle="tooltip" title="Editar Licença">
                                       <i class="material-icons">edit</i>
                                    </a>
                                    <a class="delete-license cursor-pointer ml-2" 
                                       data-id="<?= $license->id; ?>"
                                       data-name="<?= $license->school_name; ?>"
                                       data-toggle="tooltip" title="Excluir Licença">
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

<!-- Modal para adicionar e editar licenças -->
<div class="modal fade" id="licenseModal" tabindex="-1" aria-labelledby="licenseModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <form id="licenseForm">
        <?= csrf_input(); ?>
        <div class="modal-header bg-primary text-white">
          <h5 class="modal-title" id="licenseModalLabel">Nova Licença</h5>
          <button type="button" class="close text-white" data-dismiss="modal" aria-label="Fechar">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="id" id="license_id">

          <div class="form-group">
            <label for="school_id">Escola</label>
            <select class="form-control" name="school_id" id="school_id" required>
              <option value="">Selecione a escola</option>
              <?php if (!empty($schools)): ?>
                  <?php foreach ($schools as $school): ?>
                      <option value="<?= $school->id; ?>"><?= $school->name; ?></option>
                  <?php endforeach; ?>
              <?php endif; ?>
            </select>
          </div>

          <div class="form-group">
            <label for="plan">Plano</label>
            <?php if (!empty($plans)): ?>
                <select class="form-control" id="plan" name="plan_id" required>
                  <option value="">Selecione o plano</option>
                  <?php foreach ($plans as $plan): ?>
                      <option value="<?= $plan->id; ?>"><?= "{$plan->name} - {$plan->price}"; ?></option>
                  <?php endforeach; ?>
                </select>
            <?php endif; ?>
          </div>

          <div class="form-group">
            <label for="status">Status</label>
            <select class="form-control" id="status" name="status" required>
              <?php if (!empty($status)): ?>
                  <option value="">Selecione o status</option>
                  <?php foreach ($status as $key => $s): ?>
                      <option value="<?= $key; ?>"><?= $s; ?></option>
                  <?php endforeach; ?>
              <?php endif; ?>
            </select>
          </div>

          <div class="form-group">
            <label for="starts_at">Data de Início</label>
            <input type="date" class="form-control" id="start_at" name="start_at" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Salvar</button>
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
        </div>
      </form>
    </div>
  </div>
</div>

