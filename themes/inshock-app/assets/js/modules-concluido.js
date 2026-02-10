$(document).ready(function () {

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

    // Alert button animation
    $('.modulo-concluido-alert-btn').on('click', function (e) {
        e.preventDefault();
        $(this).addClass('animate-pulse');
        setTimeout(() => {
            $(this).removeClass('animate-pulse');
            // Redirect to test page
            window.location.href = '#teste-absorcao';
        }, 300);
    });

    // Back link functionality
    $('.modulo-concluido-back-link').on('click', function (e) {
        e.preventDefault();
        window.history.back();
    });
});