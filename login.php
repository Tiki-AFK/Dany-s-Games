<?php
session_start();
include("conexion.php");

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $correo = $_POST["correo"];
    $contrasena = $_POST["contrasena"];

    $sql = "SELECT * FROM usuarios WHERE correo='$correo'";
    $resultado = $conexion->query($sql);

    if ($resultado->num_rows > 0) {
        $usuario = $resultado->fetch_assoc();

        if (password_verify($contrasena, $usuario["contrasena"])) {
            $_SESSION["usuario"] = $usuario["nombre"];
            header("Location: videojuegos.php");
            exit();
        } else {
            $mensaje = "Contraseña incorrecta";
        }
    } else {
        $mensaje = "El usuario no existe";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login - Dany's Games</title>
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
    <h2>Iniciar Sesión</h2>

    <?php if ($mensaje != "") { ?>
        <p class="mensaje"><?php echo $mensaje; ?></p>
    <?php } ?>

    <form method="POST" action="">
        <label>Correo electrónico:</label>
        <input type="email" name="correo" required>

        <label>Contraseña:</label>
        <input type="password" name="contrasena" required>

        <button type="submit">Ingresar</button>
    </form>

    <p>¿No tienes cuenta? <a href="registro.php">Regístrate aquí</a></p>
</section>

<footer>
    <p>Dany's Games &copy; 2026</p>
</footer>

</body>
</html>