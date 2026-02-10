/* global $, toastr */
(function ($) {
    "use strict";

    $(function () {
        // Enable Bootstrap tooltips
        $('[data-toggle="tooltip"]').tooltip();

        // Init DataTables if you decide to add tables (like history, notes, etc.)
        if ($("#studentHistoryTable").length) {
            $("#studentHistoryTable").DataTable({
                language: { url: "//cdn.datatables.net/plug-ins/1.10.25/i18n/Portuguese-Brasil.json" },
                responsive: true,
                pageLength: 10,
                order: [[0, "desc"]]
            });
        }
    });

    // ===========================
    // Helper notifications
    // ===========================
    function notifySuccess(msg) {
        if (typeof toastr !== "undefined") { toastr.success(msg); } else { console.error(msg); }
    }
    function notifyError(msg) {
        if (typeof toastr !== "undefined") { toastr.error(msg); } else { console.error(msg); }
    }
    function notifyInfo(msg) {
        if (typeof toastr !== "undefined") { toastr.info(msg); } else { console.info(msg); }
    }

    // ===========================
    // Delete student directly from view page
    // ===========================
    $(document).on("click", "#btnDeleteStudent", function () {
        var id = $(this).data("id");
        var name = $(this).data("name") || "este aluno";
        if (!id) {
            return notifyError("ID do aluno inválido.");
        }
        if (!confirm("Confirma excluir " + name + "?")) {
            return;
        }

        var csrf = $("input[name='csrf']");
        var data = {};
        if (csrf.length) {
            data[csrf.attr("name")] = csrf.val();
        }

        $.post(url("/painel/alunos/excluir/" + id), data)
            .done(function (res) {
                try { res = (typeof res === "object") ? res : JSON.parse(res); } catch (e) { res = {}; }
                if (res.success) {
                    notifySuccess("Aluno excluído com sucesso.");
                    setTimeout(function () { window.location.href = url("/painel/alunos"); }, 800);
                } else {
                    notifyError(res.error || "Falha ao excluir aluno.");
                }
            })
            .fail(function () {
                notifyError("Falha de comunicação com o servidor.");
            });
    });

    // ===========================
    // Progress bar animation
    // ===========================
    function animateProgressBar($bar) {
        var target = parseInt($bar.attr("aria-valuenow") || "0", 10);
        target = isNaN(target) ? 0 : target;
        $bar.css("width", "0%");
        $bar.text("0%");
        $bar.animate({ width: target + "%" }, {
            duration: 1000,
            step: function (now) {
                $bar.text(Math.floor(now) + "%");
            },
            complete: function () {
                $bar.text(target + "%");
            }
        });
    }

    $(function () {
        $(".progress-bar[aria-valuenow]").each(function () {
            animateProgressBar($(this));
        });
    });

    // ===========================
    // URL helper
    // ===========================
    function url(path) {
        path = path || "/";
        if (/^https?:\/\//i.test(path)) return path;
        return window.location.origin + path;
    }

})(jQuery);
