<?php
// config.php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "inmobiliaria_db";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Error de conexión: " . mysqli_connect_error());
}

session_start();
?>
