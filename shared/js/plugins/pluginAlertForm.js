
(function ($) {

    $.fn.pluginAlertForm = function (options) {

        let element = this;
        element.parent().find("[data-alert]").remove();

        _options = {
            "message": "Preencha o campo corretamente."
        }

        $.extend(_options, options);

        const _alert_element = $("<p>");
        _alert_element.text(_options.message);
        _alert_element.css("position", "relative");
        _alert_element.css("top", ".5em");
        _alert_element.attr("data-alert", "true");
        _alert_element.addClass("text-small text-danger font-weight-bold");
        element.after(_alert_element);

        _alert_element.hide().slideDown(400).delay(3000).slideUp(400, function () {
            _alert_element.remove();
        });
        
        return this;
        
    }

})(jQuery);

