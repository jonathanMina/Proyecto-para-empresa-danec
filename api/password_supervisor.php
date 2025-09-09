<?php
require 'conexion_loginS.php';
$usuario = 'admin';
$contraseña = '123456';


// Hashear la contraseña
$hash = password_hash($contraseña, PASSWORD_DEFAULT);

$stmt = $conexion->prepare("INSERT INTO usuarios (usuario, contraseña) VALUES (?, ?)");
$stmt->bind_param("ss", $usuario, $hash);

if ($stmt->execute()) {
    echo "Usuario creado correctamente";
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conexion->close();
?>
