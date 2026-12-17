<?php
require_once __DIR__ . '/../../config.php';
require_once INCLUDES_PATH . '/conexion.php';

$sql = "SELECT t.*, c.nombre, c.apellido, c.sexo FROM trabajadores t LEFT JOIN ciudadanos c ON t.cedula = c.cedula ORDER BY t.id DESC";
$result = $conn->query($sql);
$num_control = "PDVAL-REP-TRAB-" . date('Ymd') . "-" . rand(100, 999);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte Global de Trabajadores</title>
    <style>
        @page { size: A4 landscape; margin: 10mm; }
        body { font-family: Arial, sans-serif; margin: 0; color: #333; font-size: 10pt; }
        .header { text-align: center; border-bottom: 2px solid #0f5132; padding-bottom: 10px; margin-bottom: 15px; }
        .header h2 { margin: 0; color: #0f5132; font-size: 16pt; }
        .header h4 { margin: 3px 0 0 0; font-size: 10pt; font-weight: normal; }
        .control-bar { display: flex; justify-content: space-between; font-size: 9pt; font-weight: bold; margin-bottom: 10px; }
        .num-control { color: #b02a37; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #999; padding: 6px; text-align: left; }
        th { background-color: #d1e7dd; color: #0f5132; font-weight: bold; }
        .footer { margin-top: 15px; text-align: center; font-size: 8pt; color: #777; }
        @media print { .no-print { display: none !important; } }
        .btn-print { background: #0d6efd; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; margin-bottom: 20px; }
    </style>
</head>
<body onload="window.print()">
    <div class="no-print" style="text-align: center;">
        <button class="btn-print" onclick="window.print()">🖨️ Guardar como PDF / Imprimir</button>
        <button class="btn-print" style="background:#dc3545;" onclick="window.close()">❌ Cerrar</button>
    </div>

    <div class="header">
        <h2>MINISTERIO DEL PODER POPULAR PARA LA ALIMENTACIÓN</h2>
        <h4>Reporte Global de Trabajadores - SIRCIP-PDVAL</h4>
    </div>

    <div class="control-bar">
        <div>Fecha de Emisión: <?= date('d/m/Y H:i A') ?></div>
        <div class="num-control">N° CONTROL: <?= $num_control ?></div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Cédula</th><th>Nombre</th><th>Apellido</th><th>Sexo</th>
                <th>Cargo</th><th>F. Ingreso</th><th>F. Retiro</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($row['cedula']) ?></td>
                <td><?= htmlspecialchars($row['nombre'] ?? '—') ?></td>
                <td><?= htmlspecialchars($row['apellido'] ?? '—') ?></td>
                <td><?= htmlspecialchars($row['sexo'] ?? '—') ?></td>
                <td><?= htmlspecialchars($row['cargo']) ?></td>
                <td><?= date('d/m/Y', strtotime($row['fecha_ingreso'])) ?></td>
                <td><?= !empty($row['fecha_retiro']) ? date('d/m/Y', strtotime($row['fecha_retiro'])) : 'Activo' ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</body>
</html>