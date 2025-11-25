<?php
include '../../bd.php';
include '../../templates/header.php';

$conexion = $conn;

if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit;
}

$id = $_GET['id'];

// Obtener datos actuales del colaborador
$sentencia = $conexion->prepare("SELECT * FROM chef WHERE idChef = :idChef");
$sentencia->bindParam(':idChef', $id);
$sentencia->execute();
$colaborador = $sentencia->fetch(PDO::FETCH_ASSOC);

if (!$colaborador) {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'] ?? '';
    $descripcion = $_POST['descripcion'] ?? '';
    $linkfacebook = $_POST['linkfacebook'] ?? '';
    $linkinstagram = $_POST['linkinstagram'] ?? '';
    $linkyoutube = $_POST['linkyoutube'] ?? '';

    // Manejo de la foto
    $foto = $colaborador['foto'];
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = '../../uploads/colaboradores/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        $tmpName = $_FILES['foto']['tmp_name'];
        $fileName = basename($_FILES['foto']['name']);
        $targetFile = $uploadDir . $fileName;
        if (move_uploaded_file($tmpName, $targetFile)) {
            $foto = 'uploads/colaboradores/' . $fileName;
        }
    }

    if ($nombre) {
        $sentencia = $conexion->prepare("UPDATE chef SET nombre = :nombre, descripcion = :descripcion, foto = :foto, linkfacebook = :linkfacebook, linkinstagram = :linkinstagram, linkyoutube = :linkyoutube WHERE idChef = :idChef");
        $sentencia->bindParam(':nombre', $nombre);
        $sentencia->bindParam(':descripcion', $descripcion);
        $sentencia->bindParam(':foto', $foto);
        $sentencia->bindParam(':linkfacebook', $linkfacebook);
        $sentencia->bindParam(':linkinstagram', $linkinstagram);
        $sentencia->bindParam(':linkyoutube', $linkyoutube);
        $sentencia->bindParam(':idChef', $id);
        $sentencia->execute();
        header('Location: index.php');
        exit;
    } else {
        $error = "El campo nombre es obligatorio.";
    }
}
?>

<div class="container">
    <h1>Editar Colaborador</h1>
    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>
    <form method="POST" action="editar.php?id=<?php echo $id; ?>" enctype="multipart/form-data">
        <div class="mb-3">
            <label for="nombre" class="form-label">Nombre</label>
            <input type="text" class="form-control" id="nombre" name="nombre" value="<?php echo htmlspecialchars($colaborador['nombre']); ?>" required>
        </div>
        <div class="mb-3">
            <label for="descripcion" class="form-label">Descripción</label>
            <textarea class="form-control" id="descripcion" name="descripcion"><?php echo htmlspecialchars($colaborador['descripcion']); ?></textarea>
        </div>
        <div class="mb-3">
            <label for="foto" class="form-label">Foto</label>
            <?php if (!empty($colaborador['foto'])): ?>
                <br>
                <img src="../../<?php echo $colaborador['foto']; ?>" alt="<?php echo htmlspecialchars($colaborador['nombre']); ?>" width="150">
                <br><br>
            <?php endif; ?>
            <input type="file" class="form-control" id="foto" name="foto" accept="image/*">
        </div>
        <div class="mb-3">
            <label for="linkfacebook" class="form-label">Facebook</label>
            <input type="url" class="form-control" id="linkfacebook" name="linkfacebook" value="<?php echo htmlspecialchars($colaborador['linkfacebook']); ?>">
        </div>
        <div class="mb-3">
            <label for="linkinstagram" class="form-label">Instagram</label>
            <input type="url" class="form-control" id="linkinstagram" name="linkinstagram" value="<?php echo htmlspecialchars($colaborador['linkinstagram']); ?>">
        </div>
        <div class="mb-3">
            <label for="linkyoutube" class="form-label">YouTube</label>
            <input type="url" class="form-control" id="linkyoutube" name="linkyoutube" value="<?php echo htmlspecialchars($colaborador['linkyoutube']); ?>">
        </div>
        <button type="submit" class="btn btn-primary">Guardar Cambios</button>
        <a href="index.php" class="btn btn-secondary">Cancelar</a>
    </form>
</div>

<?php include '../../templates/footer.php'; ?>
