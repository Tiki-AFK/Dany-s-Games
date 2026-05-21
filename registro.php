<?php
include("conexion.php");

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST["nombre"];
    $correo = $_POST["correo"];
    $contrasena = $_POST["contrasena"];
    $confirmar = $_POST["confirmar"];

    if ($contrasena != $confirmar) {
        $mensaje = "Las contraseñas no coinciden";
    } else {
        $contrasena_segura = password_hash($contrasena, PASSWORD_DEFAULT);

        $sql = "INSERT INTO usuarios (nombre, correo, contrasena)
                VALUES ('$nombre', '$correo', '$contrasena_segura')";

        if ($conexion->query($sql) === TRUE) {
            $mensaje = "Usuario registrado correctamente. Ya puedes iniciar sesión.";
        } else {
            $mensaje = "Error al registrar usuario: " . $conexion->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro - Dany's Games</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>

<header>
    <h1>Dany's Games</h1>
    <nav>
        <a href="index.php">Inicio</a>
        <a href="videojuegos.php">Videojuegos</a>
        <a href="login.php">Login</a>
        <a href="registro.php">Registro</a>
    </nav>
</header>

<section class="formulario">
    <h2>Registro de Usuario</h2>

    <?php if ($mensaje != "") { ?>
        <p class="mensaje"><?php echo $mensaje; ?></p>
    <?php } ?>

    <form method="POST" action="">
        <label>Nombre completo:</label>
        <input type="text" name="nombre" required>

        <label>Correo electrónico:</label>
        <input type="email" name="correo" required>

        <label>Contraseña:</label>
        <input type="password" name="contrasena" required>

        <label>Confirmar contraseña:</label>
        <input type="password" name="confirmar" required>

        <button type="submit">Registrarse</button>
    </form>

    <p>¿Ya tienes cuenta? <a href="login.php">Inicia sesión aquí</a></p>
</section>

<footer>
    <p>Dany's Games &copy; 2026</p>
</footer>

</body>
</html>