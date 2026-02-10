/**
 * Module Review Page JavaScript
 * Handles interactive features on the module review page
 */

$(document).ready(function () {
    initializeRatingButton();
    initializePageActions();
});

/**
 * Initialize rating button
 */
function initializeRatingButton() {
    $('#rateModuleBtn').on('click', function (e) {
        e.preventDefault();
        showRatingModal();
    });
}

/**
 * Show rating modal with star system
 */
function showRatingModal() {
    const modalHTML = `
        <div class="rating-modal-overlay" id="ratingModalOverlay">
            <div class="rating-modal">
                <div class="rating-modal-header">
                    <h2 class="rating-modal-title">Avalie Este Módulo</h2>
                    <button class="rating-modal-close" id="closeRatingBtn" type="button">
                        <i class="fas fa-times"></i>
                    </button>
                </div>

                <div class="rating-modal-body">
                    <p class="rating-modal-instruction">Como foi sua experiência com este módulo?</p>

                    <div class="rating-stars" id="modalRatingStars">
                        <i class="fas fa-star" data-rating="1"></i>
                        <i class="fas fa-star" data-rating="2"></i>
                        <i class="fas fa-star" data-rating="3"></i>
                        <i class="fas fa-star" data-rating="4"></i>
                        <i class="fas fa-star" data-rating="5"></i>
                    </div>

                    <textarea
                        id="ratingComment"
                        class="rating-comment"
                        placeholder="Deixe um comentário sobre o módulo (opcional)"
                        rows="4"
                    ></textarea>
                </div>

                <div class="rating-modal-footer">
                    <button class="btn btn-secondary" id="cancelRatingBtn" type="button">Cancelar</button>
                    <button class="btn btn-orange" id="submitRatingBtn" type="button" disabled>Enviar Avaliação</button>
                </div>
            </div>
        </div>
    `;

    // Insert modal into DOM
    $('body').append(modalHTML);

    // Get modal elements
    const $modal = $('#ratingModalOverlay');
    const $stars = $('#modalRatingStars i');
    const $closeBtn = $('#closeRatingBtn');
    const $cancelBtn = $('#cancelRatingBtn');
    const $submitBtn = $('#submitRatingBtn');
    const $commentInput = $('#ratingComment');

    let selectedRating = 0;

    // Star rating interaction
    $stars.on('mouseenter', function () {
        const hoverRating = $(this).data('rating');
        highlightStars($stars, hoverRating, true);
    });

    $stars.on('click', function () {
        selectedRating = $(this).data('rating');
        highlightStars($stars, selectedRating, false);
        $submitBtn.prop('disabled', false);
    });

    // Reset hover effect
    $('#modalRatingStars').on('mouseleave', function () {
        highlightStars($stars, selectedRating, false);
    });

    // Close modal
    function closeModal() {
        $modal.fadeOut(200, function () {
            $modal.remove();
        });
    }

    $closeBtn.on('click', closeModal);
    $cancelBtn.on('click', closeModal);

    // Submit rating
    $submitBtn.on('click', function () {
        const comment = $commentInput.val();
        submitRating(selectedRating, comment);
        closeModal();
    });

    // Close on overlay click
    $modal.on('click', function (e) {
        if ($(e.target).is(this)) {
            closeModal();
        }
    });
}

/**
 * Update star display
 * @param {jQuery} $stars - Star elements
 * @param {number} rating - Rating value (1-5)
 * @param {boolean} isHover - Whether this is a hover effect
 */
function highlightStars($stars, rating, isHover = false) {
    $stars.each(function (index) {
        const $star = $(this);
        const starRating = index + 1;

        if (starRating <= rating) {
            $star.addClass(isHover ? 'hover' : 'active').removeClass(isHover ? 'active' : 'hover');
        } else {
            $star.removeClass('hover active');
        }
    });
}

/**
 * Submit rating to server
 * @param {number} rating - Rating value (1-5)
 * @param {string} comment - Optional comment
 */
async function submitRating(rating, comment) {
    const moduleSlug = $('.modulo-review-back-link').attr('href').split('/')[3];

    try {
        const response = await $.ajax({
            url: '/app/modulos/' + moduleSlug + '/rating',
            type: 'POST',
            contentType: 'application/json',
            data: JSON.stringify({
                rating: rating,
                comment: comment || null
            })
        });

        if (response.success) {
            showNotification('success', '🌟 Obrigado!', 'Sua avaliação foi registrada.');
        } else {
            showNotification('error', '❌ Erro', response.error || 'Erro ao salvar avaliação.');
        }
    } catch (error) {
        console.error('Rating submission error:', error);
        showNotification('error', '❌ Erro de Conexão', 'Verifique sua conexão e tente novamente.');
    }
}

/**
 * Initialize page actions
 */
function initializePageActions() {
    // Smooth scroll and navigation
    $('.modulo-review-lesson-btn').on('click', function () {
        // Let the link handle navigation naturally
        return true;
    });

    // Test button actions
    $('.modulo-review-test-btn').on('click', function () {
        // Let the link handle navigation naturally
        return true;
    });

    // Resource button actions
    $('.modulo-review-resource-btn').on('click', function () {
        // Let the link handle navigation naturally
        return true;
    });

}

/**
 * Show notification toast
 * @param {string} type - Notification type (success, error, warning, info)
 * @param {string} title - Notification title
 * @param {string} message - Notification message
 */
function showNotification(type, title, message) {
    if (window.BeabaDS && window.BeabaDS.toast) {
        window.BeabaDS.toast.show(type, title, message);
    } else {
        // Fallback to console log
        console.log(type + ': ' + title + ' - ' + message);
    }
}