passLogin = document.getElementById('pass-login');
showPass = document.getElementById('show-pass').addEventListener('change', function () {
    passLogin.type = this.checked? 'text': 'password'
});