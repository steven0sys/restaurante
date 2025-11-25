<?php
include '../../bd.php';
include '../../templates/header.php';

$conexion = $conn;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'] ?? '';
    $ingredientes = $_POST['ingredientes'] ?? '';
    $precio = $_POST['precio'] ?? '';

    // Manejo de la foto
    $foto = '';
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = '../../uploads/menu/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        $tmpName = $_FILES['foto']['tmp_name'];
        $fileName = basename($_FILES['foto']['name']);
        $targetFile = $uploadDir . $fileName;
        if (move_uploaded_file($tmpName, $targetFile)) {
            $foto = 'uploads/menu/' . $fileName;
        }
    }

    if ($nombre && $ingredientes && $precio) {
        try {
            $sentencia = $conexion->prepare("INSERT INTO menu (nombre, ingredientes, precio, foto) VALUES (:nombre, :ingredientes, :precio, :foto)");
            $sentencia->bindParam(':nombre', $nombre);
            $sentencia->bindParam(':ingredientes', $ingredientes);
            $sentencia->bindParam(':precio', $precio, PDO::PARAM_INT);
            $sentencia->bindParam(':foto', $foto);
            $sentencia->execute();
            header('Location: index.php');
            exit;
        } catch (Exception $e) {
            $error = "Error al crear el plato: " . $e->getMessage();
        }
    } else {
        $error = "Los campos nombre, ingredientes y precio son obligatorios.";
    }
}
?>

<div class="container">
    <h1>Nuevo Plato</h1>
    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>
    <form method="POST" action="crear.php" enctype="multipart/form-data">
        <div class="mb-3">
            <label for="nombre" class="form-label">Nombre del Plato</label>
            <input type="text" class="form-control" id="nombre" name="nombre" required>
        </div>
        <div class="mb-3">
            <label for="ingredientes" class="form-label">Ingredientes</label>
            <textarea class="form-control" id="ingredientes" name="ingredientes" rows="3" required></textarea>
        </div>
        <div class="mb-3">
            <label for="precio" class="form-label">Precio</label>
            <input type="number" class="form-control" id="precio" name="precio" min="0" required>
        </div>
        <div class="mb-3">
            <label for="foto" class="form-label">Foto del Plato</label>
            <input type="file" class="form-control" id="foto" name="foto" accept="image/*">
        </div>
        <button type="submit" class="btn btn-primary">Guardar</button>
        <a href="index.php" class="btn btn-secondary">Cancelar</a>
    </form>
</div>

<?php include '../../templates/footer.php'; ?>
