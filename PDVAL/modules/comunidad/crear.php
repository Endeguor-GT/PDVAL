<?php
require_once __DIR__ . '/../../config.php';
require_once INCLUDES_PATH . '/conexion.php';
require_once INCLUDES_PATH . '/funciones.php';

if (!$conn) die("Error de conexión.");

// Traemos las comunas con su municipio y parroquia para el filtro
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

    if (empty($nombre)) {
        $error = "El nombre de la comunidad es obligatorio.";
    } else {
        $sql = "INSERT INTO comunidades (codigo, nombre, numero_familias, comuna_id, municipio_id, parroquia_id, descripcion_ubicacion)
                VALUES ('$codigo', '$nombre', $numero_familias, $com_sql, $mun_sql, $par_sql, '$descripcion')";

        if ($conn->query($sql)) {
            redirect('modules/comunidad/listar.php');
        } else {
            $error = "Error al guardar: " . $conn->error;
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Nueva Comunidad - PDVAL</title>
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
            <h1>Nueva Comunidad</h1>
            <div class="bloques-container">
                <div class="bloque">
                    <h3>Datos Generales (*)</h3>
                    <div class="field-group">
                        <label>Código (*)</label>
                        <input type="text" name="codigo" placeholder="Ej: COM-001">
                    </div>
                    <div class="field-group">
                        <label>Nombre de la Comunidad (*)</label>
                        <input type="text" name="nombre" required>
                    </div>
                    <div class="field-group">
                        <label>Número de Familias (*)</label>
                        <input type="number" name="numero_familias" min="0" value="0">
                    </div>
                </div>
                <div class="bloque">
                    <h3>Ubicación y Descripción (*)</h3>
                    <div class="field-group">
                        <label>Municipio (*)</label>
                        <select name="municipio_id" id="municipio_id" class="form-control" required>
                            <option value="">Seleccione un municipio</option>
                            <?php if ($municipios && $municipios->num_rows > 0): ?>
                                <?php while($row = $municipios->fetch_assoc()): ?>
                                    <option value="<?= $row['id'] ?>"><?= htmlspecialchars($row['nombre']) ?></option>
                                <?php endwhile; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                    <div class="field-group">
                        <label>Parroquia (*)</label>
                        <select name="parroquia_id" id="parroquia_id" class="form-control">
                            <option value="">Seleccione una parroquia</option>
                            <?php if ($parroquias && $parroquias->num_rows > 0): ?>
                                <?php while($row = $parroquias->fetch_assoc()): ?>
                                    <option value="<?= $row['id'] ?>" data-municipio="<?= $row['municipio_id'] ?>"><?= htmlspecialchars($row['nombre']) ?></option>
                                <?php endwhile; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                    <div class="field-group">
                        <label>Comuna (*)</label>
                        <select name="comuna_id" id="comuna_id" class="form-control">
                            <option value="">Seleccione una comuna</option>
                            <?php if ($comunas && $comunas->num_rows > 0): ?>
                                <?php while($row = $comunas->fetch_assoc()): ?>
                                    <option value="<?= $row['id'] ?>" data-municipio="<?= $row['municipio_id'] ?>" data-parroquia="<?= $row['parroquia_id'] ?>">
                                        <?= htmlspecialchars($row['nombre']) ?>
                                    </option>
                                <?php endwhile; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                    <div class="field-group">
                        <label>Descripción / Ubicación (*)</label>
                        <textarea name="descripcion_ubicacion" rows="3"></textarea>
                    </div>
                </div>
            </div>
            <div class="button-group">
                <button type="submit" class="btn-guardar"><i class="bi bi-floppy"></i> Guardar</button>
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

    // Guardamos las opciones originales
    const allParroquias = Array.from(parSelect.querySelectorAll('option[data-municipio]'));
    const allComunas = Array.from(comSelect.querySelectorAll('option[data-parroquia]'));

    // Filtrar Parroquias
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

    // Filtrar Comunas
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

    // Eventos al cambiar Municipio
    munSelect.addEventListener('change', function() {
        filterParroquias(this.value);
        filterComunas(""); // Limpiar comunas al cambiar municipio
    });

    // Eventos al cambiar Parroquia
    parSelect.addEventListener('change', function() {
        filterComunas(this.value);
    });
});
</script>
</body>
</html>