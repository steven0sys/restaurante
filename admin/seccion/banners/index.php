<?php 
include ("../../bd.php");

if (isset($_GET['txtID'])) {
    $txtID = (isset($_GET["txtID"])) ? $_GET["txtID"] : "";

    $sentencia=$conn->prepare("DELETE FROM `restaurante`.`banner` where idBanner=:idBanner");
    

    $sentencia->bindParam(":idBanner",$txtID);

    $sentencia->execute();
    header("Location:index.php");
}

$sentencia = $conn->prepare("SELECT * FROM `banner`");
$sentencia->execute();
$resultado = $sentencia->fetchAll(PDO::FETCH_ASSOC);
include("../../templates/header.php"); 
?>


<section class="container"> 
<div class="card">
    <div class="card-header"><a
        name=""
        id=""
        class="btn btn-primary"
        href="crear.php"
        role="button"
        >Agregar registros</a
    >
    </div>
    <div class="card-body">
        <div
            class="table-responsive-sm"
        >
            <table
                class="table table-primary"
            >
                <thead>
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Titulo</th>
                        <th scope="col">Descripcion</th>
                        <th scope="col">Enlace</th>
                        <th scope="col">Acciones</th>

                    </tr>
                </thead>
    <tbody>
  <?php foreach ($resultado as $key => $value) { ?>
<tr>
    <td scope="row"><?php echo $value ['idBanner']; ?></td>
    <td><?php print_r($value["titulo"]); ?></td>
    <td><?php print_r($value["descripcion"]); ?></td>
    <td><?php print_r($value["link"]); ?></td>
    <td>
        <a class="btn btn-info" href="editar.php?txtID=<?php echo $value['idBanner']; ?>" role="button">Editar</a>
        <a name="" id="" class="btn btn-danger" href="index.php?txtID= <?php echo $value ['idBanner']; ?>" role="button">Borrar</a>
    </td>
</tr>
<?php } ?>  
</tbody>
            </table>
        </div>
        
    </div>
</div>
</section>

<?php include("../../templates/footer.php"); ?>
