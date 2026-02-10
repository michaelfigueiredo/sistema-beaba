
(function ($) {

    $.fn.pluginModalImage = function (options) {

        let element = this;

        let _options = {
            "title": "Modal title",
            "body": {
                "file": "",
                "content": "<p>Modal body content</p>" // text | html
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
                    </div>\
                </div>\
            </div>\
        ";

        $(element).append($modal_html);

        // Eventos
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