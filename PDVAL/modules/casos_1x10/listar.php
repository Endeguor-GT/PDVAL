<?php
require_once __DIR__ . '/../../config.php';
require_once INCLUDES_PATH . '/conexion.php';
require_once INCLUDES_PATH . '/funciones.php';
include INCLUDES_PATH . '/header.php';

$sql = "SELECT c.*, m.nombre AS municipio_nombre, p.nombre AS parroquia_nombre
        FROM casos_1x10 c
        LEFT JOIN municipios m ON c.municipio_id = m.id
        LEFT JOIN parroquias p ON c.parroquia_id = p.id
        ORDER BY c.id DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Casos 1x10 - PDVAL</title>
    <link href="<?= BASE_URL ?>/assets/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/bootstrap-icons/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/estilos.css">
    <link rel="icon" href="<?= BASE_URL ?>/assets/img/icono.png">
</head>
<body>
<div class="main-content">
    <div class="form-container">
        <div class="d-flex justify-content-between align-items-center flex-wrap mb-3">
            <h2 class="mb-0">Casos y Solicitudes 1x10</h2>
            <a href="crear.php" class="btn-nuevo">
                <i class="bi bi-plus-circle"></i> Nuevo Caso 1x10
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered custom-table">
                <thead>
                    <tr>
                        <th>Código / Folio</th>
                        <th>Líder / Nombre del Caso</th>
                        <th>Municipio</th>
                        <th>Parroquia</th>
                        <th>Estatus</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result && $result->num_rows > 0): ?>
                        <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['codigo_folio'] ?? '—') ?></td>
                            <td><?= htmlspecialchars($row['nombre_caso']) ?></td>
                            <td><?= htmlspecialchars($row['municipio_nombre'] ?? '—') ?></td>
                            <td><?= htmlspecialchars($row['parroquia_nombre'] ?? '—') ?></td>
                            <td>
                                <?php
                                    $badge = 'bg-warning';
                                    if ($row['estatus'] == 'Aprobado') $badge = 'bg-success';
                                    elseif ($row['estatus'] == 'Denegado') $badge = 'bg-danger';
                                    elseif ($row['estatus'] == 'En Proceso') $badge = 'bg-info';
                                ?>
                                <span class="badge <?= $badge ?>"><?= $row['estatus'] ?></span>
                            </td>
                            <td class="text-center">
                                <a href="editar.php?id=<?= $row['id'] ?>" class="btn-accion btn-modificar"><i class="bi bi-pencil"></i></a>
                                <a href="eliminar.php?id=<?= $row['id'] ?>" class="btn-accion btn-eliminar" onclick="return confirm('¿Eliminar este caso?')"><i class="bi bi-trash"></i></a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="6" class="text-center">No hay casos 1x10 registrados</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>