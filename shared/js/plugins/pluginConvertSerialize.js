
(function ($) {

    $.fn.pluginConvertSerialize = function () {
        let element = this;
        let _element = {};

        if(element.length > 1) {
            $(element).each(function(index, item) {
                if(item != undefined) {
                    _element[item.name] = item.value;
                }
            })
        }

        return _element;
    }

})(jQuery);

