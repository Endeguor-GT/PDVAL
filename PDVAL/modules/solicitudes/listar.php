<?php
require_once __DIR__ . '/../../config.php';
require_once INCLUDES_PATH . '/protegido.php';
require_once INCLUDES_PATH . '/conexion.php';
require_once INCLUDES_PATH . '/funciones.php';
include INCLUDES_PATH . '/header.php';

$sql = "SELECT s.*, c.nombre AS comunidad_nombre, m.nombre AS municipio_nombre, p.nombre AS parroquia_nombre
        FROM solicitudes s
        LEFT JOIN comunidades c ON s.comunidad_id = c.id
        LEFT JOIN municipios m ON s.municipio_id = m.id
        LEFT JOIN parroquias p ON s.parroquia_id = p.id
        ORDER BY s.created_at DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Solicitudes - PDVAL</title>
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
        .btn-edit { background: #fff3cd; color: #ffc107; border-color: #ffecb5; }
        .btn-del { background: #f8d7da; color: #dc3545; border-color: #f5c2c7; cursor: pointer; }
        .btn-atender { background: #e0f2fe; color: #0284c7; border-color: #bae6fd; font-weight: 600; font-size: 0.85rem;}
        
        .btn-edit:hover { background: #ffc107; color: #fff; }
        .btn-del:hover, .btn-pdf:hover { background: #dc3545; color: #fff; }
        .btn-word:hover { background: #0d6efd; color: #fff; }
        .btn-atender:hover { background: #bae6fd; }

        .custom-modal-overlay { display: none; position: fixed; top: 0; left: 0; width: 100vw; height: 100vh; background-color: rgba(0, 0, 0, 0.6); z-index: 99999; justify-content: center; align-items: center; backdrop-filter: blur(3px); }
        .custom-modal-content { background-color: #fff; border-radius: 12px; width: 90%; max-width: 500px; box-shadow: 0 10px 30px rgba(0,0,0,0.3); overflow: hidden; animation: aparecerModal 0.3s ease-out; }
        @keyframes aparecerModal { from { transform: translateY(-20px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
        .custom-modal-header { background-color: #dc3545; color: white; padding: 15px 20px; display: flex; justify-content: space-between; align-items: center; }
        .custom-modal-header h5 { margin: 0; font-weight: 700; font-size: 1.1rem; }
        .custom-modal-close { background: transparent; border: none; color: white; font-size: 1.5rem; cursor: pointer; line-height: 1; }
        .custom-modal-body { padding: 20px; text-align: center; }
        .custom-modal-footer { background-color: #f8f9fa; padding: 15px 20px; border-top: 1px solid #eaeaea; display: flex; justify-content: space-between; }
        .btn-cerrar-custom { background-color: #e2e3e5; color: #333; border: 1px solid #d3d4d5; border-radius: 8px; font-weight: 600; padding: 8px 20px; cursor: pointer; transition: 0.3s; }
        .btn-cerrar-custom:hover { background-color: #d3d4d5; }
        .btn-eliminar-custom { background-color: #dc3545; color: white; border: none; border-radius: 8px; font-weight: 600; padding: 8px 20px; cursor: pointer; transition: 0.3s; text-decoration: none; }
        .btn-eliminar-custom:hover { background-color: #bb2d3b; color: white; }
        .btn-eliminar-custom.disabled { background-color: #e4606d; pointer-events: none; opacity: 0.6; }
    </style>
</head>
<body>
<div class="main-content">
    <div class="form-container" style="max-width: 95% !important; width: 95% !important;">
        
        <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
            <h2 class="mb-0" style="font-weight: 700;">Atención al Ciudadano</h2>
            <div class="d-flex gap-2 no-print">
                <a href="exportar_pdf_global.php" target="_blank" class="btn-sistema"><i class="bi bi-file-earmark-pdf"></i> PDF Global</a>
                <a href="exportar_excel.php" class="btn-sistema"><i class="bi bi-file-earmark-excel"></i> Excel Global</a>
                <a href="crear.php" class="btn-sistema"><i class="bi bi-plus-circle"></i> Nueva Solicitud</a>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered custom-table align-middle">
                <thead style="background-color: #d1e7dd; color: #0f5132;">
                    <tr>
                        <th>Fecha</th>
                        <th>Solicitante / Motivo</th>
                        <th>Ubicación</th>
                        <th class="text-center">Estado</th>
                        <th class="text-center no-print">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result && $result->num_rows > 0): ?>
                        <?php while ($d = $result->fetch_assoc()): 
                            // Limpiamos el estado. Si viene vacío o nulo, lo forzamos a 'Recibida' o 'Finalizado' según si tiene foto.
                            $estado_db = isset($d['estado']) ? trim($d['estado']) : '';
                            $estado = !empty($estado_db) ? $estado_db : (!empty($d['evidencia_foto']) ? 'Finalizado' : 'Recibida');
                        ?>
                        <tr>
                            <td><?= date('d-m-Y h:i A', strtotime($d['created_at'])) ?></td>
                            <td><strong><?= e($d['motivo']) ?></strong></td>
                            <td>
                                <?= e($d['comunidad_nombre'] ?? '—') ?><br>
                                <small class="text-muted"><?= e($d['municipio_nombre'] ?? '') ?> - <?= e($d['parroquia_nombre'] ?? '') ?></small>
                            </td>
                            
                            <td class="text-center">
                                <?php 
                                    $badge = 'bg-secondary';
                                    if ($estado == 'Recibida') $badge = 'bg-warning text-dark';
                                    if ($estado == 'Finalizado') $badge = 'bg-success';
                                ?>
                                <span class="badge <?= $badge ?>" style="font-size: 0.8rem; padding: 6px 10px;"><?= htmlspecialchars($estado) ?></span>
                            </td>

                            <td class="text-center no-print" style="white-space: nowrap;">
                                
                                <?php if ($estado == 'Recibida'): ?>
                                    <a href="revision.php?id=<?= $d['id'] ?>" class="btn-accion btn-atender" title="Atender Solicitud">
                                        <i class="bi bi-arrow-right-circle"></i> Atender
                                    </a>
                                <?php else: ?>
                                    <span class="badge bg-success" style="font-size: 0.85rem; padding: 6px 10px;"><i class="bi bi-check-circle-fill"></i> Completado</span>
                                <?php endif; ?>

                                <a href="constancia.php?id=<?= $d['id'] ?>" target="_blank" class="btn-accion btn-pdf" title="Constancia PDF">
                                    <i class="bi bi-file-earmark-pdf"></i>
                                </a>
                                <a href="exportar_word.php?id=<?= $d['id'] ?>" target="_blank" class="btn-accion btn-word" title="Ficha Word">
                                    <i class="bi bi-file-earmark-word"></i>
                                </a>

                                <a href="editar.php?id=<?= $d['id'] ?>" class="btn-accion btn-edit" title="Editar"><i class="bi bi-pencil"></i></a>
                                
                                <button type="button" class="btn-accion btn-del" onclick="abrirModalEliminar(<?= $d['id'] ?>, '<?= htmlspecialchars($d['motivo']) ?>')" title="Eliminar">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="5" class="text-center text-muted" style="padding: 2rem;">No hay solicitudes registradas.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- MODAL ELIMINAR -->
<div class="custom-modal-overlay" id="miModalEliminar">
    <div class="custom-modal-content">
        <div class="custom-modal-header">
            <h5><i class="bi bi-exclamation-triangle-fill me-2"></i> Confirmar Eliminación</h5>
            <button type="button" class="custom-modal-close" onclick="cerrarModalEliminar()">&times;</button>
        </div>
        <div class="custom-modal-body">
            <p class="mb-3 fs-5">Estás a punto de eliminar la solicitud: <br><strong id="nombreEntidadEliminar" class="text-danger"></strong></p>
            <p class="text-muted mb-2">Para confirmar, escribe la palabra <strong>eliminar</strong> abajo:</p>
            <input type="text" id="inputConfirmarEliminar" class="form-control text-center fs-5" placeholder="Escribe aquí..." autocomplete="off" oninput="verificarPalabraEliminar()" style="border: 1px solid #ced4da; border-radius: 8px; padding: 10px;">
        </div>
        <div class="custom-modal-footer">
            <button type="button" class="btn-cerrar-custom" onclick="cerrarModalEliminar()">Cancelar</button>
            <a href="#" id="btnEjecutarEliminar" class="btn-eliminar-custom disabled"><i class="bi bi-trash"></i> Eliminar</a>
        </div>
    </div>
</div>

<script>
    let urlEliminar = '';
    function abrirModalEliminar(id, nombre) {
        urlEliminar = 'eliminar.php?id=' + id; 
        document.getElementById('nombreEntidadEliminar').textContent = nombre;
        document.getElementById('inputConfirmarEliminar').value = '';
        document.getElementById('btnEjecutarEliminar').classList.add('disabled');
        document.getElementById('btnEjecutarEliminar').setAttribute('href', '#');
        document.getElementById('miModalEliminar').style.display = 'flex';
    }
    function cerrarModalEliminar() { document.getElementById('miModalEliminar').style.display = 'none'; }
    function verificarPalabraEliminar() {
        let palabra = document.getElementById('inputConfirmarEliminar').value.toLowerCase().trim();
        let btn = document.getElementById('btnEjecutarEliminar');
        if (palabra === 'eliminar') {
            btn.classList.remove('disabled');
            btn.setAttribute('href', urlEliminar);
        } else {
            btn.classList.add('disabled');
            btn.setAttribute('href', '#');
        }
    }
    document.getElementById('miModalEliminar').addEventListener('click', function(e) { if (e.target === this) cerrarModalEliminar(); });
</script>
</body>
</html>