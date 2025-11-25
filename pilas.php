<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte Tareas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="pilas.css">
</head>
<body>
    
    
    <?php
    session_start();
    ?>

    <h2>Reporte de tareas</h2>
    <form method="POST">
        <input type="text" name="stack_value" placeholder="Nueva tarea">
        <input type="submit" name="push" value="agregar">
        <input type="submit" name="pop" value="eliminar ultima">
        <input type="submit" name="reset_stack" value="Reset">
    </form>

    <strong>Ultimas tareas :</strong><br>
    <?php
    if (!isset($_SESSION['stack'])) {
        $_SESSION['stack'] = [];
    }

    // Manejo de la pila
    if (isset($_POST['push']) && !empty($_POST['stack_value'])) {
        array_push($_SESSION['stack'], $_POST['stack_value']);
    }
    if (isset($_POST['pop'])) {
        array_pop($_SESSION['stack']);
    }
    if (isset($_POST['reset_stack'])) {
        $_SESSION['stack'] = [];
    }

    $stack = $_SESSION['stack'];

    // Mostrar pila
    for ($i = count($stack) - 1; $i >= 0; $i--) {
        echo "<div class='stack-item'>{$stack[$i]}</div>";
    }

    echo "<br><strong>Tareas Realizadas:</strong> " . count($stack) . "<br>";

    // Peek (tope) muestra el último elemento o (Ninguno) si está vacía
    $peek = count($stack) > 0 ? end($stack) : "(Ninguno)";
    echo "<strong>Ultima tarea:</strong> " . $peek;
    ?>
<br>
    <form method="post" action="index.php" class="mb-4">
            <button type="submit" name="ordenar_asc" class="btn btn-primary me-2">Volver al inicio</button>
</form>
    
</body>
</html>