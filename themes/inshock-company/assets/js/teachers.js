$(document).ready(function () {

    // DataTable
    $('#teachersTable').DataTable({
        language: { url: "//cdn.datatables.net/plug-ins/1.13.4/i18n/pt-BR.json" },
        responsive: true,
        pageLength: 25,
        order: [[0, 'desc']]
    });

    // Adicionar novo professor
    $("#btnAddTeacher").on("click", function () {
        $("#teacherForm")[0].reset();
        $("#teacherForm").data("action", "create");
        $("#teacher_id").val("");
        $("#teacher_updated_at").text("");
        $("#passwordFieldGroup").show();

        // Gera senha automaticamente ao criar
        generatePassword();

        $("#teacherModal .modal-title").text("Novo Professor");
        $("#teacherModal").modal("show");
    });

    // Gerar senha
    $("#generatePassword").on("click", function () {
        generatePassword();
    });

    function generatePassword() {
        $.post(baseUrl + "/painel/professores/password", function (response) {
            console.log(response);
            if (response.password) {
                $("#teacher_password").val(response.password);
            } else {
                toastr.error(response.message || "Erro ao criar senha.");
            }
        }, "json");
    }

    // Carregar professor para edição
    $(document).on("click", ".edit-teacher", function () {
        let teacherId = $(this).data("id");
        $("#teacherForm").data("action", "update");

        $.post(`${baseUrl}/painel/professores/carregar`, { id: teacherId }, function (response) {
            if (response.success) {
                $("#teacher_id").val(response.teacher.id);
                $("#teacher_name").val(response.teacher.name);
                $("#teacher_email").val(response.teacher.email);
                $("#teacher_phone").val(response.teacher.phone || "");
                $("#teacher_specialization").val(response.teacher.specialization || "");
                $("#teacher_bio").val(response.teacher.bio || "");
                $("#teacher_password").val("");
                $("#passwordFieldGroup").hide();

                $("#teacher_updated_at").text("Última atualização: " + response.teacher.updated_at);
                $("#teacherModal .modal-title").text("Editar Professor");
                $("#teacherModal").modal("show");
            } else {
                toastr.error(response.message || "Falha ao carregar professor.");
            }
        }, "json");
    });

    // Salvar professor (create/update)
    $("#teacherForm").on("submit", function (e) {
        e.preventDefault();

        let urlAction = `${baseUrl}/painel/professores/criar`;
        if ($(this).data("action") === "update") {
            urlAction = `${baseUrl}/painel/professores/editar/${$("#teacher_id").val()}`;
        }

        $.post(urlAction, $(this).serialize(), function (response) {
            if (response.success) {
                toastr.success(response.message || "Professor salvo com sucesso!");
                $("#teacherModal").modal("hide");
                setTimeout(() => location.reload(), 800);
            } else {
                toastr.error(response.message || "Erro ao salvar professor.");
            }
        }, "json");
    });

    // Excluir professor
    $(document).on("click", ".delete-teacher", function () {
        let teacherId = $(this).data("id");
        let teacherName = $(this).data("name");

        toastr.warning(
            'Deseja realmente excluir o professor <b>' + teacherName + '</b>? <br><br>' +
            '<button type="button" class="btn btn-danger btn-sm confirm-delete-teacher" data-id="'+teacherId+'">Sim, excluir</button> ' +
            '<button type="button" class="btn btn-secondary btn-sm cancel-delete-teacher">Cancelar</button>',
            'Confirmação',
            {
                timeOut: 0,
                extendedTimeOut: 0,
                closeButton: true,
                tapToDismiss: false
            }
        );
    });

    // Cancelar exclusão
    $(document).on("click", ".cancel-delete-teacher", function () {
        $("#toast-container .toast").last().remove();
        toastr.info("Exclusão cancelada.");

        setTimeout(() => {
            $("#toast-container .toast").last().fadeOut("slow", function(){
                $(this).remove();
            });
        }, 2000);
    });

    // Confirmar exclusão
    $(document).on("click", ".confirm-delete-teacher", function () {
        let teacherId = $(this).data("id");

        $.post(`${baseUrl}/painel/professores/excluir`, { id: teacherId }, function (response) {
            toastr.clear($("#toast-container .toast").last());
            if (response.success) {
                toastr.success(response.message || "Professor excluído!");
                setTimeout(() => location.reload(), 800);
            } else {
                toastr.error(response.message || "Erro ao excluir professor.");
            }
        }, "json");
    });
});