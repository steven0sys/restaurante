<?php
include '../../bd.php';
include '../../templates/header.php';

$conexion = $conn;

// Obtener el ID del testimonio a editar
$id = $_GET['id'] ?? '';

if (empty($id)) {
    header('Location: index.php');
    exit;
}

// Obtener los datos del testimonio
try {
    $sentencia = $conexion->prepare("SELECT * FROM testimonios WHERE idTestimonio = :id");
    $sentencia->bindParam(':id', $id, PDO::PARAM_INT);
    $sentencia->execute();
    $testimonio = $sentencia->fetch(PDO::FETCH_ASSOC);
    
    if (!$testimonio) {
        header('Location: index.php');
        exit;
    }
} catch (Exception $e) {
    $error = "Error al obtener el testimonio: " . $e->getMessage();
}

// Procesar el formulario de edición
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'] ?? '';
    $opinion = $_POST['opinion'] ?? '';

    if ($nombre && $opinion) {
        try {
            $sentencia = $conexion->prepare("UPDATE testimonios SET nombre = :nombre, opinion = :opinion WHERE idTestimonio = :id");
            $sentencia->bindParam(':nombre', $nombre);
            $sentencia->bindParam(':opinion', $opinion);
            $sentencia->bindParam(':id', $id, PDO::PARAM_INT);
            $sentencia->execute();
            header('Location: index.php');
            exit;
        } catch (Exception $e) {
            $error = "Error al actualizar el testimonio: " . $e->getMessage();
        }
    } else {
        $error = "Los campos nombre y opinión son obligatorios.";
    }
}
?>

<div class="container">
    <h1>Editar Testimonio</h1>
    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>
    <form method="POST" action="editar.php?id=<?php echo $id; ?>">
        <div class="mb-3">
            <label for="nombre" class="form-label">Nombre</label>
            <input type="text" class="form-control" id="nombre" name="nombre" value="<?php echo htmlspecialchars($testimonio['nombre']); ?>" required>
        </div>
        <div class="mb-3">
            <label for="opinion" class="form-label">Opinión</label>
            <textarea class="form-control" id="opinion" name="opinion" rows="4" required><?php echo htmlspecialchars($testimonio['opinion']); ?></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Actualizar</button>
        <a href="index.php" class="btn btn-secondary">Cancelar</a>
    </form>
</div>

<?php include '../../templates/footer.php'; ?>
