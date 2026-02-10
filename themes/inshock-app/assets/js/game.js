/**
 * BEABÁ INVEST - GAME LOGIC
 * Author: Michael Campos / AI Assistant
 */

// ===== ESTADO DO JOGO =====
let estado = {
    saldo: 0,
    posicao: 0,
    semana: 1,
    rendimentosPendentes: 0,
    historico: [],
    portfolio: [],
    movendo: false,
    owned_assets: {},
    investimentos: {
        total: 0,
        alocacao: { rendaFixa: 0, multimercado: 0, rendaVariavel: 0, cambial: 0 },
        valores: { rendaFixa: 0, multimercado: 0, rendaVariavel: 0, cambial: 0 }
    }
};

let casas = [];

// Grid Map (Layout 6x6)
const gridMap = [
    0, 1, 2, 3, 4, 5,
    19, -1, -1, -1, -1, 6,
    18, -1, -1, -1, -1, 7,
    17, -1, -1, -1, -1, 8,
    16, -1, -1, -1, -1, 9,
    15, 14, 13, 12, 11, 10
];

let dadosGrafico = { labels: [], rendaFixa: [], multimercado: [], rendaVariavel: [], cambial: [] };
let grafico = null;


// ===== HELPER: RENDERIZAÇÃO DE ÍCONES =====
function getIconHtml(iconString) {
    if (!iconString) return '❓';

    // Verifica se é uma classe FontAwesome
    if (iconString.includes('fa-') || iconString.includes('fas ') || iconString.includes('fab ') || iconString.includes('far ')) {
        return `<i class="${iconString}"></i>`;
    }

    // Caso contrário, retorna o emoji direto
    return iconString;
}

// ===== INICIALIZAÇÃO =====
$(document).ready(function () {
    initGame();
});

function initGame() {
    if (typeof SERVER_BOARD_CONFIG !== 'undefined' && SERVER_BOARD_CONFIG.length > 0) {
        casas = SERVER_BOARD_CONFIG.map(c => ({
            id: parseInt(c.position),
            tipo: c.type,
            nome: c.name,
            icone: c.icon,
            preco: parseFloat(c.purchase_price || 0),
            rendimentoSemanal: parseFloat(c.weekly_yield_percent || 0),
            categoria: c.category || 'geral',
            dono: null
        }));
    }

    if (typeof SERVER_INITIAL_STATE !== 'undefined' && SERVER_INITIAL_STATE !== null) {
        console.log("Aplicando estado inicial do servidor...", SERVER_INITIAL_STATE);
        aplicarEstado(SERVER_INITIAL_STATE);
    } else {
        console.warn("Estado inicial não encontrado. Tentando AJAX...");
        syncState();
    }

    criarTabuleiro();
    gerarDadosGrafico();
}

function aplicarEstado(data) {
    if (!data) return;

    estado.saldo = parseFloat(data.saldo || 0);
    estado.posicao = parseInt(data.posicao || 0);
    estado.semana = parseInt(data.semana || 1);
    estado.rendimentosPendentes = parseFloat(data.rendimentosPendentes || 0);
    estado.investimentos.total = parseFloat(data.investimentos.total || 0);
    estado.owned_assets = data.owned_assets || {};
    estado.portfolio = data.portfolio || [];

    if (data.investimentos && data.investimentos.alocacao) {
        estado.investimentos.valores = {
            rendaFixa: parseFloat(data.investimentos.alocacao.rendaFixa || 0),
            multimercado: parseFloat(data.investimentos.alocacao.multimercado || 0),
            rendaVariavel: parseFloat(data.investimentos.alocacao.rendaVariavel || 0),
            cambial: parseFloat(data.investimentos.alocacao.cambial || 0)
        };
    }

    casas.forEach(c => {
        if (estado.owned_assets[c.id]) {
            c.dono = 'jogador';
        } else {
            c.dono = null;
        }
    });

    atualizarInterface();
    atualizarDisplayRendimentos();
    atualizarCardAtivo();
}

function syncState() {
    $.get(baseUrl + "/game/api/state", function (response) {
        if (response.success) {
            aplicarEstado(response);
            criarTabuleiro();
        }
    });
}

// ===== AÇÕES =====

