(function () {
    $.fn.pluginAlert = function (options) {
        var element = this;
        var target = options.target ?? element;
        options.bg = options.bg ?? "#ce0000";
        options.color = options.color ?? "#fff";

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
            "height": "100%",
            "z-index": "9999",
            "top": "0",
            "left": "0",
            "background-color": "rgba(" + options.bg + ", 0.5)",
            "color": options.color,
            "padding": "16px",
            "border-radius" : "4px",
            "font-weight": "bold",
            "display": "none"
        });

        var close = $("<span>");
        close.css({
            "position": "absolute",
            "top": "16px",
            "right": "-16px",
            "cursor": "pointer",
            "font-size": "16px",
            "font-weight": "bold",
            "color": options.color
        });
        close.text("X");
        close.on("click", function () {
            alert_panel.stop().fadeOut(400, function() {
                alert_panel.remove();
                if(options.callback != undefined) options.callback();
            });
        });

        alert_panel.append(close);
        alert_panel.text(options.message);

        target.append(alert_panel);
        alert_panel.stop().fadeIn(400).delay(2000).fadeOut(400, function() {
            if(options.callback != undefined) options.callback();
        });

        return element;
    };
}(jQuery));
