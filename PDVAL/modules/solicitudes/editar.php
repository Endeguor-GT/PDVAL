<?php
require_once __DIR__ . '/../../config.php';
require_once INCLUDES_PATH . '/conexion.php';
require_once INCLUDES_PATH . '/funciones.php';

if (!$conn) die("Error de conexión.");

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$registro = $conn->query("SELECT * FROM solicitudes WHERE id = $id")->fetch_assoc();
if (!$registro) redirect('modules/solicitudes/listar.php');

$municipios = $conn->query("SELECT id, nombre FROM municipios ORDER BY nombre");
$parroquias = $conn->query("SELECT id, nombre, municipio_id FROM parroquias ORDER BY nombre");
$comunidades = $conn->query("SELECT id, nombre, parroquia_id FROM comunidades ORDER BY nombre");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Recibimos el ID de la comunidad
    $comunidad_id = intval($_POST['comunidad_id'] ?? 0);
    $municipio_id = intval($_POST['municipio_id'] ?? 0);
    $parroquia_id = intval($_POST['parroquia_id'] ?? 0);
    $motivo = limpiar($_POST['motivo'] ?? '');

    // Si no se selecciona comunidad, se guarda como NULL
    $comunidad_id_sql = $comunidad_id > 0 ? $comunidad_id : 'NULL';
    $municipio_id_sql = $municipio_id > 0 ? $municipio_id : 'NULL';
    $parroquia_id_sql = $parroquia_id > 0 ? $parroquia_id : 'NULL';

    // IMPORTANTE: Si tu columna en la base de datos se llama "comunidad" en lugar de "comunidad_id",
    // cambia "comunidad_id" por "comunidad" en la siguiente línea.
    $sql = "UPDATE solicitudes SET
            comunidad_id = $comunidad_id_sql,
            municipio_id = $municipio_id_sql,
            parroquia_id = $parroquia_id_sql,
            motivo = '$motivo'
            WHERE id = $id";

    if ($conn->query($sql)) {
        redirect('modules/solicitudes/listar.php');
    } else {
        $error = "Error al actualizar: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Solicitud - PDVAL</title>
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
            <h1>Editar Solicitud</h1>
            <div class="bloques-container">
                <div class="bloque">
                    <h3>Datos de Ubicación (*)</h3>
                    
                    <div class="field-group">
                        <label>Municipio (*)</label>
                        <select name="municipio_id" id="municipio_id" class="form-control" required>
                            <option value="">Seleccione un municipio</option>
                            <?php if ($municipios && $municipios->num_rows > 0): ?>
                                <?php while ($row = $municipios->fetch_assoc()): ?>
                                    <option value="<?= $row['id'] ?>" <?= ($row['id'] == ($registro['municipio_id'] ?? 0)) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($row['nombre']) ?>
                                    </option>
                                <?php endwhile; ?>
                            <?php endif; ?>
                        </select>
                    </div>

                    <div class="field-group">
                        <label>Parroquia (*)</label>
                        <select name="parroquia_id" id="parroquia_id" class="form-control" required>
                            <option value="">Seleccione una parroquia</option>
                            <?php if ($parroquias && $parroquias->num_rows > 0): ?>
                                <?php while ($row = $parroquias->fetch_assoc()): ?>
                                    <option value="<?= $row['id'] ?>" data-municipio="<?= $row['municipio_id'] ?>" <?= ($row['id'] == ($registro['parroquia_id'] ?? 0)) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($row['nombre']) ?>
                                    </option>
                                <?php endwhile; ?>
                            <?php endif; ?>
                        </select>
                    </div>

                    <div class="field-group">
                        <label>Comunidad (*)</label>
                        <select name="comunidad_id" id="comunidad_id" class="form-control" required>
                            <option value="">Seleccione una comunidad</option>
                            <?php if ($comunidades && $comunidades->num_rows > 0): ?>
                                <?php while ($row = $comunidades->fetch_assoc()): ?>
                                    <option value="<?= $row['id'] ?>" data-parroquia="<?= $row['parroquia_id'] ?>" <?= ($row['id'] == ($registro['comunidad_id'] ?? 0)) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($row['nombre']) ?>
                                    </option>
                                <?php endwhile; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                </div>
                
                <div class="bloque">
                    <h3>Detalle (*)</h3>
                    <div class="field-group">
                        <label>Motivo (*)</label>
                        <textarea name="motivo" rows="4" required><?= htmlspecialchars($registro['motivo'] ?? '') ?></textarea>
                    </div>
                </div>
            </div>
            <div class="button-group">
                <button type="submit" class="btn-guardar"><i class="bi bi-floppy"></i> Actualizar</button>
                <a href="listar.php" class="btn-secondary">Cancelar</a>
            </div>
            <?php if (isset($error)): ?>
                <div class="alert alert-danger mt-3"><?= $error ?></div>
            <?php endif; ?>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const municipioSelect = document.getElementById('municipio_id');
    const parroquiaSelect = document.getElementById('parroquia_id');
    const comunidadSelect = document.getElementById('comunidad_id');
    
    // Guardamos todas las opciones originales
    const todasLasParroquias = Array.from(parroquiaSelect.querySelectorAll('option[data-municipio]'));
    const todasLasComunidades = Array.from(comunidadSelect.querySelectorAll('option[data-parroquia]'));
    
    // Valores actuales guardados en la BD
    const parroquiaActual = '<?= $registro['parroquia_id'] ?? '' ?>';
    const comunidadActual = '<?= $registro['comunidad_id'] ?? '' ?>'; // Ajustado a comunidad_id

    // 1. Filtrar Parroquias según el Municipio
    function filtrarParroquias() {
        const muniId = municipioSelect.value;
        parroquiaSelect.innerHTML = '<option value="">Seleccione una parroquia</option>';
        
        todasLasParroquias.forEach(function(opt) {
            if (!muniId || opt.dataset.municipio === muniId) {
                const clon = opt.cloneNode(true);
                if (clon.value === parroquiaActual) clon.selected = true;
                parroquiaSelect.appendChild(clon);
            }
        });
        
        // Al cambiar la parroquia, actualizamos las comunidades
        filtrarComunidades();
    }

    // 2. Filtrar Comunidades según la Parroquia
    function filtrarComunidades() {
        const parId = parroquiaSelect.value;
        comunidadSelect.innerHTML = '<option value="">Seleccione una comunidad</option>';
        
        todasLasComunidades.forEach(function(opt) {
            if (!parId || opt.dataset.parroquia === parId) {
                const clon = opt.cloneNode(true);
                if (clon.value === comunidadActual) clon.selected = true;
                comunidadSelect.appendChild(clon);
            }
        });
    }

    // 3. Escuchar los cambios
    municipioSelect.addEventListener('change', filtrarParroquias);
    parroquiaSelect.addEventListener('change', filtrarComunidades);
    
    // Ejecutamos un filtro inicial por si acaso
    if (municipioSelect.value) {
        filtrarParroquias();
    }
});
</script>
</body>
</html>