function girarDados() {
    if (estado.movendo) return;

    if (estado.saldo < 5) {
        mostrarModal('😢', 'Saldo Insuficiente', 'Você precisa de D$ 5!', '',
            '<button class="btn btn-secondary btn-md" onclick="fecharModal()">OK</button>');
        return;
    }

    estado.movendo = true;
    $('#btn-girar').prop('disabled', true);

    const $dado1 = $('#dado1'), $dado2 = $('#dado2');
    $dado1.addClass('invest-animando');
    $dado2.addClass('invest-animando');

    $.post(baseUrl + "/game/api/roll", {}, function (response) {
        if (!response.success) {
            estado.movendo = false;
            $dado1.removeClass('invest-animando');
            $dado2.removeClass('invest-animando');
            $('#btn-girar').prop('disabled', false);
            console.error(response.error || "Erro ao jogar dados");
            return;
        }

        let count = 0;
        const animacao = setInterval(() => {
            $dado1.text(Math.floor(Math.random() * 6) + 1);
            $dado2.text(Math.floor(Math.random() * 6) + 1);
            count++;

            if (count >= 15) {
                clearInterval(animacao);
                $dado1.removeClass('invest-animando');
                $dado2.removeClass('invest-animando');

                $dado1.text(response.dice1);
                $dado2.text(response.dice2);
                $('#dados-total').text(response.total);

                estado.saldo = parseFloat(response.new_balance || 0);
                atualizarInterface();

                moverPeao(response.new_position, () => {
                    estado.posicao = response.new_position;
                    estado.movendo = false;
                    $('#btn-girar').prop('disabled', false);
                    processarResultadoJogada(response);
                });
            }
        }, 80);
    }).fail(function () {
        estado.movendo = false;
        $dado1.removeClass('invest-animando');
        $dado2.removeClass('invest-animando');
        $('#btn-girar').prop('disabled', false);
        console.error("Erro de conexão");
    });
}

function moverPeao(destino, callback) {
    let atual = estado.posicao;
    const totalCasas = casas.length;
    let passos = (destino >= atual) ? (destino - atual) : ((totalCasas - atual) + destino);

    let contador = 0;
    const mover = () => {
        if (contador < passos) {
            estado.posicao = (estado.posicao + 1) % totalCasas;
            criarTabuleiro();
            atualizarCardAtivo();
            contador++;
            setTimeout(mover, 250);
        } else {
            callback();
        }
    };

    if (passos > 0) mover(); else callback();
}

function processarResultadoJogada(data) {
    const tile = data.tile;
    const event = data.event;

    estado.saldo = parseFloat(data.new_balance || 0);
    atualizarInterface();

    if (event) {
        if (event.type === 'luck') {
            mostrarModal('🍀', 'Boa Notícia!', event.text,
                `<div class="invest-modal-info" style="color: #27ae60; font-size: 24px; text-align: center;">+ D$ ${parseFloat(event.value).toFixed(2)}</div>`,
                '<button class="btn btn-primary btn-md" onclick="fecharModal()">Receber!</button>');
        } else {
            mostrarModal('😓', 'Imprevisto!', event.text,
                `<div class="invest-modal-info" style="color: #e74c3c; font-size: 24px; text-align: center;">- D$ ${Math.abs(parseFloat(event.value)).toFixed(2)}</div>`,
                '<button class="btn btn-secondary btn-md" onclick="fecharModal()">Pagar</button>');
        }
        return;
    }

    const casa = casas[estado.posicao];
    if (!casa) return;

    const iconeHtml = getIconHtml(casa.icone);

    switch (casa.tipo) {
        case 'inicio':
            mostrarModal(casa.icone, casa.nome, 'Ponto de Partida',
                '<div class="invest-modal-info">Você completou uma volta no tabuleiro!</div><div class="invest-modal-info">Deseja regenerar o tabuleiro com novos itens?</div>',
                `<button class="btn btn-primary btn-md" onclick="resetarTabuleiro()"><i class="fas fa-redo"></i> Sim, Resetar!</button>
                 <button class="btn btn-secondary btn-md" onclick="fecharModal()">Não, Continuar</button>`);
            break;

        case 'ativo':
            const rend = (casa.preco * casa.rendimentoSemanal / 100).toFixed(2);
            if (estado.owned_assets[casa.id]) {
                mostrarModal(casa.icone, casa.nome, 'Seu Ativo',
                    `<div class="invest-modal-info" style="color: #27ae60;">✅ Este ativo já é seu!</div>
                        <div class="invest-modal-info">Rendimento semanal: <strong>D$ ${rend}</strong> (${casa.rendimentoSemanal}%)</div>`,
                    '<button class="btn btn-secondary btn-md" onclick="fecharModal()">OK</button>');
            } else {
                if (estado.saldo >= casa.preco) {
                    mostrarModal(casa.icone, casa.nome, 'Oportunidade!',
                        `<div class="invest-modal-info"><strong>Preço:</strong> D$ ${casa.preco}</div>
                            <div class="invest-modal-info" style="color: #27ae60;"><strong>Rendimento:</strong> ${casa.rendimentoSemanal}% por semana (D$ ${rend})</div>
                            <div class="invest-modal-info">Deseja comprar este ativo?</div>`,
                        `<button class="btn btn-primary btn-md" onclick="comprarAtivo(${casa.id})">Comprar</button>
                            <button class="btn btn-secondary btn-md" onclick="fecharModal()">Recusar</button>`);
                } else {
                    mostrarModal(casa.icone, casa.nome, 'Saldo Insuficiente',
                        `<div class="invest-modal-info"><strong>Preço:</strong> D$ ${casa.preco}</div>
                            <div class="invest-modal-info" style="color: #e74c3c;">Faltam D$ ${(casa.preco - estado.saldo).toFixed(2)}</div>`,
                        '<button class="btn btn-secondary btn-md" onclick="fecharModal()">OK</button>');
                }
            }
            break;

        case 'banco':
            abrirInvestimentos();
            break;

        case 'neutro':
            mostrarModal(casa.icone, casa.nome, 'Zona Neutra',
                '<div class="invest-modal-info">Apenas relaxe.</div>',
                '<button class="btn btn-secondary btn-md" onclick="fecharModal()">OK</button>');
            break;
    }
}

