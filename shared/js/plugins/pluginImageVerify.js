
(function () {

    $.fn.pluginImageVerify = function (options) {

        let element = this;
        let max_size = options.size * 1024;
        let files = options.files;

        if(files.length == 0) {
            options.callback({
                message: "Nenhum arquivo selecionado"
            });

            return false;
        }

        $(files).each(function (index, file) {
            if(!options.accept.includes(file.type)) {
                options.callback({
                    message: "Tipo de arquivo inválido: " + file.type
                });

                return false;
            }

            if(file.size > max_size) {
                options.callback({
                    message: "Tamanho do arquivo inválido: " + file.size
                });

                return false;
            }
        });

        return true;
    }

}(jQuery));

