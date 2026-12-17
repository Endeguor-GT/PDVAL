<?php
require_once __DIR__ . '/../../config.php';
require_once INCLUDES_PATH . '/conexion.php';
require_once INCLUDES_PATH . '/funciones.php';
include INCLUDES_PATH . '/header.php';

$sql = "SELECT * FROM motivos ORDER BY created_at DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Motivos - PDVAL</title>
    <link href="<?= BASE_URL ?>/assets/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/bootstrap-icons/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/estilos.css">
    <link rel="icon" href="<?= BASE_URL ?>/assets/img/icono.png">
</head>
<body>
<div class="main-content">
    <div class="form-container">
        <div class="d-flex justify-content-between align-items-center flex-wrap mb-3">
            <h2 class="mb-0">Motivos de Atención al Ciudadano</h2>
            <a href="crear.php" class="btn-nuevo">
                <i class="bi bi-plus-circle"></i> Nuevo Motivo
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered custom-table">
                <thead>
                    <tr>
                        <th>Comunidad</th>
                        <th>Municipio</th>
                        <th>Parroquia</th>
                        <th>Motivo</th>
                        <th>Fecha</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result->num_rows > 0): ?>
                        <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['comunidad'] ?? '—') ?></td>
                            <td><?= htmlspecialchars($row['municipio'] ?? '—') ?></td>
                            <td><?= htmlspecialchars($row['parroquia'] ?? '—') ?></td>
                            <td><?= htmlspecialchars($row['motivo'] ?? '—') ?></td>
                            <td><?= isset($row['created_at']) ? date('d-m-Y H:i', strtotime($row['created_at'])) : '—' ?></td>
                            <td class="text-center">
                                <a href="editar.php?id=<?= $row['id'] ?>" class="btn-accion btn-modificar"><i class="bi bi-pencil"></i></a>
                                <a href="eliminar.php?id=<?= $row['id'] ?>" class="btn-accion btn-eliminar" onclick="return confirm('¿Eliminar este motivo?')"><i class="bi bi-trash"></i></a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="6" class="text-center">No hay motivos registrados</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>