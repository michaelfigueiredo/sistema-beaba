/**
 * Login Page - AJAX Form Submission
 * Handles form submission with AJAX and redirects on success
 */

$(document).ready(function () {
    const form = $('#login-form');
    const submitBtn = form.find('button[type="submit"]');

    /**
     * Form Submit Handler
     */
    form.on('submit', function (e) {
        e.preventDefault();

        // Validar campos obrigatórios
        const email = $('#email').val().trim();
        const password = $('#password').val().trim();

        if (!email || !password) {
            showError('Por favor, preencha todos os campos');
            return;
        }

        // Validar formato de email
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(email)) {
            showError('Por favor, insira um e-mail válido');
            return;
        }

        // Desabilitar botão
        submitBtn.prop('disabled', true).addClass('loading').text('Entrando...');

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
                    // Login bem-sucedido - redirecionar
                    setTimeout(() => {
                        window.location.href = response.redirect;
                    }, 500);
                } else if (response.message) {
                    // Erro retornado
                    showError(response.message);
                    submitBtn.prop('disabled', false).removeClass('loading').text('ENTRAR');
                }
            },
            error: function (xhr, status, error) {
                console.error('AJAX Error:', error);
                showError('Erro ao conectar com o servidor. Tente novamente.');
                submitBtn.prop('disabled', false).removeClass('loading').text('ENTRAR');
            }
        });
    });

    /**
     * Show Error Message
     * Exibe mensagem de erro acima do formulário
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

    /**
     * Focus management
     */
    $('#email').on('focus', function () {
        $(this).parents('.auth-login-input-wrapper').focus();
    });

    $('#password').on('focus', function () {
        $(this).parents('.auth-login-input-wrapper').focus();
    });

    // Focus no primeiro campo
    setTimeout(() => {
        $('#email').focus();
    }, 300);
});
