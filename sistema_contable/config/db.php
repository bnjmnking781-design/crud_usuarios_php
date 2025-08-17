<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "sistema_contable_db";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}
?>


<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "crud_usuarios";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}
?>
