// path: themes/inshock-company/assets/js/pages/support-tickets.js

$(function () {
    "use strict";

    // ========================================
    // DataTable Configuration
    // ========================================
    if ($("#ticketsTable").length) {
        $("#ticketsTable").DataTable({
            language: {
                url: "//cdn.datatables.net/plug-ins/1.13.4/i18n/pt-BR.json"
            },
            order: [[0, "desc"]],
            pageLength: 25,
            responsive: true,
            autoWidth: false,
            columnDefs: [
                { orderable: false, targets: 5 } // Coluna de ações não ordenável
            ]
        });
    }

    // ========================================
    // Tooltips (Bootstrap)
    // ========================================
    $('[data-toggle="tooltip"]').tooltip();

    // ========================================
    // Filtro de Status
    // ========================================
    $("#filterStatus").on("change", function () {
        const status = $(this).val();
        const baseUrl = baseUrl + window.location.pathname;
        
        if (status) {
            window.location.href = baseUrl + "?status=" + status;
        } else {
            window.location.href = baseUrl;
        }
    });

    // ========================================
    // Abrir Modal: Novo Ticket
    // ========================================
    $("#btnNewTicket").on("click", function () {
        $("#ticketModal").modal("show");
        $("#ticketForm")[0].reset();
        $(".ajax_response").empty();
    });

    // ========================================
    // Submit: Criar Novo Ticket
    // ========================================
    $("#ticketForm").on("submit", function (e) {
        e.preventDefault();

        const form = $(this);
        const button = form.find("button[type=submit]");
        const originalButtonText = button.html();

        // Validação básica
        const message = form.find("textarea[name=message]").val().trim();
        if (message.length < 10) {
            toastr.warning("A mensagem deve ter no mínimo 10 caracteres.");
            return false;
        }

        button.prop("disabled", true).html('<i class="fas fa-spinner fa-spin"></i> Enviando...');

        $.ajax({
            url: `${baseUrl}/painel/suporte/criar`,
            type: "POST",
            data: form.serialize(),
            dataType: "json",
            success: function (response) {
                var j = jsonSafeParse(response) || {};
                if (j && j.success) {
                    $("#ticketModal").modal("hide");
                    toastr.success("Ticket salvo com sucesso.");
                    setTimeout(function () {
                        window.location.reload();
                    }, 600);
                } else {
                    toastr.error((j && j.message) || "Falha ao salvar ticket.");
                    
                }
            },
            error: function (xhr) {
                toastr.error("Erro ao processar requisição. Tente novamente.");
            },
            complete: function () {
                button.prop("disabled", false).html(originalButtonText);
            }
        });
    });

    // ========================================
    // Abrir Modal: Alterar Status
    // ========================================
    $(document).on("click", ".edit-status", function (e) {
        e.preventDefault();
        
        const ticketId = $(this).data("id");
        const currentStatus = $(this).data("status");

        $("#status_ticket_id").val(ticketId);
        $("#ticket_status").val(currentStatus);
        $("#statusModal").modal("show");
        $(".ajax_response").empty();
    });

    // ========================================
    // Submit: Alterar Status
    // ========================================
    $("#statusForm").on("submit", function (e) {
        e.preventDefault();

        const form = $(this);
        const button = form.find("button[type=submit]");
        const originalButtonText = button.html();

        button.prop("disabled", true).html('<i class="fas fa-spinner fa-spin"></i> Salvando...');

        $.ajax({
            url: `${baseUrl}/painel/suporte/status`,
            type: "POST",
            data: form.serialize(),
            dataType: "json",
            success: function (response) {
                if (response.error) {
                    toastr.error(response.error);
                } else if (response.reload) {
                    toastr.success("Status atualizado com sucesso!");
                    setTimeout(() => {
                        window.location.reload();
                    }, 1000);
                }
            },
            error: function (xhr) {
                console.error("Erro na requisição:", xhr);
                toastr.error("Erro ao atualizar status. Tente novamente.");
            },
            complete: function () {
                button.prop("disabled", false).html(originalButtonText);
            }
        });
    });

    // ========================================
    // Submit: Adicionar Resposta (página de detalhes)
    // ========================================
    $("#replyForm").on("submit", function (e) {
        e.preventDefault();

        const form = $(this);
        const button = form.find("button[type=submit]");
        const originalButtonText = button.html();
        const textarea = form.find("textarea[name=message]");

        // Validação básica
        const message = textarea.val().trim();
        if (message.length < 1) {
            toastr.warning("Digite uma mensagem antes de enviar.");
            return false;
        }

        button.prop("disabled", true).html('<i class="fas fa-spinner fa-spin"></i> Enviando...');

        $.ajax({
            url: `${baseUrl}/painel/suporte/responder`,
            type: "POST",
            data: form.serialize(),
            dataType: "json",
            success: function (response) {
                if (response.error) {
                    toastr.error(response.error);
                } else if (response.reload) {
                    toastr.success("Resposta enviada com sucesso!");
                    setTimeout(() => {
                        window.location.reload();
                    }, 1000);
                }
            },
            error: function (xhr) {
                console.error("Erro na requisição:", xhr);
                toastr.error("Erro ao enviar resposta. Tente novamente.");
            },
            complete: function () {
                button.prop("disabled", false).html(originalButtonText);
            }
        });
    });

    // ========================================
    // Limpar formulário ao fechar modal
    // ========================================
    $("#ticketModal, #statusModal").on("hidden.bs.modal", function () {
        $(this).find("form")[0].reset();
        $(this).find(".ajax_response").empty();
    });

    // ========================================
    // Auto-scroll para última mensagem (página de detalhes)
    // ========================================
    const messagesContainer = $(".card-body[style*='overflow-y: auto']");
    if (messagesContainer.length) {
        messagesContainer.scrollTop(messagesContainer[0].scrollHeight);
    }

    // ========================================
    // Confirmação visual para ações de exclusão (futuro)
    // ========================================
    $(document).on("click", ".delete-ticket", function (e) {
        e.preventDefault();
        
        const ticketId = $(this).data("id");
        
        if (confirm("Tem certeza que deseja excluir este ticket? Esta ação não pode ser desfeita.")) {
            $.ajax({
                url: `${baseUrl}/painel/suporte/excluir`,
                type: "POST",
                data: {
                    id: ticketId,
                    csrf: $("input[name=csrf]").val()
                },
                dataType: "json",
                success: function (response) {
                    if (response.error) {
                        toastr.error(response.error);
                    } else if (response.reload) {
                        toastr.success("Ticket excluído com sucesso!");
                        setTimeout(() => {
                            window.location.reload();
                        }, 1000);
                    }
                },
                error: function () {
                    toastr.error("Erro ao excluir ticket.");
                }
            });
        }
    });
});