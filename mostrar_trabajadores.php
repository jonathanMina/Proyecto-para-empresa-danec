<?php
require 'conexion.php';

$result = $conn->query("SELECT * FROM trabajadores ORDER BY id ASC");

$trabajadores = [];

while ($row = $result->fetch_assoc()) {
    $trabajadores[] = $row;
}

echo json_encode($trabajadores);

$conn->close();
?>
