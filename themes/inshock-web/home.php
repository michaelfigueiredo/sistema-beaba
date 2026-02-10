<?php $this->layout("_theme_lp", ["head" => $head]); ?>


<!-- Navbar -->
<header id="top" class="sticky top-0 z-50 bg-white/95 navbar-blur border-b border-gray-200 transition-all duration-300">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
    <a href="#top" class="flex items-center gap-3 group">
      <img src="https://beabadodindin.com.br/themes/inshock-default/assets/images/logotype.svg" alt="Beabá do DinDin Logo" class="h-10 w-auto group-hover:scale-105 transition-transform duration-300">
    </a>

    <!-- Desktop Menu -->
    <nav class="hidden lg:flex items-center gap-8 text-sm font-medium">
      <a href="#problema" class="hover:text-[var(--color-primary)] transition-all relative group">Problema<span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-[var(--color-primary)] group-hover:w-full transition-all duration-300"></span></a>
      <a href="#solucao" class="hover:text-[var(--color-primary)] transition-all relative group">Solução<span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-[var(--color-primary)] group-hover:w-full transition-all duration-300"></span></a>
      <a href="#como-funciona" class="hover:text-[var(--color-primary)] transition-all relative group">Como Funciona<span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-[var(--color-primary)] group-hover:w-full transition-all duration-300"></span></a>
      <a href="#beneficios" class="hover:text-[var(--color-primary)] transition-all relative group">Benefícios<span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-[var(--color-primary)] group-hover:w-full transition-all duration-300"></span></a>
      <a href="#conteudo" class="hover:text-[var(--color-primary)] transition-all relative group">Conteúdo<span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-[var(--color-primary)] group-hover:w-full transition-all duration-300"></span></a>
      <a href="#contato" class="hover:text-[var(--color-primary)] transition-all relative group">Contato<span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-[var(--color-primary)] group-hover:w-full transition-all duration-300"></span></a>
    </nav>

    <!-- Right Side Actions (Mobile & Desktop) -->
    <div class="flex items-center gap-3">
      <!-- Botão WhatsApp: Ícone no Mobile, Completo no Desktop -->
      <a href="https://wa.me/5511921523222" target="_blank" class="btn-modern btn-primary pulse-slow btn-sm lg:px-6 lg:py-3 p-2 lg:w-auto w-[44px] h-[44px] rounded-full flex items-center justify-center">
        <i class="fab fa-whatsapp text-xl"></i>
        <span class="hidden lg:inline ml-2">Fale Conosco</span>
      </a>

      <!-- Hamburger Menu Button (Mobile Only) -->
      <button id="mobile-menu-btn" class="lg:hidden p-2 text-[var(--color-dark)] focus:outline-none hover:text-[var(--color-primary)] transition-colors">
        <i class="fas fa-bars text-2xl"></i>
      </button>
    </div>
  </div>

  <!-- Mobile Menu Dropdown -->
  <div id="mobile-menu" class="hidden absolute top-20 left-0 w-full bg-white border-b border-gray-200 shadow-xl lg:hidden z-40">
    <div class="px-4 py-6 space-y-4">
      <a href="#problema" class="block text-[var(--color-gray)] hover:text-[var(--color-primary)] font-medium p-2 rounded-lg hover:bg-gray-50 mobile-link">Problema</a>
      <a href="#solucao" class="block text-[var(--color-gray)] hover:text-[var(--color-primary)] font-medium p-2 rounded-lg hover:bg-gray-50 mobile-link">Solução</a>
      <a href="#como-funciona" class="block text-[var(--color-gray)] hover:text-[var(--color-primary)] font-medium p-2 rounded-lg hover:bg-gray-50 mobile-link">Como Funciona</a>
      <a href="#beneficios" class="block text-[var(--color-gray)] hover:text-[var(--color-primary)] font-medium p-2 rounded-lg hover:bg-gray-50 mobile-link">Benefícios</a>
      <a href="#conteudo" class="block text-[var(--color-gray)] hover:text-[var(--color-primary)] font-medium p-2 rounded-lg hover:bg-gray-50 mobile-link">Conteúdo</a>
      <a href="#contato" class="block text-[var(--color-gray)] hover:text-[var(--color-primary)] font-medium p-2 rounded-lg hover:bg-gray-50 mobile-link">Contato</a>
    </div>
  </div>
</header>

