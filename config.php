<?php
$servername = "localhost";
$username = "root";      // Usuario por defecto de XAMPP
$password = "";          // Sin contraseña por defecto
$dbname = "restaurante"; // Tu base de datos

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("❌ Error de conexión: " . $conn->connect_error);
}
?>
