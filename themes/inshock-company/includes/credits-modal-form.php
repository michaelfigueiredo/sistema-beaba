<div class="modal fade" id="iaCreditsModal" tabindex="-1">
    <div class="modal-dialog">
        <form id="iaCreditsForm" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <span class="material-icons mr-1">add_card</span> Conceder Créditos
                </h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span class="material-icons">close</span>
                </button>
            </div>
            <div class="modal-body">

                <div class="form-group">
                    <label>Selecionar Aluno(s)</label>
                    <select name="students[]" id="students" class="form-control" multiple required>
                        <?php if (!empty($students)): ?>
                            <?php foreach ($students as $student): ?>
                                <option value="<?= $student->id; ?>"><?= $student->name; ?></option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                    <small class="form-text text-muted">Segure CTRL (ou CMD no Mac) para selecionar múltiplos.</small>
                </div>

                <div class="form-group">
                    <label>Quantidade de Créditos</label>
                    <input type="number" class="form-control" name="amount" id="amount" min="1" required>
                </div>

            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-success">Conceder</button>
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
            </div>
        </form>
    </div>
</div>
