<?php $this->layout("_theme_app", ["head" => $head ?? ""]); ?>

<!-- Header -->
<?php $this->insert("includes/header"); ?>

<!-- Main Container -->
<main class="mesada-main">
    <div class="mesada-container">

        <!-- Back Link -->
        <a href="<?= url('/app/pais') ?>" class="mesada-back-link">
            <i class="fas fa-arrow-left"></i> Voltar à Área dos Pais
        </a>

        <!-- Page Header -->
        <div class="mesada-header">
            <div class="mesada-header-icon">
                <i class="fas fa-piggy-bank"></i>
            </div>
            <div class="mesada-header-content">
                <span class="mesada-dica-badge">Dica #1</span>
                <h1 class="mesada-title">Mesada - Ensinando o Valor do Dinheiro</h1>
                <p class="mesada-subtitle">Uma ferramenta poderosa para ensinar gestão financeira desde cedo</p>
            </div>
        </div>

        <!-- Introduction -->
        <section class="mesada-section mesada-intro-section">
            <h2 class="mesada-section-title">Por que usar Mesada?</h2>
            <div class="mesada-intro-content">
                <p class="mesada-intro-text">
                    A mesada é descrita como uma ferramenta poderosa para ensinar gestão financeira desde cedo.
                    Ela cria oportunidades práticas para as crianças aprenderem sobre responsabilidade, planejamento
                    e consequências de suas escolhas financeiras.
                </p>
                <div class="mesada-benefit-cards">
                    <div class="mesada-benefit-card">
                        <i class="fas fa-graduation-cap"></i>
                        <h3>Educação Prática</h3>
                        <p>Aprender fazendo, com dinheiro real</p>
                    </div>
                    <div class="mesada-benefit-card">
                        <i class="fas fa-lightbulb"></i>
                        <h3>Responsabilidade</h3>
                        <p>Entender consequências de gastos</p>
                    </div>
                    <div class="mesada-benefit-card">
                        <i class="fas fa-chart-line"></i>
                        <h3>Planejamento</h3>
                        <p>Desenvolver habilidade de poupar</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- 4 Pillars Section -->
        <section class="mesada-section">
            <h2 class="mesada-section-title">4 Pilares para Iniciar</h2>
            <p class="mesada-section-subtitle">Guia de implementação com passo a passo</p>

            <div class="mesada-pillars-grid">
                <!-- Pillar 1 -->
                <div class="mesada-pillar-card">
                    <div class="mesada-pillar-number">1</div>
                    <div class="mesada-pillar-icon">
                        <i class="fas fa-coins"></i>
                    </div>
                    <h3 class="mesada-pillar-title">Definição de Valor</h3>
                    <div class="mesada-pillar-content">
                        <p>Deve considerar a idade e as necessidades.</p>
                        <div class="mesada-pillar-suggestion">
                            <strong>Sugestão:</strong> Para crianças de 6 a 10 anos, recomenda-se valores entre <strong>R$ 10,00 e R$ 20,00 por semana</strong>.
                        </div>
                    </div>
                </div>

                <!-- Pillar 2 -->
                <div class="mesada-pillar-card">
                    <div class="mesada-pillar-number">2</div>
                    <div class="mesada-pillar-icon">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                    <h3 class="mesada-pillar-title">Periodicidade</h3>
                    <div class="mesada-pillar-content">
                        <ul class="mesada-pillar-list">
                            <li><strong>Semanal:</strong> Indicada para crianças menores</li>
                            <li><strong>Mensal:</strong> Indicada para adolescentes</li>
                        </ul>
                    </div>
                </div>

                <!-- Pillar 3 -->
                <div class="mesada-pillar-card">
                    <div class="mesada-pillar-number">3</div>
                    <div class="mesada-pillar-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <h3 class="mesada-pillar-title">Consistência</h3>
                    <div class="mesada-pillar-content">
                        <p>A entrega deve ocorrer sempre no <strong>mesmo dia e horário</strong> para o estabelecimento de uma <strong>rotina clara</strong>.</p>
                    </div>
                </div>

                <!-- Pillar 4 -->
                <div class="mesada-pillar-card">
                    <div class="mesada-pillar-number">4</div>
                    <div class="mesada-pillar-icon">
                        <i class="fas fa-handshake"></i>
                    </div>
                    <h3 class="mesada-pillar-title">Conduta Disciplinar</h3>
                    <div class="mesada-pillar-content">
                        <p>A mesada <strong>não</strong> deve ser utilizada como instrumento de <strong>punição ou castigo</strong> por mau comportamento.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Rule 50-30-20 Section -->
        <section class="mesada-section">
            <h2 class="mesada-section-title">Regra 50-30-20</h2>
            <p class="mesada-section-subtitle">Sugestão de divisão do valor recebido pela criança</p>

            <div class="mesada-rule-container">
                <div class="mesada-rule-visual">
                    <div class="mesada-rule-bar">
                        <div class="mesada-rule-segment mesada-rule-50">
                            <span class="mesada-rule-label">50%</span>
                        </div>
                        <div class="mesada-rule-segment mesada-rule-30">
                            <span class="mesada-rule-label">30%</span>
                        </div>
                        <div class="mesada-rule-segment mesada-rule-20">
                            <span class="mesada-rule-label">20%</span>
                        </div>
                    </div>
                </div>

                <div class="mesada-rule-details">
                    <div class="mesada-rule-detail">
                        <div class="mesada-rule-detail-header mesada-rule-detail-50">
                            <i class="fas fa-shopping-bag"></i>
                            <h3>50% - Gastos Pessoais</h3>
                        </div>
                        <p class="mesada-rule-detail-content">
                            Consumo imediato (lanches, brinquedos pequenos). A criança gasta livremente sem restrições,
                            aprendendo a lidar com suas escolhas.
                        </p>
                    </div>

                    <div class="mesada-rule-detail">
                        <div class="mesada-rule-detail-header mesada-rule-detail-30">
                            <i class="fas fa-target"></i>
                            <h3>30% - Poupança de Curto Prazo</h3>
                        </div>
                        <p class="mesada-rule-detail-content">
                            Focado em desejos específicos (ex: um brinquedo especial). Ajuda a criança a entender
                            que economizar leva a objetivos alcançáveis.
                        </p>
                    </div>

                    <div class="mesada-rule-detail">
                        <div class="mesada-rule-detail-header mesada-rule-detail-20">
                            <i class="fas fa-piggy-bank"></i>
                            <h3>20% - Poupança de Longo Prazo</h3>
                        </div>
                        <p class="mesada-rule-detail-content">
                            Reserva para o futuro. Essa parte jamais deve ser tocada, construindo o conceito
                            de fundo de emergência e segurança financeira.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Support Strategies Section -->
        <section class="mesada-section">
            <h2 class="mesada-section-title">Estratégias de Apoio e Diálogo</h2>
            <p class="mesada-section-subtitle">Ferramentas práticas para potencializar o aprendizado</p>

            <div class="mesada-strategies-grid">
                <div class="mesada-strategy-card">
                    <div class="mesada-strategy-icon">
                        <i class="fas fa-eye"></i>
                    </div>
                    <h3 class="mesada-strategy-title">Visualização</h3>
                    <p class="mesada-strategy-text">
                        Utilização de <strong>potes transparentes</strong> para que a criança veja o dinheiro
                        acumulando fisicamente. Isso torna o conceito abstrato em algo tangível e motivador.
                    </p>
                </div>

                <div class="mesada-strategy-card">
                    <div class="mesada-strategy-icon">
                        <i class="fas fa-comments"></i>
                    </div>
                    <h3 class="mesada-strategy-title">Educação por Escolha</h3>
                    <p class="mesada-strategy-text">
                        <strong>Diálogo constante</strong> reforçando que o gasto total hoje impede o consumo
                        no futuro. Deixe a criança aprender com suas próprias decisões.
                    </p>
                </div>

                <div class="mesada-strategy-card">
                    <div class="mesada-strategy-icon">
                        <i class="fas fa-book"></i>
                    </div>
                    <h3 class="mesada-strategy-title">Registro e Acompanhamento</h3>
                    <p class="mesada-strategy-text">
                        Mantenha um registro simples dos gastos e economias. Isso ajuda a criança a visualizar
                        padrões e refletir sobre suas escolhas.
                    </p>
                </div>

                <div class="mesada-strategy-card">
                    <div class="mesada-strategy-icon">
                        <i class="fas fa-certificate"></i>
                    </div>
                    <h3 class="mesada-strategy-title">Celebração de Objetivos</h3>
                    <p class="mesada-strategy-text">
                        Quando a criança atinge um objetivo de poupança, <strong>comemore!</strong> Isso reforça
                        comportamentos positivos e motiva continuidade.
                    </p>
                </div>
            </div>
        </section>

        <!-- Alert Section -->
        <section class="mesada-section mesada-alert-section">
            <div class="mesada-alert-box">
                <div class="mesada-alert-icon">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <div class="mesada-alert-content">
                    <h3 class="mesada-alert-title">⚠️ Atenção: Proibição de Adiantamentos</h3>
                    <p class="mesada-alert-text">
                        É <strong>expressamente recomendado NÃO adiantar</strong> o valor da mesada.
                    </p>
                    <div class="mesada-alert-reason">
                        <strong>Motivo:</strong> Evitar que a criança aprenda o conceito equivocado de que
                        o dinheiro é um recurso sempre disponível sob demanda. Adiantamentos comprometem
                        o processo de aprendizado sobre responsabilidade e consequências.
                    </div>
                </div>
            </div>
        </section>

        <!-- Back Button -->
        <div class="mesada-footer-actions">
            <a href="<?= url('/app/pais') ?>" class="btn btn-secondary btn-lg">
                <i class="fas fa-arrow-left"></i> Voltar à Área dos Pais
            </a>
        </div>

    </div>
</main>

<!-- Footer -->
<?php $this->insert("includes/footer"); ?>
