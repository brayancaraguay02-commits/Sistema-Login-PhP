<?php
// INICIO DE SESIÓN
session_start();

// Si el usuario ya está logueado, redirigir a la página protegida
if (isset($_SESSION['usuario_id'])) {
    header("Location: protegida.php");
    exit();
}

include 'config.php';

$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $correo = trim($_POST['correo']);
    $contrasena = $_POST['contrasena'];

    if (empty($correo) || empty($contrasena)) {
        $error = "Por favor, ingrese correo y contraseña.";
    } else {
        // Buscar el usuario por correo
        $stmt = $conn->prepare("SELECT id, nombre, contraseña FROM usuarios WHERE correo = ?");
        $stmt->bind_param("s", $correo);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows == 1) {
            $usuario = $result->fetch_assoc();
            $hashed_password = $usuario['contraseña'];

            // Medida de seguridad: Verificar Contraseña
            // Compara la contraseña ingresada con el hash almacenado
            if (password_verify($contrasena, $hashed_password)) {
                // Sesión: CREAR SESIÓN
                $_SESSION['usuario_id'] = $usuario['id'];
                $_SESSION['usuario_nombre'] = $usuario['nombre'];

                // Redirigir a la página protegida
                header("Location: protegida.php");
                exit();
            } else {
                $error = "Contraseña incorrecta.";
            }
        } else {
            $error = "Usuario no encontrado.";
        }
        $stmt->close();
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="es">
<head><title>Iniciar Sesión</title></head>
<body>
    <h2>Iniciar Sesión</h2>
    <?php if (isset($_GET['success']) && $_GET['success'] == 'registro'): ?><p style="color: green;">¡Registro exitoso! Inicia sesión ahora.</p><?php endif; ?>
    <?php if ($error): ?><p style="color: red;"><?php echo $error; ?></p><?php endif; ?>

    <form action="login.php" method="POST">
        <label for="correo">Correo:</label><br>
        <input type="email" id="correo" name="correo" required><br><br>

        <label for="contrasena">Contraseña:</label><br>
        <input type="password" id="contrasena" name="contrasena" required><br><br>

        <button type="submit">Entrar</button>
    </form>
    <p>¿No tienes cuenta? <a href="registro.php">Regístrate aquí</a></p>
</body>
</html>