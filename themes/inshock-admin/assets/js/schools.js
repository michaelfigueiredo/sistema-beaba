$(document).ready(function () {
    // DataTable
    $('#schoolsTable').DataTable({
        language: { url: "//cdn.datatables.net/plug-ins/1.10.25/i18n/Portuguese-Brasil.json" },
        responsive: true,
        pageLength: 10,
        order: [[0, 'desc']]
    });

    // Novo escola
    $("#btnAddSchool").on("click", function () {
        $("#schoolForm")[0].reset();
        $("#school_id").val("");
        $("#schoolModal .modal-title").text("Nova Escola");
        $("#schoolModal").modal("show");
        $("#schoolForm").data("action", "create");
    });

    // Editar escola
    $(document).on("click", ".edit-school", function () {
        let schoolId = $(this).data("id");

        $.post(`${baseUrl}/admin/escolas/${schoolId}/carregar`, function (response) {
            if (response.success) {
                $("#school_id").val(response.school.id);
                $("#schoolName").val(response.school.name);

                $("#schoolModal .modal-title").html(
                    `Editar Escola | Última atualização: ${response.school.updated_at}`
                );
                $("#schoolModal").modal("show");
                $("#schoolForm").data("action", "update");
            }
        }, "json");
    });

    // Salvar escola
    $("#schoolForm").on("submit", function (e) {
        e.preventDefault();

        let urlAction = `${baseUrl}/admin/escolas/criar`;
        if($(this).data("action") == "update") urlAction = `${baseUrl}/admin/escolas/${$("#school_id").val()}/editar`;

        $.post(urlAction, $(this).serialize(), function (response) {
            if (response.success) {
                toastr.success(response.message || "Escola salva com sucesso!");
                $("#schoolModal").modal("hide");
                setTimeout(() => location.reload(), 800);
            } else {
                toastr.error(response.error || "Erro ao salvar escola.");
            }
        }, "json");
    });

    // Excluir escola
    $(document).on("click", ".delete-school", function () {
        let schoolId = $(this).data("id");
        let schoolName = $(this).data("name");

        toastr.warning(
            'Deseja realmente excluir a escola <b>' + schoolName + '</b>? <br><br>' +
            '<button type="button" class="btn btn-danger btn-sm confirm-delete" data-id="'+schoolId+'">Sim, excluir</button> ' +
            '<button type="button" class="btn btn-secondary btn-sm cancel-delete">Cancelar</button>',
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
    $(document).on("click", ".cancel-delete", function () {
        $("#toast-container .toast").last().remove();
        toastr.info("Exclusão cancelada.");

        setTimeout(() => {
            $("#toast-container .toast").last().fadeOut("slow", function() {
                $(this).remove();
            });
        }, 2000);

    });

    // Confirmar exclusão
    $(document).on("click", ".confirm-delete", function () {
        let schoolId = $(this).data("id");

        $.post(`${baseUrl}/admin/escolas/${schoolId}/deletar`, { id: schoolId }, function (response) {
            toastr.clear($("#toast-container .toast").last()); // fecha o toast de confirmação
            if (response.success) {
                toastr.success(response.message || "Escola excluída com sucesso!");
                setTimeout(() => location.reload(), 800);
            } else {
                toastr.error(response.message || "Erro ao excluir escola.");
            }
        }, "json");
    });
});