function comprarAtivo(id) {
    $.post(baseUrl + "/game/api/buy", {}, function (response) {
        if (response.success) {
            fecharModal();
            syncState();

            const casa = casas.find(c => c.id === id);
            setTimeout(() => {
                mostrarModal('🎉', 'Parabéns!', 'Ativo adquirido!',
                    `<div class="invest-modal-info" style="text-align: center;">${getIconHtml(casa.icone)} ${casa.nome} agora é seu!</div>`,
                    '<button class="btn btn-primary btn-md" onclick="fecharModal()">Ótimo!</button>');
            }, 300);
        } else {
            console.error(response.error);
        }
    });
}

function avancarSemana() {
    $.post(baseUrl + "/game/api/turn", {}, function (response) {
        if (response.success) {
            estado.semana = parseInt(response.week || 1);
            estado.rendimentosPendentes = parseFloat(response.total_pending || 0);

            let resumo = parseFloat(response.new_income || 0) > 0
                ? `<div class="invest-modal-info" style="text-align: center; color: #27ae60; font-size: 20px;">+ D$ ${parseFloat(response.new_income || 0).toFixed(2)} gerados!</div>`
                : '<div class="invest-modal-info">Nova semana iniciada!</div>';

            mostrarModal('📅', 'Semana ' + estado.semana, 'Relatório Semanal', resumo, '<button class="btn btn-primary btn-md" onclick="fecharModal()">Continuar</button>');
            atualizarInterface();
            atualizarDisplayRendimentos();
        } else {
            console.error(response.error);
        }
    });
}

function coletarRendimentos() {
    console.log('🎯 Coletando rendimentos... baseUrl =', baseUrl);

    if (estado.rendimentosPendentes <= 0) {
        alert('Nada a coletar! Você precisa gerar rendimentos primeiro.');
        return;
    }

    $.post(baseUrl + "/game/api/collect", {}, function (response) {
        console.log('📨 Resposta do servidor:', response);

        if (response.success) {
            const valor = parseFloat(response.collected || 0);
            estado.saldo = parseFloat(response.new_balance || 0);
            estado.rendimentosPendentes = 0;

            atualizarInterface();
            atualizarDisplayRendimentos();
            mostrarModal('🎉', 'Coletado!', 'Dinheiro na conta!',
                `<div class="invest-modal-info" style="color: #27ae60; font-size: 24px; text-align: center;">+ D$ ${valor.toFixed(2)}</div>`,
                '<button class="btn btn-primary btn-md" onclick="fecharModal()">Ótimo!</button>');
        } else {
            console.error('❌ Erro:', response.error);
            alert('Erro ao coletar: ' + (response.error || 'Erro desconhecido'));
        }
    }).fail(function(xhr, status, error) {
        console.error('❌ Erro AJAX:', error, xhr);
        alert('Erro na requisição: ' + error);
    });
}

function atualizarDisplayRendimentos() {
    $('#rendimentos-pendentes').text('D$ ' + estado.rendimentosPendentes.toFixed(2));
    if (estado.rendimentosPendentes > 0) {
        $('#card-rendimentos').css('animation', 'invest-pulse-green 2s infinite');
    } else {
        $('#card-rendimentos').css('animation', 'none');
    }
}

// ===== INTERFACE =====

function atualizarInterface() {
    $('#saldo-display').text('D$ ' + estado.saldo.toFixed(2));
    $('#saldo-header').text('D$ ' + estado.saldo.toFixed(0));
    $('#investido-header').text('D$ ' + estado.investimentos.total.toFixed(0));
    $('#casa-display').text((parseInt(estado.posicao) + 1));
    $('#semana-atual').text(estado.semana);
    $('#semana-atual-sidebar').text(estado.semana);

    const ativosCount = Object.keys(estado.owned_assets).length;
    $('#ativos-count').text(ativosCount);
    $('#progress-ativos').css('width', Math.min((ativosCount / 12) * 100, 100) + '%');
}

