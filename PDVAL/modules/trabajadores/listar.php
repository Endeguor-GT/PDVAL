<?php
require_once __DIR__ . '/../../config.php';
require_once INCLUDES_PATH . '/conexion.php';
require_once INCLUDES_PATH . '/funciones.php';
include INCLUDES_PATH . '/header.php';

$sql = "SELECT t.*, c.nombre, c.apellido, c.sexo 
        FROM trabajadores t 
        LEFT JOIN ciudadanos c ON t.cedula = c.cedula 
        ORDER BY t.id DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Trabajadores - PDVAL</title>
    <link href="<?= BASE_URL ?>/assets/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/bootstrap-icons/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/estilos.css">
    <style>
        .btn-sistema { background-color: #d1e7dd; color: #0f5132; border: 1px solid #badbcc; border-radius: 8px; font-weight: 600; display: inline-flex; align-items: center; gap: 6px; padding: 6px 12px; transition: all 0.3s; text-decoration: none; cursor: pointer; font-size: 0.9rem;}
        .btn-sistema:hover { background-color: #badbcc; color: #0f5132; transform: translateY(-2px); }
        
        .btn-accion { display: inline-flex; align-items: center; justify-content: center; width: 32px; height: 32px; border-radius: 6px; text-decoration: none; margin: 0 2px; transition: 0.2s; font-size: 1.1rem; border: 1px solid transparent;}
        .btn-accion:hover { transform: scale(1.1); }
        
        .btn-pdf { background: #f8d7da; color: #dc3545; border-color: #f5c2c7; }
        .btn-word { background: #cfe2ff; color: #0d6efd; border-color: #b6d4fe; }
        .btn-edit { background: #fff3cd; color: #ffc107; border-color: #ffecb5; }
        .btn-del { background: #f8d7da; color: #dc3545; border-color: #f5c2c7; }
        
        .btn-edit:hover { background: #ffc107; color: #fff; }
        .btn-del:hover, .btn-pdf:hover { background: #dc3545; color: #fff; }
        .btn-word:hover { background: #0d6efd; color: #fff; }
    </style>
</head>
<body>
<div class="main-content">
    <div class="form-container">
        
        <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
            <h2 class="mb-0" style="font-weight: 700;">Trabajadores</h2>
            
            <div class="d-flex gap-2 no-print">
                <a href="exportar_pdf_global.php" target="_blank" class="btn-sistema no-loader">
                    <i class="bi bi-file-earmark-pdf text-danger"></i> PDF Global
                </a>
                <a href="exportar_excel.php" class="btn-sistema no-loader">
                    <i class="bi bi-file-earmark-excel text-success"></i> Excel Global
                </a>
                <a href="crear.php" class="btn-sistema">
                    <i class="bi bi-plus-circle"></i> Nuevo Trabajador
                </a>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered custom-table">
                <thead>
                    <tr>
                        <th>Cédula</th><th>Nombre</th><th>Apellido</th><th>Sexo</th>
                        <th>Cargo</th><th>F. Ingreso</th><th>F. Retiro</th>
                        <th class="text-center no-print">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result && $result->num_rows > 0): ?>
                        <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['cedula']) ?></td>
                            <td><?= htmlspecialchars($row['nombre'] ?? '—') ?></td>
                            <td><?= htmlspecialchars($row['apellido'] ?? '—') ?></td>
                            <td><?= htmlspecialchars($row['sexo'] ?? '—') ?></td>
                            <td><?= htmlspecialchars($row['cargo']) ?></td>
                            <td><?= date('d-m-Y', strtotime($row['fecha_ingreso'])) ?></td>
                            <td><?= !empty($row['fecha_retiro']) ? date('d-m-Y', strtotime($row['fecha_retiro'])) : 'Activo' ?></td>
                            <td class="text-center no-print" style="white-space: nowrap;">
                                <a href="constancia.php?id=<?= $row['id'] ?>" target="_blank" class="btn-accion btn-pdf" title="Constancia PDF">
                                    <i class="bi bi-file-earmark-pdf"></i>
                                </a>
                                <a href="exportar_word.php?id=<?= $row['id'] ?>" class="btn-accion btn-word" title="Ficha Word">
                                    <i class="bi bi-file-earmark-word"></i>
                                </a>
                                <a href="editar.php?id=<?= $row['id'] ?>" class="btn-accion btn-edit" title="Editar">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="eliminar.php?id=<?= $row['id'] ?>" class="btn-accion btn-del" onclick="return confirm('¿Eliminar este trabajador?')" title="Eliminar">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="8" class="text-center text-muted" style="padding: 2rem;"><i class="bi bi-briefcase" style="font-size: 2.5rem; display: block; margin-bottom: 10px; opacity: 0.5;"></i>No hay trabajadores registrados.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>