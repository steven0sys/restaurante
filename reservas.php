<?php
// -------------------------
//      CONEXIÓN PDO
// -------------------------
$dsn = 'mysql:host=127.0.0.1;dbname=restaurante;charset=utf8mb4';
$user = 'root';
$pass = ''; // XAMPP
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    die("Error conectando a la BD: " . $e->getMessage());
}

// -------------------------
//      CAPTURAR DATOS
// -------------------------
$cliente_id = $_POST['cliente_id'] ?? null;
$mesa_id    = $_POST['mesa_id']    ?? null;
$hora       = $_POST['hora']       ?? null;     
$fecha      = $_POST['fecha']      ?? null;

if (!$cliente_id || !$mesa_id || !$hora || !$fecha) {
    die("Faltan datos para procesar la reserva.");
}

// Convertimos hora → turno_id
$turno_id = horaToTurno($hora);

// -------------------------
//   FUNCIÓN convertir hora
//   a turno_id
// -------------------------
function horaToTurno($hora) {
    return match($hora) {
        "18:00" => 1,
        "19:00" => 2,
        "20:00" => 3,
        "21:00" => 4,
        default => 0
    };
}

// -------------------------
//  TRANSACCIÓN CON BLOQUEO
// -------------------------

try {
    $pdo->beginTransaction();

    // 1. Bloquear mesa
    $stmt = $pdo->prepare("SELECT * FROM mesas WHERE id = :id FOR UPDATE");
    $stmt->execute([':id' => $mesa_id]);
    $mesa = $stmt->fetch();

    if (!$mesa) {
        $pdo->rollBack();
        die("La mesa no existe.");
    }

    // 2. Verificar disponibilidad
    $sqlCheck = "SELECT COUNT(*) FROM reservas 
                 WHERE mesa_id = :mesa 
                   AND turno_id = :turno 
                   AND fecha = :fecha 
                   AND estado <> 'cancelada'";

    $stmt2 = $pdo->prepare($sqlCheck);
    $stmt2->execute([
        ':mesa'  => $mesa_id,
        ':turno' => $turno_id,
        ':fecha' => $fecha
    ]);

    if ($stmt2->fetchColumn() > 0) {
        $pdo->rollBack();
        die("❌ La mesa ya está reservada para esa hora.");
    }

    // 3. Insertar reserva
    $insert = $pdo->prepare(
        "INSERT INTO reservas (cliente_id, mesa_id, turno_id, fecha, estado)
         VALUES (:cliente_id, :mesa, :turno, :fecha, 'confirmada')"
    );

    $insert->execute([
        ':cliente_id' => $cliente_id,
        ':mesa'       => $mesa_id,
        ':turno'      => $turno_id,
        ':fecha'      => $fecha
    ]);

    $pdo->commit();

    echo "<h2>✅ Reserva Confirmada</h2>";
    echo "<p>Mesa: $mesa_id</p>";
    echo "<p>Cliente ID: $cliente_id</p>";
    echo "<p>Hora: $hora</p>";
    echo "<p>Fecha: $fecha</p>";

} catch (PDOException $e) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    die("Error en la reserva: " . $e->getMessage());
}
?>