<!-- Hero -->
<section class="relative overflow-hidden min-h-screen flex items-center bg-white">
  <!-- Animated background -->
  <div class="absolute inset-0 gradient-animated opacity-5"></div>

  <!-- Decorative blobs -->
  <div class="decoration-blob w-96 h-96 bg-[var(--color-primary)] top-20 -right-32 float"></div>
  <div class="decoration-blob w-80 h-80 bg-[var(--color-secondary)] bottom-20 -left-20 float-slow float-delay"></div>

  <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 grid lg:grid-cols-2 gap-12 items-center">
    <div class="reveal-left">
      <!-- Logo Centralizado -->
      <div class="flex justify-start items-center mb-6">
        <img src="https://beabadodindin.com.br/themes/inshock-default/assets/images/logotype.svg" alt="Beabá do DinDin" class="h-24 w-auto">
      </div>

      <div class="inline-block px-5 py-2.5 bg-orange-50 rounded-full text-sm font-semibold text-[var(--color-primary)] mb-6 border-2 border-orange-100">
        ✨ Transformando o Futuro Financeiro
      </div>

      <h1 class="text-4xl md:text-5xl font-extrabold leading-tight text-[var(--color-dark)] mb-6">
        Preparando a geração de hoje para
        <span class="text-[var(--color-primary)]">conquistar os sonhos de amanhã.</span>
      </h1>

      <p class="text-lg md:text-xl text-[var(--color-gray)] mb-4 leading-relaxed">
        O Beabá do Dindin é uma plataforma de educação financeira criada para crianças e adolescentes.
      </p>
      <p class="text-lg md:text-xl text-[var(--color-gray)] mb-8 leading-relaxed">
        O Beabá do DinDin é o principal parceiro de Educação Financeira das melhores Escolas: uma plataforma de integração simples e pronta para usar. Aqui, os alunos aprendem sobre dinheiro de forma leve, fazem atividades e dinâmicas, e ainda simulam a conquista de DinDin montando sua própria carteira digital de maneira responsável, divertida e ética.
      </p>

      <!-- BOTÕES HERO (Largura total apenas no mobile) -->
      <div class="flex flex-col sm:flex-row gap-4 mb-8 hero-buttons w-full sm:w-auto">
        <a href="#contato" class="btn-modern btn-primary text-base lg:text-lg w-full sm:w-auto">
          <span>🚀</span>
          <span>Agende Demonstração</span>
        </a>
        <a href="#beneficios" class="btn-modern btn-outline text-base lg:text-lg w-full sm:w-auto">
          <i class="fas fa-chart-simple text-[var(--color-secondary)]"></i>
          <span>Saiba Mais</span>
        </a>
      </div>

      <div class="flex items-center gap-6 lg:gap-8 text-sm flex-wrap">
        <div class="flex items-center gap-2">
          <div class="w-12 h-12 rounded-full bg-gradient-to-br from-[var(--color-primary)] to-[var(--color-secondary)] flex items-center justify-center text-white font-bold shadow-lg">✓</div>
          <span><strong>Alinhado</strong><br />à BNCC</span>
        </div>
        <div class="flex items-center gap-2">
          <div class="w-12 h-12 rounded-full bg-gradient-to-br from-[var(--color-primary)] to-[var(--color-secondary)] flex items-center justify-center text-white font-bold shadow-lg">✓</div>
          <span><strong>Divertido</strong><br />& Recompensador</span>
        </div>
      </div>
    </div>

    <div class="reveal-right reveal-delayed">
      <div class="relative">
        <div class="relative aspect-video w-full rounded-3xl bg-gradient-to-br from-white to-gray-50 shadow-2xl border-2 border-white p-8 flex items-center justify-center overflow-hidden">
          <div class="relative z-10 text-center">
            <div class="flex items-center justify-center gap-4 mb-6">
              <div class="custom-icon float">
                <div class="icon-wallet"></div>
              </div>
              <div class="custom-icon float float-delay">
                <div class="icon-game"></div>
              </div>
              <div class="custom-icon float float-delay-2">
                <div class="icon-book"></div>
              </div>
            </div>
            <p class="text-base lg:text-lg text-[var(--color-gray)] font-medium">Aprender sobre dinheiro de forma<br /><strong class="text-[var(--color-primary)]">divertida, interativa</strong> e com resultados reais.</p>
          </div>
        </div>

        <div class="absolute -top-6 -left-6 bg-gradient-to-r from-[var(--color-secondary)] to-[var(--color-primary)] text-white px-4 lg:px-6 py-2 lg:py-3 rounded-2xl shadow-xl font-bold float-slow text-sm lg:text-base">
          🎯 Ganhe DinDins
        </div>

        <div class="absolute -bottom-6 -right-6 bg-white text-[var(--color-dark)] px-4 lg:px-6 py-2 lg:py-3 rounded-2xl shadow-xl font-bold border-2 border-[var(--color-primary)] float float-delay text-sm lg:text-base">
          ⭐ Aulas & Avaliação de Aprendizagem com Atividades Avaliativas
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Demais seções (Problema, Solução, etc) mantêm a mesma estrutura mas se beneficiam do CSS global -->
<!-- Problema -->
<section id="problema" class="py-16 md:py-24 bg-[var(--color-light)] relative overflow-hidden">
  <div class="decoration-blob w-72 h-72 bg-[var(--color-primary)] top-10 right-10 float-slow opacity-20"></div>

  <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
    <div class="reveal-scale">
      <div class="inline-block px-4 py-2 bg-white rounded-full text-sm font-semibold text-[var(--color-primary)] mb-6 shadow-lg border-2 border-orange-100">
        🚨 O Contexto
      </div>

      <h2 class="text-3xl md:text-5xl font-extrabold text-[var(--color-dark)] mb-8">
        Por que Educação Financeira<br />é Essencial?
      </h2>
    </div>

    <div class="grid md:grid-cols-3 gap-6 mb-12">
      <div class="reveal card-hover p-8 bg-white rounded-2xl shadow-lg">
        <div class="text-5xl mb-4">😰</div>
        <div class="text-4xl font-bold text-[var(--color-primary)] mb-2">20%</div>
        <p class="text-[var(--color-gray)]">Dos brasileiros possuem educação financeira adequada</p>
      </div>

      <div class="reveal reveal-delayed card-hover p-8 bg-white rounded-2xl shadow-lg">
        <div class="text-5xl mb-4">📉</div>
        <div class="text-4xl font-bold text-[var(--color-primary)] mb-2">70%</div>
        <p class="text-[var(--color-gray)]">Das famílias brasileiras estão endividadas</p>
      </div>

      <div class="reveal reveal-late card-hover p-8 bg-white rounded-2xl shadow-lg">
        <div class="text-5xl mb-4">💔</div>
        <div class="text-4xl font-bold text-[var(--color-primary)] mb-2">80%</div>
        <p class="text-[var(--color-gray)]">Não conseguem realizar seus sonhos por falta de planejamento</p>
      </div>
    </div>

    <div class="reveal reveal-late max-w-3xl mx-auto">
      <div class="p-8 bg-gradient-to-br from-[var(--color-secondary)] to-[var(--color-primary)] text-white rounded-3xl shadow-2xl">
        <div class="text-6xl mb-6">✨</div>
        <h3 class="text-2xl md:text-3xl font-bold mb-4">A Boa Notícia?</h3>
        <p class="text-lg mb-6">Podemos mudar essa realidade começando desde cedo.</p>
        <div class="inline-block px-6 py-3 bg-white/20 backdrop-blur rounded-xl text-lg lg:text-xl font-bold border border-white/30">
          Crianças que aprendem sobre finanças têm <span class="text-yellow-300">3x mais chances</span> de se tornarem adultos financeiramente saudáveis
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Solução -->
<section id="solucao" class="py-16 md:py-24 bg-white relative overflow-hidden">
  <div class="decoration-blob w-96 h-96 bg-[var(--color-secondary)] -left-32 top-1/4 float opacity-10"></div>
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="grid lg:grid-cols-2 gap-12 lg:gap-16 items-center">
      <div class="reveal-left">
        <div class="inline-block px-4 py-2 bg-orange-50 rounded-full text-sm font-semibold text-[var(--color-primary)] mb-6 border-2 border-orange-100">💡 A Solução</div>
        <h2 class="text-3xl md:text-5xl font-extrabold text-[var(--color-dark)] mb-4">Conheça o<br /><span class="text-[var(--color-primary)]">Beabá do DinDin</span></h2>
        <p class="text-xl text-[var(--color-medium)] mb-8">Uma plataforma completa para transformar futuros.</p>
        <p class="text-lg text-[var(--color-gray)] mb-8 leading-relaxed">O Beabá do DinDin transforma conceitos complexos de educação financeira em experiências divertidas e memoráveis.</p>

        <div class="space-y-4 mb-8">
          <div class="flex items-start gap-4 p-4 bg-[var(--color-light)] rounded-xl hover:bg-white hover:shadow-lg transition-all duration-300">
            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-[var(--color-primary)] to-[var(--color-secondary)] flex items-center justify-center text-white font-bold flex-shrink-0">✓</div>
            <div><strong class="text-[var(--color-dark)]">Aulas e Provas</strong>
              <p class="text-sm text-[var(--color-gray)] mt-1">Conteúdo pedagógico estruturado</p>
            </div>
          </div>
          <div class="flex items-start gap-4 p-4 bg-[var(--color-light)] rounded-xl hover:bg-white hover:shadow-lg transition-all duration-300">
            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-[var(--color-primary)] to-[var(--color-secondary)] flex items-center justify-center text-white font-bold flex-shrink-0">✓</div>
            <div><strong class="text-[var(--color-dark)]">Carteira Digital</strong>
              <p class="text-sm text-[var(--color-gray)] mt-1">Acumule DinDins e aprenda a gerir</p>
            </div>
          </div>
        </div>

        <div class="p-6 bg-gradient-to-r from-orange-50 to-green-50 rounded-2xl border-2 border-orange-100">
          <p class="text-lg font-semibold text-[var(--color-dark)]">Veja abaixo como é simples começar sua jornada!</p>
        </div>
      </div>

      <div class="reveal-right reveal-delayed">
        <div class="relative">
          <div class="rounded-3xl p-8 bg-gradient-to-br from-white to-gray-50 shadow-2xl border-2 border-white">
            <div class="grid grid-cols-2 gap-4">
              <div class="card-hover p-6 rounded-2xl bg-white shadow-lg text-center border-2 border-transparent hover:border-[var(--color-primary)] transition-all">
                <div class="custom-icon mx-auto mb-3 icon-bounce">
                  <div class="icon-bncc"></div>
                </div>
                <div class="font-bold text-[var(--color-dark)]">Aulas</div>
                <div class="text-sm text-[var(--color-gray)] mt-1">Interativas</div>
              </div>
              <div class="card-hover p-6 rounded-2xl bg-white shadow-lg text-center border-2 border-transparent hover:border-[var(--color-secondary)] transition-all">
                <div class="custom-icon mx-auto mb-3 icon-bounce">
                  <div class="icon-game"></div>
                </div>
                <div class="font-bold text-[var(--color-dark)]">Jogos</div>
                <div class="text-sm text-[var(--color-gray)] mt-1">Divertidos</div>
              </div>
              <div class="card-hover p-6 rounded-2xl bg-white shadow-lg text-center border-2 border-transparent hover:border-[var(--color-primary)] transition-all">
                <div class="custom-icon mx-auto mb-3 icon-bounce">
                  <div class="icon-wallet"></div>
                </div>
                <div class="font-bold text-[var(--color-dark)]">DinDins</div>
                <div class="text-sm text-[var(--color-gray)] mt-1">Carteira Digital</div>
              </div>
              <div class="card-hover p-6 rounded-2xl bg-white shadow-lg text-center border-2 border-transparent hover:border-[var(--color-secondary)] transition-all">
                <div class="custom-icon mx-auto mb-3 icon-bounce">
                  <div class="icon-dashboard"></div>
                </div>
                <div class="font-bold text-[var(--color-dark)]">Evolução</div>
                <div class="text-sm text-[var(--color-gray)] mt-1">Acompanhamento</div>
              </div>
            </div>
          </div>
          <div class="absolute -top-8 -right-8 w-32 h-32 bg-gradient-to-br from-[var(--color-primary)] to-[var(--color-secondary)] rounded-full opacity-20 blur-2xl float-slow"></div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Quem está por trás -->
