<?php
require_once __DIR__ . '/../../config.php';
require_once INCLUDES_PATH . '/conexion.php';
require_once INCLUDES_PATH . '/funciones.php';

if (!$conn) die("Error de conexión.");

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$registro = $conn->query("SELECT * FROM responsables_comunidad WHERE id = $id")->fetch_assoc();
if (!$registro) redirect('modules/responsable_comunidad/listar.php');

$municipios = $conn->query("SELECT id, nombre FROM municipios ORDER BY nombre");
$parroquias = $conn->query("SELECT id, nombre, municipio_id FROM parroquias ORDER BY nombre");
$comunidades = $conn->query("SELECT id, nombre, municipio_id, parroquia_id FROM comunidades ORDER BY nombre");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = limpiar($_POST['nombre'] ?? '');
    $apellido = limpiar($_POST['apellido'] ?? '');
    $telefono = limpiar($_POST['telefono'] ?? '');
    $municipio_id = intval($_POST['municipio_id'] ?? 0);
    $parroquia_id = intval($_POST['parroquia_id'] ?? 0);
    $comunidad_id = intval($_POST['comunidad_id'] ?? 0);

    $mun_sql = $municipio_id > 0 ? $municipio_id : 'NULL';
    $par_sql = $parroquia_id > 0 ? $parroquia_id : 'NULL';
    $com_sql = $comunidad_id > 0 ? $comunidad_id : 'NULL';

    $sql = "UPDATE responsables_comunidad SET
            nombre = '$nombre',
            apellido = '$apellido',
            telefono = '$telefono',
            municipio_id = $mun_sql,
            parroquia_id = $par_sql,
            comunidad_id = $com_sql
            WHERE id = $id";

    if ($conn->query($sql)) {
        redirect('modules/responsable_comunidad/listar.php');
    } else {
        $error = "Error al actualizar: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Editar Responsable de Comunidad - PDVAL</title>
    <link href="<?= BASE_URL ?>/assets/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/bootstrap-icons/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/estilos.css">
    <link rel="icon" href="<?= BASE_URL ?>/assets/img/icono.png">
</head>
<body>
<?php include INCLUDES_PATH . '/header.php'; ?>
<div class="main-content">
    <div class="form-container">
        <form action="" method="POST">
            <h1>Editar Responsable de Comunidad</h1>
            <div class="bloques-container">
                <div class="bloque">
                    <h3>Datos Personales</h3>
                    <div class="field-group">
                        <label>Cédula</label>
                        <input type="text" value="<?= htmlspecialchars($registro['cedula']) ?>" readonly style="background: #f0f0f0;">
                    </div>
                    <div class="field-group">
                        <label>Nombre</label>
                        <input type="text" name="nombre" value="<?= htmlspecialchars($registro['nombre']) ?>" required>
                    </div>
                    <div class="field-group">
                        <label>Apellido</label>
                        <input type="text" name="apellido" value="<?= htmlspecialchars($registro['apellido'] ?? '') ?>" required>
                    </div>
                    <div class="field-group">
                        <label>Teléfono</label>
                        <input type="tel" name="telefono" value="<?= htmlspecialchars($registro['telefono'] ?? '') ?>">
                    </div>
                </div>
                <div class="bloque">
                    <h3>Ubicación</h3>
                    <div class="field-group">
                        <label>Municipio</label>
                        <select name="municipio_id" id="municipio_id" class="form-control" required>
                            <option value="">Seleccione un municipio</option>
                            <?php if ($municipios && $municipios->num_rows > 0): ?>
                                <?php while($row = $municipios->fetch_assoc()): ?>
                                    <option value="<?= $row['id'] ?>" <?= ($row['id'] == $registro['municipio_id']) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($row['nombre']) ?>
                                    </option>
                                <?php endwhile; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                    <div class="field-group">
                        <label>Parroquia</label>
                        <select name="parroquia_id" id="parroquia_id" class="form-control">
                            <option value="">Seleccione una parroquia</option>
                            <?php if ($parroquias && $parroquias->num_rows > 0): ?>
                                <?php while($row = $parroquias->fetch_assoc()): ?>
                                    <option value="<?= $row['id'] ?>" data-municipio="<?= $row['municipio_id'] ?>" <?= ($row['id'] == $registro['parroquia_id']) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($row['nombre']) ?>
                                    </option>
                                <?php endwhile; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                    <div class="field-group">
                        <label>Comunidad</label>
                        <select name="comunidad_id" id="comunidad_id" class="form-control" required>
                            <option value="">Seleccione una comunidad</option>
                            <?php if ($comunidades && $comunidades->num_rows > 0): ?>
                                <?php while($row = $comunidades->fetch_assoc()): ?>
                                    <option value="<?= $row['id'] ?>" data-municipio="<?= $row['municipio_id'] ?>" data-parroquia="<?= $row['parroquia_id'] ?>" <?= ($row['id'] == $registro['comunidad_id']) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($row['nombre']) ?>
                                    </option>
                                <?php endwhile; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                </div>
            </div>
            <div class="button-group">
                <button type="submit" class="btn-guardar"><i class="bi bi-floppy"></i> Actualizar</button>
                <a href="listar.php" class="btn-secondary">Cancelar</a>
            </div>
            <?php if (isset($error)): ?><div class="alert alert-danger mt-3"><?= $error ?></div><?php endif; ?>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const munSelect = document.getElementById('municipio_id');
    const parSelect = document.getElementById('parroquia_id');
    const comSelect = document.getElementById('comunidad_id');

    const allParroquias = Array.from(parSelect.querySelectorAll('option[data-municipio]'));
    const allComunas = Array.from(comSelect.querySelectorAll('option[data-parroquia]'));

    const currentMuni = munSelect.value;
    const currentPar = parSelect.value;
    const currentCom = comSelect.value;

    function filterParroquias(muniId, selectedPar = null) {
        parSelect.innerHTML = '<option value="">Seleccione una parroquia</option>';
        allParroquias.forEach(opt => {
            if (!muniId || opt.dataset.municipio === muniId) {
                const clone = opt.cloneNode(true);
                if (selectedPar && clone.value === selectedPar) clone.selected = true;
                parSelect.appendChild(clone);
            }
        });
    }

    function filterComunas(parId, selectedCom = null) {
        comSelect.innerHTML = '<option value="">Seleccione una comunidad</option>';
        allComunas.forEach(opt => {
            if (!parId || opt.dataset.parroquia === parId) {
                const clone = opt.cloneNode(true);
                if (selectedCom && clone.value === selectedCom) clone.selected = true;
                comSelect.appendChild(clone);
            }
        });
    }

    // Carga inicial
    if (currentMuni) {
        filterParroquias(currentMuni, currentPar);
        if (currentPar) {
            filterComunas(currentPar, currentCom);
        }
    }

    munSelect.addEventListener('change', function() {
        filterParroquias(this.value);
        filterComunas("");
    });

    parSelect.addEventListener('change', function() {
        filterComunas(this.value);
    });
});
</script>
</body>
</html>