function criarTabuleiro() {
    const tabuleiro = $('#tabuleiro');
    tabuleiro.empty();

    for (let i = 0; i < 36; i++) {
        const casaIndex = gridMap[i];

        if (casaIndex === -1 || casaIndex === undefined || casaIndex >= casas.length) {
            tabuleiro.append('<div class="invest-casa-vazia"></div>');
        } else {
            const casa = casas[casaIndex];
            const isAtual = parseInt(casaIndex) === parseInt(estado.posicao);
            const isDono = estado.owned_assets[casa.id];

            let classes = `invest-casa invest-tipo-${casa.tipo}`;
            if (isAtual) classes += ' invest-ativa';
            if (isDono) classes += ' invest-comprada';

            let rendInfo = '';
            if (casa.rendimentoSemanal > 0) {
                const rendValor = (casa.preco * casa.rendimentoSemanal / 100).toFixed(2);
                rendInfo = `<div class="invest-casa-rendimento">${casa.rendimentoSemanal}%</div>`;
            }

            const casaHTML = `
                <div class="${classes}" data-id="${casa.id}" onclick="cliqueCasa(${casa.id})">
                    ${rendInfo}
                    <div class="invest-casa-icone">${getIconHtml(casa.icone)}</div>
                    <div class="invest-casa-nome">${casa.nome}</div>
                    ${casa.preco > 0 ? `<div class="invest-casa-preco">D$ ${casa.preco}</div>` : ''}
                    ${isAtual ? '<div class="invest-peao-marker"><i class="fas fa-user"></i></div>' : ''}
                </div>
            `;
            tabuleiro.append(casaHTML);
        }
    }
}

function atualizarCardAtivo() {
    if (!casas[estado.posicao]) return;
    const casa = casas[estado.posicao];

    $('#card-icone').html(getIconHtml(casa.icone));
    $('#card-nome').text(casa.nome);

    const tipos = {
        'inicio': 'Ponto de Partida',
        'ativo': 'Ativo para Investir',
        'sorte': 'Evento de Sorte',
        'reves': 'Imprevisto',
        'banco': 'Banco',
        'neutro': 'Zona Segura'
    };
    $('#card-tipo').text(tipos[casa.tipo] || '');
    $('#card-preco').text(casa.preco > 0 ? 'D$ ' + casa.preco : '');

    if (casa.rendimentoSemanal > 0) {
        const rend = (casa.preco * casa.rendimentoSemanal / 100).toFixed(2);
        $('#card-rendimento').html(`<i class="fas fa-chart-line"></i> Rende ${casa.rendimentoSemanal}%/semana (D$ ${rend})`);
    } else {
        $('#card-rendimento').text('');
    }
}

function cliqueCasa(id) {
    const casa = casas.find(c => c.id === id);
    if (!casa) return;

    let info = `<div class="invest-modal-info"><strong>Tipo:</strong> ${casa.tipo}</div>`;
    if (casa.preco > 0) info += `<div class="invest-modal-info"><strong>Preço:</strong> D$ ${casa.preco}</div>`;
    if (casa.rendimentoSemanal > 0) {
        const rend = (casa.preco * casa.rendimentoSemanal / 100).toFixed(2);
        info += `<div class="invest-modal-info" style="color: #27ae60;"><strong>Rendimento:</strong> ${casa.rendimentoSemanal}%/semana (D$ ${rend})</div>`;
    }
    if (estado.owned_assets[casa.id]) info += '<div class="invest-modal-info" style="color: #27ae60;">✅ Você é o dono!</div>';

    mostrarModal(casa.icone, casa.nome, 'Informações', info, '<button class="btn btn-secondary btn-md" onclick="fecharModal()">Fechar</button>');
}

// UI Helpers Modais
function mostrarModal(icone, titulo, subtitulo, conteudo, acoes) {
    $('#modal-icone').html(getIconHtml(icone));

    $('#modal-titulo').text(titulo);
    $('#modal-subtitulo').text(subtitulo);
    $('#modal-conteudo').html(conteudo);
    $('#modal-acoes').html(acoes);
    $('#modal-overlay, #modal').fadeIn(200);
}

function fecharModal() {
    $('#modal-overlay, #modal').fadeOut(200);
}

function fecharInvestimentos() {
    $('#modal-invest-overlay, #modal-investimentos').fadeOut(200);
}

function abrirResgate() {
    console.log('💸 Abrindo modal de resgate...');

    // Atualizar valores no modal
    $('#resgate-total-investido').text('D$ ' + parseFloat(estado.investimentos.total).toFixed(2));
    $('#resgate-saldo-livre').text('D$ ' + parseFloat(estado.saldo).toFixed(2));

    // Mostrar alocação atual
    $('#resgate-rf').text('D$ ' + parseFloat(estado.investimentos.valores.rendaFixa || 0).toFixed(2));
    $('#resgate-mm').text('D$ ' + parseFloat(estado.investimentos.valores.multimercado || 0).toFixed(2));
    $('#resgate-rv').text('D$ ' + parseFloat(estado.investimentos.valores.rendaVariavel || 0).toFixed(2));
    $('#resgate-cambial').text('D$ ' + parseFloat(estado.investimentos.valores.cambial || 0).toFixed(2));

    // Limpar input
    $('#valor-resgate').val('');

    $('#modal-resgate-overlay, #modal-resgate').fadeIn(200);
}

function fecharResgate() {
    $('#modal-resgate-overlay, #modal-resgate').fadeOut(200);
}

