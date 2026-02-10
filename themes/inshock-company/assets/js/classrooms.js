$(document).ready(function () {

    // DataTable
    $('#classroomsTable').DataTable({
        language: { url: "//cdn.datatables.net/plug-ins/1.10.25/i18n/Portuguese-Brasil.json" },
        responsive: true,
        pageLength: 10,
        order: [[0, 'desc']]
    });

    // Nova turma
    $("#btnAddClassroom").on("click", function () {
        $("#classroomForm")[0].reset();
        $("#classroomForm").data("action", "create");
        $("#classroom_id").val("");
        $("#classroomModal .modal-title").text("Nova Turma");
        $("#classroomModal").modal("show");
    });

    // (Opcional) Abrir modal de importação
    $("#btnImportClassroom").on("click", function () {
        $("#importClassroomForm")[0].reset();
        $("#importClassroomModal").modal("show");
    });

    // Carregar turma
    $(document).on("click", ".edit-classroom", function () {
        let classroomId = $(this).data("id");
        $("#classroomForm").data("action", "update");

        $.get(`${baseUrl}/painel/turmas/load/${classroomId}`, function (response) {
            if (response.success) {
                $("#classroom_id").val(response.classroom.id);
                $("#classroom_name").val(response.classroom.name);
                $("#grade_year").val(response.classroom.grade_year);

                $("#classroomModal .modal-title").html(
                    `Editar Turma`
                );
                $("#classroom_updated_at").text("Última atualização: " + response.classroom.updated_at);
                $("#classroomModal").modal("show");
            } else {
                toastr.error(response.message || "Falha ao carregar turma.");
            }
        }, "json");
    });

    // Salvar turma
    $("#classroomForm").on("submit", function (e) {
        e.preventDefault();

        let urlAction = `${baseUrl}/painel/turmas/criar`;
        if ($(this).data("action") === "update") {
            urlAction = `${baseUrl}/painel/turmas/editar`;
        }

        const payload = $(this).serializeArray();
        $.post(urlAction, payload, function (response) {
            if (response.success) {
                toastr.success(response.message || "Turma salva com sucesso!");
                $("#classroomModal").modal("hide");
                setTimeout(() => location.reload(), 800);
            } else {
                toastr.error(response.message || "Erro ao salvar turma.");
            }
        }, "json");
    });

    // Excluir turma (toast de confirmação)
    $(document).on("click", ".delete-classroom", function () {
        let classroomId = $(this).data("id");
        let classroomName = $(this).data("name");

        toastr.warning(
            'Deseja realmente excluir a turma <b>' + classroomName + '</b>? <br><br>' +
            '<button type="button" class="btn btn-danger btn-sm confirm-delete-classrooms" data-id="'+classroomId+'">Sim, excluir</button> ' +
            '<button type="button" class="btn btn-secondary btn-sm cancel-delete-classrooms">Cancelar</button>',
            'Confirmação',
            {
                timeOut: 0,
                extendedTimeOut: 0,
                closeButton: true,
                tapToDismiss: false
            }
        );
    });

    // Cancelar exclusão
    $(document).on("click", ".cancel-delete-classrooms", function () {
        $("#toast-container .toast").last().remove();
        toastr.info("Exclusão cancelada.");

        setTimeout(() => {
            $("#toast-container .toast").last().fadeOut("slow", function () {
                $(this).remove();
            });
        }, 2000);
    });

    // Confirmar exclusão
    $(document).on("click", ".confirm-delete-classrooms", function () {
        let classroomId = $(this).data("id");

        $.post(`${baseUrl}/painel/turmas/excluir`, { id: classroomId }, function (response) {
            toastr.clear($("#toast-container .toast").last());
            if (response.success) {
                toastr.success(response.message || "Turma excluída!");
                setTimeout(() => location.reload(), 800);
            } else {
                toastr.error(response.message || "Erro ao excluir turma.");
            }
        }, "json");
    });

});
