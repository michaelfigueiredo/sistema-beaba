
(function ($) {

    $.fn.pluginModalForm = function (options) {

        let element = this;

        let _footer = {
            "save_text": "Salvar",
            "on_save": function (event) {
                console.log("on_save");
            },
            "cancel_text": "Cancelar",
            "on_cancel": function (event) {
                console.log("on_cancel");
            }
        };

        let _options = {
            "title": "Modal title",
            "body": {
                "file": "",
                "content": "<p>Modal body content</p>" // text | html
            },
            "footer": _footer,
            "callback": function (event) {
                console.log("callback");
            }
        }

        $.extend(_options, options);

        const $modal_html = "\
            <div class='modal fade' tabindex='-1' role='dialog'>\
                <div class='modal-dialog modal-dialog-centered modal-lg' role='document'>\
                    <div class='modal-content'>\
                        <div class='modal-header'>\
                            <h5 class='modal-title'>" + options.title + "</h5>\
                            <button type='button' class='close' aria-label='Close'>\
                                <span aria-hidden='true'>&times;</span>\
                            </button>\
                        </div>\
                        <div class='modal-body'>\
                            " + options.body.content + "\
                        </div>\
                        <div class='modal-footer'>\
                            <button type='button' class='btn btn-primary save_text'>Salvar</button>\
                            <button type='button' class='btn btn-secondary cancel_text'>Cancelar</button>\
                        </div>\
                    </div>\
                </div>\
            </div>\
        ";

        $(element).append($modal_html);

        if(options.footer) {
            $(".modal-footer").show();

            if(options.footer.save_text) {
                $(".modal-footer").find(".save_text").text(options.footer.save_text);
            } else {
                $(".modal-footer").find(".save_text").hide();
            }

            if(options.footer.cancel_text) {
                $(".modal-footer").find(".cancel_text").text(options.footer.cancel_text);
            } else {
                $(".modal-footer").find(".cancel_text").hide();
            }

            // Eventos
            if(options.footer.on_save) {
                $(".modal-footer").find(".save_text").on("click", function () {
                    options.footer.on_save();
                });
            }
            
            if(options.footer.on_cancel) {
                $(".modal-footer").find(".cancel_text").removeAttr("data-dismiss");
                $(".modal-footer").find(".cancel_text").on("click", function () {
                    options.footer.on_cancel();
                });
            } else {
                $(".modal-footer").find(".cancel_text").attr("data-dismiss", "modal");
            }

        } else {
            $(".modal-footer").hide();
        }

        // Condições
        if(options.body.file) {
            $(".modal-body").load(options.body.file, function (response, status, jqXHR) {
                options.callback();
            });
        }

        // Eventos
        $(".modal").find(".close").on("click", function () {
            $(".modal").modal("hide");
        });

        $(".modal").on("hidden.bs.modal", function () {
            $(element).find(".modal-backdrop").remove();
            $(".modal").remove();
        });

        $(".modal").on("hide.bs.modal", function () {
            $(element).find(".modal-backdrop").remove();
            $(".modal").remove();
        });

        // Ações
        $(".modal").modal("show");

        return this;
        
    }

})(jQuery);



/*
<div class='modal' tabindex='-1' role='dialog'>
  <div class='modal-dialog' role='document'>
    <div class='modal-content'>
      <div class='modal-header'>
        <h5 class='modal-title'>Modal title</h5>
        <button type='button' class='close' data-dismiss='modal' aria-label='Close'>
          <span aria-hidden='true'>&times;</span>
        </button>
      </div>
      <div class='modal-body'>
        <p>Modal body text goes here.</p>
      </div>
      <div class='modal-footer'>
        <button type='button' class='btn btn-primary'>Save changes</button>
        <button type='button' class='btn btn-secondary' data-dismiss='modal'>Close</button>
      </div>
    </div>
  </div>
</div>
*/