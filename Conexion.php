<?php
$servidor = "localhost";
$usuario = "root";
$password = ""; // contraseña de MySQL
$baseDeDatos = "electronicmaster"; // NOMBRE CORRECTO DE LA BD

// Conexión al servidor y base de datos
$conexion = mysqli_connect($servidor, $usuario, $password, $baseDeDatos);

if (!$conexion) {
    die("Error de conexión: " . mysqli_connect_error());
}
?>
