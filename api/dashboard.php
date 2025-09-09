<?php
session_start();

// Verificar si el usuario está logueado
if (!isset($_SESSION['usuario'])) {
    // Si no está logueado, redirigir al login
    header("Location: login.php");
    exit();
}
?>

<h1>Bienvenido, <?php echo htmlspecialchars($_SESSION['usuario']); ?></h1>
<a href="logout.php">Cerrar sesión</a>
