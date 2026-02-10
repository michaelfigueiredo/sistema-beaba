$(document).ready(function() {
    /**
     * Home Page - JavaScript Handler
     * Gerencia formulario de contato via AJAX
     */

    // Protecao contra execucao multipla
    if (window.homeInitialized) {
        console.warn('Home script already initialized, skipping...');
        return;
    }
    window.homeInitialized = true;

    // Base URL da aplicacao
    const baseUrl = $("body").data("base") || "";

    // Variaveis de estado
    let isSubmitting = false;

    /**
     * Exibe toast de notificacao
     */
    function showToast(message, type = 'success') {
        const $toast = $('#toast');
        const icon = type === 'success' ? '✅' : '❌';

        $toast.removeClass('success error').addClass(type);
        $toast.find('.toast-icon').text(icon);
        $toast.find('.toast-message').text(message);

        $toast.fadeIn(300);

        setTimeout(function() {
            $toast.fadeOut(300);
        }, 5000);
    }

    /**
     * Valida campo de email
     */
    function isValidEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    }

    /**
     * Valida campo de telefone
     */
    function isValidPhone(phone) {
        const cleanPhone = phone.replace(/\D/g, '');
        return cleanPhone.length >= 10 && cleanPhone.length <= 11;
    }

    /**
     * Formata o campo de telefone
     */
    function formatPhone(value) {
        value = value.replace(/\D/g, '');

        if (value.length > 11) {
            value = value.slice(0, 11);
        }

        if (value.length > 6) {
            value = value.replace(/^(\d{2})(\d{5})(\d{0,4}).*/, '($1) $2-$3');
        } else if (value.length > 2) {
            value = value.replace(/^(\d{2})(\d{0,5})/, '($1) $2');
        } else if (value.length > 0) {
            value = value.replace(/^(\d*)/, '($1');
        }

        return value;
    }

    /**
     * Mostra erro de validacao
     */
    function showFieldError(fieldId) {
        const $field = $('#' + fieldId);
        const $group = $field.closest('.form-group');
        const $error = $('#' + fieldId + '-error');

        $group.addClass('error').removeClass('success');
        $field.addClass('error').removeClass('success');
        $error.addClass('show');
    }

    /**
     * Mostra sucesso de validacao
     */
    function showFieldSuccess(fieldId) {
        const $field = $('#' + fieldId);
        const $group = $field.closest('.form-group');
        const $error = $('#' + fieldId + '-error');

        $group.removeClass('error').addClass('success');
        $field.removeClass('error').addClass('success');
        $error.removeClass('show');
    }

    /**
     * Limpa estado de validacao
     */
    function clearFieldValidation(fieldId) {
        const $field = $('#' + fieldId);
        const $group = $field.closest('.form-group');
        const $error = $('#' + fieldId + '-error');

        $group.removeClass('error success');
        $field.removeClass('error success');
        $error.removeClass('show');
    }

    /**
     * Valida campo individual
     */
    function validateField(field) {
        const $field = $(field);
        const fieldName = $field.attr('name');
        const value = $field.val().trim();
        let isValid = true;

        switch (fieldName) {
            case 'nome':
                isValid = value.length >= 3;
                break;
            case 'email':
                isValid = isValidEmail(value);
                break;
            case 'telefone':
                isValid = isValidPhone(value);
                break;
        }

        if (!isValid && value.length > 0) {
            showFieldError($field.attr('id'));
        } else if (isValid && value.length > 0) {
            showFieldSuccess($field.attr('id'));
        }

        return isValid;
    }

    /**
     * Valida formulario completo
     */
    function validateForm() {
        let isValid = true;

        $('#nome, #email, #telefone').each(function() {
            if (!validateField(this)) {
                isValid = false;
            }
        });

        return isValid;
    }

    /**
     * Limpa formulario
     */
    function resetForm() {
        $('#formContato')[0].reset();
        $('#nome, #email, #telefone, #mensagem').each(function() {
            clearFieldValidation($(this).attr('id'));
        });
    }

    // Event Handlers

    /**
     * Formatacao de telefone em tempo real
     */
    $('#telefone').on('input', function() {
        $(this).val(formatPhone($(this).val()));
    });

    /**
     * Validacao ao sair do campo
     */
    $('#nome, #email, #telefone').on('blur', function() {
        validateField(this);
    });

    /**
     * Limpa validacao ao focar no campo
     */
    $('#nome, #email, #telefone').on('focus', function() {
        clearFieldValidation($(this).attr('id'));
    });

    /**
     * Submit do formulario de contato
     */
    $('#formContato').on('submit', function(e) {
        e.preventDefault();

        // Previne submissoes multiplas
        if (isSubmitting) {
            return;
        }

        // Valida formulario
        if (!validateForm()) {
            showToast('Por favor, corrija os erros no formulario', 'error');
            return;
        }

        isSubmitting = true;

        const $form = $(this);
        const formData = $form.serialize();
        const $submitBtn = $('#btnSubmit');
        const originalBtnHtml = $submitBtn.html();

        // Atualiza botao para estado de loading
        $submitBtn.html('<span class="btn-icon">⏳</span><span>Enviando...</span>').prop('disabled', true).addClass('btn-loading');

        $.ajax({
            url: baseUrl + '/enviar-contato',
            type: 'POST',
            data: formData,
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    showToast(response.message, 'success');

                    // Limpa formulario
                    resetForm();

                    // Scroll suave para o topo
                    $('html, body').animate({
                        scrollTop: 0
                    }, 500);
                } else {
                    showToast(response.message || 'Erro ao enviar mensagem. Tente novamente.', 'error');
                }
            },
            error: function(xhr) {
                let errorMessage = 'Erro ao processar requisicao. Tente novamente ou entre em contato pelo WhatsApp.';

                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMessage = xhr.responseJSON.message;
                }

                showToast(errorMessage, 'error');
            },
            complete: function() {
                $submitBtn.html(originalBtnHtml).prop('disabled', false).removeClass('btn-loading');
                isSubmitting = false;
            }
        });
    });

    /**
     * Menu mobile toggle
     */
    $('#mobile-menu-btn').on('click', function() {
        const $mobileMenu = $('#mobile-menu');
        const $icon = $(this).find('i');

        $mobileMenu.toggleClass('hidden');

        // Alterna icone
        if ($mobileMenu.hasClass('hidden')) {
            $icon.removeClass('fa-times').addClass('fa-bars');
        } else {
            $icon.removeClass('fa-bars').addClass('fa-times');
        }
    });

    /**
     * Fecha menu mobile ao clicar em um link
     */
    $('.mobile-link').on('click', function() {
        const $mobileMenu = $('#mobile-menu');
        const $menuBtn = $('#mobile-menu-btn');
        const $icon = $menuBtn.find('i');

        $mobileMenu.addClass('hidden');
        $icon.removeClass('fa-times').addClass('fa-bars');
    });

    /**
     * Smooth scroll para ancoras
     */
    $('a[href^="#"]').on('click', function(e) {
        const target = $(this).attr('href');

        if (target !== '#' && $(target).length) {
            e.preventDefault();

            $('html, body').animate({
                scrollTop: $(target).offset().top - 80
            }, 800);
        }
    });

    /**
     * Contador animado
     */
    function animateCounter(element) {
        const target = parseInt(element.getAttribute('data-target'), 10);
        const duration = 2000;
        const start = 0;
        const startTime = performance.now();

        function tick(now) {
            const progress = Math.min((now - startTime) / duration, 1);
            const value = Math.floor(start + (target - start) * (1 - Math.pow(1 - progress, 4)));
            element.textContent = value.toLocaleString('pt-BR');

            if (progress < 1) {
                requestAnimationFrame(tick);
            }
        }

        requestAnimationFrame(tick);
    }

    /**
     * Intersection Observer para animacoes
     */
    if ('IntersectionObserver' in window) {
        // Observer para elementos reveal
        const revealObserver = new IntersectionObserver(function(entries) {
            entries.forEach(function(entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    revealObserver.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.1
        });

        // Observer para contadores
        const counterObserver = new IntersectionObserver(function(entries) {
            entries.forEach(function(entry) {
                if (entry.isIntersecting) {
                    animateCounter(entry.target);
                    counterObserver.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.5
        });

        // Observa elementos com classe .reveal
        document.querySelectorAll('.reveal, .reveal-left, .reveal-right, .reveal-scale, .reveal-bounce').forEach(function(el) {
            revealObserver.observe(el);
        });

        // Observa contadores
        document.querySelectorAll('.counter').forEach(function(el) {
            counterObserver.observe(el);
        });
    }

    /**
     * Navbar shadow on scroll
     */
    $(window).on('scroll', function() {
        if ($(this).scrollTop() > 50) {
            $('header').addClass('shadow-xl');
        } else {
            $('header').removeClass('shadow-xl');
        }
    });

    /**
     * Atualiza ano no footer
     */
    $('#year').text(new Date().getFullYear());
});
