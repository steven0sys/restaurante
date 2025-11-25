<?php
session_start();


?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestion de pedidos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="colas.css">

     

</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="navbar-container">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="btn btn-outline-light ms-2" href="admin/">Admin</a></li>
        <li class="nav-item"><a class="btn btn-outline-light ms-2" href="index.php">Inicio</a></li>
      </ul>
    </div>
  </nav>

  <div class="main-container">
    <div class="main-box">
      <h2>Pedidos a la mesa</h2>
      <form method="POST">
        <input type="text" name="queue_value" placeholder="Nuevo pedido">
        <input type="submit" name="enqueue" value="Agregar">
        <input type="submit" name="dequeue" value="Entregado">
      </form>

      <strong>Próximos pedidos:</strong><br>
    <?php

    // Cola (no modificado)
    if (!isset($_SESSION['queue'])) {
        $_SESSION['queue'] = [];
    }
    if (isset($_POST['enqueue']) && !empty($_POST['queue_value'])) {
        array_push($_SESSION['queue'], $_POST['queue_value']);
    }
    if (isset($_POST['dequeue'])) {
        array_shift($_SESSION['queue']);
    }
    if (isset($_POST['reset_queue'])) {
        $_SESSION['queue'] = [];
    }
    $queue = $_SESSION['queue'];

    foreach ($queue as $index => $value) {
        $class = ($index === 0) ? "queue-item queue-first" : "queue-item queue-others";
        echo "<span class='$class'>$value</span>";
    }

   echo "<br>";
    echo "<strong>Pedido a entregar:</strong> " . ($queue ? $queue[0] : "(Ninguno)");
    ?>
  </div>
<hr>
  
</body>

</html>