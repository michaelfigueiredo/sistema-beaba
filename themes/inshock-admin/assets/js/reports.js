$(document).ready(function () {
    // DataTable para Ranking
    $('#rankingTable').DataTable({
        language: { url: "//cdn.datatables.net/plug-ins/1.10.25/i18n/Portuguese-Brasil.json" },
        responsive: true,
        pageLength: 5,
        order: [[2, 'desc']]
    });

    // Gráfico de Engajamento Geral
    if (window.reportsData) {
        let ctx = document.getElementById('engagementChart').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: window.reportsData.engagement_labels,
                datasets: [{
                    label: 'Minutos de Engajamento',
                    data: window.reportsData.engagement_data,
                    borderColor: '#1E2040',
                    backgroundColor: 'rgba(30,32,64,0.2)',
                    tension: 0.3,
                    fill: true,
                    borderWidth: 2,
                    pointRadius: 3
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { position: 'bottom' } },
                scales: {
                    x: { title: { display: true, text: 'Período' }},
                    y: { beginAtZero: true, title: { display: true, text: 'Minutos' }}
                }
            }
        });
    }
});
