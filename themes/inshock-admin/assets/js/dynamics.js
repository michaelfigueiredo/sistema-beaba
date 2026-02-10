$(document).ready(function () {
    // ===========================
    // DataTable (lista de dinâmicas)
    // ===========================
    $('#dynamicsTable').DataTable({
        language: { url: "//cdn.datatables.net/plug-ins/1.10.25/i18n/Portuguese-Brasil.json" },
        responsive: true,
        pageLength: 10,
        order: [[0, 'desc']]
    });

    // ===========================
    // Inicializar Summernote
    // ===========================
    function initSummernote() {
        $('#content').summernote({
            height: 300,
            placeholder: 'Digite o conteúdo da dinâmica...',
            toolbar: [
                ['style', ['style']],
                ['font', ['bold', 'italic', 'underline', 'clear']],
                ['fontname', ['fontname']],
                ['fontsize', ['fontsize']],
                ['color', ['color']],
                ['para', ['ul', 'ol', 'paragraph']],
                ['height', ['height']],
                ['table', ['table']],
                ['insert', ['link', 'picture', 'video']],
                ['view', ['fullscreen', 'codeview', 'help']]
            ],
            lang: 'pt-BR'
        });
    }

    // ===========================
    // Nova dinâmica
    // ===========================
    $("#btnAddDynamic").on("click", function () {
        // Limpa e prepara o formulário para criação
        $("#dynamicForm")[0].reset();
        $("#dynamicForm").data("action", "create");
        $("#dynamic_id").val("");

        // Reinicializa o Summernote
        if ($('#content').summernote('code')) {
            $('#content').summernote('code', '');
        } else {
            initSummernote();
        }

        // Título do modal
        $("#dynamicModal .modal-title").text("Nova Dinâmica");
        $("#dynamicModal").modal("show");
    });

    // ===========================
    // Carregar dinâmica para edição
    // ===========================
    $(document).on("click", ".edit-dynamic", function () {
        const dynamicId = $(this).data("id");
        $("#dynamicForm").data("action", "update");

        $.post(`${baseUrl}/admin/dinamicas/${dynamicId}/carregar`, function (response) {
            if (response && response.success) {
                // Preenche campos do formulário
                $("#dynamic_id").val(response.dynamic.id);
                $("#lesson_id").val(response.dynamic.lesson_id);
                $("#title").val(response.dynamic.title);
                $("#status").val(response.dynamic.status || "active");

                // Inicializa o Summernote se ainda não foi inicializado
                if (!$('#content').hasClass('note-editor')) {
                    initSummernote();
                }

                // Define o conteúdo no Summernote
                $('#content').summernote('code', response.dynamic.content || '');

                // Atualiza título do modal com informação de atualização
                $("#dynamicModal .modal-title").html(`Editar Dinâmica | Última atualização: ${response.dynamic.updated_at}`);
                $("#dynamicModal").modal("show");
            } else {
                toastr.error((response && response.message) || "Não foi possível carregar a dinâmica.");
            }
        }, "json");
    });

    // ===========================
    // Salvar dinâmica (criar/editar)
    // ===========================
    $("#dynamicForm").on("submit", function (e) {
        e.preventDefault();

        // Captura o conteúdo do Summernote
        const summernoteContent = $('#content').summernote('code');

        // Validação manual do conteúdo (remover tags HTML e espaços)
        const contentText = summernoteContent.replace(/<[^>]*>/g, '').trim();
        if (!contentText) {
            toastr.error("O conteúdo da dinâmica é obrigatório.");
            return;
        }

        // Decide a rota conforme a ação
        let urlAction = `${baseUrl}/admin/dinamicas/criar`;
        if ($(this).data("action") === "update") {
            urlAction = `${baseUrl}/admin/dinamicas/${$("#dynamic_id").val()}/editar`;
        }

        // Prepara os dados do formulário
        const formData = $(this).serializeArray();

        // Remove o campo content antigo e adiciona o conteúdo do Summernote
        const filteredData = formData.filter(item => item.name !== 'content');
        filteredData.push({
            name: 'content',
            value: summernoteContent
        });

        $.post(urlAction, filteredData, function (response) {
            if (response && response.success) {
                toastr.success(response.message || "Dinâmica salva com sucesso!");
                $("#dynamicModal").modal("hide");
                setTimeout(() => location.reload(), 800);
            } else {
                toastr.error((response && response.error) || response.message || "Erro ao salvar a dinâmica.");
            }
        }, "json").fail(function () {
            toastr.error("Falha de comunicação com o servidor.");
        });
    });

    // ===========================
    // Limpar Summernote ao fechar modal
    // ===========================
    $('#dynamicModal').on('hidden.bs.modal', function () {
        // Limpa o conteúdo do Summernote
        if ($('#content').summernote('code')) {
            $('#content').summernote('code', '');
        }
    });

    // ===========================
    // Exclusão de dinâmica
    // ===========================
    $(document).on("click", ".delete-dynamic", function () {
        const dynamicId = $(this).data("id");
        const dynamicTitle = $(this).data("title");

        // Toast de confirmação com botões de ação
        toastr.warning(
            'Deseja realmente excluir a dinâmica <b>' + (dynamicTitle || ("#" + dynamicId)) + '</b>? <br><br>' +
            '<button type="button" class="btn btn-danger btn-sm confirm-delete-dynamic" data-id="' + dynamicId + '">Sim, excluir</button> ' +
            '<button type="button" class="btn btn-secondary btn-sm cancel-delete-dynamic">Cancelar</button>',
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
    $(document).on("click", ".cancel-delete-dynamic", function () {
        $("#toast-container .toast").last().remove();
        toastr.info("Exclusão cancelada.");

        setTimeout(() => {
            $("#toast-container .toast").last().fadeOut("slow", function () {
                $(this).remove();
            });
        }, 2000);
    });

    // Confirmar exclusão
    $(document).on("click", ".confirm-delete-dynamic", function () {
        const dynamicId = $(this).data("id");

        $.post(`${baseUrl}/admin/dinamicas/${dynamicId}/deletar`, { id: dynamicId }, function (response) {
            // Fecha o toast de confirmação
            toastr.clear($("#toast-container .toast").last());

            if (response && response.success) {
                toastr.success(response.message || "Dinâmica excluída com sucesso!");
                setTimeout(() => location.reload(), 800);
            } else {
                toastr.error((response && response.message) || "Erro ao excluir a dinâmica.");
            }
        }, "json").fail(function () {
            toastr.error("Falha de comunicação com o servidor.");
        });
    });

    // ===========================
    // Inicializar Summernote na carga da página
    // ===========================
    initSummernote();
});
