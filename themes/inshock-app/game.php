<?php $this->layout("_theme_app", ["head" => $head]); ?>

<!-- Navbar -->
<?php $this->insert("includes/header", ["student" => $student]); ?>

<!-- Container Principal - Layout 3 Colunas -->
<div class="container">

    <!-- Breadcrumb Navigation -->
    <nav class="game-breadcrumb">
        <a href="<?= url('/app') ?>">
            <svg class="game-breadcrumb-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                <polyline points="9 22 9 12 15 12 15 22"></polyline>
            </svg>
            Dashboard
        </a>
        <span class="game-breadcrumb-separator">/</span>
        <span class="game-breadcrumb-current">
            Beabá Invest
        </span>
    </nav>

    <!-- Header Compacto -->
    <div class="invest-header">
        <h1 class="invest-header-title">Beabá Invest</h1>
        <div class="invest-header-info">
            <div class="invest-player-info">
                <div class="invest-info-item">
                    <i class="fas fa-user"></i> Jogador
                </div>
                <div class="invest-info-item">
                    <i class="fas fa-coins"></i> <span id="saldo-header">D$ 500</span>
                </div>
                <div class="invest-info-item">
                    <i class="fas fa-chart-pie"></i> <span id="investido-header">D$ 0</span>
                </div>
                <button class="invest-btn-header" onclick="abrirCarteira()">
                    <i class="fas fa-briefcase"></i> Ativos
                </button>
            </div>
        </div>
    </div>

    <div class="invest-container">
        <!-- Coluna Esquerda - Estatísticas -->
        <div class="invest-stats-column">
            <!-- Saldo Livre -->
            <div class="invest-stat-card">
                <div class="invest-stat-card-header">
                    <div class="invest-stat-card-icon">
                        <i class="fas fa-wallet"></i>
                    </div>
                    <div class="invest-stat-card-title">Saldo Livre</div>
                </div>
                <div class="invest-stat-card-value invest-primary" id="saldo-display">D$ 500</div>
            </div>

            <!-- Posição Atual -->
            <div class="invest-stat-card">
                <div class="invest-stat-card-header">
                    <div class="invest-stat-card-icon">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <div class="invest-stat-card-title">Casa Atual</div>
                </div>
                <div class="invest-stat-card-value" id="casa-display">1/16</div>
            </div>

            <!-- Semana Atual -->
            <div class="invest-progress-mini">
                <div class="invest-progress-mini-label">Progresso da Semana</div>
                <div class="invest-progress-mini-bar">
                    <div class="invest-progress-mini-fill" id="progress-semana"></div>
                </div>
                <div class="invest-progress-mini-text">Semana <span id="semana-atual">1</span></div>
            </div>

            <!-- Ativos do Jogador -->
            <div class="invest-progress-mini">
                <div class="invest-progress-mini-label">Ativos Adquiridos</div>
                <div class="invest-progress-mini-bar">
                    <div class="invest-progress-mini-fill" id="progress-ativos"></div>
                </div>
                <div class="invest-progress-mini-text"><span id="ativos-count">0</span> de 12 ativos</div>
            </div>

            <!-- Rendimentos Totais -->
            <div class="invest-stat-card">
                <div class="invest-stat-card-header">
                    <div class="invest-stat-card-icon invest-icon-secondary">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <div class="invest-stat-card-title">Rendimentos</div>
                </div>
                <div class="invest-stat-card-value invest-secondary" id="total-rend-display">D$ 0/sem</div>
            </div>
        </div>

        <!-- Centro - Tabuleiro -->
        <div class="invest-tabuleiro-area">
            <!-- Tabuleiro -->
            <div class="invest-tabuleiro-wrapper">
                <div class="invest-tabuleiro" id="tabuleiro"></div>

                <!-- Mini Info do Ativo Atual - Centralizado -->
                <div class="invest-ativo-atual-mini">
                    <div class="invest-ativo-atual-mini-icon" id="card-icone">🎯</div>
                    <div class="invest-ativo-atual-mini-info">
                        <h4 id="card-nome">Início</h4>
                        <p id="card-tipo">Ponto de Partida</p>
                    </div>
                    <div class="invest-ativo-atual-mini-price">
                        <div class="invest-price" id="card-preco"></div>
                        <div class="invest-yield" id="card-rendimento"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Coluna Direita - Painel de Controle -->
        <div class="invest-sidebar">
            <h2 class="invest-sidebar-title"><i class="fas fa-gamepad"></i> Controles</h2>

            <!-- Botões Principais -->
            <div class="invest-sidebar-main-buttons">
                <!-- Semana Info -->
                <div class="invest-semana-info">
                    Semana <strong id="semana-atual-sidebar">1</strong>
                </div>
                <button class="btn btn-primary btn-md invest-btn-investimentos" onclick="abrirInvestimentos()">
                    <i class="fas fa-chart-line"></i> Investimentos
                </button>
                <button class="btn btn-primary btn-md invest-btn-resgatar-sidebar" onclick="abrirResgate()">
                    <i class="fas fa-arrow-down"></i> Resgatar
                </button>
            </div>

            <!-- Dados -->
            <div class="invest-dados-card" id="dados-container">
                <div class="invest-dados-card-label">Lance os Dados</div>
                <div class="invest-dados-wrapper">
                    <div class="invest-dado" id="dado1">-</div>
                    <div class="invest-dado" id="dado2">-</div>
                </div>
                <div class="invest-dados-total">Total: <span id="dados-total">-</span></div>
            </div>

            <!-- Botões de Ação -->
            <button class="btn btn-orange btn-md invest-btn-girar" id="btn-girar" onclick="girarDados()">
                <i class="fas fa-dice"></i> Jogar Dados (D$ 5)
            </button>

            <!-- Rendimentos Card -->
            <div class="invest-rendimentos-card" id="card-rendimentos">
                <div class="invest-rendimentos-card-label">Rendimentos Disponíveis</div>
                <div class="invest-rendimentos-card-value" id="rendimentos-pendentes">D$ 0</div>
                <button class="invest-btn-coletar-card" onclick="coletarRendimentos()" id="btn-coletar-card">
                    <i class="fas fa-hand-holding-usd"></i> Coletar
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Card do Ativo Atual (hidden - mantido para compatibilidade) -->
<div class="invest-card-ativo-atual" id="card-ativo-atual">
    <div class="invest-card-ativo-icone" id="card-icone-old">🎯</div>
    <div class="invest-card-ativo-info">
        <h3 id="card-nome-old">Início</h3>
        <p id="card-tipo-old">Ponto de Partida</p>
        <div class="invest-preco" id="card-preco-old"></div>
        <div class="invest-rendimento-info" id="card-rendimento-old"></div>
    </div>
