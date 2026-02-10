/**
 * Profile Security Modal - Password Change
 * Handles modal interactions, form validation, and password requirements
 */

$(document).ready(function() {
    const modalOverlay = $('#securityModalOverlay');
    const modal = $('.security-modal');
    const openBtn = $('#openSecurityModal');
    const closeBtn = $('#closeSecurityModal');
    const cancelBtn = $('#cancelSecurityModal');
    const form = $('#changePasswordForm');
    const newPasswordInput = $('#new_password');
    const confirmPasswordInput = $('#confirm_password');
    const toggleButtons = $('.security-toggle-password');

    // Password requirements
    const requirements = {
        length: '#req-length',
        uppercase: '#req-uppercase',
        lowercase: '#req-lowercase',
        number: '#req-number',
        special: '#req-special'
    };

    /**
     * Open Modal
     */
    openBtn.on('click', function(e) {
        e.preventDefault();
        modalOverlay.addClass('active');
        // Focus on first field
        setTimeout(() => $('#current_password').focus(), 300);
    });

    /**
     * Close Modal
     */
    function closeModal() {
        modalOverlay.removeClass('active');
        form[0].reset();
        clearRequirements();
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
     * Toggle Password Visibility
     */
    toggleButtons.on('click', function(e) {
        e.preventDefault();
        const targetId = $(this).data('target');
        const input = $(`#${targetId}`);
        const icon = $(this).find('i');

        if (input.attr('type') === 'password') {
            input.attr('type', 'text');
            icon.removeClass('fa-eye').addClass('fa-eye-slash');
        } else {
            input.attr('type', 'password');
            icon.removeClass('fa-eye-slash').addClass('fa-eye');
        }
    });

    /**
     * Real-time Password Requirements Validation
     */
    newPasswordInput.on('input', function() {
        const password = $(this).val();
        validatePasswordRequirements(password);
        validatePasswordMatch();
    });

    confirmPasswordInput.on('input', function() {
        validatePasswordMatch();
    });

    /**
     * Validate Password Requirements
     */
    function validatePasswordRequirements(password) {
        // Length check (8+ characters)
        if (password.length >= 8) {
            $(requirements.length).addClass('met');
        } else {
            $(requirements.length).removeClass('met');
        }

        // Uppercase check
        if (/[A-Z]/.test(password)) {
            $(requirements.uppercase).addClass('met');
        } else {
            $(requirements.uppercase).removeClass('met');
        }

        // Lowercase check
        if (/[a-z]/.test(password)) {
            $(requirements.lowercase).addClass('met');
        } else {
            $(requirements.lowercase).removeClass('met');
        }

        // Number check
        if (/\d/.test(password)) {
            $(requirements.number).addClass('met');
        } else {
            $(requirements.number).removeClass('met');
        }

        // Special character check
        if (/[!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?]/.test(password)) {
            $(requirements.special).addClass('met');
        } else {
            $(requirements.special).removeClass('met');
        }
    }

    /**
     * Validate Password Match
     */
    function validatePasswordMatch() {
        const newPassword = newPasswordInput.val();
        const confirmPassword = confirmPasswordInput.val();
        const helpText = confirmPasswordInput.siblings('.security-form-help');

        if (!confirmPassword) {
            helpText.removeClass('success error').text('');
            return;
        }

        if (newPassword === confirmPassword) {
            helpText.removeClass('error').addClass('success').text('✓ Senhas coincidem');
        } else {
            helpText.removeClass('success').addClass('error').text('✗ Senhas não coincidem');
        }
    }

    /**
     * Clear Requirements Display
     */
    function clearRequirements() {
        Object.values(requirements).forEach(selector => {
            $(selector).removeClass('met');
        });
        $('.security-form-help').removeClass('success error').text('');
    }

    /**
     * Form Submit Handler - AJAX
     */
    form.on('submit', function(e) {
        e.preventDefault();

        const currentPassword = $('#current_password').val();
        const newPassword = newPasswordInput.val();
        const confirmPassword = confirmPasswordInput.val();

        // Validate all fields are filled
        if (!currentPassword || !newPassword || !confirmPassword) {
            showFormError('Preencha todos os campos');
            return;
        }

        // Validate passwords match
        if (newPassword !== confirmPassword) {
            showFormError('As novas senhas não coincidem');
            return;
        }

        // Validate password requirements
        if (!isPasswordValid(newPassword)) {
            showFormError('A senha não atende aos requisitos de segurança');
            return;
        }

        // Check if new password is different from current
        if (currentPassword === newPassword) {
            showFormError('A nova senha deve ser diferente da atual');
            return;
        }

        // Disable submit button
        const submitBtn = form.find('button[type="submit"]');
        submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Alterando...');

        // Get form data
        const formData = new FormData(form[0]);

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
                    showFormSuccess(response.message || 'Senha alterada com sucesso!');

                    // Close modal after 1.5 seconds
                    setTimeout(() => {
                        closeModal();
                    }, 1500);
                } else {
                    showFormError(response.message || 'Erro ao alterar senha');
                    submitBtn.prop('disabled', false).html('<i class="fas fa-check"></i> Alterar Senha');
                }
            },
            error: function(xhr, status, error) {
                console.error('AJAX Error:', error);
                showFormError('Erro ao conectar com o servidor. Tente novamente.');
                submitBtn.prop('disabled', false).html('<i class="fas fa-check"></i> Alterar Senha');
            }
        });
    });

    /**
     * Check if Password Meets All Requirements
     */
    function isPasswordValid(password) {
        const hasLength = password.length >= 8;
        const hasUppercase = /[A-Z]/.test(password);
        const hasLowercase = /[a-z]/.test(password);
        const hasNumber = /\d/.test(password);
        const hasSpecial = /[!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?]/.test(password);

        return hasLength && hasUppercase && hasLowercase && hasNumber && hasSpecial;
    }

    /**
     * Show Form Success
     */
    function showFormSuccess(message) {
        // Create success alert
        const alert = $(`
            <div class="security-alert security-alert-success">
                <i class="fas fa-check-circle"></i>
                <span>${message}</span>
            </div>
        `);

        // Remove existing alerts
        $('.security-alert').remove();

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
     * Show Form Error
     */
    function showFormError(message) {
        // Create error alert
        const alert = $(`
            <div class="security-alert security-alert-error">
                <i class="fas fa-exclamation-circle"></i>
                <span>${message}</span>
                <button type="button" class="security-alert-close">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        `);

        // Remove existing alerts
        $('.security-alert').remove();

        // Insert alert
        form.prepend(alert);

        // Close button
        alert.find('.security-alert-close').on('click', function() {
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
    if (!$('#securityAlertStyles').length) {
        const alertStyles = `
            .security-alert {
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

            .security-alert-success {
                background-color: rgba(16, 185, 129, 0.1);
                border-left-color: #10B981;
                color: #10B981;
            }

            .security-alert-error {
                background-color: rgba(255, 107, 107, 0.1);
                border-left-color: #ff6b6b;
                color: #ff6b6b;
            }

            .security-alert i {
                font-size: 16px;
                flex-shrink: 0;
            }

            .security-alert-close {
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

            .security-alert-close:hover {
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
            .attr('id', 'securityAlertStyles')
            .text(alertStyles)
            .appendTo('head');
    }
});
