<?php
require_once __DIR__ . '/../../config.php';
require_once INCLUDES_PATH . '/conexion.php';
require_once INCLUDES_PATH . '/funciones.php';

if (!$conn) die("Error de conexión.");

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$registro = $conn->query("SELECT * FROM instituciones WHERE id = $id")->fetch_assoc();
if (!$registro) redirect('modules/institucion/listar.php');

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
        $codigo_sql = !empty($codigo) ? "'$codigo'" : "NULL";
        $sql = "UPDATE instituciones SET codigo=$codigo_sql, nombre='$nombre', matricula=$matricula, municipio_id=$municipio_id, parroquia_id=$parroquia_id, comunidad_id=$comunidad_id WHERE id=$id";
        if ($conn->query($sql)) redirect('modules/institucion/listar.php');
        else $error = "Error: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Editar Institución - PDVAL</title>
    <link href="<?= BASE_URL ?>/assets/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/bootstrap-icons/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/estilos.css">
</head>
<body>
<?php include INCLUDES_PATH . '/header.php'; ?>
<div class="main-content">
    <div class="form-container">
        <form action="" method="POST">
            <h1>Editar Institución</h1>
            <div class="bloques-container">
                <div class="bloque">
                    <h3>Datos Generales</h3>
                    <div class="field-group">
                        <label>Código</label>
                        <input type="text" name="codigo" value="<?= htmlspecialchars($registro['codigo'] ?? '') ?>" pattern="[A-Za-z0-9-]+" maxlength="20">
                    </div>
                    <div class="field-group">
                        <label>Nombre de la Institución (*)</label>
                        <input type="text" name="nombre" value="<?= htmlspecialchars($registro['nombre']) ?>" required maxlength="100">
                    </div>
                    <div class="field-group">
                        <label>Matrícula / Beneficiarios (*)</label>
                        <input type="number" name="matricula" value="<?= htmlspecialchars($registro['matricula']) ?>" required min="0">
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
            <?php if (isset($error)): ?><div class="alert alert-danger mt-3"><?= $error ?></div><?php endif; ?>
        </form>
    </div>
</div>
<script>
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