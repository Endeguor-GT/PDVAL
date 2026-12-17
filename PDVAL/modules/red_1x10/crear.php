<?php
require_once __DIR__ . '/../../config.php';
require_once INCLUDES_PATH . '/conexion.php';
require_once INCLUDES_PATH . '/funciones.php';
if (!$conn) die("Error de conexión.");

$municipios = $conn->query("SELECT id, nombre FROM municipios ORDER BY nombre");
$parroquias = $conn->query("SELECT id, nombre, municipio_id FROM parroquias ORDER BY nombre");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cedula = limpiar($_POST['cedula'] ?? '');
    $nombre = limpiar($_POST['nombre'] ?? '');
    $apellido = limpiar($_POST['apellido'] ?? '');
    $telefono = limpiar($_POST['telefono'] ?? '');
    $cargo = limpiar($_POST['cargo'] ?? '');
    $municipio_id = intval($_POST['municipio_id'] ?? 0);
    $parroquia_id = intval($_POST['parroquia_id'] ?? 0);
    $centro_votacion = limpiar($_POST['centro_votacion'] ?? '');

    if (empty($cedula) || empty($nombre) || empty($apellido)) {
        $error = "Debe buscar un trabajador válido primero.";
    } elseif (empty($centro_votacion) || strlen($centro_votacion) > 150) {
        $error = "El nombre del centro de votación es obligatorio (máx. 150 caracteres).";
    } elseif ($municipio_id <= 0 || $parroquia_id <= 0) {
        $error = "Debe seleccionar Municipio y Parroquia.";
    } else {
        $stmt = $conn->prepare("SELECT id FROM red_1x10 WHERE cedula = ?");
        $stmt->bind_param("s", $cedula); $stmt->execute();
        if ($stmt->get_result()->num_rows > 0) $error = "El trabajador ya está registrado en la Red 1x10.";
        $stmt->close();

        if (!isset($error)) {
            $stmt = $conn->prepare("SELECT id FROM parroquias WHERE id = ? AND municipio_id = ?");
            $stmt->bind_param("ii", $parroquia_id, $municipio_id); $stmt->execute();
            if ($stmt->get_result()->num_rows === 0) $error = "Error: La parroquia no pertenece al municipio.";
            $stmt->close();
        }

        if (!isset($error)) {
            $sql = "INSERT INTO red_1x10 (cedula, nombre, apellido, telefono, cargo, municipio_id, parroquia_id, centro_votacion)
                    VALUES ('$cedula', '$nombre', '$apellido', '$telefono', '$cargo', $municipio_id, $parroquia_id, '$centro_votacion')";
            if ($conn->query($sql)) redirect('modules/red_1x10/listar.php');
            else $error = "Error: " . $conn->error;
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Nuevo Registro 1x10 - PDVAL</title>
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
        <h1>Nuevo Registro 1x10</h1>

        <!-- BLOQUE DE BÚSQUEDA (Diseño original pero compacto) -->
        <div class="bloque">
            <h3>Buscar Trabajador (*)</h3>
            <div class="field-group" style="margin-bottom: 0 !important;">
                <label>Cédula (*)</label>
                <div style="display: flex; gap: 10px; align-items: center;">
                    <input type="text" id="inputCedula" placeholder="Ej: V-12.345.678" class="form-control" style="flex: 1;">
                    <button type="button" class="btn-sistema" onclick="buscarTrabajador()">
                        <i class="bi bi-search"></i> Buscar
                    </button>
                </div>
                <div id="alertaBusqueda" class="mt-2"></div>
            </div>
        </div>

        <!-- DATOS DEL REGISTRO -->
        <div class="bloque">
            <h3>Datos del Registro (*)</h3>
            <form action="" method="POST" onsubmit="return validarFormulario()">
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    
                    <!-- Columna Izquierda: Datos Personales y Laborales -->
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
                        <div class="field-group">
                            <label>Ubicación Laboral (Cargo) (*)</label>
                            <input type="text" id="cargo" name="cargo" readonly style="background: #f0f0f0;">
                        </div>
                    </div>

                    <!-- Columna Derecha: Ubicación y Centro de Votación -->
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
                            <label>Nombre del Centro de Votación (*)</label>
                            <input type="text" name="centro_votacion" id="centro_votacion" placeholder="Ej: Escuela Bolivariana" required maxlength="150" disabled>
                        </div>
                    </div>
                </div>

                <!-- Botón de Guardar -->
                <div style="text-align: right; margin-top: 15px;">
                    <button type="submit" class="btn-sistema" id="btnGuardar" disabled>
                        <i class="bi bi-floppy"></i> Guardar Registro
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
    const centro = document.getElementById('centro_votacion').value.trim();
    const err = document.getElementById('js-error');
    err.style.display = 'none';

    if (!mun || !par || !centro) { err.innerText = "Debe seleccionar ubicación y escribir el centro de votación."; err.style.display = 'block'; return false; }
    return true;
}

function buscarTrabajador() {
    const cedula = document.getElementById('inputCedula').value.trim();
    const alerta = document.getElementById('alertaBusqueda');
    if (!cedula) { alerta.innerHTML = '<span class="text-danger fw-bold">Ingrese una cédula.</span>'; return; }
    
    alerta.innerHTML = '<span class="text-muted"><i class="bi bi-hourglass-split"></i> Buscando...</span>';
    
    fetch(`<?= BASE_URL ?>/modules/red_1x10/api_buscar_trabajador.php?cedula=${encodeURIComponent(cedula)}`)
        .then(res => {
            if (!res.ok) throw new Error('Error en la petición');
            return res.json();
        })
        .then(data => {
            if (data.success) {
                document.getElementById('cedula').value = data.data.cedula;
                document.getElementById('nombre').value = data.data.nombre;
                document.getElementById('apellido').value = data.data.apellido;
                document.getElementById('telefono').value = data.data.telefono || '';
                document.getElementById('cargo').value = data.data.cargo || '';
                
                document.getElementById('municipio_id').disabled = false;
                document.getElementById('parroquia_id').disabled = false;
                document.getElementById('centro_votacion').disabled = false;
                document.getElementById('btnGuardar').disabled = false;
                
                alerta.innerHTML = '<span class="text-success fw-bold"><i class="bi bi-check-circle"></i> Trabajador encontrado.</span>';
            } else {
                alerta.innerHTML = `<span class="text-danger fw-bold">${data.error || 'No encontrado en trabajadores'}</span>`;
                document.getElementById('btnGuardar').disabled = true;
            }
        })
        .catch(error => {
            console.error(error);
            alerta.innerHTML = '<span class="text-danger fw-bold">Error de conexión con el servidor.</span>';
        });
}

document.addEventListener('DOMContentLoaded', function() {
    const mun = document.getElementById('municipio_id'), par = document.getElementById('parroquia_id');
    const allParroquias = Array.from(par.querySelectorAll('option[data-municipio]'));
    mun.addEventListener('change', function() {
        par.innerHTML = '<option value="">Seleccione</option>';
        allParroquias.forEach(opt => { if(!this.value || opt.dataset.municipio === this.value) par.appendChild(opt.cloneNode(true)); });
    });
});
</script>
</body>
</html>