<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include("conexion.php");

$nombre = $_POST['nombre'];
$correo = $_POST['correo'];
$genero = $_POST['genero'];
$edad = $_POST['edad'];
$carrera = $_POST['carrera'];
$comentario = $_POST['comentario'];

$sql = "INSERT INTO estudiantes (nombre, correo, genero, edad, carrera, comentario)
VALUES ('$nombre', '$correo', '$genero', '$edad', '$carrera', '$comentario')";

$resultado = mysqli_query($conexion, $sql);

if ($resultado) {
    echo "<h2>Datos guardados correctamente</h2>";
    echo "<a href='index.php'>Volver</a>";
} else {
    echo "Error al guardar: " . mysqli_error($conexion);
}
?>