<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reservas Restaurante</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header text-center">
            <h3>Reservar Mesa</h3>
        </div>

        <div class="card-body">
            <form action="reservas.php" method="POST">

                <!-- Cliente -->
                <div class="mb-3">
                    <label class="form-label">Cliente:</label>
                    <select name="cliente_id" class="form-select" required>
                        <option value="">Seleccione un cliente</option>
                        <option value="1">Juan Perez</option>
                        <option value="2">María López</option>
                    </select>
                </div>

                <!-- Mesa -->
                <div class="mb-3">
                    <label class="form-label">Mesa:</label>
                    <select class="form-select" name="mesa_id" required>
                        <option value="">Seleccione una mesa</option>
                        <option value="1">Mesa 1</option>
                        <option value="2">Mesa 2</option>
                        <option value="3">Mesa 3</option>
                    </select>
                </div>

                <!-- Hora -->
                <div class="mb-3">
                    <label class="form-label">Franja Horaria:</label>
                    <select class="form-select" name="hora" required>
                        <option value="">Seleccione una franja</option>
                        <option value="18:00">6:00 PM - 7:00 PM</option>
                        <option value="19:00">7:00 PM - 8:00 PM</option>
                        <option value="20:00">8:00 PM - 9:00 PM</option>
                        <option value="21:00">9:00 PM - 10:00 PM</option>
                    </select>
                </div>

                <!-- Fecha -->
                <input type="hidden" name="fecha" value="<?php echo date('Y-m-d'); ?>">

                <button type="submit" class="btn btn-success w-100 fs-5">Reservar</button>

            </form>
        </div>
    </div>
</div>
<br><br>
    <form method="post" action="nuevo_cliente.php" class="mb-4">
            <button type="submit" name="ordenar_asc" class="btn btn-primary me-2">agregar cliente</button>
</form>
</body>
</html>
