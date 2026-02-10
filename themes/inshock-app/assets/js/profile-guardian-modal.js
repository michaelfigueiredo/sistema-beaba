/**
 * Profile Guardian Modal - Guardian/Responsible Data Edit
 * Handles modal interactions, form validation, and submission
 */

$(document).ready(function() {
    const modalOverlay = $('#guardianModalOverlay');
    const modal = $('.guardian-modal');
    const openBtn = $('#openGuardianModal');
    const closeBtn = $('#closeGuardianModal');
    const cancelBtn = $('#cancelGuardianModal');
    const form = $('#guardianForm');

    /**
     * Open Modal
     */
    openBtn.on('click', function(e) {
        e.preventDefault();
        modalOverlay.addClass('active');
        // Focus on first field
        setTimeout(() => $('#guardian_name').focus(), 300);
    });

    /**
     * Close Modal
     */
    function closeModal() {
        modalOverlay.removeClass('active');
        form[0].reset();
        clearErrors();
    }

    closeBtn.on('click', closeModal);
    cancelBtn.on('click', closeModal);

    /**
     * Close modal when clicking outside
     */
    modalOverlay.on('click', function(e) {
        if (e.target === this) {
            closeModal();
        }
    });

    /**
     * Real-time Validation
     */
    $('#guardian_name').on('blur', function() {
        validateName($(this).val());
    });

    // Email não pode ser editado
    $('#guardian_email').prop('disabled', true).css('cursor', 'not-allowed');

    // Phone mask
    $('#guardian_phone').on('input', function() {
        formatPhoneMask($(this));
    });

    $('#guardian_phone').on('blur', function() {
        validatePhone($(this).val());
    });

    /**
     * Format Phone Mask
     * Formata telefone no padrão brasileiro: (XX) 9XXXX-XXXX ou (XX) XXXX-XXXX
     */
    function formatPhoneMask(element) {
        let value = element.val().replace(/\D/g, ''); // Remove caracteres não numéricos

        if (value.length === 0) {
            element.val('');
            return;
        }

        // Limitar a 11 dígitos
        if (value.length > 11) {
            value = value.slice(0, 11);
        }

        // Aplicar máscara
        let formatted = '';

        if (value.length > 0) {
            formatted = '(' + value.substring(0, 2);
        }

        if (value.length > 2) {
            formatted += ') ' + value.substring(2, 7);
        }

        if (value.length > 7) {
            formatted += '-' + value.substring(7, 11);
        }

        element.val(formatted);
    }

    /**
     * Validate Name
     */
    function validateName(name) {
        const helpText = $('#guardian_name').siblings('.guardian-form-help');

        if (!name.trim()) {
            helpText.removeClass('success').addClass('error').text('✗ Nome é obrigatório');
            return false;
        }

        if (name.trim().length < 3) {
            helpText.removeClass('success').addClass('error').text('✗ Nome deve ter pelo menos 3 caracteres');
            return false;
        }

        helpText.removeClass('error').addClass('success').text('✓ Nome válido');
        return true;
    }

    /**
     * Validate Email
     */
    function validateEmail(email) {
        const helpText = $('#guardian_email').siblings('.guardian-form-help');
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        if (!email.trim()) {
            helpText.removeClass('success').addClass('error').text('✗ Email é obrigatório');
            return false;
        }

        if (!emailRegex.test(email)) {
            helpText.removeClass('success').addClass('error').text('✗ Email inválido');
            return false;
        }

        helpText.removeClass('error').addClass('success').text('✓ Email válido');
        return true;
    }

    /**
     * Validate Phone (optional, format check if provided)
     */
    function validatePhone(phone) {
        const helpText = $('#guardian_phone').siblings('.guardian-form-help');

        if (!phone.trim()) {
            // Phone is optional
            helpText.removeClass('success error').text('Formato: (11) 98765-4321');
            return true;
        }

        const phoneRegex = /^\(\d{2}\)\s?\d{4,5}-?\d{4}$/;
        if (!phoneRegex.test(phone)) {
            helpText.removeClass('success').addClass('error').text('✗ Formato inválido');
            return false;
        }

        helpText.removeClass('error').addClass('success').text('✓ Telefone válido');
        return true;
    }

    /**
     * Clear Error Messages
     */
    function clearErrors() {
        $('.guardian-form-help').removeClass('success error').text('');
    }

    /**
     * Form Submit Handler - AJAX
     */
    form.on('submit', function(e) {
        e.preventDefault();

        const name = $('#guardian_name').val();
        const phone = $('#guardian_phone').val();

        // Validate name and phone
        const isNameValid = validateName(name);
        const isPhoneValid = validatePhone(phone);

        if (!isNameValid || !isPhoneValid) {
            showError('Por favor, corrija os erros no formulário');
            return;
        }

        // Get form data
        const formData = new FormData(form[0]);

        // Disable submit button
        const submitBtn = form.find('button[type="submit"]');
        submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Salvando...');

        // AJAX request
        $.ajax({
            url: form.attr('action'),
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    // Show success message
                    showSuccess(response.message || 'Dados do responsável atualizados com sucesso!');

                    // Close modal after 1.5 seconds
                    setTimeout(() => {
                        closeModal();
                        // Reload page to reflect changes
                        location.reload();
                    }, 1500);
                } else {
                    showError(response.message || 'Erro ao atualizar dados');
                    submitBtn.prop('disabled', false).html('<i class="fas fa-check"></i> Salvar Alterações');
                }
            },
            error: function(xhr, status, error) {
                console.error('AJAX Error:', error);
                showError('Erro ao conectar com o servidor. Tente novamente.');
                submitBtn.prop('disabled', false).html('<i class="fas fa-check"></i> Salvar Alterações');
            }
        });
    });

    /**
     * Show Success Message
     */
    function showSuccess(message) {
        // Create success alert
        const alert = $(`
            <div class="guardian-alert guardian-alert-success">
                <i class="fas fa-check-circle"></i>
                <span>${message}</span>
            </div>
        `);

        // Remove existing alerts
        $('.guardian-alert').remove();

        // Insert alert
        form.prepend(alert);

        // Auto remove after 3 seconds
        setTimeout(() => {
            alert.fadeOut(300, function() { $(this).remove(); });
        }, 3000);

        // Scroll to alert
        $('html, body').animate({
            scrollTop: alert.offset().top - 100
        }, 300);
    }

    /**
     * Show Error Message
     */
    function showError(message) {
        // Create error alert
        const alert = $(`
            <div class="guardian-alert guardian-alert-error">
                <i class="fas fa-exclamation-circle"></i>
                <span>${message}</span>
                <button type="button" class="guardian-alert-close">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        `);

        // Remove existing alerts
        $('.guardian-alert').remove();

        // Insert alert
        form.prepend(alert);

        // Close button
        alert.find('.guardian-alert-close').on('click', function() {
            alert.fadeOut(300, function() { $(this).remove(); });
        });

        // Auto remove after 5 seconds
        setTimeout(() => {
            alert.fadeOut(300, function() { $(this).remove(); });
        }, 5000);

        // Scroll to alert
        $('html, body').animate({
            scrollTop: alert.offset().top - 100
        }, 300);
    }

    /**
     * Close modal on ESC key
     */
    $(document).on('keydown', function(e) {
        if (e.key === 'Escape' && modalOverlay.hasClass('active')) {
            closeModal();
        }
    });

    /**
     * Inject Alert Styles (only once)
     */
    if (!$('#guardianAlertStyles').length) {
        const alertStyles = `
            .guardian-alert {
                background-color: rgba(255, 107, 107, 0.1);
                border-left: 4px solid #ff6b6b;
                border-radius: 8px;
                padding: 12px 16px;
                margin-bottom: 16px;
                display: flex;
                align-items: center;
                gap: 12px;
                font-size: 14px;
                color: #ff6b6b;
                animation: slideDown 0.3s ease-in-out;
            }

            .guardian-alert-success {
                background-color: rgba(16, 185, 129, 0.1);
                border-left-color: #10B981;
                color: #10B981;
            }

            .guardian-alert-error {
                background-color: rgba(255, 107, 107, 0.1);
                border-left-color: #ff6b6b;
                color: #ff6b6b;
            }

            .guardian-alert i {
                font-size: 16px;
                flex-shrink: 0;
            }

            .guardian-alert-close {
                background: none;
                border: none;
                color: inherit;
                cursor: pointer;
                padding: 4px;
                display: flex;
                align-items: center;
                justify-content: center;
                margin-left: auto;
            }

            .guardian-alert-close:hover {
                opacity: 0.7;
            }

            @keyframes slideDown {
                from {
                    transform: translateY(-10px);
                    opacity: 0;
                }
                to {
                    transform: translateY(0);
                    opacity: 1;
                }
            }
        `;

        $('<style>')
            .attr('id', 'guardianAlertStyles')
            .text(alertStyles)
            .appendTo('head');
    }
});
