$(document).ready(function () {
    // DataTable
    $('#missionsTable').DataTable({
        language: { url: "//cdn.datatables.net/plug-ins/1.10.25/i18n/Portuguese-Brasil.json" },
        responsive: true,
        pageLength: 10,
        order: [[4, 'desc']]
    });

    // Nova missão
    $("#btnAddMission").on("click", function () {
        $("#missionForm")[0].reset();
        $("#mission_id").val("");
        $("#missionModal .modal-title").html('<span class="material-icons mr-1">flag</span> Nova Missão');
        $("#missionModal").modal("show");
    });

    // Editar missão
    $(document).on("click", ".edit-mission", function () {
        let missionId = $(this).data("id");
        $.get("<?= url('/company/missoes/get'); ?>/" + missionId, function (response) {
            if (response.success) {
                $("#mission_id").val(response.mission.id);
                $("#mission_title").val(response.mission.title);
                $("#mission_reward_ds").val(response.mission.reward_ds);
                $("#mission_weekly").prop("checked", response.mission.weekly);
                $("#mission_status").val(response.mission.status);

                $("#missionModal .modal-title").html('<span class="material-icons mr-1">edit</span> Editar Missão');
                $("#missionModal").modal("show");
            } else {
                toastr.error("Erro ao carregar missão.");
            }
        }, "json");
    });

    // Salvar missão
    $("#missionForm").on("submit", function (e) {
        e.preventDefault();
        $.post("<?= url('/company/missoes/criar'); ?>", $(this).serialize(), function (response) {
            if (response.success) {
                toastr.success("Missão salva com sucesso!");
                $("#missionModal").modal("hide");
                setTimeout(() => location.reload(), 800);
            } else {
                toastr.error(response.message || "Erro ao salvar missão.");
            }
        }, "json");
    });

    // Excluir missão
    $(document).on("click", ".delete-mission", function () {
        let missionId = $(this).data("id");
        let missionTitle = $(this).data("title");

        toastr.warning(
            'Deseja realmente excluir a missão <b>' + missionTitle + '</b>?<br><br>' +
            '<button type="button" class="btn btn-danger btn-sm confirm-delete" data-id="'+missionId+'">Sim, excluir</button> ' +
            '<button type="button" class="btn btn-secondary btn-sm cancel-delete">Cancelar</button>',
            'Confirmação',
            { timeOut: 0, extendedTimeOut: 0, closeButton: true, tapToDismiss: false }
        );
    });

    // Confirmar exclusão
    $(document).on("click", ".confirm-delete", function () {
        let missionId = $(this).data("id");
        $.post("<?= url('/company/missoes/excluir'); ?>", { id: missionId }, function (response) {
            toastr.clear();
            if (response.success) {
                toastr.success("Missão excluída!");
                setTimeout(() => location.reload(), 800);
            } else {
                toastr.error("Erro ao excluir missão.");
            }
        }, "json");
    });

    // Cancelar exclusão
    $(document).on("click", ".cancel-delete", function () {
        toastr.clear();
        toastr.info("Exclusão cancelada.");
    });
});
