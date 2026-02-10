
(function ($) {

    $.fn.pluginSubmitForm = function (options) {

        element = this;
        let _options = {
            "action": element.attr("action"),
            "method": element.attr("method") ?? "POST",
            "data": element.serializeArray(),
            "load": true,
            "load_target": "body",
            "reset": false,
            "upload": false,
            "content_type": "application/x-www-form-urlencoded",
            "process_data": true,
            "data_type": "json",
            "callback": function (event) {
                // console.log("callback");
            }
        };

        $.extend(_options, options);

        if(_options.upload) {
            _options.data = new FormData(element[0]);
            _options.process_data = false;
            _options.content_type = false;
        }

        $.ajax({
            type: _options.method,
            url: _options.action,
            data: _options.data,
            processData: _options.process_data,
            contentType: _options.content_type,
            beforeSend: function () {
                // if(_options.load) {
                //     $(_options.load_target).pluginLoad();
                // }
            },
            uploadProgress: function (event, position, total, completed) {
                // var loaded = completed;
                // var load_title = $(".ajax_load_box_title");
                // load_title.text("Enviando (" + loaded + "%)");

                // form.find("input[type='file']").val(null);
                // if (completed >= 100) {
                //     load_title.text("Aguarde, carregando...");
                // }
            },
            success: function (response) {
                response = JSON.parse(response);

                 //redirect
                 if (response.redirect) {
                    window.location.href = response.redirect;
                    return;
                }

                //reload
                if (response.reload) {
                    window.location.reload();
                    return;
                }

                options.callback(response);

                // if(_options.load) {
                //     $(_options.load_target).pluginLoad(false);
                // }
            },
            complete: function () {
                if (_options.reset) {
                    element[0].reset();
                }
            },
        });
        
        return this;
        
    }

})(jQuery);
