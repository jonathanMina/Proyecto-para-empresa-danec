<?php
$contraseña = '123456';  // Cambia aquí por la contraseña que quieras hashear
$hash = password_hash($contraseña, PASSWORD_DEFAULT);

echo "<h2>Contraseña en texto: $contraseña</h2>";
echo "<h2>Hash generado:</h2>";
echo "<textarea cols='100' rows='3'>$hash</textarea>";
?>
