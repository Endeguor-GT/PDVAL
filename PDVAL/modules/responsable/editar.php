<?php
require_once __DIR__ . '/../../config.php';
require_once INCLUDES_PATH . '/conexion.php';
require_once INCLUDES_PATH . '/funciones.php';

if (!$conn) die("Error de conexión.");

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$registro = $conn->query("SELECT * FROM responsables WHERE id = $id")->fetch_assoc();
if (!$registro) redirect('modules/responsable/listar.php');

$municipios = $conn->query("SELECT id, nombre FROM municipios ORDER BY nombre");
$parroquias = $conn->query("SELECT id, nombre, municipio_id FROM parroquias ORDER BY nombre");
$casas = $conn->query("SELECT id, nombre_casa, municipio_id, parroquia_id FROM casas ORDER BY nombre_casa");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = limpiar($_POST['nombre'] ?? '');
    $apellido = limpiar($_POST['apellido'] ?? '');
    $telefono = limpiar($_POST['telefono'] ?? '');
    $fecha_nacimiento = $_POST['fecha_nacimiento'] ?? null;
    $edad = intval($_POST['edad'] ?? 0);
    $casa_id = intval($_POST['casa_id'] ?? 0);
    $municipio_id = intval($_POST['municipio_id'] ?? 0);
    $parroquia_id = intval($_POST['parroquia_id'] ?? 0);
    $fecha_ingreso = $_POST['fecha_ingreso'] ?? '';
    $fecha_retiro = $_POST['fecha_retiro'] ?? null;

    // 1. Validaciones Básicas y de Longitud
    if (empty($nombre) || empty($apellido)) {
        $error = "El nombre y apellido son obligatorios.";
    } elseif (strlen($nombre) > 100 || strlen($apellido) > 100) {
        $error = "El nombre y apellido no pueden exceder 100 caracteres.";
    } elseif ($casa_id <= 0 || $municipio_id <= 0 || $parroquia_id <= 0 || empty($fecha_ingreso)) {
        $error = "Debe completar todos los campos de ubicación y fechas.";
    } 
    // 2. Validación Lógica de Fechas
    elseif (!empty($fecha_retiro) && $fecha_retiro < $fecha_ingreso) {
        $error = "La Fecha de Retiro no puede ser anterior a la Fecha de Ingreso.";
    } else {
        // 3. Validación Cruzada
        $stmt = $conn->prepare("SELECT id FROM casas WHERE id = ? AND parroquia_id = ?");
        $stmt->bind_param("ii", $casa_id, $parroquia_id);
        $stmt->execute();
        if ($stmt->get_result()->num_rows === 0) $error = "Error: La casa no pertenece a la parroquia.";
        $stmt->close();

        // 4. Actualizar
        if (!isset($error)) {
            $fecha_nac_sql = !empty($fecha_nacimiento) ? "'$fecha_nacimiento'" : "NULL";
            $fecha_ret_sql = !empty($fecha_retiro) ? "'$fecha_retiro'" : "NULL";
            
            $sql = "UPDATE responsables SET 
                    nombre='$nombre', apellido='$apellido', telefono='$telefono', 
                    fecha_nacimiento=$fecha_nac_sql, edad=$edad, casa_id=$casa_id, 
                    municipio_id=$municipio_id, parroquia_id=$parroquia_id, 
                    fecha_ingreso='$fecha_ingreso', fecha_retiro=$fecha_ret_sql 
                    WHERE id=$id";
            if ($conn->query($sql)) redirect('modules/responsable/listar.php');
            else $error = "Error al actualizar: " . $conn->error;
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Editar Responsable - PDVAL</title>
    <link href="<?= BASE_URL ?>/assets/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/bootstrap-icons/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/estilos.css">
</head>
<body>
<?php include INCLUDES_PATH . '/header.php'; ?>
<div class="main-content">
    <div class="form-container">
        <form action="" method="POST" onsubmit="return validarFormulario()">
            <h1>Editar Responsable</h1>
            <div class="bloques-container">
                <div class="bloque">
                    <h3>Datos Personales</h3>
                    <div class="field-group">
                        <label>Cédula</label>
                        <input type="text" value="<?= htmlspecialchars($registro['cedula']) ?>" readonly style="background: #f0f0f0;">
                    </div>
                    <div class="field-group">
                        <label>Nombre</label>
                        <input type="text" name="nombre" value="<?= htmlspecialchars($registro['nombre']) ?>" required maxlength="100">
                    </div>
                    <div class="field-group">
                        <label>Apellido</label>
                        <input type="text" name="apellido" value="<?= htmlspecialchars($registro['apellido'] ?? '') ?>" required maxlength="100">
                    </div>
                    <div class="field-group">
                        <label>Teléfono</label>
                        <input type="text" name="telefono" value="<?= htmlspecialchars($registro['telefono'] ?? '') ?>">
                    </div>
                    <div class="field-group">
                        <label>Fecha de Nacimiento</label>
                        <input type="date" name="fecha_nacimiento" value="<?= $registro['fecha_nacimiento'] ?? '' ?>">
                    </div>
                    <div class="field-group">
                        <label>Edad</label>
                        <input type="number" name="edad" value="<?= htmlspecialchars($registro['edad'] ?? '') ?>" min="0">
                    </div>
                </div>

                <div class="bloque">
                    <h3>Datos de Vinculación</h3>
                    <div class="field-group">
                        <label>Municipio (*)</label>
                        <select name="municipio_id" id="municipio_id" class="form-control" required>
                            <option value="">Seleccione</option>
                            <?php while($row = $municipios->fetch_assoc()): ?>
                                <option value="<?= $row['id'] ?>" <?= ($row['id'] == $registro['municipio_id']) ? 'selected' : '' ?>><?= htmlspecialchars($row['nombre']) ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="field-group">
                        <label>Parroquia (*)</label>
                        <select name="parroquia_id" id="parroquia_id" class="form-control" required>
                            <option value="">Seleccione</option>
                            <?php while($row = $parroquias->fetch_assoc()): ?>
                                <option value="<?= $row['id'] ?>" data-municipio="<?= $row['municipio_id'] ?>" <?= ($row['id'] == $registro['parroquia_id']) ? 'selected' : '' ?>><?= htmlspecialchars($row['nombre']) ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="field-group">
                        <label>Casa Asignada (*)</label>
                        <select name="casa_id" id="casa_id" class="form-control" required>
                            <option value="">Seleccione</option>
                            <?php while($row = $casas->fetch_assoc()): ?>
                                <option value="<?= $row['id'] ?>" data-municipio="<?= $row['municipio_id'] ?>" data-parroquia="<?= $row['parroquia_id'] ?>" <?= ($row['id'] == $registro['casa_id']) ? 'selected' : '' ?>><?= htmlspecialchars($row['nombre_casa']) ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="field-group">
                        <label>Fecha de Ingreso (*)</label>
                        <input type="date" name="fecha_ingreso" id="fecha_ingreso" value="<?= $registro['fecha_ingreso'] ?>" required>
                    </div>
                    <div class="field-group">
                        <label>Fecha de Retiro (Opcional)</label>
                        <input type="date" name="fecha_retiro" id="fecha_retiro" value="<?= $registro['fecha_retiro'] ?? '' ?>">
                        <small class="text-muted">Dejar vacío si aún está activo.</small>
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
    const casa = document.getElementById('casa_id').value;
    const fIngreso = document.getElementById('fecha_ingreso').value;
    const fRetiro = document.getElementById('fecha_retiro').value;
    const errDiv = document.getElementById('js-error');

    errDiv.style.display = 'none';
    
    if (!mun || !par || !casa || !fIngreso) {
        errDiv.innerText = "Los campos de ubicación y Fecha de Ingreso son obligatorios.";
        errDiv.style.display = 'block';
        return false;
    }

    // Validación JS de Fechas (por si el navegador no lo frena)
    if (fRetiro && fRetiro < fIngreso) {
        errDiv.innerText = "La Fecha de Retiro no puede ser anterior a la Fecha de Ingreso.";
        errDiv.style.display = 'block';
        return false;
    }

    return true;
}

document.addEventListener('DOMContentLoaded', function() {
    const mun = document.getElementById('municipio_id');
    const par = document.getElementById('parroquia_id');
    const casa = document.getElementById('casa_id');
    const allParroquias = Array.from(par.querySelectorAll('option[data-municipio]'));
    const allCasas = Array.from(casa.querySelectorAll('option[data-parroquia]'));
    const currentMuni = mun.value, currentPar = par.value, currentCasa = casa.value;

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
    function filterCasas(parId, selectedCasa = null) {
        casa.innerHTML = '<option value="">Seleccione</option>';
        allCasas.forEach(opt => {
            if(!parId || opt.dataset.parroquia === parId) {
                const clone = opt.cloneNode(true);
                if(selectedCasa && clone.value === selectedCasa) clone.selected = true;
                casa.appendChild(clone);
            }
        });
    }
    if(currentMuni) {
        filterParroquias(currentMuni, currentPar);
        if(currentPar) filterCasas(currentPar, currentCasa);
    }
    mun.addEventListener('change', function() { filterParroquias(this.value); filterCasas(""); });
    par.addEventListener('change', function() { filterCasas(this.value); });
});
</script>
</body>
</html>