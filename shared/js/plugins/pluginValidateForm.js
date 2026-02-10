
(function () {
    $.fn.pluginValidateForm = function (options) {

        var element = this;

        let data = element.serializeArray();
        let _data_form = $(data).pluginConvertSerialize();
        if(options.upload) {
            let upload = element.find("input[name=upload]");
            if(upload.prop("disabled") != undefined && upload.prop("disabled") == false) {
                _data_form.upload = upload[0].files.length;
            }

            let logo = element.find("input[name=logo]");
            if(logo.prop("disabled") != undefined && logo.prop("disabled") == false) {
                _data_form.logo = logo[0].files.length;
            }
        }

        let _is_valid = true;
        let _items_error = [];

        let _options = {
            exclude: [],
            upload: false
        }

        $.extend(_options, options);

        // Validar Nome
        $.each(_data_form, function(key, value) {

            let _item = {};
            if(key == "first_name" && !options.exclude.includes("first_name")) {
                if(value.length < 2) {
                    _item.key = key;
                    _item.value = value;
                    _item.message = "O primeiro nome deve ter pelo menos 2 caracteres";
                    _is_valid = false;
                    _items_error.push(_item);
                }
            }
            
            if(key == "last_name" && !options.exclude.includes("last_name")) {
                if(value.length < 2) {
                    _item.key = key;
                    _item.value = value;
                    _item.message = "O sobrenome deve ter pelo menos 2 caracteres";
                    _is_valid = false;
                    _items_error.push(_item);
                }
            }

            if(key == "name" && !options.exclude.includes("name")) {
                if(value.length < 2) {
                    _item.key = key;
                    _item.value = value;
                    _item.message = "O nome deve ter pelo menos 2 caracteres";
                    _is_valid = false;
                    _items_error.push(_item);
                }
            }

            if(key == "description" && !options.exclude.includes("description")) {
                if(value == "") {
                    _item.key = key;
                    _item.value = value;
                    _item.message = "O campo Descricão deve ser preenchido";
                    _is_valid = false;
                    _items_error.push(_item);
                }
            }

            if(key == "email" && !options.exclude.includes("email")) {
                if(value == "") {
                    _item.key = key;
                    _item.value = value;
                    _item.message = "O campo Email deve ser preenchido";
                    _is_valid = false;
                    _items_error.push(_item);
                }

                if(!value.validateEmail()) {
                    _item.key = key;
                    _item.value = value;
                    _item.message = "O email inserido é inválido";
                    _is_valid = false;
                    _items_error.push(_item);
                }
            }

            if(key == "group" && !options.exclude.includes("group")) {
                if(value == "") {
                    _item.key = key;
                    _item.value = value;
                    _item.message = "Selecione um grupo";
                    _is_valid = false;
                    _items_error.push(_item);
                }
            }

            if(key == "social_reason" && !options.exclude.includes("social_reason")) {
                if(value == "") {
                    _item.key = key;
                    _item.value = value;
                    _item.message = "O campo Razão Social deve ser preenchido";
                    _is_valid = false;
                    _items_error.push(_item);
                }
            }

            if(key == "fantasy_name" && !options.exclude.includes("fantasy_name")) {
                if(value == "") {
                    _item.key = key;
                    _item.value = value;
                    _item.message = "O campo Nome Fantasia deve ser preenchido";
                    _is_valid = false;
                    _items_error.push(_item);
                }
            }

            if(key == "person_responsible_name" && !options.exclude.includes("person_responsible_name")) {
                if(value == "") {
                    _item.key = key;
                    _item.value = value;
                    _item.message = "O campo Responsável deve ser preenchido";
                    _is_valid = false;
                    _items_error.push(_item);
                }
            }

            if(key == "document_type" && !options.exclude.includes("document_type")) {
                if(value == "") {
                    _item.key = key;
                    _item.value = value;
                    _item.message = "O campo Tipo de Documento deve ser preenchido";
                    _is_valid = false;
                    _items_error.push(_item);
                }
            }

            if(key == "document" && !options.exclude.includes("document")) {
                if(value == "") {
                    _item.key = key;
                    _item.value = value;
                    _item.message = "O campo Tipo de Documento deve ser preenchido";
                    _is_valid = false;
                    _items_error.push(_item);
                }
            }

            if(key == "password" && !options.exclude.includes("password")) {
                if(value == "") {
                    _item.key = key;
                    _item.value = value;
                    _item.message = "O campo Senha deve ser preenchido";
                    _is_valid = false;
                    _items_error.push(_item);
                }
            }

            if(key == "group_id" && !options.exclude.includes("group_id")) {
                if(value == "") {
                    _item.key = key;
                    _item.value = value;
                    _item.message = "Selecione um grupo de colaboradores";
                    _is_valid = false;
                    _items_error.push(_item);
                }
            }

            if(key == "training_id" && !options.exclude.includes("training_id")) {
                if(value == "") {
                    _item.key = key;
                    _item.value = value;
                    _item.message = "Selecione um treinamento";
                    _is_valid = false;
                    _items_error.push(_item);
                }
            }

            if(key == "necessary_finish" && !options.exclude.includes("necessary_finish")) {
                if(value == "") {
                    _item.key = key;
                    _item.value = value;
                    _item.message = "Selecione um treinamento";
                    _is_valid = false;
                    _items_error.push(_item);
                }
            }

            if(key == "limit_at" && !options.exclude.includes("limit_at")) {
                if(value == "") {
                    _item.key = key;
                    _item.value = value;
                    _item.message = "Selecione a data limite";
                    _is_valid = false;
                    _items_error.push(_item);
                }
            }

            if(key == "status" && !options.exclude.includes("status")) {
                if(value == "") {
                    _item.key = key;
                    _item.value = value;
                    _item.message = "Selecione o status";
                    _is_valid = false;
                    _items_error.push(_item);
                }
            }

            if(key == "type" && !options.exclude.includes("type")) {
                if(value == "") {
                    _item.key = key;
                    _item.value = value;
                    _item.message = "Selecione o tipo";
                    _is_valid = false;
                    _items_error.push(_item);
                }
            }

            if(key == "price_range" && !options.exclude.includes("price_range")) {
                if(value == "") {
                    _item.key = key;
                    _item.value = value;
                    _item.message = "Selecione a faixa de precos";
                    _is_valid = false;
                    _items_error.push(_item);
                }
            }

            if(key == "upload" && !options.exclude.includes("upload")) {
                if(value <= 0) {
                    _item.key = key;
                    _item.value = value;
                    _item.message = "Selecione o arquivo (PDF) a ser enviado";
                    _is_valid = false;
                    _items_error.push(_item);
                }
            }

            if(key == "logo" && !options.exclude.includes("logo")) {
                if(value <= 0) {
                    _item.key = key;
                    _item.value = value;
                    _item.message = "Selecione o logotipo a ser enviado";
                    _is_valid = false;
                    _items_error.push(_item);
                }
            }

            if(key == "booklet_name" && !options.exclude.includes("booklet_name")) {
                if(value == "") {
                    _item.key = key;
                    _item.value = value;
                    _item.message = "O campo Nome da Cartilha deve ser preenchido";
                    _is_valid = false;
                    _items_error.push(_item);
                }
            }

            if(key == "orderby" && !options.exclude.includes("orderby")) {
                if(value == "") {
                    _item.key = key;
                    _item.value = value;
                    _item.message = "O campo ordenação deve ser preenchido";
                    _is_valid = false;
                    _items_error.push(_item);
                }
            }

            if(key == "classroom" && !options.exclude.includes("classroom")) {
                if(value == "") {
                    _item.key = key;
                    _item.value = value;
                    _item.message = "O campo conteúdo da aula deve ser preenchido";
                    _is_valid = false;
                    _items_error.push(_item);
                }
            }

            if(key == "scenario" && !options.exclude.includes("scenario")) {
                if(value == "") {
                    _item.key = key;
                    _item.value = value;
                    _item.message = "O campo cenário da aula deve ser preenchido";
                    _is_valid = false;
                    _items_error.push(_item);
                }
            }

            if(key == "scenario_id" && !options.exclude.includes("scenario_id")) {
                if(value == "") {
                    _item.key = key;
                    _item.value = value;
                    _item.message = "O campo cenário da aula deve ser selecionado";
                    _is_valid = false;
                    _items_error.push(_item);
                }
            }

            if(key == "statement" && !options.exclude.includes("statement")) {
                if(value == "") {
                    _item.key = key;
                    _item.value = value;
                    _item.message = "O campo enunciado da questão deve ser preenchido";
                    _is_valid = false;
                    _items_error.push(_item);
                }
            }

            if(key == "answer" && !options.exclude.includes("answer")) {
                if(value == "") {
                    _item.key = key;
                    _item.value = value;
                    _item.message = "O campo valor da resposta deve ser preenchido";
                    _is_valid = false;
                    _items_error.push(_item);
                }
            }

            if(key == "value" && !options.exclude.includes("value")) {
                if(value == "") {
                    _item.key = key;
                    _item.value = value;
                    _item.message = "O campo valor da resposta deve ser preenchido";
                    _is_valid = false;
                    _items_error.push(_item);
                }
            }

            
        });

        this.dataForm = function() {
            return _data_form;
        }
        
        if(_is_valid) {

            return true;

        } else {

            $.each(_items_error, function(key, value) {
                let _element = $(element.find("[name=" + value.key + "]")[0]);
                _element.pluginInputMessageError(value);
            });

            return false;
        }
        
    };
}(jQuery));
