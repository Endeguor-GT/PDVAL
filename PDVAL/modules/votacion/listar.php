<?php
require_once __DIR__ . '/../../config.php';
require_once INCLUDES_PATH . '/conexion.php';
require_once INCLUDES_PATH . '/funciones.php';
include INCLUDES_PATH . '/header.php';

$sql = "SELECT v.*, c.nombre, c.apellido, c.sexo, p.nombre AS proyecto_nombre
        FROM votos v
        LEFT JOIN ciudadanos c ON v.cedula_ciudadano = c.cedula
        LEFT JOIN proyectos_comunitarios p ON v.proyecto_id = p.id
        ORDER BY v.id DESC";
$result = $conn->query($sql);

if (!$result) {
    die("Error en la consulta: " . $conn->error);
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Votos - PDVAL</title>
    <link href="<?= BASE_URL ?>/assets/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/bootstrap-icons/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/estilos.css">
    <link rel="icon" href="<?= BASE_URL ?>/assets/img/icono.png">
</head>
<body>
<div class="main-content">
    <div class="form-container">
        <div class="d-flex justify-content-between align-items-center flex-wrap mb-3">
            <h2 class="mb-0">Registro de Votos</h2>
            <a href="crear.php" class="btn-nuevo">
                <i class="bi bi-plus-circle"></i> Nuevo Voto
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered custom-table">
                <thead>
                    <tr>
                        <th>Cédula</th>
                        <th>Nombre</th>
                        <th>Apellido</th>
                        <th>Proyecto</th>
                        <th>Aprobado</th>
                        <th>Fecha</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result->num_rows > 0): ?>
                        <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['cedula_ciudadano'] ?? '—') ?></td>
                            <td><?= htmlspecialchars($row['nombre'] ?? '—') ?></td>
                            <td><?= htmlspecialchars($row['apellido'] ?? '—') ?></td>
                            <td><?= htmlspecialchars($row['proyecto_nombre'] ?? '—') ?></td>
                            <td>
                                <?php if ($row['aprobado'] == 1): ?>
                                    <span class="badge bg-success">Sí</span>
                                <?php else: ?>
                                    <span class="badge bg-danger">No</span>
                                <?php endif; ?>
                            </td>
                            <td><?= isset($row['fecha_voto']) ? date('d-m-Y H:i', strtotime($row['fecha_voto'])) : '—' ?></td>
                            <td class="text-center">
                                <a href="editar.php?id=<?= $row['id'] ?>" class="btn-accion btn-modificar"><i class="bi bi-pencil"></i></a>
                                <a href="eliminar.php?id=<?= $row['id'] ?>" class="btn-accion btn-eliminar" onclick="return confirm('¿Eliminar este voto?')"><i class="bi bi-trash"></i></a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="7" class="text-center">No hay votos registrados</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>