$(document).ready(function () {

    // DataTable
    const table = $('#usersTable').DataTable({
        language: { url: "//cdn.datatables.net/plug-ins/1.10.25/i18n/Portuguese-Brasil.json" },
        responsive: true,
        pageLength: 10,
        order: [[0, 'desc']]
    });

    // Filtro por Perfil
    $('#filterRole').on('change', function () {
        const selectedRole = this.value;
        // Filtra na coluna 3 (índice 3 = coluna "Perfil")
        table.column(3).search(selectedRole).draw();
    });

    /**
     * Retorna o valor atual do select de perfil, normalizado.
     * Se nada estiver selecionado, retorna o valor da primeira opção.
     */
    function getCurrentRole() {
        let role = ($("#role").val() || "").toString().trim();
        if (!role) {
            // garante leitura da primeira opção quando o usuário ainda não interagiu
            role = ($("#role option").first().val() || "").toString().trim();
        }
        return role.toLowerCase();
    }

    /**
     * Regra de obrigatoriedade da escola:
     * - Somente para "gestor_escola" ou "responsavel".
     * - Se a primeira opção (estado inicial) for "admin", NÃO exige.
     */
    function isSchoolRequired() {
        const role = getCurrentRole();
        if (!role) return false;

        const firstRole = ($("#role option").first().val() || "").toString().trim().toLowerCase();
        const isOnFirstOption = $("#role").prop("selectedIndex") === 0;
        if (isOnFirstOption && firstRole === "admin") {
            return false;
        }

        return role === "gestor_escola" || role === "responsavel";
    }

    /**
     * Aplica/Remove atributo required no select da escola conforme a regra.
     */
    function applySchoolRequired() {
        if (isSchoolRequired()) {
            $("#school_id").attr("required", true);
        } else {
            $("#school_id").removeAttr("required");
        }
    }

    /**
     * Verifica se o perfil atual é "responsável"
     */
    function isGuardianRole() {
        const role = getCurrentRole();
        return role === "responsavel";
    }

    /**
     * Mostra ou oculta os campos do aluno baseado no perfil selecionado
     */
    function toggleStudentFields() {
        if (isGuardianRole()) {
            $("#studentFields").slideDown();
            // Torna campos obrigatórios
            $("#student_name").attr("required", true);
            $("#student_classroom_id").attr("required", true);
        } else {
            $("#studentFields").slideUp();
            // Remove obrigatoriedade
            $("#student_name").removeAttr("required");
            $("#student_classroom_id").removeAttr("required");
            // Limpa valores
            clearStudentFields();
        }
    }

    /**
     * Limpa os campos do aluno
     */
    function clearStudentFields() {
        $("#student_name").val("");
        $("#student_classroom_id").val("").html('<option value="">-- Selecione a série --</option>');
    }

    /**
     * Carrega turmas de uma escola específica
     */
    function loadClassroomsBySchool(schoolId, selectedClassroomId = null) {
        if (!schoolId) {
            $("#student_classroom_id").html('<option value="">-- Primeiro selecione uma escola --</option>');
            return;
        }

        // Mostra loading
        $("#student_classroom_id").html('<option value="">Carregando turmas...</option>').prop('disabled', true);

        $.post(`${baseUrl}/admin/usuarios/turmas`, { school_id: schoolId }, function (response) {
            let options = '<option value="">-- Selecione a série --</option>';

            if (response.success && response.classrooms && response.classrooms.length > 0) {
                response.classrooms.forEach(function(classroom) {
                    const selected = selectedClassroomId && classroom.id == selectedClassroomId ? 'selected' : '';
                    options += `<option value="${classroom.id}" ${selected}>${classroom.name}</option>`;
                });
            } else {
                options = '<option value="">-- Nenhuma turma cadastrada nesta escola --</option>';
            }

            $("#student_classroom_id").html(options).prop('disabled', false);
        }, "json").fail(function() {
            $("#student_classroom_id").html('<option value="">-- Erro ao carregar turmas --</option>').prop('disabled', false);
            toastr.error("Falha ao carregar turmas da escola.");
        });
    }

    /**
     * Verifica se um campo existe no payload serializado.
     */
    function payloadHas(payload, name) {
        return payload.some(function (p) { return p.name === name; });
    }

    // Novo usuário: zera formulário e limpa seleção de escola
    $("#btnAddUser").on("click", function () {
        $("#userForm")[0].reset();
        $("#userForm").data("action", "create");
        $("#user_id").val("");

        // limpa seleção
        $("#school_id").val("").trigger("change");

        // Limpa campos do aluno
        clearStudentFields();

        // ao abrir o modal, aplica a regra considerando a PRIMEIRA opção de #role
        applySchoolRequired();
        toggleStudentFields();

        $("#userModal .modal-title").text("Novo Usuário");
        $("#userModal").modal("show");
    });

    // Carregar usuário para edição
    $(document).on("click", ".edit-user", function () {
        let userId = $(this).data("id");
        $("#userForm").data("action", "update");

        $.post(`${baseUrl}/admin/usuarios/${userId}/carregar`, function (response) {
            if (response.success) {
                $("#user_id").val(response.user.id);
                $("#name").val(response.user.name);
                $("#email").val(response.user.email);
                $("#role").val(response.user.role);
                $("#password").val("");

                // Preenche a escola única (school_id é inteiro ou null)
                const currentSchoolId = response.user?.school_id ? String(response.user.school_id) : "";
                $("#school_id").val(currentSchoolId).trigger("change");

                // Limpa campos do aluno primeiro
                clearStudentFields();

                // Se for responsável e tiver dados do aluno, carrega turmas e preenche os campos
                if (response.user.student) {
                    $("#student_name").val(response.user.student.name || "");

                    // Carrega turmas da escola e depois seleciona a turma do aluno
                    if (currentSchoolId) {
                        loadClassroomsBySchool(currentSchoolId, response.user.student.classroom_id);
                    }
                }

                // aplica a regra conforme o perfil carregado
                applySchoolRequired();
                toggleStudentFields();

                $("#userModal .modal-title").html(`Editar Usuário | Última atualização: ${response.user.updated_at}`);
                $("#userModal").modal("show");
            } else {
                toastr.error(response.message || "Falha ao carregar usuário.");
            }
        }, "json");
    });

    // Salvar usuário (create/update)
    $("#userForm").on("submit", function (e) {
        e.preventDefault();

        const chosenSchool = $("#school_id").val() || "";

        // Validação condicional: obrigatório apenas para gestor_escola ou responsavel
        if (isSchoolRequired() && (!chosenSchool || chosenSchool.length === 0)) {
            toastr.warning("Selecione uma escola para este perfil.");
            return;
        }

        let urlAction = `${baseUrl}/admin/usuarios/criar`;
        if ($(this).data("action") === "update") {
            urlAction = `${baseUrl}/admin/usuarios/${$("#user_id").val()}/editar`;
        }

        const payload = $(this).serializeArray();

        // Garante inclusão explícita do school_id (campo singular)
        if (chosenSchool && !payloadHas(payload, "school_id")) {
            payload.push({ name: "school_id", value: chosenSchool });
        }

        $.post(urlAction, payload, function (response) {
            if (response.success) {
                toastr.success(response.message || "Usuário salvo com sucesso!");
                $("#userModal").modal("hide");
                setTimeout(() => location.reload(), 800);
            } else {
                toastr.error(response.message || "Erro ao salvar usuário.");
            }
        }, "json");
    });

    // Excluir usuário
    $(document).on("click", ".delete-user", function () {
        let userId = $(this).data("id");
        let userEmail = $(this).data("email");

        toastr.warning(
            'Deseja realmente excluir o usuário <b>' + userEmail + '</b>? <br><br>' +
            '<button type="button" class="btn btn-danger btn-sm confirm-delete-users" data-id="'+userId+'">Sim, excluir</button> ' +
            '<button type="button" class="btn btn-secondary btn-sm cancel-delete-users">Cancelar</button>',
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
    $(document).on("click", ".cancel-delete-users", function () {
        $("#toast-container .toast").last().remove();
        toastr.info("Exclusão cancelada.");

        setTimeout(() => {
            $("#toast-container .toast").last().fadeOut("slow", function(){
                $(this).remove();
            });
        }, 2000);
    });

    // Confirmar exclusão
    $(document).on("click", ".confirm-delete-users", function () {
        let userId = $(this).data("id");

        $.post(`${baseUrl}/admin/usuarios/${userId}/deletar`, { id: userId }, function (response) {
            toastr.clear($("#toast-container .toast").last());
            if (response.success) {
                toastr.success(response.message || "Usuário excluído!");
                setTimeout(() => location.reload(), 800);
            } else {
                toastr.error(response.message || "Erro ao excluir usuário.");
            }
        }, "json");
    });

    // Gera senha
    $(document).on("click", "#generatePassword", function () {
        $.post(baseUrl + "/admin/usuarios/password", function (response) {
            if (response.password) {
                $("#password").val(response.password);
            } else {
                toastr.error(response.message || "Erro ao criar senha.");
            }
        }, "json");
    });

    // Atualiza obrigatoriedade ao trocar o perfil
    $(document).on("change", "#role", function () {
        applySchoolRequired();
        toggleStudentFields();
    });

    // Quando mudar a escola, recarrega as turmas (somente se perfil = responsável)
    $(document).on("change", "#school_id", function () {
        const schoolId = $(this).val();

        // Só recarrega turmas se o perfil atual for responsável
        if (isGuardianRole() && schoolId) {
            loadClassroomsBySchool(schoolId);
        } else {
            // Limpa o select de turmas se não for responsável ou não tiver escola
            $("#student_classroom_id").html('<option value="">-- Primeiro selecione uma escola --</option>');
        }
    });

    // Ajuste inicial (caso a tela já abra com o modal visível via server-side)
    applySchoolRequired();
    toggleStudentFields();
});
