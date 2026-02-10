<?php $this->layout("_theme_company", ["head" => $head]); ?>

<!--
    View: Detalhe da Turma
    Ajustes pedidos:
    - Aplicar DataTable nas tabelas (mesmo estilo da "Gestão de Turmas").
    - Incluir modal para "Importar Alunos".
    - Separar HTML do JS (JS externo em public/js/app-classroom-show.js).
    - Comentários/textos em PT-BR.
-->

<section class="dashboard-section mb-2">
    <div class="section-header d-flex justify-content-between align-items-center">
        <h2 class="section-title">
            Turma: <?= htmlspecialchars($classroom->name, ENT_QUOTES, 'UTF-8'); ?>
            <small class="text-muted">(<?= htmlspecialchars($classroom->grade_year, ENT_QUOTES, 'UTF-8'); ?>)</small>
        </h2>

        <div>
            <a href="<?= url('/painel/turmas'); ?>" class="btn btn-secondary btn-sm">
                Voltar
            </a>

            <!-- Botão abre modal de importação -->
            <button id="btnImportStudents"
                    class="btn btn-primary btn-sm ml-1"
                    data-toggle="modal"
                    data-target="#importStudentsModal">
                    Importar Alunos
            </button>
        </div>
    </div>
</section>

<div class="line"></div>

<section class="section-table">
    <!-- Cartões-resumo (opcional) -->
    <div class="row">
        <div class="col-md-4">
            <div class="card shadow-default mb-3">
                <div class="card-body d-flex align-items-center">
                    <span class="material-icons mr-2 text-primary">groups</span>
                    <div>
                        <div class="h4 mb-0"><?= isset($classroom->students) ? count($classroom->students) : 0; ?></div>
                        <small class="text-muted">Alunos</small>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <?php
                $avg = (int)($classroom->average_progress ?? 0);
                $avg = max(0, min(100, $avg));
            ?>
            <div class="card shadow-default mb-3">
                <div class="card-body d-flex align-items-center">
                    <span class="material-icons mr-2 text-success">trending_up</span>
                    <div>
                        <div class="h4 mb-0"><?= $avg; ?>%</div>
                        <small class="text-muted">Progresso Médio</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabela de Alunos -->
    <div class="card shadow-default">
        <div class="card-body table-responsive">
            <table id="studentsTableView" class="table table-striped w-100">
                <thead class="bg-primary text-white">
                    <tr>
                        <th>#ID</th>
                        <th>Nome</th>
                        <th>Progresso</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($classroom->students)): ?>
                        <?php foreach ($classroom->students as $student): ?>
                            <?php
                                $p = (int)($student->progress ?? 0);
                                $p = max(0, min(100, $p));
                                $barClass = $p >= 70 ? 'bg-success' : ($p >= 40 ? 'bg-warning' : 'bg-danger');
                            ?>
                            <tr>
                                <td>#<?= (int)$student->id; ?></td>
                                <td><?= htmlspecialchars($student->name, ENT_QUOTES, 'UTF-8'); ?></td>
                                <td>
                                    <div class="progress progress-sm" style="height: 10px;">
                                        <div class="progress-bar <?= $barClass; ?>"
                                             role="progressbar"
                                             style="width: <?= $p; ?>%"
                                             aria-valuenow="<?= $p; ?>"
                                             aria-valuemin="0"
                                             aria-valuemax="100"></div>
                                    </div>
                                    <small class="text-muted"><?= $p; ?>%</small>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Tabela de Ranking -->
    <div class="card shadow-default mt-4">
        <div class="card-body table-responsive">
            <table id="rankingTableView" class="table table-striped w-100">
                <thead class="bg-primary text-white">
                    <tr>
                        <th>#</th>
                        <th>Aluno</th>
                        <th>Pontos</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($classroom->ranking)): ?>
                        <?php $pos = 1; foreach ($classroom->ranking as $rank): ?>
                            <tr>
                                <td><?= $pos++; ?></td>
                                <td><?= htmlspecialchars($rank->student, ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?= (int)$rank->score; ?> pts</td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>

<!-- Modal: Importar Alunos -->
<div class="modal fade" id="importStudentsModal" tabindex="-1" role="dialog" aria-labelledby="importStudentsLabel" aria-hidden="true">
  <div class="modal-dialog modal-md modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title" id="importStudentsLabel">Importar Alunos</h5>
        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Fechar">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <!-- Observação:
           - O JS fará o submit via AJAX com FormData.
           - Endpoint esperado (exemplo): /painel/turmas/{id}/importar-alunos
      -->
      <form id="importStudentsForm"
            enctype="multipart/form-data"
            data-url="<?= url('/painel/turmas/importar-alunos'); ?>">
        <?= csrf_input(); ?>
        <input type="hidden" name="classroom_id" value="<?= (int)$classroom->id; ?>">
        <div class="modal-body">
            <div class="form-group">
                <label for="students_file">Arquivo (CSV ou XLSX)</label>
                <input type="file"
                       class="form-control-file"
                       id="students_file"
                       name="students_file"
                       accept=".csv, application/vnd.ms-excel, application/vnd.openxmlformats-officedocument.spreadsheetml.sheet"
                       required>
                <small class="text-muted d-block mt-1">
                    Dica: use o <a href="<?= url('/shared/modelos/modelo_base_importacao_alunos.csv'); ?>" target="_blank">modelo CSV</a>.
                    Campos sugeridos: <code>nome</code>, <code>responsavel</code>, <code>email_resposavel</code>, <code>whatsapp_responsavel</code>.
                    Tamanho máximo: <code>5MB</code>. Formatos aceito: <code>.csv</code>. Quantidadade máxima: <code>500</code>.
                </small>
                nome			
            </div>

            <div class="form-row">
                <div class="form-group col-12">
                    <label for="delimiter">Delimitador (CSV)</label>
                    <select class="form-control" id="delimiter" name="delimiter">
                        <option value=",">Vírgula (,)</option>
                        <option value=";">Ponto e vírgula (;)</option>
                        <option value="\t">Tabulação (\t)</option>
                    </select>
                </div>
                <div class="form-group col-12 d-flex align-items-end">
                    <div class="custom-control">
                        <input type="checkbox" class="mr-1" id="has_header" name="has_header" checked>
                        <label for="has_header">Primeira linha é cabeçalho</label>
                    </div>
                </div>
            </div>

            <!-- Barra de progresso (controlada via JS) -->
            <div class="progress d-none" id="importProgress" style="height: 8px;">
                <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar"
                     style="width: 0%" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
            </div>

            <!-- Área para mensagens -->
            <div class="alert alert-danger d-none mt-3" id="importError">
                <span class="alert-text">Falha ao importar arquivo.</span>
            </div>
            <div class="alert alert-info d-none mt-3" id="importInfo">
                <span class="alert-text">Processando importação...</span>
            </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-light" data-dismiss="modal">Cancelar</button>
          <button type="submit" class="btn btn-primary">
            <span class="material-icons align-middle mr-1">play_for_work</span> Iniciar Importação
          </button>
        </div>
      </form>
    </div>
  </div>
</div>
