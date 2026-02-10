<?php $this->layout("_theme_company", ["head" => $head]); ?>

<section class="dashboard-section mb-2">
    <div class="section-header d-flex justify-content-between align-items-center">
        <h2 class="section-title">Gestão de Comunicados</h2>
        <button id="btnAddNews" class="btn btn-primary btn-sm">
            Novo Comunicado
        </button>
    </div>
</section>

<div class="line"></div>

<section class="section-table">
    <div class="card shadow-default">
        <div class="card-body table-responsive">
            <table id="newsTable" class="table table-striped w-100">
                <thead class="bg-primary text-white">
                    <tr>
                        <th>ID</th>
                        <th>Título</th>
                        <th>Público</th>
                        <th>Período</th>
                        <th>Status</th>
                        <th>Criado em</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($news)): ?>
                        <?php foreach ($news as $item): ?>
                            <tr>
                                <td><?= $item->id; ?></td>
                                <td><?= $item->title; ?></td>
                                <td><?= $item->audience_label; ?></td>
                                <td>
                                    <?php if (!empty($item->starts_at) || !empty($item->ends_at)): ?>
                                        <?= !empty($item->starts_at) ? date("d/m/Y", strtotime($item->starts_at)) : "Sem início"; ?>
                                        à
                                        <?= !empty($item->ends_at) ? date("d/m/Y", strtotime($item->ends_at)) : "Sem término"; ?>
                                    <?php else: ?>
                                        Sem período definido
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($item->is_active): ?>
                                        <span class="marks marks-success">Em andamento</span>
                                    <?php else: ?>
                                        <span class="marks marks-danger">Inativa</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= date("d/m/Y", strtotime($item->created_at)); ?></td>
                                <td class="section-right">
                                    <a class="edit-news"
                                       data-id="<?= $item->id; ?>"
                                       data-toggle="tooltip"
                                       data-placement="top"
                                       title="Editar Comunicado">
                                        <i class="material-icons">edit</i>
                                    </a>
                                    <a class="delete-news ml-2"
                                       data-id="<?= $item->id; ?>"
                                       data-title="<?= $item->title; ?>"
                                       data-toggle="tooltip"
                                       data-placement="top"
                                       title="Excluir Comunicado">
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
<div class="modal fade" id="newsModal" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title">Comunicado</h5>
        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Fechar">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form id="newsForm">
        <?= csrf_input(); ?>
        <div class="modal-body">
            <input type="hidden" name="id" id="news_id">

            <div class="form-group">
                <label for="news_title">Título do Comunicado</label>
                <input type="text" class="form-control" name="title" id="news_title" placeholder="Digite o título do comunicado" maxlength="255" required>
            </div>

            <div class="form-group">
                <label for="news_body">Conteúdo</label>
                <textarea class="form-control" name="body" id="news_body" rows="6" placeholder="Digite o conteúdo do comunicado" required></textarea>
            </div>

            <div class="form-group">
                <label for="news_audience">Público-Alvo</label>
                <select class="form-control" name="audience" id="news_audience" required>
                    <option value="">Selecione o público</option>
                    <?php foreach ($audience_list as $value => $label): ?>
                        <option value="<?= $value; ?>"><?= $label; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="news_image">Imagem do Comunicado</label>
                <input type="file" class="form-control-file" name="image" id="news_image" accept="image/*">
                <small class="form-text text-muted">Formatos aceitos: JPG, PNG, GIF (max: 2MB)</small>
                <input type="hidden" name="current_path" id="news_current_path">
                <div id="news_image_preview" class="mt-2" style="display: none;">
                    <img id="news_image_preview_img" src="" alt="Preview" style="max-width: 200px; max-height: 200px; border-radius: 5px;">
                    <button type="button" class="btn btn-sm btn-danger ml-2" id="news_remove_image">Remover imagem</button>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="news_starts_at">Data de Início</label>
                        <input type="datetime-local" class="form-control" name="starts_at" id="news_starts_at">
                        <small class="form-text text-muted">Deixe vazio para exibir imediatamente</small>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="news_ends_at">Data de Término</label>
                        <input type="datetime-local" class="form-control" name="ends_at" id="news_ends_at">
                        <small class="form-text text-muted">Deixe vazio para não expirar</small>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal-footer d-flex justify-content-between align-items-center">
          <small class="text-muted" id="news_created_at"></small>
          <div>
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
            <button type="submit" class="btn btn-primary">Salvar</button>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>
```