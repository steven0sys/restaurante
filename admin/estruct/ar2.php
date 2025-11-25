<?php
//es un CRUD basico usando arreglos 
session_start(); // Iniciamos la sesión para guardar los datos

// Si el arreglo  no existe en la sesion se crea uno vacio
if (!isset($_SESSION['arreglo'])) {
    $_SESSION['arreglo'] = [];
}

if (isset($_POST['valor']) && $_POST['valor'] !== "") {
    $_SESSION['arreglo'][] = $_POST['valor'];
}

// reiniciar el arreglo
if (isset($_POST['reiniciar'])) {
    $_SESSION['arreglo'] = [];
}

// editar un valor del arreglo
if (isset($_POST['indice']) && isset($_POST['nuevo_valor'])) {
    $indice = intval($_POST['indice']);
    $nuevo_valor = $_POST['nuevo_valor'];

    if (isset($_SESSION['arreglo'][$indice])) {
        $_SESSION['arreglo'][$indice] = $nuevo_valor;
        $mensaje = "Valor en el índice $indice actualizado correctamente.";
    } else {
        $mensaje = "El índice $indice no existe en el arreglo.";
    }
}

//Eliminar un valor del arreglo

if (isset($_POST['eliminar_indice'])) {
    $indice = intval($_POST['eliminar_indice']);
    if (isset($_SESSION['arreglo'][$indice])) {
        unset($_SESSION['arreglo'][$indice]); // Eliminar valor
        $_SESSION['arreglo'] = array_values($_SESSION['arreglo']); // Reindexar
        $mensaje = "Valor en el índice $indice eliminado correctamente.";
    } else {
        $mensaje = "El índice $indice no existe en el arreglo.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>CRUD de Arreglos en PHP</title>

// codigo de crud en php

    <style>
        
        body { font-family: Arial, sans-serif; background: #f4f4f9; padding: 20px; }
        h2 { color: #333; }
        form { margin-bottom: 15px; background: #fff; padding: 10px; border-radius: 5px; }
        input[type="text"], input[type="number"] { padding: 8px; margin: 5px; }
        button { padding: 8px 12px; margin: 5px; cursor: pointer; }
        .resultado { background: #fff; padding: 10px; border-radius: 5px; margin-top: 10px; }
        .mensaje { margin: 10px 0; padding: 8px; border-radius: 5px; background: #eef; }
    </style>
</head>
<body>

<body>

<h2>CRUD de Arreglos en PHP</h2>

// este formulario pide un vlaor de tipo texto para agregarlo por medio de un metodo post que envia los datos desde el navegador

<form method="post">
    <h3>Agregar valor</h3>
    <input type="text" name="valor" placeholder="Nuevo valor" required>
    <button type="submit">Agregar</button>
</form>


// hay dos botones, que valga la redundancia son para mostrar y reiniciar el arreglo osea dejarlo en cero por medio del atributo reiniciar

<form method="post">
    <button type="submit" name="mostrar">Mostrar Arreglo</button>
    <button type="submit" name="reiniciar">Reiniciar Arreglo</button>
</form>



// esta parte del codigo nos pide dos valores, el indice y el nuevo valor para proceder a enviarlo y al darle al boton de editar se debe actualizar 
<form method="post">
    <h3>Editar valor</h3>
    <label>Índice: </label>
    <input type="number" name="indice" min="0" required>
    <label>Nuevo valor: </label>
    <input type="text" name="nuevo_valor" required>
    <button type="submit">Editar</button>
</form>


// en esta parte del codigo solo nos pude el indice pues como en todos los anteriores 
usamos el metodo post para enviar los datos desde el navegador y asi enviar el valor del input que en este
caso es el indice para que al darle eliminar se borre el indice 
<form method="post">
    <h3>Eliminar valor</h3>
    <label>Índice: </label>
    <input type="number" name="eliminar_indice" min="0" required>
    <button type="submit">Eliminar</button>
</form>

<?php if (!empty($mensaje)) { ?>
    <div class="mensaje"><?php echo $mensaje; ?></div>
<?php } ?>

<div class="resultado">
    <h3>Contenido actual del arreglo:</h3>
// aqui podemos ver un if que valida si esta diferente de vacio al validarlo muestra por medio de un echo y en una lista el arreglo con los valores agregados
    <?php
    if (!empty($_SESSION['arreglo'])) {
        echo "<ul>";
        foreach ($_SESSION['arreglo'] as $indice => $valor) {
            echo "<li>Índice $indice => $valor</li>";
        }
        echo "</ul>";
    } else {
        echo "<p><em>El arreglo está vacío</em></p>";
    }
    ?>
</div>

</body>
</html>