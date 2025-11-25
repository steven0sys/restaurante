<?php
include '../../bd.php';
include '../../templates/header.php';

$conexion = $conn;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'] ?? '';
    $opinion = $_POST['opinion'] ?? '';

    if ($nombre && $opinion) {
        try {
            $sentencia = $conexion->prepare("INSERT INTO testimonios (nombre, opinion) VALUES (:nombre, :opinion)");
            $sentencia->bindParam(':nombre', $nombre);
            $sentencia->bindParam(':opinion', $opinion);
            $sentencia->execute();
            header('Location: index.php');
            exit;
        } catch (Exception $e) {
            $error = "Error al crear el testimonio: " . $e->getMessage();
        }
    } else {
        $error = "Los campos nombre y opinión son obligatorios.";
    }
}
?>

<div class="container">
    <h1>Nuevo Testimonio</h1>
    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>
    <form method="POST" action="crear.php">
        <div class="mb-3">
            <label for="nombre" class="form-label">Nombre</label>
            <input type="text" class="form-control" id="nombre" name="nombre" required>
        </div>
        <div class="mb-3">
            <label for="opinion" class="form-label">Opinión</label>
            <textarea class="form-control" id="opinion" name="opinion" rows="4" required></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Guardar</button>
        <a href="index.php" class="btn btn-secondary">Cancelar</a>
    </form>
</div>

<?php include '../../templates/footer.php'; ?>
