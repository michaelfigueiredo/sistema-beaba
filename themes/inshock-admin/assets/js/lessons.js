$(document).ready(function () {
    // ===========================
    // DataTable (lista de aulas)
    // ===========================
    $('#lessonsTable').DataTable({
        language: { url: "//cdn.datatables.net/plug-ins/1.10.25/i18n/Portuguese-Brasil.json" },
        responsive: true,
        pageLength: 10,
        order: [[0, 'desc']]
    });

    // ===========================
    // Nova aula
    // ===========================
    $("#btnAddLesson").on("click", function () {
        // Limpa e prepara o formulário para criação
        $("#lessonForm")[0].reset();
        $("#lessonForm").data("action", "create");
        $("#lesson_id").val("");

        // Título do modal
        $("#lessonModal .modal-title").text("Nova Aula");
        $("#lessonModal").modal("show");
    });

    // ===========================
    // Carregar aula para edição
    // ===========================
    $(document).on("click", ".edit-lesson", function () {
        const lessonId = $(this).data("id");
        $("#lessonForm").data("action", "update");

        $.post(`${baseUrl}/admin/aulas/${lessonId}/carregar`, function (response) {
            if (response && response.success) {
                // Preenche campos do formulário
                $("#lesson_id").val(response.lesson.id);
                $("#module_id").val(response.lesson.module_id);
                $("#title").val(response.lesson.title);
                $("#description").val(response.lesson.description);
                $("#video_url").val(response.lesson.video_url || "");
                $("#pdf_url").val(response.lesson.pdf_url || "");
                $("#ord").val(response.lesson.ord ?? 0);
                $("#reward").val(response.lesson.reward ?? 0);

                // Atualiza título do modal com informação de atualização
                $("#lessonModal .modal-title").html(`Editar Aula | Última atualização: ${response.lesson.updated_at}`);
                $("#lessonModal").modal("show");
            } else {
                toastr.error((response && response.message) || "Não foi possível carregar a aula.");
            }
        }, "json");
    });

    // ===========================
    // Salvar aula (criar/editar)
    // ===========================
    $("#lessonForm").on("submit", function (e) {
        e.preventDefault();

        // Decide a rota conforme a ação
        let urlAction = `${baseUrl}/admin/aulas/criar`;
        if ($(this).data("action") === "update") {
            urlAction = `${baseUrl}/admin/aulas/${$("#lesson_id").val()}/editar`;
        }

        const payload = $(this).serializeArray();

        $.post(urlAction, payload, function (response) {
            if (response && response.success) {
                toastr.success(response.message || "Aula salva com sucesso!");
                $("#lessonModal").modal("hide");
                setTimeout(() => location.reload(), 800);
            } else {
                toastr.error((response && response.error) || response.message || "Erro ao salvar a aula.");
            }
        }, "json").fail(function () {
            toastr.error("Falha de comunicação com o servidor.");
        });
    });

    // ===========================
    // Exclusão de aula
    // ===========================
    $(document).on("click", ".delete-lesson", function () {
        const lessonId = $(this).data("id");
        const lessonTitle = $(this).data("title");

        // Toast de confirmação com botões de ação
        toastr.warning(
            'Deseja realmente excluir a aula <b>' + (lessonTitle || ("#" + lessonId)) + '</b>? <br><br>' +
            '<button type="button" class="btn btn-danger btn-sm confirm-delete-lesson" data-id="' + lessonId + '">Sim, excluir</button> ' +
            '<button type="button" class="btn btn-secondary btn-sm cancel-delete-lesson">Cancelar</button>',
            'Confirmação',
            {
                timeOut: 0,
                extendedTimeOut: 0,
                closeButton: true,
                tapToDismiss: false
            }
        );
    });

    // Cancelar exclusão (fecha o último toast)
    $(document).on("click", ".cancel-delete-lesson", function () {
        $("#toast-container .toast").last().remove();
        toastr.info("Exclusão cancelada.");

        setTimeout(() => {
            $("#toast-container .toast").last().fadeOut("slow", function () {
                $(this).remove();
            });
        }, 2000);
    });

    // Confirmar exclusão
    $(document).on("click", ".confirm-delete-lesson", function () {
        const lessonId = $(this).data("id");

        $.post(`${baseUrl}/admin/aulas/${lessonId}/deletar`, { id: lessonId }, function (response) {
            // Fecha o toast de confirmação
            toastr.clear($("#toast-container .toast").last());

            if (response && response.success) {
                toastr.success(response.message || "Aula excluída com sucesso!");
                setTimeout(() => location.reload(), 800);
            } else {
                toastr.error((response && response.message) || "Erro ao excluir a aula.");
            }
        }, "json").fail(function () {
            toastr.error("Falha de comunicação com o servidor.");
        });
    });

    // ===========================
    // Reordenar aula (opcional)
    // Envia nova ordem quando o campo "ord" for alterado manualmente.
    // Se você implementar drag-and-drop, dispare este mesmo POST com o novo valor.
    // ===========================
    $(document).on("change", "#ord", function () {
        // Apenas quando estiver editando
        if ($("#lessonForm").data("action") !== "update") {
            return;
        }

        const lessonId = $("#lesson_id").val();
        const newOrd = parseInt($(this).val(), 10);

        if (!lessonId || isNaN(newOrd) || newOrd < 0) {
            toastr.warning("Ordem inválida.");
            return;
        }

        $.post(`${baseUrl}/admin/aulas/${lessonId}/reordenar`, { id: lessonId, ord: newOrd, _csrf: $("input[name='_csrf']").val() }, function (response) {
            if (response && response.success) {
                toastr.success("Ordem atualizada.");
            } else {
                toastr.error((response && response.message) || "Não foi possível atualizar a ordem.");
            }
        }, "json").fail(function () {
            toastr.error("Falha de comunicação com o servidor.");
        });
    });

        

    // Abrir vídeo em modal
    $(document).on("click", ".open-video", function () {
        const rawUrl = $(this).data("video-url") || "";
        const embedUrl = toEmbedUrl(rawUrl); // transforma links YouTube/Vimeo em embed
        $("#lessonVideoFrame").attr("src", embedUrl);
        $("#videoModal").modal("show");
    });

    // Limpar o iframe ao fechar o modal (para parar o vídeo)
    $("#videoModal").on("hidden.bs.modal", function () {
        $("#lessonVideoFrame").attr("src", "");
    });

    // Helper: tenta converter URL comum em URL de embed (YouTube/Vimeo)
    function toEmbedUrl(url) {
        try {
            const u = new URL(url);
            const host = u.hostname.replace("www.", "");

            // YouTube curto: youtu.be/<id>
            if (host === "youtu.be") {
                return "https://www.youtube.com/embed/" + u.pathname.slice(1) + "?rel=0&autoplay=1";
            }
            // YouTube longo: youtube.com/watch?v=<id>
            if (host === "youtube.com" || host === "m.youtube.com" || host === "youtube-nocookie.com") {
                const id = u.searchParams.get("v");
                if (id) return "https://www.youtube.com/embed/" + id + "?rel=0&autoplay=1";
            }
            // Vimeo: vimeo.com/<id>
            if (host === "vimeo.com") {
                return "https://player.vimeo.com/video" + u.pathname + "?autoplay=1";
            }
            // Fallback: usa a URL original (para players próprios)
            return url;
        } catch (e) {
            return url;
        }
    }

});

