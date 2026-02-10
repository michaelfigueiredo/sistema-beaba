$(document).ready(function () {
    let alert = $(".alert");
    alert.hide().slideDown(400).delay(3000).slideUp(400, function () {
        alert.remove();
    });
});
