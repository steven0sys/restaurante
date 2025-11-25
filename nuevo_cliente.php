<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agregar Cliente</title>
</head>
<body>

<h2>Registrar nuevo cliente</h2>

<form action="agregar_cliente.php" method="POST">

    <label for="nombre">Nombre del cliente:</label><br>
    <input type="text" name="nombre" id="nombre" required><br><br>

    <label for="telefono">Teléfono:</label><br>
    <input type="text" name="telefono" id="telefono"><br><br>

    <label for="email">Email:</label><br>
    <input type="email" name="email" id="email"><br><br>

    <button type="submit">Guardar cliente</button>
</form>

</body>
</html>
