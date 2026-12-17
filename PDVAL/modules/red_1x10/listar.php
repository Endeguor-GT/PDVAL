<?php
require_once __DIR__ . '/../../config.php';
require_once INCLUDES_PATH . '/protegido.php';
require_once INCLUDES_PATH . '/conexion.php';
require_once INCLUDES_PATH . '/funciones.php';

if (!$conn) die("Error de conexión.");

// ==========================================
// PROCESOS AJAX
// ==========================================
if (isset($_POST['action'])) {
    header('Content-Type: application/json; charset=utf-8');
    
    // 1. Guardar un nuevo integrante
    if ($_POST['action'] === 'guardar_integrante') {
        $red_id = intval($_POST['red_1x10_id'] ?? 0);
        $cedula = limpiar($_POST['cedula'] ?? '');
        $eleccion = intval($_POST['eleccion'] ?? 0); 
        
        if (empty($cedula) || empty($eleccion) || $red_id <= 0) {
            echo json_encode(['success' => false, 'error' => 'Datos incompletos.']); exit;
        }

        // Verificar si ya existe en la misma elección
        $check = $conn->query("SELECT id FROM red_1x10_integrantes WHERE red_1x10_id = $red_id AND cedula = '$cedula' AND proyecto_id = $eleccion");
        if ($check->num_rows > 0) {
            echo json_encode(['success' => false, 'error' => 'Esta cédula ya está registrada para esta elección.']); exit;
        }

        try {
            $stmt = $conn->prepare("INSERT INTO red_1x10_integrantes (red_1x10_id, cedula, proyecto_id, voto) VALUES (?, ?, ?, 0)");
            $stmt->bind_param("isi", $red_id, $cedula, $eleccion);
            
            if ($stmt->execute()) {
                echo json_encode(['success' => true, 'id' => $stmt->insert_id]); 
            } else {
                echo json_encode(['success' => false, 'error' => 'Error al guardar en BD.']);
            }
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'error' => 'Error BD: ' . $e->getMessage()]);
        }
        exit;
    }

    // 2. Obtener integrantes guardados (Hacemos JOIN para traer el nombre de la elección)
    if ($_POST['action'] === 'obtener_integrantes') {
        $red_id = intval($_POST['red_1x10_id'] ?? 0);
        $res = $conn->query("SELECT i.id, i.cedula, i.proyecto_id, i.voto, e.nombre AS eleccion_nombre 
                             FROM red_1x10_integrantes i 
                             LEFT JOIN elecciones e ON i.proyecto_id = e.id 
                             WHERE i.red_1x10_id = $red_id ORDER BY i.id ASC");
        
        $integrantes = [];
        while($row = $res->fetch_assoc()) {
            $integrantes[] = $row;
        }
        echo json_encode(['success' => true, 'data' => $integrantes]); exit;
    }

    // 3. Actualizar voto
    if ($_POST['action'] === 'actualizar_voto') {
        $id = intval($_POST['id'] ?? 0);
        $voto = intval($_POST['voto'] ?? 0); 
        
        $stmt = $conn->prepare("UPDATE red_1x10_integrantes SET voto = ? WHERE id = ?");
        $stmt->bind_param("ii", $voto, $id);
        
        if ($stmt->execute()) {
            echo json_encode(['success' => true]); 
        } else {
            echo json_encode(['success' => false, 'error' => 'Error al actualizar voto.']);
        }
        exit;
    }
}

// ==========================================
// CONSULTAS PARA LA VISTA
// ==========================================
// Consulta principal
$sql = "SELECT r.*, m.nombre AS municipio_nombre,
        (SELECT COUNT(*) FROM red_1x10_integrantes WHERE red_1x10_id = r.id) as total_integrantes,
        (SELECT COUNT(*) FROM red_1x10_integrantes WHERE red_1x10_id = r.id AND voto = 1) as votos_si,
        (SELECT COUNT(*) FROM red_1x10_integrantes WHERE red_1x10_id = r.id AND voto = 0) as votos_no
        FROM red_1x10 r 
        LEFT JOIN municipios m ON r.municipio_id = m.id 
        ORDER BY r.id DESC";
