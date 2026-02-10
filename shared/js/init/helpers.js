// ===========================
// Helpers
// ===========================
function getCsrfPair() {
    // Works with hidden input created by csrf_input()
    var $csrf = $("input[name='csrf']"); // adjust if your CSRF name differs
    return $csrf.length ? { name: $csrf.attr("name"), value: $csrf.val() } : null;
}

function jsonSafeParse(res) {
    try { return (typeof res === "object") ? res : JSON.parse(res); }
    catch (e) { return null; }
}

function notifySuccess(msg) {
    if (typeof toastr !== "undefined") { toastr.success(msg); } else { alert(msg); }
}
function notifyError(msg) {
    if (typeof toastr !== "undefined") { toastr.error(msg); } else { alert(msg); }
}
function notifyInfo(msg) {
    if (typeof toastr !== "undefined") { toastr.info(msg); } else { console.info(msg); }
}