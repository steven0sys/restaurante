<?php
include '../../bd.php';

// Verificar si se solicita eliminar un elemento del menú
if (isset($_GET['txtID']) && $_GET['txtID'] !== '') {
    $txtID = $_GET['txtID'];
    
    try {
        // Obtener la foto antes de eliminar para borrarla del servidor
        $sentenciaFoto = $conn->prepare("SELECT foto FROM menu WHERE idMenu = :idMenu");
        $sentenciaFoto->bindParam(":idMenu", $txtID, PDO::PARAM_INT);
        $sentenciaFoto->execute();
        $menu = $sentenciaFoto->fetch(PDO::FETCH_ASSOC);
        
        // Eliminar el registro de la base de datos
        $sentencia = $conn->prepare("DELETE FROM menu WHERE idMenu = :idMenu");
        $sentencia->bindParam(":idMenu", $txtID, PDO::PARAM_INT);
        $sentencia->execute();
        
        // Eliminar la foto del servidor si existe
        if ($menu && !empty($menu['foto']) && file_exists('../../' . $menu['foto'])) {
            unlink('../../' . $menu['foto']);
        }
        
        // Redirigir para evitar reenvío del formulario
        header("Location: index.php");
        exit();
    } catch (Exception $e) {
        echo "Error al eliminar: " . $e->getMessage();
    }
}

$sentencia = $conn->prepare("SELECT * FROM menu");
$sentencia->execute();
$menus = $sentencia->fetchAll(PDO::FETCH_ASSOC);

include '../../templates/header.php';
?>

<div class="container">
    <h1>Menú</h1>
    <a href="crear.php" class="btn btn-primary mb-3">Nuevo Plato</a>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Foto</th>
                <th>Nombre</th>
                <th>Ingredientes</th>
                <th>Precio</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($menus as $menu): ?>
            <tr>
                <td><?php echo $menu['idMenu']; ?></td>
                <td>
                    <?php if(!empty($menu['foto'])) { ?>
                        <img src="../../<?php echo $menu['foto']; ?>" alt="<?php echo htmlspecialchars($menu['nombre']); ?>" width="80" height="60" style="object-fit: cover;">
                    <?php } else { ?>
                        <span class="text-muted">Sin foto</span>
                    <?php } ?>
                </td>
                <td><?php echo htmlspecialchars($menu['nombre']); ?></td>
                <td><?php echo htmlspecialchars($menu['ingredientes']); ?></td>
                <td>$<?php echo number_format($menu['precio']); ?></td>
                <td>
                    <a href="editar.php?id=<?php echo $menu['idMenu']; ?>" class="btn btn-warning btn-sm">Editar</a>
                    <a href="index.php?txtID=<?php echo $menu['idMenu']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Estás seguro de eliminar este plato del menú?');">Eliminar</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include '../../templates/footer.php'; ?>
