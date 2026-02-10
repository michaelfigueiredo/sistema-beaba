<?php $this->layout("_theme_company", ["head" => $head]); ?>

<section class="dashboard-section mb-2">
    <div class="section-header d-flex justify-content-between align-items-center">
        <h2 class="section-title">Dinâmicas de Aprendizagem</h2>
        <?php if (!empty($lessons)): ?>
        <div class="d-flex align-items-center">
            <label for="filterLesson" class="mb-0 mr-2 text-muted">Filtrar por:</label>
            <select id="filterLesson" class="form-control form-control-sm" style="width: auto;">
                <option value="">Todas as aulas</option>
                <?php foreach ($lessons as $lesson): ?>
                    <option value="<?= (int)$lesson->id; ?>">
                        <?= htmlspecialchars($lesson->title ?? "Aula #{$lesson->id}", ENT_QUOTES, 'UTF-8'); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <?php endif; ?>
    </div>
</section>

<div class="line"></div>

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
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($dynamics)): ?>
                        <?php foreach ($dynamics as $dynamic): ?>
                            <tr data-lesson-id="<?= (int)$dynamic->lesson_id; ?>">
                                <td><?= (int)$dynamic->id; ?></td>
                                <td>
                                    <span class="badge badge-info">
                                        <?= htmlspecialchars($dynamic->lesson_title ?? "Aula #{$dynamic->lesson_id}", ENT_QUOTES, 'UTF-8'); ?>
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
                                <td class="section-right">
                                    <a class="white"
                                       href="<?= url("/painel/dinamicas/{$dynamic->id}"); ?>"
                                       data-toggle="tooltip"
                                       data-placement="top"
                                       title="Visualizar Dinâmica">
                                        <i class="material-icons">visibility</i>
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
