document.getElementById('loginForm').addEventListener('submit', function(e) {
    e.preventDefault(); // Evita el envío tradicional del formulario

    const usuario = document.getElementById('usuario').value;
    const contrasena = document.getElementById('contrasena').value;

    fetch('api/login.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded'
        },
        body: 'usuario=' + encodeURIComponent(usuario) + '&contrasena=' + encodeURIComponent(contrasena)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message); // Opcional: mostrar mensaje
            window.location.href = 'dashboard.php'; // Redirigir al panel protegido
        } else {
            alert(data.error); // Mostrar el error devuelto por PHP (usuario no encontrado, contraseña incorrecta)
        }
    })
    .catch(error => {
        console.error('Error en la petición:', error);
    });
});
