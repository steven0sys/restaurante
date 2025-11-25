<?php
// Función de búsqueda lineal para buscar un plato en el menú
function buscarPlato($platos, $nombre) {
    for ($i = 0; $i < count($platos); $i++) {
        if (strtolower($platos[$i]) === strtolower($nombre)) {
            return "Plato encontrado: " . $platos[$i];
        }
    }
    return "No está en el menú.";
}

// Lista de platos en el menú en un arreglo 
$platos = [
    "Ensalada tropical",
    "Helado artesanal",
    "Sopa",
    "Jugo natural",
    "Hamburguesa",
    "Bistec",
    "Pasta Carbonara",
    "Pizza",
    "Cupcake",
    "Capuccino",
    "Te verde"
];


$resultado = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = isset($_POST['nombre']) ? $_POST['nombre'] : "";
    $resultado = buscarPlato($platos, $nombre);
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Búsqueda Lineal en Menú</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1>Búsqueda Lineal de un Plato en el Menú</h1>
        <p>El cliente escribe el nombre del plato (ej. "Hamburguesa") → buscar en la lista y devolver el plato.</p>

        <form method="post" action="">
            <div class="mb-3">
                <label for="nombre" class="form-label">Nombre del plato:</label>
                <input type="text" class="form-control" id="nombre" name="nombre" required>
            </div>
            <button type="submit" class="btn btn-primary">Buscar</button>
        </form>

        <?php if ($resultado): ?>
            <div class="mt-3">
                <h4>Resultado:</h4>
                <p><?php echo htmlspecialchars($resultado); ?></p>
            </div>
        <?php endif; 
        // recorre el arreglo con una busqueda lineal
        ?>
        

        <h4 class="mt-4">Platos disponibles en el menú:</h4>
        <ul>
            <?php foreach ($platos as $plato): ?>
                <li><?php echo htmlspecialchars($plato); ?></li>
            <?php endforeach; ?>
        </ul>
        <br>
        <form method="post" action="index.php" class="mb-4">
            <button type="submit" name="ordenar_asc" class="btn btn-primary me-2">Volver al inicio</button>
</form>
    </div>
</body>
</html>
