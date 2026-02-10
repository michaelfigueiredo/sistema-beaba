<?php $this->layout("_theme_admin", ["head" => $head]); ?>

<section class="dashboard-section mb-2">
    <div class="section-header d-flex justify-content-between align-items-center">
        <h2 class="section-title">Gestão de Planos</h2>
        <button id="btnAddPlan" class="btn btn-primary btn-sm" data-toggle="tooltip" title="Novo Plano">
            Novo Plano
        </button>
    </div>
</section>

<section class="section-table">
    <div class="card shadow-default">
        <div class="card-body table-responsive">
            <!-- Tabela de planos (compatível com DataTables) -->
            <table id="plansTable" class="table table-striped w-100">
                <thead class="bg-primary text-white">
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>Preço</th>
                        <th>Estudantes</th>
                        <th>Status</th>
                        <th class="text-right">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($plans)): ?>
                        <?php foreach ($plans as $plan): ?>
                            <tr>
                                <td><?= htmlspecialchars($plan->id); ?></td>
                                <td><?= htmlspecialchars($plan->name); ?></td>
                                <td>
                                    <?php 
                                        $price = isset($plan->price) ? (float)$plan->price : 0;
                                        echo "R$ " . number_format($price, 2, ",", ".");
                                    ?>
                                </td>
                                <td><?= $plan->students; ?></td>
                                <td><?= $plan->status; ?></td>
                                <td class="text-right">
                                    <a class="edit-plan cursor-pointer" 
                                       data-id="<?= (int)$plan->id; ?>"
                                       data-toggle="tooltip" title="Editar Plano">
                                       <i class="material-icons">edit</i>
                                    </a>
                                    <a class="delete-plan cursor-pointer ml-2" 
                                       data-id="<?= (int)$plan->id; ?>"
                                       data-name="<?= htmlspecialchars($plan->name); ?>"
                                       data-toggle="tooltip" title="Excluir Plano">
                                       <i class="material-icons">delete</i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4">Nenhum plano cadastrado.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>

<!-- Modal para adicionar e editar planos -->
<div class="modal fade" id="planModal" tabindex="-1" aria-labelledby="planModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <!-- Observação: formulário pensado para envio via AJAX -->
      <form id="planForm" autocomplete="off">
        <?= csrf_input(); ?>
        <input type="hidden" name="id" id="plan_id">

        <div class="modal-header bg-primary text-white">
          <h5 class="modal-title" id="planModalLabel">Novo Plano</h5>
          <button type="button" class="close text-white" data-dismiss="modal" aria-label="Fechar">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>

        <div class="modal-body">
          <!-- Campo oculto: ID (usado em edição) -->
          <input type="hidden" name="id" id="plan_id">

          <!-- CSRF oculto (helper padrão do projeto) -->
          <?= csrf_input(); ?>

          <!-- Nome do plano -->
          <div class="form-group">
            <label for="name">Nome do Plano</label>
            <input type="text" class="form-control" id="name" name="name" 
                   placeholder="Ex.: Plano Básico" required maxlength="100">
          </div>

          <!-- Preço do plano -->
          <div class="form-group">
            <label for="price">Preço</label>
            <div class="input-group">
                <div class="input-group-prepend">
                    <span class="input-group-text">R$</span>
                </div>
                <input type="text" class="form-control mask-money" id="price" name="price" 
                       inputmode="decimal" placeholder="0,00" required>
            </div>
            <!-- Dica: aceita 1.234,56 ou 1234.56; normalização no backend -->
          </div>

          <!-- Estudantes do plano -->
          <div class="form-group">
            <label for="students">Estudantes</label>
            <input type="number" class="form-control" id="students" name="students" 
                   placeholder="0" min="0" required>
          </div>

          <!-- Status do plano -->
          <div class="form-group">
            <label for="status">Status</label>
            <select class="form-control" id="status" name="status" required>
              <?php foreach ($status_list as $key => $status): ?>
                <option value="<?= $key; ?>"><?= $status; ?></option>
              <?php endforeach; ?>
            </select>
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
