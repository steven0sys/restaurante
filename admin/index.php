<?php
session_start();
if (!isset($_SESSION['logueado']) || $_SESSION['logueado'] != true) {
    header("Location: login.php");
    exit;
}

include("templates/header.php");
include("bd.php");

$sentencia = $conn->prepare("SELECT * FROM `banner` limit 1");
$sentencia->execute();
$resultado = $sentencia->fetchAll(PDO::FETCH_ASSOC);


?>



<div class="row mt-4">
    <div class="col-12">
        <h3 class>Módulos de Administración</h3>
        <div class="row">
            <div class="col-md-4 mb-3">
                <div class="card">
                    <div class="card-body text-center">
                        <h5 class="card-title">Banners</h5>
                        <p class="card-text">Gestionar banners del sitio.</p>
                        <a href="seccion/banners/index.php" class="btn btn-primary">Acceder</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card">
                    <div class="card-body text-center">
                        <h5 class="card-title">Chefs</h5>
                        <p class="card-text">Gestionar colaboradores.</p>
                        <a href="seccion/colaboradores/index.php" class="btn btn-primary">Acceder</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card">
                    <div class="card-body text-center">
                        <h5 class="card-title">Testimonios</h5>
                        <p class="card-text">Gestionar testimonios.</p>
                        <a href="seccion/testimonios/index.php" class="btn btn-primary">Acceder</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card">
                    <div class="card-body text-center">
                        <h5 class="card-title">Menú</h5>
                        <p class="card-text">Gestionar el menú del restaurante.</p>
                        <a href="seccion/menu/index.php" class="btn btn-primary">Acceder</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card">
                    <div class="card-body text-center">
                        <h5 class="card-title">Usuarios</h5>
                        <p class="card-text">Gestionar usuarios.</p>
                        <a href="seccion/usuarios/index.php" class="btn btn-primary">Acceder</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card">
                    <div class="card-body text-center">
                        <h5 class="card-title">Comentarios</h5>
                        <p class="card-text">Gestionar comentarios.</p>
                        <a href="seccion/comentarios/index.php" class="btn btn-primary">Acceder</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<?php include("templates/footer.php"); ?>
