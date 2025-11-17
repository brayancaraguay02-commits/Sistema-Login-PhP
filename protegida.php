<?php
// 1. INICIO DE SESIÓN
session_start();

// 2. CONTROL DE ACCESO
// Si NO existe la variable de sesión 'usuario_id', significa que el usuario no está logueado
if (!isset($_SESSION['usuario_id'])) {
    // Redirigir al login
    header("Location: login.php");
    exit();
}

// Si llega hasta aquí, el usuario está autenticado.
$nombre_usuario = $_SESSION['usuario_nombre'];
?>
<!DOCTYPE html>
<html lang="es">
<head><title>Panel Principal</title></head>
<body>
    <h2>¡Bienvenido, <?php echo htmlspecialchars($nombre_usuario); ?>!</h2>
    <p>Esta es la **página protegida** y solo puedes verla con una sesión activa. ¡Tu gestión de sesiones es correcta!</p>

    <p><a href="logout.php">Cerrar Sesión</a></p>
</body>
</html>