<?php
// Incluir configuración y funciones
require_once __DIR__ . '/../../config.php';
require_once INCLUDES_PATH . '/funciones.php';
include INCLUDES_PATH . '/header.php';

$busqueda = isset($_GET['cedula']) ? limpiar($_GET['cedula']) : '';
$resultados = [];

if ($busqueda) {
    require_once INCLUDES_PATH . '/conexion.php';
    $sql = "SELECT * FROM ciudadanos WHERE cedula LIKE '%$busqueda%' ORDER BY id DESC";
    $result = $conn->query($sql);
    if ($result && $result->num_rows > 0) {
        $resultados = $result->fetch_all(MYSQLI_ASSOC);
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Centro de Votantes - PDVAL</title>
    <link href="<?= BASE_URL ?>/assets/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/bootstrap-icons/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/estilos.css">
    <link rel="icon" href="<?= BASE_URL ?>/assets/img/icono.png">
</head>
<body>
<div class="main-content">
    <div class="form-container">
        <h2 class="mb-3">Centro de Votantes</h2>

        <!-- Buscador -->
        <form action="" method="GET" class="row g-3 mb-4">
            <div class="col-md-8">
                <label for="cedula" class="form-label">Buscar por Cédula</label>
                <input type="text" class="form-control" id="cedula" name="cedula" placeholder="Ej: V-12.345.678" value="<?= htmlspecialchars($busqueda) ?>">
            </div>
            <div class="col-md-4 d-flex align-items-end">
                <button type="submit" class="btn-guardar w-100" style="min-width: auto;">Buscar</button>
            </div>
        </form>

        <!-- Resultados -->
        <div class="table-responsive">
            <table class="table table-bordered custom-table">
                <thead>
                    <tr>
                        <th>Cédula</th>
                        <th>Nombre</th>
                        <th>Apellido</th>
                        <th>Fecha Nac.</th>
                        <th>Edad</th>
                        <th>Teléfono</th>
                        <th>Dirección</th>
                        <th>Sexo</th>
                        <th class="text-center">Acción</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($busqueda) && !empty($resultados)): ?>
                        <?php foreach ($resultados as $row): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['cedula']) ?></td>
                            <td><?= htmlspecialchars($row['nombre']) ?></td>
                            <td><?= htmlspecialchars($row['apellido']) ?></td>
                            <td><?= $row['fecha_nacimiento'] ?? '—' ?></td>
                            <td><?= $row['edad'] ?? '—' ?></td>
                            <td><?= htmlspecialchars($row['telefono'] ?? '—') ?></td>
                            <td><?= htmlspecialchars($row['direccion'] ?? '—') ?></td>
                            <td><?= $row['sexo'] ?? '—' ?></td>
                            <td class="text-center">
                                <button class="btn-accion btn-modificar" onclick="alert('Funcionalidad en desarrollo')">
                                    <i class="bi bi-check-circle"></i> Registrar Voto
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php elseif (!empty($busqueda)): ?>
                        <tr><td colspan="9" class="text-center">No se encontraron ciudadanos con esa cédula</td></tr>
                    <?php else: ?>
                        <tr><td colspan="9" class="text-center">Ingrese una cédula para buscar un votante</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>