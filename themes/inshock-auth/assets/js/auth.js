/**
 * Auth Pages - AJAX Form Submission
 * Handles form submission for login, forget, and reset pages
 */

$(document).ready(function () {
    const form = $('form[id*="form"]'); // login-form, forget-form, reset-form
    const submitBtn = form.find('button[type="submit"]');

    /**
     * Form Submit Handler
     */
    form.on('submit', function (e) {
        e.preventDefault();

        // Validar campos obrigatórios
        const isValid = validateForm(form);
        if (!isValid) {
            return;
        }

        // Desabilitar botão
        submitBtn.prop('disabled', true).addClass('loading');
        const originalText = submitBtn.text();
        submitBtn.text('Processando...');

        // Fazer request AJAX
        const formData = new FormData(form[0]);

        $.ajax({
            url: form.attr('action'),
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function (response) {
                if (response.redirect) {
                    // Sucesso - redirecionar
                    setTimeout(() => {
                        window.location.href = response.redirect;
                    }, 500);
                } else if (response.message) {
                    // Erro retornado
                    showError(response.message);
                    submitBtn.prop('disabled', false).removeClass('loading').text(originalText);
                }
            },
            error: function (xhr, status, error) {
                console.error('AJAX Error:', error);
                showError('Erro ao conectar com o servidor. Tente novamente.');
                submitBtn.prop('disabled', false).removeClass('loading').text(originalText);
            }
        });
    });

    /**
     * Validar Formulário
     */
    function validateForm(form) {
        const formId = form.attr('id');

        if (formId === 'login-form') {
            const email = $('#email').val().trim();
            const password = $('#password').val().trim();

            if (!email || !password) {
                showError('Por favor, preencha todos os campos');
                return false;
            }

            if (!isValidEmail(email)) {
                showError('Por favor, insira um e-mail válido');
                return false;
            }
        }

        if (formId === 'forget-form') {
            const email = $('#email').val().trim();

            if (!email) {
                showError('Por favor, informe seu e-mail');
                return false;
            }

            if (!isValidEmail(email)) {
                showError('Por favor, insira um e-mail válido');
                return false;
            }
        }

        if (formId === 'reset-form') {
            const password = $('#password').val().trim();
            const passwordConfirm = $('#password_confirm').val().trim();

            if (!password || !passwordConfirm) {
                showError('Por favor, preencha todos os campos de senha');
                return false;
            }

            if (password !== passwordConfirm) {
                showError('As senhas não correspondem');
                return false;
            }

            if (password.length < 6) {
                showError('A senha deve ter no mínimo 6 caracteres');
                return false;
            }
        }

        return true;
    }

    /**
     * Validar Email
     */
    function isValidEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    }

    /**
     * Show Error Message
     */
    function showError(message) {
        // Remover mensagem anterior
        $('.auth-login-message').remove();

        // Criar novo elemento de mensagem
        const messageHtml = `
            <div class="auth-login-message">
                <div class="message error">
                    <div style="display: flex; align-items: center; gap: 8px; padding: 12px 16px;">
                        <i class="material-icons" style="font-size: 20px;">error_outline</i>
                        <span>${htmlEscape(message)}</span>
                    </div>
                </div>
            </div>
        `;

        // Inserir antes do título
        $('.auth-login-title').before(messageHtml);

        // Auto-remover após 5 segundos
        setTimeout(() => {
            $('.auth-login-message').fadeOut(300, function () {
                $(this).remove();
            });
        }, 5000);

        // Scroll para mensagem
        $('html, body').animate({
            scrollTop: $('.auth-login-card').offset().top - 50
        }, 300);
    }

    /**
     * HTML Escape - Previne XSS
     */
    function htmlEscape(text) {
        const map = {
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        };
        return text.replace(/[&<>"']/g, m => map[m]);
    }

    // Focus no primeiro campo
    setTimeout(() => {
        $('input[type="email"], input[type="password"]').first().focus();
    }, 300);
});
