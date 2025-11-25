<?php
include '../../bd.php';
include '../../templates/header.php';

$conexion = $conn;

// Obtener el ID del plato a editar
$id = $_GET['id'] ?? '';

if (empty($id)) {
    header('Location: index.php');
    exit;
}

// Obtener los datos del plato
try {
    $sentencia = $conexion->prepare("SELECT * FROM menu WHERE idMenu = :id");
    $sentencia->bindParam(':id', $id, PDO::PARAM_INT);
    $sentencia->execute();
    $menu = $sentencia->fetch(PDO::FETCH_ASSOC);
    
    if (!$menu) {
        header('Location: index.php');
        exit;
    }
} catch (Exception $e) {
    $error = "Error al obtener el plato: " . $e->getMessage();
}

// Procesar el formulario de edición
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'] ?? '';
    $ingredientes = $_POST['ingredientes'] ?? '';
    $precio = $_POST['precio'] ?? '';
    $foto = $menu['foto']; // Mantener la foto actual por defecto

    // Manejo de nueva foto
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = '../../uploads/menu/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        $tmpName = $_FILES['foto']['tmp_name'];
        $fileName = basename($_FILES['foto']['name']);
        $targetFile = $uploadDir . $fileName;
        if (move_uploaded_file($tmpName, $targetFile)) {
            // Eliminar la foto anterior si existe
            if (!empty($menu['foto']) && file_exists('../../' . $menu['foto'])) {
                unlink('../../' . $menu['foto']);
            }
            $foto = 'uploads/menu/' . $fileName;
        }
    }

    if ($nombre && $ingredientes && $precio) {
        try {
            $sentencia = $conexion->prepare("UPDATE menu SET nombre = :nombre, ingredientes = :ingredientes, precio = :precio, foto = :foto WHERE idMenu = :id");
            $sentencia->bindParam(':nombre', $nombre);
            $sentencia->bindParam(':ingredientes', $ingredientes);
            $sentencia->bindParam(':precio', $precio, PDO::PARAM_INT);
            $sentencia->bindParam(':foto', $foto);
            $sentencia->bindParam(':id', $id, PDO::PARAM_INT);
            $sentencia->execute();
            header('Location: index.php');
            exit;
        } catch (Exception $e) {
            $error = "Error al actualizar el plato: " . $e->getMessage();
        }
    } else {
        $error = "Los campos nombre, ingredientes y precio son obligatorios.";
    }
}
?>

<div class="container">
    <h1>Editar Plato</h1>
    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>
    <form method="POST" action="editar.php?id=<?php echo $id; ?>" enctype="multipart/form-data">
        <div class="mb-3">
            <label for="nombre" class="form-label">Nombre del Plato</label>
            <input type="text" class="form-control" id="nombre" name="nombre" value="<?php echo htmlspecialchars($menu['nombre']); ?>" required>
        </div>
        <div class="mb-3">
            <label for="ingredientes" class="form-label">Ingredientes</label>
            <textarea class="form-control" id="ingredientes" name="ingredientes" rows="3" required><?php echo htmlspecialchars($menu['ingredientes']); ?></textarea>
        </div>
        <div class="mb-3">
            <label for="precio" class="form-label">Precio</label>
            <input type="number" class="form-control" id="precio" name="precio" value="<?php echo $menu['precio']; ?>" min="0" required>
        </div>
        <div class="mb-3">
            <label for="foto" class="form-label">Foto del Plato</label>
            <?php if (!empty($menu['foto'])): ?>
                <div class="mb-2">
                    <img src="../../<?php echo $menu['foto']; ?>" alt="Foto actual" width="150" height="100" style="object-fit: cover;" class="img-thumbnail">
                    <p class="text-muted small">Foto actual</p>
                </div>
            <?php endif; ?>
            <input type="file" class="form-control" id="foto" name="foto" accept="image/*">
            <div class="form-text">Deja vacío si no quieres cambiar la foto</div>
        </div>
        <button type="submit" class="btn btn-primary">Actualizar</button>
        <a href="index.php" class="btn btn-secondary">Cancelar</a>
    </form>
</div>

<?php include '../../templates/footer.php'; ?>
