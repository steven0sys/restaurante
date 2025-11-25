<?php
include '../../bd.php';

// Verificar si se solicita eliminar un colaborador
if (isset($_GET['txtID']) && $_GET['txtID'] !== '') {
    $txtID = $_GET['txtID'];
    
    try {
        $sentencia = $conn->prepare("DELETE FROM chef WHERE idChef = :idChef");
        $sentencia->bindParam(":idChef", $txtID, PDO::PARAM_INT);
        $sentencia->execute();
        
        // Redirigir para evitar reenvío del formulario
        header("Location: index.php");
        exit();
    } catch (Exception $e) {
        echo "Error al eliminar: " . $e->getMessage();
    }
}

$sentencia = $conn->prepare("SELECT * FROM chef");
$sentencia->execute();
$colaboradores = $sentencia->fetchAll(PDO::FETCH_ASSOC);

include '../../templates/header.php';
?>

<div class="container">
    <h1>Colaboradores</h1>
    <a href="crear.php" class="btn btn-primary mb-3">Nuevo Colaborador</a>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Descripción</th>
                <th>Foto</th>
                <th>Facebook</th>
                <th>Instagram</th>
                <th>YouTube</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($colaboradores as $colaborador): ?>
            <tr>
                <td><?php echo $colaborador['idChef']; ?></td>
                <td><?php echo $colaborador['nombre']; ?></td>
                <td><?php echo $colaborador['descripcion']; ?></td>
                <td><img src="../../<?php echo $colaborador['foto']; ?>" alt="<?php echo $colaborador['nombre']; ?>" width="100"></td>
                <td><a href="<?php echo $colaborador['linkfacebook']; ?>" target="_blank"><?php echo $colaborador['linkfacebook']; ?></a></td>
                <td><a href="<?php echo $colaborador['linkinstagram']; ?>" target="_blank"><?php echo $colaborador['linkinstagram']; ?></a></td>
                <td><a href="<?php echo $colaborador['linkyoutube']; ?>" target="_blank"><?php echo $colaborador['linkyoutube']; ?></a></td>
                <td>
                    <a href="editar.php?id=<?php echo $colaborador['idChef']; ?>" class="btn btn-warning btn-sm">Editar</a>
                    <a class="btn btn-danger" href="index.php?txtID=<?php echo $colaborador['idChef']; ?>" role="button">Borrar</a>
  

                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include '../../templates/footer.php'; ?>