<section id="fundador" class="py-16 md:py-24 bg-gradient-to-br from-white via-orange-50/30 to-white relative overflow-hidden">
  <div class="decoration-blob w-96 h-96 bg-[var(--color-secondary)] -left-32 top-1/3 float-slow opacity-10"></div>
  <div class="decoration-blob w-80 h-80 bg-[var(--color-primary)] -right-32 bottom-1/4 float float-delay opacity-10"></div>

  <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
    <div class="text-center mb-12 reveal-scale">
      <div class="inline-block px-4 py-2 bg-white rounded-full text-sm font-semibold text-[var(--color-primary)] mb-6 shadow-lg border-2 border-orange-100">
        👨‍💼 Quem está por trás
      </div>
      <h2 class="text-3xl md:text-5xl font-extrabold text-[var(--color-dark)] mb-4">
        Liderança com <span class="text-[var(--color-primary)]">Propósito</span>
      </h2>
    </div>

    <div class="reveal reveal-delayed">
      <div class="card-hover rounded-3xl bg-white shadow-2xl border-2 border-white overflow-hidden">
        <div class="grid lg:grid-cols-5 gap-8">
          <!-- Coluna da Foto/Avatar -->
          <div class="lg:col-span-2 bg-gradient-to-br from-[var(--color-primary)] to-[var(--color-secondary)] flex items-center justify-center p-8 lg:p-12">
            <div class="relative">
              <div class="w-48 h-48 lg:w-56 lg:h-56 rounded-full bg-white/20 backdrop-blur-sm border-4 border-white shadow-2xl flex items-center justify-center">
                <div class="text-7xl lg:text-8xl">👨‍💼</div>
              </div>
              <div class="absolute -bottom-4 left-1/2 -translate-x-1/2 px-6 py-2 bg-white rounded-full shadow-xl">
                <p class="text-sm font-bold text-[var(--color-dark)] whitespace-nowrap">CEO & Fundador</p>
              </div>
            </div>
          </div>

          <!-- Coluna do Conteúdo -->
          <div class="lg:col-span-3 p-8 lg:p-12">
            <h3 class="text-2xl md:text-3xl font-bold text-[var(--color-dark)] mb-6">
              CG - CEO do Beabá do Dindin
            </h3>

            <div class="space-y-4 text-[var(--color-gray)] leading-relaxed">
              <p class="text-lg">
                <strong class="text-[var(--color-dark)]">CG</strong> é CEO do Beabá do Dindin e possui <strong class="text-[var(--color-primary)]">mais de 20 anos de experiência</strong> no mercado financeiro, com passagem por instituições como <strong class="text-[var(--color-dark)]">Itaú</strong> e <strong class="text-[var(--color-dark)]">XP</strong>.
              </p>

              <p class="text-lg">
                Movido pelo propósito de <strong class="text-[var(--color-primary)]">democratizar a educação financeira infantil</strong>, iniciou o Beabá do Dindin como um projeto voluntário, posteriormente profissionalizado com investimento em tecnologia e desenvolvimento de uma plataforma digital voltada para escolas.
              </p>

              <p class="text-lg">
                A iniciativa busca ampliar o alcance da educação financeira e contribuir de forma consistente para a <strong class="text-[var(--color-primary)]">evolução desse pilar no país</strong>.
              </p>
            </div>

            <!-- Destaques -->
            <div class="grid sm:grid-cols-2 gap-4 mt-8">
              <div class="flex items-start gap-3 p-4 bg-[var(--color-light)] rounded-xl">
                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-[var(--color-primary)] to-[var(--color-secondary)] flex items-center justify-center text-white font-bold flex-shrink-0">
                  20+
                </div>
                <div>
                  <p class="font-bold text-[var(--color-dark)]">Anos de Experiência</p>
                  <p class="text-sm text-[var(--color-gray)]">Mercado Financeiro</p>
                </div>
              </div>

              <div class="flex items-start gap-3 p-4 bg-[var(--color-light)] rounded-xl">
                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-[var(--color-primary)] to-[var(--color-secondary)] flex items-center justify-center text-white font-bold flex-shrink-0">
                  ⭐
                </div>
                <div>
                  <p class="font-bold text-[var(--color-dark)]">Instituições de Prestígio</p>
                  <p class="text-sm text-[var(--color-gray)]">Itaú e XP</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Como funciona -->
