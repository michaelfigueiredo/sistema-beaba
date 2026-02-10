<?php $this->layout("_theme_app", ["head" => $head ?? ""]); ?>

<!-- Navbar -->
<?php $this->insert("includes/header", ["student" => $student]); ?>

<!-- Main Content -->
<main class="test-main">
    <div class="container test-container">
        <!-- Page Header -->
        <div class="test-page-header">
            <span class="test-page-label">TESTE DE ABSORÇÃO</span>
            <h1 class="test-page-title"><?= htmlspecialchars($module_title ?? "Teste") ?></h1>
        </div>

        <!-- Info Card with Instructions -->
        <div class="card test-info-card">
            <div class="card-body">
                <div class="test-info-content">
                    <div class="test-info-text">
                        <p class="test-info-questions">
                            <strong><?= isset($total_questions) ? $total_questions : 0 ?> questões</strong> para responder
                        </p>
                        <p class="test-info-requirement">
                            Pontuação mínima para aprovação: <strong>70%</strong>
                        </p>
                    </div>
                    <?php if (isset($test_reward) && intval($test_reward) > 0): ?>
                        <div class="test-reward-box">
                            <span class="test-reward-label">RECOMPENSA</span>
                            <span class="test-reward-value">D$ <?= intval($test_reward) ?></span>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Test Form -->
        <form id="testeForm" class="test-form">
            <input type="hidden" name="module_slug" value="<?= htmlspecialchars($module_slug ?? "") ?>">
            <input type="hidden" name="module_id" value="<?= htmlspecialchars($module_id ?? "") ?>">
            <input type="hidden" name="total_questions" value="<?= $total_questions ?? 0 ?>">
            <?= csrf_input() ?>

            <!-- Progress Indicator -->
            <div class="test-progress-section">
                <div class="progress-wrapper">
                    <div class="progress-header">
                        <span class="progress-label">Progresso</span>
                        <span class="progress-value">
                            <span id="questionsAnswered">0</span>/<span id="totalQuestions"><?= isset($total_questions) ? $total_questions : 0 ?></span>
                        </span>
                    </div>
                    <div class="progress">
                        <div class="progress-bar" id="progressBar"></div>
                    </div>
                </div>
            </div>

            <!-- Questions Section -->
            <div class="test-questions-section">
                <?php if (isset($questions) && is_array($questions)): ?>
                    <?php foreach ($questions as $index => $question): ?>
                        <div class="card test-question-card" data-question-index="<?= $index ?>">
                            <div class="card-header">
                                <span class="card-subtitle">Questão <?= ($index + 1) ?> de <?= count($questions) ?></span>
                                <h3 class="card-title"><?= htmlspecialchars($question->text ?? "") ?></h3>
                            </div>

                            <div class="card-body">
                                <div class="test-options-group">
                                    <?php if (isset($question->options) && is_array($question->options)): ?>
                                        <?php foreach ($question->options as $optionIndex => $option): ?>
                                            <label class="form-check test-option">
                                                <input
                                                    type="radio"
                                                    name="responses[<?= $index ?>]"
                                                    value="<?= htmlspecialchars($option->value ?? "") ?>"
                                                    class="form-radio question-radio"
                                                    data-question="<?= $index ?>">
                                                <span class="form-check-label test-option-label">
                                                    <span class="test-option-letter">
                                                        <?= strtoupper(chr(65 + $optionIndex)) ?>
                                                    </span>
                                                    <span class="test-option-text"><?= htmlspecialchars($option->text ?? "") ?></span>
                                                </span>
                                            </label>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="card">
                        <div class="card-body test-empty-state">
                            <p class="text-secondary">Nenhuma questão disponível para este teste.</p>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Action Buttons -->
            <div class="test-actions">
                <a href="<?= url("/app/modulos/" . htmlspecialchars($module_slug ?? "")) ?>" class="btn btn-secondary btn-lg">
                    ← Voltar
                </a>
                <button type="submit" class="btn btn-orange btn-lg" id="submitBtn">
                    ✓ ENVIAR TESTE
                </button>
            </div>
        </form>
    </div>
</main>

<!-- Footer -->
<?php $this->insert("includes/footer"); ?>
