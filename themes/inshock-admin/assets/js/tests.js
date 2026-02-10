/* global $, baseUrl, toastr */

$(document).ready(function () {
    // ===========================
    // Tabela (lista de testes)
    // ===========================
    $('#testsTable').DataTable({
        language: { url: "//cdn.datatables.net/plug-ins/1.10.25/i18n/Portuguese-Brasil.json" },
        responsive: true,
        pageLength: 10,
        order: [[0, 'desc']]
    });

    // Ativa tooltips do Bootstrap
    $('[data-toggle="tooltip"]').tooltip();

    // ===========================
    // Nova questão de teste
    // ===========================
    $("#btnAddTest").on("click", function () {
        limparFormularioTeste();
        $("#testForm").data("action", "create");
        $("#testModal .modal-title").text("Nova Questão");
        $("#testModal").modal("show");
    });

    // ===========================
    // Carregar questão para edição
    // ===========================
    $(document).on("click", ".edit-test", function () {
        const testId = $(this).data("id");
        $("#testForm").data("action", "update");

        $.post(`${baseUrl}/admin/testes/${testId}/carregar`, function (response) {
            if (response && response.success) {
                // Preenche campos do formulário
                $("#test_id").val(response.test.id);
                $("#module_id").val(response.test.module_id);
                $("#question").val(response.test.question);
                $("#weight").val(response.test.weight || 1);

                // "answers" sempre como JSON formatado
                const answers = (response.test.answers || []);
                $("#answers").val(JSON.stringify(answers, null, 2));

                // Atualiza título do modal com info de atualização
                $("#testModal .modal-title").html(`Editar Questão | Última atualização: ${response.test.updated_at}`);
                $("#testModal").modal("show");
            } else {
                toastr.error((response && response.message) || "Não foi possível carregar a questão.");
            }
        }, "json").fail(function () {
            toastr.error("Falha de comunicação com o servidor.");
        });
    });

    // ===========================
    // Salvar (criar/editar)
    // ===========================
    $("#testForm").on("submit", function (e) {
        e.preventDefault();

        // Validação básica no cliente
        const moduleId = parseInt($("#module_id").val(), 10);
        const question = ($("#question").val() || "").trim();
        const weight = parseInt($("#weight").val(), 10);

        if (!moduleId || moduleId <= 0) {
            return alertaForm("Informe um módulo válido.");
        }
        if (!question) {
            return alertaForm("O enunciado da questão é obrigatório.");
        }
        if (!Number.isInteger(weight) || weight < 1) {
            return alertaForm("O peso deve ser um número inteiro maior ou igual a 1.");
        }

        // Tenta converter o JSON de respostas
        let answersJsonText = ($("#answers").val() || "").trim();
        let answersParsed = [];
        if (answersJsonText.length === 0) {
            return alertaForm("Você precisa informar ao menos uma resposta no campo JSON.");
        }
        try {
            answersParsed = JSON.parse(answersJsonText);
            if (!Array.isArray(answersParsed) || answersParsed.length === 0) {
                return alertaForm("O campo respostas deve ser um array JSON com itens.");
            }
            // Validação mínima de estrutura
            const hasInvalid = answersParsed.some(a =>
                typeof a !== "object" ||
                typeof a.id === "undefined" ||
                (typeof a.text !== "string" || a.text.trim() === "") ||
                typeof a.is_correct === "undefined"
            );
            if (hasInvalid) {
                return alertaForm("Cada resposta deve conter: id (numérico), text (string) e is_correct (boolean).");
            }
        } catch (err) {
            return alertaForm("JSON de respostas inválido. Verifique a sintaxe.");
        }

        // Decide rota conforme ação
        let urlAction = `${baseUrl}/admin/testes/criar`;
        if ($(this).data("action") === "update") {
            urlAction = `${baseUrl}/admin/testes/${$("#test_id").val()}/editar`;
        }

        // Monta payload manualmente para garantir envio de JSON bruto
        const payload = {
            csrf: $("input[name='csrf']").val(),
            id: $("#test_id").val(),
            module_id: moduleId,
            question: question,
            weight: weight,
            // Envia como string JSON para o backend decidir parse/validar
            answers: JSON.stringify(answersParsed)
        };

        $.post(urlAction, payload, function (response) {
            if (response && response.success) {
                toastr.success(response.message || "Questão salva com sucesso!");
                $("#testModal").modal("hide");
                setTimeout(() => location.reload(), 800);
            } else {
                // Mostra erro retornado pelo backend (validação de negócio)
                const err = (response && (response.error || response.message)) || "Erro ao salvar a questão.";
                alertaForm(err);
            }
        }, "json").fail(function () {
            toastr.error("Falha de comunicação com o servidor.");
        });
    });

    // ===========================
    // Exclusão
    // ===========================
    $(document).on("click", ".delete-test", function () {
        const testId = $(this).data("id");
        const title = $(this).data("title");

        // Toast de confirmação com botões de ação
        toastr.warning(
            'Deseja realmente excluir a questão <b>' + (title || ("#" + testId)) + '</b>? <br><br>' +
            '<button type="button" class="btn btn-danger btn-sm confirm-delete-test" data-id="' + testId + '">Sim, excluir</button> ' +
            '<button type="button" class="btn btn-secondary btn-sm cancel-delete-test">Cancelar</button>',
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
    $(document).on("click", ".cancel-delete-test", function () {
        $("#toast-container .toast").last().remove();
        toastr.info("Exclusão cancelada.");
        setTimeout(() => {
            $("#toast-container .toast").last().fadeOut("slow", function () {
                $(this).remove();
            });
        }, 2000);
    });

    // Confirmar exclusão
    $(document).on("click", ".confirm-delete-test", function () {
        const testId = $(this).data("id");

        $.post(`${baseUrl}/admin/testes/${testId}/deletar`, { id: testId }, function (response) {
            toastr.clear($("#toast-container .toast").last());

            if (response && response.success) {
                toastr.success(response.message || "Questão excluída com sucesso!");
                setTimeout(() => location.reload(), 800);
            } else {
                toastr.error((response && response.message) || "Erro ao excluir a questão.");
            }
        }, "json").fail(function () {
            toastr.error("Falha de comunicação com o servidor.");
        });
    });

    // ===========================
    // Visualização rápida das respostas (modal)
    // ===========================
    $(document).on("click", ".open-answers", function () {
        const raw = $(this).data("answers") || "[]";
        let list = [];
        try {
            list = typeof raw === "string" ? JSON.parse(raw) : raw;
        } catch (e) {
            list = [];
        }

        const $tbody = $("#answersList tbody");
        $tbody.empty();

        if (!Array.isArray(list) || list.length === 0) {
            $tbody.append('<tr><td colspan="3" class="text-center text-muted">Sem respostas cadastradas.</td></tr>');
        } else {
            list.forEach(item => {
                const id = item.id ?? "";
                const text = (item.text ?? "").toString();
                const ok = !!item.is_correct;
                const badge = ok ? '<span class="badge badge-success">Sim</span>' : '<span class="badge badge-secondary">Não</span>';
                $tbody.append(
                    `<tr>
                        <td>${escapeHtml(id)}</td>
                        <td>${escapeHtml(text)}</td>
                        <td>${badge}</td>
                    </tr>`
                );
            });
        }

        $("#answersModal").modal("show");
    });

    // ===========================
    // Utilidades
    // ===========================
    function limparFormularioTeste() {
        $("#testForm")[0].reset();
        $("#testForm").data("action", "create");
        $("#test_id").val("");
        $("#answers").val(`[
  { "id": 1, "text": "Alternativa A", "is_correct": false },
  { "id": 2, "text": "Alternativa B", "is_correct": true }
]`);
        ocultarAlertaForm();
    }

    function alertaForm(msg) {
        const $alert = $("#testFormAlert");
        $alert.removeClass("d-none").find(".alert-text").html(msg);
        toastr.error(msg);
        return false;
    }

    function ocultarAlertaForm() {
        $("#testFormAlert").addClass("d-none").find(".alert-text").text("");
    }

    // Escapa HTML para evitar XSS quando exibimos strings do JSON
    function escapeHtml(str) {
        return String(str)
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/"/g, "&quot;")
            .replace(/'/g, "&#039;");
    }

    // Fecha alerta ao editar campos (UX)
    $("#testForm input, #testForm textarea, #testForm select").on("input change", ocultarAlertaForm);
});
