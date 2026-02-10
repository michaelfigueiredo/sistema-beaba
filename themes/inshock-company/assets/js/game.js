// path: themes/inshock-company/assets/js/game.js
/* global $, toastr, baseUrl */
(function ($) {
    "use strict";

    // ===========================
    // DataTables defaults
    // ===========================
    var dtOpts = {
        language: { url: "//cdn.datatables.net/plug-ins/1.10.25/i18n/Portuguese-Brasil.json" },
        responsive: true,
        pageLength: 25,
        order: [[0, "asc"]]
    };

    $(function () {
        // Inicializa DataTable na listagem
        if ($("#gameStudentsTable").length) {
            $("#gameStudentsTable").DataTable(dtOpts);
        }

        // Inicializa tooltips
        $('[data-toggle="tooltip"]').tooltip();

        // Carrega historico de rendimentos na aba
        if ($("#yields_container").length) {
            loadYieldsHistory();
        }

        // Calcula total de investimentos ao digitar
        $("#inv_renda_fixa, #inv_multimercado, #inv_renda_variavel, #inv_cambial").on("input", function () {
            updateInvestmentTotal();
        });
    });

    // ===========================
    // Filtros da listagem
    // ===========================
    $(document).on("change", "#filter-classroom", function () {
        filterTable();
    });

    $(document).on("input", "#filter-search", function () {
        filterTable();
    });

    $(document).on("change", "#filter-status", function () {
        filterTable();
    });

    function filterTable() {
        var classroom = $("#filter-classroom").val().toLowerCase();
        var search = $("#filter-search").val().toLowerCase();
        var status = $("#filter-status").val();

        $("#gameStudentsTable tbody tr").each(function () {
            var $row = $(this);
            var rowClassroom = ($row.data("classroom") || "").toLowerCase();
            var rowName = ($row.data("name") || "").toLowerCase();
            var rowStatus = $row.data("status") || "";

            var showClassroom = !classroom || rowClassroom === classroom;
            var showSearch = !search || rowName.indexOf(search) !== -1;
            var showStatus = !status || rowStatus === status;

            if (showClassroom && showSearch && showStatus) {
                $row.show();
            } else {
                $row.hide();
            }
        });
    }

    // ===========================
    // Modal Credito Rapido
    // ===========================
    $(document).on("click", ".btn-quick-credit", function () {
        var studentId = $(this).data("id");
        var studentName = $(this).data("name");

        $("#quick_credit_student_id").val(studentId);
        $("#quick_credit_student_name").text(studentName);
        $("#quick_credit_amount").val("");
        $("#quick_credit_reason").val("");

        $("#quickCreditModal").modal("show");
    });

    $(document).on("submit", "#quickCreditForm", function (e) {
        e.preventDefault();

        var studentId = $("#quick_credit_student_id").val();
        var amount = parseFloat($("#quick_credit_amount").val());
        var reason = $("#quick_credit_reason").val();

        if (!studentId || !amount || amount <= 0) {
            return notifyError("Preencha todos os campos corretamente.");
        }

        $.ajax({
            url: baseUrl + "/painel/game/wallet/credit",
            type: "POST",
            dataType: "json",
            data: {
                student_id: studentId,
                amount: amount,
                reason: reason
            },
            success: function (res) {
                if (res && res.success) {
                    $("#quickCreditModal").modal("hide");
                    notifySuccess(res.message || "Credito realizado com sucesso!");
                    setTimeout(function () {
                        window.location.reload();
                    }, 800);
                } else {
                    notifyError(res.error || res.message || "Erro ao creditar.");
                }
            },
            error: function () {
                notifyError("Falha de comunicacao com o servidor.");
            }
        });
    });

    // ===========================
    // Creditar Carteira (Pagina de detalhes)
    // ===========================
    $(document).on("submit", "#creditWalletForm", function (e) {
        e.preventDefault();

        var studentId = $("#student_id").val();
        var amount = parseFloat($("#credit_amount").val());
        var reason = $("#credit_reason").val();

        if (!studentId || !amount || amount <= 0) {
            return notifyError("Preencha todos os campos corretamente.");
        }

        $.ajax({
            url: baseUrl + "/painel/game/wallet/credit",
            type: "POST",
            dataType: "json",
            data: {
                student_id: studentId,
                amount: amount,
                reason: reason
            },
            success: function (res) {
                if (res && res.success) {
                    notifySuccess(res.message || "Credito realizado com sucesso!");
                    updateBalanceDisplay(res.new_balance);
                    $("#credit_amount").val("");
                    $("#credit_reason").val("");
                } else {
                    notifyError(res.error || res.message || "Erro ao creditar.");
                }
            },
            error: function () {
                notifyError("Falha de comunicacao com o servidor.");
            }
        });
    });

    // ===========================
    // Debitar Carteira
    // ===========================
    $(document).on("submit", "#debitWalletForm", function (e) {
        e.preventDefault();

        var studentId = $("#student_id").val();
        var amount = parseFloat($("#debit_amount").val());
        var reason = $("#debit_reason").val();

        if (!studentId || !amount || amount <= 0) {
            return notifyError("Preencha todos os campos corretamente.");
        }

        $.ajax({
            url: baseUrl + "/painel/game/wallet/debit",
            type: "POST",
            dataType: "json",
            data: {
                student_id: studentId,
                amount: amount,
                reason: reason
            },
            success: function (res) {
                if (res && res.success) {
                    notifySuccess(res.message || "Debito realizado com sucesso!");
                    updateBalanceDisplay(res.new_balance);
                    $("#debit_amount").val("");
                    $("#debit_reason").val("");
                } else {
                    notifyError(res.error || res.message || "Erro ao debitar.");
                }
            },
            error: function () {
                notifyError("Falha de comunicacao com o servidor.");
            }
        });
    });

    // ===========================
    // Adicionar Ativo
    // ===========================
    $(document).on("change", "#add_asset_select", function () {
        var $selected = $(this).find("option:selected");
        var price = $selected.data("price");
        var yieldVal = $selected.data("yield");

        if (price && yieldVal !== undefined) {
            $("#preview_price").text("D$ " + formatNumber(price));
            $("#preview_yield").text(yieldVal);
            $("#add_asset_preview").show();
        } else {
            $("#add_asset_preview").hide();
        }
    });

    $(document).on("submit", "#addAssetForm", function (e) {
        e.preventDefault();

        var studentId = $("#student_id").val();
        var boardPositionId = $("#add_asset_select").val();

        if (!studentId || !boardPositionId) {
            return notifyError("Selecione um ativo.");
        }

        $.ajax({
            url: baseUrl + "/painel/game/assets/add",
            type: "POST",
            dataType: "json",
            data: {
                student_id: studentId,
                board_position_id: boardPositionId
            },
            success: function (res) {
                if (res && res.success) {
                    $("#addAssetModal").modal("hide");
                    notifySuccess(res.message || "Ativo adicionado com sucesso!");
                    setTimeout(function () {
                        window.location.reload();
                    }, 800);
                } else {
                    notifyError(res.error || res.message || "Erro ao adicionar ativo.");
                }
            },
            error: function () {
                notifyError("Falha de comunicacao com o servidor.");
            }
        });
    });

    // ===========================
    // Remover Ativo
    // ===========================
    $(document).on("click", ".btn-remove-asset", function () {
        var assetId = $(this).data("id");
        var assetName = $(this).data("name");

        $("#remove_asset_id").val(assetId);
        $("#remove_asset_name").text(assetName);

        $("#removeAssetModal").modal("show");
    });

    $(document).on("submit", "#removeAssetForm", function (e) {
        e.preventDefault();

        var studentId = $("#student_id").val();
        var assetId = $("#remove_asset_id").val();

        if (!studentId || !assetId) {
            return notifyError("Dados invalidos.");
        }

        $.ajax({
            url: baseUrl + "/painel/game/assets/remove",
            type: "POST",
            dataType: "json",
            data: {
                student_id: studentId,
                asset_id: assetId
            },
            success: function (res) {
                if (res && res.success) {
                    $("#removeAssetModal").modal("hide");
                    notifySuccess(res.message || "Ativo removido com sucesso!");
                    // Remove linha da tabela
                    $("tr[data-asset-id='" + assetId + "']").fadeOut(300, function () {
                        $(this).remove();
                    });
                } else {
                    notifyError(res.error || res.message || "Erro ao remover ativo.");
                }
            },
            error: function () {
                notifyError("Falha de comunicacao com o servidor.");
            }
        });
    });

    // ===========================
    // Transferir Ativo
    // ===========================
    $(document).on("click", ".btn-transfer-asset", function () {
        var assetId = $(this).data("id");
        var assetName = $(this).data("name");

        $("#transfer_asset_id").val(assetId);
        $("#transfer_asset_name").text(assetName);
        $("#transfer_to_student").val("");

        $("#transferAssetModal").modal("show");
    });

    $(document).on("submit", "#transferAssetForm", function (e) {
        e.preventDefault();

        var assetId = $("#transfer_asset_id").val();
        var fromStudentId = $("#student_id").val();
        var toStudentId = $("#transfer_to_student").val();

        if (!assetId || !fromStudentId || !toStudentId) {
            return notifyError("Selecione um aluno destino.");
        }

        $.ajax({
            url: baseUrl + "/painel/game/assets/transfer",
            type: "POST",
            dataType: "json",
            data: {
                asset_id: assetId,
                from_student_id: fromStudentId,
                to_student_id: toStudentId
            },
            success: function (res) {
                if (res && res.success) {
                    $("#transferAssetModal").modal("hide");
                    notifySuccess(res.message || "Ativo transferido com sucesso!");
                    // Remove linha da tabela
                    $("tr[data-asset-id='" + assetId + "']").fadeOut(300, function () {
                        $(this).remove();
                    });
                } else {
                    notifyError(res.error || res.message || "Erro ao transferir ativo.");
                }
            },
            error: function () {
                notifyError("Falha de comunicacao com o servidor.");
            }
        });
    });

    // ===========================
    // Atualizar Investimentos
    // ===========================
    $(document).on("submit", "#investmentsForm", function (e) {
        e.preventDefault();

        var studentId = $("#student_id").val();
        var rendaFixa = parseFloat($("#inv_renda_fixa").val()) || 0;
        var multimercado = parseFloat($("#inv_multimercado").val()) || 0;
        var rendaVariavel = parseFloat($("#inv_renda_variavel").val()) || 0;
        var cambial = parseFloat($("#inv_cambial").val()) || 0;

        if (!studentId) {
            return notifyError("Dados invalidos.");
        }

        // Validar valores negativos
        if (rendaFixa < 0 || multimercado < 0 || rendaVariavel < 0 || cambial < 0) {
            return notifyError("Valores de investimento nao podem ser negativos.");
        }

        $.ajax({
            url: baseUrl + "/painel/game/investments/update",
            type: "POST",
            dataType: "json",
            data: {
                student_id: studentId,
                renda_fixa: rendaFixa,
                multimercado: multimercado,
                renda_variavel: rendaVariavel,
                cambial: cambial
            },
            success: function (res) {
                if (res && res.success) {
                    notifySuccess(res.message || "Investimentos atualizados com sucesso!");
                    updateInvestedDisplay(res.new_total);
                } else {
                    notifyError(res.error || res.message || "Erro ao atualizar investimentos.");
                }
            },
            error: function () {
                notifyError("Falha de comunicacao com o servidor.");
            }
        });
    });

    function updateInvestmentTotal() {
        var rendaFixa = parseFloat($("#inv_renda_fixa").val()) || 0;
        var multimercado = parseFloat($("#inv_multimercado").val()) || 0;
        var rendaVariavel = parseFloat($("#inv_renda_variavel").val()) || 0;
        var cambial = parseFloat($("#inv_cambial").val()) || 0;

        var total = rendaFixa + multimercado + rendaVariavel + cambial;
        $("#inv_total_display").text("D$ " + formatNumber(total));
    }

    // ===========================
    // Filtro de Historico
    // ===========================
    $(document).on("change", "#history_filter", function () {
        var type = $(this).val();
        var studentId = $("#student_id").val();

        if (!studentId) return;

        $("#history_container").html('<div class="text-center py-3"><div class="spinner-border text-primary" role="status"></div></div>');

        $.ajax({
            url: baseUrl + "/painel/game/transactions/history",
            type: "GET",
            dataType: "json",
            data: {
                student_id: studentId,
                type: type,
                limit: 100
            },
            success: function (res) {
                if (res && res.success) {
                    renderHistoryTable(res.history);
                } else {
                    $("#history_container").html('<div class="text-center py-3 text-danger">Erro ao carregar historico.</div>');
                }
            },
            error: function () {
                $("#history_container").html('<div class="text-center py-3 text-danger">Falha de comunicacao.</div>');
            }
        });
    });

    function renderHistoryTable(history) {
        if (!history || history.length === 0) {
            $("#history_container").html('<div class="text-center py-5"><span class="material-icons text-muted" style="font-size: 64px;">history</span><p class="text-muted mt-2">Nenhum historico encontrado.</p></div>');
            return;
        }

        var typeLabels = {
            "dice_roll": '<span class="badge badge-primary">Dados</span>',
            "buy_asset": '<span class="badge badge-success">Compra</span>',
            "collect_income": '<span class="badge badge-info">Coleta</span>',
            "week_advance": '<span class="badge badge-secondary">Semana</span>',
            "luck_event": '<span class="badge badge-warning">Sorte</span>',
            "setback_event": '<span class="badge badge-danger">Reves</span>',
            "invest_fund": '<span class="badge badge-dark">Invest.</span>',
            "admin_credit": '<span class="badge badge-success">Credito Admin</span>',
            "admin_debit": '<span class="badge badge-danger">Debito Admin</span>',
            "admin_add_asset": '<span class="badge badge-info">Ativo Add</span>',
            "admin_remove_asset": '<span class="badge badge-warning">Ativo Rem</span>',
            "admin_transfer_asset_out": '<span class="badge badge-secondary">Transf. Saida</span>',
            "admin_transfer_asset_in": '<span class="badge badge-secondary">Transf. Entrada</span>',
            "admin_update_investments": '<span class="badge badge-dark">Invest. Admin</span>'
        };

        var html = '<table class="table table-striped table-sm"><thead><tr><th>Tipo</th><th>Descricao</th><th>Semana</th><th>Saldo Antes</th><th>Saldo Depois</th><th>Data/Hora</th></tr></thead><tbody>';

        history.forEach(function (item) {
            var label = typeLabels[item.type] || '<span class="badge badge-light">' + item.type + '</span>';
            var createdAt = item.created_at ? formatDateTime(item.created_at) : "-";

            html += '<tr>';
            html += '<td>' + label + '</td>';
            html += '<td>' + escapeHtml(item.description) + '</td>';
            html += '<td>' + item.week + '</td>';
            html += '<td>D$ ' + formatNumber(item.balance_before) + '</td>';
            html += '<td>D$ ' + formatNumber(item.balance_after) + '</td>';
            html += '<td>' + createdAt + '</td>';
            html += '</tr>';
        });

        html += '</tbody></table>';
        $("#history_container").html(html);
    }

    // ===========================
    // Historico de Rendimentos (Cron)
    // ===========================
    function loadYieldsHistory() {
        var studentId = $("#student_id").val();

        if (!studentId) {
            $("#yields_container").html('<div class="text-center py-3 text-muted">ID do aluno nao encontrado.</div>');
            return;
        }

        $.ajax({
            url: baseUrl + "/painel/game/yields/history",
            type: "GET",
            dataType: "json",
            data: {
                student_id: studentId,
                limit: 30
            },
            success: function (res) {
                if (res && res.success) {
                    renderYieldsTable(res.history);
                } else {
                    $("#yields_container").html('<div class="text-center py-3 text-danger">Erro ao carregar rendimentos.</div>');
                }
            },
            error: function () {
                $("#yields_container").html('<div class="text-center py-3 text-danger">Falha de comunicacao.</div>');
            }
        });
    }

    function renderYieldsTable(history) {
        if (!history || history.length === 0) {
            $("#yields_container").html('<div class="text-center py-5"><span class="material-icons text-muted" style="font-size: 64px;">show_chart</span><p class="text-muted mt-2">Nenhum rendimento registrado ainda.</p><small class="text-muted">Os rendimentos sao calculados diariamente pela cron.</small></div>');
            return;
        }

        var html = '<table class="table table-striped table-sm"><thead><tr><th>Semana</th><th>Rendimento Ativos</th><th>Rendimento Fundos</th><th>Total</th><th>Data</th></tr></thead><tbody>';

        history.forEach(function (item) {
            var assetIncome = item.asset_income || 0;
            var fundIncome = item.fund_income || 0;
            var total = assetIncome + fundIncome;
            var createdAt = item.created_at ? formatDateTime(item.created_at) : "-";

            html += '<tr>';
            html += '<td>Semana ' + item.week + '</td>';
            html += '<td class="text-success">D$ ' + formatNumber(assetIncome) + '</td>';
            html += '<td class="text-info">D$ ' + formatNumber(fundIncome) + '</td>';
            html += '<td class="font-weight-bold">D$ ' + formatNumber(total) + '</td>';
            html += '<td>' + createdAt + '</td>';
            html += '</tr>';
        });

        html += '</tbody></table>';
        $("#yields_container").html(html);
    }

    // ===========================
    // Helpers
    // ===========================
    function updateBalanceDisplay(balance) {
        $("#display-balance").text("D$ " + formatNumber(balance));
    }

    function updateInvestedDisplay(invested) {
        $("#display-invested").text("D$ " + formatNumber(invested));
        $("#inv_total_display").text("D$ " + formatNumber(invested));
    }

    function formatNumber(num) {
        return parseFloat(num).toLocaleString("pt-BR", { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }

    function formatDateTime(dateStr) {
        if (!dateStr) return "-";
        var date = new Date(dateStr);
        var day = String(date.getDate()).padStart(2, "0");
        var month = String(date.getMonth() + 1).padStart(2, "0");
        var year = date.getFullYear();
        var hours = String(date.getHours()).padStart(2, "0");
        var minutes = String(date.getMinutes()).padStart(2, "0");
        return day + "/" + month + "/" + year + " " + hours + ":" + minutes;
    }

    function escapeHtml(text) {
        if (!text) return "";
        var div = document.createElement("div");
        div.appendChild(document.createTextNode(text));
        return div.innerHTML;
    }

    function notifySuccess(msg) {
        if (typeof toastr !== "undefined") {
            toastr.success(msg);
        } else {
            console.error(msg);
        }
    }

    function notifyError(msg) {
        if (typeof toastr !== "undefined") {
            toastr.error(msg);
        } else {
            console.error(msg);
        }
        return false;
    }

})(jQuery);