</div>

<!-- Elementos antigos mantidos hidden para compatibilidade -->
<div class="invest-hidden-compat">
    <div class="invest-stat-item">
        <div class="invest-stat-label">Saldo Livre</div>
        <div class="invest-stat-value invest-saldo" id="saldo-display-old">D$ 500</div>
    </div>
    <div class="invest-stat-item">
        <div class="invest-stat-label">Casa</div>
        <div class="invest-stat-value" id="casa-display-old">1/16</div>
    </div>
    <div class="invest-rendimentos-pendentes" onclick="abrirCarteira()" id="card-rendimentos-old">
        <div class="invest-label">💰 Rendimentos Disponíveis</div>
        <div class="invest-valor" id="rendimentos-pendentes-old">D$ 0</div>
    </div>
    <button class="invest-btn-coletar" onclick="coletarRendimentos()" id="btn-coletar-old">
        <i class="fas fa-hand-holding-usd"></i> Coletar Rendimentos
    </button>
    <div class="invest-dados-container" id="dados-container-old">
        <div class="invest-dados-label">🎲 Dados</div>
        <div class="invest-dados-wrapper-old">
            <div class="invest-dado-old" id="dado1-old">-</div>
            <div class="invest-dado-old" id="dado2-old">-</div>
        </div>
        <div class="invest-dados-total-old">Total: <span id="dados-total-old">-</span></div>
    </div>
    <button class="invest-btn-girar-old" id="btn-girar-old" onclick="girarDados()">
        <i class="fas fa-dice"></i> Jogar Dados (D$ 5)
    </button>
    <button class="invest-btn-secundario" onclick="avancarSemana()">
        <i class="fas fa-forward"></i> Avançar Semana
    </button>
    <button class="invest-btn-secundario-hist" onclick="abrirHistorico()">
        <i class="fas fa-history"></i> Histórico
    </button>
