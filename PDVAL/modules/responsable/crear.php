<?php
require_once __DIR__ . '/../../config.php';
require_once INCLUDES_PATH . '/conexion.php';
require_once INCLUDES_PATH . '/funciones.php';

if (!$conn) die("Error de conexión.");

$municipios = $conn->query("SELECT id, nombre FROM municipios ORDER BY nombre");
$parroquias = $conn->query("SELECT id, nombre, municipio_id FROM parroquias ORDER BY nombre");
$casas = $conn->query("SELECT id, nombre_casa, municipio_id, parroquia_id FROM casas ORDER BY nombre_casa");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cedula = limpiar($_POST['cedula'] ?? '');
    $nombre = limpiar($_POST['nombre'] ?? '');
    $apellido = limpiar($_POST['apellido'] ?? '');
    $telefono = limpiar($_POST['telefono'] ?? '');
    $fecha_nacimiento = $_POST['fecha_nacimiento'] ?? null;
    $edad = intval($_POST['edad'] ?? 0);
    $casa_id = intval($_POST['casa_id'] ?? 0);
    $municipio_id = intval($_POST['municipio_id'] ?? 0);
    $parroquia_id = intval($_POST['parroquia_id'] ?? 0);
    $fecha_ingreso = $_POST['fecha_ingreso'] ?? '';

    // VALIDACIONES BACKEND
    if (empty($cedula) || empty($nombre) || empty($apellido)) {
        $error = "Debe buscar un ciudadano válido.";
    } elseif ($casa_id <= 0 || $municipio_id <= 0 || $parroquia_id <= 0) {
        $error = "Debe seleccionar Casa, Municipio y Parroquia.";
    } elseif (empty($fecha_ingreso)) {
        $error = "La Fecha de Ingreso es obligatoria.";
    } else {
        // Validar duplicados
        $stmt = $conn->prepare("SELECT id FROM responsables WHERE cedula = ?");
        $stmt->bind_param("s", $cedula); $stmt->execute();
        if ($stmt->get_result()->num_rows > 0) $error = "El ciudadano ya está registrado como responsable.";
        $stmt->close();

        // Validación Cruzada
        if (!isset($error)) {
            $stmt = $conn->prepare("SELECT id FROM casas WHERE id = ? AND parroquia_id = ?");
            $stmt->bind_param("ii", $casa_id, $parroquia_id); $stmt->execute();
            if ($stmt->get_result()->num_rows === 0) $error = "Error: La casa no pertenece a la parroquia.";
            $stmt->close();
        }

        if (!isset($error)) {
            $fecha_nac_sql = !empty($fecha_nacimiento) ? "'$fecha_nacimiento'" : "NULL";
            $sql = "INSERT INTO responsables (cedula, nombre, apellido, telefono, fecha_nacimiento, edad, casa_id, municipio_id, parroquia_id, fecha_ingreso)
                    VALUES ('$cedula', '$nombre', '$apellido', '$telefono', $fecha_nac_sql, $edad, $casa_id, $municipio_id, $parroquia_id, '$fecha_ingreso')";
            if ($conn->query($sql)) redirect('modules/responsable/listar.php');
            else $error = "Error: " . $conn->error;
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Nuevo Responsable - PDVAL</title>
    <link href="<?= BASE_URL ?>/assets/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/bootstrap-icons/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/estilos.css">
    <style>
        /* Reducir márgenes para que quepa sin scroll */
        .form-container h1 { font-size: 1.5rem; margin-bottom: 15px; }
        .bloque { padding: 15px !important; margin-bottom: 15px !important; }
        .bloque h3 { font-size: 1.1rem; margin-bottom: 10px; }
        .field-group { margin-bottom: 8px !important; }
        .field-group label { font-size: 0.85rem; margin-bottom: 2px; }
        .form-control { padding: 6px 10px !important; font-size: 0.9rem !important; }

        /* ESTILOS DE BOTONES VERDES INSTITUCIONALES */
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
        <h1>Nuevo Responsable de Casa</h1>

        <!-- BLOQUE DE BÚSQUEDA -->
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
                
                <!-- Usamos Grid de 2 columnas para alinear perfectamente las filas -->
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0 20px;">
                    
                    <!-- FILA 1 -->
                    <div class="field-group">
                        <label>Cédula (*)</label>
                        <input type="text" id="cedula" name="cedula" readonly style="background: #f0f0f0;">
                    </div>
                    <div class="field-group">
                        <label>Municipio (*)</label>
                        <select name="municipio_id" id="municipio_id" class="form-control" required disabled>
                            <option value="">Seleccione</option>
                            <?php while($row = $municipios->fetch_assoc()): ?><option value="<?= $row['id'] ?>"><?= htmlspecialchars($row['nombre']) ?></option><?php endwhile; ?>
                        </select>
                    </div>

                    <!-- FILA 2 -->
                    <div class="field-group">
                        <label>Nombre (*)</label>
                        <input type="text" id="nombre" name="nombre" readonly style="background: #f0f0f0;">
                    </div>
                    <div class="field-group">
                        <label>Parroquia (*)</label>
                        <select name="parroquia_id" id="parroquia_id" class="form-control" required disabled>
                            <option value="">Seleccione</option>
                            <?php while($row = $parroquias->fetch_assoc()): ?><option value="<?= $row['id'] ?>" data-municipio="<?= $row['municipio_id'] ?>"><?= htmlspecialchars($row['nombre']) ?></option><?php endwhile; ?>
                        </select>
                    </div>

                    <!-- FILA 3 -->
                    <div class="field-group">
                        <label>Apellido (*)</label>
                        <input type="text" id="apellido" name="apellido" readonly style="background: #f0f0f0;">
                    </div>
                    <div class="field-group">
                        <label>Casa Asignada (*)</label>
                        <select name="casa_id" id="casa_id" class="form-control" required disabled>
                            <option value="">Seleccione</option>
                            <?php while($row = $casas->fetch_assoc()): ?><option value="<?= $row['id'] ?>" data-municipio="<?= $row['municipio_id'] ?>" data-parroquia="<?= $row['parroquia_id'] ?>"><?= htmlspecialchars($row['nombre_casa']) ?></option><?php endwhile; ?>
                        </select>
                    </div>

                    <!-- FILA 4 -->
                    <div class="field-group">
                        <label>Teléfono (*)</label>
                        <input type="text" id="telefono" name="telefono" readonly style="background: #f0f0f0;">
                    </div>
                    <div class="field-group">
                        <label>Fecha de Ingreso (*)</label>
                        <input type="date" name="fecha_ingreso" id="fecha_ingreso" class="form-control" required disabled>
                    </div>

                    <!-- FILA 5 (Alineación perfecta) -->
                    <div class="field-group">
                        <label>Fecha de Nacimiento (*)</label>
                        <input type="text" id="fecha_nacimiento" name="fecha_nacimiento" readonly style="background: #f0f0f0;">
                    </div>
                    <div class="field-group">
                        <label>Edad (*)</label>
                        <input type="text" id="edad" name="edad" readonly style="background: #f0f0f0;">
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
        
        <div id="js-error" class="alert alert-danger mt-2" style="display:none; padding: 8px;"></div>
        <?php if (isset($error)): ?><div class="alert alert-danger mt-2" style="padding: 8px;"><?= $error ?></div><?php endif; ?>
    </div>
</div>

<script>
function validarFormulario() {
    const mun = document.getElementById('municipio_id').value;
    const par = document.getElementById('parroquia_id').value;
    const casa = document.getElementById('casa_id').value;
    const fecha = document.getElementById('fecha_ingreso').value;
    const err = document.getElementById('js-error');
    err.style.display = 'none';
    if (!mun || !par || !casa || !fecha) { err.innerText = "Complete los campos de ubicación y fecha."; err.style.display = 'block'; return false; }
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
                document.getElementById('fecha_nacimiento').value = data.data.fecha_nacimiento || '';
                document.getElementById('edad').value = data.data.edad || '';
                
                document.getElementById('municipio_id').disabled = false;
                document.getElementById('parroquia_id').disabled = false;
                document.getElementById('casa_id').disabled = false;
                document.getElementById('fecha_ingreso').disabled = false;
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
    const mun = document.getElementById('municipio_id'), par = document.getElementById('parroquia_id'), casa = document.getElementById('casa_id');
    const allParroquias = Array.from(par.querySelectorAll('option[data-municipio]'));
    const allCasas = Array.from(casa.querySelectorAll('option[data-parroquia]'));

    function filterParroquias(muniId) {
        par.innerHTML = '<option value="">Seleccione</option>';
        allParroquias.forEach(opt => { if(!muniId || opt.dataset.municipio === muniId) par.appendChild(opt.cloneNode(true)); });
    }
    function filterCasas(parId) {
        casa.innerHTML = '<option value="">Seleccione</option>';
        allCasas.forEach(opt => { if(!parId || opt.dataset.parroquia === parId) casa.appendChild(opt.cloneNode(true)); });
    }
    mun.addEventListener('change', function() { filterParroquias(this.value); filterCasas(""); });
    par.addEventListener('change', function() { filterCasas(this.value); });
});
</script>
</body>
</html>