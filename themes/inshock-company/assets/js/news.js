$(document).ready(function () {

    // DataTable
    $('#newsTable').DataTable({
        language: { url: "//cdn.datatables.net/plug-ins/1.10.25/i18n/Portuguese-Brasil.json" },
        responsive: true,
        pageLength: 10,
        order: [[0, 'desc']]
    });

    // Novo comunicado
    $("#btnAddNews").on("click", function () {
        $("#newsForm")[0].reset();
        $("#newsForm").data("action", "create");
        $("#news_id").val("");
        $("#news_current_path").val("");
        $("#news_image_preview").hide();
        $("#newsModal .modal-title").text("Novo Comunicado");
        $("#news_created_at").text("");
        $("#newsModal").modal("show");
    });

    // Carregar comunicado
    $(document).on("click", ".edit-news", function () {
        let newsId = $(this).data("id");
        $("#newsForm").data("action", "update");

        $.get(`${baseUrl}/painel/comunicados/load/${newsId}`, function (response) {
            if (response.success) {
                $("#news_id").val(response.news.id);
                $("#news_title").val(response.news.title);
                $("#news_body").val(response.news.body);
                $("#news_audience").val(response.news.audience);

                // Preencher datas se existirem
                if (response.news.starts_at_formatted) {
                    $("#news_starts_at").val(response.news.starts_at_formatted);
                } else {
                    $("#news_starts_at").val("");
                }

                if (response.news.ends_at_formatted) {
                    $("#news_ends_at").val(response.news.ends_at_formatted);
                } else {
                    $("#news_ends_at").val("");
                }

                // Exibir preview da imagem se existir
                if (response.news.path) {
                    $("#news_current_path").val(response.news.path);
                    $("#news_image_preview_img").attr("src", baseUrl + "/" + response.news.path);
                    $("#news_image_preview").show();
                } else {
                    $("#news_current_path").val("");
                    $("#news_image_preview").hide();
                }

                $("#newsModal .modal-title").text("Editar Comunicado");
                $("#news_created_at").text("Criado em: " + response.news.created_at_formatted);
                $("#newsModal").modal("show");
            } else {
                toastr.error(response.message || "Falha ao carregar comunicado.");
            }
        }, "json");
    });

    // Preview da imagem selecionada
    $("#news_image").on("change", function (e) {
        const file = e.target.files[0];
        if (file) {
            // Validar tamanho (2MB)
            if (file.size > 2 * 1024 * 1024) {
                toastr.error("Arquivo muito grande. Máximo: 2MB");
                $(this).val("");
                return;
            }

            // Validar tipo
            const allowedTypes = ["image/jpeg", "image/jpg", "image/png", "image/gif"];
            if (!allowedTypes.includes(file.type)) {
                toastr.error("Tipo de arquivo não permitido. Use JPG, PNG ou GIF.");
                $(this).val("");
                return;
            }

            // Exibir preview
            const reader = new FileReader();
            reader.onload = function (event) {
                $("#news_image_preview_img").attr("src", event.target.result);
                $("#news_image_preview").show();
            };
            reader.readAsDataURL(file);
        }
    });

    // Remover imagem
    $("#news_remove_image").on("click", function () {
        $("#news_image").val("");
        $("#news_image_preview").hide();
        $("#news_current_path").val("");
        // Adicionar flag para remover no backend
        $("<input>").attr({type: "hidden", name: "remove_image", value: "1"}).appendTo("#newsForm");
    });

    // Salvar comunicado
    $("#newsForm").on("submit", function (e) {
        e.preventDefault();

        let urlAction = `${baseUrl}/painel/comunicados/criar`;
        if ($(this).data("action") === "update") {
            urlAction = `${baseUrl}/painel/comunicados/editar`;
        }

        // Usar FormData para enviar arquivo
        const formData = new FormData(this);

        $.ajax({
            url: urlAction,
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,
            dataType: "json",
            success: function (response) {
                if (response.success) {
                    toastr.success("Comunicado salvo com sucesso!");
                    $("#newsModal").modal("hide");
                    setTimeout(() => location.reload(), 800);
                } else {
                    toastr.error(response.message || "Erro ao salvar comunicado.");
                }
            },
            error: function () {
                toastr.error("Erro ao processar requisição.");
            }
        });
    });

    // Excluir comunicado (toast de confirmação)
    $(document).on("click", ".delete-news", function () {
        let newsId = $(this).data("id");
        let newsTitle = $(this).data("title");

        toastr.warning(
            'Deseja realmente excluir o comunicado <b>' + newsTitle + '</b>? <br><br>' +
            '<button type="button" class="btn btn-danger btn-sm confirm-delete-news" data-id="'+newsId+'">Sim, excluir</button> ' +
            '<button type="button" class="btn btn-secondary btn-sm cancel-delete-news">Cancelar</button>',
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
    $(document).on("click", ".cancel-delete-news", function () {
        $("#toast-container .toast").last().remove();
        toastr.info("Exclusão cancelada.");

        setTimeout(() => {
            $("#toast-container .toast").last().fadeOut("slow", function () {
                $(this).remove();
            });
        }, 2000);
    });

    // Confirmar exclusão
    $(document).on("click", ".confirm-delete-news", function () {
        let newsId = $(this).data("id");

        $.post(`${baseUrl}/painel/comunicados/excluir`, { id: newsId }, function (response) {
            toastr.clear($("#toast-container .toast").last());
            if (response.success) {
                toastr.success("Comunicado excluído com sucesso!");
                setTimeout(() => location.reload(), 800);
            } else {
                toastr.error(response.message || "Erro ao excluir comunicado.");
            }
        }, "json");
    });

});