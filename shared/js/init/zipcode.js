$("#zip_code").on("focusout", function (event) {
    console.log("focusout");
    var cep = $(this).val();
    cep = cep.replace(/[^0-9]/g, '');

    if (cep.length != 8) {
        return;
    }

    $.get(("https://viacep.com.br/ws/" + cep + "/json"), function (data) {
        $("#street").val(data.logradouro);
        $("#district").val(data.bairro);
        $("#city").val(data.localidade);
        $("#state").val(data.uf);
        $("#number").val("");
        $("#complement").val("");
        $("#country").val("Brasil");
    });
});