<?php
require_once __DIR__ . '/../../config.php';
require_once INCLUDES_PATH . '/protegido.php';
require_once INCLUDES_PATH . '/conexion.php';
require_once INCLUDES_PATH . '/funciones.php';

if (!$conn) die("Error de conexión.");

// --- PROCESO: GUARDAR NUEVO DESPACHO ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'guardar_despacho') {
    validar_csrf($_POST['csrf_token'] ?? '');
    
    $casa_id = intval($_POST['casa_id'] ?? 0);
    $responsable_id = intval($_POST['responsable_id'] ?? 0);
    
    $ton_proteina = floatval($_POST['ton_proteina'] ?? 0);
    $ton_carbohidratos = floatval($_POST['ton_carbohidratos'] ?? 0);
    $ton_granos = floatval($_POST['ton_granos'] ?? 0);
    $ton_hipercalorico = floatval($_POST['ton_hipercalorico'] ?? 0);

    if ($casa_id <= 0) {
        $error = "Debe seleccionar una casa.";
    } elseif ($ton_proteina <= 0 && $ton_carbohidratos <= 0 && $ton_granos <= 0 && $ton_hipercalorico <= 0) {
        $error = "Debe ingresar la cantidad de al menos un insumo mayor a 0 Toneladas.";
    } else {
        // =========================================================
        // VALIDACIÓN DE STOCK (CONECTADO AL ALMACÉN)
        // =========================================================
        $validar_stock = verificar_stock($conn, $ton_proteina, $ton_carbohidratos, $ton_granos, $ton_hipercalorico);
        
        if ($validar_stock !== true) {
            // Si no hay stock, guardamos el mensaje de error
            $error = $validar_stock; 
        } else {
            // Si hay stock, guardamos el despacho
            $stmt = $conn->prepare("INSERT INTO entregas_casas (casa_id, responsable_id, ton_proteina, ton_carbohidratos, ton_granos, ton_hipercalorico) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("iidddd", $casa_id, $responsable_id, $ton_proteina, $ton_carbohidratos, $ton_granos, $ton_hipercalorico);
            
            if ($stmt->execute()) {
                // =========================================================
                // RESTAMOS DEL ALMACÉN LOS INSUMOS DESPACHADOS
                // =========================================================
                descontar_stock($conn, $ton_proteina, $ton_carbohidratos, $ton_granos, $ton_hipercalorico);
                
                redirect('modules/despachos_casas/listar.php');
            } else {
                $error = "Error al guardar el despacho en la base de datos.";
            }
            $stmt->close();
        }
    }
}

include INCLUDES_PATH . '/header.php';

// --- SALIDA: HISTORIAL DE DESPACHOS ---
$sql_despachos = "SELECT e.*, c.nombre_casa, r.nombre AS resp_nombre, r.apellido AS resp_apellido
                  FROM entregas_casas e
                  INNER JOIN casas c ON e.casa_id = c.id
                  LEFT JOIN responsables r ON e.responsable_id = r.id
                  ORDER BY e.fecha_entrega DESC";
$result_despachos = $conn->query($sql_despachos);

