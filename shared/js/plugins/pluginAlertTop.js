(function () {
    $.fn.pluginAlertTop = function (options) {
        var element = this;

        var alert_panel = $("<div>");
        alert_panel.on("click", function () {
            alert_panel.stop().fadeOut(400, function() {
                if(options.callback != undefined) options.callback();
                alert_panel.remove();
            });
        });

        alert_panel.css({
            "position": "absolute",
            "width": "100%",
            "height": "60px",
            "z-index": "9999999",
            "top": "0",
            "left": "0",
            "display": "none"
        });

        alert_panel.html(options.message);

        element.append(alert_panel);
        alert_panel.stop().fadeIn(400).delay(5000).fadeOut(400, function() {
            if(options.callback != undefined) options.callback();
        });

        return element;
    };
}(jQuery));
