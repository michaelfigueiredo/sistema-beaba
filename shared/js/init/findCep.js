$(function () {
    /**
     * FIND CEP
     */

    $(".find_cep").on("focusout", function (event) {
        var load = $(".ajax_load");
        var message_load = $(".message_load");
        var cep = $(this).val();
        cep = cep.replace(/[^0-9]/g, '');

        if (cep.length != 8) {
            message_load.css("display", "block");
            message_load.html("<div class='alert alert-warning'>O CEP parece inválido</div>").fadeIn(100).effect("bounce", 300);
            message_load.delay(5000).fadeOut(300);
            return;
        }

        load.fadeIn(200).css("display", "flex");
        $.get(("https://viacep.com.br/ws/" + cep + "/json"), function (data) {
            $(".street").val(data.logradouro);
            $(".district").val(data.bairro);
            $(".city").val(data.localidade);
            $(".state").val(data.uf);
            $(".number").val("");
            $(".complement").val("");
            $(".country").val("Brasil");

            load.fadeOut();
        });
    });
})