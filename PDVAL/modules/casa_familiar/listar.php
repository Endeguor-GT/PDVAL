<?php
require_once __DIR__ . '/../../config.php';
include INCLUDES_PATH . '/header.php';
require_once INCLUDES_PATH . '/conexion.php';

// Consulta con JOIN para mostrar el nombre de la comunidad
$sql = "SELECT cf.*, c.comunidad as comunidad_nombre
        FROM casas_familiares cf
        JOIN comunidades c ON cf.comunidad_id = c.id
        ORDER BY cf.id DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Casas Familiares - PDVAL</title>
    <link href="<?= BASE_URL ?>/assets/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/bootstrap-icons/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/estilos.css">
    <link rel="icon" href="<?= BASE_URL ?>/assets/img/icono.png">
</head>
<body>
<div class="main-content">
    <div class="form-container">
        <div class="d-flex justify-content-between align-items-center flex-wrap mb-3">
            <h2 class="mb-0">Casas Familiares</h2>
            <a href="crear.php" class="btn-nuevo">
                <i class="bi bi-plus-circle"></i> Nueva Casa Familiar
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered custom-table">
                <thead>
                    <tr>
                        <th>Comunidad</th>
                        <th>Nombre de Casa</th>
                        <th>Habitantes</th>
                        <th>Municipio</th>
                        <th>Parroquia</th>
                        <th>Vulnerable</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result->num_rows > 0): ?>
                        <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['comunidad_nombre']) ?></td>
                            <td><?= htmlspecialchars($row['nombre']) ?></td> <!-- Cambiado de nombre_casa a nombre -->
                            <td><?= $row['habitantes'] ?></td>
                            <td><?= htmlspecialchars($row['municipio']) ?></td>
                            <td><?= htmlspecialchars($row['parroquia']) ?></td>
                            <td><span class="badge <?= $row['vulnerable'] ? 'bg-success' : 'bg-danger' ?>"><?= $row['vulnerable'] ? 'Sí' : 'No' ?></span></td>
                            <td class="text-center">
                                <a href="editar.php?id=<?= $row['id'] ?>" class="btn-accion btn-modificar"><i class="bi bi-pencil"></i></a>
                                <a href="eliminar.php?id=<?= $row['id'] ?>" class="btn-accion btn-eliminar" onclick="return confirm('¿Eliminar esta casa familiar?')"><i class="bi bi-trash"></i></a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="7" class="text-center">No hay casas familiares registradas</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>