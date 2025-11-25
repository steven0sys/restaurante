
        
<?php
// Función de ordenamiento burbuja para ordenar platos por precio

function ordenarBurbuja($platos, $ascendente = true) {
    $n = count($platos);
    for ($i = 0; $i < $n - 1; $i++) {
        for ($j = 0; $j < $n - $i - 1; $j++) {
            $comparar = $ascendente ? ($platos[$j]['precio'] > $platos[$j + 1]['precio']) : ($platos[$j]['precio'] < $platos[$j + 1]['precio']);
            if ($comparar) {
                // Intercambiar
                $temp = $platos[$j];
                $platos[$j] = $platos[$j + 1];
                $platos[$j + 1] = $temp;
            }
        }
    }
    return $platos;
}

// Lista de platos con precios
$platos = [
    ["nombre" => "Ensalada tropical", "precio" => 55000],
    ["nombre" => "Helado artesanal", "precio" => 25000],
    ["nombre" => "Sopa", "precio" => 25000],
    ["nombre" => "Jugo natural", "precio" => 15000],
    ["nombre" => "Hamburguesa", "precio" => 45000],
    ["nombre" => "Bistec", "precio" => 55000],
    ["nombre" => "Pasta Carbonara", "precio" => 38000],
    ["nombre" => "Pizza", "precio" => 25000],
    ["nombre" => "Cupcake", "precio" => 15000],
    ["nombre" => "Capuccino", "precio" => 15000],
    ["nombre" => "Te verde", "precio" => 10000]




];

$platosOrdenados = $platos; // Por defecto sin ordenar

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['ordenar_asc'])) {
        $platosOrdenados = ordenarBurbuja($platos, true);
    } elseif (isset($_POST['ordenar_desc'])) {
        $platosOrdenados = ordenarBurbuja($platos, false);
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ordenamiento Burbuja - Platos por Precio</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
   
    <div class="container mt-5">
        <h1>Ordenamiento Burbuja para Platos por Precio</h1>
        <p>Usando el algoritmo de ordenamiento burbuja para ordenar los platos por precio. Haz clic en los botones para ordenar de menor a mayor o de mayor a menor.</p>

        <form method="post" action="" class="mb-4">
            <button type="submit" name="ordenar_asc" class="btn btn-primary me-2">Ordenar de Menor a Mayor</button>
            <button type="submit" name="ordenar_desc" class="btn btn-secondary">Ordenar de Mayor a Menor</button>
        </form>

        <div class="row">

            <div class="col-md-6">
                <h3>Platos Ordenados</h3>
                <ul class="list-group">
                    <?php foreach ($platosOrdenados as $plato): ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <?php echo htmlspecialchars($plato["nombre"]); ?>
                            <span class="badge bg-success rounded-pill">$<?php echo $plato["precio"]; ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
        <br>
 <form method="post" action="index.php" class="mb-4">
            <button type="submit" name="ordenar_asc" class="btn btn-primary me-2">Volver al inicio</button>
</form>
    </div>
</body>
</html>
