
function showHidePassword(hideId, showId, passwordId) {
    var passwordField = document.getElementById(passwordId);
    var hideIcon = document.getElementById(hideId);
    var showIcon = document.getElementById(showId);

    if (passwordField.type === 'password') {
        passwordField.type = 'text';
        showIcon.hidden = false;
        hideIcon.hidden = true;
    } else {
        passwordField.type = 'password';
        showIcon.hidden = true;
        hideIcon.hidden = false;
    }
}

document.addEventListener("DOMContentLoaded", function() {
    var passwordField = document.getElementById('user_password');
    var hideIcon = document.getElementById('hide-password');
    var showIcon = document.getElementById('show-password');

    if (passwordField.type === 'password') {
        showIcon.hidden = true;
        hideIcon.hidden = false;
    } else {
        showIcon.hidden = false;
        hideIcon.hidden = true;
    }
});