function processarResgate() {
    const valor = parseFloat($('#valor-resgate').val());

    console.log('💸 Resgatando D$', valor);

    if (!valor || valor <= 0) {
        alert('Digite um valor válido!');
        return;
    }

    if (valor > estado.investimentos.total) {
        alert('Você não tem D$ ' + valor.toFixed(2) + ' investidos!');
        return;
    }

    $.post(baseUrl + "/game/api/withdraw", {
        amount: valor
    }, function (response) {
        console.log('📨 Resposta do resgate:', response);

        if (response.success) {
            // Atualizar estado
            estado.saldo = parseFloat(response.balance || 0);
            estado.investimentos.total = parseFloat(response.invested || 0);

            // Buscar estado atualizado para sincronizar alocação
            syncState();

            fecharResgate();

            mostrarModal('✅', 'Resgate Realizado!', 'Dinheiro em sua conta!',
                `<div class="invest-modal-info" style="color: #27ae60; font-size: 20px; text-align: center;">+ D$ ${valor.toFixed(2)}</div>`,
                '<button class="btn btn-primary btn-md" onclick="fecharModal()">Ótimo!</button>');

            atualizarInterface();
        } else {
            console.error('❌ Erro:', response.error);
            alert('Erro ao resgatar: ' + (response.error || 'Erro desconhecido'));
        }
    }).fail(function (xhr, status, error) {
        console.error('❌ Erro AJAX:', error);
        alert('Erro na requisição: ' + error);
    });
}

function abrirInvestimentos() {
    $('#modal-invest-overlay, #modal-investimentos').fadeIn(200);
    atualizarInterfaceInvestimentos();

    // Carregar valores atuais de investimento no input
    const totalInvestido = estado.investimentos.total || 0;
    $('#valor-investir').val(totalInvestido > 0 ? totalInvestido : '');

    // Calcular e exibir porcentagens atuais
    if (totalInvestido > 0) {
        const rf = estado.investimentos.valores.rendaFixa || 0;
        const mm = estado.investimentos.valores.multimercado || 0;
        const rv = estado.investimentos.valores.rendaVariavel || 0;
        const cb = estado.investimentos.valores.cambial || 0;

        const pctRF = totalInvestido > 0 ? Math.round((rf / totalInvestido) * 100) : 0;
        const pctMM = totalInvestido > 0 ? Math.round((mm / totalInvestido) * 100) : 0;
        const pctRV = totalInvestido > 0 ? Math.round((rv / totalInvestido) * 100) : 0;
        const pctCB = totalInvestido > 0 ? Math.round((cb / totalInvestido) * 100) : 0;

        // Configurar sliders com percentuais atuais
        $('#slider-renda-fixa').val(pctRF);
        $('#slider-multimercado').val(pctMM);
        $('#slider-renda-variavel').val(pctRV);
        $('#slider-cambial').val(pctCB);
    } else {
        // Se não há investimento, resetar sliders
        $('#slider-renda-fixa').val(0);
        $('#slider-multimercado').val(0);
        $('#slider-renda-variavel').val(0);
        $('#slider-cambial').val(0);
    }

    // Calcular distribuição com valores atuais
    calcularDistribuicao();
}

function abrirCarteira() {
    const ativos = estado.portfolio;

    let totalRend = 0;
    let lista = '';

    if (ativos && ativos.length > 0) {
        ativos.forEach(a => {
            const rend = parseFloat(a.rendimento || 0);
            const yieldPct = parseFloat(a.yield_pct || 0);
            const preco = parseFloat(a.price || 0);

            totalRend += rend;

            lista += `
                <div class="invest-ativo-card">
                    <div class="invest-ativo-card-icone">${getIconHtml(a.icon)}</div>
                    <div class="invest-ativo-card-info">
                        <div class="invest-ativo-card-nome">${a.name}</div>
                        <div class="invest-ativo-card-valor">Valor: D$ ${preco.toFixed(2)}</div>
                    </div>
                    <div class="invest-ativo-card-rendimento">
                        <div class="invest-ativo-card-taxa">+${yieldPct.toFixed(2)}%</div>
                        <div class="invest-ativo-card-ganho">D$ ${rend.toFixed(2)}/sem</div>
                    </div>
                    <button class="invest-ativo-card-venda" onclick="venderAtivo(${a.id}, '${a.name.replace(/'/g, "\\'")}', ${preco})" title="Vender este ativo">
                        <i class="fas fa-tag"></i> Vender
                    </button>
                </div>
            `;
        });
    } else {
        lista = '<div class="invest-modal-info" style="text-align: center;">Você ainda não possui ativos.</div>';
    }

    $('#ativos-subtitulo').text((ativos ? ativos.length : 0) + ' ativo(s) adquiridos');
    $('#ativos-lista').html(lista);
    $('#total-rend-semana').text('D$ ' + totalRend.toFixed(2));
    $('#modal-ativos-overlay, #modal-ativos').fadeIn(200);
}

