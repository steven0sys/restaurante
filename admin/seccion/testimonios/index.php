<?php
include '../../bd.php';

// Verificar si se solicita eliminar un testimonio
if (isset($_GET['txtID']) && $_GET['txtID'] !== '') {
    $txtID = $_GET['txtID'];
    
    try {
        $sentencia = $conn->prepare("DELETE FROM testimonios WHERE idTestimonio = :idTestimonio");
        $sentencia->bindParam(":idTestimonio", $txtID, PDO::PARAM_INT);
        $sentencia->execute();
        
        // Redirigir para evitar reenvío del formulario
        header("Location: index.php");
        exit();
    } catch (Exception $e) {
        echo "Error al eliminar: " . $e->getMessage();
    }
}

$sentencia = $conn->prepare("SELECT * FROM testimonios");
$sentencia->execute();
$testimonios = $sentencia->fetchAll(PDO::FETCH_ASSOC);

include '../../templates/header.php';
?>

<div class="container">
    <h1>Testimonios</h1>
    <a href="crear.php" class="btn btn-primary mb-3">Nuevo Testimonio</a>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Opinión</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($testimonios as $testimonio): ?>
            <tr>
                <td><?php echo $testimonio['idTestimonio']; ?></td>
                <td><?php echo htmlspecialchars($testimonio['nombre']); ?></td>
                <td><?php echo htmlspecialchars($testimonio['opinion']); ?></td>
                <td>
                    <a href="editar.php?id=<?php echo $testimonio['idTestimonio']; ?>" class="btn btn-warning btn-sm">Editar</a>
                    <a href="index.php?txtID=<?php echo $testimonio['idTestimonio']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Estás seguro de eliminar este testimonio?');">Eliminar</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include '../../templates/footer.php'; ?>
