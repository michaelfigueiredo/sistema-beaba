$(document).ready(function () {
    // Smooth scroll for anchor links
    $('a[href^="#"]').on('click', function (e) {
        e.preventDefault();
        const target = $(this.getAttribute('href'));
        if (target.length) {
            $('html, body').stop().animate({
                scrollTop: target.offset().top - 80
            }, 800);
        }
    });

    // CTA Button
    $('.financial-education-cta-button').on('click', function () {
        console.log('Navegando para módulos');
        // window.location.href = '/modulos';
    });

    // Pillar Card Hover Effect
    $('.financial-education-pillar-card').hover(
        function () {
            $(this).find('.financial-education-pillar-icon').addClass('animate-bounce');
        },
        function () {
            $(this).find('.financial-education-pillar-icon').removeClass('animate-bounce');
        }
    );

    // Nav Link Active State
    $('.financial-education-nav-link').on('click', function (e) {
        e.preventDefault();
        $('.financial-education-nav-link').removeClass('active');
        $(this).addClass('active');
        console.log('Navegando para:', $(this).text());
    });

    // Scroll Animation
    $(window).on('scroll', function () {
        const scrollPos = $(window).scrollTop();

        $('.financial-education-pillar-card').each(function () {
            const elemTop = $(this).offset().top;
            const elemBottom = elemTop + $(this).height();
            const windowBottom = scrollPos + $(window).height();

            if (windowBottom > elemTop && scrollPos < elemBottom) {
                $(this).addClass('animate-fade-in');
            }
        });
    });
});