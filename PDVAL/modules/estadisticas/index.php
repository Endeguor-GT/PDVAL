<?php
require_once __DIR__ . '/../../config.php';
require_once INCLUDES_PATH . '/protegido.php';
require_once INCLUDES_PATH . '/conexion.php';
require_once INCLUDES_PATH . '/funciones.php';
include INCLUDES_PATH . '/header.php';

// 1. Cargar las elecciones dinámicamente desde la base de datos
$lista_elecciones = [];
$q_elecciones = $conn->query("SELECT id, nombre FROM elecciones ORDER BY nombre");
while($e = $q_elecciones->fetch_assoc()) {
    $lista_elecciones[$e['id']] = $e['nombre'];
}

// 2. Selección de la elección (Filtro)
$eleccion_id = isset($_GET['eleccion_id']) ? intval($_GET['eleccion_id']) : 0;

$datos_grafico = [
    'votos_si' => 0,
    'votos_no' => 0,
    'titulo' => 'Vista General (Todas las Elecciones)'
];

// 3. Consultas a la Base de Datos
if ($eleccion_id > 0 && array_key_exists($eleccion_id, $lista_elecciones)) {
    // Estadísticas para una elección específica
    $stmt = $conn->prepare("SELECT 
        SUM(CASE WHEN voto = 1 THEN 1 ELSE 0 END) AS votos_si,
        SUM(CASE WHEN voto = 0 THEN 1 ELSE 0 END) AS votos_no
        FROM red_1x10_integrantes
        WHERE proyecto_id = ?");
    
    $stmt->bind_param("i", $eleccion_id);
    $stmt->execute();
    $res = $stmt->get_result()->fetch_assoc();
    
    if ($res) {
        $datos_grafico['votos_si'] = $res['votos_si'] ?? 0;
        $datos_grafico['votos_no'] = $res['votos_no'] ?? 0;
        $datos_grafico['titulo'] = 'Elección: ' . $lista_elecciones[$eleccion_id];
    }
    $stmt->close();
} else {
    // Estadísticas globales (Todas las elecciones juntas)
    $res = $conn->query("SELECT 
        SUM(CASE WHEN voto = 1 THEN 1 ELSE 0 END) AS votos_si,
        SUM(CASE WHEN voto = 0 THEN 1 ELSE 0 END) AS votos_no
        FROM red_1x10_integrantes")->fetch_assoc();
        
    $datos_grafico['votos_si'] = $res['votos_si'] ?? 0;
    $datos_grafico['votos_no'] = $res['votos_no'] ?? 0;
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Estadísticas 1x10 - PDVAL</title>
    <link href="<?= BASE_URL ?>/assets/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/bootstrap-icons/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/estilos.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
<div class="main-content">
    <div class="form-container" style="max-width: 800px; text-align: center;">
        <h2 class="mb-4" style="font-weight: 700; color: #0f5132;">Estadísticas de Votación 1x10</h2>
        
        <!-- Filtro Dinámico de Elecciones -->
        <form action="" method="GET" class="d-flex justify-content-center mb-5 gap-2">
            <select name="eleccion_id" class="form-control" style="max-width: 400px;">
                <option value="0">Ver Todas las Elecciones</option>
                <?php foreach($lista_elecciones as $id => $nombre): ?>
                    <option value="<?= $id ?>" <?= ($eleccion_id == $id) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($nombre) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <button type="submit" class="btn-sistema" style="background-color: #0f5132; color: white; border: none; padding: 8px 15px; border-radius: 6px;">Filtrar</button>
        </form>

        <!-- Gráfico -->
        <div style="background: #fff; padding: 20px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); border: 1px solid #eaeaea;">
            <h4 class="mb-4" style="color: #333;"><?= htmlspecialchars($datos_grafico['titulo']) ?></h4>
            <div style="position: relative; height:400px; width:100%; display: flex; justify-content: center;">
                <canvas id="graficoVotos"></canvas>
            </div>
        </div>
    </div>
</div>

<script>
    const votosSi = <?= $datos_grafico['votos_si'] ?>;
    const votosNo = <?= $datos_grafico['votos_no'] ?>;

    const ctx = document.getElementById('graficoVotos').getContext('2d');
    const myChart = new Chart(ctx, {
        type: 'pie',
        data: {
            labels: ['Sí Votaron', 'No Votaron'],
            datasets: [{
                data: [votosSi, votosNo],
                backgroundColor: ['#0f5132', '#dc3545'],
                borderColor: '#ffffff',
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: { font: { size: 14, weight: 'bold' }, padding: 20 }
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            let label = context.label || '';
                            let value = context.parsed || 0;
                            let total = votosSi + votosNo;
                            let porcentaje = total > 0 ? ((value / total) * 100).toFixed(1) : 0;
                            return `${label}: ${value} (${porcentaje}%)`;
                        }
                    }
                }
            }
        }
    });
</script>
</body>
</html>