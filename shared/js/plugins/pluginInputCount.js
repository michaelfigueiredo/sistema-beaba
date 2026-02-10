
(function () {
    $.fn.pluginInputCount = function (options) {
        var element = this;
        var message_panel = "O campo deve ser preenchido";
        var message_max = "Máximo de caracteres ultrapassado";
        element.is_valid = false;
        element.message  = options.message_panel ?? message_panel;

        // max value
        element._max = element.attr("data-max");
        if(element._max == undefined){
            element._max = options.max;
        }

        if(element._max == undefined) {
            element._max = 100;
        }

        // color
        element._color = element.attr("data-color");
        if(element._color == undefined){
            element._color = options.color;
        }

        if(element._color == undefined) {
            element._color = "black";
        }

        // panel
        let _panel = $("<p>");
        _panel.text(element.val().length + "/" + element._max);
        _panel.css({
            "font-size": "12px",
            "font-weight": "bold"
        });
        element.after(_panel);

        element.on("keyup focusout", function (event) {
           
            if(element.val().length > element._max) {
                element.css({
                    "color": "red"
                });

                _panel.css({
                    "color": "red"
                });

                element.is_valid = false;
                element.message  = options.message_max ?? message_max;
            } else {
                
                element.css({
                    "color": element._color
                });

                _panel.css({
                    "color": element._color
                });

                if(element.val().length == 0) {
                    element.is_valid = false;
                    element.message  = options.message ?? message_panel;
                } else {
                    element.is_valid = true;
                }
            }

            _panel.text(element.val().length + "/" + element._max);
        });

        return element;
    };
}(jQuery));