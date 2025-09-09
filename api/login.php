<?php
session_start();

// Conexión segura
require 'conexion_loginS.php';
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

$usuario = $_POST['usuario'];
$contraseña = $_POST['contrasena'];



// Prepared statement para evitar inyección SQL
$stmt = $conn->prepare("SELECT id, contraseña FROM credencial_supervisores WHERE usuario = ?");
$stmt->bind_param("s", $usuario,);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows > 0) {
    $fila = $resultado->fetch_assoc();

    // Verificar la contraseña hasheada
    if (password_verify($contraseña, $fila['contraseña'])) {
        // Regenerar ID de sesión para evitar fixation attacks
        session_regenerate_id(true);
        $_SESSION['usuario'] = $usuario;
        header("Location: /proyecto-s/panel-supervisor.php");
        exit();
    } else {

        echo "<div style='color:red;'>Contraseña incorrecta perro</div>";
    }
} else {
    echo "Usuario no encontrado";
}

$stmt->close();
$conn->close();
