<?php
include("../../templates/header.php");
include("../../bd.php");
$txtID = "";
$titulo = "";
$descripcion = "";
$link = "";
$foto = "";
// Solo si hay txtID en GET, obtenemos datos para editar
if (isset($_GET['txtID'])) {
    $txtID = $_GET["txtID"];
    $sentencia = $conn->prepare("SELECT * FROM `banner` WHERE idBanner=:id");
    $sentencia->bindParam(":id", $txtID);
    $sentencia->execute();
    $registro = $sentencia->fetch(PDO::FETCH_LAZY);
    if ($registro) {
        $titulo = $registro["titulo"];
        $descripcion = $registro["descripcion"];
        $link = $registro["link"];
        $foto = $registro["foto"] ?? "";
    }
} else {
    // Opcional: redirigir si no hay ID o mostrar mensaje de error
    // header("Location:index.php");
    // exit;
}
// Si se recibe POST para actualizar
if ($_POST) {
    $txtID = $_POST["txtID"] ?? "";
    $titulo = $_POST["titulo"] ?? "";
    $descripcion = $_POST["descripcion"] ?? "";
    $link = $_POST["enlace"] ?? "";

    // Manejo de la foto
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = '../../uploads/banners/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        $tmpName = $_FILES['foto']['tmp_name'];
        $fileName = basename($_FILES['foto']['name']);
        $targetFile = $uploadDir . $fileName;
        if (move_uploaded_file($tmpName, $targetFile)) {
            $foto = 'uploads/banners/' . $fileName;
        }
    }

    $sentencia = $conn->prepare("UPDATE `banner` SET titulo=:titulo, descripcion=:descripcion, link=:link, foto=:foto WHERE idBanner = :id");
    $sentencia->bindParam(":id", $txtID);
    $sentencia->bindParam(":titulo", $titulo);
    $sentencia->bindParam(":descripcion", $descripcion);
    $sentencia->bindParam(":link", $link);
    $sentencia->bindParam(":foto", $foto);
    $sentencia->execute();
    header("Location:index.php");
    exit;
}
?>

<br>
<section class="container">
<div class="card">
    <div class="card-header">
        Banners
    </div>
    <div class="card-body">

        <form action="" method="post" enctype="multipart/form-data">

            
                <div class="mb-3">
    <label for="titulo" class="form-label">Título:</label>
    <input type="text" class="form-control" name="titulo" value="<?php echo $titulo; ?>" id="titulo" placeholder="Escriba el título del banner" />
</div>
<div class="mb-3"> 
    <label for="txtID" class="form-label">ID:</label> 
    <input type="text" class="form-control" name="txtID" value="<?php echo $txtID; ?>" 
        id="txtID" readonly />  
</div>

            <div class="mb-3">
                <label for="descripcion" class="form-label">Descripción:</label>
                <input type="text"
                    class="form-control" name="descripcion" value="<?php echo $descripcion; ?>" id="descripcion" aria-describedby="helpId" placeholder="Escriba la descripción del banner" />
            </div>
            <div class="mb-3">
            <label for="foto" class="form-label">Foto</label>
            <?php if (!empty($foto)): ?>
                <br>
                <img src="../../<?php echo $foto; ?>" alt="Foto del banner" width="150">
                <br><br>
            <?php endif; ?>
            <input type="file" class="form-control" id="foto" name="foto" accept="image/*">
        </div>

            <div class="mb-3">
                <label for="enlace" class="form-label">Enlace:</label>
                <input type="text"
                    class="form-control" name="enlace" value="<?php echo $link; ?>" id="enlace" aria-describedby="helpId" placeholder="Escriba el Enlace del banner" />
            </div>

            <button type="submit" class="btn btn-success">Editar Banner</button>
            <a name="" id="" class="btn btn-danger" href="index.php" role="button">Cancelar</a>

        </form>

    </div>
</div>
</section>
    </div>
</div>