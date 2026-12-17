<?php
require_once __DIR__ . '/../../config.php';
require_once INCLUDES_PATH . '/protegido.php';
require_once INCLUDES_PATH . '/conexion.php';
require_once INCLUDES_PATH . '/funciones.php';

if (!$conn) die("Error de conexión.");

// Traemos todas las entradas registradas
$sql = "SELECT * FROM almacen_entradas ORDER BY fecha DESC";
$result = $conn->query($sql);

include INCLUDES_PATH . '/header.php';
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Historial de Entregas al Almacén - PDVAL</title>
    <link href="<?= BASE_URL ?>/assets/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/bootstrap-icons/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/estilos.css">
    <style>
        .btn-sistema { background-color: #d1e7dd; color: #0f5132; border: 1px solid #badbcc; border-radius: 8px; font-weight: 600; display: inline-flex; align-items: center; gap: 6px; padding: 6px 12px; transition: all 0.3s; text-decoration: none; cursor: pointer; font-size: 0.9rem;}
        .btn-sistema:hover { background-color: #badbcc; color: #0f5132; transform: translateY(-2px); }
    </style>
</head>
<body>
<div class="main-content">
    <div class="form-container" style="max-width: 95% !important; width: 95% !important;">
        
        <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
            <h2 class="mb-0" style="font-weight: 700; color: #0f5132;">Historial de Entregas al Almacén</h2>
            <div class="d-flex gap-2 no-print">
                <a href="listar.php" class="btn-sistema"><i class="bi bi-arrow-left"></i> Volver al Almacén</a>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered custom-table align-middle text-center" style="font-size: 0.9rem;">
                <thead style="background-color: #d1e7dd; color: #0f5132;">
                    <tr>
                        <th>Fecha / Hora</th>
                        <th>Proteína (Ton)</th>
                        <th>Carbohidratos (Ton)</th>
                        <th>Granos (Ton)</th>
                        <th>Hipercalórico (Ton)</th>
                        <th>Observación</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result && $result->num_rows > 0): ?>
                        <?php while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= date('d-m-Y h:i A', strtotime($row['fecha'])) ?></td>
                            <td class="<?= $row['ton_proteina'] > 0 ? 'fw-bold text-success' : 'text-muted' ?>">
                                <?= $row['ton_proteina'] > 0 ? '+ ' . number_format($row['ton_proteina'], 2, ',', '.') : '—' ?>
                            </td>
                            <td class="<?= $row['ton_carbohidratos'] > 0 ? 'fw-bold text-success' : 'text-muted' ?>">
                                <?= $row['ton_carbohidratos'] > 0 ? '+ ' . number_format($row['ton_carbohidratos'], 2, ',', '.') : '—' ?>
                            </td>
                            <td class="<?= $row['ton_granos'] > 0 ? 'fw-bold text-success' : 'text-muted' ?>">
                                <?= $row['ton_granos'] > 0 ? '+ ' . number_format($row['ton_granos'], 2, ',', '.') : '—' ?>
                            </td>
                            <td class="<?= $row['ton_hipercalorico'] > 0 ? 'fw-bold text-success' : 'text-muted' ?>">
                                <?= $row['ton_hipercalorico'] > 0 ? '+ ' . number_format($row['ton_hipercalorico'], 2, ',', '.') : '—' ?>
                            </td>
                            <td><?= htmlspecialchars($row['observacion'] ?? '—') ?></td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="6" class="text-center text-muted py-4">No hay entradas de insumos registradas aún.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>