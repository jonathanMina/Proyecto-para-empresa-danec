<?php
header('Content-Type: application/json');
require 'conexion.php';

if (!isset($_POST['nombre']) || !isset($_POST['codigo'])) {
    echo json_encode(['success' => false, 'error' => 'Datos incompletos']);
    exit;
}

$nombre = trim($_POST['nombre']);
$codigo = trim($_POST['codigo']);

// Preparar la consulta para insertar
$stmt = $conn->prepare("INSERT INTO trabajadores (nombre, codigo) VALUES (?, ?)");
$stmt->bind_param("ss", $nombre, $codigo);

// Ejecutar la consulta
if ($stmt->execute()) {
    echo json_encode([
        'success' => true,
        'id' => $stmt->insert_id,
        'nombre' => $nombre,
        'codigo' => $codigo
    ]);
} else {
    // Manejo de error de clave duplicada
    if ($stmt->errno == 1062) {
        echo json_encode([
            'success' => false,
            'error' => 'El código ya existe en el sistema.'
        ]);
    } else {
        // Otros errores
        echo json_encode([
            'success' => false,
            'error' => $stmt->error
        ]);
    }
}

$stmt->close();
$conn->close();
?>
