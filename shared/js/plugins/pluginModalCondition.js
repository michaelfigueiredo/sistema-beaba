
(function ($) {

    $.fn.pluginModalCondition = function (options) {

        let element = this;

        _options = {
            "title": "Modal title",
            "footer": {
                "save_text": "Salvar",
                "on_save": function (event) {
                    console.log("on_save");
                },
                "cancel_text": "Cancelar",
                "on_cancel": function (event) {
                    console.log("on_cancel");
                }
            }
        }

        $.extend(_options, options);

        const $modal_html = "\
            <div class='modal fade' tabindex='-1' role='dialog'>\
                <div class='modal-dialog' role='document'>\
                    <div class='modal-content'>\
                        <div class='modal-header'>\
                            <h5 class='modal-title'>" + _options.title + "</h5>\
                            <button type='button' class='close' data-dismiss='modal' aria-label='Close'>\
                                <span aria-hidden='true'>&times;</span>\
                            </button>\
                        </div>\
                        <div class='modal-footer'>\
                            <button type='button' class='btn btn-danger save_text'>" + _options.footer.save_text + "</button>\
                            <button type='button' class='btn btn-secondary cancel_text' data-dismiss='modal'>" + _options.footer.cancel_text + "</button>\
                        </div>\
                    </div>\
                </div>\
            </div>\
        ";

        $(element).append($modal_html);

        $(".modal").modal("show");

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
        }


        $(".modal").on("hidden.bs.modal", function () {
            $(element).find(".modal-backdrop").remove();
            $(".modal").remove();
        });

        $(".modal").on("hide.bs.modal", function () {
            $(element).find(".modal-backdrop").remove();
            $(".modal").remove();
        });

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