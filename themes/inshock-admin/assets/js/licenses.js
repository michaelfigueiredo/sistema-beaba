$(document).ready(function () {
    // DataTable
    $('#licensesTable').DataTable({
        language: { url: "//cdn.datatables.net/plug-ins/1.10.25/i18n/Portuguese-Brasil.json" },
        responsive: true,
        pageLength: 10,
        order: [[0, 'desc']]
    });

    // Nova licença
    $("#btnAddLicense").on("click", function () {
        $("#licenseForm")[0].reset();
        $("#license_id").val("");
        $("#licenseModal .modal-title").text("Nova Licença");
        $("#licenseModal").modal("show");
    });

    // Carregar licença
    $(document).on("click", ".edit-license", function () {
        let licenseId = $(this).data("id");
        $("#licenseForm").data("action", "update");
        
        $.post(`${baseUrl}/admin/licencas/${licenseId}/carregar`, function (response) {
            console.log(response);
            if (response.success) {
                // Preenche campos do formulário com os dados recebidos
                $("#license_id").val(response.data.id);
                $("#school_id").val(response.data.school_id);
                $("#plan").val(response.data.plan_id);
                $("#status").val(response.data.status);
                $("#start_at").val(response.data.start_at);

                // Atualiza título do modal com info de atualização
                $("#licenseModal .modal-title").html(
                    `Editar Licença | Última atualização: ${response.data.updated_at}`
                );

                // Exibe modal
                $("#licenseModal").modal("show");
                
            } else {
                toastr.error(response.message || "Erro ao carregar licença.");
            }
        }, "json");
    });


    // Salvar licença
    $("#licenseForm").on("submit", function (e) {
        e.preventDefault();

        let urlAction = `${baseUrl}/admin/licencas/criar`;
        if ($(this).data("action") == "update") {
            urlAction = `${baseUrl}/admin/licencas/${$("#license_id").val()}/editar`;
        }


        $.post(urlAction, $(this).serialize(), function (response) {
            if (response.success) {
                toastr.success(response.message || "Licença salva com sucesso!");
                $("#licenseModal").modal("hide");
                setTimeout(() => location.reload(), 800);
            } else {
                toastr.error(response.message || "Erro ao salvar licença.");
            }
        }, "json");
    });

    // Excluir licença
    $(document).on("click", ".delete-license", function () {
        let licenseId = $(this).data("id");
        let licenseName = $(this).data("name");

        toastr.warning(
            'Deseja realmente excluir a licença da escola <b>' + licenseName + '</b>? <br><br>' +
            '<button type="button" class="btn btn-danger btn-sm confirm-delete" data-id="'+licenseId+'">Sim, excluir</button> ' +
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
        let licenseId = $(this).data("id");

        $.post(`${baseUrl}/admin/licencas/${licenseId}/deletar`, { id: licenseId }, function (response) {
            toastr.clear($("#toast-container .toast").last()); 
            if (response.success) {
                toastr.success(response.message || "Licença excluída!");
                setTimeout(() => location.reload(), 800);
            } else {
                toastr.error(response.message || "Erro ao excluir licença.");
            }
        }, "json");
    });
});
