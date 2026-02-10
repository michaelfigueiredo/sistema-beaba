// path: public/assets/js/students.js
/* global $, toastr */
(function ($) {
    "use strict";

    // ===========================
    // DataTables defaults
    // ===========================
    var dtOpts = {
        language: { url: "//cdn.datatables.net/plug-ins/1.10.25/i18n/Portuguese-Brasil.json" },
        responsive: true,
        pageLength: 10,
        order: [[0, "desc"]]
    };

    $(function () {
        // Listing page
        if ($("#studentsTable").length) {
            $("#studentsTable").DataTable(dtOpts);
        }

        // Details page (if you render extra tables there)
        if ($("#studentsTableView").length) {
            $("#studentsTableView").DataTable(dtOpts);
        }
        if ($("#rankingTableView").length) {
            $("#rankingTableView").DataTable(dtOpts);
        }

        $('[data-toggle="tooltip"]').tooltip();
    });

    function resetStudentForm() {
        var $form = $("#studentForm")[0];
        if ($form) $form.reset();
        $("#student_id").val("");
        $("#student_updated_at").text("");

        // Limpar dados do responsável
        $("#guardian_name").val("");
        $("#guardian_email").val("");
        $("#guardian_whatsapp").val("");
    }

    // ===========================
    // Create flow
    // ===========================
    $(document).on("click", "#btnAddStudent", function () {
        resetStudentForm();
        $("#studentModal .modal-title").text("Aluno");
        $("#studentForm").attr("data-url", `${baseUrl}/painel/alunos/criar`);
        $("#studentModal").modal("show");
    });

    // ===========================
    // Edit flow
    // ===========================
    $(document).on("click", ".edit-student", function () {
        var studentId = $(this).data("id");
        if (!studentId) {
            return notifyError("ID do aluno inválido.");
        }

        $.post(`${baseUrl}/painel/alunos/load/${studentId}`, function (res) {
            var j = jsonSafeParse(res) || {};
            if (!j.success || !j.student) {
                return notifyError((j && j.error) || "Falha ao carregar aluno.");
            }

            resetStudentForm();

            // Dados do aluno
            $("#student_id").val(j.student.id);
            $("#student_name").val(j.student.name);
            $("#classroom_id").val(j.student.classroom_id);
            $("#student_updated_at").text(j.student.updated_at || "");

            // Dados do responsável (aceita j.guardian OU j.student.guardian)
            var g = j.guardian || (j.student && j.student.guardian) || {};
            $("#guardian_name").val(g.name || "");
            $("#guardian_email").val(g.email || "");
            $("#guardian_whatsapp").val(g.whatsapp || "");

            $("#studentForm").attr("data-url", `${baseUrl}/painel/alunos/editar/${j.student.id}`);
            $("#studentModal .modal-title").text("Editar Aluno");
            $("#studentModal").modal("show");
        })
        .fail(function () {
            notifyError("Falha de comunicação ao carregar aluno.");
        });
    });

    // ===========================
    // Update classroom inline
    // ===========================
    $(document).on("change", ".classroom_student_id", function (e) {
        e.preventDefault();

        const classroomId = $(this).val(); // turma escolhida
        const studentId = $(this).data("student_id"); // id do aluno

        $.ajax({
            url: `${baseUrl}/painel/alunos/classroom`,
            type: "POST",
            dataType: "json",
            data: {
                classroom_id: classroomId,
                student_id: studentId
            },
            success: function (res) {
                var j = jsonSafeParse(res) || {};
                if (j && j.success) {
                    notifySuccess(j.message || "Turma atualizada com sucesso.");
                } else {
                    notifyError((j && j.message) || "Falha ao atualizar turma.");
                }
            },
            error: function () {
                notifyError("Falha de comunicação com o servidor.");
            }
        });
    });

    // ===========================
    // Delete student (toastr confirm)
    // ===========================
    $(document).on("click", ".delete-student", function () {
        let studentId = $(this).data("id");
        let studentName = $(this).data("name") || "este aluno";

        toastr.warning(
            'Deseja realmente excluir o aluno <b>' + studentName + '</b>? <br><br>' +
            '<button type="button" class="btn btn-danger btn-sm confirm-delete-student" data-id="' + studentId + '">Sim, excluir</button> ' +
            '<button type="button" class="btn btn-secondary btn-sm cancel-delete-student">Cancelar</button>',
            'Confirmação',
            {
                timeOut: 0,
                extendedTimeOut: 0,
                closeButton: true,
                tapToDismiss: false
            }
        );
    });

    $(document).on("click", ".cancel-delete-student", function () {
        $("#toast-container .toast").last().remove();
        toastr.info("Exclusão cancelada.");

        setTimeout(() => {
            $("#toast-container .toast").last().fadeOut("slow", function () {
                $(this).remove();
            });
        }, 2000);
    });

    $(document).on("click", ".confirm-delete-student", function () {
        let studentId = $(this).data("id");
        let csrf = (typeof getCsrfPair === "function") ? getCsrfPair() : null;

        let payload = { id: studentId };
        if (csrf && csrf.name && csrf.value) {
            payload[csrf.name] = csrf.value;
        }

        $.post(`${baseUrl}/painel/alunos/excluir/${studentId}`, payload, function (response) {
            toastr.clear($("#toast-container .toast").last());
            if (response.success) {
                toastr.success(response.message || "Aluno excluído com sucesso!");
                setTimeout(() => location.reload(), 800);
            } else {
                toastr.error(response.message || "Erro ao excluir aluno.");
            }
        }, "json").fail(function () {
            toastr.clear($("#toast-container .toast").last());
            toastr.error("Falha de comunicação com o servidor.");
        });
    });

    // ===========================
    // Submit (Create/Edit)
    // ===========================
    $(document).on("submit", "#studentForm", function (e) {
        e.preventDefault();

        var $form = $(this);
        var actionUrl = $form.attr("data-url");

        if (!actionUrl) {
            return notifyError("Ação não definida para o formulário.");
        }

        // FormData captura também os campos do responsável: guardian[name|email|whatsapp]
        var formData = new FormData(this);

        $.ajax({
            url: actionUrl,
            type: "POST",
            data: formData,
            processData: false,  // não serializar
            contentType: false,  // deixar navegador definir boundary
            success: function (res) {
                var j = jsonSafeParse(res) || {};
                if (j && j.success) {
                    $("#studentModal").modal("hide");
                    notifySuccess("Aluno salvo com sucesso.");
                    setTimeout(function () {
                        window.location.reload();
                    }, 600);
                } else {
                    notifyError((j && j.message) || "Falha ao salvar aluno.");
                }
            },
            error: function () {
                notifyError("Falha de comunicação com o servidor.");
            }
        });
    });

    // // ===========================
    // // Import (optional)
    // // ===========================
    // $(document).on("submit", "#importStudentsForm", function (e) {
    //     e.preventDefault();

    //     var $form = $(this);
    //     var urlPost = $form.data("url") || url("/painel/alunos/importar");
    //     var file = $("#students_file")[0] && $("#students_file")[0].files[0];

    //     if (!file) {
    //         return showImportError("Selecione um arquivo para importar.");
    //     }

    //     var formData = new FormData($form[0]);

    //     toggleProgress(true, 0);
    //     showImportInfo("Enviando arquivo...");

    //     $.ajax({
    //         url: urlPost,
    //         method: "POST",
    //         data: formData,
    //         processData: false,
    //         contentType: false,
    //         xhr: function () {
    //             var xhr = new window.XMLHttpRequest();
    //             xhr.upload.addEventListener("progress", function (evt) {
    //                 if (evt.lengthComputable) {
    //                     var percent = Math.round((evt.loaded / evt.total) * 100);
    //                     toggleProgress(true, percent);
    //                 }
    //             }, false);
    //             return xhr;
    //         }
    //     })
    //     .done(function (res) {
    //         var j = jsonSafeParse(res) || {};
    //         if (j && j.success) {
    //             hideImportAlerts();
    //             toggleProgress(false, 0);
    //             $("#importStudentsModal").modal("hide");
    //             notifySuccess(j.message || "Importação concluída.");
    //             setTimeout(function () { window.location.reload(); }, 800);
    //         } else {
    //             var msg = (j && (j.error || j.message)) || "Falha ao importar arquivo.";
    //             showImportError(msg);
    //             toggleProgress(false, 0);
    //         }
    //     })
    //     .fail(function () {
    //         showImportError("Falha de comunicação com o servidor.");
    //         toggleProgress(false, 0);
    //     });
    // });

    // // ===========================
    // // Import UI helpers
    // // ===========================
    // function toggleProgress(show, percent) {
    //     var $wrap = $("#importProgress");
    //     var $bar = $wrap.find(".progress-bar");
    //     if (show) {
    //         $wrap.removeClass("d-none");
    //         $bar.css("width", (percent || 0) + "%").attr("aria-valuenow", percent || 0);
    //     } else {
    //         $wrap.addClass("d-none");
    //         $bar.css("width", "0%").attr("aria-valuenow", 0);
    //     }
    // }

    // function showImportError(msg) {
    //     $("#importInfo").addClass("d-none");
    //     $("#importError").removeClass("d-none").find(".alert-text").text(msg);
    //     notifyError(msg);
    //     return false;
    // }

    // function showImportInfo(msg) {
    //     $("#importError").addClass("d-none");
    //     $("#importInfo").removeClass("d-none").find(".alert-text").text(msg);
    //     notifyInfo(msg);
    // }

    // function hideImportAlerts() {
    //     $("#importError, #importInfo").addClass("d-none").find(".alert-text").text("");
    // }

    // // ===========================
    // // URL helper (keeps parity with PHP url() helper)
    // // ===========================
    // function url(path) {
    //     path = path || "/";
    //     if (/^https?:\/\//i.test(path)) return path;
    //     return window.location.origin + path;
    // }

})(jQuery);
