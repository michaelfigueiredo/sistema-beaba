/* global $, toastr */

// Lógica da página de Planos (CRUD via AJAX)
// Observa o mesmo padrão de Licenças/Usuários do projeto.

$(document).ready(function () {
    // DataTable
    $('#plansTable').DataTable({
        language: { url: "//cdn.datatables.net/plug-ins/1.10.25/i18n/Portuguese-Brasil.json" },
        responsive: true,
        pageLength: 10,
        order: [[0, 'desc']]
    });

    // Novo Plano
    $("#btnAddPlan").on("click", function () {
        $("#planForm")[0].reset();
        $("#plan_id").val("");
        $("#planModal .modal-title").text("Novo Plano");
        $("#planModal").modal("show");
        $("#planForm").data("action", "create");

        // Mantém o foco no primeiro campo
        setTimeout(() => $("#name").trigger("focus"), 200);
    });

    // Editar Plano
    $(document).on("click", ".edit-plan", function () {
        const planId = $(this).data("id");
        if (!planId) {
            toastr.error("Plano inválido.");
            return;
        }

        // Carrega dados do plano (preenche modal)
        $.post(`${baseUrl}/admin/planos/${planId}/carregar`, { id: planId }, function (response) {
            if (!response || response.error) {
                toastr.error(response?.error || "Falha ao carregar plano.");
                return;
            }

            const p = response.plan || {};
            $("#plan_id").val(p.id || planId);
            $("#name").val(p.name || "");
            $("#price").val(p.price || "0,00"); // backend já envia em pt-BR
            $("#students").val(p.students || 0);
            $("#status").val(p.status || "inactive"); 

            $("#planModal .modal-title").text("Editar Plano");
            $("#planModal").modal("show");
            $("#planForm").data("action", "update");

        }, "json").fail(function () {
            toastr.error("Erro de comunicação ao carregar plano.");
        });
    });

    // Salvar Plano
    $("#planForm").on("submit", function (e) {
        e.preventDefault();

        // Decide endpoint com base no action
        let urlAction = `${baseUrl}/admin/planos/criar`;
        if($(this).data("action") == "update") urlAction = `${baseUrl}/admin/planos/${$("#plan_id").val()}/editar`;

        // Garante inclusão do CSRF no payload
        const payload = $(this).serializeArray();
        $.post(urlAction , payload, function (response) {
            if (response.success) {
                toastr.success(response.message || "Plano salvo com sucesso!");
                $("#planModal").modal("hide");
                setTimeout(() => location.reload(), 800);
            } else {
                toastr.error(response.error || "Erro ao salvar plano.");
            }
        }, "json");
    });

    // Excluir Plano (confirmação via toast)
    $(document).on("click", ".delete-plan", function () {
        const planId = $(this).data("id");
        const planName = $(this).data("name") || "";

        if (!planId) {
            toastr.error("Plano inválido.");
            return;
        }

        // Toast customizado com botões de ação
        toastr.warning(
            'Deseja realmente excluir o plano <b>' + planName + '</b>? <br><br>' +
            '<button type="button" class="btn btn-danger btn-sm confirm-delete-plan" data-id="' + planId + '">Sim, excluir</button> ' +
            '<button type="button" class="btn btn-secondary btn-sm cancel-delete-plan">Cancelar</button>',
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
    $(document).on("click", ".cancel-delete-plan", function () {
        $("#toast-container .toast").last().remove();
        toastr.info("Exclusão cancelada.");

        setTimeout(() => {
            $("#toast-container .toast").last().fadeOut("slow", function () {
                $(this).remove();
            });
        }, 2000);
    });

    // Confirmar exclusão
    $(document).on("click", ".confirm-delete-plan", function () {
        const planId = $(this).data("id");
        $.post(`${baseUrl}/admin/planos/${planId}/deletar`, { id: planId }, function (response) {
            // Limpa o último toast (confirmação)
            toastr.clear($("#toast-container .toast").last());

            if (response && response.error) {
                toastr.error(response.error || "Erro ao excluir plano.");
                return;
            }

            toastr.success(response?.message || "Plano excluído!");
            setTimeout(() => location.reload(), 800);

        }, "json").fail(function () {
            toastr.error("Erro de comunicação ao excluir plano.");
        });
    });
});
