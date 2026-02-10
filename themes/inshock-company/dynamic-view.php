<?php $this->layout("_theme_company", ["head" => $head]); ?>

<section class="dashboard-section mb-2">
    <div class="section-header d-flex justify-content-between align-items-center">
        <h2 class="section-title"><?= htmlspecialchars($dynamic->title ?? "Dinâmica", ENT_QUOTES, 'UTF-8'); ?></h2>
        <div>
            <?php if (!empty($lesson) && !empty($lesson->video_url)): ?>
                <button type="button"
                        class="btn btn-primary btn-sm mr-2 open-video"
                        data-video-url="<?= htmlspecialchars($lesson->video_url, ENT_QUOTES, 'UTF-8'); ?>">
                    <i class="material-icons mr-1" style="font-size: 16px; vertical-align: middle;">play_circle_outline</i>
                    Assistir Aula
                </button>
            <?php endif; ?>
            <a href="<?= url("/painel/dinamicas"); ?>" class="btn btn-secondary btn-sm">
                <i class="material-icons mr-1" style="font-size: 16px; vertical-align: middle;">arrow_back</i> Voltar
            </a>
        </div>
    </div>
</section>

<div class="line"></div>

<section class="section-table">
    <div class="card shadow-default">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Detalhes da Dinâmica</h5>
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <?php if (!empty($lesson)): ?>
                <div class="col-md-6 mb-2">
                    <strong class="text-muted">Aula:</strong><br>
                    <span class="badge badge-info mt-1">
                        <?= htmlspecialchars($lesson->title ?? "Aula #{$dynamic->lesson_id}", ENT_QUOTES, 'UTF-8'); ?>
                    </span>
                </div>
                <?php endif; ?>

                <?php if (!empty($module)): ?>
                <div class="col-md-6 mb-2">
                    <strong class="text-muted">Módulo:</strong><br>
                    <span class="badge badge-secondary mt-1">
                        <?= htmlspecialchars($module->title ?? "", ENT_QUOTES, 'UTF-8'); ?>
                    </span>
                </div>
                <?php endif; ?>

                <div class="col-md-6 mb-2">
                    <strong class="text-muted">Status:</strong><br>
                    <?php if ($dynamic->status === 'active'): ?>
                        <span class="badge badge-success mt-1">Ativo</span>
                    <?php else: ?>
                        <span class="badge badge-secondary mt-1">Inativo</span>
                    <?php endif; ?>
                </div>

                <div class="col-md-6 mb-2">
                    <strong class="text-muted">Atualizada em:</strong><br>
                    <span class="mt-1 d-block"><?= date("d/m/Y H:i", strtotime($dynamic->updated_at)); ?></span>
                </div>
            </div>

            <div class="mt-4">
                <strong class="text-muted d-block mb-2">Conteúdo:</strong>
                <div class="content-display bg-light p-3 rounded border">
                    <?= $dynamic->content ?? '<span class="text-muted">Sem conteúdo</span>'; ?>
                </div>
            </div>
        </div>
        <div class="card-footer">
            <small class="text-muted">
                <i class="material-icons" style="font-size: 14px; vertical-align: middle;">schedule</i>
                Criada em: <?= date("d/m/Y H:i", strtotime($dynamic->created_at)); ?>
            </small>
        </div>
    </div>
</section>

<!-- Modal de Vídeo -->
<div class="modal fade" id="videoModal" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" style="max-width: 70vw;">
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
