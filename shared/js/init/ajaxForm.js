// /*
// * AJAX FORM
// */
// $("form:not('.ajax_off')").submit(function (e) {
//     e.preventDefault();
//     var form = $(this);
//     var load = $(".ajax_load");
//     var flashClass = "ajax_response";
//     var flash = $("." + flashClass);
//     var message_load = $(".message_load");

//     form.ajaxSubmit({
//         url: form.attr("action"),
//         type: "POST",
//         dataType: "json",
//         beforeSend: function () {
//             load.fadeIn(200).css("display", "flex");
//         },
//         uploadProgress: function (event, position, total, completed) {
//             var loaded = completed;
//             var load_title = $(".ajax_load_box_title");
//             load_title.text("Enviando (" + loaded + "%)");

//             form.find("input[type='file']").val(null);
//             if (completed >= 100) {
//                 load_title.text("Aguarde, carregando...");
//             }
//         },
//         success: function (response) {

//             //redirect
//             if (response.redirect) {
//                 window.location.href = response.redirect;
//             }

//             //reload
//             if (response.reload) {
//                 window.location.reload();
//             }

//             //message
//             if (response.message) {
//                 message_load.css("display", "block");
//                 message_load.html(response.message).fadeIn(100).effect("bounce", 300);
//                 message_load.delay(5000).fadeOut(300);

//                 load.fadeOut();
//             } else {
//                 flash.fadeOut(100);
//             }
//         },
//         complete: function () {
//             if (form.data("reset") === true) {
//                 form.trigger("reset");
//             }
//         },
//         error: function () {
//             var message = "<div class='alert alert-danger'>Desculpe mas não foi possível processar a requisição. Favor tente novamente!</div>";

//             message_load.css("display", "block");
//             message_load.html(message).fadeIn(100).effect("bounce", 300);
//             message_load.delay(5000).fadeOut(300);

//             load.fadeOut();

//         }
//     });
// });