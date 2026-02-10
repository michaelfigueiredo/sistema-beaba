<?php $this->layout("_theme_app", ["head" => $head ?? ""]); ?>

<!-- Navbar -->
<?php $this->insert("includes/header", ["student" => $student]); ?>

<!-- Breadcrumb Navigation -->
<nav class="financial-education-breadcrumb">
    <a href="<?= url('/app') ?>">
        <svg class="financial-education-breadcrumb-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
            <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
            <polyline points="9 22 9 12 15 12 15 22"></polyline>
        </svg>
        Dashboard
    </a>
    <span class="financial-education-breadcrumb-separator">/</span>
    <span class="financial-education-breadcrumb-current">
        Educação Financeira
    </span>
</nav>

<!-- Main Content -->
<main class="financial-education-main">
    <!-- Hero Section -->
    <section class="financial-education-hero">
        <div class="container">
            <p class="financial-education-hero-label">APRENDA E CRESÇA</p>
            <h1 class="financial-education-hero-title">Educação Financeira</h1>
            <p class="financial-education-hero-subtitle">
                Aprenda conceitos fundamentais para ter uma vida financeira saudável.
            </p>
        </div>
    </section>

    <!-- Definition Section -->
    <section class="financial-education-definition">
        <div class="container">
            <div class="card financial-education-definition-card">
                <p class="financial-education-definition-text">
                    A <strong class="financial-education-highlight">educação financeira</strong> é o processo de desenvolver habilidades e conhecimentos para tomar decisões conscientes sobre dinheiro. É aprender a ganhar, gastar, poupar, investir e doar de forma inteligente, garantindo um futuro financeiro mais tranquilo e próspero.
                </p>
            </div>
        </div>
    </section>

    <!-- Pillars Section -->
    <section class="financial-education-pillars">
        <div class="container">
            <h2 class="financial-education-section-title">Os 5 Pilares da Educação Financeira</h2>

            <div class="grid grid-cols-3 gap-6">
                <!-- Pilar 1 -->
                <div class="card financial-education-pillar-card">
                    <div class="financial-education-pillar-icon">
                        <i class="fas fa-hand-holding-usd"></i>
                    </div>
                    <h3 class="financial-education-pillar-title">1. Ganhar</h3>
                    <p class="financial-education-pillar-description">
                        Aprender a gerar renda através do trabalho, estudos e desenvolvimento de habilidades. Quanto mais qualificação, maiores as oportunidades.
                    </p>
                    <div class="financial-education-pillar-example">
                        <strong>Exemplo:</strong> Estudar para melhorar suas notas e conquistar bolsas de estudo.
                    </div>
                </div>

                <!-- Pilar 2 -->
                <div class="card financial-education-pillar-card">
                    <div class="financial-education-pillar-icon">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                    <h3 class="financial-education-pillar-title">2. Gastar Conscientemente</h3>
                    <p class="financial-education-pillar-description">
                        Diferenciar o que é necessário do que é supérfluo. Planejar compras e evitar gastos por impulso.
                    </p>
                    <div class="financial-education-pillar-example">
                        <strong>Exemplo:</strong> Comparar preços antes de comprar e evitar compras por impulso.
                    </div>
                </div>

                <!-- Pilar 3 -->
                <div class="card financial-education-pillar-card">
                    <div class="financial-education-pillar-icon">
                        <i class="fas fa-piggy-bank"></i>
                    </div>
                    <h3 class="financial-education-pillar-title">3. Poupar</h3>
                    <p class="financial-education-pillar-description">
                        Guardar uma parte do que se ganha para emergências e objetivos futuros, garantindo segurança e realização de sonhos.
                    </p>
                    <div class="financial-education-pillar-example">
                        <strong>Exemplo:</strong> Guardar 10% de tudo que você recebe, seja mesada ou DinDins.
                    </div>
                </div>

                <!-- Pilar 4 -->
                <div class="card financial-education-pillar-card">
                    <div class="financial-education-pillar-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <h3 class="financial-education-pillar-title">4. Investir</h3>
                    <p class="financial-education-pillar-description">
                        Fazer o dinheiro trabalhar para você. Investir é plantar hoje para colher no futuro. Quanto mais cedo começar, melhores os resultados.
                    </p>
                    <div class="financial-education-pillar-example">
                        <strong>Exemplo:</strong> Não listado explicitamente, mas se refere a aplicações financeiras.
                    </div>
                </div>

                <!-- Pilar 5 -->
                <div class="card financial-education-pillar-card">
                    <div class="financial-education-pillar-icon">
                        <i class="fas fa-hand-holding-heart"></i>
                    </div>
                    <h3 class="financial-education-pillar-title">5. Doar</h3>
                    <p class="financial-education-pillar-description">
                        Compartilhar parte do que você tem com quem precisa. A generosidade traz satisfação pessoal e contribui para a sociedade.
                    </p>
                    <div class="financial-education-pillar-example">
                        <strong>Exemplo:</strong> Ajudar amigos ou doar brinquedos e roupas que não usa mais.
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Two Columns Section -->
    <section class="financial-education-two-columns">
        <div class="container">
            <div class="grid grid-cols-2 gap-6">
                <!-- Dicas Práticas -->
                <div class="card financial-education-column">
                    <h2 class="financial-education-column-title">Dicas Práticas para o Dia a Dia</h2>
                    <div class="financial-education-tips-list">
                        <div class="financial-education-tip-item">
                            <span class="financial-education-tip-number">1.</span>
                            <div class="financial-education-tip-content">
                                <strong>Crie o hábito de anotar seus gastos:</strong> Registrar tudo o que gasta para identificar para onde vai o dinheiro e onde economizar.
                            </div>
                        </div>
                        <div class="financial-education-tip-item">
                            <span class="financial-education-tip-number">2.</span>
                            <div class="financial-education-tip-content">
                                <strong>Estabeleça objetivos financeiros:</strong> Definir metas claras (comprar um brinquedo, jogo ou viagem em família).
                            </div>
                        </div>
                        <div class="financial-education-tip-item">
                            <span class="financial-education-tip-number">3.</span>
                            <div class="financial-education-tip-content">
                                <strong>Use sua Carteira Digital com sabedoria:</strong> Gerenciar os 'DinDins' ganhos na plataforma como se fosse dinheiro real.
                            </div>
                        </div>
                        <div class="financial-education-tip-item">
                            <span class="financial-education-tip-number">4.</span>
                            <div class="financial-education-tip-content">
                                <strong>Continue aprendendo:</strong> Cada aula completada traz mais conhecimento sobre educação financeira.
                            </div>
                        </div>
                        <div class="financial-education-tip-item">
                            <span class="financial-education-tip-number">5.</span>
                            <div class="financial-education-tip-content">
                                <strong>Converse com sua família:</strong> Compartilhar o aprendizado com pais e responsáveis para praticar em conjunto.
                            </div>
                        </div>
                        <div class="financial-education-tip-item">
                            <span class="financial-education-tip-number">6.</span>
                            <div class="financial-education-tip-content">
                                <strong>Pense antes de gastar:</strong> Fazer perguntas de controle como 'Eu realmente preciso disso?' ou 'Posso esperar para comprar depois?'.
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Glossário -->
                <div class="card financial-education-column">
                    <h2 class="financial-education-column-title">Glossário Financeiro</h2>
                    <div class="financial-education-glossary-list">
                        <div class="financial-education-glossary-item">
                            <h4 class="financial-education-glossary-term">Renda</h4>
                            <p class="financial-education-glossary-definition">
                                Todo o dinheiro que se recebe (mesada, presente ou trabalho).
                            </p>
                        </div>
                        <div class="financial-education-glossary-item">
                            <h4 class="financial-education-glossary-term">Despesa</h4>
                            <p class="financial-education-glossary-definition">
                                Todo gasto realizado (comprar lanche, jogo ou roupa).
                            </p>
                        </div>
                        <div class="financial-education-glossary-item">
                            <h4 class="financial-education-glossary-term">Orçamento</h4>
                            <p class="financial-education-glossary-definition">
                                Planejamento de quanto vai ganhar e gastar em um determinado período.
                            </p>
                        </div>
                        <div class="financial-education-glossary-item">
                            <h4 class="financial-education-glossary-term">Poupança</h4>
                            <p class="financial-education-glossary-definition">
                                Dinheiro guardado para uso futuro, emergências ou objetivos.
                            </p>
                        </div>
                        <div class="financial-education-glossary-item">
                            <h4 class="financial-education-glossary-term">Investimento</h4>
                            <p class="financial-education-glossary-definition">
                                Aplicar o dinheiro em algo que pode crescer e render mais no futuro.
                            </p>
                        </div>
                        <div class="financial-education-glossary-item">
                            <h4 class="financial-education-glossary-term">Juros</h4>
                            <p class="financial-education-glossary-definition">
                                Valor adicional pago ao pegar dinheiro emprestado ou recebido ao emprestar.
                            </p>
                        </div>
                        <div class="financial-education-glossary-item">
                            <h4 class="financial-education-glossary-term">DinDins (D$)</h4>
                            <p class="financial-education-glossary-definition">
                                Moeda virtual da plataforma ganha ao completar aulas e provas.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="financial-education-cta">
        <div class="container">
            <div class="financial-education-cta-card">
                <h2 class="financial-education-cta-title">Continue sua Jornada Financeira!</h2>
                <p class="financial-education-cta-subtitle">
                    Cada módulo concluído te deixa mais perto de realizar seus sonhos.
                </p>
                <button class="btn btn-orange btn-lg">
                    VER MÓDULOS
                </button>
            </div>
        </div>
    </section>
</main>

<?php $this->insert("includes/footer"); ?>