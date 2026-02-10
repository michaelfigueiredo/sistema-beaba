$(document).ready(function () {
    // DataTable
    $('#iaCreditsTable').DataTable({
        language: { url: "//cdn.datatables.net/plug-ins/1.10.25/i18n/Portuguese-Brasil.json" },
        responsive: true,
        pageLength: 10,
        order: [[0, 'desc']]
    });

    // Abrir modal
    $("#btnGrantCredits").on("click", function () {
        $("#iaCreditsForm")[0].reset();
        $("#iaCreditsModal").modal("show");
    });

    // Conceder créditos
    $("#iaCreditsForm").on("submit", function (e) {
        e.preventDefault();
        $.post("<?= url('/company/ia-creditos/conceder'); ?>", $(this).serialize(), function (response) {
            if (response.success) {
                toastr.success("Créditos concedidos com sucesso!");
                $("#iaCreditsModal").modal("hide");
                setTimeout(() => location.reload(), 800);
            } else {
                toastr.error(response.message || "Erro ao conceder créditos.");
            }
        }, "json");
    });
});
