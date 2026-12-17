<?php
require_once __DIR__ . '/../../config.php';
require_once INCLUDES_PATH . '/protegido.php';
require_once INCLUDES_PATH . '/conexion.php';
require_once INCLUDES_PATH . '/funciones.php';

if (!$conn) die("Error de conexión.");

// Unimos todos los despachos del sistema
$sql = "
    SELECT fecha_entrega, 'Casas' AS modulo, ton_proteina, ton_carbohidratos, ton_granos, ton_hipercalorico, estado FROM entregas_casas
    UNION ALL
    SELECT fecha_entrega, 'CNAE' AS modulo, ton_proteina, ton_carbohidratos, ton_granos, ton_hipercalorico, estado FROM despacho_alimentos
    UNION ALL
    SELECT fecha_entrega, 'Comunidades' AS modulo, ton_proteina, ton_carbohidratos, ton_granos, ton_hipercalorico, estado FROM entregas_comunidades
    UNION ALL
    SELECT fecha_entrega, 'Comunas' AS modulo, ton_proteina, ton_carbohidratos, ton_granos, ton_hipercalorico, estado FROM entregas_comunas
    UNION ALL
    SELECT fecha_entrega, 'Misiones' AS modulo, ton_proteina, ton_carbohidratos, ton_granos, ton_hipercalorico, estado FROM entregas_misiones
    ORDER BY fecha_entrega DESC
";
$result = $conn->query($sql);

include INCLUDES_PATH . '/header.php';
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Historial de Despachos - Almacén</title>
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
            <h2 class="mb-0" style="font-weight: 700; color: #0f5132;">Historial de Despachos (Salidas de Almacén)</h2>
            <div class="d-flex gap-2 no-print">
                <a href="listar.php" class="btn-sistema"><i class="bi bi-arrow-left"></i> Volver al Almacén</a>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered custom-table align-middle" style="font-size: 0.85rem;">
                <thead style="background-color: #d1e7dd; color: #0f5132;">
                    <tr>
                        <th>Fecha / Hora</th>
                        <th>Módulo</th>
                        <th class="text-center">Proteína</th>
                        <th class="text-center">Carbohidratos</th>
                        <th class="text-center">Granos</th>
                        <th class="text-center">Hipercalórico</th>
                        <th class="text-center">Estado</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result && $result->num_rows > 0): ?>
                        <?php while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= date('d-m-Y h:i A', strtotime($row['fecha_entrega'])) ?></td>
                            <td><span class="badge bg-secondary"><?= htmlspecialchars($row['modulo']) ?></span></td>
                            <td class="text-center <?= $row['ton_proteina'] > 0 ? 'fw-bold' : 'text-muted' ?>"><?= number_format($row['ton_proteina'], 2, ',', '.') ?> Ton</td>
                            <td class="text-center <?= $row['ton_carbohidratos'] > 0 ? 'fw-bold' : 'text-muted' ?>"><?= number_format($row['ton_carbohidratos'], 2, ',', '.') ?> Ton</td>
                            <td class="text-center <?= $row['ton_granos'] > 0 ? 'fw-bold' : 'text-muted' ?>"><?= number_format($row['ton_granos'], 2, ',', '.') ?> Ton</td>
                            <td class="text-center <?= $row['ton_hipercalorico'] > 0 ? 'fw-bold' : 'text-muted' ?>"><?= number_format($row['ton_hipercalorico'], 2, ',', '.') ?> Ton</td>
                            <td class="text-center">
                                <?php 
                                    $estado = $row['estado'];
                                    $badge = 'bg-secondary';
                                    if ($estado == 'Finalizado') $badge = 'bg-success';
                                    if ($estado == 'Creado') $badge = 'bg-warning text-dark';
                                ?>
                                <span class="badge <?= $badge ?>"><?= htmlspecialchars($estado) ?></span>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="7" class="text-center text-muted py-4">No hay movimientos registrados aún.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>