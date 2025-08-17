<?php
$host = "localhost";
$usuario = "root"; // cambia si tienes otro usuario
$clave = "";       // cambia si tu MySQL tiene contraseña
$bd = "contable_db";

$conexion = new mysqli($host, $usuario, $clave, $bd);

// Verificar conexión
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
?>
