/**
 * Beabá do DinDin - Design System v1.0
 * Sistema de componentes interativos reutilizáveis
 * @author Design System Team
 * @version 1.0.0
 */

(function (window) {
    'use strict';

    // ==================== NAMESPACE ====================
    const BeabaDS = {
        version: '1.0.0',
        config: {
            toastDuration: 5000,
            animationDuration: 300,
            breakpoints: {
                mobile: 768,
                tablet: 1024,
                desktop: 1280
            }
        }
    };

    // ==================== UTILIDADES ====================
    const Utils = {
        // Selecionar elemento(s)
        select: (selector, parent = document) => {
            return parent.querySelector(selector);
        },

        selectAll: (selector, parent = document) => {
            return Array.from(parent.querySelectorAll(selector));
        },

        // Adicionar/remover classes
        addClass: (element, className) => {
            if (!element) return;
            element.classList.add(className);
        },

        removeClass: (element, className) => {
            if (!element) return;
            element.classList.remove(className);
        },

        toggleClass: (element, className) => {
            if (!element) return;
            element.classList.toggle(className);
        },

        hasClass: (element, className) => {
            if (!element) return false;
            return element.classList.contains(className);
        },

        // Verificar se é mobile
        isMobile: () => {
            return window.innerWidth < BeabaDS.config.breakpoints.mobile;
        },

        isTablet: () => {
            return window.innerWidth >= BeabaDS.config.breakpoints.mobile &&
                window.innerWidth < BeabaDS.config.breakpoints.tablet;
        },

        // Debounce
        debounce: (func, wait = 250) => {
            let timeout;
            return function executedFunction(...args) {
                const later = () => {
                    clearTimeout(timeout);
                    func(...args);
                };
                clearTimeout(timeout);
                timeout = setTimeout(later, wait);
            };
        },

        // Throttle
        throttle: (func, limit = 250) => {
            let inThrottle;
            return function (...args) {
                if (!inThrottle) {
                    func.apply(this, args);
                    inThrottle = true;
                    setTimeout(() => inThrottle = false, limit);
                }
            };
        }
    };

    // ==================== THEME MANAGER ====================
    const ThemeManager = {
        init() {
            this.themeToggle = Utils.select('#themeToggle');
            this.themeIcon = Utils.select('#themeIcon');
            this.html = document.documentElement;

            if (this.themeToggle) {
                this.setupEventListeners();
                this.loadSavedTheme();
            }
        },

        setupEventListeners() {
            this.themeToggle.addEventListener('click', () => this.toggleTheme());
        },

        toggleTheme() {
            Utils.toggleClass(this.html, 'dark');
            const isDark = Utils.hasClass(this.html, 'dark');
            this.updateIcon(isDark);
            this.saveTheme(isDark ? 'dark' : 'light');
            this.dispatchThemeChange(isDark);
        },

        updateIcon(isDark) {
            if (this.themeIcon) {
                this.themeIcon.textContent = isDark ? '☀️' : '🌙';
            }
        },

        saveTheme(theme) {
            try {
                localStorage.setItem('beaba-theme', theme);
            } catch (e) {
                console.warn('Não foi possível salvar o tema:', e);
            }
        },

        loadSavedTheme() {
            try {
                const savedTheme = localStorage.getItem('beaba-theme');
                if (savedTheme === 'dark') {
                    Utils.addClass(this.html, 'dark');
                    this.updateIcon(true);
                }
            } catch (e) {
                console.warn('Não foi possível carregar o tema:', e);
            }
        },

        dispatchThemeChange(isDark) {
            const event = new CustomEvent('beaba:themeChange', {
                detail: { theme: isDark ? 'dark' : 'light' }
            });
            document.dispatchEvent(event);
        }
    };

    // ==================== NAVIGATION ====================
    const Navigation = {
        init() {
            this.navLinks = Utils.selectAll('.nav-link');
            this.sections = Utils.selectAll('.section');
            this.sidebar = Utils.select('#sidebar');
            this.mobileMenuBtn = Utils.select('#mobileMenuBtn');

            if (this.navLinks.length > 0) {
                this.setupScrollSpy();
                this.setupSmoothScroll();
            }

            if (this.sidebar && this.mobileMenuBtn) {
                this.setupMobileMenu();
            }
        },

        setupScrollSpy() {
            const handleScroll = Utils.throttle(() => {
                this.updateActiveNav();
            }, 100);

            window.addEventListener('scroll', handleScroll);
            window.addEventListener('load', () => this.updateActiveNav());
        },

        updateActiveNav() {
            let currentSection = '';
            const scrollPos = window.pageYOffset;

            this.sections.forEach(section => {
                const sectionTop = section.offsetTop - 100;
                const sectionHeight = section.clientHeight;

                if (scrollPos >= sectionTop && scrollPos < sectionTop + sectionHeight) {
                    currentSection = section.getAttribute('id');
                }
            });

            this.navLinks.forEach(link => {
                Utils.removeClass(link, 'active');
                if (link.getAttribute('href') === `#${currentSection}`) {
                    Utils.addClass(link, 'active');
                }
            });
        },

        setupSmoothScroll() {
            this.navLinks.forEach(link => {
                link.addEventListener('click', (e) => {
                    e.preventDefault();
                    const targetId = link.getAttribute('href');
                    const targetSection = Utils.select(targetId);

                    if (targetSection) {
                        window.scrollTo({
                            top: targetSection.offsetTop - 80,
                            behavior: 'smooth'
                        });

                        // Fechar menu mobile
                        if (Utils.isMobile() && this.sidebar) {
                            Utils.removeClass(this.sidebar, 'open');
                        }
                    }
                });
            });
        },

        setupMobileMenu() {
            this.mobileMenuBtn.addEventListener('click', () => {
                Utils.toggleClass(this.sidebar, 'open');
            });

            // Fechar ao clicar fora
            document.addEventListener('click', (e) => {
                if (Utils.isMobile() &&
                    !this.sidebar.contains(e.target) &&
                    !this.mobileMenuBtn.contains(e.target)) {
                    Utils.removeClass(this.sidebar, 'open');
                }
            });

            // Fechar ao pressionar ESC
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && Utils.hasClass(this.sidebar, 'open')) {
                    Utils.removeClass(this.sidebar, 'open');
                }
            });
        }
    };

    // ==================== MODAL ====================
    const Modal = {
        activeModal: null,

        init() {
            this.setupModalTriggers();
        },

        setupModalTriggers() {
            // Botões de abrir modal
            Utils.selectAll('[data-modal-target]').forEach(trigger => {
                trigger.addEventListener('click', (e) => {
                    e.preventDefault();
                    const targetId = trigger.getAttribute('data-modal-target');
                    this.open(targetId);
                });
            });

            // Botões antigos (compatibilidade)
            const openModalBtn = Utils.select('#openModal');
            const modalOverlay = Utils.select('#modalOverlay');

            if (openModalBtn && modalOverlay) {
                openModalBtn.addEventListener('click', () => {
                    this.openElement(modalOverlay);
                });
            }
        },

        open(modalId) {
            const modal = Utils.select(modalId);
            if (modal) {
                this.openElement(modal);
            }
        },

        openElement(modalElement) {
            Utils.removeClass(modalElement, 'hidden');
            document.body.style.overflow = 'hidden';
            this.activeModal = modalElement;

            // Setup close handlers
            this.setupCloseHandlers(modalElement);

            // Dispatch event
            const event = new CustomEvent('beaba:modalOpen', {
                detail: { modal: modalElement }
            });
            document.dispatchEvent(event);
        },

        setupCloseHandlers(modalElement) {
            // Botão de fechar
            const closeBtn = Utils.select('.modal-close, [data-modal-close]', modalElement);
            if (closeBtn) {
                closeBtn.addEventListener('click', () => this.close(modalElement));
            }

            // Botão cancelar
            const cancelBtn = Utils.select('#cancelModal, [data-modal-cancel]', modalElement);
            if (cancelBtn) {
                cancelBtn.addEventListener('click', () => this.close(modalElement));
            }

            // Click no overlay
            modalElement.addEventListener('click', (e) => {
                if (e.target === modalElement) {
                    this.close(modalElement);
                }
            });

            // ESC key
            const escHandler = (e) => {
                if (e.key === 'Escape' && this.activeModal === modalElement) {
                    this.close(modalElement);
                }
            };
            document.addEventListener('keydown', escHandler);
            modalElement._escHandler = escHandler;
        },

        close(modalElement) {
            Utils.addClass(modalElement, 'hidden');
            document.body.style.overflow = 'auto';

            if (modalElement._escHandler) {
                document.removeEventListener('keydown', modalElement._escHandler);
            }

            if (this.activeModal === modalElement) {
                this.activeModal = null;
            }

            // Dispatch event
            const event = new CustomEvent('beaba:modalClose', {
                detail: { modal: modalElement }
            });
            document.dispatchEvent(event);
        }
    };

    // ==================== TOAST ====================
    const Toast = {
        container: null,

        init() {
            this.createContainer();
            this.setupTriggers();
        },

        createContainer() {
            let container = Utils.select('#toastContainer');
            if (!container) {
                container = document.createElement('div');
                container.id = 'toastContainer';
                container.className = 'toast-container';
                document.body.appendChild(container);
            }
            this.container = container;
        },

        setupTriggers() {
            const triggers = {
                '#showSuccessToast': () => this.show('success', 'Sucesso!', 'Suas alterações foram salvas com sucesso.'),
                '#showErrorToast': () => this.show('error', 'Erro!', 'Não foi possível processar sua solicitação.'),
                '#showWarningToast': () => this.show('warning', 'Atenção!', 'Você tem ações pendentes que precisam ser concluídas.'),
                '#showInfoToast': () => this.show('info', 'Informação', 'Novo conteúdo disponível no módulo 3.')
            };

            Object.entries(triggers).forEach(([selector, handler]) => {
                const btn = Utils.select(selector);
                if (btn) {
                    btn.addEventListener('click', handler);
                }
            });
        },

        show(type, title, message, duration = BeabaDS.config.toastDuration) {
            const icons = {
                success: { emoji: '✓', color: 'success' },
                error: { emoji: '⚠', color: 'error' },
                warning: { emoji: '!', color: 'warning' },
                info: { emoji: 'ℹ', color: 'info' }
            };

            const icon = icons[type] || icons.info;
            const toast = document.createElement('div');
            toast.className = 'toast animate-slide-up';
            toast.innerHTML = `
                <div class="toast-icon ${icon.color}">${icon.emoji}</div>
                <div class="toast-content">
                    <h4 class="toast-title">${title}</h4>
                    <p class="toast-message">${message}</p>
                </div>
                <button class="toast-close" aria-label="Fechar notificação">✕</button>
            `;

            this.container.appendChild(toast);

            // Close button
            const closeBtn = Utils.select('.toast-close', toast);
            closeBtn.addEventListener('click', () => this.dismiss(toast));

            // Auto dismiss
            setTimeout(() => {
                if (toast.parentElement) {
                    this.dismiss(toast);
                }
            }, duration);

            // Dispatch event
            const event = new CustomEvent('beaba:toastShow', {
                detail: { type, title, message, element: toast }
            });
            document.dispatchEvent(event);

            return toast;
        },

        dismiss(toast) {
            toast.style.animation = 'fadeOut 0.3s ease-out';
            setTimeout(() => {
                if (toast.parentElement) {
                    toast.remove();
                }
            }, BeabaDS.config.animationDuration);
        }
    };

    // ==================== DROPDOWN ====================
    const Dropdown = {
        init() {
            this.setupDropdowns();
        },

        setupDropdowns() {
            Utils.selectAll('.dropdown').forEach(dropdown => {
                this.initDropdown(dropdown);
            });
        },

        initDropdown(dropdown) {
            const toggle = Utils.select('.dropdown-toggle', dropdown);
            if (!toggle) return;

            toggle.addEventListener('click', (e) => {
                e.stopPropagation();
                this.toggle(dropdown);
            });

            // Fechar ao clicar em item
            Utils.selectAll('.dropdown-item', dropdown).forEach(item => {
                item.addEventListener('click', () => {
                    this.close(dropdown);
                });
            });

            // Fechar ao clicar fora
            document.addEventListener('click', (e) => {
                if (!dropdown.contains(e.target)) {
                    this.close(dropdown);
                }
            });
        },

        toggle(dropdown) {
            // Fechar outros dropdowns
            Utils.selectAll('.dropdown.active').forEach(other => {
                if (other !== dropdown) {
                    Utils.removeClass(other, 'active');
                }
            });

            Utils.toggleClass(dropdown, 'active');
        },

        close(dropdown) {
            Utils.removeClass(dropdown, 'active');
        }
    };

    // ==================== ACCORDION ====================
    const Accordion = {
        init() {
            this.setupAccordions();
        },

        setupAccordions() {
            Utils.selectAll('.accordion').forEach(accordion => {
                this.initAccordion(accordion);
            });
        },

        initAccordion(accordion) {
            const header = Utils.select('.accordion-header', accordion);
            if (!header) return;

            header.addEventListener('click', () => {
                this.toggle(accordion);
            });
        },

        toggle(accordion) {
            const isActive = Utils.hasClass(accordion, 'active');

            // Fechar outros accordions (comportamento de grupo)
            const group = accordion.parentElement;
            if (group) {
                Utils.selectAll('.accordion.active', group).forEach(other => {
                    if (other !== accordion) {
                        Utils.removeClass(other, 'active');
                    }
                });
            }

            if (isActive) {
                Utils.removeClass(accordion, 'active');
            } else {
                Utils.addClass(accordion, 'active');
            }

            // Dispatch event
            const event = new CustomEvent('beaba:accordionToggle', {
                detail: { accordion, isOpen: !isActive }
            });
            document.dispatchEvent(event);
        }
    };

    // ==================== TABS ====================
    const Tabs = {
        init() {
            this.setupTabs();
        },

        setupTabs() {
            Utils.selectAll('.tabs').forEach(tabContainer => {
                this.initTabContainer(tabContainer);
            });
        },

        initTabContainer(tabContainer) {
            const buttons = Utils.selectAll('.tab', tabContainer);
            const contents = Utils.selectAll('.tab-content', tabContainer);

            buttons.forEach(button => {
                button.addEventListener('click', () => {
                    const targetTab = button.getAttribute('data-tab');
                    this.switchTab(buttons, contents, button, targetTab);
                });
            });
        },

        switchTab(buttons, contents, activeButton, targetId) {
            // Desativar todos
            buttons.forEach(btn => Utils.removeClass(btn, 'active'));
            contents.forEach(content => Utils.removeClass(content, 'active'));

            // Ativar selecionado
            Utils.addClass(activeButton, 'active');
            const targetContent = Utils.select(`#${targetId}`);
            if (targetContent) {
                Utils.addClass(targetContent, 'active');
            }

            // Dispatch event
            const event = new CustomEvent('beaba:tabSwitch', {
                detail: { tabId: targetId }
            });
            document.dispatchEvent(event);
        }
    };

    // ==================== FORMS ====================
    const Forms = {
        init() {
            this.setupValidation();
            this.setupCustomInputs();
        },

        setupValidation() {
            Utils.selectAll('form[data-validate]').forEach(form => {
                form.addEventListener('submit', (e) => {
                    if (!this.validateForm(form)) {
                        e.preventDefault();
                    }
                });
            });
        },

        validateForm(form) {
            let isValid = true;
            const inputs = Utils.selectAll('input[required], textarea[required], select[required]', form);

            inputs.forEach(input => {
                if (!input.value.trim()) {
                    this.showError(input, 'Este campo é obrigatório');
                    isValid = false;
                } else {
                    this.clearError(input);
                }
            });

            return isValid;
        },

        showError(input, message) {
            Utils.addClass(input, 'error');
            const formGroup = input.closest('.form-group');
            if (formGroup) {
                let feedback = Utils.select('.form-feedback', formGroup);
                if (!feedback) {
                    feedback = document.createElement('p');
                    feedback.className = 'form-feedback error';
                    formGroup.appendChild(feedback);
                }
                feedback.textContent = message;
            }
        },

        clearError(input) {
            Utils.removeClass(input, 'error');
            const formGroup = input.closest('.form-group');
            if (formGroup) {
                const feedback = Utils.select('.form-feedback', formGroup);
                if (feedback) {
                    feedback.remove();
                }
            }
        },

        setupCustomInputs() {
            // Input máscaras, etc podem ser adicionadas aqui
        }
    };

    // ==================== ACCESSIBILITY ====================
    const Accessibility = {
        init() {
            this.setupKeyboardNavigation();
            this.setupFocusManagement();
        },

        setupKeyboardNavigation() {
            // Navegação por Tab já é nativa, mas podemos melhorar
            document.addEventListener('keydown', (e) => {
                // Highlight focus visible apenas para navegação por teclado
                if (e.key === 'Tab') {
                    document.body.classList.add('user-is-tabbing');
                }
            });

            document.addEventListener('mousedown', () => {
                document.body.classList.remove('user-is-tabbing');
            });
        },

        setupFocusManagement() {
            // Gerenciar foco em modals
            document.addEventListener('beaba:modalOpen', (e) => {
                const modal = e.detail.modal;
                const focusableElements = Utils.selectAll(
                    'button, [href], input, select, textarea, [tabindex]:not([tabindex="-1"])',
                    modal
                );

                if (focusableElements.length > 0) {
                    focusableElements[0].focus();
                }
            });
        }
    };

    // ==================== INICIALIZAÇÃO ====================
    BeabaDS.init = function () {
        console.log(`🎨 Beabá do DinDin Design System v${this.version} inicializando...`);

        // Inicializar todos os módulos
        ThemeManager.init();
        Navigation.init();
        Modal.init();
        Toast.init();
        Dropdown.init();
        Accordion.init();
        Tabs.init();
        Forms.init();
        Accessibility.init();

        console.log('✅ Design System carregado com sucesso!');

        // Dispatch evento de inicialização
        const event = new CustomEvent('beaba:dsReady', {
            detail: { version: this.version }
        });
        document.dispatchEvent(event);
    };

    // ==================== API PÚBLICA ====================
    BeabaDS.theme = ThemeManager;
    BeabaDS.modal = Modal;
    BeabaDS.toast = Toast;
    BeabaDS.dropdown = Dropdown;
    BeabaDS.accordion = Accordion;
    BeabaDS.tabs = Tabs;
    BeabaDS.forms = Forms;
    BeabaDS.utils = Utils;

    // Exportar para o escopo global
    window.BeabaDS = BeabaDS;

    // Auto-inicializar quando o DOM estiver pronto
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', () => BeabaDS.init());
    } else {
        BeabaDS.init();
    }

})(window);