/**
 * ============================================
 * AULA.JS - VIDEO PROGRESS TRACKING
 * Prefixo: lesson-
 * ============================================
 * 
 * Features:
 * - Vimeo video progress tracking
 * - Automatic lesson completion at 95%
 * - AJAX completion registration
 * - Visual feedback and notifications
 * - Debug API for development
 * 
 * Dependencies: jQuery, Vimeo Player API
 * 
 * ============================================
 */

(function ($) {
    'use strict';

    /* ============================================
       1. CONFIGURATION
       ============================================ */
    const CONFIG = {
        completionThreshold: 95,        // Percentage to mark as completed
        debugEnabled: true,             // Enable debug logging
        ajaxEndpoint: null,             // Set dynamically from data-base
        ajaxTimeout: 10000,             // 10 seconds
        debugPrefix: '[AULA]',
        autoSaveInterval: 30000,        // Auto-save progress every 30s
        retryAttempts: 3,               // AJAX retry attempts
        retryDelay: 2000                // Delay between retries (ms)
    };

    /* ============================================
       2. STATE MANAGEMENT
       ============================================ */
    const state = {
        player: null,
        completionRecorded: false,
        videoDuration: 0,
        currentTime: 0,
        progressPercentage: 0,
        videoId: null,
        lastDebugPercentage: 0,
        lastSavedProgress: 0,
        retryCount: 0,

        // Lesson data from hidden inputs
        lessonSlug: null,
        lessonId: null,
        moduleId: null
    };

    /* ============================================
       3. UTILITY FUNCTIONS
       ============================================ */

    /**
     * Debug logging with color-coded levels
     */
    function debug(message, data = null, level = 'log') {
        if (!CONFIG.debugEnabled) return;

        const timestamp = new Date().toLocaleTimeString('pt-BR');
        const prefix = `${CONFIG.debugPrefix} [${timestamp}]`;

        const styles = {
            log: 'color: #2DD4BF; font-weight: bold;',
            success: 'color: #38A169; font-weight: bold;',
            warning: 'color: #F59E0B; font-weight: bold;',
            error: 'color: #EF4444; font-weight: bold;',
            info: 'color: #3B82F6; font-weight: bold;'
        };

        const consoleMethods = {
            log: console.log,
            success: console.log,
            warning: console.warn,
            error: console.error,
            info: console.info
        };

        const style = styles[level] || styles.log;
        const consoleMethod = consoleMethods[level] || console.log;

        if (data !== null && typeof data === 'object') {
            consoleMethod.call(console, `%c${prefix} ${message}`, style, data);
        } else {
            consoleMethod.call(console, `%c${prefix} ${message}`, style);
        }
    }

    /**
     * Format seconds to HH:MM:SS
     */
    function formatTime(seconds) {
        if (!seconds || isNaN(seconds)) return '00:00:00';

        const hours = Math.floor(seconds / 3600);
        const minutes = Math.floor((seconds % 3600) / 60);
        const secs = Math.floor(seconds % 60);

        return [hours, minutes, secs]
            .map(x => x.toString().padStart(2, '0'))
            .join(':');
    }

    /**
     * Sanitize and validate data
     */
    function sanitizeData(data) {
        if (typeof data === 'string') {
            return data.trim();
        }
        return data;
    }

    /**
     * Check if element exists in DOM
     */
    function elementExists(selector) {
        return $(selector).length > 0;
    }

    /* ============================================
       4. INITIALIZATION
       ============================================ */

    /**
     * Initialize configuration from DOM
     */
    function initConfig() {
        const $body = $('body');
        const baseUrl = $body.data('base') || '';
        CONFIG.ajaxEndpoint = baseUrl + '/aula/progresso';

        debug('⚙️ Configuração inicializada', {
            endpoint: CONFIG.ajaxEndpoint,
            threshold: CONFIG.completionThreshold + '%'
        }, 'info');
    }

    /**
     * Load lesson data from hidden inputs
     */
    function loadLessonData() {
        debug('📥 Carregando dados da aula...', null, 'info');

        const $lessonSlug = $('input[name="lesson_slug"]');
        const $lessonId = $('input[name="lesson_id"]');
        const $moduleId = $('input[name="module_id"]');

        state.lessonSlug = sanitizeData($lessonSlug.val());
        state.lessonId = sanitizeData($lessonId.val());
        state.moduleId = sanitizeData($moduleId.val());

        const hasAllData = state.lessonSlug && state.lessonId && state.moduleId;

        debug(hasAllData ? '✅ Dados carregados' : '❌ Dados incompletos', {
            lessonSlug: state.lessonSlug || 'MISSING',
            lessonId: state.lessonId || 'MISSING',
            moduleId: state.moduleId || 'MISSING'
        }, hasAllData ? 'success' : 'error');

        return hasAllData;
    }

    /* ============================================
       5. VIDEO TRACKING
       ============================================ */

    /**
     * Initialize Vimeo player and tracking
     */
    function initVideoTracking() {
        debug('🎬 Inicializando tracking de vídeo', null, 'info');

        const $iframe = $('iframe[src*="player.vimeo.com"]');

        if ($iframe.length === 0) {
            debug('❌ Iframe do Vimeo não encontrado', null, 'error');
            return false;
        }

        debug('✅ Iframe encontrado', {
            count: $iframe.length,
            src: $iframe.attr('src')
        }, 'success');

        // Extract video ID
        const src = $iframe.attr('src');
        const videoIdMatch = src.match(/\/video\/(\d+)/);
        state.videoId = videoIdMatch ? videoIdMatch[1] : null;

        if (!state.videoId) {
            debug('❌ ID do vídeo não identificado', { src }, 'error');
            return false;
        }

        debug('📹 Video ID identificado', { videoId: state.videoId }, 'success');

        // Check Vimeo API
        if (typeof Vimeo === 'undefined') {
            debug('❌ Vimeo Player API não carregada', null, 'error');
            showNotification('Erro ao carregar player de vídeo', 'error');
            return false;
        }

        // Initialize player
        try {
            state.player = new Vimeo.Player($iframe[0]);
            debug('✅ Player Vimeo inicializado', null, 'success');
        } catch (error) {
            debug('❌ Erro ao inicializar player', { error: error.message }, 'error');
            return false;
        }

        // Get video duration
        state.player.getDuration()
            .then(function (duration) {
                state.videoDuration = duration;
                debug('⏱️ Duração obtida', {
                    seconds: duration,
                    formatted: formatTime(duration)
                }, 'success');
            })
            .catch(function (error) {
                debug('❌ Erro ao obter duração', { error: error.message }, 'error');
            });

        // Setup event listeners
        setupPlayerEvents();

        return true;
    }

    /**
     * Setup Vimeo player event listeners
     */
    function setupPlayerEvents() {
        if (!state.player) {
            debug('❌ Player não disponível para eventos', null, 'error');
            return;
        }

        debug('🔧 Configurando event listeners', null, 'info');

        // Time update event
        state.player.on('timeupdate', function (data) {
            state.currentTime = data.seconds;

            if (state.videoDuration > 0) {
                state.progressPercentage = (data.seconds / state.videoDuration) * 100;

                // Debug log every 5%
                const progressInt = Math.floor(state.progressPercentage / 5) * 5;
                if (progressInt !== state.lastDebugPercentage && progressInt > 0) {
                    state.lastDebugPercentage = progressInt;
                    debug(`📊 Progresso: ${progressInt}%`, {
                        tempo: formatTime(state.currentTime),
                        duração: formatTime(state.videoDuration),
                        percentual: state.progressPercentage.toFixed(2) + '%'
                    }, 'log');
                }

                // Check completion threshold
                if (state.progressPercentage >= CONFIG.completionThreshold && !state.completionRecorded) {
                    debug(`⚡ THRESHOLD ${CONFIG.completionThreshold}% ATINGIDO!`, {
                        tempo: formatTime(state.currentTime),
                        percentual: state.progressPercentage.toFixed(2) + '%'
                    }, 'success');

                    recordLessonCompletion();
                }

                // Auto-save progress every interval
                autoSaveProgress();
            }
        });

        // Play event
        state.player.on('play', function () {
            debug('▶️ Reprodução iniciada', null, 'info');
        });

        // Pause event
        state.player.on('pause', function () {
            debug('⏸️ Vídeo pausado', {
                tempo: formatTime(state.currentTime),
                percentual: state.progressPercentage.toFixed(2) + '%'
            }, 'warning');
        });

        // Ended event
        state.player.on('ended', function () {
            debug('✅ Vídeo finalizado', {
                duração: formatTime(state.videoDuration)
            }, 'success');

            // Force completion if not recorded yet
            if (!state.completionRecorded) {
                debug('⚡ Forçando registro (vídeo finalizado)', null, 'warning');
                recordLessonCompletion();
            }
        });

        // Error event
        state.player.on('error', function (error) {
            debug('❌ Erro no player', { error }, 'error');
            showNotification('Erro no player de vídeo', 'error');
        });

        debug('✅ Event listeners configurados', null, 'success');
    }

    /**
     * Auto-save progress periodically
     */
    function autoSaveProgress() {
        const now = Date.now();
        const timeSinceLastSave = now - state.lastSavedProgress;

        if (timeSinceLastSave >= CONFIG.autoSaveInterval) {
            state.lastSavedProgress = now;

            // Only save if significant progress (not at start)
            if (state.progressPercentage > 5 && state.progressPercentage < CONFIG.completionThreshold) {
                debug('💾 Auto-salvando progresso', {
                    percentual: state.progressPercentage.toFixed(2) + '%'
                }, 'info');

                // TODO: Implement auto-save endpoint if needed
                // saveProgressToServer(state.progressPercentage);
            }
        }
    }

    /* ============================================
       6. AJAX COMPLETION
       ============================================ */

    /**
     * Record lesson completion via AJAX
     */
    function recordLessonCompletion() {
        if (state.completionRecorded) {
            debug('⚠️ Conclusão já registrada', null, 'warning');
            return;
        }

        state.completionRecorded = true;
        debug('🔄 Iniciando registro de conclusão', null, 'info');

        // Validate lesson data
        if (!state.lessonSlug || !state.lessonId || !state.moduleId) {
            debug('❌ Dados da aula incompletos', {
                lessonSlug: state.lessonSlug || 'MISSING',
                lessonId: state.lessonId || 'MISSING',
                moduleId: state.moduleId || 'MISSING'
            }, 'error');

            state.completionRecorded = false;
            showNotification('Erro: Dados da aula não encontrados', 'error');
            return;
        }

        // Prepare request data
        const requestData = {
            lesson_slug: state.lessonSlug,
            lesson_id: state.lessonId,
            module_id: state.moduleId,
            progress_percentage: 100,
            completed_at: new Date().toISOString(),
            video_duration: state.videoDuration,
            watch_time: state.currentTime,
            video_id: state.videoId
        };

        debug('📤 Enviando dados AJAX', requestData, 'info');

        // Send AJAX request with retry logic
        sendCompletionRequest(requestData);
    }

    /**
     * Send AJAX request with retry capability
     */
    function sendCompletionRequest(data, attempt = 1) {
        $.ajax({
            url: CONFIG.ajaxEndpoint,
            type: 'POST',
            contentType: 'application/json',
            dataType: 'json',
            data: JSON.stringify(data),
            timeout: CONFIG.ajaxTimeout,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            },
            success: function (response) {
                handleCompletionSuccess(response);
            },
            error: function (jqXHR, textStatus, errorThrown) {
                handleCompletionError(jqXHR, textStatus, errorThrown, data, attempt);
            }
        });
    }

    /**
     * Handle successful completion response
     */
    function handleCompletionSuccess(response) {
        debug('✅ SUCESSO! Conclusão registrada', response, 'success');

        if (response.success) {
            const reward = response.reward || 0;

            // Mark body as completed
            $('body').addClass('lesson-completed');

            // Show visual feedback
            showCompletionBadge(reward);
            showNotification(`Aula finalizada! Você ganhou D$ ${reward}`, 'success');

            // Update page elements
            updatePageCompletion(reward);

        } else {
            debug('⚠️ Resposta com erro', response, 'warning');
            showNotification(response.message || 'Erro ao registrar conclusão', 'warning');
        }
    }

    /**
     * Handle AJAX error with retry logic
     */
    function handleCompletionError(jqXHR, textStatus, errorThrown, data, attempt) {
        debug('❌ Erro na requisição AJAX', {
            attempt: attempt,
            status: jqXHR.status,
            statusText: textStatus,
            error: errorThrown,
            response: jqXHR.responseJSON
        }, 'error');

        // Retry if attempts remaining
        if (attempt < CONFIG.retryAttempts) {
            const nextAttempt = attempt + 1;
            debug(`🔄 Tentando novamente (${nextAttempt}/${CONFIG.retryAttempts})`, null, 'warning');

            setTimeout(function () {
                sendCompletionRequest(data, nextAttempt);
            }, CONFIG.retryDelay);
        } else {
            debug('❌ Todas as tentativas falharam', null, 'error');
            state.completionRecorded = false;
            showNotification('Erro ao registrar conclusão. Tente novamente mais tarde.', 'error');
        }
    }

    /* ============================================
       7. UI FEEDBACK
       ============================================ */

    /**
     * Show animated completion badge
     */
    function showCompletionBadge(reward) {
        const $badge = $(`
            <div class="lesson-completion-modal" style="
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: rgba(0, 0, 0, 0.75);
                display: flex;
                align-items: center;
                justify-content: center;
                z-index: 10000;
                animation: fadeIn 0.3s ease-out;
            ">
                <div class="lesson-completion-badge" style="
                    background: linear-gradient(135deg, var(--beaba-success) 0%, var(--brand-cyan) 100%);
                    color: var(--white);
                    padding: var(--space-12);
                    border-radius: var(--radius-super-xl);
                    box-shadow: var(--shadow-xl);
                    text-align: center;
                    max-width: 500px;
                    animation: slideInScale 0.5s ease-out;
                ">
                    <div style="font-size: var(--text-6xl); margin-bottom: var(--space-6);">🎉</div>
                    <h2 style="
                        margin: 0 0 var(--space-3) 0;
                        font-size: var(--text-4xl);
                        font-weight: var(--font-black);
                    ">Aula Finalizada!</h2>
                    <p style="
                        margin: 0 0 var(--space-6) 0;
                        font-size: var(--text-base);
                        opacity: 0.95;
                    ">Parabéns por completar a aula com sucesso!</p>
                    <div style="
                        background: rgba(255, 255, 255, 0.2);
                        padding: var(--space-6);
                        border-radius: var(--radius-xl);
                        margin-bottom: var(--space-6);
                    ">
                        <div style="
                            font-size: var(--text-xs);
                            font-weight: var(--font-extrabold);
                            text-transform: uppercase;
                            letter-spacing: 0.5px;
                            margin-bottom: var(--space-2);
                            opacity: 0.9;
                        ">RECOMPENSA GANHA</div>
                        <div style="
                            font-size: var(--text-5xl);
                            font-weight: var(--font-black);
                            color: var(--beaba-yellow);
                        ">D$ ${reward}</div>
                    </div>
                    <button class="btn btn-primary" onclick="$(this).closest('.lesson-completion-modal').fadeOut(300, function() { $(this).remove(); });" style="
                        background: var(--white);
                        color: var(--brand-cyan);
                        border: none;
                    ">
                        CONTINUAR
                    </button>
                </div>
            </div>
        `);

        $('body').append($badge);

        debug('🎊 Badge de conclusão exibido', { reward }, 'success');
    }

    /**
     * Update page UI after completion
     */
    function updatePageCompletion(reward) {
        // Update header if exists
        const $header = $('.lesson-page-header');
        if ($header.length && !$header.find('.lesson-completion-tag').length) {
            const $tag = $(`
                <div class="lesson-completion-tag" style="
                    display: inline-block;
                    background: var(--beaba-success);
                    color: var(--white);
                    padding: var(--space-2) var(--space-4);
                    border-radius: var(--radius-full);
                    font-size: var(--text-xs);
                    font-weight: var(--font-extrabold);
                    text-transform: uppercase;
                    letter-spacing: 0.5px;
                    margin-left: var(--space-4);
                    vertical-align: middle;
                ">
                    ✅ CONCLUÍDA
                </div>
            `);
            $header.find('.lesson-page-title').append($tag);
        }

        // Update CTA card if exists
        const $ctaCard = $('.lesson-cta-section, .lesson-action-card');
        if ($ctaCard.length && !$ctaCard.find('.lesson-completion-message').length) {
            const $message = $(`
                <div class="lesson-completion-message" style="
                    margin-top: var(--space-6);
                    padding: var(--space-4);
                    background: var(--brand-cyan-light);
                    border-left: 4px solid var(--brand-cyan);
                    border-radius: var(--radius-lg);
                    color: var(--brand-cyan-dark);
                    font-size: var(--text-sm);
                    font-weight: var(--font-semibold);
                ">
                    <strong>✅ Aula concluída com sucesso!</strong><br>
                    Você ganhou <strong>D$ ${reward}</strong>. Continue para o próximo desafio!
                </div>
            `);
            $ctaCard.append($message);
        }

        debug('📄 Página atualizada', { reward }, 'success');
    }

    /**
     * Show notification message
     */
    function showNotification(message, type = 'info') {
        const icons = {
            success: '✅',
            error: '❌',
            warning: '⚠️',
            info: 'ℹ️'
        };

        const colors = {
            success: 'var(--beaba-success)',
            error: 'var(--feedback-error)',
            warning: 'var(--feedback-warning)',
            info: 'var(--feedback-info)'
        };

        const icon = icons[type] || icons.info;
        const bgColor = colors[type] || colors.info;

        // Create toast container if doesn't exist
        if (!elementExists('#lesson-toast-container')) {
            $('body').append(`
                <div id="lesson-toast-container" style="
                    position: fixed;
                    top: var(--space-8);
                    right: var(--space-8);
                    z-index: 9999;
                    display: flex;
                    flex-direction: column;
                    gap: var(--space-3);
                "></div>
            `);
        }

        const $toast = $(`
            <div class="lesson-toast lesson-toast-${type}" style="
                background: ${bgColor};
                color: var(--white);
                padding: var(--space-4) var(--space-6);
                border-radius: var(--radius-xl);
                box-shadow: var(--shadow-lg);
                display: flex;
                align-items: center;
                gap: var(--space-3);
                min-width: 300px;
                max-width: 400px;
                font-size: var(--text-sm);
                font-weight: var(--font-semibold);
                animation: slideInRight 0.3s ease-out;
            ">
                <span style="font-size: var(--text-2xl);">${icon}</span>
                <span style="flex: 1;">${message}</span>
                <button onclick="$(this).closest('.lesson-toast').fadeOut(200, function() { $(this).remove(); });" style="
                    background: none;
                    border: none;
                    color: var(--white);
                    font-size: var(--text-xl);
                    cursor: pointer;
                    opacity: 0.7;
                    padding: 0;
                    width: 24px;
                    height: 24px;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                " aria-label="Fechar">×</button>
            </div>
        `);

        $('#lesson-toast-container').append($toast);

        // Auto-remove after 5 seconds
        setTimeout(function () {
            $toast.fadeOut(300, function () {
                $(this).remove();
            });
        }, 5000);

        debug(`Toast: ${type}`, { message }, 'log');
    }

    /* ============================================
       8. PAGE INTERACTIONS
       ============================================ */

    /**
     * Setup page interaction handlers
     */
    function initPageInteractions() {
        debug('🖱️ Configurando interações da página', null, 'info');

        // Back button click
        $(document).on('click', '.lesson-back-btn', function (e) {
            debug('← Botão voltar clicado', null, 'log');
        });

        // CTA button click
        $(document).on('click', '.lesson-action-btn', function (e) {
            debug('→ Botão de ação clicado', {
                href: $(this).attr('href')
            }, 'log');
        });

        debug('✅ Interações configuradas', null, 'success');
    }

    /* ============================================
       9. ANIMATIONS (CSS)
       ============================================ */

    /**
     * Inject animation styles
     */
    function injectAnimations() {
        if (elementExists('#lesson-animations')) return;

        const $style = $(`
            <style id="lesson-animations">
                @keyframes fadeIn {
                    from { opacity: 0; }
                    to { opacity: 1; }
                }

                @keyframes slideInScale {
                    from {
                        opacity: 0;
                        transform: scale(0.8) translateY(20px);
                    }
                    to {
                        opacity: 1;
                        transform: scale(1) translateY(0);
                    }
                }

                @keyframes slideInRight {
                    from {
                        opacity: 0;
                        transform: translateX(100%);
                    }
                    to {
                        opacity: 1;
                        transform: translateX(0);
                    }
                }

                /* Smooth scroll */
                html {
                    scroll-behavior: smooth;
                }

                /* Completion state styles */
                body.lesson-completed .lesson-video-container {
                    border: 3px solid var(--beaba-success);
                }

                body.lesson-completed .lesson-reward-card {
                    background: linear-gradient(135deg, var(--beaba-success) 0%, var(--brand-cyan) 100%);
                }
            </style>
        `);

        $('head').append($style);
    }

    /* ============================================
       10. DEBUG API
       ============================================ */

    /**
     * Expose debug API to window
     */
    function exposeDebugAPI() {
        window.lessonDebug = {
            // Get current state
            getState: function () {
                return {
                    ...state,
                    videoDurationFormatted: formatTime(state.videoDuration),
                    currentTimeFormatted: formatTime(state.currentTime),
                    progressPercentage: state.progressPercentage.toFixed(2) + '%'
                };
            },

            // Reset completion flag
            resetCompletion: function () {
                state.completionRecorded = false;
                state.lastDebugPercentage = 0;
                $('body').removeClass('lesson-completed');
                $('.lesson-completion-tag').remove();
                $('.lesson-completion-message').remove();
                debug('🔄 Conclusão resetada (debug)', null, 'warning');
                return 'Completion reset successfully';
            },

            // Force completion (for testing)
            forceCompletion: function () {
                debug('⚡ FORÇANDO conclusão (debug mode)', null, 'warning');
                state.completionRecorded = false;
                recordLessonCompletion();
                return 'Forcing completion...';
            },

            // Toggle debug mode
            toggleDebug: function () {
                CONFIG.debugEnabled = !CONFIG.debugEnabled;
                const status = CONFIG.debugEnabled ? 'ATIVADO' : 'DESATIVADO';
                console.log(`%c[AULA] Debug ${status}`, 'color: #F59E0B; font-weight: bold;');
                return `Debug ${status}`;
            },

            // Get player info
            getPlayer: function () {
                if (!state.player) return 'Player not initialized';
                return state.player;
            },

            // Show test notification
            testNotification: function (type = 'success') {
                showNotification('Esta é uma notificação de teste', type);
                return 'Notification shown';
            },

            // Get configuration
            getConfig: function () {
                return CONFIG;
            }
        };

        debug('🔧 Debug API exposta', {
            accessVia: 'window.lessonDebug',
            methods: Object.keys(window.lessonDebug)
        }, 'info');
    }

    /* ============================================
       11. INITIALIZATION
       ============================================ */

    /**
     * Main initialization function
     */
    function init() {
        debug('🚀 Inicializando módulo de aula', null, 'success');

        // Step 1: Configuration
        initConfig();

        // Step 2: Inject animations
        injectAnimations();

        // Step 3: Load lesson data
        const hasLessonData = loadLessonData();

        if (!hasLessonData) {
            debug('⚠️ Dados da aula não encontrados - funcionalidades limitadas', null, 'warning');
        }

        // Step 4: Initialize video tracking
        const videoInitialized = initVideoTracking();

        if (!videoInitialized) {
            debug('⚠️ Tracking de vídeo não disponível', null, 'warning');
        }

        // Step 5: Setup page interactions
        initPageInteractions();

        // Step 6: Expose debug API
        exposeDebugAPI();

        debug('✅ Módulo inicializado com sucesso', {
            lessonData: hasLessonData,
            videoTracking: videoInitialized,
            debugAPI: 'window.lessonDebug'
        }, 'success');
    }

    /* ============================================
       12. DOCUMENT READY
       ============================================ */

    $(document).ready(function () {
        init();
    });

})(jQuery);