// --- PROCESO: DATOS PARA EL MODAL (Cascada) ---
$comunas = $conn->query("SELECT id, nombre FROM comunas ORDER BY nombre");
$comunidades = $conn->query("SELECT id, nombre, comuna_id FROM comunidades ORDER BY nombre");
$casas_modal = $conn->query("SELECT c.id, c.nombre_casa, c.comunidad_id, r.id AS resp_id, r.nombre, r.apellido 
              FROM casas c 
              LEFT JOIN responsables r ON c.id = r.casa_id 
              GROUP BY c.id
              ORDER BY c.nombre_casa");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Despachos a Casas - PDVAL</title>
    <link href="<?= BASE_URL ?>/assets/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/bootstrap-icons/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/estilos.css">
    <style>
        .btn-sistema { background-color: #d1e7dd; color: #0f5132; border: 1px solid #badbcc; border-radius: 8px; font-weight: 600; display: inline-flex; align-items: center; gap: 6px; padding: 6px 12px; transition: all 0.3s; text-decoration: none; cursor: pointer; font-size: 0.9rem;}
        .btn-sistema:hover { background-color: #badbcc; color: #0f5132; transform: translateY(-2px); }
        .btn-accion { display: inline-flex; align-items: center; justify-content: center; width: 32px; height: 32px; border-radius: 6px; text-decoration: none; margin: 0 2px; transition: 0.2s; font-size: 1.1rem; border: 1px solid transparent; background: none; padding: 0;}
        .btn-accion:hover { transform: scale(1.1); }
        .btn-historial { background: #e2e3e5; color: #383d41; border-color: #d6d8db; }
        .btn-avanzar { background: #d1e7dd; color: #0f5132; border-color: #badbcc; width: auto; padding: 0 10px; font-weight: 600; font-size: 0.85rem;}
        .btn-historial:hover { background: #383d41; color: #fff; }
        .btn-avanzar:hover { background: #badbcc; color: #0f5132; }

        /* MODALES */
        .modal-custom-overlay { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.6); z-index: 9999; justify-content: center; align-items: center; }
        .modal-custom-box { background: #fff; width: 95%; max-width: 850px; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.2); display: flex; flex-direction: column; max-height: 90vh; }
        .modal-custom-header { background: #0f5132; color: white; padding: 15px 20px; display: flex; justify-content: space-between; align-items: center; border-radius: 12px 12px 0 0;}
        .modal-custom-header h4 { margin: 0; font-size: 1.2rem; font-weight: bold; }
        .modal-custom-header button { background: none; border: none; color: white; font-size: 1.5rem; cursor: pointer; line-height: 1; }
        .modal-custom-body { padding: 20px; overflow-y: auto; }
        
        .form-label-custom { font-weight: 600; font-size: 0.85rem; color: #444; margin-bottom: 4px; display: block; }
        .form-control-custom { width: 100%; padding: 8px 12px; border: 1px solid #ccc; border-radius: 6px; font-size: 0.9rem; margin-bottom: 10px; }
        .form-control-custom:focus { border-color: #0f5132; outline: none; box-shadow: 0 0 0 3px rgba(15,81,50,0.1); }
        .form-control-custom[readonly] { background-color: #f8f9fa; cursor: not-allowed; }

        .insumo-row { display: flex; align-items: center; justify-content: space-between; background: #f8f9fa; border: 1px solid #e9ecef; border-radius: 8px; padding: 8px 12px; margin-bottom: 8px; }
        .insumo-row label { margin: 0; font-weight: bold; font-size: 0.9rem; }
        .insumo-row input { width: 120px; text-align: center; margin-bottom: 0; }

        .btn-cancel { background: #e9ecef; color: #333; border: none; padding: 8px 16px; border-radius: 6px; font-weight: bold; font-size: 0.9rem; cursor: pointer; transition: 0.2s; }
        .btn-cancel:hover { background: #dde0e3; }
        .btn-save { background: #0f5132; color: white; border: none; padding: 8px 16px; border-radius: 6px; font-weight: bold; font-size: 0.9rem; cursor: pointer; transition: 0.2s; }
        .btn-save:hover { background: #0a3622; }

        .modal-grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        @media (max-width: 768px) { .modal-grid-2 { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
<div class="main-content">
    <div class="form-container" style="max-width: 95% !important; width: 95% !important;">
        
        <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
            <h2 class="mb-0" style="font-weight: 700;">Despachos a Casas de Alimentación</h2>
            <div class="d-flex gap-2 no-print">
                <button type="button" class="btn-sistema" onclick="abrirModalDespacho()">
                    <i class="bi bi-plus-circle"></i> Registrar Despacho
                </button>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered custom-table align-middle">
                <thead style="background-color: #d1e7dd; color: #0f5132;">
                    <tr>
                        <th>Fecha</th><th>Casa</th><th>Responsable</th><th>Insumos</th>
                        <th class="text-center">Estado</th>
                        <th class="text-center no-print">Acciones de Proceso</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result_despachos && $result_despachos->num_rows > 0): ?>
                        <?php while ($d = $result_despachos->fetch_assoc()): ?>
                        <tr>
                            <td><?= date('d-m-Y h:i A', strtotime($d['fecha_entrega'])) ?></td>
                            <td><?= htmlspecialchars($d['nombre_casa']) ?></td>
                            <td><?= htmlspecialchars(($d['resp_nombre'] ?? '') . ' ' . ($d['resp_apellido'] ?? '')) ?></td>
                            <td>
                                <?php
                                $entregados = [];
                                if ($d['ton_proteina'] > 0) $entregados[] = "Proteína: " . number_format($d['ton_proteina'], 2, ',', '.') . " Ton";
                                if ($d['ton_carbohidratos'] > 0) $entregados[] = "Carbohidratos: " . number_format($d['ton_carbohidratos'], 2, ',', '.') . " Ton";
                                if ($d['ton_granos'] > 0) $entregados[] = "Granos: " . number_format($d['ton_granos'], 2, ',', '.') . " Ton";
                                if ($d['ton_hipercalorico'] > 0) $entregados[] = "Hipercalórico: " . number_format($d['ton_hipercalorico'], 2, ',', '.') . " Ton";
                                echo implode('<br>', $entregados);
                                ?>
                            </td>
                            
                            <td class="text-center">
                                <?php 
                                    $estado = $d['estado'];
                                    $badge = 'bg-secondary';
                                    if ($estado == 'En revision') $badge = 'bg-warning text-dark';
                                    if ($estado == 'Aprobado') $badge = 'bg-primary';
                                    if ($estado == 'Procesando') $badge = 'bg-info text-dark';
                                    if ($estado == 'Finalizado') $badge = 'bg-success';
                                ?>
                                <span class="badge <?= $badge ?>" style="font-size: 0.8rem; padding: 6px 10px;"><?= htmlspecialchars($estado) ?></span>
                            </td>

                            <td class="text-center no-print" style="white-space: nowrap;">
                                <?php 
                                    $siguiente = '';
                                    if ($estado == 'Creado') $siguiente = 'En revision';
                                    elseif ($estado == 'En revision') $siguiente = 'Aprobado';
                                    elseif ($estado == 'Aprobado') $siguiente = 'Procesando';
                                    elseif ($estado == 'Procesando') $siguiente = 'Finalizado';

                                    if ($siguiente !== ''): 
                                ?>
                                    <form action="<?= BASE_URL ?>/modules/cambiar_estado.php" method="POST" style="display:inline;">
                                        <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                                        <input type="hidden" name="tabla" value="entregas_casas">
                                        <input type="hidden" name="registro_id" value="<?= $d['id'] ?>">
                                        <input type="hidden" name="nuevo_estado" value="<?= $siguiente ?>">
                                        <button type="submit" class="btn-accion btn-avanzar" onclick="return confirm('¿Mover a estado: <?= $siguiente ?>?')" title="Avanzar a <?= $siguiente ?>">
                                            <i class="bi bi-arrow-right-circle"></i> Avanzar
                                        </button>
                                    </form>
                                <?php endif; ?>

                                <button type="button" class="btn-accion btn-historial" onclick="verAuditoria(<?= $d['id'] ?>, 'entregas_casas')" title="Ver Historial">
                                    <i class="bi bi-clock-history"></i>
                                </button>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="6" class="text-center text-muted" style="padding: 2rem;">No hay despachos registrados aún.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </div>
</div>

<!-- MODAL REGISTRAR DESPACHO -->
<div id="modalDespachoOverlay" class="modal-custom-overlay">
    <div class="modal-custom-box">
        <div class="modal-custom-header">
            <h4><i class="bi bi-box-seam"></i> Registrar Despacho</h4>
            <button type="button" onclick="cerrarModalDespacho()">&times;</button>
        </div>
        <div class="modal-custom-body">
            
            <!-- MENSAJE DE ERROR DENTRO DEL MODAL (LÍMITE EXCEDIDO) -->
            <?php if (isset($error)): ?>
                <div class="alert alert-danger shadow-sm border-danger mb-4">
                    <i class="bi bi-exclamation-triangle-fill fs-5"></i> <strong>¡Atención!</strong> <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form action="" method="POST">
                <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                <input type="hidden" name="action" value="guardar_despacho">
                
                <div class="modal-grid-2">
                    <!-- Columna Izquierda: Filtros y Selección -->
                    <div>
                        <div>
                            <label class="form-label-custom">1. Comuna (Filtro)</label>
                            <select id="selectComuna" class="form-control-custom" onchange="filtrarComunidades()">
                                <option value="">Todas las comunas...</option>
                                <?php while($c = $comunas->fetch_assoc()): ?>
                                    <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['nombre']) ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>

                        <div>
                            <label class="form-label-custom">2. Comunidad (Filtro)</label>
                            <select id="selectComunidad" class="form-control-custom" onchange="filtrarCasas()">
                                <option value="">Todas las comunidades...</option>
                                <?php while($co = $comunidades->fetch_assoc()): ?>
                                    <option value="<?= $co['id'] ?>" data-comuna="<?= $co['comuna_id'] ?>"><?= htmlspecialchars($co['nombre']) ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>

                        <div>
                            <label class="form-label-custom">3. Seleccione la Casa</label>
                            <select name="casa_id" id="selectCasa" class="form-control-custom" required onchange="actualizarResponsable()">
                                <option value="">Seleccione una casa...</option>
                                <?php 
                                if ($casas_modal && $casas_modal->num_rows > 0) {
                                    while($ca = $casas_modal->fetch_assoc()) {
                                        $nombre_resp = ($ca['nombre'] ?? '') . ' ' . ($ca['apellido'] ?? '');
                                        echo "<option value='{$ca['id']}' data-comunidad='{$ca['comunidad_id']}' data-resp-id='{$ca['resp_id']}' data-resp-nombre='{$nombre_resp}'>{$ca['nombre_casa']}</option>";
                                    }
                                }
                                ?>
                            </select>
                        </div>

                        <div>
                            <label class="form-label-custom">Responsable Asignado</label>
                            <input type="text" id="nombreResponsable" class="form-control-custom" readonly style="background: #f0f0f0;" placeholder="Seleccione una casa...">
                            <input type="hidden" name="responsable_id" id="idResponsable">
                        </div>
                    </div>

                    <!-- Columna Derecha: Insumos -->
                    <div>
                        <label class="form-label-custom mt-2">Insumos a Entregar (Toneladas)</label>
                        
                        <div class="insumo-row">
                            <label style="color: #0d6efd;"><i class="bi bi-egg-fried"></i> Proteína</label>
                            <input type="number" step="0.01" name="ton_proteina" class="form-control-custom" placeholder="0.00" min="0">
                        </div>
                        
                        <div class="insumo-row">
                            <label style="color: #fd7e14;"><i class="bi bi-basket"></i> Carbohidratos</label>
                            <input type="number" step="0.01" name="ton_carbohidratos" class="form-control-custom" placeholder="0.00" min="0">
                        </div>
                        
                        <div class="insumo-row">
                            <label style="color: #198754;"><i class="bi bi-basket2"></i> Granos</label>
                            <input type="number" step="0.01" name="ton_granos" class="form-control-custom" placeholder="0.00" min="0">
                        </div>
                        
                        <div class="insumo-row">
                            <label style="color: #6f42c1;"><i class="bi bi-cup-hot"></i> Hipercalórico</label>
                            <input type="number" step="0.01" name="ton_hipercalorico" class="form-control-custom" placeholder="0.00" min="0">
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4">
                    <button type="button" class="btn-cancel" onclick="cerrarModalDespacho()">Cancelar</button>
                    <button type="submit" class="btn-save"><i class="bi bi-floppy"></i> Guardar Despacho</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL AUDITORÍA -->
<div id="modalAuditoriaOverlay" class="modal-custom-overlay">
    <div class="modal-custom-box" style="max-width: 600px;">
        <div class="modal-custom-header">
            <h4><i class="bi bi-clock-history"></i> Historial de Cambios</h4>
            <button type="button" onclick="cerrarModalAuditoria()">&times;</button>
        </div>
        <div class="modal-custom-body" id="auditoriaContent">
            <div class="text-center py-4"><div class="spinner-border text-success" role="status"></div></div>
        </div>
    </div>
</div>

<script>
    let allComunidades = [];
    let allCasas = [];

    document.addEventListener('DOMContentLoaded', function() {
        allComunidades = Array.from(document.querySelectorAll('#selectComunidad option[data-comuna]'));
        allCasas = Array.from(document.querySelectorAll('#selectCasa option[data-comunidad]'));

        const modalDespacho = document.getElementById('modalDespachoOverlay');
        window.abrirModalDespacho = function() { modalDespacho.style.display = 'flex'; }
        window.cerrarModalDespacho = function() { modalDespacho.style.display = 'none'; }
        modalDespacho.addEventListener('click', function(e) { if (e.target === modalDespacho) window.cerrarModalDespacho(); });

        const modalAuditoria = document.getElementById('modalAuditoriaOverlay');
        window.cerrarModalAuditoria = function() { modalAuditoria.style.display = 'none'; }
        modalAuditoria.addEventListener('click', function(e) { if (e.target === modalAuditoria) window.cerrarModalAuditoria(); });

        // SI HAY UN ERROR (LÍMITE EXCEDIDO), VOLVEMOS A ABRIR EL MODAL AUTOMÁTICAMENTE
        <?php if (isset($error)): ?>
            abrirModalDespacho();
        <?php endif; ?>
    });

    function filtrarComunidades() {
        const idComuna = document.getElementById('selectComuna').value;
        const selectComunidad = document.getElementById('selectComunidad');
        selectComunidad.innerHTML = '<option value="">Todas las comunidades...</option>';
        allComunidades.forEach(opt => {
            if (!idComuna || opt.getAttribute('data-comuna') === idComuna) selectComunidad.appendChild(opt.cloneNode(true));
        });
        filtrarCasas();
    }

    function filtrarCasas() {
        const idComunidad = document.getElementById('selectComunidad').value;
        const selectCasa = document.getElementById('selectCasa');
        selectCasa.innerHTML = '<option value="">Seleccione una casa...</option>';
        allCasas.forEach(opt => {
            if (!idComunidad || opt.getAttribute('data-comunidad') === idComunidad) selectCasa.appendChild(opt.cloneNode(true));
        });
        actualizarResponsable();
    }

    function actualizarResponsable() {
        const selectCasa = document.getElementById('selectCasa');
        const option = selectCasa.options[selectCasa.selectedIndex];
        
        if (option.value) {
            document.getElementById('nombreResponsable').value = option.getAttribute('data-resp-nombre') || 'Sin responsable asignado';
            document.getElementById('idResponsable').value = option.getAttribute('data-resp-id') || '';
        } else {
            document.getElementById('nombreResponsable').value = '';
            document.getElementById('idResponsable').value = '';
        }
    }

    function verAuditoria(id_registro, tabla) {
        document.getElementById('modalAuditoriaOverlay').style.display = 'flex';
        const content = document.getElementById('auditoriaContent');
        content.innerHTML = '<div class="text-center py-4"><div class="spinner-border text-success" role="status"></div></div>';
        fetch(`<?= BASE_URL ?>/modules/obtener_auditoria.php?id=${id_registro}&tabla=${tabla}`)
            .then(res => res.text())
            .then(html => { content.innerHTML = html; })
            .catch(err => { content.innerHTML = '<div class="alert alert-danger">Error al cargar el historial.</div>'; });
    }
</script>
</body>
</html>