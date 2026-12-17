<?php
require_once __DIR__ . '/../../config.php';
require_once INCLUDES_PATH . '/protegido.php';
require_once INCLUDES_PATH . '/funciones.php';
include INCLUDES_PATH . '/header.php';

// ARREGLO PARA TRADUCIR LOS MESES AL ESPAÑOL
$meses_espanol = [
    '01' => 'Enero', '02' => 'Febrero', '03' => 'Marzo', '04' => 'Abril',
    '05' => 'Mayo', '06' => 'Junio', '07' => 'Julio', '08' => 'Agosto',
    '09' => 'Septiembre', '10' => 'Octubre', '11' => 'Noviembre', '12' => 'Diciembre'
];

// 1. CONSULTA ORIGINAL
// Se agregó la validación de fecha para evitar el mes "00"
$sql = "
    SELECT DATE_FORMAT(fecha_entrega, '%Y-%m') AS mes, 'Casas' AS destino, 
           SUM(ton_proteina + ton_carbohidratos + ton_granos + ton_hipercalorico) AS total_ton, COUNT(id) AS total_despachos
    FROM entregas_casas WHERE estado = 'Finalizado' AND fecha_entrega IS NOT NULL AND DATE_FORMAT(fecha_entrega, '%Y-%m') != '0000-00' GROUP BY mes
    UNION ALL
    SELECT DATE_FORMAT(fecha_entrega, '%Y-%m') AS mes, 'CNAE' AS destino, 
           SUM(ton_proteina + ton_carbohidratos + ton_granos + ton_hipercalorico) AS total_ton, COUNT(id) AS total_despachos
    FROM despacho_alimentos WHERE estado = 'Finalizado' AND fecha_entrega IS NOT NULL AND DATE_FORMAT(fecha_entrega, '%Y-%m') != '0000-00' GROUP BY mes
    UNION ALL
    SELECT DATE_FORMAT(fecha_entrega, '%Y-%m') AS mes, 'Comunidades' AS destino, 
           SUM(ton_proteina + ton_carbohidratos + ton_granos + ton_hipercalorico) AS total_ton, COUNT(id) AS total_despachos
    FROM entregas_comunidades WHERE estado = 'Finalizado' AND fecha_entrega IS NOT NULL AND DATE_FORMAT(fecha_entrega, '%Y-%m') != '0000-00' GROUP BY mes
    UNION ALL
    SELECT DATE_FORMAT(fecha_entrega, '%Y-%m') AS mes, 'Comunas' AS destino, 
           SUM(ton_proteina + ton_carbohidratos + ton_granos + ton_hipercalorico) AS total_ton, COUNT(id) AS total_despachos
    FROM entregas_comunas WHERE estado = 'Finalizado' AND fecha_entrega IS NOT NULL AND DATE_FORMAT(fecha_entrega, '%Y-%m') != '0000-00' GROUP BY mes
    UNION ALL
    SELECT DATE_FORMAT(fecha_entrega, '%Y-%m') AS mes, 'Misiones' AS destino, 
           SUM(ton_proteina + ton_carbohidratos + ton_granos + ton_hipercalorico) AS total_ton, COUNT(id) AS total_despachos
    FROM entregas_misiones WHERE estado = 'Finalizado' AND fecha_entrega IS NOT NULL AND DATE_FORMAT(fecha_entrega, '%Y-%m') != '0000-00' GROUP BY mes
    ORDER BY mes DESC
";

$error_sql = null;
$result = false;
try {
    $result = $conn->query($sql);
} catch (Exception $e) {
    $error_sql = $e->getMessage();
}

$labels_meses = [];
$data_toneladas = [];
$total_global_ton = 0;
$datos = [];

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $datos[] = $row;
        $total_global_ton += $row['total_ton'];
        $mes = $row['mes'];
        if (!isset($data_toneladas[$mes])) { $data_toneladas[$mes] = 0; }
        $data_toneladas[$mes] += $row['total_ton'];
    }
}

