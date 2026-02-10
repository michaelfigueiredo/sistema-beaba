
(function () {

    $.fn.pluginAjaxLoad = function (hide = false) {

        let element = this;

        if(hide) {
            $(element).find(".ajax_load").remove();
        } else {
            let $load_html = $("<div>");
            $load_html.addClass("ajax_load");
            $load_html.html("<div class='ajax_load_box'><div class='ajax_load_box_circle'></div></div>");
            $(element).append($load_html);
        }

        return this;
        
    }

}(jQuery));