function fecharAtivos() {
    $('#modal-ativos-overlay, #modal-ativos').fadeOut(200);
}

function resetarTabuleiro() {
    console.log('🔄 Regenerando tabuleiro com novos itens...');

    $.post(baseUrl + "/game/api/reset-board", {}, function (response) {
        console.log('📨 Resposta do reset:', response);

        if (response.success && response.new_board) {
            // Atualizar as casas com a nova configuração
            casas = response.new_board.map(c => ({
                id: parseInt(c.position),
                tipo: c.type,
                nome: c.name,
                icone: c.icon,
                preco: parseFloat(c.purchase_price || 0),
                rendimentoSemanal: parseFloat(c.weekly_yield_percent || 0),
                categoria: c.category || 'geral',
                dono: null
            }));

            // Recriar o tabuleiro com as novas casas
            fecharModal();
            criarTabuleiro();
            atualizarCardAtivo();

            mostrarModal('🎉', 'Tabuleiro Regenerado!', 'Novos itens disponíveis!',
                '<div class="invest-modal-info" style="color: #27ae60;">✨ Procure novas oportunidades no tabuleiro!</div>',
                '<button class="btn btn-primary btn-md" onclick="fecharModal()">Vamos lá!</button>');
        } else {
            console.error('❌ Erro ao resetar:', response.error);
            alert('Erro ao regenerar tabuleiro: ' + (response.error || 'Erro desconhecido'));
        }
    }).fail(function (xhr, status, error) {
        console.error('❌ Erro AJAX:', error);
        alert('Erro na requisição: ' + error);
    });
}

function venderAtivo(id, nome, preco) {
    console.log('🏷️ Vendendo ativo:', nome, 'ID:', id, 'Preço:', preco);

    // Confirmar venda
    if (!confirm(`Tem certeza que deseja vender ${nome} por D$ ${preco.toFixed(2)}?`)) {
        return;
    }

    $.post(baseUrl + "/game/api/sell", { asset_id: id }, function (response) {
        console.log('📨 Resposta da venda:', response);

        if (response.success) {
            // Atualizar interface
            estado.saldo = parseFloat(response.new_balance || 0);
            estado.portfolio = response.portfolio || [];

            atualizarInterface();
            abrirCarteira(); // Recarrega a lista de ativos

            mostrarModal('✅', 'Ativo Vendido!', `${nome} foi vendido com sucesso!`,
                `<div class="invest-modal-info" style="color: #27ae60; font-size: 20px; text-align: center;">+ D$ ${preco.toFixed(2)}</div>`,
                '<button class="btn btn-primary btn-md" onclick="fecharModal()">Ótimo!</button>');
        } else {
            console.error('❌ Erro na venda:', response.error);
            alert('Erro ao vender: ' + (response.error || 'Erro desconhecido'));
        }
    }).fail(function (xhr, status, error) {
        console.error('❌ Erro AJAX:', error);
        alert('Erro na requisição: ' + error);
    });
}

function abrirHistorico() {
    $.get(baseUrl + "/game/api/history", function (response) {
        let lista = '';
        if (response.success && response.history.length > 0) {
            response.history.forEach(h => {
                lista += `<div style="padding: 6px; background: #f8f9fa; border-radius: 6px; margin-bottom: 4px; font-size: 12px;">
                    <strong>${h.acao}</strong> <span style="float:right; color:#888">${h.week}ª Sem</span>
                </div>`;
            });
        } else {
            lista = '<div class="invest-modal-info">Nenhuma jogada ainda.</div>';
        }
        mostrarModal('📋', 'Histórico', 'Últimas jogadas',
            `<div style="max-height: 250px; overflow-y: auto;">${lista}</div>`,
            '<button class="btn btn-secondary btn-md" onclick="fecharModal()">Fechar</button>');
    });
}