</div>

<!-- Modal Padrão -->
<div class="invest-modal-overlay" id="modal-overlay" onclick="fecharModal()"></div>
<div class="invest-modal" id="modal">
    <div class="invest-modal-header">
        <div class="invest-modal-icone" id="modal-icone">🏠</div>
        <h2 class="invest-modal-titulo" id="modal-titulo">Casa</h2>
        <p class="invest-modal-subtitulo" id="modal-subtitulo">Informações</p>
    </div>
    <div class="invest-modal-conteudo" id="modal-conteudo"></div>
    <div class="invest-modal-acoes" id="modal-acoes"></div>
</div>

<!-- Modal Investimentos -->
<div class="invest-modal-overlay" id="modal-invest-overlay" onclick="fecharInvestimentos()"></div>
<div class="invest-modal invest-modal-investimentos" id="modal-investimentos">
    <div class="invest-modal-header">
        <div class="invest-modal-icone">📊</div>
        <h2 class="invest-modal-titulo">Carteira de Investimentos</h2>
        <p class="invest-modal-subtitulo">Gerencie seus fundos</p>
    </div>

    <!-- SEÇÃO: DADOS INVESTIDOS -->
    <div class="invest-secion-dados">
        <div class="invest-investimentos-resumo">
            <div class="invest-resumo-item invest-saldo-livre">
                <div class="invest-resumo-label">Saldo Livre</div>
                <div class="invest-resumo-valor" id="invest-saldo-livre">D$ 500</div>
            </div>
            <div class="invest-resumo-item invest-total-investido">
                <div class="invest-resumo-label">Total Investido</div>
                <div class="invest-resumo-valor" id="invest-total">D$ 0</div>
            </div>
            <div class="invest-resumo-item invest-patrimonio">
                <div class="invest-resumo-label">Patrimônio Total</div>
                <div class="invest-resumo-valor" id="invest-patrimonio">D$ 500</div>
            </div>
        </div>

        <div class="invest-grafico-container">
            <div class="invest-grafico-titulo">📈 Evolução dos Fundos (últimos 30 dias)</div>
            <canvas id="graficoInvestimentos"></canvas>
        </div>

        <!-- Investimentos Atuais com Porcentagens -->
        <div class="invest-fundos-container invest-fundos-atuais">
            <div class="invest-fundos-titulo">
                <span>💼 Seus Investimentos Atuais</span>
            </div>

            <div class="invest-fundo-item">
                <div class="invest-fundo-header">
                    <div class="invest-fundo-nome">
                        <span class="invest-fundo-cor invest-cor-renda-fixa"></span>
                        Renda Fixa (Selic)
                    </div>
                    <div class="invest-fundo-investindo">
                        <div class="invest-valor-novo" id="valor-renda-fixa">D$ 0</div>
                    </div>
                </div>
                <div class="invest-fundo-slider-container">
                    <div class="invest-fundo-barra-progresso">
                        <div class="invest-fundo-barra-preenchida" id="barra-renda-fixa" style="width: 0%;"></div>
                    </div>
                    <span class="invest-fundo-percentual" id="pct-investido-renda-fixa">0%</span>
                </div>
            </div>

            <div class="invest-fundo-item">
                <div class="invest-fundo-header">
                    <div class="invest-fundo-nome">
                        <span class="invest-fundo-cor invest-cor-multimercado"></span>
                        Multimercado
                    </div>
                    <div class="invest-fundo-investindo">
                        <div class="invest-valor-novo" id="valor-multimercado">D$ 0</div>
                    </div>
                </div>
                <div class="invest-fundo-slider-container">
                    <div class="invest-fundo-barra-progresso">
                        <div class="invest-fundo-barra-preenchida" id="barra-multimercado" style="width: 0%;"></div>
                    </div>
                    <span class="invest-fundo-percentual" id="pct-investido-multimercado">0%</span>
                </div>
            </div>

            <div class="invest-fundo-item">
                <div class="invest-fundo-header">
                    <div class="invest-fundo-nome">
                        <span class="invest-fundo-cor invest-cor-renda-variavel"></span>
                        Renda Variável (B3)
                    </div>
                    <div class="invest-fundo-investindo">
                        <div class="invest-valor-novo" id="valor-renda-variavel">D$ 0</div>
                    </div>
                </div>
                <div class="invest-fundo-slider-container">
                    <div class="invest-fundo-barra-progresso">
                        <div class="invest-fundo-barra-preenchida" id="barra-renda-variavel" style="width: 0%;"></div>
                    </div>
                    <span class="invest-fundo-percentual" id="pct-investido-renda-variavel">0%</span>
                </div>
            </div>

            <div class="invest-fundo-item">
                <div class="invest-fundo-header">
                    <div class="invest-fundo-nome">
                        <span class="invest-fundo-cor invest-cor-cambial"></span>
                        Cambial (Dólar)
                    </div>
                    <div class="invest-fundo-investindo">
                        <div class="invest-valor-novo" id="valor-cambial">D$ 0</div>
                    </div>
                </div>
                <div class="invest-fundo-slider-container">
                    <div class="invest-fundo-barra-progresso">
                        <div class="invest-fundo-barra-preenchida" id="barra-cambial" style="width: 0%;"></div>
                    </div>
                    <span class="invest-fundo-percentual" id="pct-investido-cambial">0%</span>
                </div>
            </div>
        </div>
    </div>

    <!-- SEÇÃO: NOVO INVESTIMENTO -->
    <div class="invest-section-investir">
        <!-- Input de Valor -->
        <div class="invest-investir-header">
            <h3 class="invest-section-titulo">Novo Investimento</h3>
        </div>

        <div class="invest-investir-input-section">
            <label class="invest-investir-label">Quanto deseja investir?</label>
            <div class="invest-investir-input-group">
                <input type="number" class="invest-investir-input" id="valor-investir" placeholder="Valor em D$" min="0" step="10" oninput="validarInputInvestimento()" onchange="validarInputInvestimento()">
                <span class="invest-investir-saldo">Disponível: <span id="saldo-disponivel-investir">D$ 500</span></span>
            </div>
            <div class="invest-investir-erro" id="erro-investimento"></div>
        </div>

        <!-- Distribuição dos Fundos -->
        <div class="invest-fundos-container invest-fundos-investir">
            <div class="invest-fundos-titulo">
                <span>🎯 Sua Alocação</span>
                <span class="invest-total-alocado" id="total-alocado">0%</span>
            </div>

            <div class="invest-fundo-item">
                <div class="invest-fundo-header">
                    <div class="invest-fundo-nome">
                        <span class="invest-fundo-cor invest-cor-renda-fixa"></span>
                        Renda Fixa (Selic)
                    </div>
                    <div class="invest-fundo-investindo">
                        <div class="invest-valor-novo" id="investindo-renda-fixa">D$ 0</div>
                        <div class="invest-pct-novo" id="pct-novo-renda-fixa">0%</div>
                    </div>
                </div>
                <div class="invest-fundo-slider-container">
                    <input type="range" class="invest-fundo-slider invest-renda-fixa" id="slider-renda-fixa" min="0" max="100" step="10" value="0" oninput="calcularDistribuicao()">
                    <span class="invest-fundo-percentual" id="pct-renda-fixa">0%</span>
                </div>
            </div>

            <div class="invest-fundo-item">
                <div class="invest-fundo-header">
                    <div class="invest-fundo-nome">
                        <span class="invest-fundo-cor invest-cor-multimercado"></span>
                        Multimercado
                    </div>
                    <div class="invest-fundo-investindo">
                        <div class="invest-valor-novo" id="investindo-multimercado">D$ 0</div>
                        <div class="invest-pct-novo" id="pct-novo-multimercado">0%</div>
                    </div>
                </div>
                <div class="invest-fundo-slider-container">
                    <input type="range" class="invest-fundo-slider invest-multimercado" id="slider-multimercado" min="0" max="100" step="10" value="0" oninput="calcularDistribuicao()">
                    <span class="invest-fundo-percentual" id="pct-multimercado">0%</span>
                </div>
            </div>

            <div class="invest-fundo-item">
                <div class="invest-fundo-header">
                    <div class="invest-fundo-nome">
                        <span class="invest-fundo-cor invest-cor-renda-variavel"></span>
                        Renda Variável (B3)
                    </div>
                    <div class="invest-fundo-investindo">
                        <div class="invest-valor-novo" id="investindo-renda-variavel">D$ 0</div>
                        <div class="invest-pct-novo" id="pct-novo-renda-variavel">0%</div>
                    </div>
                </div>
                <div class="invest-fundo-slider-container">
                    <input type="range" class="invest-fundo-slider invest-renda-variavel" id="slider-renda-variavel" min="0" max="100" step="10" value="0" oninput="calcularDistribuicao()">
                    <span class="invest-fundo-percentual" id="pct-renda-variavel">0%</span>
                </div>
            </div>

            <div class="invest-fundo-item">
                <div class="invest-fundo-header">
                    <div class="invest-fundo-nome">
                        <span class="invest-fundo-cor invest-cor-cambial"></span>
                        Cambial (Dólar)
                    </div>
                    <div class="invest-fundo-investindo">
                        <div class="invest-valor-novo" id="investindo-cambial">D$ 0</div>
                        <div class="invest-pct-novo" id="pct-novo-cambial">0%</div>
                    </div>
                </div>
                <div class="invest-fundo-slider-container">
                    <input type="range" class="invest-fundo-slider invest-cambial" id="slider-cambial" min="0" max="100" step="10" value="0" oninput="calcularDistribuicao()">
                    <span class="invest-fundo-percentual" id="pct-cambial">0%</span>
                </div>
            </div>

            <!-- Resumo de Investimento -->
            <div class="invest-investir-resumo">
                <div class="invest-resumo-investir-item">
                    <span class="invest-resumo-investir-label">Total a Investir:</span>
                    <span class="invest-resumo-investir-valor" id="total-investir-novo">D$ 0</span>
                </div>
            </div>
        </div>

        <!-- Botão Confirmar -->
        <div class="invest-investir-actions">
            <button class="btn btn-primary btn-md invest-btn-investir-action" onclick="investir()">
                <i class="fas fa-plus"></i> Confirmar Investimento
            </button>
        </div>
    </div>

    <div class="invest-modal-acoes">
        <button class="btn btn-secondary btn-md" onclick="fecharInvestimentos()">Fechar</button>
    </div>
