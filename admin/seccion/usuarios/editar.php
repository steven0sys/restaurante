<?php
include("../../bd.php");
include("../../templates/header.php");

if (isset($_GET['txtID'])) {
    $txtID = (isset($_GET["txtID"])) ? $_GET["txtID"] : "";
    $sentencia = $conn->prepare("SELECT * FROM `usuarios` WHERE idUsuario=:idUsuario");
    $sentencia->bindParam(":idUsuario", $txtID);
    $sentencia->execute();
    $registro = $sentencia->fetch(PDO::FETCH_LAZY);
    $usuario = $registro["usuario"];
    $passwordd = $registro["passwordd"];
}

if ($_POST) {
    $txtID = (isset($_POST["txtID"])) ? $_POST["txtID"] : "";
    $usuario = (isset($_POST["usuario"])) ? $_POST["usuario"] : "";
    $passwordd = (isset($_POST["passwordd"])) ? $_POST["passwordd"] : "";

    $sentencia = $conn->prepare("UPDATE `usuarios` SET `usuario`=:usuario, `passwordd`=:passwordd WHERE idUsuario=:idUsuario");
    $sentencia->bindParam(":usuario", $usuario);
    $sentencia->bindParam(":passwordd", $passwordd);
    $sentencia->bindParam(":idUsuario", $txtID);
    $sentencia->execute();
    header("Location:index.php");
}
?>

<br>
<section class="container">
<div class="card">
    <div class="card-header">
        Editar Usuario
    </div>
    <div class="card-body">
        <form action="" method="post">
            <input type="hidden" name="txtID" value="<?php echo $txtID; ?>" />
            <div class="mb-3">
                <label for="usuario" class="form-label">Usuario:</label>
                <input type="text" class="form-control" name="usuario" id="usuario" value="<?php echo $usuario; ?>" placeholder="Escriba el nombre de usuario" required />
            </div>
            <div class="mb-3">
                <label for="passwordd" class="form-label">Contraseña:</label>
                <input type="password" class="form-control" name="passwordd" id="passwordd" value="<?php echo $passwordd; ?>" placeholder="Escriba la contraseña" required />
            </div>
            <button type="submit" class="btn btn-success">Actualizar Usuario</button>
            <a name="" id="" class="btn btn-danger" href="index.php" role="button">Cancelar</a>
        </form>
    </div>
</div>
</section>

<?php include("../../templates/footer.php"); ?>
