(function () {
    $.fn.pluginTag = function (options) {
        var element = this;
        
        let tag = $("<div>");
        tag.addClass("structuredSnippetsPanel_Tag");
        tag.css({
            "display": "none"
        });
        
        let tag_content = $("<div>");
        tag_content.addClass("d-flex align-items-center");
        tag_content.text(options.value);
        
        let tag_input = $("<input>");
        tag_input.attr("type", "hidden");
        tag_input.attr("name", "tags[]");
        tag_input.attr("value", options.value);

        let tag_i = $("<i>");
        tag_i.addClass("material-icons ml-2");
        tag_i.css({
            "cursor": "pointer"
        })
        tag_i.text("close");
        tag_i.on("click", function (event) {
            event.preventDefault();
            tag.fadeOut(400, function () {
                tag.remove();
            });
        })
        
        tag_content.append(tag_input);
        tag_content.append(tag_i);
        tag.append(tag_content);

        element.append(tag);

        tag.fadeIn(400);
        options.callback();

        return element;
    };
}(jQuery));


/**
<div class="structuredSnippetsPanel_Tag">
    <div class="d-flex align-items-center">
        <input type="hidden" name="tags[]" value="teste">
        teste <i class="material-icons ml-2">close</i>
    </div>
</div>
 */