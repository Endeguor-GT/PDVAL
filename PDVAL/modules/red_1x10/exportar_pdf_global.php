<?php
require_once __DIR__ . '/../../config.php';
require_once INCLUDES_PATH . '/conexion.php';

// GROUP_CONCAT junta las cédulas de los integrantes separadas por coma
$sql = "SELECT r.*, m.nombre AS municipio, p.nombre AS parroquia,
        GROUP_CONCAT(i.cedula SEPARATOR ', ') AS integrantes
        FROM red_1x10 r
        LEFT JOIN municipios m ON r.municipio_id = m.id
        LEFT JOIN parroquias p ON r.parroquia_id = p.id
        LEFT JOIN red_1x10_integrantes i ON r.id = i.red_1x10_id
        GROUP BY r.id
        ORDER BY r.id DESC";
$result = $conn->query($sql);
$num_control = "PDVAL-REP-1X10-" . date('Ymd') . "-" . rand(100, 999);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte Global Red 1x10</title>
    <style>
        @page { size: A4 landscape; margin: 10mm; }
        body { font-family: Arial, sans-serif; margin: 0; color: #333; font-size: 9pt; }
        .header { text-align: center; border-bottom: 2px solid #0f5132; padding-bottom: 10px; margin-bottom: 15px; }
        .header h2 { margin: 0; color: #0f5132; font-size: 16pt; }
        .control-bar { display: flex; justify-content: space-between; font-size: 9pt; font-weight: bold; margin-bottom: 10px; }
        .num-control { color: #b02a37; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #999; padding: 6px; text-align: left; }
        th { background-color: #d1e7dd; color: #0f5132; font-weight: bold; }
        @media print { .no-print { display: none !important; } }
        .btn-print { background: #0d6efd; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; margin-bottom: 20px; }
    </style>
</head>
<body onload="window.print()">
    <div class="no-print" style="text-align: center;">
        <button class="btn-print" onclick="window.print()">🖨️ Guardar PDF</button>
        <button class="btn-print" style="background:#dc3545;" onclick="window.close()">❌ Cerrar</button>
    </div>
    <div class="header">
        <h2>MINISTERIO DEL PODER POPULAR PARA LA ALIMENTACIÓN</h2>
        <h4>Reporte Global Red 1x10 - SIRCIP-PDVAL</h4>
    </div>
    <div class="control-bar">
        <div>Fecha: <?= date('d/m/Y H:i A') ?></div>
        <div class="num-control">N° CONTROL: <?= $num_control ?></div>
    </div>
    <table>
        <thead>
            <tr><th>Cédula Líder</th><th>Nombre</th><th>Cargo</th><th>Centro Votación</th><th>Cédulas Integrantes</th></tr>
        </thead>
        <tbody>
            <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($row['cedula']) ?></td>
                <td><?= htmlspecialchars($row['nombre'] . ' ' . $row['apellido']) ?></td>
                <td><?= htmlspecialchars($row['cargo']) ?></td>
                <td><?= htmlspecialchars($row['centro_votacion']) ?></td>
                <td><?= htmlspecialchars($row['integrantes'] ?? 'Sin integrantes') ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</body>
</html>