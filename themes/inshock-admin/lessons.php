<?php $this->layout("_theme_admin", ["head" => $head]); ?>

<section class="dashboard-section mb-2">
    <div class="section-header d-flex justify-content-between align-items-center">
        <h2 class="section-title">Gestão de Aulas</h2>
        <button id="btnAddLesson" class="btn btn-primary btn-sm">
            Nova Aula
        </button>
    </div>
</section>

<section class="section-table">
    <div class="card shadow-default">
        <div class="card-body table-responsive">
            <table id="lessonsTable" class="table table-striped w-100">
                <thead class="bg-primary text-white">
                    <tr>
                        <th>ID</th>
                        <th>Módulo</th>
                        <th>Título</th>
                        <th>Vídeo</th>
                        <th>PDF</th>
                        <th>Ordem</th>
                        <th>Criado em</th>
                        <th>Atualizado em</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($lessons)): ?>
                        <?php foreach ($lessons as $lesson): ?>
                            <tr>
                                <td><?= (int)$lesson->id; ?></td>
                                <td>
                                    <span data-toggle="tooltip"
                                          data-placement="top"
                                          title="<?= htmlspecialchars($lesson->module_title ?? 'Módulo ' . $lesson->module_id, ENT_QUOTES, 'UTF-8'); ?>">
                                        #<?= (int)$lesson->module_id; ?>
                                    </span>
                                </td>
                                <td><?= htmlspecialchars($lesson->title ?? "", ENT_QUOTES, 'UTF-8'); ?></td>
                                <td>
                                    <?php if (!empty($lesson->video_url)): ?>
                                        <!-- Open video in modal; keep original URL in data attribute -->
                                        <button type="button"
                                                class="badge badge-info border-0 open-video"
                                                data-video-url="<?= htmlspecialchars($lesson->video_url, ENT_QUOTES, 'UTF-8'); ?>"
                                                title="Abrir vídeo">
                                            Abrir
                                        </button>
                                    <?php else: ?>
                                        <span class="text-muted">Não informado</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if (!empty($lesson->pdf_url)): ?>
                                        <a href="<?= htmlspecialchars($lesson->pdf_url, ENT_QUOTES, 'UTF-8'); ?>"
                                           target="_blank" rel="noopener noreferrer"
                                           class="badge badge-secondary">
                                            Abrir
                                        </a>
                                    <?php else: ?>
                                        <span class="text-muted">Não informado</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= (int)($lesson->ord ?? 0); ?></td>
                                <td><?= date("d/m/Y H:i", strtotime($lesson->created_at)); ?></td>
                                <td><?= date("d/m/Y H:i", strtotime($lesson->updated_at)); ?></td>
                                <td class="section-right">
                                    <a class="edit-lesson"
                                       data-id="<?= (int)$lesson->id; ?>"
                                       data-toggle="tooltip"
                                       data-placement="top"
                                       title="Editar Aula">
                                        <i class="material-icons">edit</i>
                                    </a>
                                    <a class="delete-lesson ml-2"
                                       data-id="<?= (int)$lesson->id; ?>"
                                       data-title="<?= htmlspecialchars($lesson->title ?? "", ENT_QUOTES, 'UTF-8'); ?>"
                                       data-toggle="tooltip"
                                       data-placement="top"
                                       title="Excluir Aula">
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
<div class="modal fade" id="lessonModal" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title">Aula</h5>
        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Fechar">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form id="lessonForm">
        <?= csrf_input(); ?>
        <div class="modal-body">
            <input type="hidden" name="id" id="lesson_id">

            <!-- Module selector (falls back to numeric input when list not provided) -->
            <?php if (!empty($modules)): ?>
                <div class="form-group">
                    <label for="module_id">Módulo</label>
                    <select class="form-control" name="module_id" id="module_id" required>
                        <option value="">Selecione o módulo</option>
                        <?php foreach ($modules as $m): ?>
                            <option value="<?= (int)$m->id; ?>">
                                #<?= (int)$m->id; ?> — <?= htmlspecialchars($m->title ?? "", ENT_QUOTES, 'UTF-8'); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            <?php else: ?>
                <div class="form-group">
                    <label for="module_id">Módulo #<?= $module_id; ?></label>
                    <input type="hidden" class="form-control" name="module_id" id="module_id" required>
                    <small class="text-muted">Informe o ID do módulo ao qual a aula pertence.</small>
                </div>
            <?php endif; ?>

            <div class="form-group">
                <label for="title">Título</label>
                <input type="text" class="form-control" name="title" id="title" maxlength="255" placeholder="Ex. Frações — Introdução" required>
            </div>

            <div class="form-group">
                <label for="title">Descrição</label>
                <textarea class="form-control" name="description" id="description" rows="3" maxlength="255" placeholder="Ex. Descreva o conteúdo desta aula."></textarea>
            </div>

            <div class="form-row">
                <div class="form-group col-md-12">
                    <label for="video_url">URL do Vídeo</label>
                    <input type="url" class="form-control" name="video_url" id="video_url" maxlength="2048" placeholder="https://... (opcional)">
                    <small class="text-muted">Aceita http/https.</small>
                </div>
                <div class="form-group col-md-12">
                    <label for="pdf_url">URL do PDF</label>
                    <input type="url" class="form-control" name="pdf_url" id="pdf_url" maxlength="2048" placeholder="https://... (opcional)">
                    <small class="text-muted">Aceita http/https.</small>
                </div>
            </div>

            <div class="form-group">
                <label for="ord">Ordem</label>
                <input type="number" class="form-control" name="ord" id="ord" min="0" step="1" value="0">
                <small class="text-muted">Define a ordem de exibição no módulo (0 = topo).</small>
            </div>

            <div class="form-group">
                <label for="reward">Recompensa</label>
                <input type="number" class="form-control" name="reward" id="reward" value="100">
                <small class="text-muted">Define o valor de recompensa para a aula.</small>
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

<!-- Modal de Vídeo -->
<div class="modal fade" id="videoModal" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-dark text-white">
        <h5 class="modal-title">Vídeo da Aula</h5>
        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Fechar">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body p-0">
        <!-- Responsive 16:9 container -->
        <div class="embed-responsive embed-responsive-16by9">
            <!-- We set src via JS to avoid auto-playing on page load -->
            <iframe id="lessonVideoFrame"
                    class="embed-responsive-item"
                    src=""
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                    allowfullscreen
                    title="Vídeo da Aula">
            </iframe>
        </div>
      </div>
    </div>
  </div>
</div>