<section id="como-funciona" class="py-16 md:py-24 bg-[var(--color-light)]">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="text-center mb-16 reveal-scale">
      <div class="inline-block px-4 py-2 bg-white rounded-full text-sm font-semibold text-[var(--color-primary)] mb-6 shadow-lg border-2 border-orange-100">⚙️ Como Funciona</div>
      <h2 class="text-3xl md:text-5xl font-extrabold text-[var(--color-dark)] mb-4">Aprender Brincando<br /><span class="text-[var(--color-primary)]">Nunca Foi Tão Sério</span></h2>
    </div>

    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-8">
      <div class="reveal card-hover p-8 rounded-3xl border-2 border-white bg-white shadow-xl relative overflow-hidden group">
        <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-[var(--color-primary)]/10 to-transparent rounded-bl-full"></div>
        <div class="custom-icon mb-6 icon-bounce relative z-10">
          <div class="icon-book"></div>
        </div>
        <h3 class="text-xl font-bold mb-3 relative z-10">Módulos Didáticos</h3>
        <p class="text-[var(--color-gray)] relative z-10">Conteúdo estruturado em aulas curtas e objetivas.</p>
      </div>
      <div class="reveal reveal-delayed card-hover p-8 rounded-3xl border-2 border-white bg-white shadow-xl relative overflow-hidden group">
        <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-[var(--color-secondary)]/10 to-transparent rounded-bl-full"></div>
        <div class="custom-icon mb-6 icon-bounce relative z-10">
          <div class="icon-game"></div>
        </div>
        <h3 class="text-xl font-bold mb-3 relative z-10">Jogos Interativos</h3>
        <p class="text-[var(--color-gray)] relative z-10">Colocando em prática os conceitos aprendidos.</p>
      </div>
      <div class="reveal reveal-late card-hover p-8 rounded-3xl border-2 border-white bg-white shadow-xl relative overflow-hidden group">
        <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-[var(--color-primary)]/10 to-transparent rounded-bl-full"></div>
        <div class="custom-icon mb-6 icon-bounce relative z-10">
          <div class="icon-wallet"></div>
        </div>
        <h3 class="text-xl font-bold mb-3 relative z-10">Carteira Digital</h3>
        <p class="text-[var(--color-gray)] relative z-10">Ganhe DinDins ao completar aulas e provas.</p>
      </div>
      <div class="reveal card-hover p-8 rounded-3xl border-2 border-white bg-white shadow-xl relative overflow-hidden group">
        <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-[var(--color-secondary)]/10 to-transparent rounded-bl-full"></div>
        <div class="custom-icon mb-6 icon-bounce relative z-10">
          <div class="icon-test"></div>
        </div>
        <h3 class="text-xl font-bold mb-3 relative z-10">Avaliação</h3>
        <p class="text-[var(--color-gray)] relative z-10">Provas que medem o aprendizado com feedback imediato.</p>
      </div>
      <div class="reveal reveal-delayed card-hover p-8 rounded-3xl border-2 border-white bg-white shadow-xl relative overflow-hidden group">
        <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-[var(--color-primary)]/10 to-transparent rounded-bl-full"></div>
        <div class="custom-icon mb-6 icon-bounce relative z-10">
          <div class="icon-family"></div>
        </div>
        <h3 class="text-xl font-bold mb-3 relative z-10">Área para Pais</h3>
        <p class="text-[var(--color-gray)] relative z-10">Recursos para reforçar o aprendizado em casa.</p>
      </div>
      <div class="reveal reveal-late card-hover p-8 rounded-3xl border-2 border-white bg-white shadow-xl relative overflow-hidden group">
        <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-[var(--color-secondary)]/10 to-transparent rounded-bl-full"></div>
        <div class="custom-icon mb-6 icon-bounce relative z-10">
          <div class="icon-dashboard"></div>
        </div>
        <h3 class="text-xl font-bold mb-3 relative z-10">Dashboard</h3>
        <p class="text-[var(--color-gray)] relative z-10">Acompanhamento do impacto do programa.</p>
      </div>
    </div>
  </div>
