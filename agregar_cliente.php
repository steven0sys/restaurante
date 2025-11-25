<?php
require "config.php"; // aquí config.php debe crear $conn = new mysqli(...);

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nombre = $_POST['nombre'];
    $telefono = $_POST['telefono'];
    $email = $_POST['email'];

    $sql = "INSERT INTO clientes (nombre, telefono, email) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $nombre, $telefono, $email);

    if ($stmt->execute()) {
        echo "Cliente registrado con éxito. <a href='nuevo_cliente.php'>Volver</a>";
    } else {
        echo "Error al registrar cliente: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>
