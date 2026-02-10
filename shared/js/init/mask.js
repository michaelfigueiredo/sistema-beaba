
$(function () {

    /*
     * jQuery MASK
     */
    $(".mask-money").mask('000.000.000.000.000,00', { reverse: true, placeholder: "0,00" });
    $(".mask-date").mask('00/00/0000', { reverse: true });
    $(".mask-month").mask('00/0000', { reverse: true });
    $(".mask-doc").mask('000.000.000-00', { reverse: true });
    $(".mask-card").mask('0000  0000  0000  0000', { reverse: true });
    $(".mask-phone").mask('00 0000-0000', { reverse: true });
    $(".mask-cel").mask('00 00000-0000', { reverse: true });
    $(".mask-cep").mask('00000-000', { reverse: true });
    $(".mask-cpf").mask('000.000.000-00', { reverse: true });
    $(".mask-cnpj").mask('00.000.000/0000-00', { reverse: true });
    $(".mask-cvv").mask('000', { reverse: true });
});



