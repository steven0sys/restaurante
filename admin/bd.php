<?php
$host = "localhost";        // Servidor
$dbname = "restaurante";    // Nombre de la BD
$username = "root";         // Usuario
$password = "";             // Contraseña (vacía en XAMPP)

try {
    // Conexión usando PDO
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    // Opcional: configurar para lanzar excepciones
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "";
} catch (Exception $error) {
    echo "Error: " . $error->getMessage();
}
?>

