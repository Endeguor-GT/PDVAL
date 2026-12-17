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
    $nombre = limpiar($_POST['nombre'] ?? '');
    $matricula = intval($_POST['matricula'] ?? 0);
    $municipio_id = intval($_POST['municipio_id'] ?? 0);
    $parroquia_id = intval($_POST['parroquia_id'] ?? 0);
    $comunidad_id = intval($_POST['comunidad_id'] ?? 0);

    if (empty($nombre) || $matricula < 0) {
        $error = "El nombre es obligatorio y la matrícula no puede ser negativa.";
    } elseif ($municipio_id <= 0 || $parroquia_id <= 0 || $comunidad_id <= 0) {
        $error = "Debe seleccionar un Municipio, Parroquia y Comunidad válidos.";
    } else {
        if (!empty($codigo)) {
            $stmt = $conn->prepare("SELECT id FROM instituciones WHERE codigo = ?");
            $stmt->bind_param("s", $codigo); $stmt->execute();
            if ($stmt->get_result()->num_rows > 0) $error = "El código '$codigo' ya está registrado.";
            $stmt->close();
        }

        if (!isset($error)) {
            $stmt = $conn->prepare("SELECT id FROM parroquias WHERE id = ? AND municipio_id = ?");
            $stmt->bind_param("ii", $parroquia_id, $municipio_id); $stmt->execute();
            if ($stmt->get_result()->num_rows === 0) $error = "Error: La parroquia no pertenece al municipio.";
            $stmt->close();
        }

        if (!isset($error)) {
            $stmt = $conn->prepare("SELECT id FROM comunidades WHERE id = ? AND parroquia_id = ?");
            $stmt->bind_param("ii", $comunidad_id, $parroquia_id); $stmt->execute();
            if ($stmt->get_result()->num_rows === 0) $error = "Error: La comunidad no pertenece a la parroquia.";
            $stmt->close();
        }

        if (!isset($error)) {
            $codigo_sql = !empty($codigo) ? "'$codigo'" : "NULL";
            $sql = "INSERT INTO instituciones (codigo, nombre, matricula, municipio_id, parroquia_id, comunidad_id)
                    VALUES ($codigo_sql, '$nombre', $matricula, $municipio_id, $parroquia_id, $comunidad_id)";
            if ($conn->query($sql)) redirect('modules/institucion/listar.php');
            else $error = "Error: " . $conn->error;
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Nueva Institución - PDVAL</title>
    <link href="<?= BASE_URL ?>/assets/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/bootstrap-icons/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/estilos.css">
</head>
<body>
<?php include INCLUDES_PATH . '/header.php'; ?>
<div class="main-content">
    <div class="form-container">
        <form action="" method="POST" onsubmit="return validarFormulario()">
            <h1>Nueva Institución</h1>
            <div class="bloques-container">
                <div class="bloque">
                    <h3>Datos Generales</h3>
                    <div class="field-group">
                        <label>Código (*)</label>
                        <input type="text" name="codigo" placeholder="Ej: INST-001" pattern="[A-Za-z0-9-]+" maxlength="20">
                    </div>
                    <div class="field-group">
                        <label>Nombre de la Institución (*)</label>
                        <input type="text" name="nombre" required maxlength="100">
                    </div>
                    <div class="field-group">
                        <label>Matrícula / Beneficiarios (*)</label>
                        <input type="number" name="matricula" required min="0" placeholder="Ej: 500">
                    </div>
                </div>
                <div class="bloque">
                    <h3>Ubicación (*)</h3>
                    <div class="field-group">
                        <label>Municipio (*)</label>
                        <select name="municipio_id" id="municipio_id" class="form-control" required>
                            <option value="">Seleccione</option>
                            <?php while($row = $municipios->fetch_assoc()): ?>
                                <option value="<?= $row['id'] ?>"><?= htmlspecialchars($row['nombre']) ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="field-group">
                        <label>Parroquia (*)</label>
                        <select name="parroquia_id" id="parroquia_id" class="form-control" required>
                            <option value="">Seleccione</option>
                            <?php while($row = $parroquias->fetch_assoc()): ?>
                                <option value="<?= $row['id'] ?>" data-municipio="<?= $row['municipio_id'] ?>"><?= htmlspecialchars($row['nombre']) ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="field-group">
                        <label>Comunidad (*)</label>
                        <select name="comunidad_id" id="comunidad_id" class="form-control" required>
                            <option value="">Seleccione</option>
                            <?php while($row = $comunidades->fetch_assoc()): ?>
                                <option value="<?= $row['id'] ?>" data-municipio="<?= $row['municipio_id'] ?>" data-parroquia="<?= $row['parroquia_id'] ?>"><?= htmlspecialchars($row['nombre']) ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                </div>
            </div>
            <div class="button-group"><button type="submit" class="btn-guardar"><i class="bi bi-floppy"></i> Guardar</button></div>
            <div id="js-error" class="alert alert-danger mt-3" style="display:none;"></div>
            <?php if (isset($error)): ?><div class="alert alert-danger mt-3"><?= $error ?></div><?php endif; ?>
        </form>
    </div>
</div>
<script>
// Mismo script de cascada y validaciones
function validarFormulario() {
    const mun = document.getElementById('municipio_id').value;
    const par = document.getElementById('parroquia_id').value;
    const com = document.getElementById('comunidad_id').value;
    const mat = document.getElementById('matricula').value;
    const errDiv = document.getElementById('js-error');
    errDiv.style.display = 'none';
    if (!mun || !par || !com) { errDiv.innerText = "Debe seleccionar la ubicación completa."; errDiv.style.display = 'block'; return false; }
    if (mat < 0) { errDiv.innerText = "La matrícula no puede ser negativa."; errDiv.style.display = 'block'; return false; }
    return true;
}
document.addEventListener('DOMContentLoaded', function() {
    const mun = document.getElementById('municipio_id');
    const par = document.getElementById('parroquia_id');
    const com = document.getElementById('comunidad_id');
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