</section>

<!-- Benefícios -->
<section id="beneficios" class="py-16 md:py-24 bg-white relative overflow-hidden">
  <div class="decoration-blob w-80 h-80 bg-[var(--color-primary)] top-20 right-0 float opacity-10"></div>
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
    <div class="text-center mb-16 reveal-scale">
      <div class="inline-block px-4 py-2 bg-orange-50 rounded-full text-sm font-semibold text-[var(--color-primary)] mb-6 border-2 border-orange-100">⭐ Benefícios</div>
      <h2 class="text-3xl md:text-5xl font-extrabold text-[var(--color-dark)] mb-4">Por que Escolher o<br /><span class="text-[var(--color-primary)]">Beabá do DinDin?</span></h2>
    </div>
    <div class="grid lg:grid-cols-3 gap-8">
      <div class="reveal card-hover rounded-3xl bg-gradient-to-br from-[var(--color-secondary)] to-[var(--color-primary)] p-[2px] shadow-2xl">
        <div class="bg-white rounded-3xl p-8 h-full">
          <div class="custom-icon mb-6">
            <div class="icon-child"></div>
          </div>
          <h3 class="text-2xl font-bold text-[var(--color-secondary)] mb-6">Para as Crianças</h3>
          <ul class="space-y-4">
            <li class="flex items-start gap-3"><span class="text-2xl flex-shrink-0">🎯</span><span class="text-[var(--color-gray)]">Aprendizado divertido</span></li>
            <li class="flex items-start gap-3"><span class="text-2xl flex-shrink-0">🏆</span><span class="text-[var(--color-gray)]">Carteira digital com DinDins</span></li>
            <li class="flex items-start gap-3"><span class="text-2xl flex-shrink-0">🧠</span><span class="text-[var(--color-gray)]">Consciência financeira</span></li>
          </ul>
        </div>
      </div>
      <div class="reveal reveal-delayed card-hover rounded-3xl bg-gradient-to-br from-[var(--color-primary)] to-[var(--color-secondary)] p-[2px] shadow-2xl">
        <div class="bg-white rounded-3xl p-8 h-full">
          <div class="custom-icon mb-6">
            <div class="icon-teacher"></div>
          </div>
          <h3 class="text-2xl font-bold text-[var(--color-primary)] mb-6">Para os Professores</h3>
          <ul class="space-y-4">
            <li class="flex items-start gap-3"><span class="text-2xl flex-shrink-0">📋</span><span class="text-[var(--color-gray)]">Conteúdo pronto</span></li>
            <li class="flex items-start gap-3"><span class="text-2xl flex-shrink-0">📊</span><span class="text-[var(--color-gray)]">Acompanhamento dos alunos</span></li>
            <li class="flex items-start gap-3"><span class="text-2xl flex-shrink-0">🎓</span><span class="text-[var(--color-gray)]">Material de apoio</span></li>
          </ul>
        </div>
      </div>
      <div class="reveal reveal-late card-hover rounded-3xl bg-gradient-to-br from-[var(--color-secondary)] to-[var(--color-primary)] p-[2px] shadow-2xl">
        <div class="bg-white rounded-3xl p-8 h-full">
          <div class="custom-icon mb-6">
            <div class="icon-city"></div>
          </div>
          <h3 class="text-2xl font-bold text-[var(--color-secondary)] mb-6">Para a Escola/Prefeitura</h3>
          <ul class="space-y-4">
            <li class="flex items-start gap-3"><span class="text-2xl flex-shrink-0">💎</span><span class="text-[var(--color-gray)]">Investimento de alto impacto</span></li>
            <li class="flex items-start gap-3"><span class="text-2xl flex-shrink-0">📈</span><span class="text-[var(--color-gray)]">Resultados mensuráveis</span></li>
            <li class="flex items-start gap-3"><span class="text-2xl flex-shrink-0">🤝</span><span class="text-[var(--color-gray)]">Suporte contínuo</span></li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Conteúdo Programático -->
