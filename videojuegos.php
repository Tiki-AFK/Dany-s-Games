<?php
session_start();
include("verificar_sesion.php");
include("conexion.php");

$sql = "SELECT * FROM videojuegos";
$resultado = $conexion->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Videojuegos - Dany's Games</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>

<header>
    <h1>Dany's Games</h1>
    <nav>
        <a href="index.php">Inicio</a>
        <a href="videojuegos.php">Videojuegos</a>

        <?php if (isset($_SESSION["usuario"])) { ?>
            <a href="logout.php">Cerrar sesión</a>
        <?php } else { ?>
            <a href="login.php">Login</a>
            <a href="registro.php">Registro</a>
        <?php } ?>
    </nav>
</header>

<section class="panel">
    <h2>Administración de Videojuegos</h2>

    <?php if (isset($_SESSION["usuario"])) { ?>
        <p>Bienvenido, <?php echo $_SESSION["usuario"]; ?></p>
    <?php } ?>

    <a class="btn" href="crear_videojuego.php">Agregar nuevo videojuego</a>

    <table>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Plataforma</th>
            <th>Género</th>
            <th>Precio</th>
            <th>Stock</th>
            <th>Descripción</th>
            <th>Acciones</th>
        </tr>

        <?php while ($fila = $resultado->fetch_assoc()) { ?>
        <tr>
            <td><?php echo $fila["id_videojuego"]; ?></td>
            <td><?php echo $fila["nombre"]; ?></td>
            <td><?php echo $fila["plataforma"]; ?></td>
            <td><?php echo $fila["genero"]; ?></td>
            <td>$<?php echo $fila["precio"]; ?></td>
            <td><?php echo $fila["stock"]; ?></td>
            <td><?php echo $fila["descripcion"]; ?></td>
            <td>
                <a href="editar_videojuego.php?id=<?php echo $fila["id_videojuego"]; ?>">Editar</a>
                |
                <a href="eliminar_videojuego.php?id=<?php echo $fila["id_videojuego"]; ?>" onclick="return confirm('¿Seguro que deseas eliminar este videojuego?')">Eliminar</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</section>

<footer>
    <p>Dany's Games &copy; 2026</p>
</footer>

</body>
</html>