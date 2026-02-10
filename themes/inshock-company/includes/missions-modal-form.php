<div class="modal fade" id="missionModal" tabindex="-1">
    <div class="modal-dialog">
        <form id="missionForm" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <span class="material-icons mr-1">flag</span> Nova Missão
                </h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span class="material-icons">close</span>
                </button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="id" id="mission_id">

                <div class="form-group">
                    <label>Título da Missão</label>
                    <input type="text" class="form-control" name="title" id="mission_title" required>
                </div>

                <div class="form-group">
                    <label>Recompensa (DinDins)</label>
                    <input type="number" class="form-control" name="reward_ds" id="mission_reward_ds" min="1" required>
                </div>

                <div class="form-group">
                    <label>Missão Semanal?</label><br>
                    <input type="checkbox" name="weekly" id="mission_weekly" value="1">
                    <label for="mission_weekly">Sim</label>
                </div>

                <div class="form-group">
                    <label>Status</label>
                    <select name="status" id="mission_status" class="form-control">
                        <option value="active">Ativa</option>
                        <option value="inactive">Inativa</option>
                    </select>
                </div>

            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-success">Salvar</button>
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
            </div>
        </form>
    </div>
</div>