<section id="conteudo" class="py-16 md:py-24 bg-[var(--color-light)] relative overflow-hidden">
  <div class="decoration-blob w-96 h-96 bg-[var(--color-secondary)] -right-32 top-1/3 float-slow opacity-10"></div>
  <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
    <div class="text-center mb-16 reveal-scale">
      <div class="inline-block px-4 py-2 bg-orange-50 rounded-full text-sm font-semibold text-[var(--color-primary)] mb-6 border-2 border-orange-100">📚 O que ensinamos</div>
      <h2 class="text-3xl md:text-5xl font-extrabold text-[var(--color-dark)] mb-4">Conteúdo Completo<br /><span class="text-[var(--color-primary)]">para o Futuro</span></h2>
    </div>
    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
      <div class="reveal card-hover p-8 rounded-3xl bg-white border-2 border-white shadow-xl">
        <div class="flex items-start gap-4 mb-4">
          <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-[var(--color-primary)] to-[var(--color-secondary)] flex items-center justify-center text-white font-bold text-xl flex-shrink-0 shadow-lg">1</div>
          <div>
            <h3 class="text-xl font-bold text-[var(--color-dark)]">Educação Financeira</h3>
          </div>
        </div>
        <p class="text-[var(--color-gray)] ml-16">Fundamentos essenciais sobre o dinheiro.</p>
      </div>
      <div class="reveal reveal-delayed card-hover p-8 rounded-3xl bg-white border-2 border-white shadow-xl">
        <div class="flex items-start gap-4 mb-4">
          <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-[var(--color-secondary)] to-[var(--color-primary)] flex items-center justify-center text-white font-bold text-xl flex-shrink-0 shadow-lg">2</div>
          <div>
            <h3 class="text-xl font-bold text-[var(--color-dark)]">Construção de Futuro</h3>
          </div>
        </div>
        <p class="text-[var(--color-gray)] ml-16">Pensando no amanhã desde hoje.</p>
      </div>
      <div class="reveal reveal-late card-hover p-8 rounded-3xl bg-white border-2 border-white shadow-xl">
        <div class="flex items-start gap-4 mb-4">
          <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-[var(--color-primary)] to-[var(--color-secondary)] flex items-center justify-center text-white font-bold text-xl flex-shrink-0 shadow-lg">3</div>
          <div>
            <h3 class="text-xl font-bold text-[var(--color-dark)]">Responsabilidade e Consciência</h3>
          </div>
        </div>
        <p class="text-[var(--color-gray)] ml-16">Entendendo o impacto das escolhas.</p>
      </div>
      <div class="reveal card-hover p-8 rounded-3xl bg-white border-2 border-white shadow-xl">
        <div class="flex items-start gap-4 mb-4">
          <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-[var(--color-secondary)] to-[var(--color-primary)] flex items-center justify-center text-white font-bold text-xl flex-shrink-0 shadow-lg">4</div>
          <div>
            <h3 class="text-xl font-bold text-[var(--color-dark)]">Planejamento e organização</h3>
          </div>
        </div>
        <p class="text-[var(--color-gray)] ml-16">Metas, sonhos e como alcançá-los.</p>
      </div>
      <div class="reveal reveal-delayed card-hover p-8 rounded-3xl bg-white border-2 border-white shadow-xl">
        <div class="flex items-start gap-4 mb-4">
          <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-[var(--color-primary)] to-[var(--color-secondary)] flex items-center justify-center text-white font-bold text-xl flex-shrink-0 shadow-lg">5</div>
          <div>
            <h3 class="text-xl font-bold text-[var(--color-dark)]">Evitar consumismo</h3>
          </div>
        </div>
        <p class="text-[var(--color-gray)] ml-16">Diferenciando desejo de necessidade.</p>
      </div>
      <div class="reveal reveal-late card-hover p-8 rounded-3xl bg-white border-2 border-white shadow-xl">
        <div class="flex items-start gap-4 mb-4">
          <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-[var(--color-secondary)] to-[var(--color-primary)] flex items-center justify-center text-white font-bold text-xl flex-shrink-0 shadow-lg">6</div>
          <div>
            <h3 class="text-xl font-bold text-[var(--color-dark)]">Preservação do patrimônio</h3>
          </div>
        </div>
        <p class="text-[var(--color-gray)] ml-16">Cuidando do que foi conquistado.</p>
      </div>
    </div>
  </div>
