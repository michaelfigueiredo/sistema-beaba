<!-- Menu Lateral -->
<nav id="inshock-menu" class="sidebar">
    <div class="sidebar-toggle" id="menu-toggle">
        <span class="material-icons">menu</span>
    </div>

    <!-- Logo -->
    <div class="sidebar-logo">
        <img src="<?= theme("assets/images/logotype.svg", CONF_VIEW_DEFAULT); ?>" alt="Inshock Logo" class="logo logo-full" />
    </div>

    <!-- Itens do Menu -->
    <ul class="menu-list">
        <a href="<?= url("/painel"); ?>">
            <li data-menu="dashboard">
                <span class="material-icons mr-1">dashboard</span>
                <span>Dashboard</span>
            </li>
        </a>

        <a href="<?= url("/painel/turmas"); ?>">
            <li data-menu="classrooms">
                <span class="material-icons mr-1">groups</span>
                <span>Turmas</span>
            </li>
        </a>

        <!-- <a href="<?= url("/painel/relatorios"); ?>">
            <li data-menu="reports">
                <span class="material-icons mr-1">bar_chart</span>
                <span>Relatórios</span>
            </li>
        </a> -->

        <a href="<?= url("/painel/alunos"); ?>">
            <li data-menu="students">
                <span class="material-icons mr-1">school</span>
                <span>Responsáveis / Alunos</span>
            </li>
        </a>

        <a href="<?= url("/painel/professores"); ?>">
            <li data-menu="teachers">
                <span class="material-icons mr-1">local_library</span>
                <span>Professores</span>
            </li>
        </a>

        
        <a href="<?= url("/painel/dinamicas"); ?>">
            <li data-menu="dynamics">
                <span class="material-icons mr-1">view_in_ar</span>
                <span>Dinamicas</span>
            </li>
        </a>

        <a href="<?= url("/painel/game"); ?>">
            <li data-menu="game">
                <span class="material-icons mr-1">sports_esports</span>
                <span>Beabá Invest</span>
            </li>
        </a>

        <a href="<?= url("/painel/comunicados"); ?>">
            <li data-menu="news">
                <span class="material-icons mr-1">campaign</span>
                <span>Comunicados</span>
            </li>
        </a>

        <a href="<?= url("/painel/suporte"); ?>">
            <li data-menu="support">
                <span class="material-icons mr-1">support_agent</span>
                <span>Suporte</span>
            </li>
        </a>

        <!-- Missões (DESABILITADO) -->
        <!-- <a href="<?= url("/painel/missoes"); ?>">
            <li data-menu="missions">
                <span class="material-icons mr-1">emoji_events</span>
                <span>Missões</span>
            </li>
        </a> -->

        <!-- Créditos IA (DESABILITADO) -->
        <!-- <a href="<?= url("/painel/ia-creditos"); ?>">
            <li data-menu="ia-credits">
                <span class="material-icons mr-1">memory</span>
                <span>Créditos IA</span>
            </li>
        </a> -->
    </ul>

    <!-- Rodapé -->
    <ul class="menu-footer">
        <a href="<?= url("/painel/sair"); ?>">
            <li data-menu="sair">
                <span class="material-icons mr-1">logout</span>
                <span>SAIR</span>
            </li>
        </a>
    </ul>
</nav>
