<?php
session_start();
include("verificar_sesion.php");
include("conexion.php");

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST["nombre"];
    $plataforma = $_POST["plataforma"];
    $genero = $_POST["genero"];
    $precio = $_POST["precio"];
    $stock = $_POST["stock"];
    $descripcion = $_POST["descripcion"];

    $sql = "INSERT INTO videojuegos (nombre, plataforma, genero, precio, stock, descripcion)
            VALUES ('$nombre', '$plataforma', '$genero', '$precio', '$stock', '$descripcion')";

    if ($conexion->query($sql) === TRUE) {
        header("Location: videojuegos.php");
        exit();
    } else {
        $mensaje = "Error al guardar el videojuego: " . $conexion->error;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agregar Videojuego - Dany's Games</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>

<header>
    <h1>Dany's Games</h1>
    <nav>
        <a href="index.php">Inicio</a>
        <a href="videojuegos.php">Videojuegos</a>
        <a href="logout.php">Cerrar sesión</a>
    </nav>
</header>

<section class="formulario">
    <h2>Agregar Videojuego</h2>

    <?php if ($mensaje != "") { ?>
        <p class="mensaje"><?php echo $mensaje; ?></p>
    <?php } ?>

    <form method="POST" action="">
        <label>Nombre:</label>
        <input type="text" name="nombre" required>

        <label>Plataforma:</label>
        <select name="plataforma" required>
            <option value="">Selecciona una plataforma</option>
            <option value="PlayStation 5">PlayStation 5</option>
            <option value="Xbox Series X/S">Xbox Series X/S</option>
            <option value="Nintendo Switch">Nintendo Switch</option>
            <option value="PC">PC</option>
        </select>

        <label>Género:</label>
        <select name="genero" required>
            <option value="">Selecciona un género</option>
            <option value="Acción">Acción</option>
            <option value="Aventura">Aventura</option>
            <option value="Deportes">Deportes</option>
            <option value="Carreras">Carreras</option>
            <option value="RPG">RPG</option>
            <option value="Terror">Terror</option>
            <option value="Estrategia">Estrategia</option>
        </select>

        <label>Precio:</label>
        <input type="number" step="0.01" name="precio" required>

        <label>Stock:</label>
        <input type="number" name="stock" required>

        <label>Descripción:</label>
        <textarea name="descripcion" rows="4"></textarea>

        <button type="submit">Guardar videojuego</button>
    </form>

    <p><a href="videojuegos.php">Regresar a videojuegos</a></p>
</section>

<footer>
    <p>Dany's Games &copy; 2026</p>
</footer>

</body>
</html>