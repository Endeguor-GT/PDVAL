<?php
require_once __DIR__ . '/../../config.php';
require_once INCLUDES_PATH . '/conexion.php';
require_once INCLUDES_PATH . '/funciones.php';

if (!$conn) die("Error de conexión.");

$municipios = $conn->query("SELECT id, nombre FROM municipios ORDER BY nombre");
$parroquias = $conn->query("SELECT id, nombre, municipio_id FROM parroquias ORDER BY nombre");
$comunidades = $conn->query("SELECT id, nombre, municipio_id, parroquia_id FROM comunidades ORDER BY nombre");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cedula = limpiar($_POST['cedula'] ?? '');
    $nombre = limpiar($_POST['nombre'] ?? '');
    $apellido = limpiar($_POST['apellido'] ?? '');
    $telefono = limpiar($_POST['telefono'] ?? '');
    $municipio_id = intval($_POST['municipio_id'] ?? 0);
    $parroquia_id = intval($_POST['parroquia_id'] ?? 0);
    $comunidad_id = intval($_POST['comunidad_id'] ?? 0);

    // VALIDACIONES BACKEND
    if (empty($cedula) || empty($nombre) || empty($apellido)) {
        $error = "Debe buscar un ciudadano válido.";
    } elseif ($municipio_id <= 0 || $parroquia_id <= 0 || $comunidad_id <= 0) {
        $error = "Debe seleccionar Municipio, Parroquia y Comunidad.";
    } else {
        // Validar duplicados
        $stmt = $conn->prepare("SELECT id FROM responsables_comunidad WHERE cedula = ?");
        $stmt->bind_param("s", $cedula); $stmt->execute();
        if ($stmt->get_result()->num_rows > 0) $error = "El ciudadano ya está registrado como responsable de comunidad.";
        $stmt->close();

        // Validación Cruzada
        if (!isset($error)) {
            $stmt = $conn->prepare("SELECT id FROM comunidades WHERE id = ? AND parroquia_id = ?");
            $stmt->bind_param("ii", $comunidad_id, $parroquia_id); $stmt->execute();
            if ($stmt->get_result()->num_rows === 0) $error = "Error: La comunidad no pertenece a la parroquia.";
            $stmt->close();
        }

        if (!isset($error)) {
            $sql = "INSERT INTO responsables_comunidad (cedula, nombre, apellido, telefono, municipio_id, parroquia_id, comunidad_id)
                    VALUES ('$cedula', '$nombre', '$apellido', '$telefono', $municipio_id, $parroquia_id, $comunidad_id)";
            if ($conn->query($sql)) redirect('modules/responsable_comunidad/listar.php');
            else $error = "Error: " . $conn->error;
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Nuevo Responsable de Comunidad - PDVAL</title>
    <link href="<?= BASE_URL ?>/assets/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/bootstrap-icons/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/estilos.css">
    <style>
        /* Estilos para compactar y evitar scroll */
        .form-container h1 { font-size: 1.5rem; margin-bottom: 15px; }
        .bloque { padding: 15px !important; margin-bottom: 15px !important; }
        .bloque h3 { font-size: 1.1rem; margin-bottom: 10px; }
        .field-group { margin-bottom: 8px !important; }
        .field-group label { font-size: 0.85rem; margin-bottom: 2px; }
        .form-control { padding: 6px 10px !important; font-size: 0.9rem !important; }

        /* Botones verdes institucionales */
        .btn-sistema {
            background-color: #d1e7dd;
            color: #0f5132;
            border: 1px solid #badbcc;
            border-radius: 8px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 6px 15px;
            transition: all 0.3s;
            text-decoration: none;
            cursor: pointer;
            font-size: 0.9rem;
        }
        .btn-sistema:hover {
            background-color: #badbcc;
            color: #0f5132;
            transform: translateY(-2px);
        }
    </style>
</head>
<body>
<?php include INCLUDES_PATH . '/header.php'; ?>
<div class="main-content">
    <div class="form-container">
        <h1>Nuevo Responsable de Comunidad</h1>

        <!-- BLOQUE DE BÚSQUEDA (Diseño original pero compacto) -->
        <div class="bloque">
            <h3>Buscar Ciudadano (*)</h3>
            <div class="field-group" style="margin-bottom: 0 !important;">
                <label>Cédula (*)</label>
                <div style="display: flex; gap: 10px; align-items: center;">
                    <input type="text" id="inputCedula" placeholder="Ej: V-12.345.678" class="form-control" style="flex: 1;">
                    <button type="button" class="btn-sistema" onclick="buscarCiudadano()">
                        <i class="bi bi-search"></i> Buscar
                    </button>
                </div>
                <div id="alertaBusqueda" class="mt-2"></div>
            </div>
        </div>

        <!-- DATOS DEL RESPONSABLE -->
        <div class="bloque">
            <h3>Datos del Responsable (*)</h3>
            <form action="" method="POST" onsubmit="return validarFormulario()">
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    
                    <!-- Columna Izquierda: Datos Personales -->
                    <div>
                        <div class="field-group">
                            <label>Cédula (*)</label>
                            <input type="text" id="cedula" name="cedula" readonly style="background: #f0f0f0;">
                        </div>
                        <div class="field-group">
                            <label>Nombre (*)</label>
                            <input type="text" id="nombre" name="nombre" readonly style="background: #f0f0f0;">
                        </div>
                        <div class="field-group">
                            <label>Apellido (*)</label>
                            <input type="text" id="apellido" name="apellido" readonly style="background: #f0f0f0;">
                        </div>
                        <div class="field-group">
                            <label>Teléfono (*)</label>
                            <input type="text" id="telefono" name="telefono" readonly style="background: #f0f0f0;">
                        </div>
                    </div>

                    <!-- Columna Derecha: Ubicación -->
                    <div>
                        <div class="field-group">
                            <label>Municipio (*)</label>
                            <select name="municipio_id" id="municipio_id" class="form-control" required disabled>
                                <option value="">Seleccione</option>
                                <?php while($row = $municipios->fetch_assoc()): ?><option value="<?= $row['id'] ?>"><?= htmlspecialchars($row['nombre']) ?></option><?php endwhile; ?>
                            </select>
                        </div>
                        <div class="field-group">
                            <label>Parroquia (*)</label>
                            <select name="parroquia_id" id="parroquia_id" class="form-control" required disabled>
                                <option value="">Seleccione</option>
                                <?php while($row = $parroquias->fetch_assoc()): ?><option value="<?= $row['id'] ?>" data-municipio="<?= $row['municipio_id'] ?>"><?= htmlspecialchars($row['nombre']) ?></option><?php endwhile; ?>
                            </select>
                        </div>
                        <div class="field-group">
                            <label>Comunidad (*)</label>
                            <select name="comunidad_id" id="comunidad_id" class="form-control" required disabled>
                                <option value="">Seleccione</option>
                                <?php while($row = $comunidades->fetch_assoc()): ?><option value="<?= $row['id'] ?>" data-municipio="<?= $row['municipio_id'] ?>" data-parroquia="<?= $row['parroquia_id'] ?>"><?= htmlspecialchars($row['nombre']) ?></option><?php endwhile; ?>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Botón de Guardar -->
                <div style="text-align: right; margin-top: 15px;">
                    <button type="submit" class="btn-sistema" id="btnGuardar" disabled>
                        <i class="bi bi-floppy"></i> Guardar Responsable
                    </button>
                </div>
            </form>
        </div>
        
        <!-- Mensajes de error -->
        <div id="js-error" class="alert alert-danger mt-2" style="display:none; padding: 8px;"></div>
        <?php if (isset($error)): ?><div class="alert alert-danger mt-2" style="padding: 8px;"><?= $error ?></div><?php endif; ?>
    </div>
</div>

<script>
function validarFormulario() {
    const mun = document.getElementById('municipio_id').value;
    const par = document.getElementById('parroquia_id').value;
    const com = document.getElementById('comunidad_id').value;
    const err = document.getElementById('js-error');
    err.style.display = 'none';
    if (!mun || !par || !com) { err.innerText = "Debe seleccionar Municipio, Parroquia y Comunidad."; err.style.display = 'block'; return false; }
    return true;
}

function buscarCiudadano() {
    const cedula = document.getElementById('inputCedula').value.trim();
    const alerta = document.getElementById('alertaBusqueda');
    if (!cedula) { alerta.innerHTML = '<span class="text-danger fw-bold">Ingrese una cédula.</span>'; return; }
    alerta.innerHTML = '<span class="text-muted"><i class="bi bi-hourglass-split"></i> Buscando...</span>';
    
    fetch(`<?= BASE_URL ?>/modules/ciudadano/api_buscar_ciudadano.php?cedula=${encodeURIComponent(cedula)}`)
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                document.getElementById('cedula').value = data.data.cedula;
                document.getElementById('nombre').value = data.data.nombre;
                document.getElementById('apellido').value = data.data.apellido;
                document.getElementById('telefono').value = data.data.telefono || '';
                
                document.getElementById('municipio_id').disabled = false;
                document.getElementById('parroquia_id').disabled = false;
                document.getElementById('comunidad_id').disabled = false;
                document.getElementById('btnGuardar').disabled = false;
                
                alerta.innerHTML = '<span class="text-success fw-bold"><i class="bi bi-check-circle"></i> Ciudadano encontrado.</span>';
            } else {
                alerta.innerHTML = `<span class="text-danger fw-bold">${data.error || 'No encontrado'}</span>`;
                document.getElementById('btnGuardar').disabled = true;
            }
        })
        .catch(error => {
            alerta.innerHTML = '<span class="text-danger fw-bold">Error de conexión.</span>';
        });
}

document.addEventListener('DOMContentLoaded', function() {
    const mun = document.getElementById('municipio_id'), par = document.getElementById('parroquia_id'), com = document.getElementById('comunidad_id');
    const allParroquias = Array.from(par.querySelectorAll('option[data-municipio]'));
    const allComunas = Array.from(com.querySelectorAll('option[data-parroquia]'));

    function filterParroquias(muniId) {
        par.innerHTML = '<option value="">Seleccione</option>';
        allParroquias.forEach(opt => { if(!muniId || opt.dataset.municipio === muniId) par.appendChild(opt.cloneNode(true)); });
    }
    function filterComunas(parId) {
        com.innerHTML = '<option value="">Seleccione</option>';
        allComunas.forEach(opt => { if(!parId || opt.dataset.parroquia === parId) com.appendChild(opt.cloneNode(true)); });
    }
    mun.addEventListener('change', function() { filterParroquias(this.value); filterComunas(""); });
    par.addEventListener('change', function() { filterComunas(this.value); });
});
</script>
</body>
</html>