</div>

<!-- Modal Resgate -->
<div class="invest-modal-overlay" id="modal-resgate-overlay" onclick="fecharResgate()"></div>
<div class="invest-modal invest-modal-resgate" id="modal-resgate">
    <div class="invest-modal-header">
        <div class="invest-modal-icone">💸</div>
        <h2 class="invest-modal-titulo">Resgatar Investimentos</h2>
        <p class="invest-modal-subtitulo">Saque seus fundos</p>
    </div>

    <div class="invest-resgate-info">
        <div class="invest-resgate-item">
            <div class="invest-resgate-label">Total Investido</div>
            <div class="invest-resgate-valor" id="resgate-total-investido">D$ 0</div>
        </div>
        <div class="invest-resgate-item">
            <div class="invest-resgate-label">Saldo Livre</div>
            <div class="invest-resgate-valor" id="resgate-saldo-livre">D$ 0</div>
        </div>
    </div>

    <div class="invest-resgate-detalhes">
        <div class="invest-resgate-titulo">📊 Sua Alocação Atual</div>

        <div class="invest-resgate-fundo">
            <div class="invest-resgate-fundo-nome">
                <span class="invest-resgate-fundo-cor invest-cor-renda-fixa"></span>
                Renda Fixa
            </div>
            <div class="invest-resgate-fundo-valor" id="resgate-rf">D$ 0</div>
        </div>

        <div class="invest-resgate-fundo">
            <div class="invest-resgate-fundo-nome">
                <span class="invest-resgate-fundo-cor invest-cor-multimercado"></span>
                Multimercado
            </div>
            <div class="invest-resgate-fundo-valor" id="resgate-mm">D$ 0</div>
        </div>

        <div class="invest-resgate-fundo">
            <div class="invest-resgate-fundo-nome">
                <span class="invest-resgate-fundo-cor invest-cor-renda-variavel"></span>
                Renda Variável
            </div>
            <div class="invest-resgate-fundo-valor" id="resgate-rv">D$ 0</div>
        </div>

        <div class="invest-resgate-fundo">
            <div class="invest-resgate-fundo-nome">
                <span class="invest-resgate-fundo-cor invest-cor-cambial"></span>
                Cambial
            </div>
            <div class="invest-resgate-fundo-valor" id="resgate-cambial">D$ 0</div>
        </div>
    </div>

    <div class="invest-resgate-section">
        <label class="invest-resgate-label-input">Quanto você deseja resgatar?</label>
        <div class="invest-resgate-input-group">
            <input type="number" class="invest-resgate-input" id="valor-resgate" placeholder="Valor em D$" min="0" step="10">
            <button class="btn btn-primary btn-md invest-btn-resgatar-action" onclick="processarResgate()">
                <i class="fas fa-arrow-down"></i> Resgatar
            </button>
        </div>
        <small class="invest-resgate-ajuda">A proporção de cada fundo será mantida</small>
    </div>

    <div class="invest-modal-acoes">
        <button class="btn btn-secondary btn-md" onclick="fecharResgate()">Fechar</button>
    </div>
