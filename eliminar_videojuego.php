<?php
session_start();
include("verificar_sesion.php");
include("conexion.php");


if (!isset($_GET["id"])) {
    header("Location: videojuegos.php");
    exit();
}

$id = $_GET["id"];

$sql = "DELETE FROM videojuegos WHERE id_videojuego = $id";

if ($conexion->query($sql) === TRUE) {
    header("Location: videojuegos.php");
    exit();
} else {
    echo "Error al eliminar el videojuego: " . $conexion->error;
}
?>