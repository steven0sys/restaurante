<?php
// Función voraz para calcular el cambio óptimo
function calcularCambio($cambio) {
    $denominaciones = [50000, 20000, 10000, 5000, 2000, 1000, 500, 200, 100, 50, 20, 10, 5, 2, 1];
    $resultado = [];

    foreach ($denominaciones as $denom) {
        if ($cambio >= $denom) {
            $cantidad = floor($cambio / $denom);
            $resultado[$denom] = $cantidad;
            $cambio -= $cantidad * $denom;
        }
    }

    return $resultado;
}

$resultado = [];
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $precio = isset($_POST['precio']) ? floatval($_POST['precio']) : 0;
    $pagado = isset($_POST['pagado']) ? floatval($_POST['pagado']) : 0;

    if ($pagado >= $precio) {
        $cambio = $pagado - $precio;
        $resultado = calcularCambio($cambio);
    } else {
        $resultado = "El monto pagado es insuficiente.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cambio al Cliente - Algoritmo Voraz</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1>Algoritmo Voraz para Devolver Vueltas al Cliente</h1>
        <p>Ingresa el precio del producto y el monto pagado para calcular el cambio óptimo usando el algoritmo voraz.</p>

        <form method="post" action="">
            <div class="mb-3">
                <label for="precio" class="form-label">Precio del producto:</label>
                <input type="number" step="0.01" class="form-control" id="precio" name="precio" required>
            </div>
            <div class="mb-3">
                <label for="pagado" class="form-label">Monto pagado:</label>
                <input type="number" step="0.01" class="form-control" id="pagado" name="pagado" required>
            </div>
            <button type="submit" class="btn btn-primary">Calcular Cambio</button>
        </form>

        <?php if (!empty($resultado)): ?>
            <div class="mt-3">
                <h4>Resultado:</h4>
                <?php if (is_array($resultado)): ?>
                    <p>Cambio a devolver:</p>
                    <ul>
                        <?php foreach ($resultado as $denom => $cantidad): ?>
                            <?php if ($cantidad > 0): ?>
                                <li><?php echo $cantidad; ?> x $<?php echo $denom; ?></li>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <p><?php echo htmlspecialchars($resultado); ?></p>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <h4 class="mt-4">Denominaciones disponibles:</h4>
        <p>$50000,$20000,$10000,$5000,$2000,$1000,$500, $200, $100, $50, $20, $10, $5, $2, $1</p>
    </div>
    <br>
    <form method="post" action="index.php" class="mb-4">
            <button type="submit" name="ordenar_asc" class="btn btn-primary me-2">Volver al inicio</button>
</form>
</body>
</html>
