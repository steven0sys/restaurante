<?php
session_start();
include("bd.php");

if ($_POST) {
    $usuario = (isset($_POST["usuario"])) ? $_POST["usuario"] : "";
    $contrasena = (isset($_POST["contrasena"])) ? $_POST["contrasena"] : "";

    $sentencia = $conn->prepare("SELECT *, count(*) as n_usuarios FROM usuarios WHERE usuario=:usuario AND passwordd=:contrasena");
    $sentencia->bindParam(":usuario", $usuario);
    $sentencia->bindParam(":contrasena", $contrasena);
    $sentencia->execute();

    $registro = $sentencia->fetch(PDO::FETCH_LAZY);

    if ($registro["n_usuarios"] > 0) {
        $_SESSION['usuario'] = $registro["usuario"];
        $_SESSION['logueado'] = true;
        header("Location: index.php");
        exit;
    } else {
        $mensaje = "Error: Usuario o contraseña incorrectos";
    }
}
?>

<!doctype html>
<html lang="en">
    <head>
        <title>login</title>
        <!-- Required meta tags -->
        <meta charset="utf-8" />
        <meta
            name="viewport"
            content="width=device-width, initial-scale=1, shrink-to-fit=no"
        />

        <!-- Bootstrap CSS v5.2.1 -->
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
            rel="stylesheet"
            integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN"
            crossorigin="anonymous"
        />
    </head>

    <body>
        <header>
            <!-- place navbar here -->
        </header>
        <main>
            <div
                class="container"
            >
                <div
                    class="row justify-content-center align-items-center g-2"
                >
                    <div class="col"></div>
                    <div class="col">
                        <br>
                        <div class="card text-center">
                        <div class="card-header">login</div>
                        <div class="card-body">
                            <?php if (isset($mensaje)) { ?>
                            <div class="alert alert-danger" role="alert">
                                <strong><?php echo $mensaje; ?></strong>
                            </div>
                            <?php } ?>
                            <form action="" method="post">
    <div class="mb-3 row">
        <label for="inputName" class="col-4 col-form-label">Usuario</label>
        <div class="col-8">
            <input type="text" class="form-control" id="inputName" name="usuario" placeholder="Ingrese su usuario">
        </div>
    </div>

    <div class="mb-3 row">
        <label for="inputPass" class="col-4 col-form-label">Contraseña</label>
        <div class="col-8">
            <input type="password" class="form-control" id="inputPass" name="contrasena" placeholder="Ingrese su contraseña">
        </div>
    </div>

    <div class="mb-3 row">
        <div class="offset-sm-4 col-sm-8">
            <button type="submit" class="btn btn-primary" name="ingresar" id="pass">Ingresar</button>
        </div>
    </div>
</form>

                        </div>
                    </div>
                    </div>
                    <div class="col"></div>
                </div>
                
            </div>
            
        </main>
        <footer>
            <!-- place footer here -->
        </footer>
        <!-- Bootstrap JavaScript Libraries -->
        <script
            src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
            integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"
            crossorigin="anonymous"
        ></script>

        <script
            src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"
            integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+"
            crossorigin="anonymous"
        ></script>
    </body>
</html>
