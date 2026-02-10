<?php $this->layout("_theme_admin", ["head" => $head]); ?>

<!--
    Página de Gestão de Testes (Questões)
    - Lista questões com filtro por módulo.
    - Modal para criar/editar questões.
    - Campos: módulo, questão (texto), peso (inteiro >=1), respostas (JSON).
    - Todos os textos e comentários em PT-BR.
-->

<section class="dashboard-section mb-2">
    <div class="section-header d-flex justify-content-between align-items-center">
        <h2 class="section-title">Gestão de Testes</h2>
        <button id="btnAddTest" class="btn btn-primary btn-sm">
            Nova Questão
        </button>
    </div>
</section>

<section class="section-table">
    <div class="card shadow-default">
        <div class="card-body table-responsive">
            <!-- Tabela principal de questões -->
            <table id="testsTable" class="table table-striped w-100">
                <thead class="bg-primary text-white">
                    <tr>
                        <th>ID</th>
                        <th>Módulo</th>
                        <th>Questão</th>
                        <th>Peso</th>
                        <th>Respostas</th>
                        <th>Criado em</th>
                        <th>Atualizado em</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($tests)): ?>
                        <?php foreach ($tests as $test): ?>
                            <tr>
                                <td><?= (int)$test->id; ?></td>
                                <td>
                                    <!-- Mostra #id e deixa o título como tooltip quando disponível -->
                                    <span data-toggle="tooltip"
                                          data-placement="top"
                                          title="<?= htmlspecialchars($test->module_title ?? ('Módulo ' . $test->module_id), ENT_QUOTES, 'UTF-8'); ?>">
                                        #<?= (int)$test->module_id; ?>
                                    </span>
                                </td>
                                <td class="text-truncate" style="max-width: 360px;">
                                    <?= htmlspecialchars(mb_strimwidth($test->question ?? "", 0, 180, "…", "UTF-8"), ENT_QUOTES, 'UTF-8'); ?>
                                </td>
                                <td><?= (int)($test->weight ?? 1); ?></td>
                                <td>
                                    <?php
                                    // Exibe um resumo da quantidade de respostas e quantas corretas
                                    $answers = json_decode($test->answers ?? "[]", true) ?: [];
                                    $total = count($answers);
                                    $correct = 0;
                                    foreach ($answers as $a) {
                                        if (!empty($a["is_correct"])) { $correct++; }
                                    }
                                    ?>
                                    <span class="badge badge-info" title="Total de respostas">
                                        <?= $total; ?> respostas
                                    </span>
                                    <span class="badge badge-success ml-1" title="Respostas corretas">
                                        <?= $correct; ?> corretas
                                    </span>
                                    <button type="button"
                                            class="badge badge-secondary border-0 ml-1 open-answers"
                                            data-answers='<?= htmlspecialchars($test->answers ?? "[]", ENT_QUOTES, 'UTF-8'); ?>'
                                            title="Ver respostas">
                                        Ver
                                    </button>
                                </td>
                                <td><?= date("d/m/Y H:i", strtotime($test->created_at)); ?></td>
                                <td><?= date("d/m/Y H:i", strtotime($test->updated_at)); ?></td>
                                <td class="section-right">
                                    <a class="edit-test"
                                       data-id="<?= (int)$test->id; ?>"
                                       data-toggle="tooltip"
                                       data-placement="top"
                                       title="Editar Questão">
                                        <i class="material-icons">edit</i>
                                    </a>
                                    <a class="delete-test ml-2"
                                       data-id="<?= (int)$test->id; ?>"
                                       data-title="<?= htmlspecialchars(mb_strimwidth($test->question ?? "", 0, 60, "…", "UTF-8"), ENT_QUOTES, 'UTF-8'); ?>"
                                       data-toggle="tooltip"
                                       data-placement="top"
                                       title="Excluir Questão">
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

<!-- Modal de Formulário: Criar/Editar Questão -->
<div class="modal fade" id="testModal" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title">Questão de Teste</h5>
        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Fechar">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <!-- Observação: o JS deverá decidir entre /testes/criar e /testes/{id}/editar conforme presença do campo id -->
      <form id="testForm">
        <?= csrf_input(); ?>
        <div class="modal-body">
            <input type="hidden" name="id" id="test_id">

            <!-- Se houver lista de módulos, mostra select; caso contrário, exibe apenas o id atual -->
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
                    <small class="text-muted">Selecione o módulo ao qual esta questão pertence.</small>
                </div>
            <?php else: ?>
                <div class="form-group">
                    <label for="module_id">Módulo #<?= (int)($module_id ?? 0); ?></label>
                    <input type="hidden" class="form-control" name="module_id" id="module_id" value="<?= (int)($module_id ?? 0); ?>" required>
                    <small class="text-muted">Informe o ID do módulo ao qual a questão pertence.</small>
                </div>
            <?php endif; ?>

            <div class="form-group">
                <label for="question">Questão</label>
                <textarea class="form-control" name="question" id="question" rows="4" placeholder="Digite o enunciado da questão" required></textarea>
                <small class="text-muted">Escreva claramente o enunciado que o aluno verá.</small>
            </div>

            <div class="form-row">
                <div class="form-group col-md-12">
                    <label for="weight">Peso</label>
                    <input type="number" class="form-control" name="weight" id="weight" min="1" step="1" value="1" required>
                    <small class="text-muted">Peso da questão (mínimo 1).</small>
                </div>
                <div class="form-group col-md-12">
                    <label for="answers">Respostas (JSON)</label>
                    <textarea class="form-control font-monospace" name="answers" id="answers" rows="6" placeholder='[
                        { "id": 1, "text": "Alternativa A", "is_correct": false },
                        { "id": 2, "text": "Alternativa B", "is_correct": true }]'>
                    </textarea>
                    <small class="text-muted d-block">
                        Estrutura esperada: array de objetos com <code>id</code> (numérico), <code>text</code> (string) e <code>is_correct</code> (boolean).
                    </small>
                </div>
            </div>

            <!-- Alerta amigável para erros de validação (preenchido via JS/AJAX) -->
            <div id="testFormAlert" class="alert alert-danger d-none" role="alert">
                <span class="alert-text">Por favor, corrija os campos destacados.</span>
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

<!-- Modal de Visualização de Respostas -->
<div class="modal fade" id="answersModal" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-dark text-white">
        <h5 class="modal-title">Respostas da Questão</h5>
        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Fechar">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <!-- Conteúdo preenchido via JS: renderiza a lista de respostas com destaque para as corretas -->
        <div id="answersList" class="table-responsive">
            <table class="table table-sm table-striped">
                <thead>
                    <tr>
                        <th>#ID</th>
                        <th>Texto</th>
                        <th>Correta?</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Linhas inseridas dinamicamente -->
                </tbody>
            </table>
        </div>
      </div>
    </div>
  </div>
</div>
