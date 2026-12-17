<?php
require_once __DIR__ . '/../../config.php';
require_once INCLUDES_PATH . '/conexion.php';
require_once INCLUDES_PATH . '/funciones.php';
include INCLUDES_PATH . '/header.php';

$sql = "SELECT p.*, m.nombre AS municipio_nombre, pa.nombre AS parroquia_nombre
        FROM proyectos_comunitarios p
        LEFT JOIN municipios m ON p.municipio_id = m.id
        LEFT JOIN parroquias pa ON p.parroquia_id = pa.id
        ORDER BY p.id DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Proyectos Comunitarios - PDVAL</title>
    <link href="<?= BASE_URL ?>/assets/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/bootstrap-icons/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/estilos.css">
    <style>
        .btn-sistema { background-color: #d1e7dd; color: #0f5132; border: 1px solid #badbcc; border-radius: 8px; font-weight: 600; display: inline-flex; align-items: center; gap: 6px; padding: 6px 12px; transition: all 0.3s; text-decoration: none; cursor: pointer; font-size: 0.9rem;}
        .btn-sistema:hover { background-color: #badbcc; color: #0f5132; transform: translateY(-2px); }
        .btn-accion { display: inline-flex; align-items: center; justify-content: center; width: 32px; height: 32px; border-radius: 6px; text-decoration: none; margin: 0 2px; transition: 0.2s; font-size: 1.1rem; border: 1px solid transparent;}
        .btn-accion:hover { transform: scale(1.1); }
        .btn-edit { background: #fff3cd; color: #ffc107; border-color: #ffecb5; }
        .btn-del { background: #f8d7da; color: #dc3545; border-color: #f5c2c7; }
        .btn-edit:hover { background: #ffc107; color: #fff; }
        .btn-del:hover { background: #dc3545; color: #fff; }
    </style>
</head>
<body>
<div class="main-content">
    <div class="form-container">
        <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
            <h2 class="mb-0" style="font-weight: 700;">Proyectos Comunitarios</h2>
            <div class="d-flex gap-2 no-print">
                <a href="crear.php" class="btn-sistema"><i class="bi bi-plus-circle"></i> Nuevo Proyecto</a>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered custom-table">
                <thead>
                    <tr>
                        <th>Nombre del Proyecto</th><th>Municipio</th><th>Parroquia</th>
                        <th class="text-center">Estado</th>
                        <th class="text-center no-print">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result && $result->num_rows > 0): ?>
                        <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['nombre']) ?></td>
                            <td><?= htmlspecialchars($row['municipio_nombre'] ?? '—') ?></td>
                            <td><?= htmlspecialchars($row['parroquia_nombre'] ?? '—') ?></td>
                            <td class="text-center">
                                <span class="badge <?= $row['estado'] == 'Aprobado' ? 'bg-success' : ($row['estado'] == 'Denegado' ? 'bg-danger' : 'bg-warning text-dark') ?>">
                                    <?= $row['estado'] ?>
                                </span>
                            </td>
                            <td class="text-center no-print" style="white-space: nowrap;">
                                <a href="editar.php?id=<?= $row['id'] ?>" class="btn-accion btn-edit" title="Editar"><i class="bi bi-pencil"></i></a>
                                <a href="eliminar.php?id=<?= $row['id'] ?>" class="btn-accion btn-del" onclick="return confirm('¿Eliminar este proyecto?')" title="Eliminar"><i class="bi bi-trash"></i></a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="5" class="text-center text-muted" style="padding: 2rem;">No hay proyectos registrados.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>