ksort($data_toneladas);
$data_toneladas_formateadas = [];
foreach ($data_toneladas as $mes => $ton) {
    // Formatear el mes para el gráfico
    $partes = explode('-', $mes);
    $anio = $partes[0] ?? '2026';
    $mes_num = $partes[1] ?? '01';
    
    // Validación extra por si llega un "00"
    if (!isset($meses_espanol[$mes_num])) {
        $mes_num = '01'; 
    }
    
    $labels_meses[] = $meses_espanol[$mes_num] . ' ' . $anio;
    $data_toneladas_formateadas[] = $ton;
}

// 2. FALTANTES
$faltantes = ['Casas de Alimentación' => [], 'CNAE / Instituciones' => [], 'Comunidades' => [], 'Comunas' => [], 'Bases de Misiones' => []];

$q_casas = "SELECT c.nombre_casa AS nombre FROM casas c LEFT JOIN entregas_casas e ON c.id = e.casa_id WHERE e.id IS NULL";
$r_casas = $conn->query($q_casas);
if($r_casas) while($row = $r_casas->fetch_assoc()) $faltantes['Casas de Alimentación'][] = $row['nombre'];

$q_inst = "SELECT i.nombre FROM instituciones i LEFT JOIN despacho_alimentos e ON i.id = e.institucion_id WHERE e.id IS NULL";
$r_inst = $conn->query($q_inst);
if($r_inst) while($row = $r_inst->fetch_assoc()) $faltantes['CNAE / Instituciones'][] = $row['nombre'];

$q_com = "SELECT c.nombre FROM comunidades c LEFT JOIN entregas_comunidades e ON c.id = e.comunidad_id WHERE e.id IS NULL";
$r_com = $conn->query($q_com);
if($r_com) while($row = $r_com->fetch_assoc()) $faltantes['Comunidades'][] = $row['nombre'];

$q_comunas = "SELECT c.nombre FROM comunas c LEFT JOIN entregas_comunas e ON c.id = e.comuna_id WHERE e.id IS NULL";
$r_comunas = $conn->query($q_comunas);
if($r_comunas) while($row = $r_comunas->fetch_assoc()) $faltantes['Comunas'][] = $row['nombre'];

$q_mis = "SELECT m.nombre FROM bases_misiones m LEFT JOIN entregas_misiones e ON m.id = e.mision_id WHERE e.id IS NULL";
$r_mis = $conn->query($q_mis);
if($r_mis) while($row = $r_mis->fetch_assoc()) $faltantes['Bases de Misiones'][] = $row['nombre'];

