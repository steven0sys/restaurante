<?php
// Matriz asociativa con información de colaboradores (chefs)
$colaboradores = array(
    array(
        "nombre" => "Jose",
        "documento" => "123456789",
        "banco" => "Bancolombia",
        "salario" => 2500000
    ),
    array(
        "nombre" => "Maria Gonzales",
        "documento" => "987654321",
        "banco" => "Banco Popular",
        "salario" => 2800000
    ),
    array(
        "nombre" => "Chin Hawk",
        "documento" => "3454563456",
        "banco" => "Banco BBVA",
        "salario" => 2200000
    ),
    array(
        "nombre" => "Hector Bellerin",
        "documento" => "456789123",
        "banco" => "Davivienda",
        "salario" => 2200000
    )
);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Información de Colaboradores</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f4f4f4;
        }
        h1 {
            color: #333;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #4CAF50;
            color: white;
        }
        tr:hover {
            background-color: #f5f5f5;
        }
    </style>
</head>
<body>
    <h1>Información de Colaboradores (Chefs)</h1>
    <table>
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Documento</th>
                <th>Banco</th>
                <th>Salario</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($colaboradores as $colaborador): ?>
                <tr>
                    <td><?php echo htmlspecialchars($colaborador['nombre']); ?></td>
                    <td><?php echo htmlspecialchars($colaborador['documento']); ?></td>
                    <td><?php echo htmlspecialchars($colaborador['banco']); ?></td>
                    <td>$<?php echo number_format($colaborador['salario'], 2); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <br>
    <form method="post" action="index.php" class="mb-4">
            <button type="submit" name="ordenar_asc" class="btn btn-primary me-2">Volver al inicio</button>
</form>
</body>
</html>
