
function togglePasswordVisibility() {
    const passwordInput = document.getElementById('txtpassword');
    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
    } else {
        passwordInput.type = 'password';
    }
    const passwordInput2 = document.getElementById('txt_confirm_password');
    if (passwordInput2.type === 'password') {
        passwordInput2.type = 'text';
    } else {
        passwordInput2.type = 'password';
    }
}