/**
 * Progress Page - Chart.js Initialization
 * Responsável pela visualização do gráfico de evolução de progresso
 */

$(document).ready(function() {
    // Verificar se dados do gráfico foram passados
    if (typeof window.progressChartData === 'undefined') {
        console.error('Dados do gráfico não encontrados');
        return;
    }

    const chartData = window.progressChartData;

    // Verificar se Chart.js está disponível
    if (typeof Chart === 'undefined') {
        console.error('Chart.js não foi carregado corretamente');
        return;
    }

    // Obter canvas
    const chartCanvas = document.getElementById('progressChart');
    if (!chartCanvas) {
        console.error('Canvas do gráfico não encontrado');
        return;
    }

    // Configurar contexto do canvas
    const ctx = chartCanvas.getContext('2d');

    // Criar gráfico de linha
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: chartData.labels,
            datasets: [
                {
                    label: 'Aulas Completadas',
                    data: chartData.lessons,
                    borderColor: '#F26522',
                    backgroundColor: 'rgba(242, 101, 34, 0.1)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.4,
                    pointRadius: 4,
                    pointBackgroundColor: '#F26522',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointHoverRadius: 6,
                    pointHoverBackgroundColor: '#F26522'
                },
                {
                    label: 'Testes Aprovados',
                    data: chartData.tests,
                    borderColor: '#0096B4',
                    backgroundColor: 'rgba(0, 150, 180, 0.1)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.4,
                    pointRadius: 4,
                    pointBackgroundColor: '#0096B4',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointHoverRadius: 6,
                    pointHoverBackgroundColor: '#0096B4'
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: {
                mode: 'index',
                intersect: false
            },
            plugins: {
                legend: {
                    display: true,
                    position: 'top',
                    labels: {
                        font: {
                            size: 14,
                            weight: 'bold'
                        },
                        padding: 15,
                        usePointStyle: true,
                        boxHeight: 6,
                        color: getComputedStyle(document.documentElement).getPropertyValue('--text-primary').trim() || '#1F2937'
                    }
                },
                tooltip: {
                    enabled: true,
                    backgroundColor: 'rgba(31, 41, 55, 0.8)',
                    titleColor: '#fff',
                    bodyColor: '#fff',
                    borderColor: 'rgba(255, 255, 255, 0.2)',
                    borderWidth: 1,
                    padding: 12,
                    displayColors: true,
                    callbacks: {
                        label: function(context) {
                            let label = context.dataset.label || '';
                            if (label) {
                                label += ': ';
                            }
                            if (context.parsed.y !== null) {
                                label += Math.round(context.parsed.y);
                            }
                            return label;
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1,
                        font: {
                            size: 12
                        },
                        color: getComputedStyle(document.documentElement).getPropertyValue('--text-secondary').trim() || '#6B7280'
                    },
                    grid: {
                        color: 'rgba(107, 114, 128, 0.1)',
                        drawBorder: false
                    }
                },
                x: {
                    ticks: {
                        font: {
                            size: 12
                        },
                        color: getComputedStyle(document.documentElement).getPropertyValue('--text-secondary').trim() || '#6B7280'
                    },
                    grid: {
                        display: false,
                        drawBorder: false
                    }
                }
            }
        }
    });

    // Log para debug
    console.log('Gráfico de progresso inicializado com sucesso');
});