$hay_faltantes = false;
foreach($faltantes as $lista) { if(count($lista) > 0) { $hay_faltantes = true; break; } }
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Despachos por Mes - PDVAL</title>
    <link href="<?= BASE_URL ?>/assets/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/bootstrap-icons/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/estilos.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        /* ESTILOS DEL SISTEMA */
        .alerta-card { background: #fff; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); border: 1px solid #badbcc; overflow: hidden; margin-bottom: 30px; }
        .alerta-header { background: #d1e7dd; padding: 15px 20px; border-bottom: 1px solid #badbcc; }
        .alerta-header h5 { color: #0f5132; margin: 0; font-weight: 700; display: flex; align-items: center; gap: 8px; }
        .accordion-button { font-weight: 600; color: #333; background-color: #fff; padding: 15px 20px; box-shadow: none !important; }
        .accordion-button:not(.collapsed) { background-color: #e8f5e9; color: #0f5132; }
        .accordion-button::after { margin-left: auto; }
        .accordion-item { border: none; border-bottom: 1px solid #eaeaea; }
        .badge-alerta { background-color: #0f5132; color: white; padding: 5px 12px; border-radius: 50rem; font-size: 0.85rem; font-weight: bold; }
        .lista-faltantes { list-style-type: none; padding-left: 0; margin-bottom: 0; }
        .lista-faltantes li { padding: 8px 15px; border-bottom: 1px dashed #eee; color: #555; }
        .lista-faltantes li:last-child { border-bottom: none; }
        
        .btn-ojo { color: #0f5132; background-color: #e8f5e9; border: 1px solid #badbcc; border-radius: 6px; padding: 4px 10px; transition: 0.2s; cursor: pointer; display: inline-flex; align-items: center; justify-content: center;}
        .btn-ojo:hover { background-color: #0f5132; color: #fff; transform: scale(1.1); }

        /* VENTANA EMERGENTE PERSONALIZADA */
        .custom-modal-overlay {
            display: none; 
            position: fixed; 
            top: 0; left: 0; 
            width: 100vw; height: 100vh; 
            background-color: rgba(0, 0, 0, 0.6);
            z-index: 99999; 
            justify-content: center; 
            align-items: center;
            backdrop-filter: blur(3px);
        }

        .custom-modal-content {
            background-color: #fff;
            border-radius: 12px;
            width: 90%;
            max-width: 800px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            overflow: hidden;
            animation: aparecerModal 0.3s ease-out;
        }

        @keyframes aparecerModal {
            from { transform: translateY(-20px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        .custom-modal-header {
            background-color: #0f5132;
            color: white;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .custom-modal-header h5 {
            margin: 0;
            font-weight: 700;
            font-size: 1.1rem;
        }

        .custom-modal-close {
            background: transparent;
            border: none;
            color: white;
            font-size: 1.5rem;
            cursor: pointer;
            line-height: 1;
        }

        .custom-modal-body {
            padding: 0;
            background-color: #f8f9fa;
            max-height: 60vh;
            overflow-y: auto;
        }

        .custom-modal-footer {
            background-color: #f8f9fa;
            padding: 15px 20px;
            border-top: 1px solid #eaeaea;
            text-align: right;
        }

        .btn-cerrar-custom {
            background-color: #d1e7dd;
            color: #0f5132;
            border: 1px solid #badbcc;
            border-radius: 8px;
            font-weight: 600;
            padding: 8px 20px;
            transition: all 0.3s;
            cursor: pointer;
        }

        .btn-cerrar-custom:hover {
            background-color: #badbcc;
            color: #0f5132;
            transform: translateY(-2px);
        }
    </style>
</head>
<body>
<div class="main-content">
    <div class="form-container" style="max-width: 95% !important; width: 95% !important;">
        
        <div class="mb-4">
            <h2 class="mb-0" style="font-weight: 700;">Estadísticas de Despachos</h2>
        </div>

        <?php if ($error_sql): ?>
            <div class="alert alert-danger shadow-sm border-danger">
                <h5 class="fw-bold"><i class="bi bi-exclamation-triangle-fill"></i> Error en la base de datos</h5>
                <p class="mb-0"><?= htmlspecialchars($error_sql) ?></p>
            </div>
        <?php endif; ?>

        <div style="background: #fff; padding: 20px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); border: 1px solid #eaeaea; margin-bottom: 30px;">
            <h4 class="mb-4" style="color: #333;">Total de Toneladas Despachadas por Mes</h4>
            <canvas id="graficoDespachos" height="80"></canvas>
        </div>

        <div class="mb-4">
            <?php if ($hay_faltantes): ?>
                <div class="alerta-card">
                    <div class="alerta-header">
                        <h5><i class="bi bi-exclamation-triangle-fill"></i> Entidades Sin Despacho Registrado</h5>
                    </div>
                    <div class="accordion accordion-flush" id="accordionFaltantes">
                        <?php $index = 0; foreach($faltantes as $tipo => $lista): $cantidad = count($lista); $collapseId = "collapse_" . $index; $index++; if ($cantidad > 0): ?>
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#<?= $collapseId ?>">
                                    <div class="d-flex justify-content-between align-items-center w-100 pe-3">
                                        <span><i class="bi bi-folder text-secondary me-2"></i> <?= $tipo ?></span>
                                        <span class="badge-alerta"><?= $cantidad ?> sin entrega</span>
                                    </div>
                                </button>
                            </h2>
                            <div id="<?= $collapseId ?>" class="accordion-collapse collapse" data-bs-parent="#accordionFaltantes">
                                <div class="accordion-body p-0">
                                    <ul class="lista-faltantes">
                                        <?php foreach($lista as $nombre): ?><li><i class="bi bi-dash-circle me-2"></i> <?= htmlspecialchars($nombre) ?></li><?php endforeach; ?>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <?php endif; endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <h4 class="mb-3">Historial de Despachos</h4>
        <div class="table-responsive">
            <table class="table table-bordered custom-table align-middle">
                <thead>
                    <tr>
                        <th>Mes</th>
                        <th>Destino</th>
                        <th>Despachos Realizados</th>
                        <th>Total Toneladas</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($datos)): ?>
                        <?php foreach ($datos as $d): 
                            // Formatear el mes para la tabla
                            $partes = explode('-', $d['mes']);
                            $anio = $partes[0] ?? '2026';
                            $mes_num = $partes[1] ?? '01';
                            
                            if (!isset($meses_espanol[$mes_num])) {
                                $mes_num = '01';
                            }
                            $mes_tabla = $meses_espanol[$mes_num] . ' ' . $anio;
                        ?>
                        <tr>
                            <td><strong><?= $mes_tabla ?></strong></td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="badge bg-secondary"><?= e($d['destino']) ?></span>
                                    <button type="button" class="btn-ojo btn-ver-detalles" data-mes="<?= $d['mes'] ?>" data-destino="<?= e($d['destino']) ?>" title="Ver entidades que recibieron">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>
                            </td>
                            <td class="text-center"><?= $d['total_despachos'] ?></td>
                            <td class="text-center fw-bold text-success"><?= number_format($d['total_ton'], 2, ',', '.') ?> Ton</td>
                        </tr>
                        <?php endforeach; ?>
                        <tr style="background-color: #f8f9fa;">
                            <td colspan="3" class="text-end fw-bold">TOTAL GLOBAL:</td>
                            <td class="text-center fw-bold text-success"><?= number_format($total_global_ton, 2, ',', '.') ?> Ton</td>
                        </tr>
                    <?php else: ?>
                        <tr><td colspan="4" class="text-center text-muted">No hay despachos finalizados registrados.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- VENTANA EMERGENTE PERSONALIZADA -->
<div class="custom-modal-overlay" id="miModalPersonalizado">
    <div class="custom-modal-content">
        <div class="custom-modal-header">
            <h5 id="customTitulo"><i class="bi bi-eye me-2"></i> Cargando...</h5>
            <button type="button" class="custom-modal-close" onclick="cerrarModalPersonalizado()">&times;</button>
        </div>
        
        <div class="custom-modal-body">
            <div id="customLoading" class="text-center py-5" style="display: none;">
                <div class="spinner-border text-success" role="status" style="width: 3rem; height: 3rem;"></div>
                <h6 class="mt-3 text-success fw-bold">Buscando información...</h6>
            </div>
            
            <div id="customError" style="display: none; margin: 15px; padding: 15px; background-color: #f8d7da; color: #842029; border-radius: 8px; font-family: monospace; word-wrap: break-word;">
                <!-- Errores aquí -->
            </div>

            <table class="table table-hover mb-0 bg-white" id="customTabla" style="display: none;">
                <thead style="background-color: #d1e7dd; color: #0f5132;">
                    <tr>
                        <th class="ps-4 py-3">Nombre de la Entidad</th>
                        <th class="text-end pe-4 py-3">Toneladas Recibidas</th>
                    </tr>
                </thead>
                <tbody id="customCuerpo"></tbody>
            </table>
        </div>

        <div class="custom-modal-footer">
            <button type="button" class="btn-cerrar-custom" onclick="cerrarModalPersonalizado()">Cerrar Ventana</button>
        </div>
    </div>
</div>

<script src="<?= BASE_URL ?>/assets/bootstrap/js/bootstrap.bundle.min.js"></script>
<script>
    // 1. Gráfico
    const ctx = document.getElementById('graficoDespachos').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: <?= json_encode($labels_meses) ?>,
            datasets: [{ label: 'Toneladas Despachadas', data: <?= json_encode($data_toneladas_formateadas ?? []) ?>, backgroundColor: '#0f5132', borderRadius: 6 }]
        },
        options: { responsive: true, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true } } }
    });

    // 2. Funciones de la ventana personalizada
    function abrirModalPersonalizado() {
        document.getElementById('miModalPersonalizado').style.display = 'flex';
    }

    function cerrarModalPersonalizado() {
        document.getElementById('miModalPersonalizado').style.display = 'none';
    }

    // 3. Lógica del ojito (Petición AJAX)
    document.querySelectorAll('.btn-ver-detalles').forEach(button => {
        button.addEventListener('click', function() {
            const mes = this.getAttribute('data-mes');
            const destino = this.getAttribute('data-destino');
            
            const titulo = document.getElementById('customTitulo');
            const loading = document.getElementById('customLoading');
            const tabla = document.getElementById('customTabla');
            const cuerpo = document.getElementById('customCuerpo');
            const errorDiv = document.getElementById('customError');

            // Formatear el mes para mostrarlo en el título de la ventana
            const partes = mes.split('-');
            const mesNum = partes[1] || '01';
            const anio = partes[0] || '2026';
            const arrayMeses = ['Enero','Febrero','Marzo','Abril','Mayo','Junio','Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'];
            
            // Validar el mes en JS también
            let mesTexto = 'Mes Desconocido';
            if (parseInt(mesNum) >= 1 && parseInt(mesNum) <= 12) {
                mesTexto = arrayMeses[parseInt(mesNum) - 1] + ' ' + anio;
            }

            titulo.innerHTML = `<i class="bi bi-eye me-2"></i> ${destino} - ${mesTexto}`;
            loading.style.display = 'block';
            tabla.style.display = 'none';
            errorDiv.style.display = 'none';
            cuerpo.innerHTML = '';
            
            abrirModalPersonalizado();

            const url = '<?= BASE_URL ?>/modules/reportes/obtener_detalles.php?mes=' + mes + '&destino=' + encodeURIComponent(destino);

            fetch(url)
                .then(response => response.text())
                .then(text => {
                    loading.style.display = 'none';
                    
                    try {
                        const data = JSON.parse(text);
                        
                        if (data.error) {
                            errorDiv.style.display = 'block';
                            errorDiv.innerHTML = '<strong>Error del Servidor:</strong><br>' + data.error;
                            return;
                        }

                        tabla.style.display = 'table';
                        if (data.length === 0) {
                            cuerpo.innerHTML = '<tr><td colspan="2" class="text-center text-muted py-4">No hay detalles</td></tr>';
                            return;
                        }

                        let html = '';
                        data.forEach(item => {
                            let toneladas = item.ton ? item.ton : '0,00'; 
                            html += `<tr>
                                <td class="ps-4 align-middle">${item.nombre}</td>
                                <td class="text-end pe-4 fw-bold text-success align-middle">${toneladas} Ton</td>
                            </tr>`;
                        });
                        cuerpo.innerHTML = html;
                        
                    } catch (e) {
                        errorDiv.style.display = 'block';
                        errorDiv.innerHTML = '<strong>Error interno (PHP):</strong><br><div style="max-height: 150px; overflow-y: auto;">' + text + '</div>';
                    }
                })
                .catch(error => {
                    loading.style.display = 'none';
                    errorDiv.style.display = 'block';
                    errorDiv.innerHTML = '<strong>Error de conexión:</strong> ' + error.message;
                });
        });
    });

    // Cerrar si se hace clic fuera de la ventana (en el fondo oscuro)
    document.getElementById('miModalPersonalizado').addEventListener('click', function(e) {
        if (e.target === this) {
            cerrarModalPersonalizado();
        }
    });
</script>
</body>
</html>