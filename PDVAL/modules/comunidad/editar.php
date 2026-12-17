<?php
require_once __DIR__ . '/../../config.php';
require_once INCLUDES_PATH . '/conexion.php';
require_once INCLUDES_PATH . '/funciones.php';

if (!$conn) die("Error de conexión.");

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$registro = $conn->query("SELECT * FROM comunidades WHERE id = $id")->fetch_assoc();
if (!$registro) redirect('modules/comunidad/listar.php');

$comunas = $conn->query("SELECT id, nombre, municipio_id, parroquia_id FROM comunas ORDER BY nombre");
$municipios = $conn->query("SELECT id, nombre FROM municipios ORDER BY nombre");
$parroquias = $conn->query("SELECT id, nombre, municipio_id FROM parroquias ORDER BY nombre");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $codigo = limpiar($_POST['codigo'] ?? '');
    $nombre = limpiar($_POST['nombre'] ?? '');
    $numero_familias = intval($_POST['numero_familias'] ?? 0);
    $comuna_id = intval($_POST['comuna_id'] ?? 0);
    $municipio_id = intval($_POST['municipio_id'] ?? 0);
    $parroquia_id = intval($_POST['parroquia_id'] ?? 0);
    $descripcion = limpiar($_POST['descripcion_ubicacion'] ?? '');

    $com_sql = $comuna_id > 0 ? $comuna_id : 'NULL';
    $mun_sql = $municipio_id > 0 ? $municipio_id : 'NULL';
    $par_sql = $parroquia_id > 0 ? $parroquia_id : 'NULL';

    $sql = "UPDATE comunidades SET
            codigo = '$codigo',
            nombre = '$nombre',
            numero_familias = $numero_familias,
            comuna_id = $com_sql,
            municipio_id = $mun_sql,
            parroquia_id = $par_sql,
            descripcion_ubicacion = '$descripcion'
            WHERE id = $id";

    if ($conn->query($sql)) {
        redirect('modules/comunidad/listar.php');
    } else {
        $error = "Error al actualizar: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Editar Comunidad - PDVAL</title>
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
            <h1>Editar Comunidad</h1>
            <div class="bloques-container">
                <div class="bloque">
                    <h3>Datos Generales</h3>
                    <div class="field-group">
                        <label>Código</label>
                        <input type="text" name="codigo" value="<?= htmlspecialchars($registro['codigo'] ?? '') ?>">
                    </div>
                    <div class="field-group">
                        <label>Nombre de la Comunidad</label>
                        <input type="text" name="nombre" value="<?= htmlspecialchars($registro['nombre']) ?>" required>
                    </div>
                    <div class="field-group">
                        <label>Número de Familias</label>
                        <input type="number" name="numero_familias" value="<?= $registro['numero_familias'] ?>" min="0">
                    </div>
                </div>
                <div class="bloque">
                    <h3>Ubicación y Descripción</h3>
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
                        <label>Comuna</label>
                        <select name="comuna_id" id="comuna_id" class="form-control">
                            <option value="">Seleccione una comuna</option>
                            <?php if ($comunas && $comunas->num_rows > 0): ?>
                                <?php while($row = $comunas->fetch_assoc()): ?>
                                    <option value="<?= $row['id'] ?>" data-municipio="<?= $row['municipio_id'] ?>" data-parroquia="<?= $row['parroquia_id'] ?>" <?= ($row['id'] == $registro['comuna_id']) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($row['nombre']) ?>
                                    </option>
                                <?php endwhile; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                    <div class="field-group">
                        <label>Descripción / Ubicación</label>
                        <textarea name="descripcion_ubicacion" rows="3"><?= htmlspecialchars($registro['descripcion_ubicacion'] ?? '') ?></textarea>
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
    const comSelect = document.getElementById('comuna_id');

    const allParroquias = Array.from(parSelect.querySelectorAll('option[data-municipio]'));
    const allComunas = Array.from(comSelect.querySelectorAll('option[data-parroquia]'));

    // Guardamos los valores actuales para la edición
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
        comSelect.innerHTML = '<option value="">Seleccione una comuna</option>';
        allComunas.forEach(opt => {
            if (!parId || opt.dataset.parroquia === parId) {
                const clone = opt.cloneNode(true);
                if (selectedCom && clone.value === selectedCom) clone.selected = true;
                comSelect.appendChild(clone);
            }
        });
    }

    // Filtrar al cargar la página por primera vez (para mostrar lo que ya estaba guardado)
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