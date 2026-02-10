String.prototype.validateEmail = function() {
    var emailExp = new RegExp(/^\b[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]{2,4}\b$/i);
    return emailExp.test(this);
}