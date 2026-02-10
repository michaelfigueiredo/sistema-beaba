$(document).ready(function () {

    // DataTable para Ativos do Tabuleiro
    $('#assetsTable').DataTable({
        language: { url: "//cdn.datatables.net/plug-ins/1.10.25/i18n/Portuguese-Brasil.json" },
        responsive: true,
        pageLength: 25,
        order: [[0, 'asc']]
    });

    // DataTable para Fundos
    $('#fundsTable').DataTable({
        language: { url: "//cdn.datatables.net/plug-ins/1.10.25/i18n/Portuguese-Brasil.json" },
        responsive: true,
        pageLength: 10,
        order: [[0, 'asc']],
        paging: false,
        searching: false
    });

    // ========================================
    // ATIVOS DO TABULEIRO
    // ========================================

    // Novo ativo
    $("#btnAddAsset").on("click", function () {
        $("#assetForm")[0].reset();
        $("#assetForm").data("action", "create");
        $("#asset_id").val("");
        $("#position").prop("disabled", false);
        $("#assetModal .modal-title").text("Novo Ativo do Tabuleiro");
        $("#assetModal").modal("show");
    });

    // Toggle campos de preço/rendimento baseado no tipo
    $("#type").on("change", function () {
        const type = $(this).val();
        if (type === "ativo") {
            $("#assetFields").show();
            $("#purchase_price").prop("required", true);
            $("#weekly_yield_percent").prop("required", true);
        } else {
            $("#assetFields").show();
            $("#purchase_price").prop("required", false);
            $("#weekly_yield_percent").prop("required", false);
        }
    });

    // Carregar ativo para edição
    $(document).on("click", ".edit-asset", function () {
        const assetId = $(this).data("id");
        $("#assetForm").data("action", "update");

        $.post(`${baseUrl}/admin/game/ativos/${assetId}/carregar`, function (response) {
            if (response && response.success && response.asset) {
                $("#asset_id").val(response.asset.position);
                $("#position").val(response.asset.position).prop("disabled", true);
                $("#type").val(response.asset.type).trigger("change");
                $("#name").val(response.asset.name);
                $("#icon").val(response.asset.icon || "");
                $("#category").val(response.asset.category || "");
                $("#purchase_price").val(response.asset.purchase_price || "");
                $("#weekly_yield_percent").val(response.asset.weekly_yield_percent || "");

                $("#assetModal .modal-title").text("Editar Ativo do Tabuleiro");
                $("#assetModal").modal("show");
            } else {
                toastr.error(response.error || "Falha ao carregar ativo.");
            }
        }, "json").fail(function () {
            toastr.error("Erro de comunicação ao carregar ativo.");
        });
    });

    // Salvar ativo (criar/atualizar)
    $("#assetForm").on("submit", function (e) {
        e.preventDefault();

        // Validação frontend
        const type = $("#type").val();
        const name = $("#name").val().trim();
        const position = $("#position").val();

        if (!position && $(this).data("action") === "create") {
            toastr.error("A posição é obrigatória.");
            return false;
        }

        if (!type) {
            toastr.error("O tipo é obrigatório.");
            return false;
        }

        if (!name) {
            toastr.error("O nome é obrigatório.");
            return false;
        }

        if (type === "ativo") {
            const price = parseFloat($("#purchase_price").val());
            const yieldPercent = $("#weekly_yield_percent").val();

            if (!price || price <= 0) {
                toastr.error("O preço de compra é obrigatório para ativos.");
                return false;
            }

            if (yieldPercent === "" || yieldPercent === null) {
                toastr.error("O rendimento semanal é obrigatório para ativos.");
                return false;
            }
        }

        let urlAction = `${baseUrl}/admin/game/ativos/criar`;
        if ($(this).data("action") === "update") {
            urlAction = `${baseUrl}/admin/game/ativos/${$("#asset_id").val()}/editar`;
        }

        // Habilita temporariamente o campo position para envio
        $("#position").prop("disabled", false);

        const payload = $(this).serializeArray();

        $.post(urlAction, payload, function (response) {
            if (response && response.success) {
                toastr.success(response.message || "Ativo salvo com sucesso!");
                $("#assetModal").modal("hide");
                setTimeout(() => location.reload(), 800);
            } else {
                toastr.error(response.error || response.message || "Erro ao salvar ativo.");
            }
        }, "json").fail(function () {
            toastr.error("Erro de comunicação ao salvar ativo.");
        });
    });

    // Solicitar exclusão de ativo
    $(document).on("click", ".delete-asset", function () {
        const assetId = $(this).data("id");
        const assetName = $(this).data("name");

        toastr.warning(
            'Deseja realmente excluir o ativo <b>' + (assetName || ('Posição #' + assetId)) + '</b>?<br><br>' +
            '<small class="text-muted">Se algum aluno possuir este ativo, a exclusão será bloqueada.</small><br><br>' +
            '<button type="button" class="btn btn-danger btn-sm confirm-delete-asset" data-id="' + assetId + '">Sim, excluir</button> ' +
            '<button type="button" class="btn btn-secondary btn-sm cancel-delete-asset">Cancelar</button>',
            'Confirmação',
            {
                timeOut: 0,
                extendedTimeOut: 0,
                closeButton: true,
                tapToDismiss: false
            }
        );
    });

    // Cancelar exclusão de ativo
    $(document).on("click", ".cancel-delete-asset", function () {
        $("#toast-container .toast").last().remove();
        toastr.info("Exclusão cancelada.");
        setTimeout(() => {
            $("#toast-container .toast").last().fadeOut("slow", function () {
                $(this).remove();
            });
        }, 2000);
    });

    // Confirmar exclusão de ativo
    $(document).on("click", ".confirm-delete-asset", function () {
        const assetId = $(this).data("id");

        $.post(`${baseUrl}/admin/game/ativos/${assetId}/deletar`, { id: assetId }, function (response) {
            toastr.clear($("#toast-container .toast").last());
            if (response && response.success) {
                toastr.success(response.message || "Ativo excluído com sucesso!");
                setTimeout(() => location.reload(), 800);
            } else {
                toastr.error(response.error || response.message || "Erro ao excluir ativo.");
            }
        }, "json").fail(function () {
            toastr.error("Erro de comunicação ao excluir ativo.");
        });
    });

    // ========================================
    // FUNDOS DE INVESTIMENTO
    // ========================================

    // Carregar fundo para edição
    $(document).on("click", ".edit-fund", function () {
        const fundId = $(this).data("id");

        $.post(`${baseUrl}/admin/game/fundos/${fundId}/carregar`, function (response) {
            if (response && response.success && response.fund) {
                $("#fund_id").val(response.fund.id);
                $("#fund_slug").val(response.fund.slug);
                $("#fund_name").val(response.fund.name);
                $("#fund_description").val(response.fund.description || "");
                $("#min_yield_percent").val(response.fund.min_yield_percent);
                $("#max_yield_percent").val(response.fund.max_yield_percent);
                $("#risk_level").val(response.fund.risk_level || 1);

                $("#fundModal .modal-title").text("Editar Fundo: " + response.fund.name);
                $("#fundModal").modal("show");
            } else {
                toastr.error(response.error || "Falha ao carregar fundo.");
            }
        }, "json").fail(function () {
            toastr.error("Erro de comunicação ao carregar fundo.");
        });
    });

    // Salvar fundo
    $("#fundForm").on("submit", function (e) {
        e.preventDefault();

        // Validação frontend
        const name = $("#fund_name").val().trim();
        const minYield = parseFloat($("#min_yield_percent").val());
        const maxYield = parseFloat($("#max_yield_percent").val());

        if (!name) {
            toastr.error("O nome do fundo é obrigatório.");
            return false;
        }

        if (isNaN(minYield)) {
            toastr.error("O rendimento mínimo é obrigatório.");
            return false;
        }

        if (isNaN(maxYield)) {
            toastr.error("O rendimento máximo é obrigatório.");
            return false;
        }

        if (minYield > maxYield) {
            toastr.error("O rendimento mínimo não pode ser maior que o máximo.");
            return false;
        }

        const fundId = $("#fund_id").val();
        const urlAction = `${baseUrl}/admin/game/fundos/${fundId}/editar`;

        const payload = $(this).serializeArray();

        $.post(urlAction, payload, function (response) {
            if (response && response.success) {
                toastr.success(response.message || "Fundo atualizado com sucesso!");
                $("#fundModal").modal("hide");
                setTimeout(() => location.reload(), 800);
            } else {
                toastr.error(response.error || response.message || "Erro ao atualizar fundo.");
            }
        }, "json").fail(function () {
            toastr.error("Erro de comunicação ao atualizar fundo.");
        });
    });

});
