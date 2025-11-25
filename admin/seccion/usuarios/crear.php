<?php
include("../../bd.php");
include("../../templates/header.php");

if ($_POST) {
    $usuario = (isset($_POST["usuario"])) ? $_POST["usuario"] : "";
    $passwordd = (isset($_POST["passwordd"])) ? $_POST["passwordd"] : "";

    $sentencia = $conn->prepare("INSERT INTO `usuarios` (`usuario`, `passwordd`) VALUES (:usuario, :passwordd)");
    $sentencia->bindParam(":usuario", $usuario);
    $sentencia->bindParam(":passwordd", $passwordd);
    $sentencia->execute();
    header("Location:index.php");
}
?>

<br>
<section class="container">
<div class="card">
    <div class="card-header">
        Crear Usuario
    </div>
    <div class="card-body">
        <form action="" method="post">
            <div class="mb-3">
                <label for="usuario" class="form-label">Usuario:</label>
                <input type="text" class="form-control" name="usuario" id="usuario" placeholder="Escriba el nombre de usuario" required />
            </div>
            <div class="mb-3">
                <label for="passwordd" class="form-label">Contraseña:</label>
                <input type="password" class="form-control" name="passwordd" id="passwordd" placeholder="Escriba la contraseña" required />
            </div>
            <button type="submit" class="btn btn-success">Crear Usuario</button>
            <a name="" id="" class="btn btn-danger" href="index.php" role="button">Cancelar</a>
        </form>
    </div>
</div>
</section>

<?php include("../../templates/footer.php"); ?>
