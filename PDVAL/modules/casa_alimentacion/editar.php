<?php
require_once __DIR__ . '/../../config.php';
require_once INCLUDES_PATH . '/conexion.php';
require_once INCLUDES_PATH . '/funciones.php';

if (!$conn) die("Error de conexión.");

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$registro = $conn->query("SELECT * FROM casas WHERE id = $id")->fetch_assoc();
if (!$registro) redirect('modules/casa_alimentacion/listar.php');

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

    // 1. Validaciones Básicas
    if (empty($nombre_casa)) {
        $error = "El nombre es obligatorio.";
    } elseif ($municipio_id <= 0 || $parroquia_id <= 0 || $comunidad_id <= 0) {
        $error = "Debe seleccionar Municipio, Parroquia y Comunidad.";
    } else {
        // 2. Validar Código Único (Ignorando el ID actual)
        if (!empty($codigo)) {
            $stmt = $conn->prepare("SELECT id FROM casas WHERE codigo = ? AND id != ?");
            $stmt->bind_param("si", $codigo, $id);
            $stmt->execute();
            if ($stmt->get_result()->num_rows > 0) {
                $error = "El código '$codigo' ya está registrado en otra casa.";
            }
            $stmt->close();
        }

        // 3. Validación Cruzada (Parroquia en Municipio)
        if (!isset($error)) {
            $stmt = $conn->prepare("SELECT id FROM parroquias WHERE id = ? AND municipio_id = ?");
            $stmt->bind_param("ii", $parroquia_id, $municipio_id);
            $stmt->execute();
            if ($stmt->get_result()->num_rows === 0) $error = "Error: La parroquia no pertenece al municipio.";
            $stmt->close();
        }

        // 4. Validación Cruzada (Comunidad en Parroquia)
        if (!isset($error)) {
            $stmt = $conn->prepare("SELECT id FROM comunidades WHERE id = ? AND parroquia_id = ?");
            $stmt->bind_param("ii", $comunidad_id, $parroquia_id);
            $stmt->execute();
            if ($stmt->get_result()->num_rows === 0) $error = "Error: La comunidad no pertenece a la parroquia.";
            $stmt->close();
        }

        // 5. Actualizar
        if (!isset($error)) {
            $codigo_sql = !empty($codigo) ? "'$codigo'" : "NULL";
            $sql = "UPDATE casas SET 
                    codigo = $codigo_sql, 
                    nombre_casa = '$nombre_casa', 
                    direccion = '$direccion', 
                    municipio_id = $municipio_id, 
                    parroquia_id = $parroquia_id, 
                    comunidad_id = $comunidad_id 
                    WHERE id = $id";
            if ($conn->query($sql)) {
                redirect('modules/casa_alimentacion/listar.php');
            } else {
                $error = "Error al actualizar: " . $conn->error;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Editar Casa - PDVAL</title>
    <link href="<?= BASE_URL ?>/assets/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/bootstrap-icons/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/estilos.css">
</head>
<body>
<?php include INCLUDES_PATH . '/header.php'; ?>
<div class="main-content">
    <div class="form-container">
        <form action="" method="POST" onsubmit="return validarFormulario()">
            <h1>Editar Casa de Alimentación</h1>
            <div class="bloques-container">
                <div class="bloque">
                    <h3>Datos Generales</h3>
                    <div class="field-group">
                        <label>Código</label>
                        <input type="text" name="codigo" id="codigo" value="<?= htmlspecialchars($registro['codigo'] ?? '') ?>" pattern="[A-Za-z0-9-]+" title="Solo letras, números y guiones" maxlength="20">
                    </div>
                    <div class="field-group">
                        <label>Nombre de Casa (*)</label>
                        <input type="text" name="nombre_casa" id="nombre_casa" value="<?= htmlspecialchars($registro['nombre_casa']) ?>" required maxlength="100">
                    </div>
                    <div class="field-group">
                        <label>Dirección</label>
                        <textarea name="direccion" id="direccion" rows="3" maxlength="255"><?= htmlspecialchars($registro['direccion'] ?? '') ?></textarea>
                    </div>
                </div>
                <div class="bloque">
                    <h3>Ubicación (*)</h3>
                    <div class="field-group">
                        <label>Municipio</label>
                        <select name="municipio_id" id="municipio_id" class="form-control" required>
                            <option value="">Seleccione</option>
                            <?php while($row = $municipios->fetch_assoc()): ?>
                                <option value="<?= $row['id'] ?>" <?= ($row['id'] == $registro['municipio_id']) ? 'selected' : '' ?>><?= htmlspecialchars($row['nombre']) ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="field-group">
                        <label>Parroquia</label>
                        <select name="parroquia_id" id="parroquia_id" class="form-control" required>
                            <option value="">Seleccione</option>
                            <?php while($row = $parroquias->fetch_assoc()): ?>
                                <option value="<?= $row['id'] ?>" data-municipio="<?= $row['municipio_id'] ?>" <?= ($row['id'] == $registro['parroquia_id']) ? 'selected' : '' ?>><?= htmlspecialchars($row['nombre']) ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="field-group">
                        <label>Comunidad</label>
                        <select name="comunidad_id" id="comunidad_id" class="form-control" required>
                            <option value="">Seleccione</option>
                            <?php while($row = $comunidades->fetch_assoc()): ?>
                                <option value="<?= $row['id'] ?>" data-municipio="<?= $row['municipio_id'] ?>" data-parroquia="<?= $row['parroquia_id'] ?>" <?= ($row['id'] == $registro['comunidad_id']) ? 'selected' : '' ?>><?= htmlspecialchars($row['nombre']) ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                </div>
            </div>
            <div class="button-group">
                <button type="submit" class="btn-guardar"><i class="bi bi-floppy"></i> Actualizar</button>
                <a href="listar.php" class="btn-secondary" style="margin-left:10px; text-decoration:none; padding:8px 15px;">Cancelar</a>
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
    const errDiv = document.getElementById('js-error');

    errDiv.style.display = 'none';

    if (nombre === '') {
        errDiv.innerText = "El nombre no puede estar vacío.";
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
    const currentMuni = mun.value, currentPar = par.value, currentCom = com.value;

    function filterParroquias(muniId, selectedPar = null) {
        par.innerHTML = '<option value="">Seleccione</option>';
        allParroquias.forEach(opt => {
            if(!muniId || opt.dataset.municipio === muniId) {
                const clone = opt.cloneNode(true);
                if(selectedPar && clone.value === selectedPar) clone.selected = true;
                par.appendChild(clone);
            }
        });
    }
    function filterComunas(parId, selectedCom = null) {
        com.innerHTML = '<option value="">Seleccione</option>';
        allComunas.forEach(opt => {
            if(!parId || opt.dataset.parroquia === parId) {
                const clone = opt.cloneNode(true);
                if(selectedCom && clone.value === selectedCom) clone.selected = true;
                com.appendChild(clone);
            }
        });
    }
    if(currentMuni) {
        filterParroquias(currentMuni, currentPar);
        if(currentPar) filterComunas(currentPar, currentCom);
    }
    mun.addEventListener('change', function() { filterParroquias(this.value); filterComunas(""); });
    par.addEventListener('change', function() { filterComunas(this.value); });
});
</script>
</body>
</html>