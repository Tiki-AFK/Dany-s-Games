<?php
session_start();
include("conexion.php");

$sql = "SELECT * FROM videojuegos LIMIT 3";
$resultado = $conexion->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dany's Games</title>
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

<section class="banner">
    <h2>Bienvenido a Dany's Games</h2>
    <p>Tu tienda online de videojuegos para PlayStation, Xbox, Nintendo Switch y PC.</p>
    <a class="btn" href="videojuegos.php">Ver videojuegos</a>
</section>

<section class="productos">
    <h2>Videojuegos destacados</h2>

    <div class="contenedor-cards">
        <?php while ($fila = $resultado->fetch_assoc()) { ?>
            <div class="card">
                <h3><?php echo $fila["nombre"]; ?></h3>
                <p><strong>Plataforma:</strong> <?php echo $fila["plataforma"]; ?></p>
                <p><strong>Género:</strong> <?php echo $fila["genero"]; ?></p>
                <p><strong>Precio:</strong> $<?php echo $fila["precio"]; ?></p>
                <p><?php echo $fila["descripcion"]; ?></p>
            </div>
        <?php } ?>
    </div>
</section>

<footer>
    <p>Dany's Games &copy; 2026</p>
</footer>

</body>
</html>