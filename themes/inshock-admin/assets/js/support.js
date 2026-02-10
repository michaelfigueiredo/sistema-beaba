/* global $, baseUrl, toastr */

$(document).ready(function () {
    "use strict";

    // ===========================
    // Tabela (lista de tickets)
    // ===========================
    if ($('#ticketsTable').length) {
        $('#ticketsTable').DataTable({
            language: { url: "//cdn.datatables.net/plug-ins/1.10.25/i18n/Portuguese-Brasil.json" },
            responsive: true,
            pageLength: 10,
            order: [[0, 'desc']]
        });
    }

    // Ativa tooltips do Bootstrap
    $('[data-toggle="tooltip"]').tooltip();

    // ===========================
    // Abrir modal "Novo Ticket"
    // ===========================
    $("#btnAddTicket").on("click", function () {
        limparFormularioTicket();
        $("#ticketModal .modal-title").text("Novo Ticket");
        $("#ticketModal").modal("show");
    });

    // ===========================
    // Carregar ticket para edição
    // GET /admin/suporte/{id}
    // ===========================
    $(document).on("click", ".edit-ticket", function () {
        const id = $(this).data("id");
        $.get(`${baseUrl}/admin/suporte/${id}`, function (res) {
            try { res = (typeof res === 'object') ? res : JSON.parse(res); } catch (e) {}
            if (!res || !res.success) {
                toastr.error((res && res.error) || "Não foi possível carregar o ticket.");
                return;
            }
            const t = res.ticket || {};
            $("#ticket_id").val(t.id || "");
            $("#school_id").val(t.school_id || "");
            $("#requester_role").val(t.requester_role || "");
            $("#status").val(t.status || "open");
            $("#messages").val(JSON.stringify(t.messages || [], null, 2));
            $("#message_text").val("");
            $("#message_meta").val("");
            $("#ticketModal .modal-title").text(`Editar Ticket #${t.id || ""}`);
            $("#ticketModal").modal("show");
        }).fail(function () {
            toastr.error("Falha de comunicação com o servidor.");
        });
    });

    // ===========================
    // Salvar (criar/editar)
    // POST /admin/suporte/criar
    // POST /admin/suporte/{id}/editar
    // ===========================
    $("#ticketForm").on("submit", function (e) {
        e.preventDefault();

        // Validação básica no cliente
        const schoolId = parseInt($("#school_id").val(), 10);
        const requesterRole = ($("#requester_role").val() || "").trim();
        const status = ($("#status").val() || "open").trim();

        if (!Number.isInteger(schoolId) || schoolId <= 0) {
            return alertaForm("Informe um ID de escola válido.");
        }
        if (!requesterRole) {
            return alertaForm("Selecione o papel do solicitante.");
        }
        if (!["open", "pending", "closed"].includes(status)) {
            return alertaForm("Selecione um status válido (open, pending, closed).");
        }

        // Se veio JSON de mensagens, validar sintaxe mínima
        let messagesText = ($("#messages").val() || "").trim();
        if (messagesText.length) {
            try {
                const parsed = JSON.parse(messagesText);
                if (!Array.isArray(parsed)) {
                    return alertaForm("O campo Mensagens deve ser um array JSON.");
                }
            } catch (e) {
                return alertaForm("JSON de mensagens inválido. Verifique a sintaxe.");
            }
        }

        const id = $("#ticket_id").val();
        const url = id
            ? `${baseUrl}/admin/suporte/${id}/editar`
            : `${baseUrl}/admin/suporte/criar`;

        // Monta payload mantendo o JSON bruto em 'messages'
        const payload = $(this).serializeArray();
        // Garante que messages seja adicionado por último e como texto bruto
        payload.push({ name: "messages", value: messagesText });

        $.post(url, $.param(payload), function (res) {
            try { res = (typeof res === 'object') ? res : JSON.parse(res); } catch (e) {}
            if (res && res.success) {
                toastr.success("Ticket salvo com sucesso!");
                $("#ticketModal").modal("hide");
                setTimeout(() => location.reload(), 800);
            } else {
                alertaForm((res && res.error) || "Erro ao salvar o ticket.");
            }
        }).fail(function () {
            alertaForm("Falha de comunicação com o servidor.");
        });
    });

    // ===========================
    // Exclusão
    // POST /admin/suporte/{id}/deletar
    // ===========================
    $(document).on("click", ".delete-ticket", function () {
        const id = $(this).data("id");
        const title = $(this).data("title") || `Ticket #${id}`;

        toastr.warning(
            'Deseja realmente excluir <b>' + escapeHtml(title) + '</b>? <br><br>' +
            '<button type="button" class="btn btn-danger btn-sm confirm-delete-ticket" data-id="' + id + '">Sim, excluir</button> ' +
            '<button type="button" class="btn btn-secondary btn-sm cancel-delete-ticket">Cancelar</button>',
            'Confirmação',
            {
                timeOut: 0,
                extendedTimeOut: 0,
                closeButton: true,
                tapToDismiss: false
            }
        );
    });

    $(document).on("click", ".cancel-delete-ticket", function () {
        $("#toast-container .toast").last().remove();
        toastr.info("Exclusão cancelada.");
    });

    $(document).on("click", ".confirm-delete-ticket", function () {
        const id = $(this).data("id");
        $.post(`${baseUrl}/admin/suporte/${id}/deletar`, {
            id: id,
            csrf: pegarCsrf() // garante envio de CSRF
        }, function (res) {
            toastr.clear($("#toast-container .toast").last());
            try { res = (typeof res === 'object') ? res : JSON.parse(res); } catch (e) {}
            if (res && res.success) {
                toastr.success("Ticket excluído com sucesso!");
                setTimeout(() => location.reload(), 800);
            } else {
                toastr.error((res && res.error) || "Erro ao excluir o ticket.");
            }
        }).fail(function () {
            toastr.error("Falha de comunicação com o servidor.");
        });
    });

    // ===========================
    // Mensagens do ticket
    // GET /admin/suporte/{id}
    // POST /admin/suporte/{id}/mensagem
    // ===========================
    $(document).on("click", ".open-messages", function () {
        const id = $(this).data("id");
        $("#mm_ticket_id").text(id);
        $("#mm_id").val(id);
        $("#messagesAlert").addClass("d-none");

        carregarMensagens(id, function ok() {
            $("#messagesModal").modal("show");
        });
    });

    $("#addMessageForm").on("submit", function (e) {
        e.preventDefault();
        const id = $("#mm_id").val();

        const data = $(this).serializeArray();
        data.push({ name: "csrf", value: pegarCsrf() });

        $.post(`${baseUrl}/admin/suporte/${id}/mensagem`, $.param(data), function (res) {
            try { res = (typeof res === 'object') ? res : JSON.parse(res); } catch (e) {}
            if (res && res.success) {
                renderMensagens(res.messages || []);
                $("#mm_text").val("");
                $("#mm_meta").val("");
                toastr.success("Mensagem adicionada.");
            } else {
                mostrarErroMensagens((res && res.error) || "Falha ao adicionar mensagem.");
            }
        }).fail(function () {
            mostrarErroMensagens("Falha de comunicação com o servidor.");
        });
    });

    // ===========================
    // Alterar status
    // POST /admin/suporte/{id}/status
    // ===========================
    $(document).on("click", ".set-status", function (e) {
        e.preventDefault();
        const id = $(this).data("id");
        const status = $(this).data("status");
        $.post(`${baseUrl}/admin/suporte/${id}/status`, {
            id: id,
            status: status,
            csrf: pegarCsrf()
        }, function (res) {
            try { res = (typeof res === 'object') ? res : JSON.parse(res); } catch (e) {}
            if (res && res.success) {
                toastr.success("Status atualizado.");
                setTimeout(() => location.reload(), 600);
            } else {
                toastr.error((res && res.error) || "Falha ao alterar status.");
            }
        }).fail(function () {
            toastr.error("Falha de comunicação com o servidor.");
        });
    });

    // =========================================================================
    // Helpers
    // =========================================================================

    function carregarMensagens(id, cb) {
        $.get(`${baseUrl}/admin/suporte/${id}`, function (res) {
            try { res = (typeof res === 'object') ? res : JSON.parse(res); } catch (e) {}
            if (!res || !res.success) {
                toastr.error((res && res.error) || "Falha ao carregar o ticket.");
                return;
            }
            renderMensagens(res.ticket.messages || []);
            cb && cb();
        }).fail(function () {
            toastr.error("Falha de comunicação com o servidor.");
        });
    }

    function renderMensagens(messages) {
        const $tbody = $("#messagesList tbody");
        $tbody.empty();

        if (!Array.isArray(messages) || !messages.length) {
            $tbody.append('<tr><td colspan="4" class="text-center text-muted">Sem mensagens.</td></tr>');
            return;
        }

        messages.forEach(function (m) {
            const meta = m.meta ? JSON.stringify(m.meta) : "{}";
            const user = m.meta ? m.meta["user_name"] : "{}";
            const when = m.created_at ? formatarDataHora(m.created_at) : "-";
            const row = `
                <tr>
                    <td><span class="badge badge-light">${escapeHtml(m.author_role || '-')}</span></td>
                    <td><code class="d-block text-wrap">${escapeHtml(user)}</code></td>
                    <td>${escapeHtml(m.text || '')}</td>
                    <td>${when}</td>
                </tr>`;
            $tbody.append(row);
        });
    }

    function limparFormularioTicket() {
        const $form = $("#ticketForm");
        if ($form.length) {
            $form[0].reset();
        }
        $("#ticket_id").val("");
        $("#messages").val("");
        $("#message_text").val("");
        $("#message_meta").val("");
        ocultarAlertaForm();
    }

    function alertaForm(msg) {
        const $alert = $("#ticketFormAlert");
        $alert.removeClass("d-none").find(".alert-text").html(msg);
        toastr.error(msg);
        return false;
    }

    function ocultarAlertaForm() {
        $("#ticketFormAlert").addClass("d-none").find(".alert-text").text("");
    }

    function mostrarErroMensagens(msg) {
        const $alert = $("#messagesAlert");
        $alert.removeClass("d-none").find(".alert-text").text(msg);
        toastr.error(msg);
    }

    // Escapa HTML para evitar XSS ao exibir strings
    function escapeHtml(str) {
        return String(str)
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/"/g, "&quot;")
            .replace(/'/g, "&#039;");
    }

    // Formata data ISO em string local
    function formatarDataHora(iso) {
        const d = new Date(iso);
        if (Number.isNaN(d.getTime())) return "-";
        return d.toLocaleString();
    }

    // Captura token CSRF de qualquer formulário aberto na página
    function pegarCsrf() {
        // Suporta input[name=csrf] gerado pelo helper do projeto
        const $field = $("input[name='csrf']").first();
        return $field.length ? $field.val() : "";
    }

    // UX: fecha alerta ao editar campos
    $("#ticketForm input, #ticketForm textarea, #ticketForm select").on("input change", ocultarAlertaForm);
});
