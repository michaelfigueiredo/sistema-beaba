/* global $, toastr */
(function ($) {
    "use strict";

    // ===========================
    // DataTables (mesmo estilo base)
    // ===========================
    // var dtOpts = {
    //     language: { url: "//cdn.datatables.net/plug-ins/1.10.25/i18n/Portuguese-Brasil.json" },
    //     responsive: true,
    //     pageLength: 10,
    //     order: [[0, 'desc']]
    // };

    // $(function () {
    //     if ($('#studentsTableView').length) {
    //         $('#studentsTableView').DataTable(dtOpts);
    //     }
    //     if ($('#rankingTableView').length) {
    //         $('#rankingTableView').DataTable(dtOpts);
    //     }
    //     $('[data-toggle="tooltip"]').tooltip();
    // });

    // ===========================
    // Importação de Alunos (AJAX)
    // ===========================
    $(document).on("submit", "#importStudentsForm", function (e) {
        e.preventDefault();

        var $form = $(this);
        var url = $form.data("url");
        var file = $("#students_file")[0].files[0];

        if (!file) {
            return showImportError("Selecione um arquivo para importar.");
        }

        // Monta FormData preservando o arquivo e demais campos
        var formData = new FormData($form[0]);

        // Exibe progresso
        toggleProgress(true, 0);
        showImportInfo("Enviando arquivo...");

        $.ajax({
            url: url,
            method: "POST",
            data: formData,
            processData: false,
            contentType: false,
            xhr: function () {
                var xhr = new window.XMLHttpRequest();
                xhr.upload.addEventListener("progress", function (evt) {
                    if (evt.lengthComputable) {
                        var percent = Math.round((evt.loaded / evt.total) * 100);
                        toggleProgress(true, percent);
                    }
                }, false);
                return xhr;
            }
        })
        .done(function (res) {
            try { res = (typeof res === 'object') ? res : JSON.parse(res); } catch (e) {}

            if (res && res.success) {
                hideImportAlerts();
                toggleProgress(false, 0);
                $("#importStudentsModal").modal("hide");

                if (typeof toastr !== "undefined") {
                    toastr.success(res.message || "Importação concluída.");
                } else {
                    console.error("Importação concluída.");
                }

                // Recarrega a página para refletir novos alunos
                setTimeout(function () { window.location.reload(); }, 800);
            } else {
                var msg = (res && (res.error || res.message)) || "Falha ao importar arquivo.";
                showImportError(msg);
                toggleProgress(false, 0);
            }
        })
        .fail(function () {
            showImportError("Falha de comunicação com o servidor.");
            toggleProgress(false, 0);
        });
    });

    // ===========================
    // Helpers de UI (importação)
    // ===========================
    function toggleProgress(show, percent) {
        var $wrap = $("#importProgress");
        var $bar = $wrap.find(".progress-bar");
        if (show) {
            $wrap.removeClass("d-none");
            $bar.css("width", (percent || 0) + "%").attr("aria-valuenow", percent || 0);
        } else {
            $wrap.addClass("d-none");
            $bar.css("width", "0%").attr("aria-valuenow", 0);
        }
    }

    function showImportError(msg) {
        $("#importInfo").addClass("d-none");
        $("#importError").removeClass("d-none").find(".alert-text").text(msg);
        if (typeof toastr !== "undefined") {
            toastr.error(msg);
        }
        return false;
    }

    function showImportInfo(msg) {
        $("#importError").addClass("d-none");
        $("#importInfo").removeClass("d-none").find(".alert-text").text(msg);
        if (typeof toastr !== "undefined") {
            toastr.info(msg);
        }
    }

    function hideImportAlerts() {
        $("#importError, #importInfo").addClass("d-none").find(".alert-text").text("");
    }

})(jQuery);
