<?php
require_once __DIR__ . '/../../config.php';
require_once INCLUDES_PATH . '/conexion.php';
require_once INCLUDES_PATH . '/funciones.php';

if (!$conn) die("Error de conexión.");

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$registro = $conn->query("SELECT * FROM comunas WHERE id = $id")->fetch_assoc();
if (!$registro) redirect('modules/comunas/listar.php');

$municipios = $conn->query("SELECT id, nombre FROM municipios ORDER BY nombre");
$parroquias = $conn->query("SELECT id, nombre, municipio_id FROM parroquias ORDER BY nombre");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $codigo = limpiar($_POST['codigo'] ?? '');
    $nombre = limpiar($_POST['nombre'] ?? '');
    $num_comunidades = intval($_POST['numero_comunidades'] ?? 0);
    $municipio_id = intval($_POST['municipio_id'] ?? 0);
    $parroquia_id = intval($_POST['parroquia_id'] ?? 0);

    $mun_sql = $municipio_id > 0 ? $municipio_id : 'NULL';
    $par_sql = $parroquia_id > 0 ? $parroquia_id : 'NULL';

    $sql = "UPDATE comunas SET 
            codigo = '$codigo', 
            nombre = '$nombre', 
            numero_comunidades = $num_comunidades,
            municipio_id = $mun_sql,
            parroquia_id = $par_sql
            WHERE id = $id";
            
    if ($conn->query($sql)) {
        redirect('modules/comunas/listar.php');
    } else {
        $error = "Error al actualizar: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Editar Comuna - PDVAL</title>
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
            <h1>Editar Comuna</h1>
            <div class="bloques-container">
                <div class="bloque">
                    <h3>Datos de la Comuna</h3>
                    <div class="field-group">
                        <label>Código</label>
                        <input type="text" name="codigo" value="<?= htmlspecialchars($registro['codigo'] ?? '') ?>">
                    </div>
                    <div class="field-group">
                        <label>Nombre de la Comuna</label>
                        <input type="text" name="nombre" value="<?= htmlspecialchars($registro['nombre']) ?>" required>
                    </div>
                    <div class="field-group">
                        <label>Número de Comunidades</label>
                        <input type="number" name="numero_comunidades" value="<?= $registro['numero_comunidades'] ?>" min="0">
                    </div>
                </div>
                <div class="bloque">
                    <h3>Ubicación</h3>
                    <div class="field-group">
                        <label>Municipio</label>
                        <select name="municipio_id" id="municipio_id" class="form-control" required>
                            <option value="">Seleccione un municipio</option>
                            <?php if ($municipios && $municipios->num_rows > 0): ?>
                                <?php while ($row = $municipios->fetch_assoc()): ?>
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
                                <?php while ($row = $parroquias->fetch_assoc()): ?>
                                    <option value="<?= $row['id'] ?>" data-municipio="<?= $row['municipio_id'] ?>" <?= ($row['id'] == $registro['parroquia_id']) ? 'selected' : '' ?>>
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
    const municipioSelect = document.getElementById('municipio_id');
    const parroquiaSelect = document.getElementById('parroquia_id');
    const todasLasOpciones = Array.from(parroquiaSelect.querySelectorAll('option[data-municipio]'));
    const parroquiaActual = '<?= $registro['parroquia_id'] ?>';

    function filtrarParroquias() {
        const muniId = municipioSelect.value;
        parroquiaSelect.innerHTML = '<option value="">Seleccione una parroquia</option>';
        todasLasOpciones.forEach(function(opt) {
            if (!muniId || opt.dataset.municipio === muniId) {
                const clon = opt.cloneNode(true);
                if (clon.value === parroquiaActual) clon.selected = true;
                parroquiaSelect.appendChild(clon);
            }
        });
    }
    municipioSelect.addEventListener('change', filtrarParroquias);
    filtrarParroquias();
});
</script>
</body>
</html>