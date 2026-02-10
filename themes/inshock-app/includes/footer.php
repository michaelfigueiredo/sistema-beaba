<!-- Footer -->
<footer class="dashboard-footer">
    <div class="dashboard-footer-container">
        <div class="dashboard-footer-brand">
            <img src="<?= theme("/assets/images/logotype.svg", CONF_VIEW_DEFAULT); ?>" alt="Beabá do DinDin" class="dashboard-footer-logo">
            <p class="dashboard-footer-tagline">Preparando a geração de hoje para conquistar os sonhos de amanhã.</p>
        </div>

        <div>
            <h4 class="dashboard-footer-section-title">FALE CONOSCO</h4>
            <ul class="dashboard-footer-links">
                <li><a href="tel:1192152-3222" class="dashboard-footer-link"><i class="fas fa-phone"></i> (11) 92152-3222</a></li>
                <li><a href="https://instagram.com/beaba_do_dindin" class="dashboard-footer-link"><i class="fab fa-instagram"></i> @beaba_do_dindin</a></li>
                <li><a href="https://threads.net/@beabadodindin" class="dashboard-footer-link"><i class="fab fa-threads"></i> @beabadodindin</a></li>
                <li><a href="mailto:contato@..." class="dashboard-footer-link"><i class="fas fa-envelope"></i> contato@...</a></li>
            </ul>
        </div>

        <div>
            <h4 class="dashboard-footer-section-title">LINKS RÁPIDOS</h4>
            <ul class="dashboard-footer-links">
                <li><a href="<?= url() ?>/app" class="dashboard-footer-link">Dashboard</a></li>
                <li><a href="<?= url() ?>/app/game" class="dashboard-footer-link">Beabá Invest</a></li>
                <li><a href="<?= url() ?>/app/progresso" class="dashboard-footer-link">Progresso Geral</a></li>
                <li><a href="<?= url() ?>/app/como-funciona" class="dashboard-footer-link">Como Funciona</a></li>
            </ul>
        </div>
    </div>

    <div class="dashboard-footer-bottom">
        © <?=  date("Y"); ?> <?=  CONF_SITE_NAME ?>. Todos os direitos reservados.
    </div>
</footer>