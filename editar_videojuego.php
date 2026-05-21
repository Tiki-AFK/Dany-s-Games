<?php
session_start();
include("verificar_sesion.php");
include("conexion.php");

$mensaje = "";

if (!isset($_GET["id"])) {
    header("Location: videojuegos.php");
    exit();
}

$id = $_GET["id"];

$sql = "SELECT * FROM videojuegos WHERE id_videojuego = $id";
$resultado = $conexion->query($sql);

if ($resultado->num_rows == 0) {
    header("Location: videojuegos.php");
    exit();
}

$videojuego = $resultado->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST["nombre"];
    $plataforma = $_POST["plataforma"];
    $genero = $_POST["genero"];
    $precio = $_POST["precio"];
    $stock = $_POST["stock"];
    $descripcion = $_POST["descripcion"];

    $sql = "UPDATE videojuegos SET 
            nombre = '$nombre',
            plataforma = '$plataforma',
            genero = '$genero',
            precio = '$precio',
            stock = '$stock',
            descripcion = '$descripcion'
            WHERE id_videojuego = $id";

    if ($conexion->query($sql) === TRUE) {
        header("Location: videojuegos.php");
        exit();
    } else {
        $mensaje = "Error al actualizar el videojuego: " . $conexion->error;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Videojuego - Dany's Games</title>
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
    <h2>Editar Videojuego</h2>

    <?php if ($mensaje != "") { ?>
        <p class="mensaje"><?php echo $mensaje; ?></p>
    <?php } ?>

    <form method="POST" action="">
        <label>Nombre:</label>
        <input type="text" name="nombre" value="<?php echo $videojuego['nombre']; ?>" required>

        <label>Plataforma:</label>
        <select name="plataforma" required>
            <option value="PlayStation 5" <?php if ($videojuego['plataforma'] == 'PlayStation 5') echo 'selected'; ?>>PlayStation 5</option>
            <option value="Xbox Series X/S" <?php if ($videojuego['plataforma'] == 'Xbox Series X/S') echo 'selected'; ?>>Xbox Series X/S</option>
            <option value="Nintendo Switch" <?php if ($videojuego['plataforma'] == 'Nintendo Switch') echo 'selected'; ?>>Nintendo Switch</option>
            <option value="PC" <?php if ($videojuego['plataforma'] == 'PC') echo 'selected'; ?>>PC</option>
        </select>

        <label>Género:</label>
        <select name="genero" required>
            <option value="Acción" <?php if ($videojuego['genero'] == 'Acción') echo 'selected'; ?>>Acción</option>
            <option value="Aventura" <?php if ($videojuego['genero'] == 'Aventura') echo 'selected'; ?>>Aventura</option>
            <option value="Deportes" <?php if ($videojuego['genero'] == 'Deportes') echo 'selected'; ?>>Deportes</option>
            <option value="Carreras" <?php if ($videojuego['genero'] == 'Carreras') echo 'selected'; ?>>Carreras</option>
            <option value="RPG" <?php if ($videojuego['genero'] == 'RPG') echo 'selected'; ?>>RPG</option>
            <option value="Terror" <?php if ($videojuego['genero'] == 'Terror') echo 'selected'; ?>>Terror</option>
            <option value="Estrategia" <?php if ($videojuego['genero'] == 'Estrategia') echo 'selected'; ?>>Estrategia</option>
        </select>

        <label>Precio:</label>
        <input type="number" step="0.01" name="precio" value="<?php echo $videojuego['precio']; ?>" required>

        <label>Stock:</label>
        <input type="number" name="stock" value="<?php echo $videojuego['stock']; ?>" required>

        <label>Descripción:</label>
        <textarea name="descripcion" rows="4"><?php echo $videojuego['descripcion']; ?></textarea>

        <button type="submit">Actualizar videojuego</button>
    </form>

    <p><a href="videojuegos.php">Regresar a videojuegos</a></p>
</section>

<footer>
    <p>Dany's Games &copy; 2026</p>
</footer>

</body>
</html>