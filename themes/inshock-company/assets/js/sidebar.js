$(document).ready(function () {
    const $menu = $('#inshock-menu');
    const $logo = $('#sidebar-logo-img');
    const $header = $('.page-header');
    const $main = $('.main');

    function updateLayout() {
        if ($(window).width() > 991) {
            if ($menu.hasClass('closed')) {
                $header.css({ left: '-190px', width: 'calc(100% - 60px)' });
                $main.css({ left: '60px', width: 'calc(100% - 60px)' });
            } else {
                $header.css({ left: '0', width: 'calc(100% - 250px)' });
                $main.css({ left: '250px', width: 'calc(100% - 250px)' });
            }
        } else {
            $header.css({ left: '60px', width: 'calc(100% - 60px)' });
            $main.css({ left: '60px', width: 'calc(100% - 60px)' });
        }
    }

    if ($(window).width() <= 991) {
        $menu.addClass('closed');
        $logo.attr("src", "<?= theme('assets/images/logotype-short.svg', CONF_VIEW_DEFAULT); ?>");
        $main.css({ left: '160px', width: 'calc(100% - 60px)' });
    }

    $('#menu-toggle').on('click', function () {
        $menu.toggleClass('closed');

        $logo.attr("src", $menu.hasClass('closed')
            ? "<?= theme('assets/images/logotype-short.svg', CONF_VIEW_DEFAULT); ?>"
            : "<?= theme('assets/images/logotype.svg', CONF_VIEW_DEFAULT); ?>"
        );

        updateLayout(); // <-- Atualiza header no clique
    });

    $(window).on('resize', updateLayout); // <-- Atualiza ao redimensionar a janela
    updateLayout(); // <-- Atualiza ao carregar a página
});
