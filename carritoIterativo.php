<?php
session_start();

// Inicializar carrito si no existe
if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = [];
}

// Productos disponibles
$productos = [
    ["id" => 1, "nombre" => "Pizza Margherita", "precio" => 58000],
    ["id" => 2, "nombre" => "Pasta Carbonara", "precio" => 15000],
    ["id" => 3, "nombre" => "Ensalada César", "precio" => 8000],
    ["id" => 4, "nombre" => "Refresco", "precio" => 5000]
];

// Manejar agregar productos
if (isset($_POST['agregar'])) {
    $id = intval($_POST['agregar']);
    foreach ($productos as $producto) {
        if ($producto['id'] == $id) {
            $_SESSION['carrito'][] = $producto;
            break;
        }
    }
}

// Manejar quitar productos
if (isset($_POST['quitar'])) {
    $index = intval($_POST['quitar']);
    if (isset($_SESSION['carrito'][$index])) {
        unset($_SESSION['carrito'][$index]);
        $_SESSION['carrito'] = array_values($_SESSION['carrito']); // Reindexar
    }
}

// Algoritmo iterativo para sumar el total de precios
$total = 0;
foreach ($_SESSION['carrito'] as $producto) {
    $total += $producto["precio"];
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carrito de Compras - Algoritmo Iterativo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1>Carrito de Compras Interactivo con Algoritmo Iterativo</h1>
        <p>Selecciona productos para agregar al carrito o quítalos. El total se calcula iterativamente con un bucle foreach.</p>

        <div class="row">
            <div class="col-md-6">
                <h3>Productos Disponibles</h3>
                <form method="post" action="">
                    <?php foreach ($productos as $producto): ?>
                        <div class="card mb-2">
                            <div class="card-body d-flex justify-content-between align-items-center">
                                <div>
                                    <h5 class="card-title"><?php echo htmlspecialchars($producto["nombre"]); ?></h5>
                                    <p class="card-text">$<?php echo $producto["precio"]; ?></p>
                                </div>
                                <button type="submit" name="agregar" value="<?php echo $producto['id']; ?>" class="btn btn-success">Agregar</button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </form>
            </div>

            <div class="col-md-6">
                <h3>Carrito de Compras</h3>
                <?php if (empty($_SESSION['carrito'])): ?>
                    <p>El carrito está vacío.</p>
                <?php else: ?>
                    <form method="post" action="">
                        <ul class="list-group mb-3">
                            <?php foreach ($_SESSION['carrito'] as $index => $producto): ?>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <?php echo htmlspecialchars($producto["nombre"]); ?> - $<?php echo $producto["precio"]; ?>
                                    <button type="submit" name="quitar" value="<?php echo $index; ?>" class="btn btn-danger btn-sm">Quitar</button>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </form>

                    <div class="alert alert-success">
                        <strong><?php echo "Total del pedido: $" . $total; ?></strong>
                    </div>
                <?php endif; ?>
            </div>
        </div>
<br>
<form method="post" action="index.php" class="mb-4">
            <button type="submit" name="ordenar_asc" class="btn btn-primary me-2">Volver al inicio</button>
</form>
    </div>
</body>
</html>
