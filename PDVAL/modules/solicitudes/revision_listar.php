<?php
require_once __DIR__ . '/../../config.php';
require_once INCLUDES_PATH . '/protegido.php';
require_once INCLUDES_PATH . '/conexion.php';
require_once INCLUDES_PATH . '/funciones.php';

if (!$conn) die("Error de conexión.");

// Buscamos las que tengan foto (procesadas) o que el estado no sea Recibida
$sql = "SELECT s.*, c.nombre AS comunidad_nombre, m.nombre AS municipio_nombre, p.nombre AS parroquia_nombre
        FROM solicitudes s
        LEFT JOIN comunidades c ON s.comunidad_id = c.id
        LEFT JOIN municipios m ON s.municipio_id = m.id
        LEFT JOIN parroquias p ON s.parroquia_id = p.id
        WHERE s.evidencia_foto IS NOT NULL AND s.evidencia_foto != '' 
        ORDER BY s.created_at DESC";
$result = $conn->query($sql);

include INCLUDES_PATH . '/header.php';
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Historial de Revisiones - PDVAL</title>
    <link href="<?= BASE_URL ?>/assets/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/bootstrap-icons/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/estilos.css">
    <style>
        .btn-sistema { background-color: #d1e7dd; color: #0f5132; border: 1px solid #badbcc; border-radius: 8px; font-weight: 600; display: inline-flex; align-items: center; gap: 6px; padding: 6px 12px; transition: all 0.3s; text-decoration: none; cursor: pointer; font-size: 0.9rem;}
        .btn-sistema:hover { background-color: #badbcc; color: #0f5132; transform: translateY(-2px); }
        
        .btn-accion { display: inline-flex; align-items: center; justify-content: center; height: 32px; min-width: 32px; border-radius: 6px; text-decoration: none; margin: 0 2px; transition: 0.2s; font-size: 1rem; border: 1px solid transparent; background: none; padding: 0 8px;}
        .btn-accion:hover { transform: scale(1.05); }
        
        .btn-pdf { background: #f8d7da; color: #dc3545; border-color: #f5c2c7; }
        .btn-word { background: #cfe2ff; color: #0d6efd; border-color: #b6d4fe; }
        
        .btn-pdf:hover { background: #dc3545; color: #fff; }
        .btn-word:hover { background: #0d6efd; color: #fff; }
    </style>
</head>
<body>
<div class="main-content">
    <div class="form-container" style="max-width: 95% !important; width: 95% !important;">
        
        <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
            <h2 class="mb-0" style="font-weight: 700; color: #0f5132;">Historial de Revisiones</h2>
            <div class="d-flex gap-2 no-print">
                <a href="revision_pdf_global.php" target="_blank" class="btn-sistema"><i class="bi bi-file-earmark-pdf"></i> PDF Global</a>
                <a href="revision_excel.php" class="btn-sistema"><i class="bi bi-file-earmark-excel"></i> Excel Global</a>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered custom-table align-middle">
                <thead style="background-color: #d1e7dd; color: #0f5132;">
                    <tr>
                        <th>Fecha</th>
                        <th>Motivo</th>
                        <th>Ubicación</th>
                        <th class="text-center">Estado</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result && $result->num_rows > 0): ?>
                        <?php while ($d = $result->fetch_assoc()): 
                            // Si el estado está vacío en la BD, le ponemos 'Finalizado' para que se vea bien
                            $estado_mostrar = !empty(trim($d['estado'])) ? trim($d['estado']) : 'Finalizado';
                        ?>
                        <tr>
                            <td><?= date('d-m-Y h:i A', strtotime($d['created_at'])) ?></td>
                            <td><strong><?= htmlspecialchars($d['motivo']) ?></strong></td>
                            <td>
                                <?= htmlspecialchars($d['comunidad_nombre'] ?? '—') ?><br>
                                <small class="text-muted"><?= htmlspecialchars($d['municipio_nombre'] ?? '') ?> - <?= htmlspecialchars($d['parroquia_nombre'] ?? '') ?></small>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-success" style="font-size: 0.8rem; padding: 6px 10px;"><?= htmlspecialchars($estado_mostrar) ?></span>
                            </td>
                            <td class="text-center" style="white-space: nowrap;">
                                <a href="revision_constancia.php?id=<?= $d['id'] ?>" target="_blank" class="btn-accion btn-pdf" title="Constancia PDF">
                                    <i class="bi bi-file-earmark-pdf"></i>
                                </a>
                                <a href="revision_word.php?id=<?= $d['id'] ?>" target="_blank" class="btn-accion btn-word" title="Ficha Word">
                                    <i class="bi bi-file-earmark-word"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="5" class="text-center text-muted" style="padding: 2rem;">No hay revisiones registradas.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>