<?php $this->layout("_theme_app", ["head" => $head ?? ""]); ?>

<!-- Header -->
<?php $this->insert("includes/header"); ?>

<!-- Main Container -->
<main class="planejamento-main">
    <div class="planejamento-container">

        <!-- Back Link -->
        <a href="<?= url('/app/pais') ?>" class="planejamento-back-link">
            <i class="fas fa-arrow-left"></i> Voltar à Área dos Pais
        </a>

        <!-- Page Header -->
        <div class="planejamento-header">
            <div class="planejamento-header-icon">
                <i class="fas fa-calendar-check"></i>
            </div>
            <div class="planejamento-header-content">
                <span class="planejamento-dica-badge">Dica #3</span>
                <h1 class="planejamento-title">Planejamento - Estabelecendo Objetivos Financeiros</h1>
                <p class="planejamento-subtitle">"Quem não sabe para onde vai, qualquer caminho serve"</p>
            </div>
        </div>

        <!-- Intro Section -->
        <section class="planejamento-section planejamento-intro-section">
            <div class="planejamento-intro-box">
                <i class="fas fa-lightbulb"></i>
                <div class="planejamento-intro-content">
                    <h2>Por que Planejar?</h2>
                    <p>
                        O foco é ensinar a criança a estabelecer objetivos. Quando você sabe para onde quer ir,
                        consegue traçar um caminho claro e alcançar seus sonhos com muito mais facilidade.
                        Planejar é a base para qualquer conquista financeira!
                    </p>
                </div>
            </div>
        </section>

        <!-- Age Groups Section -->
        <section class="planejamento-section">
            <h2 class="planejamento-section-title">Tipos de Objetivos por Faixa Etária</h2>
            <p class="planejamento-section-subtitle">Diferentes horizontes de tempo conforme a idade</p>

            <div class="planejamento-age-table">
                <div class="planejamento-table-header">
                    <div class="planejamento-table-cell">Faixa Etária</div>
                    <div class="planejamento-table-cell">Horizonte de Tempo</div>
                    <div class="planejamento-table-cell">Exemplos de Objetivos</div>
                </div>

                <div class="planejamento-table-row">
                    <div class="planejamento-table-cell planejamento-table-age">
                        <strong>6-8 anos</strong>
                    </div>
                    <div class="planejamento-table-cell">
                        <span class="planejamento-badge planejamento-badge-short">Curto prazo</span>
                        <small>1-4 semanas</small>
                    </div>
                    <div class="planejamento-table-cell">
                        Brinquedo pequeno, Livro, Doces especiais
                    </div>
                </div>

                <div class="planejamento-table-row planejamento-table-alt">
                    <div class="planejamento-table-cell planejamento-table-age">
                        <strong>9-12 anos</strong>
                    </div>
                    <div class="planejamento-table-cell">
                        <span class="planejamento-badge planejamento-badge-medium">Médio prazo</span>
                        <small>2-6 meses</small>
                    </div>
                    <div class="planejamento-table-cell">
                        Videogame, Bicicleta, Eletrônico
                    </div>
                </div>

                <div class="planejamento-table-row">
                    <div class="planejamento-table-cell planejamento-table-age">
                        <strong>13+ anos</strong>
                    </div>
                    <div class="planejamento-table-cell">
                        <span class="planejamento-badge planejamento-badge-long">Longo prazo</span>
                        <small>6+ meses</small>
                    </div>
                    <div class="planejamento-table-cell">
                        Notebook, Viagem, Curso
                    </div>
                </div>
            </div>
        </section>

        <!-- SMART Method -->
        <section class="planejamento-section">
            <h2 class="planejamento-section-title">Método SMART Adaptado para Crianças</h2>
            <p class="planejamento-section-subtitle">Estrutura para validar a viabilidade de um objetivo financeiro</p>

            <div class="planejamento-smart-grid">
                <!-- S -->
                <div class="planejamento-smart-card planejamento-smart-s">
                    <div class="planejamento-smart-letter">S</div>
                    <h3>Específico</h3>
                    <p class="planejamento-smart-title">O que exatamente quer?</p>
                    <div class="planejamento-smart-example">
                        <strong>Exemplo:</strong> "Quero comprar uma bicicleta aro 20 vermelha"
                    </div>
                </div>

                <!-- M -->
                <div class="planejamento-smart-card planejamento-smart-m">
                    <div class="planejamento-smart-letter">M</div>
                    <h3>Mensurável</h3>
                    <p class="planejamento-smart-title">Quanto custa?</p>
                    <div class="planejamento-smart-example">
                        <strong>Exemplo:</strong> "Custa R$ 500,00"
                    </div>
                </div>

                <!-- A -->
                <div class="planejamento-smart-card planejamento-smart-a">
                    <div class="planejamento-smart-letter">A</div>
                    <h3>Atingível</h3>
                    <p class="planejamento-smart-title">É possível alcançar?</p>
                    <div class="planejamento-smart-example">
                        <strong>Exemplo:</strong> "Com mesada de R$ 20/semana, em 6 meses consigo"
                    </div>
                </div>

                <!-- R -->
                <div class="planejamento-smart-card planejamento-smart-r">
                    <div class="planejamento-smart-letter">R</div>
                    <h3>Relevante</h3>
                    <p class="planejamento-smart-title">Por que é importante?</p>
                    <div class="planejamento-smart-example">
                        <strong>Exemplo:</strong> "Para ir à escola e passear com amigos"
                    </div>
                </div>

                <!-- T -->
                <div class="planejamento-smart-card planejamento-smart-t">
                    <div class="planejamento-smart-letter">T</div>
                    <h3>Temporal</h3>
                    <p class="planejamento-smart-title">Prazo para alcançar</p>
                    <div class="planejamento-smart-example">
                        <strong>Exemplo:</strong> "Até dezembro de 2025"
                    </div>
                </div>
            </div>
        </section>

        <!-- Dream Plan Activity -->
        <section class="planejamento-section">
            <h2 class="planejamento-section-title">Atividade Prática: "Meu Plano de Sonhos"</h2>
            <p class="planejamento-section-subtitle">Crie um quadro visual com elementos essenciais</p>

            <div class="planejamento-dream-box">
                <p class="planejamento-dream-intro">
                    Sugestão de criação de um quadro visual com 6 elementos essenciais:
                </p>

                <div class="planejamento-dream-items">
                    <div class="planejamento-dream-item">
                        <div class="planejamento-dream-number">1</div>
                        <h3>Foto ou Desenho do Objetivo</h3>
                        <p>Imagem visual clara da meta desejada</p>
                    </div>

                    <div class="planejamento-dream-item">
                        <div class="planejamento-dream-number">2</div>
                        <h3>Valor Total Necessário</h3>
                        <p>Quanto custará o objetivo</p>
                    </div>

                    <div class="planejamento-dream-item">
                        <div class="planejamento-dream-number">3</div>
                        <h3>Quanto Já Tem Poupado</h3>
                        <p>Saldo atual de economia</p>
                    </div>

                    <div class="planejamento-dream-item">
                        <div class="planejamento-dream-number">4</div>
                        <h3>Quanto Precisa Poupar</h3>
                        <p>Por semana ou mês até alcançar</p>
                    </div>

                    <div class="planejamento-dream-item">
                        <div class="planejamento-dream-number">5</div>
                        <h3>Data Prevista</h3>
                        <p>Quando espera alcançar o objetivo</p>
                    </div>

                    <div class="planejamento-dream-item">
                        <div class="planejamento-dream-number">6</div>
                        <h3>Gráfico de Progresso</h3>
                        <p>Visual para ir preenchendo conforme poupar</p>
                    </div>
                </div>

                <div class="planejamento-dream-note">
                    <i class="fas fa-thumbtack"></i>
                    <div>
                        <strong>Recomendação de Exposição:</strong> O quadro deve ser colocado em local visível
                        (geladeira, porta do quarto, etc.) para manter o foco e a motivação alta!
                    </div>
                </div>
            </div>
        </section>

        <!-- Tips Section -->
        <section class="planejamento-section planejamento-tips-section">
            <h2 class="planejamento-section-title">Dicas para Sucesso</h2>

            <div class="planejamento-tips-grid">
                <div class="planejamento-tip-box">
                    <i class="fas fa-check-circle"></i>
                    <h3>Escolha Objetivos Realistas</h3>
                    <p>Nem muito fácil, nem impossível - deve ser desafiador mas alcançável</p>
                </div>

                <div class="planejamento-tip-box">
                    <i class="fas fa-check-circle"></i>
                    <h3>Envolver a Criança</h3>
                    <p>Deixe a criança escolher e participar do planejamento</p>
                </div>

                <div class="planejamento-tip-box">
                    <i class="fas fa-check-circle"></i>
                    <h3>Revisar Regularmente</h3>
                    <p>Acompanhe o progresso semanalmente ou mensalmente</p>
                </div>

                <div class="planejamento-tip-box">
                    <i class="fas fa-check-circle"></i>
                    <h3>Comemorar Conquistas</h3>
                    <p>Celebre quando o objetivo for alcançado</p>
                </div>

                <div class="planejamento-tip-box">
                    <i class="fas fa-check-circle"></i>
                    <h3>Novos Objetivos</h3>
                    <p>Após alcançar um objetivo, estabeleça novo desafio</p>
                </div>

                <div class="planejamento-tip-box">
                    <i class="fas fa-check-circle"></i>
                    <h3>Ser Flexível</h3>
                    <p>Se as circunstâncias mudarem, ajuste o plano se necessário</p>
                </div>
            </div>
        </section>

        <!-- Back Button -->
        <div class="planejamento-footer-actions">
            <a href="<?= url('/app/pais') ?>" class="btn btn-secondary btn-lg">
                <i class="fas fa-arrow-left"></i> Voltar à Área dos Pais
            </a>
        </div>

    </div>
</main>

<!-- Footer -->
<?php $this->insert("includes/footer"); ?>
