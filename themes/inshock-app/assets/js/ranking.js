/**
 * Ranking Page Script
 * Beabá Do Dindin - Ranking dos Estudantes
 */

document.addEventListener('DOMContentLoaded', function() {
    initializeRankingPage();
});

/**
 * Inicializa funcionalidades da página de ranking
 */
function initializeRankingPage() {
    // Animate progress bars on page load
    animateProgressBars();

    // Setup card hover effects
    setupCardInteractions();

    // Initialize tooltips if needed
    initializeTooltips();
}

/**
 * Anima as barras de progresso ao carregar a página
 */
function animateProgressBars() {
    const progressFills = document.querySelectorAll('.ranking-progress-fill, .ranking-progress-bar .ranking-progress-fill');

    progressFills.forEach((fill) => {
        const width = fill.style.width || '0%';
        fill.style.width = '0%';

        // Trigger reflow to ensure transition happens
        setTimeout(() => {
            fill.style.width = width;
        }, 100);
    });
}

/**
 * Setup interações com cards
 */
function setupCardInteractions() {
    const rankingCards = document.querySelectorAll('.ranking-card');

    rankingCards.forEach((card) => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-4px)';
        });

        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });
    });
}

/**
 * Inicializa tooltips
 */
function initializeTooltips() {
    const tooltipElements = document.querySelectorAll('[data-tooltip]');

    tooltipElements.forEach((element) => {
        const tooltipText = element.getAttribute('data-tooltip');
        const tooltip = document.createElement('div');
        tooltip.className = 'tooltip';
        tooltip.textContent = tooltipText;
        element.parentNode.insertBefore(tooltip, element.nextSibling);
    });
}

/**
 * Formata número como moeda/pontos
 */
function formatPoints(points) {
    return new Intl.NumberFormat('pt-BR').format(points);
}

/**
 * Formata percentual com uma casa decimal
 */
function formatPercentage(percentage) {
    return percentage.toFixed(1).replace('.', ',') + '%';
}

/**
 * Scrolls suavemente para um elemento
 */
function smoothScroll(selector) {
    const element = document.querySelector(selector);
    if (element) {
        element.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
}

/**
 * Event listeners para botões de ação
 */
document.querySelectorAll('.action-btn').forEach((btn) => {
    btn.addEventListener('click', function(e) {
        const href = this.getAttribute('href');
        if (!href.startsWith('http') && href !== '#') {
            // Adiciona animação antes de navegar
            this.style.opacity = '0.7';
            setTimeout(() => {
                this.style.opacity = '1';
            }, 200);
        }
    });
});


