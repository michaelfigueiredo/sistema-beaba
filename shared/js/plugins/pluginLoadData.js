
(function () {
    $.fn.pluginLoadData = function (options) {
        let element = this;
        let _options = {
            "action": "",
            "load": true,
            "type": "GET",
            "target": element,
            "type_return": "input", // input, select, array
            "callback": function (data) {
                console.warn("Callback not implemented");
            }
        }

        $.extend(_options, options);

        if(_options.action == "") {
            new Error("Action not implemented");
            return this;
        }

        if(_options.load) {
            $(_options.load_target).pluginLoad();
        }

        $.ajax({
            url: _options.action,
            type: _options.type,
            dataType: "json",
            success: function (data) {

                if(_options.type_return == "input") {

                }

                if(_options.type_return == "select") {
                    $.each(data, function(key, value) {
                        _options.target.append("<option value='" + key + "'>" + value + "</option>");
                    });
                }

                if(_options.type_return == "object") {
                    $.each(data, function(key, object) {
                        _options.target.append("<option value='" + object.id + "'>" + object.name + "</option>");
                    });
                }

                if(_options.type_return == "array") {
                    _options.callback(data);
                }

                if(_options.load) {
                    $(_options.load_target).pluginLoad(false);
                }
            }
        });

        return this;

    };
}(jQuery));
