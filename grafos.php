<?php
// Clase para representar un grafo de mesas
class GrafoMesas {
    private $mesas = [];
    private $posiciones = [];

    public function __construct() {
        // Inicializar mesas con adyacencias (ejemplo de restaurante)
        $this->mesas = [
            1 => [2, 4], // 
            2 => [1, 3, 5],
            3 => [2, 6],
            4 => [1, 5, 7],
            5 => [2, 4, 6, 8],
            6 => [3, 5, 9],
            7 => [4, 8],
            8 => [5, 7, 9],
            9 => [6, 8]
        ];

        // Posiciones de las mesas en el mapa (x, y)
        $this->posiciones = [
            1 => [100, 100],
            2 => [200, 100],
            3 => [300, 100],
            4 => [100, 200],
            5 => [200, 200],
            6 => [300, 200],
            7 => [100, 300],
            8 => [200, 300],
            9 => [300, 300]
        ];
    }

    public function obtenerAdyacentes($mesa) {
        return isset($this->mesas[$mesa]) ? $this->mesas[$mesa] : [];
    }

    public function obtenerTodasMesas() {
        return array_keys($this->mesas);
    }

    public function obtenerPosicion($mesa) {
        return isset($this->posiciones[$mesa]) ? $this->posiciones[$mesa] : [0, 0];
    }

    public function esAdyacente($mesa1, $mesa2) {
        $adyacentes = $this->obtenerAdyacentes($mesa1);
        return in_array($mesa2, $adyacentes);
    }

    // Algoritmo BFS para encontrar el camino más corto
    public function caminoMasCorto($inicio, $fin) {
        if ($inicio == $fin) return [$inicio];

        $cola = new SplQueue();
        $cola->enqueue([$inicio]);
        $visitados = [$inicio => true];

        while (!$cola->isEmpty()) {
            $camino = $cola->dequeue();
            $ultimo = end($camino);

            foreach ($this->obtenerAdyacentes($ultimo) as $adyacente) {
                if (!isset($visitados[$adyacente])) {
                    $nuevoCamino = $camino;
                    $nuevoCamino[] = $adyacente;
                    if ($adyacente == $fin) {
                        return $nuevoCamino;
                    }
                    $cola->enqueue($nuevoCamino);
                    $visitados[$adyacente] = true;
                }
            }
        }
        return [];
    }
}

// Crear instancia del grafo
$grafo = new GrafoMesas();

$mesaInicio = isset($_GET['inicio']) ? intval($_GET['inicio']) : null;
$mesaFin = isset($_GET['fin']) ? intval($_GET['fin']) : null;
$camino = ($mesaInicio && $mesaFin) ? $grafo->caminoMasCorto($mesaInicio, $mesaFin) : [];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mapa de Mesas - Algoritmo de Grafos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .mapa {
            position: relative;
            width: 400px;
            height: 400px;
            margin: 0 auto;
            border: 1px solid #ccc;
            background-color: #f8f9fa;
        }
        .mesa {
            position: absolute;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            text-align: center;
            line-height: 40px;
            cursor: pointer;
            transition: all 0.3s;
            font-size: 14px;
            font-weight: bold;
        }
        .mesa-libre { background-color: #28a745; color: white; }
        .mesa-ocupada { background-color: #dc3545; color: white; }
        .mesa-seleccionada { background-color: #007bff; color: white; border: 3px solid #0056b3; }
        .mesa-adyacente { background-color: #ffc107; color: black; }
        .mesa-camino { background-color: #17a2b8; color: white; border: 3px solid #138496; }
        .linea {
            position: absolute;
            background-color: #6c757d;
            height: 2px;
        }
        .linea-camino {
            background-color: #17a2b8;
            height: 3px;
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <h1>Mapa de Mesas del Restaurante</h1>
        <p>Selecciona mesa de inicio y fin para ver el camino más rápido para entregar el pedido.</p>

        <form method="get" action="" class="mb-4">
            <div class="row">
                <div class="col-md-4">
                    <label for="inicio" class="form-label">Mesa Inicio:</label>
                    <select name="inicio" id="inicio" class="form-select">
                        <option value="">Seleccionar</option>
                        <?php for ($i = 1; $i <= 9; $i++): ?>
                            <option value="<?php echo $i; ?>" <?php echo ($mesaInicio == $i) ? 'selected' : ''; ?>>Mesa <?php echo $i; ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="fin" class="form-label">Mesa Fin:</label>
                    <select name="fin" id="fin" class="form-select">
                        <option value="">Seleccionar</option>
                        <?php for ($i = 1; $i <= 9; $i++): ?>
                            <option value="<?php echo $i; ?>" <?php echo ($mesaFin == $i) ? 'selected' : ''; ?>>Mesa <?php echo $i; ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="col-md-4 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary">Calcular Camino</button>
                </div>
            </div>
        </form>

        <div class="mapa">
            <svg width="400" height="400" style="position: absolute; top: 0; left: 0;">
                <!-- Dibujar líneas entre mesas adyacentes -->
                <?php
                $todasMesas = $grafo->obtenerTodasMesas();
                $lineasDibujadas = [];
                foreach ($todasMesas as $mesa) {
                    $pos1 = $grafo->obtenerPosicion($mesa);
                    foreach ($grafo->obtenerAdyacentes($mesa) as $ady) {
                        if ($mesa < $ady && !in_array("$mesa-$ady", $lineasDibujadas)) {
                            $pos2 = $grafo->obtenerPosicion($ady);
                            $claseLinea = in_array($mesa, $camino) && in_array($ady, $camino) && abs(array_search($mesa, $camino) - array_search($ady, $camino)) == 1 ? 'linea-camino' : 'linea';
                            echo "<line x1='" . ($pos1[0] + 20) . "' y1='" . ($pos1[1] + 20) . "' x2='" . ($pos2[0] + 20) . "' y2='" . ($pos2[1] + 20) . "' class='$claseLinea' />";
                            $lineasDibujadas[] = "$mesa-$ady";
                        }
                    }
                }
                ?>
            </svg>

            <?php
            foreach ($todasMesas as $mesa) {
                $pos = $grafo->obtenerPosicion($mesa);
                $clase = 'mesa-libre';
                if (in_array($mesa, $camino)) {
                    $clase = 'mesa-camino';
                } elseif ($mesa == $mesaInicio || $mesa == $mesaFin) {
                    $clase = 'mesa-seleccionada';
                }
                echo "<div class='mesa $clase' style='left: " . ($pos[0] - 20) . "px; top: " . ($pos[1] - 20) . "px;'>$mesa</div>";
            }
            ?>
        </div>

        <?php if (!empty($camino)): ?>
            <div class="alert alert-success mt-4">
                <h4>Camino más rápido de Mesa <?php echo $mesaInicio; ?> a Mesa <?php echo $mesaFin; ?></h4>
                <p><?php echo implode(' → ', $camino); ?></p>
            </div>
        <?php endif; ?>

        
    </div>
    <br>
    <form method="post" action="index.php" class="mb-4">
            <button type="submit" name="ordenar_asc" class="btn btn-primary me-2">Volver al inicio</button>
</form>
</body>
</html>