</div>

<!-- Modal Ativos -->
<div class="invest-modal-overlay" id="modal-ativos-overlay" onclick="fecharAtivos()"></div>
<div class="invest-modal invest-modal-ativos" id="modal-ativos">
    <div class="invest-modal-header">
        <div class="invest-modal-icone">💼</div>
        <h2 class="invest-modal-titulo">Seus Ativos</h2>
        <p class="invest-modal-subtitulo" id="ativos-subtitulo">0 ativo(s) adquiridos</p>
    </div>
    <div class="invest-modal-conteudo invest-ativos-lista" id="ativos-lista">
        <!-- Lista de ativos -->
    </div>
    <div class="invest-total-rendimentos" id="total-rend-section">
        <div class="invest-label">💰 Total de Rendimentos por Semana</div>
        <div class="invest-valor" id="total-rend-semana">D$ 0</div>
    </div>
    <div class="invest-modal-acoes">
        <button class="btn btn-secondary btn-md" onclick="fecharAtivos()">Fechar</button>
    </div>
</div>

<script>
    // Injeta configuração do banco para o JS montar o tabuleiro
    const SERVER_BOARD_CONFIG = <?= $board_config ?? '[]' ?>;
    const SERVER_INITIAL_STATE = <?= $initial_state ?? 'null' ?>;
</script>

<?php $this->insert("includes/footer"); ?>