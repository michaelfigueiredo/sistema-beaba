<?php $this->layout("_theme_app", ["head" => $head ?? ""]); ?>

<!-- Header -->
<?php $this->insert("includes/header"); ?>

<!-- Main Container -->
<main class="poupanca-main">
    <div class="poupanca-container">

        <!-- Back Link -->
        <a href="<?= url('/app/pais') ?>" class="poupanca-back-link">
            <i class="fas fa-arrow-left"></i> Voltar à Área dos Pais
        </a>

        <!-- Page Header -->
        <div class="poupanca-header">
            <div class="poupanca-header-icon">
                <i class="fas fa-chart-line"></i>
            </div>
            <div class="poupanca-header-content">
                <span class="poupanca-dica-badge">Dica #2</span>
                <h1 class="poupanca-title">Poupança - Cultivando o Hábito de Poupar</h1>
                <p class="poupanca-subtitle">Poupar no presente é o meio para realizar sonhos no futuro</p>
            </div>
        </div>

        <!-- Intro Section -->
        <section class="poupanca-section poupanca-intro-section">
            <div class="poupanca-intro-box">
                <div class="poupanca-intro-icon">
                    <i class="fas fa-lightbulb"></i>
                </div>
                <div class="poupanca-intro-content">
                    <h2 class="poupanca-intro-title">O que é Poupança?</h2>
                    <p class="poupanca-intro-text">
                        Poupança é o ato de guardar dinheiro para alcançar objetivos futuros. Quando ensinamos
                        este hábito desde cedo, as crianças aprendem que sacrificar um pouco hoje garante
                        realizações maiores amanhã. É um investimento no futuro!
                    </p>
                </div>
            </div>
        </section>

        <!-- Strategies Section -->
        <section class="poupanca-section">
            <h2 class="poupanca-section-title">Estratégias Eficazes de Poupança</h2>
            <p class="poupanca-section-subtitle">Dois métodos visuais para incentivar o hábito</p>

            <div class="poupanca-strategies-grid">
                <!-- Strategy 1 -->
                <div class="poupanca-strategy-card">
                    <div class="poupanca-strategy-number">1</div>
                    <div class="poupanca-strategy-icon">
                        <i class="fas fa-heart"></i>
                    </div>
                    <h3 class="poupanca-strategy-title">Cofrinho dos Sonhos</h3>
                    <div class="poupanca-strategy-content">
                        <p><strong>Método:</strong></p>
                        <p>
                            Utilizar um cofrinho físico personalizado com uma foto do objetivo desejado
                            (ex: bicicleta, videogame).
                        </p>
                        <div class="poupanca-strategy-highlight">
                            <i class="fas fa-star"></i>
                            <strong>Efeito Esperado:</strong> Aumentar a motivação através da visualização
                            constante da meta.
                        </div>
                    </div>
                </div>

                <!-- Strategy 2 -->
                <div class="poupanca-strategy-card">
                    <div class="poupanca-strategy-number">2</div>
                    <div class="poupanca-strategy-icon">
                        <i class="fas fa-chart-bar"></i>
                    </div>
                    <h3 class="poupanca-strategy-title">Gráfico de Progresso</h3>
                    <div class="poupanca-strategy-content">
                        <p><strong>Método:</strong></p>
                        <p>
                            Criar um gráfico visual onde a criança pode pintar ou preencher um espaço
                            a cada novo depósito realizado.
                        </p>
                        <div class="poupanca-strategy-highlight">
                            <i class="fas fa-gamepad"></i>
                            <strong>Efeito Esperado:</strong> Gamificar o ato de poupar, tornando o
                            acompanhamento algo divertido.
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Rewards System -->
        <section class="poupanca-section">
            <h2 class="poupanca-section-title">Sistema de Recompensas Sugerido</h2>
            <p class="poupanca-section-subtitle">Incentive o comportamento poupador</p>

            <div class="poupanca-rewards-container">
                <div class="poupanca-reward-item">
                    <div class="poupanca-reward-icon">
                        <i class="fas fa-coins"></i>
                    </div>
                    <h3 class="poupanca-reward-title">Incentivo Financeiro</h3>
                    <p class="poupanca-reward-text">
                        Contribuição extra do responsável de <strong>R$ 1,00 para cada R$ 10,00 poupados</strong> pela criança
                        (simulando um rendimento de 10% de "juros").
                    </p>
                </div>

                <div class="poupanca-reward-item">
                    <div class="poupanca-reward-icon">
                        <i class="fas fa-trophy"></i>
                    </div>
                    <h3 class="poupanca-reward-title">Comemoração de Marcos</h3>
                    <p class="poupanca-reward-text">
                        Celebre conquistas parciais quando a criança atingir <strong>25%, 50%, 75% e 100%</strong> do valor
                        total do objetivo.
                    </p>
                </div>

                <div class="poupanca-reward-item">
                    <div class="poupanca-reward-icon">
                        <i class="fas fa-star"></i>
                    </div>
                    <h3 class="poupanca-reward-title">Reconhecimento Simbólico</h3>
                    <p class="poupanca-reward-text">
                        Criação de certificados de <strong>"Super Poupador"</strong> para reforçar positivamente
                        o esforço e dedicação.
                    </p>
                </div>
            </div>
        </section>

        <!-- Challenge 52 Weeks -->
        <section class="poupanca-section">
            <h2 class="poupanca-section-title">Desafio dos 52 Semanas Infantil</h2>
            <p class="poupanca-section-subtitle">Uma adaptação do método tradicional de poupança progressiva</p>

            <div class="poupanca-challenge-box">
                <div class="poupanca-challenge-header">
                    <i class="fas fa-fire"></i>
                    <h3>Como Funciona</h3>
                </div>

                <div class="poupanca-challenge-content">
                    <div class="poupanca-challenge-item">
                        <span class="poupanca-challenge-week">Semana 1:</span>
                        <span class="poupanca-challenge-value">R$ 1,00</span>
                    </div>
                    <div class="poupanca-challenge-item">
                        <span class="poupanca-challenge-week">Semana 2:</span>
                        <span class="poupanca-challenge-value">R$ 2,00</span>
                    </div>
                    <div class="poupanca-challenge-item">
                        <span class="poupanca-challenge-week">Semana 3:</span>
                        <span class="poupanca-challenge-value">R$ 3,00</span>
                    </div>
                    <div class="poupanca-challenge-ellipsis">⋮</div>
                    <div class="poupanca-challenge-item">
                        <span class="poupanca-challenge-week">Semana 52:</span>
                        <span class="poupanca-challenge-value">R$ 52,00</span>
                    </div>

                    <div class="poupanca-challenge-result">
                        <strong>Total Final:</strong> <span class="poupanca-challenge-final">R$ 1.378,00</span>
                    </div>
                </div>

                <div class="poupanca-challenge-note">
                    <i class="fas fa-info-circle"></i>
                    <p>
                        <strong>Nota de Apoio:</strong> Sugere que o responsável auxilie a criança nas semanas em que
                        os valores se tornarem mais altos e difíceis de atingir. O objetivo é manter a motivação alta!
                    </p>
                </div>
            </div>
        </section>

        <!-- Tips Box -->
        <section class="poupanca-section poupanca-tips-section">
            <h2 class="poupanca-section-title">Dicas Importantes</h2>

            <div class="poupanca-tips-grid">
                <div class="poupanca-tip-box">
                    <i class="fas fa-check-circle"></i>
                    <h3>Seja Consistente</h3>
                    <p>Defina um dia específico para depositar na poupança (ex: toda segunda-feira)</p>
                </div>

                <div class="poupanca-tip-box">
                    <i class="fas fa-check-circle"></i>
                    <h3>Visualize a Meta</h3>
                    <p>Coloque a foto do objetivo em lugar visível para manter a motivação</p>
                </div>

                <div class="poupanca-tip-box">
                    <i class="fas fa-check-circle"></i>
                    <h3>Comemore Progressos</h3>
                    <p>Valide cada marco atingido, por menor que seja</p>
                </div>

                <div class="poupanca-tip-box">
                    <i class="fas fa-check-circle"></i>
                    <h3>Ensine Paciência</h3>
                    <p>Mostre que boas coisas levam tempo para chegar</p>
                </div>
            </div>
        </section>

        <!-- Back Button -->
        <div class="poupanca-footer-actions">
            <a href="<?= url('/app/pais') ?>" class="btn btn-secondary btn-lg">
                <i class="fas fa-arrow-left"></i> Voltar à Área dos Pais
            </a>
        </div>

    </div>
</main>

<!-- Footer -->
<?php $this->insert("includes/footer"); ?>