$result = $conn->query($sql);

// Consulta para el select de elecciones en el modal
$elecciones = $conn->query("SELECT id, nombre FROM elecciones ORDER BY nombre");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Red 1x10 - PDVAL</title>
    <link href="<?= BASE_URL ?>/assets/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/bootstrap-icons/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/estilos.css">
    <style>
        .form-container h2 { font-weight: 700; color: #1a5336; }
        .btn-top { background-color: #d1e7dd; color: #0f5132; border: 1px solid #badbcc; border-radius: 8px; font-weight: 600; display: inline-flex; align-items: center; gap: 6px; padding: 6px 12px; transition: all 0.3s; text-decoration: none; cursor: pointer; font-size: 0.9rem; }
        .btn-top:hover { background-color: #badbcc; color: #0f5132; transform: translateY(-2px); }
        .btn-accion { display: inline-flex; align-items: center; justify-content: center; height: 32px; min-width: 32px; border-radius: 6px; text-decoration: none; margin: 0 2px; transition: 0.2s; font-size: 1rem; border: 1px solid transparent; padding: 0 8px; background: none; }
        .btn-accion:hover { transform: scale(1.05); }
        .btn-ojo { background: #e0f2fe; color: #0284c7; border-color: #bae6fd; }
        .btn-pdf { background: #f8d7da; color: #dc3545; border-color: #f5c2c7; }
        .btn-revision { background: #d1e7dd; color: #0f5132; border-color: #badbcc; font-size: 0.85rem; font-weight: 600; padding: 0 12px; gap: 5px; }
        .btn-revision:hover { background: #badbcc; }
        .badge-pendiente, .badge-aprobado { display: inline-flex; align-items: center; justify-content: center; gap: 6px; white-space: nowrap; padding: 6px 14px; border-radius: 20px; font-size: 0.85rem; font-weight: 600; }
        .badge-pendiente { background-color: #fef08a; color: #854d0e; }
        .badge-aprobado { background-color: #166534; color: #ffffff; }
        
        .custom-modal-overlay { display: none; position: fixed; top: 0; left: 0; width: 100vw; height: 100vh; background-color: rgba(0, 0, 0, 0.6); z-index: 99999; justify-content: center; align-items: center; backdrop-filter: blur(3px); }
        .custom-modal-content { background-color: #fff; border-radius: 12px; width: 90%; max-width: 700px; box-shadow: 0 10px 30px rgba(0,0,0,0.3); overflow: hidden; animation: aparecerModal 0.3s ease-out; }
        @keyframes aparecerModal { from { transform: translateY(-20px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
        .custom-modal-header { background-color: #0f5132; color: white; padding: 15px 20px; display: flex; justify-content: space-between; align-items: center; }
        .custom-modal-header h5 { margin: 0; font-weight: 700; font-size: 1.1rem; }
        .custom-modal-close { background: transparent; border: none; color: white; font-size: 1.5rem; cursor: pointer; line-height: 1; }
        .custom-modal-body { padding: 25px; }
        .form-label-custom { font-size: 0.9rem; font-weight: 600; color: #444; margin-bottom: 5px; display: block;}
        .form-control-custom { width: 100%; padding: 10px 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 0.95rem; margin-bottom: 15px; background-color: #fff;}
        .form-control-custom:focus { border-color: #0f5132; outline: none; box-shadow: 0 0 0 3px rgba(15,81,50,0.1); }
        .btn-agregar { background-color: #d1e7dd; color: #0f5132; border: 1px solid #badbcc; border-radius: 6px; font-weight: 600; padding: 10px 15px; transition: 0.2s; display: inline-flex; align-items: center; gap: 5px; cursor: pointer; height: 100%;}
        .btn-agregar:hover { background-color: #badbcc; }
        
        .tabla-integrantes { width: 100%; margin-top: 15px; border-collapse: collapse; font-size: 0.9rem; }
        .tabla-integrantes th { background-color: #f8f9fa; border-bottom: 2px solid #dee2e6; padding: 10px; text-align: left; font-weight: 700;}
        .tabla-integrantes td { padding: 10px; border-bottom: 1px solid #dee2e6; vertical-align: middle;}

        .btn-voto { border-radius: 20px; font-size: 0.8rem; font-weight: 600; padding: 4px 12px; border: 1px solid transparent; transition: 0.2s; cursor: pointer;}
        .voto-si { background-color: #e8f5e9; color: #2e7d32; border-color: #c8e6c9; }
        .voto-si.activo { background-color: #198754; color: white; }
        .voto-no { background-color: #ffebee; color: #c62828; border-color: #ffcdd2; }
        .voto-no.activo { background-color: #dc3545; color: white; }
    </style>
</head>
<body>
<?php include INCLUDES_PATH . '/header.php'; ?>
<div class="main-content">
    <div class="form-container" style="max-width: 95% !important; width: 95% !important;">
        
        <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
            <h2 class="mb-0">Registro Red 1x10</h2>
            <div class="d-flex gap-2 no-print">
                <a href="exportar_pdf_global.php" target="_blank" class="btn-top"><i class="bi bi-file-earmark-pdf"></i> PDF Global</a>
                <a href="exportar_excel.php" class="btn-top"><i class="bi bi-file-earmark-excel"></i> Excel Global</a>
                <a href="crear.php" class="btn-top"><i class="bi bi-plus-circle"></i> Nuevo Registro</a>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered custom-table align-middle" id="tablaRegistros" style="border-color: #dee2e6;">
                <thead style="background-color: #d1e7dd; color: #0f5132;">
                    <tr>
                        <th class="text-center">Líder / Cédula</th>
                        <th class="text-center">Cargo</th>
                        <th class="text-center">Municipio</th>
                        <th class="text-center">Centro Votación</th>
                        <th class="text-center">Integrantes</th>
                        <th class="text-center">Votados (Sí / No)</th>
                        <th class="text-center">Estado</th>
                        <th class="text-center no-print">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result && $result->num_rows > 0): ?>
                        <?php while($row = $result->fetch_assoc()): 
                            $estado = isset($row['estado']) ? $row['estado'] : 'Pendiente';
                            $total_int = $row['total_integrantes'] ?? 0;
                            $v_si = $row['votos_si'] ?? 0;
                            $v_no = $row['votos_no'] ?? 0;

                            $siguiente_estado = '';
                            $texto_boton = '';
                            if ($estado == 'Pendiente') {
                                $siguiente_estado = 'En Proceso';
                                $texto_boton = 'Pasar a Proceso';
                            } elseif ($estado == 'En Proceso') {
                                $siguiente_estado = 'Votado';
                                $texto_boton = 'Marcar Votado';
                            } elseif ($estado == 'Votado') {
                                $siguiente_estado = 'Aprobado';
                                $texto_boton = 'Aprobar';
                            }
                        ?>
                        <tr id="fila_lider_<?= $row['id'] ?>">
                            <td style="text-align: left;">
                                <strong style="color: #333; font-size: 0.95rem;"><?= htmlspecialchars($row['nombre'] . ' ' . $row['apellido']) ?></strong><br>
                                <small class="text-muted"><?= htmlspecialchars($row['cedula']) ?></small>
                            </td>
                            <td><?= htmlspecialchars($row['cargo'] ?? '—') ?></td>
                            <td><?= htmlspecialchars($row['municipio_nombre'] ?? '—') ?></td>
                            <td><?= htmlspecialchars($row['centro_votacion']) ?></td>
                            <td class="text-center fw-bold" id="int_count_<?= $row['id'] ?>"><?= $total_int ?> / 10</td>
                            <td class="text-center" id="votos_count_<?= $row['id'] ?>"><?= $v_si ?> Sí / <?= $v_no ?> No</td>
                            <td class="text-center">
                                <?php if($estado == 'Aprobado'): ?>
                                    <span class="badge-aprobado"><i class="bi bi-check-circle-fill"></i> Aprobado</span>
                                <?php elseif($estado == 'Votado'): ?>
                                    <span class="badge-votado" style="background-color:#e0f2fe; color:#0284c7; display:inline-flex; align-items:center; gap:6px; padding:6px 14px; border-radius:20px; font-size:0.85rem; font-weight:600;"><i class="bi bi-check-circle-fill"></i> Votado</span>
                                <?php elseif($estado == 'En Proceso'): ?>
                                    <span class="badge-proceso" style="background-color:#bae6fd; color:#0284c7; display:inline-flex; align-items:center; gap:6px; padding:6px 14px; border-radius:20px; font-size:0.85rem; font-weight:600;"><i class="bi bi-arrow-repeat"></i> En Proceso</span>
                                <?php else: ?>
                                    <span class="badge-pendiente"><i class="bi bi-clock-fill"></i> Pendiente</span>
                                <?php endif; ?>
                            </td>

                            <td class="text-center no-print" style="white-space: nowrap;">
                                <button type="button" class="btn-accion btn-ojo" onclick="abrirModalIntegrantes(<?= $row['id'] ?>, '<?= htmlspecialchars($row['nombre'] . ' ' . $row['apellido']) ?>')" title="Gestionar Integrantes">
                                    <i class="bi bi-eye"></i>
                                </button>
                                <a href="constancia.php?id=<?= $row['id'] ?>" target="_blank" class="btn-accion btn-pdf" title="Constancia PDF">
                                    <i class="bi bi-file-earmark-pdf"></i>
                                </a>
                                
                                <?php if($siguiente_estado !== ''): ?>
                                    <form action="<?= BASE_URL ?>/modules/cambiar_estado.php" method="POST" style="display:inline;">
                                        <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                                        <input type="hidden" name="tabla" value="red_1x10">
                                        <input type="hidden" name="registro_id" value="<?= $row['id'] ?>">
                                        <input type="hidden" name="nuevo_estado" value="<?= $siguiente_estado ?>">
                                        <button type="submit" class="btn-accion btn-revision" onclick="return confirm('¿Cambiar estado a <?= $siguiente_estado ?>?')" title="<?= $texto_boton ?>">
                                            <i class="bi bi-arrow-right-circle"></i> <?= $texto_boton ?>
                                        </button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="8" class="text-center text-muted" style="padding: 2rem;">No hay registros en la Red 1x10.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- MODAL DE INTEGRANTES -->
<div class="custom-modal-overlay" id="miModalIntegrantes">
    <div class="custom-modal-content">
        <div class="custom-modal-header">
            <h5><i class="bi bi-people-fill me-2"></i> Integrantes de: <span id="liderNombre"></span></h5>
            <button type="button" class="custom-modal-close" onclick="cerrarModalIntegrantes()">&times;</button>
        </div>
        
        <div class="custom-modal-body">
            <input type="hidden" id="currentLiderId" value="">

            <div>
                <label class="form-label-custom">Elecciones a Evaluar (Votación)</label>
                <!-- SELECT DINÁMICO DESDE LA BASE DE DATOS -->
                <select id="selectEleccion" class="form-control-custom">
                    <option value="">Seleccione el tipo de elección...</option>
                    <?php while($e = $elecciones->fetch_assoc()): ?>
                        <option value="<?= $e['id'] ?>"><?= htmlspecialchars($e['nombre']) ?></option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div style="display: flex; gap: 10px; align-items: flex-start; margin-bottom: 15px;">
                <div style="flex: 1;">
                    <input type="text" id="inputCedulaIntegrante" class="form-control-custom" placeholder="Ingrese Cédula (Ej: 12345678)" style="margin-bottom: 0;">
                </div>
                <button type="button" class="btn-agregar" onclick="agregarIntegranteBD()">
                    <i class="bi bi-plus-circle"></i> Agregar
                </button>
            </div>

            <div id="errorModal" class="alert alert-danger py-2" style="display:none; font-size: 0.85rem;"></div>
            <div id="successModal" class="alert alert-success py-2" style="display:none; font-size: 0.85rem;"></div>

            <table class="tabla-integrantes" id="tablaIntegrantes">
                <thead>
                    <tr>
                        <th width="40">#</th>
                        <th>Cédula</th>
                        <th>Elección</th>
                        <th class="text-center">¿Votó?</th>
                    </tr>
                </thead>
                <tbody id="cuerpoTablaIntegrantes">
                    <tr id="filaVacia">
                        <td colspan="4" class="text-center text-muted py-3">Cargando integrantes...</td>
                    </tr>
                </tbody>
            </table>
            
            <div style="margin-top: 20px; text-align: right;">
                <button type="button" class="btn-top" onclick="cerrarModalIntegrantes()">Cerrar Ventana</button>
            </div>
        </div>
    </div>
</div>

<script>
    function abrirModalIntegrantes(idLider, nombreLider) {
        document.getElementById('liderNombre').textContent = nombreLider;
        document.getElementById('currentLiderId').value = idLider;
        document.getElementById('miModalIntegrantes').style.display = 'flex';
        
        document.getElementById('cuerpoTablaIntegrantes').innerHTML = `
            <tr id="filaVacia"><td colspan="4" class="text-center text-muted py-3">Cargando integrantes...</td></tr>
        `;
        
        document.getElementById('inputCedulaIntegrante').value = '';
        document.getElementById('selectEleccion').value = '';
        document.getElementById('errorModal').style.display = 'none';
        document.getElementById('successModal').style.display = 'none';

        const formData = new FormData();
        formData.append('action', 'obtener_integrantes');
        formData.append('red_1x10_id', idLider);

        fetch('<?= BASE_URL ?>/modules/red_1x10/listar.php', { method: 'POST', body: formData })
            .then(res => res.json())
            .then(data => {
                if (data.success && data.data.length > 0) {
                    document.getElementById('cuerpoTablaIntegrantes').innerHTML = '';
                    let index = 1;
                    
                    data.data.forEach(int => {
                        let eleccionTexto = int.eleccion_nombre || 'N/A';
                        
                        let classSi = (int.voto == 1) ? 'activo' : '';
                        let classNo = (int.voto == 0) ? 'activo' : '';

                        let tr = document.createElement('tr');
                        tr.innerHTML = `
                            <td><strong>${index}</strong></td>
                            <td>${int.cedula}</td>
                            <td><small class="text-muted">${eleccionTexto}</small></td>
                            <td class="text-center">
                                <button type="button" class="btn-voto voto-si ${classSi}" id="btn-si-${int.id}" onclick="marcarVoto(${int.id}, 1, ${idLider})">Sí</button>
                                <button type="button" class="btn-voto voto-no ${classNo}" id="btn-no-${int.id}" onclick="marcarVoto(${int.id}, 0, ${idLider})">No</button>
                            </td>
                        `;
                        document.getElementById('cuerpoTablaIntegrantes').appendChild(tr);
                        index++;
                    });
                } else {
                    document.getElementById('cuerpoTablaIntegrantes').innerHTML = `
                        <tr id="filaVacia"><td colspan="4" class="text-center text-muted py-3">Aún no hay integrantes agregados.</td></tr>
                    `;
                }
            });
    }

    function cerrarModalIntegrantes() {
        document.getElementById('miModalIntegrantes').style.display = 'none';
        location.reload();
    }

    function agregarIntegranteBD() {
        const red_id = document.getElementById('currentLiderId').value;
        const cedula = document.getElementById('inputCedulaIntegrante').value.trim();
        const eleccionSelect = document.getElementById('selectEleccion');
        const eleccion = eleccionSelect.value;
        const eleccionTexto = eleccionSelect.options[eleccionSelect.selectedIndex].text;
        
        const errorDiv = document.getElementById('errorModal');
        const successDiv = document.getElementById('successModal');
        errorDiv.style.display = 'none';
        successDiv.style.display = 'none';

        if (!eleccion) { errorDiv.textContent = 'Por favor, seleccione el tipo de Elección.'; errorDiv.style.display = 'block'; return; }
        if (!cedula) { errorDiv.textContent = 'Por favor, ingrese una cédula.'; errorDiv.style.display = 'block'; return; }

        const formData = new FormData();
        formData.append('action', 'guardar_integrante');
        formData.append('red_1x10_id', red_id);
        formData.append('cedula', cedula);
        formData.append('eleccion', eleccion);

        fetch('<?= BASE_URL ?>/modules/red_1x10/listar.php', { method: 'POST', body: formData })
            .then(res => res.text())
            .then(text => {
                try {
                    const data = JSON.parse(text);
                    if (data.success) {
                        const filaVacia = document.getElementById('filaVacia');
                        if (filaVacia) filaVacia.remove();

                        const tbody = document.getElementById('cuerpoTablaIntegrantes');
                        let rowCount = tbody.rows.length + 1;
                        
                        const nuevaFila = document.createElement('tr');
                        nuevaFila.innerHTML = `
                            <td><strong>${rowCount}</strong></td>
                            <td>${cedula}</td>
                            <td><small class="text-muted">${eleccionTexto}</small></td>
                            <td class="text-center">
                                <button type="button" class="btn-voto voto-si" id="btn-si-${data.id}" onclick="marcarVoto(${data.id}, 1, ${red_id})">Sí</button>
                                <button type="button" class="btn-voto voto-no activo" id="btn-no-${data.id}" onclick="marcarVoto(${data.id}, 0, ${red_id})">No</button>
                            </td>
                        `;
                        tbody.appendChild(nuevaFila);

                        let countTd = document.getElementById('int_count_' + red_id);
                        let currentCount = parseInt(countTd.textContent) + 1;
                        countTd.textContent = currentCount + ' / 10';

                        let votosTd = document.getElementById('votos_count_' + red_id);
                        let partes = votosTd.textContent.split(' / ');
                        let noCount = parseInt(partes[1]) + 1;
                        votosTd.textContent = `0 Sí / ${noCount} No`;

                        document.getElementById('inputCedulaIntegrante').value = '';
                        document.getElementById('inputCedulaIntegrante').focus();
                        
                        successDiv.textContent = '¡Integrante guardado!';
                        successDiv.style.display = 'block';
                        setTimeout(() => { successDiv.style.display = 'none'; }, 3000);

                    } else {
                        errorDiv.textContent = data.error;
                        errorDiv.style.display = 'block';
                    }
                } catch (e) {
                    errorDiv.innerHTML = '<strong>Error del servidor:</strong><br>' + text;
                    errorDiv.style.display = 'block';
                }
            });
    }

    function marcarVoto(idIntegrante, voto, red_id) {
        let btnSi = document.getElementById('btn-si-' + idIntegrante);
        let btnNo = document.getElementById('btn-no-' + idIntegrante);

        if (voto === 1) {
            btnSi.classList.add('activo');
            btnNo.classList.remove('activo');
        } else {
            btnNo.classList.add('activo');
            btnSi.classList.remove('activo');
        }

        const formData = new FormData();
        formData.append('action', 'actualizar_voto');
        formData.append('id', idIntegrante);
        formData.append('voto', voto);

        fetch('<?= BASE_URL ?>/modules/red_1x10/listar.php', { method: 'POST', body: formData })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    location.reload(); 
                }
            });
    }
</script>
</body>
</html>