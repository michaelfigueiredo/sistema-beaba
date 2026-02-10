$(document).ready(function () {

    // Tabela (DataTable) de Módulos
    $('#modulesTable').DataTable({
        language: { url: "//cdn.datatables.net/plug-ins/1.10.25/i18n/Portuguese-Brasil.json" },
        responsive: true,
        pageLength: 10,
        order: [[0, 'desc']]
    });

    // Novo módulo
    $("#btnAddModule").on("click", function () {
        $("#moduleForm")[0].reset();
        $("#moduleForm").data("action", "create");
        $("#module_id").val("");
        $("#moduleModal .modal-title").text("Novo Módulo");
        $("#moduleModal").modal("show");
    });

    // Carregar módulo (abrir para edição)
    $(document).on("click", ".edit-module", function () {
        const moduleId = $(this).data("id");
        $("#moduleForm").data("action", "update");

        $.post(`${baseUrl}/admin/modulos/${moduleId}/carregar`, function (response) {
            if (response && response.success && response.module) {
                $("#module_id").val(response.module.id);
                $("#title").val(response.module.title);
                $("#reward").val(response.module.reward);
                $("#ordination").val(response.module.ordination);
                $("#bncc_objectives").val(response.module.bncc_objectives || "");

                const updatedAt = response.module.updated_at ? ` | Última atualização: ${response.module.updated_at}` : "";
                $("#moduleModal .modal-title").html(`Editar Módulo${updatedAt}`);
                $("#moduleModal").modal("show");
            } else {
                toastr.error(response.error || "Falha ao carregar módulo.");
            }
        }, "json").fail(function () {
            toastr.error("Erro de comunicação ao carregar módulo.");
        });
    });

    // Salvar módulo (criar/atualizar)
    $("#moduleForm").on("submit", function (e) {
        e.preventDefault();

        let urlAction = `${baseUrl}/admin/modulos/criar`;
        if ($(this).data("action") === "update") {
            urlAction = `${baseUrl}/admin/modulos/${$("#module_id").val()}/editar`;
        }

        const campo_bncc_objectives = $("#bncc_objectives").val().trim();
        if (campo_bncc_objectives !== "") {
            // Regex: cada item deve ter exatamente 8 caracteres (A-Z0-9) separados por vírgula
            const regex = /^([A-Z0-9]{8})(,[A-Z0-9]{8})*$/;

            if (!regex.test(campo_bncc_objectives)) {
                e.preventDefault();
                toastr.error("Objetivos BNCC inválidos! Cada código deve ter exatamente 8 caracteres (letras maiúsculas e números), separados por vírgula. Ex: EF01MA05,EF02MA06");
                return false;
            }
        }



        const payload = $(this).serializeArray();
        $.post(urlAction, payload, function (response) {
            if (response && response.success) {
                toastr.success(response.message || "Módulo salvo com sucesso!");
                $("#moduleModal").modal("hide");
                setTimeout(() => location.reload(), 800);
            } else {
                toastr.error(response.error || response.message || "Erro ao salvar módulo.");
            }
        }, "json").fail(function () {
            toastr.error("Erro de comunicação ao salvar módulo.");
        });
    });

    // Solicitar exclusão
    $(document).on("click", ".delete-module", function () {
        const moduleId = $(this).data("id");
        const moduleTitle = $(this).data("title");

        toastr.warning(
            'Deseja realmente excluir o módulo <b>' + (moduleTitle || ('#' + moduleId)) + '</b>? <br><br>' +
            '<button type="button" class="btn btn-danger btn-sm confirm-delete-modules" data-id="' + moduleId + '">Sim, excluir</button> ' +
            '<button type="button" class="btn btn-secondary btn-sm cancel-delete-modules">Cancelar</button>',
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
    $(document).on("click", ".cancel-delete-modules", function () {
        $("#toast-container .toast").last().remove();
        toastr.info("Exclusão cancelada.");

        setTimeout(() => {
            $("#toast-container .toast").last().fadeOut("slow", function () {
                $(this).remove();
            });
        }, 2000);
    });

    // Confirmar exclusão
    $(document).on("click", ".confirm-delete-modules", function () {
        const moduleId = $(this).data("id");

        $.post(`${baseUrl}/admin/modulos/${moduleId}/deletar`, { id: moduleId }, function (response) {
            toastr.clear($("#toast-container .toast").last()); // fecha o toast de confirmação
            if (response && response.success) {
                toastr.success(response.message || "Módulo excluído com sucesso!");
                setTimeout(() => location.reload(), 800);
            } else {
                toastr.error(response.error || response.message || "Erro ao excluir módulo.");
            }
        }, "json").fail(function () {
            toastr.error("Erro de comunicação ao excluir módulo.");
        });
    });

});
