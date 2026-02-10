// $(document).ready(function () {

//     // DataTables
//     $('#classroomReportsTable, #exportsTable').DataTable({
//         language: { url: "//cdn.datatables.net/plug-ins/1.10.25/i18n/Portuguese-Brasil.json" },
//         responsive: true,
//         pageLength: 10
//     });

//     // Captura os dados da view
//     const ctx = document.getElementById('engagementChart');
//     let labels = [];
//     let data = [];

//     try {
//         labels = JSON.parse(ctx.getAttribute('data-labels')) || [];
//         data = JSON.parse(ctx.getAttribute('data-data')) || [];
//     } catch (e) {
//         console.error("Erro ao carregar dados do gráfico:", e);
//     }

//     // Inicializa gráfico Chart.js
//     let engagementChart = new Chart(ctx.getContext('2d'), {
//         type: 'line',
//         data: {
//             labels: labels,
//             datasets: [{
//                 label: 'Horas de Engajamento',
//                 data: data,
//                 borderColor: '#28a745',
//                 backgroundColor: 'rgba(40, 167, 69, 0.3)',
//                 fill: true,
//                 tension: 0.3
//             }]
//         },
//         options: {
//             responsive: true,
//             plugins: { legend: { display: false } }
//         }
//     });

//     // Atualiza ao trocar o filtro
//     $("#filterPeriod").on("change", function () {
//         let period = $(this).val();
//         $.post("<?= url('/company/relatorios/engajamento'); ?>", { period: period }, function (response) {
//             if (response.success) {
//                 engagementChart.data.labels = response.chart.labels;
//                 engagementChart.data.datasets[0].data = response.chart.data;
//                 engagementChart.update();
//             } else {
//                 toastr.error("Erro ao carregar engajamento.");
//             }
//         }, "json");
//     });
// });