// Investimento Logic
function investir() {
    const valor = parseInt($('#valor-investir').val()) || 0;
    if (valor <= 0) {
        alert('Digite um valor válido!');
        return;
    }

    const rf = parseInt($('#slider-renda-fixa').val()) || 0;
    const mm = parseInt($('#slider-multimercado').val()) || 0;
    const rv = parseInt($('#slider-renda-variavel').val()) || 0;
    const cb = parseInt($('#slider-cambial').val()) || 0;
    const totalAlocacao = rf + mm + rv + cb;

    // Validar alocação
    if (totalAlocacao !== 100) {
        alert('⚠️ A alocação deve somar exatamente 100%!\nAtualmente: ' + totalAlocacao + '%');
        return;
    }

    // Validar saldo
    if (valor > estado.saldo) {
        alert('❌ Saldo insuficiente! Você tem D$ ' + estado.saldo.toFixed(2));
        return;
    }

    const alloc = {
        rendaFixa: rf,
        multimercado: mm,
        rendaVariavel: rv,
        cambial: cb
    };

    $.post(baseUrl + "/game/api/invest", { amount: valor, allocation: alloc }, function (response) {
        if (response.success) {
            // Atualizar estado imediatamente com dados da resposta
            if (response.balance !== undefined) {
                estado.saldo = parseFloat(response.balance);
            }
            if (response.invested !== undefined) {
                estado.investimentos.total = parseFloat(response.invested);
            }
            if (response.allocation) {
                estado.investimentos.valores = {
                    rendaFixa: parseFloat(response.allocation.rendaFixa || 0),
                    multimercado: parseFloat(response.allocation.multimercado || 0),
                    rendaVariavel: parseFloat(response.allocation.rendaVariavel || 0),
                    cambial: parseFloat(response.allocation.cambial || 0)
                };
            }

            // Limpar input
            $('#valor-investir').val('');
            console.log('✅ Investimento realizado com sucesso!');

            // Atualizar interface imediatamente
            atualizarInterfaceInvestimentos();

            // Fechar modal de investimentos
            fecharInvestimentos();

            // Mostrar modal de sucesso
            mostrarModal('✅', 'Investimento Realizado!', 'Seus fundos foram alocados',
                `<div style="text-align: center; font-size: 16px;">
                    <div style="margin: 10px 0;">D$ ${valor.toFixed(2)} investidos</div>
                    <div style="font-size: 12px; color: #666; margin-top: 10px;">
                        RF: ${rf}% | MM: ${mm}% | RV: ${rv}% | Câmbio: ${cb}%
                    </div>
                </div>`,
                '<button class="btn btn-primary btn-md" onclick="fecharModal();">Ótimo!</button>');

            // Sincronizar estado com servidor (para garantir integridade)
            setTimeout(syncState, 300);
        } else {
            console.error('❌ Erro:', response.error);
            alert('Erro ao investir: ' + (response.error || 'Tente novamente'));
        }
    });
}

function resgatar() {
    const valor = parseInt($('#valor-investir').val()) || 0;
    if (valor <= 0) { console.error('Digite um valor válido!'); return; }

    $.post(baseUrl + "/game/api/withdraw", { amount: valor }, function (response) {
        if (response.success) {
            $('#valor-investir').val('');
            console.error('Resgate realizado com sucesso!');
            syncState();
            setTimeout(atualizarInterfaceInvestimentos, 500);
        } else {
            console.error(response.error);
        }
    });
}

function atualizarInterfaceInvestimentos() {
    const patrimonio = estado.saldo + estado.investimentos.total;
    const totalInvestido = estado.investimentos.total || 0;

    // Atualizar valores com animação
    const $investTotal = $('#invest-total');
    $investTotal.text('D$ ' + estado.investimentos.total.toFixed(2));
    $investTotal.addClass('invest-valor-atualizado');

    setTimeout(() => {
        $investTotal.removeClass('invest-valor-atualizado');
    }, 1000);

    $('#invest-saldo-livre').text('D$ ' + estado.saldo.toFixed(2));
    $('#invest-patrimonio').text('D$ ' + patrimonio.toFixed(2));

    // Atualizar valores de cada fundo
    const rf = estado.investimentos.valores.rendaFixa || 0;
    const mm = estado.investimentos.valores.multimercado || 0;
    const rv = estado.investimentos.valores.rendaVariavel || 0;
    const cb = estado.investimentos.valores.cambial || 0;

    $('#valor-renda-fixa').text('D$ ' + rf.toFixed(2));
    $('#valor-multimercado').text('D$ ' + mm.toFixed(2));
    $('#valor-renda-variavel').text('D$ ' + rv.toFixed(2));
    $('#valor-cambial').text('D$ ' + cb.toFixed(2));

    // Calcular e atualizar porcentagens das barras
    const pctRF = totalInvestido > 0 ? (rf / totalInvestido) * 100 : 0;
    const pctMM = totalInvestido > 0 ? (mm / totalInvestido) * 100 : 0;
    const pctRV = totalInvestido > 0 ? (rv / totalInvestido) * 100 : 0;
    const pctCB = totalInvestido > 0 ? (cb / totalInvestido) * 100 : 0;

    // Atualizar barras de progresso
    $('#barra-renda-fixa').css('width', pctRF + '%');
    $('#barra-multimercado').css('width', pctMM + '%');
    $('#barra-renda-variavel').css('width', pctRV + '%');
    $('#barra-cambial').css('width', pctCB + '%');

    // Atualizar percentuais dos investimentos atuais
    $('#pct-investido-renda-fixa').text(Math.round(pctRF) + '%');
    $('#pct-investido-multimercado').text(Math.round(pctMM) + '%');
    $('#pct-investido-renda-variavel').text(Math.round(pctRV) + '%');
    $('#pct-investido-cambial').text(Math.round(pctCB) + '%');
}

