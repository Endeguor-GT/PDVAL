<?php
require_once __DIR__ . '/../../config.php';
require_once INCLUDES_PATH . '/conexion.php';
require_once INCLUDES_PATH . '/funciones.php';

if (!$conn) die("Error de conexión.");

$comunidades = $conn->query("SELECT id, nombre, municipio_id, parroquia_id FROM comunidades ORDER BY nombre");
$municipios = $conn->query("SELECT id, nombre FROM municipios ORDER BY nombre");
$parroquias = $conn->query("SELECT id, nombre, municipio_id FROM parroquias ORDER BY nombre");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $codigo = limpiar($_POST['codigo'] ?? '');
    $nombre_casa = limpiar($_POST['nombre_casa'] ?? '');
    $direccion = limpiar($_POST['direccion'] ?? '');
    $municipio_id = intval($_POST['municipio_id'] ?? 0);
    $parroquia_id = intval($_POST['parroquia_id'] ?? 0);
    $comunidad_id = intval($_POST['comunidad_id'] ?? 0);

    // 1. Validaciones Básicas de Campos
    if (empty($nombre_casa)) {
        $error = "El nombre de la casa es obligatorio.";
    } elseif (strlen($nombre_casa) > 100) {
        $error = "El nombre no puede exceder los 100 caracteres.";
    } elseif (empty($direccion) || strlen($direccion) < 10) {
        // VALIDACIÓN DE DIRECCIÓN
        $error = "La dirección es obligatoria y debe tener al menos 10 caracteres para ser válida.";
    } elseif (strlen($direccion) > 255) {
        $error = "La dirección no puede exceder los 255 caracteres.";
    } elseif ($municipio_id <= 0 || $parroquia_id <= 0 || $comunidad_id <= 0) {
        $error = "Debe seleccionar un Municipio, Parroquia y Comunidad válidos.";
    } else {
        // 2. Validar Código Único
        if (!empty($codigo)) {
            $stmt = $conn->prepare("SELECT id FROM casas WHERE codigo = ?");
            $stmt->bind_param("s", $codigo);
            $stmt->execute();
            if ($stmt->get_result()->num_rows > 0) {
                $error = "El código '$codigo' ya está registrado. Intente con otro.";
            }
            $stmt->close();
        }

        // 3. Validación Cruzada (Parroquia -> Municipio)
        if (!isset($error)) {
            $stmt = $conn->prepare("SELECT id FROM parroquias WHERE id = ? AND municipio_id = ?");
            $stmt->bind_param("ii", $parroquia_id, $municipio_id);
            $stmt->execute();
            if ($stmt->get_result()->num_rows === 0) {
                $error = "Error de integridad: La parroquia seleccionada no pertenece al municipio.";
            }
            $stmt->close();
        }

        // 4. Validación Cruzada (Comunidad -> Parroquia)
        if (!isset($error)) {
            $stmt = $conn->prepare("SELECT id FROM comunidades WHERE id = ? AND parroquia_id = ?");
            $stmt->bind_param("ii", $comunidad_id, $parroquia_id);
            $stmt->execute();
            if ($stmt->get_result()->num_rows === 0) {
                $error = "Error de integridad: La comunidad seleccionada no pertenece a la parroquia.";
            }
            $stmt->close();
        }

        // 5. Insertar
        if (!isset($error)) {
            $codigo_sql = !empty($codigo) ? "'$codigo'" : "NULL";
            $sql = "INSERT INTO casas (codigo, nombre_casa, direccion, municipio_id, parroquia_id, comunidad_id)
                    VALUES ($codigo_sql, '$nombre_casa', '$direccion', $municipio_id, $parroquia_id, $comunidad_id)";
            
            if ($conn->query($sql)) {
                redirect('modules/casa_alimentacion/listar.php');
            } else {
                $error = "Error al guardar: " . $conn->error;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Nueva Casa - PDVAL</title>
    <link href="<?= BASE_URL ?>/assets/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/bootstrap-icons/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/estilos.css">
</head>
<body>
<?php include INCLUDES_PATH . '/header.php'; ?>
<div class="main-content">
    <div class="form-container">
        <form action="" method="POST" onsubmit="return validarFormulario()">
            <h1>Nueva Casa de Alimentación</h1>
            <div class="bloques-container">
                <div class="bloque">
                    <!-- Se agregó el (*) aquí -->
                    <h3>Datos Generales (*)</h3>
                    <div class="field-group">
                        <!-- Se agregó el (*) aquí -->
                        <label>Código (*)</label>
                        <input type="text" name="codigo" id="codigo" placeholder="Ej: CA-001" pattern="[A-Za-z0-9-]+" title="Solo letras, números y guiones" maxlength="20">
                    </div>
                    <div class="field-group">
                        <label>Nombre de Casa (*)</label>
                        <input type="text" name="nombre_casa" id="nombre_casa" placeholder="Ej: Casa Comunal La Esperanza" required maxlength="100">
                    </div>
                    <div class="field-group">
                        <label>Dirección (*)</label>
                        <!-- Validación HTML5 de longitud mínima y máxima -->
                        <textarea name="direccion" id="direccion" rows="3" required minlength="10" maxlength="255" placeholder="Calle, número, urbanización, punto de referencia..."></textarea>
                    </div>
                </div>
                <div class="bloque">
                    <h3>Ubicación (*)</h3>
                    <div class="field-group">
                        <label>Municipio (*)</label>
                        <select name="municipio_id" id="municipio_id" class="form-control" required>
                            <option value="">Seleccione un municipio</option>
                            <?php while($row = $municipios->fetch_assoc()): ?>
                                <option value="<?= $row['id'] ?>"><?= htmlspecialchars($row['nombre']) ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="field-group">
                        <label>Parroquia (*)</label>
                        <select name="parroquia_id" id="parroquia_id" class="form-control" required>
                            <option value="">Seleccione una parroquia</option>
                            <?php while($row = $parroquias->fetch_assoc()): ?>
                                <option value="<?= $row['id'] ?>" data-municipio="<?= $row['municipio_id'] ?>"><?= htmlspecialchars($row['nombre']) ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="field-group">
                        <label>Comunidad (*)</label>
                        <select name="comunidad_id" id="comunidad_id" class="form-control" required>
                            <option value="">Seleccione una comunidad</option>
                            <?php while($row = $comunidades->fetch_assoc()): ?>
                                <option value="<?= $row['id'] ?>" data-municipio="<?= $row['municipio_id'] ?>" data-parroquia="<?= $row['parroquia_id'] ?>"><?= htmlspecialchars($row['nombre']) ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                </div>
            </div>
            <div class="button-group">
                <button type="submit" class="btn-guardar"><i class="bi bi-floppy"></i> Guardar</button>
            </div>
            <div id="js-error" class="alert alert-danger mt-3" style="display:none;"></div>
            <?php if (isset($error)): ?><div class="alert alert-danger mt-3"><?= $error ?></div><?php endif; ?>
        </form>
    </div>
</div>

<script>
function validarFormulario() {
    const mun = document.getElementById('municipio_id').value;
    const par = document.getElementById('parroquia_id').value;
    const com = document.getElementById('comunidad_id').value;
    const nombre = document.getElementById('nombre_casa').value.trim();
    const direccion = document.getElementById('direccion').value.trim();
    const errDiv = document.getElementById('js-error');

    errDiv.style.display = 'none';

    if (nombre === '') {
        errDiv.innerText = "El nombre de la casa no puede estar vacío.";
        errDiv.style.display = 'block';
        return false;
    }
    
    if (direccion.length < 10) {
        errDiv.innerText = "La dirección debe tener al menos 10 caracteres para ser válida.";
        errDiv.style.display = 'block';
        return false;
    }

    if (mun === '' || par === '' || com === '') {
        errDiv.innerText = "Debe seleccionar Municipio, Parroquia y Comunidad.";
        errDiv.style.display = 'block';
        return false;
    }
    return true;
}

document.addEventListener('DOMContentLoaded', function() {
    const mun = document.getElementById('municipio_id');
    const par = document.getElementById('parroquia_id');
    const com = document.getElementById('comunidad_id');
    const allParroquias = Array.from(par.querySelectorAll('option[data-municipio]'));
    const allComunas = Array.from(com.querySelectorAll('option[data-parroquia]'));

    function filterParroquias(muniId) {
        par.innerHTML = '<option value="">Seleccione una parroquia</option>';
        allParroquias.forEach(opt => { if(!muniId || opt.dataset.municipio === muniId) par.appendChild(opt.cloneNode(true)); });
    }
    function filterComunas(parId) {
        com.innerHTML = '<option value="">Seleccione una comunidad</option>';
        allComunas.forEach(opt => { if(!parId || opt.dataset.parroquia === parId) com.appendChild(opt.cloneNode(true)); });
    }
    mun.addEventListener('change', function() { filterParroquias(this.value); filterComunas(""); });
    par.addEventListener('change', function() { filterComunas(this.value); });
});
</script>
</body>
</html>