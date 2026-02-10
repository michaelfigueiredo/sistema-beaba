<?php $this->layout("_theme_admin", ["head" => $head]); ?>

<section class="dashboard-section mb-2">
    <div class="section-header d-flex justify-content-between align-items-center">
        <h2 class="section-title">Gestão de Dinâmicas</h2>
        <button id="btnAddDynamic" class="btn btn-primary btn-sm">
            Nova Dinâmica
        </button>
    </div>
</section>

<section class="section-table">
    <div class="card shadow-default">
        <div class="card-body table-responsive">
            <table id="dynamicsTable" class="table table-striped w-100">
                <thead class="bg-primary text-white">
                    <tr>
                        <th>ID</th>
                        <th>Aula</th>
                        <th>Módulo</th>
                        <th>Título</th>
                        <th>Conteúdo</th>
                        <th>Status</th>
                        <th>Criado em</th>
                        <th>Atualizado em</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($dynamics)): ?>
                        <?php foreach ($dynamics as $dynamic): ?>
                            <tr>
                                <td><?= (int)$dynamic->id; ?></td>
                                <td>
                                    <span data-toggle="tooltip"
                                          data-placement="top"
                                          title="<?= htmlspecialchars($dynamic->lesson_title ?? 'Aula ' . $dynamic->lesson_id, ENT_QUOTES, 'UTF-8'); ?>">
                                        #<?= (int)$dynamic->lesson_id; ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if (!empty($dynamic->module_title)): ?>
                                        <small class="text-muted"><?= htmlspecialchars($dynamic->module_title, ENT_QUOTES, 'UTF-8'); ?></small>
                                    <?php else: ?>
                                        <small class="text-muted">-</small>
                                    <?php endif; ?>
                                </td>
                                <td><?= htmlspecialchars($dynamic->title ?? "", ENT_QUOTES, 'UTF-8'); ?></td>
                                <td>
                                    <?php if (!empty($dynamic->content)): ?>
                                        <?= htmlspecialchars(mb_substr(strip_tags($dynamic->content), 0, 60) . (mb_strlen(strip_tags($dynamic->content)) > 60 ? '...' : ''), ENT_QUOTES, 'UTF-8'); ?>
                                    <?php else: ?>
                                        <span class="text-muted">Sem conteúdo</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($dynamic->status === 'active'): ?>
                                        <span class="badge badge-success">Ativo</span>
                                    <?php else: ?>
                                        <span class="badge badge-secondary">Inativo</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= date("d/m/Y H:i", strtotime($dynamic->created_at)); ?></td>
                                <td><?= date("d/m/Y H:i", strtotime($dynamic->updated_at)); ?></td>
                                <td class="section-right">
                                    <a class="edit-dynamic"
                                       data-id="<?= (int)$dynamic->id; ?>"
                                       data-toggle="tooltip"
                                       data-placement="top"
                                       title="Editar Dinâmica">
                                        <i class="material-icons">edit</i>
                                    </a>
                                    <a class="delete-dynamic ml-2"
                                       data-id="<?= (int)$dynamic->id; ?>"
                                       data-title="<?= htmlspecialchars($dynamic->title ?? "", ENT_QUOTES, 'UTF-8'); ?>"
                                       data-toggle="tooltip"
                                       data-placement="top"
                                       title="Excluir Dinâmica">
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
<div class="modal fade" id="dynamicModal" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title">Dinâmica</h5>
        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Fechar">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form id="dynamicForm">
        <?= csrf_input(); ?>
        <div class="modal-body">
            <input type="hidden" name="id" id="dynamic_id">

            <!-- Lesson selector -->
            <?php if (!empty($lessons)): ?>
                <div class="form-group">
                    <label for="lesson_id">Aula</label>
                    <select class="form-control" name="lesson_id" id="lesson_id" required>
                        <option value="">Selecione a aula</option>
                        <?php foreach ($lessons as $lesson): ?>
                            <option value="<?= (int)$lesson->id; ?>">
                                #<?= (int)$lesson->id; ?> — <?= htmlspecialchars($lesson->title ?? "", ENT_QUOTES, 'UTF-8'); ?>
                                <?php if (!empty($lesson->module_title)): ?>
                                    <small>(<?= htmlspecialchars($lesson->module_title, ENT_QUOTES, 'UTF-8'); ?>)</small>
                                <?php endif; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            <?php else: ?>
                <div class="form-group">
                    <label for="lesson_id">Aula #<?= $lesson_id; ?></label>
                    <input type="hidden" class="form-control" name="lesson_id" id="lesson_id" required>
                    <small class="text-muted">Informe o ID da aula à qual a dinâmica pertence.</small>
                </div>
            <?php endif; ?>

            <div class="form-group">
                <label for="title">Título</label>
                <input type="text" class="form-control" name="title" id="title" maxlength="255" placeholder="Ex. Atividade de Fixação" required>
            </div>

            <div class="form-group">
                <label for="content">Conteúdo</label>
                <textarea class="form-control" name="content" id="content" rows="8"></textarea>
            </div>

            <div class="form-group">
                <label for="status">Status</label>
                <select class="form-control" name="status" id="status">
                    <option value="active">Ativo</option>
                    <option value="inactive">Inativo</option>
                </select>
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
