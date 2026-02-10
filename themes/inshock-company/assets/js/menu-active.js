/**
 * COMPANY PANEL - MENU ACTIVE PAGE HIGHLIGHT
 * Marca o item do menu que corresponde à página atual
 */

document.addEventListener('DOMContentLoaded', function() {
    // Pega a URL atual
    const currentPath = window.location.pathname;

    // Pega todos os links do menu
    const menuLinks = document.querySelectorAll('.menu-list a, .menu-footer a');

    menuLinks.forEach(link => {
        const href = link.getAttribute('href');

        // Verifica se o link corresponde à página atual
        if (currentPath === href || currentPath.startsWith(href + '/')) {
            // Adiciona classe 'active' ao link
            link.classList.add('active');

            // Também adiciona ao LI para estilo
            const li = link.querySelector('li');
            if (li) {
                li.classList.add('active');
            }
        }
    });
});
