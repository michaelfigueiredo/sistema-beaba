$(document).ready(function () {

    // Configuração do Toastr
    if (typeof toastr !== "undefined") {
        toastr.options = {
            closeButton: true,
            progressBar: true,
            positionClass: "toast-top-right",
            timeOut: 5000,
            extendedTimeOut: 1000,
            showMethod: "fadeIn",
            hideMethod: "fadeOut"
        };
    }

    /**
     * Formulário de Alteração de Nome
     */
    $("#nameForm").on("submit", function (e) {
        e.preventDefault();

        const form = $(this);
        const submitBtn = form.find("button[type='submit']");
        const originalBtnText = submitBtn.html();

        // Validação básica
        const name = $("#name").val().trim();
        if (name.length === 0) {
            showToast("error", "O nome não pode estar vazio");
            return;
        }

        // Desabilita o botão durante o envio
        submitBtn.prop("disabled", true).html('<span class="spinner-border spinner-border-sm"></span> Salvando...');

        $.ajax({
            url: `${baseUrl}/admin/perfil/atualizar-nome`,
            method: "POST",
            data: form.serialize(),
            dataType: "json",
            success: function (response) {
                if (response.success) {
                    showToast("success", response.message || "Nome atualizado com sucesso!");
                } else {
                    showToast("error", response.message || "Erro ao atualizar nome");
                }
            },
            error: function (xhr) {
                console.error("Erro na requisição:", xhr);
                showToast("error", "Erro ao processar requisição");
            },
            complete: function () {
                submitBtn.prop("disabled", false).html(originalBtnText);
            }
        });
    });

    /**
     * Formulário de Alteração de Senha
     */
    $("#passwordForm").on("submit", function (e) {
        e.preventDefault();

        const form = $(this);
        const submitBtn = form.find("button[type='submit']");
        const originalBtnText = submitBtn.html();

        // Validações
        const currentPassword = $("#password_current").val();
        const newPassword = $("#password_new").val();
        const confirmPassword = $("#password_confirm").val();

        if (!currentPassword || !newPassword || !confirmPassword) {
            showToast("error", "Todos os campos de senha são obrigatórios");
            return;
        }

        if (newPassword !== confirmPassword) {
            showToast("error", "A nova senha e a confirmação não coincidem");
            return;
        }

        if (newPassword.length < 6) {
            showToast("error", "A nova senha deve ter pelo menos 6 caracteres");
            return;
        }

        // Desabilita o botão durante o envio
        submitBtn.prop("disabled", true).html('<span class="spinner-border spinner-border-sm"></span> Alterando...');

        $.ajax({
            url: `${baseUrl}/admin/perfil/atualizar-senha`,
            method: "POST",
            data: form.serialize(),
            dataType: "json",
            success: function (response) {
                if (response.success) {
                    showToast("success", response.message || "Senha atualizada com sucesso!");
                    form[0].reset();
                } else {
                    showToast("error", response.message || "Erro ao atualizar senha");
                }
            },
            error: function (xhr) {
                console.error("Erro na requisição:", xhr);
                showToast("error", "Erro ao processar requisição");
            },
            complete: function () {
                submitBtn.prop("disabled", false).html(originalBtnText);
            }
        });
    });

    /**
     * Upload de Foto de Perfil
     */
    $("#photo").on("change", function () {
        const file = this.files[0];

        if (!file) {
            return;
        }

        // Validações
        const allowedTypes = ["image/jpeg", "image/jpg", "image/png", "image/gif", "image/webp"];
        const maxSize = 5 * 1024 * 1024; // 5MB

        if (!allowedTypes.includes(file.type)) {
            showToast("error", "Formato de imagem inválido. Use JPG, PNG, GIF ou WEBP");
            $(this).val("");
            return;
        }

        if (file.size > maxSize) {
            showToast("error", "A imagem deve ter no máximo 5MB");
            $(this).val("");
            return;
        }

        // Envia o arquivo
        const formData = new FormData();
        formData.append("photo", file);

        // Adiciona o CSRF token
        const csrfToken = $("input[name='csrf']").val();
        formData.append("csrf", csrfToken);

        $.ajax({
            url: `${baseUrl}/admin/perfil/atualizar-foto`,
            method: "POST",
            data: formData,
            processData: false,
            contentType: false,
            dataType: "json",
            success: function (response) {
                if (response.success) {
                    showToast("success", response.message || "Foto atualizada com sucesso!");

                    // Atualiza a imagem na página
                    if (response.photo_url) {
                        $("#profilePhoto").attr("src", response.photo_url + "?" + new Date().getTime());
                    }

                    // Recarrega a página para atualizar o botão de remover
                    setTimeout(function () {
                        location.reload();
                    }, 1500);
                } else {
                    showToast("error", response.message || "Erro ao atualizar foto");
                }
            },
            error: function (xhr) {
                console.error("Erro na requisição:", xhr);
                showToast("error", "Erro ao processar requisição");
            },
            complete: function () {
                $("#photo").val("");
            }
        });
    });

    /**
     * Remover Foto de Perfil
     */
    $("#btnRemovePhoto").on("click", function () {
        const btn = $(this);

        // Exibe confirmação com toastr
        showConfirm(
            "Deseja realmente remover sua foto de perfil?",
            "Esta ação não pode ser desfeita.",
            function() {
                // Callback de confirmação
                const originalBtnText = btn.html();
                btn.prop("disabled", true).html('<span class="spinner-border spinner-border-sm"></span> Removendo...');

                const csrfToken = $("input[name='csrf']").val();

                $.ajax({
                    url: `${baseUrl}/admin/perfil/remover-foto`,
                    method: "POST",
                    data: { csrf: csrfToken },
                    dataType: "json",
                    success: function (response) {
                        if (response.success) {
                            showToast("success", response.message || "Foto removida com sucesso!");

                            // Recarrega a página para atualizar a interface
                            setTimeout(function () {
                                location.reload();
                            }, 1500);
                        } else {
                            showToast("error", response.message || "Erro ao remover foto");
                        }
                    },
                    error: function (xhr) {
                        console.error("Erro na requisição:", xhr);
                        showToast("error", "Erro ao processar requisição");
                    },
                    complete: function () {
                        btn.prop("disabled", false).html(originalBtnText);
                    }
                });
            }
        );
    });

    /**
     * Função auxiliar para exibir confirmação personalizada
     */
    function showConfirm(title, message, onConfirm, onCancel) {
        // Usa toastr com botões de confirmação
        if (typeof toastr !== "undefined") {
            // Gera IDs únicos para evitar conflitos
            const uniqueId = 'confirm_' + Date.now();
            const yesId = uniqueId + '_yes';
            const noId = uniqueId + '_no';

            toastr.warning(
                `<div style="margin-bottom: 10px;">${message}</div>
                <div style="margin-top: 15px;">
                    <button type="button" class="btn btn-sm btn-danger confirm-yes-btn" id="${yesId}" style="margin-right: 10px;">Sim, remover</button>
                    <button type="button" class="btn btn-sm btn-secondary confirm-no-btn" id="${noId}">Cancelar</button>
                </div>`,
                title,
                {
                    closeButton: false,
                    timeOut: 0,
                    extendedTimeOut: 0,
                    tapToDismiss: false,
                    allowHtml: true,
                    onShown: function() {
                        // Usa delegação de eventos no documento para garantir captura
                        $(document).off('click', '#' + yesId).on('click', '#' + yesId, function(e) {
                            e.preventDefault();
                            e.stopPropagation();
                            toastr.clear();
                            // Remove os event handlers
                            $(document).off('click', '#' + yesId);
                            $(document).off('click', '#' + noId);
                            if (onConfirm) onConfirm();
                        });

                        $(document).off('click', '#' + noId).on('click', '#' + noId, function(e) {
                            e.preventDefault();
                            e.stopPropagation();
                            toastr.clear();
                            // Remove os event handlers
                            $(document).off('click', '#' + yesId);
                            $(document).off('click', '#' + noId);
                            if (onCancel) onCancel();
                        });
                    },
                    onHidden: function() {
                        // Limpa os event handlers quando o toast é fechado
                        $(document).off('click', '#' + yesId);
                        $(document).off('click', '#' + noId);
                    }
                }
            );
            return;
        }

        // Fallback para confirm() nativo se toastr não estiver disponível
        if (confirm(`${title}\n\n${message}`)) {
            if (onConfirm) onConfirm();
        } else {
            if (onCancel) onCancel();
        }
    }

    /**
     * Função auxiliar para exibir notificações toast
     */
    function showToast(type, message) {
        // Usa toastr (biblioteca de toast notifications)
        if (typeof toastr !== "undefined") {
            switch(type) {
                case "success":
                    toastr.success(message);
                    break;
                case "error":
                    toastr.error(message);
                    break;
                case "warning":
                    toastr.warning(message);
                    break;
                case "info":
                    toastr.info(message);
                    break;
                default:
                    toastr.info(message);
            }
            return;
        }

        // Fallback para console.log se toastr não estiver disponível
        console.log(`[${type.toUpperCase()}] ${message}`);
    }

});