</section>

<!-- Dados e Números -->
<section id="numeros" class="py-16 md:py-24 gradient-animated text-white relative overflow-hidden">
  <div class="absolute inset-0 bg-black/20"></div>
  <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
    <div class="reveal-scale mb-16">
      <h2 class="text-3xl md:text-5xl font-extrabold mb-4">Educação Financeira<br />em Números</h2>
    </div>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-6 lg:gap-8">
      <div class="reveal stats-card p-6 lg:p-8 rounded-3xl">
        <div class="text-4xl md:text-6xl font-extrabold counter counter-glow mb-4" data-target="10000">0</div>
        <p class="text-sm md:text-base font-medium">Alunos<br />impactados</p>
      </div>
      <div class="reveal reveal-delayed stats-card p-6 lg:p-8 rounded-3xl">
        <div class="text-4xl md:text-6xl font-extrabold mb-4"><span class="counter counter-glow" data-target="95">0</span>%</div>
        <p class="text-sm md:text-base font-medium">Satisfação<br />dos professores</p>
      </div>
      <div class="reveal reveal-late stats-card p-6 lg:p-8 rounded-3xl">
        <div class="text-4xl md:text-6xl font-extrabold counter-glow mb-4">4.8/5</div>
        <p class="text-sm md:text-base font-medium">Avaliação média<br />da plataforma</p>
      </div>
      <div class="reveal reveal-extra-late stats-card p-6 lg:p-8 rounded-3xl">
        <div class="text-4xl md:text-6xl font-extrabold mb-4">+<span class="counter counter-glow" data-target="80">0</span>%</div>
        <p class="text-sm md:text-base font-medium">Melhoria no<br />conhecimento</p>
      </div>
    </div>
  </div>
</section>

<!-- CTA Final com Formulário -->
<section id="contato" class="py-16 md:py-24 bg-white relative overflow-hidden">
  <div class="decoration-blob w-96 h-96 bg-[var(--color-primary)] -left-32 top-1/4 float opacity-10"></div>
  <div class="decoration-blob w-80 h-80 bg-[var(--color-secondary)] -right-20 bottom-20 float-slow float-delay opacity-10"></div>
  <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
    <div class="grid lg:grid-cols-2 gap-12 items-center">
      <div class="reveal-left">
        <div class="inline-block px-4 py-2 bg-orange-50 rounded-full text-sm font-semibold text-[var(--color-primary)] mb-6 border-2 border-orange-100">🚀 Comece Agora</div>
        <h2 class="text-3xl md:text-5xl font-extrabold text-[var(--color-dark)] mb-6">Vamos Transformar o<br /><span class="text-[var(--color-primary)]">Futuro?</span></h2>
        <p class="text-lg text-[var(--color-gray)] mb-8">Beabá do Dindin, preparando a geração de hoje para conquistar os sonhos de amanhã.</p>
        <div class="space-y-4 mb-8">
          <div class="flex items-center gap-4 p-4 bg-[var(--color-light)] rounded-xl card-hover">
            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-[var(--color-primary)] to-[var(--color-secondary)] flex items-center justify-center text-white font-bold flex-shrink-0">✓</div>
            <span class="text-[var(--color-gray)]"><strong>Demonstração gratuita</strong></span>
          </div>
          <div class="flex items-center gap-4 p-4 bg-[var(--color-light)] rounded-xl card-hover">
            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-[var(--color-primary)] to-[var(--color-secondary)] flex items-center justify-center text-white font-bold flex-shrink-0">✓</div>
            <span class="text-[var(--color-gray)]"><strong>Consultoria pedagógica</strong></span>
          </div>
          <div class="flex items-center gap-4 p-4 bg-[var(--color-light)] rounded-xl card-hover">
            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-[var(--color-primary)] to-[var(--color-secondary)] flex items-center justify-center text-white font-bold flex-shrink-0">✓</div>
            <span class="text-[var(--color-gray)]"><strong>Implementação rápida</strong></span>
          </div>
        </div>
        <div class="mt-8">
          <h4 class="font-bold text-lg mb-4 text-[var(--color-dark)]">Fale com a gente:</h4>
          <ul class="space-y-3">
            <li><a href="https://wa.me/5511921523222" target="_blank" class="flex items-center gap-3 text-[var(--color-gray)] hover:text-[var(--color-primary)] transition-colors"><i class="fab fa-whatsapp text-2xl text-[var(--color-success)]"></i><span class="font-medium">(11) 92152-3222</span></a></li>
            <li><a href="mailto:contato@beabadodindin.com" class="flex items-center gap-3 text-[var(--color-gray)] hover:text-[var(--color-primary)] transition-colors"><i class="far fa-envelope text-2xl text-[var(--color-primary)]"></i><span>contato@beabadodindin.com</span></a></li>
          </ul>
        </div>
      </div>

      <div class="reveal-right reveal-delayed">
        <div class="p-8 md:p-10 rounded-3xl bg-gradient-to-br from-[var(--color-light)] to-white shadow-2xl border-2 border-white">
          <form id="formContato" class="space-y-6" novalidate>
            <div class="text-center mb-6">
              <div class="text-4xl mb-3">🚀</div>
              <h3 class="text-2xl font-bold text-[var(--color-dark)]">Agende Sua Demonstração</h3>
              <p class="text-sm text-[var(--color-medium)] mt-2">Preencha o formulário e entraremos em contato</p>
            </div>
            <div class="form-group">
              <label class="form-label">Nome Completo*</label>
              <div class="relative">
                <input type="text" name="nome" id="nome" class="form-input" placeholder="Seu nome" required>
                <span class="validation-icon error-icon">❌</span>
                <span class="validation-icon success-icon">✅</span>
              </div>
              <div class="form-error" id="nome-error"><strong>⚠️ Erro:</strong> Digite seu nome completo</div>
            </div>
            <div class="form-group">
              <label class="form-label">E-mail*</label>
              <div class="relative">
                <input type="email" name="email" id="email" class="form-input" placeholder="seu@email.com" required>
                <span class="validation-icon error-icon">❌</span>
                <span class="validation-icon success-icon">✅</span>
              </div>
              <div class="form-error" id="email-error"><strong>⚠️ Erro:</strong> Digite um e-mail válido</div>
            </div>
            <div class="form-group">
              <label class="form-label">Telefone/WhatsApp*</label>
              <div class="relative">
                <input type="tel" name="telefone" id="telefone" class="form-input" placeholder="(11) 92152-3222" required>
                <span class="validation-icon error-icon">❌</span>
                <span class="validation-icon success-icon">✅</span>
              </div>
              <div class="form-error" id="telefone-error"><strong>⚠️ Erro:</strong> Digite um telefone válido</div>
            </div>
            <div class="form-group">
              <label class="form-label">Mensagem</label>
              <textarea name="mensagem" id="mensagem" rows="3" class="form-input resize-none" placeholder="Como podemos ajudar?"></textarea>
            </div>
            <button type="submit" class="btn-modern btn-primary w-full text-lg py-4 pulse-slow shadow-xl" id="btnSubmit">
              <span class="btn-icon text-xl">📩</span>
              <span>Enviar Solicitação</span>
            </button>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Rodapé -->
