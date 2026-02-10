<!-- Menu Lateral -->
<nav id="inshock-menu" class="sidebar">
    <div class="sidebar-toggle" id="menu-toggle">
        <span class="material-icons">menu</span>
    </div>

    <!-- Logo -->
    <div class="sidebar-logo">
        <!-- Logo completa (menu aberto) -->
        <img src="<?= theme("assets/images/logotype.svg", CONF_VIEW_DEFAULT); ?>" alt="Inshock Logo" class="logo logo-full" />
    </div>


    <!-- Itens do Menu -->
    <ul class="menu-list">
        <a href="<?= url("/admin"); ?>">
            <li data-menu="dashboard">
                <span class="material-icons mr-1">dashboard</span>
                <span>Dashboard</span>
            </li>
        </a>
    
        <!-- <a href="<?= url("/admin/relatorios"); ?>">
            <li data-menu="relatorios">
                <span class="material-icons mr-1">bar_chart</span>
                <span>Relatórios</span>
            </li>
        </a> -->

        <a href="<?= url("/admin/escolas"); ?>">
            <li data-menu="escolas">
                <span class="material-icons mr-1">school</span>
                <span>Escolas</span>
            </li>
        </a>

        <a href="<?= url("/admin/planos"); ?>">
            <li data-menu="planos">
                <span class="material-icons mr-1">attach_money</span>
                <span>Planos</span>
            </li>
        </a>

        <a href="<?= url("/admin/licencas"); ?>">
            <li data-menu="licencas">
                <span class="material-icons mr-1">article</span>
                <span>Licenças</span>
            </li>
        </a>

        <a href="<?= url("/admin/usuarios"); ?>">
            <li data-menu="usuarios">
                <span class="material-icons mr-1">people</span>
                <span>Usuários</span>
            </li>
        </a>

        <p class="line"></p>

        <a href="<?= url("/admin/modulos"); ?>">
            <li data-menu="modulos">
                <span class="material-icons mr-1">view_module</span>
                <span>Módulos</span>
            </li>
        </a>

        <a href="<?= url("/admin/aulas"); ?>">
            <li data-menu="aulas">
                <span class="material-icons mr-1">school</span>
                <span>Aulas</span>
            </li>
        </a>

        <a href="<?= url("/admin/dinamicas"); ?>">
            <li data-menu="testes">
                <span class="material-icons mr-1">view_in_ar</span>
                <span>Dinamicas</span>
            </li>
        </a>

        <a href="<?= url("/admin/testes"); ?>">
            <li data-menu="testes">
                <span class="material-icons mr-1">assignment</span>
                <span>Testes</span>
            </li>
        </a>

        <a href="<?= url("/admin/suporte"); ?>">
            <li data-menu="suporte">
                <span class="material-icons mr-1">support_agent</span>
                <span>Suporte</span>
            </li>
        </a>

        <p class="line"></p>

        <a href="<?= url("/admin/game"); ?>">
            <li data-menu="game">
                <span class="material-icons mr-1">casino</span>
                <span>Beabá Invest</span>
            </li>
        </a>

        <a href="<?= url("/admin/game/historico"); ?>">
            <li data-menu="game-history">
                <span class="material-icons mr-1">history</span>
                <span>Histórico Game</span>
            </li>
        </a>
    </ul>

    <!-- Rodapé -->
    <ul class="menu-footer">
        <a href="<?= url("/admin/perfil"); ?>">
            <li data-menu="sair">
                <span class="material-icons mr-1">person</span>
                <span>Perfil</span>
            </li>
        </a>

        <a href="<?= url("/admin/sair"); ?>">
            <li data-menu="sair">
                <span class="material-icons mr-1">logout</span>
                <span>SAIR</span>
            </li>
        </a>
    </ul>
</nav>