function validarInputInvestimento() {
    const inputElement = $('#valor-investir');
    const valor = parseFloat(inputElement.val()) || 0;
    const saldo = estado.saldo || 0;
    const erroElement = $('#erro-investimento');

    // Bloquear valores negativos
    if (valor < 0) {
        inputElement.val('0');
        erroElement.text('❌ Valores negativos não são permitidos');
        erroElement.show();
        inputElement.addClass('invest-investir-input-erro');
        return;
    }

    // Validar se o valor excede o saldo
    if (valor > saldo) {
        erroElement.html(`⚠️ Saldo insuficiente! Você possui D$ ${saldo.toFixed(2)}`);
        erroElement.show();
        inputElement.addClass('invest-investir-input-erro');
    } else {
        erroElement.hide();
        inputElement.removeClass('invest-investir-input-erro');
    }

    // Calcular distribuição
    calcularDistribuicao();
}

function calcularDistribuicao() {
    // Pegando o valor a investir do input
    const valorInvestir = parseFloat($('#valor-investir').val()) || 0;

    // Pegando os percentuais dos sliders
    const rf = parseInt($('#slider-renda-fixa').val()) || 0;
    const mm = parseInt($('#slider-multimercado').val()) || 0;
    const rv = parseInt($('#slider-renda-variavel').val()) || 0;
    const cb = parseInt($('#slider-cambial').val()) || 0;
    const total = rf + mm + rv + cb;

    // Calculando os valores em reais para cada fundo baseado no novo valor a investir
    const valorRF = (valorInvestir * rf) / 100;
    const valorMM = (valorInvestir * mm) / 100;
    const valorRV = (valorInvestir * rv) / 100;
    const valorCB = (valorInvestir * cb) / 100;

    // Atualizando os percentuais nas barras dos sliders
    $('#pct-renda-fixa').text(rf + '%');
    $('#pct-multimercado').text(mm + '%');
    $('#pct-renda-variavel').text(rv + '%');
    $('#pct-cambial').text(cb + '%');

    // Atualizando os valores de novo investimento
    $('#investindo-renda-fixa').text('D$ ' + valorRF.toFixed(2));
    $('#investindo-multimercado').text('D$ ' + valorMM.toFixed(2));
    $('#investindo-renda-variavel').text('D$ ' + valorRV.toFixed(2));
    $('#investindo-cambial').text('D$ ' + valorCB.toFixed(2));

    // Atualizando os percentuais de novo investimento
    $('#pct-novo-renda-fixa').text(rf + '%');
    $('#pct-novo-multimercado').text(mm + '%');
    $('#pct-novo-renda-variavel').text(rv + '%');
    $('#pct-novo-cambial').text(cb + '%');

    // Atualizando o total a investir
    $('#total-investir-novo').text('D$ ' + (valorInvestir > 0 ? valorInvestir.toFixed(2) : '0.00'));

    // Atualizando o saldo disponível
    const saldoDisponivel = Math.max(0, estado.saldo - valorInvestir);
    $('#saldo-disponivel-investir').text('D$ ' + estado.saldo.toFixed(2));

    // Verificando validação da alocação
    const $totalAlocado = $('#total-alocado');
    $totalAlocado.text(total + '%');

    if (total === 100) $totalAlocado.removeClass('invest-excedido').addClass('invest-ok');
    else if (total > 100) $totalAlocado.removeClass('invest-ok').addClass('invest-excedido');
    else $totalAlocado.removeClass('invest-ok invest-excedido');
}

function atualizarAlocacao() {
    const rf = parseInt($('#slider-renda-fixa').val());
    const mm = parseInt($('#slider-multimercado').val());
    const rv = parseInt($('#slider-renda-variavel').val());
    const cb = parseInt($('#slider-cambial').val());

    $('#pct-renda-fixa').text(rf + '%');
    $('#pct-multimercado').text(mm + '%');
    $('#pct-renda-variavel').text(rv + '%');
    $('#pct-cambial').text(cb + '%');

    const total = rf + mm + rv + cb;
    const $totalAlocado = $('#total-alocado');
    $totalAlocado.text(total + '%');

    if (total === 100) $totalAlocado.removeClass('invest-excedido').addClass('invest-ok');
    else if (total > 100) $totalAlocado.removeClass('invest-ok').addClass('invest-excedido');
    else $totalAlocado.removeClass('invest-ok invest-excedido');
}

// Gráficos Mock
function gerarDadosGrafico() {
    const hoje = new Date();
    for (let i = 29; i >= 0; i--) {
        const data = new Date(hoje);
        data.setDate(data.getDate() - i);
        dadosGrafico.labels.push(data.toLocaleDateString('pt-BR', { day: '2-digit', month: '2-digit' }));
    }
    criarGrafico();
}

function criarGrafico() {
    const canvas = document.getElementById('graficoInvestimentos');
    if (!canvas) return;
    const ctx = canvas.getContext('2d');
    if (grafico) grafico.destroy();
    grafico = new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Sem 1', 'Sem 2', 'Sem 3', 'Sem 4'],
            datasets: [{ label: 'Performance', data: [100, 101, 102, 104], borderColor: '#3498db' }]
        },
        options: { responsive: true, maintainAspectRatio: false }
    });
}