<footer class="border-t-2 border-gray-200 bg-[var(--color-dark)] text-white">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="grid md:grid-cols-4 gap-10 mb-10">
      <div class="md:col-span-2">
        <div class="flex items-center gap-3 mb-4">
          <img src="https://beabadodindin.com.br/themes/inshock-default/assets/images/logotype.svg" alt="Beabá do DinDin Logo" class="h-12 w-auto brightness-0 invert">
        </div>
        <p class="text-gray-400 mb-6 leading-relaxed max-w-sm">O Beabá do Dindin é uma plataforma de educação financeira criada para crianças e adolescentes.</p>
        <div class="flex gap-4">
          <a href="https://instagram.com/beaba_do_dindin" target="_blank" class="w-10 h-10 rounded-full bg-gray-700 flex items-center justify-center hover:bg-[var(--color-primary)] transition-colors"><i class="fab fa-instagram text-xl"></i></a>
          <a href="https://youtube.com/@beabadodindin" target="_blank" class="w-10 h-10 rounded-full bg-gray-700 flex items-center justify-center hover:bg-[var(--color-error)] transition-colors"><i class="fab fa-youtube text-xl"></i></a>
          <a href="https://wa.me/5511921523222" target="_blank" class="w-10 h-10 rounded-full bg-gray-700 flex items-center justify-center hover:bg-[var(--color-success)] transition-colors"><i class="fab fa-whatsapp text-xl"></i></a>
        </div>
      </div>
      <div>
        <h4 class="font-bold text-lg mb-4">Navegação</h4>
        <ul class="space-y-3 text-gray-400">
          <li><a href="#top" class="hover:text-white transition-colors">Início</a></li>
          <li><a href="#como-funciona" class="hover:text-white transition-colors">Como Funciona</a></li>
          <li><a href="#conteudo" class="hover:text-white transition-colors">O que ensinamos</a></li>
          <li><a href="#contato" class="hover:text-white transition-colors">Fale Conosco</a></li>
        </ul>
      </div>
      <div>
        <h4 class="font-bold text-lg mb-4">Contato</h4>
        <ul class="space-y-3 text-gray-400">
          <li class="flex items-start gap-3"><span class="mt-1"><i class="fab fa-whatsapp"></i></span><span>(11) 92152-3222<br />(11) 9215 BEABA</span></li>
          <li class="flex items-center gap-3"><span><i class="far fa-envelope"></i></span><a href="mailto:contato@beabadodindin.com" class="hover:text-white transition-colors break-all">contato@beabadodindin.com</a></li>
        </ul>
      </div>
    </div>
    <div class="pt-8 border-t border-white/10 text-center text-sm text-gray-400">
      <p>© <span id="year"></span> Beabá do DinDin. Todos os direitos reservados.</p>
    </div>
  </div>
</footer>

<!-- Toast -->
<div id="toast" class="toast" role="status" aria-live="polite">
  <span class="toast-icon">✅</span>
  <span class="toast-message">Mensagem enviada com sucesso!</span>
</div>