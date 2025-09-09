<?php
require 'conexion.php';

header('Content-Type: application/json');

$query = "SELECT id, nombre, codigo FROM trabajadores";
$resultado = $conn->query($query);

$trabajadores = [];

while ($fila = $resultado->fetch_assoc()) {
    $trabajadores[] = $fila;
}

echo json_encode([
    'success' => true,
    'trabajadores' => $trabajadores
]);

$conn->close();
?>
