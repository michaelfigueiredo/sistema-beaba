
(function () {
    $.fn.pluginInputMessageError = function (options) {

        let _options = {
            message: "Preencha o campo corretamente"
        };
        $.extend(_options, options); 

        element = this;
        element.addClass("border-danger");
        element.on("focusout", function() {
            $(this).removeClass("border-danger");
        });

        element.pluginAlertForm({
            "message": _options.message
        });
};
    
}(jQuery));
