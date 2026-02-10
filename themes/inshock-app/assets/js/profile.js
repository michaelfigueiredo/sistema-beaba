$(document).ready(function () {

    // Edit student info
    $('.profile-edit-icon').on('click', function () {
        // Placeholder for future student data edit functionality
        // This will be implemented as a modal in the future
    });

    // Edit responsible data - Handled by profile-guardian-modal.js
    // Modal opens when user clicks the "Editar" button via #openGuardianModal

    // Change password - Handled by profile-security-modal.js
    // Modal opens when user clicks the "ALTERAR SENHA" button via #openSecurityModal

    // Logout button - Now handled as a direct link
    // No need for event handler as the button is now an <a> tag

    // Smooth scroll for links
    $('a[href^="#"]').on('click', function (e) {
        e.preventDefault();
        const target = $(this.getAttribute('href'));
        if (target.length) {
            $('html, body').animate({
                scrollTop: target.offset().top - 80
            }, 500);
        }
    });

    // Custom scrollbar for logs
    $('.profile-logs-list').css({
        'scrollbar-width': 'thin',
        'scrollbar-color': 'var(--brand-orange) var(--gray-200)'
    });

    // Highlight current page in navigation
    const currentPage = window.location.pathname;
    $('.profile-nav-link').each(function () {
        if ($(this).attr('href') === currentPage) {
            $(this).css('color', 'var(--brand-orange)');
        }
    });
});