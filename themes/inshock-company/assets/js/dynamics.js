$(document).ready(function () {
    // ===========================
    // DataTable (lista de dinâmicas)
    // ===========================
    const table = $('#dynamicsTable').DataTable({
        language: { url: "//cdn.datatables.net/plug-ins/1.10.25/i18n/Portuguese-Brasil.json" },
        responsive: true,
        pageLength: 10,
        order: [[0, 'desc']]
    });

    // ===========================
    // Filtro por aula
    // ===========================
    $('#filterLesson').on('change', function () {
        const lessonId = $(this).val();

        if (lessonId === "") {
            // Mostrar todas as linhas
            table.rows().every(function () {
                $(this.node()).show();
            });
            table.draw(false);
        } else {
            // Filtrar por aula
            table.rows().every(function () {
                const row = this.node();
                const rowLessonId = $(row).data('lesson-id');

                if (rowLessonId == lessonId) {
                    $(row).show();
                } else {
                    $(row).hide();
                }
            });
            table.draw(false);
        }
    });

    // ===========================
    // Tooltips
    // ===========================
    $('[data-toggle="tooltip"]').tooltip();

    // ===========================
    // Abrir vídeo em modal
    // ===========================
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

    // ===========================
    // Helper: Converter URL para embed
    // ===========================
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
