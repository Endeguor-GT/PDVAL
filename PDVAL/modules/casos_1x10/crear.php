<?php
require_once __DIR__ . '/../../config.php';
require_once INCLUDES_PATH . '/conexion.php';
require_once INCLUDES_PATH . '/funciones.php';

if (!$conn) die("Error de conexión.");

$municipios = $conn->query("SELECT id, nombre FROM municipios ORDER BY nombre");
$parroquias = $conn->query("SELECT id, nombre, municipio_id FROM parroquias ORDER BY nombre");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $codigo_folio = limpiar($_POST['codigo_folio'] ?? '');
    $cedula_lider = limpiar($_POST['cedula_lider'] ?? '');
    $nombre_caso = limpiar($_POST['nombre_caso'] ?? '');
    $categoria = limpiar($_POST['categoria'] ?? '');
    $municipio_id = intval($_POST['municipio_id'] ?? 0);
    $parroquia_id = intval($_POST['parroquia_id'] ?? 0);
    $estatus = $_POST['estatus'] ?? 'Pendiente';

    $municipio_id_sql = $municipio_id > 0 ? $municipio_id : 'NULL';
    $parroquia_id_sql = $parroquia_id > 0 ? $parroquia_id : 'NULL';

    if (empty($nombre_caso) || empty($categoria)) {
        $error = "El nombre del caso y la categoría son obligatorios.";
    } else {
        $sql = "INSERT INTO casos_1x10 (codigo_folio, cedula_lider, nombre_caso, categoria, municipio_id, parroquia_id, estatus)
                VALUES ('$codigo_folio', '$cedula_lider', '$nombre_caso', '$categoria', $municipio_id_sql, $parroquia_id_sql, '$estatus')";

        if ($conn->query($sql)) {
            redirect('modules/casos_1x10/listar.php');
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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nuevo Caso 1x10 - PDVAL</title>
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
            <h1>Nuevo Caso 1x10</h1>
            <div class="bloques-container">
                <div class="bloque">
                    <h3>Datos del Caso / Líder</h3>
                    <div class="field-group">
                        <label>Código / Folio</label>
                        <input type="text" name="codigo_folio" placeholder="Ej: 1X10-001" pattern="[A-Za-z0-9-]+">
                    </div>
                    <div class="field-group">
                        <label>Cédula del Líder</label>
                        <input type="text" name="cedula_lider" placeholder="V-12345678">
                    </div>
                    <div class="field-group">
                        <label>Nombre del Caso / Solicitud</label>
                        <input type="text" name="nombre_caso" placeholder="Ej: Reparación de red eléctrica - Comunidad Rivas" required>
                    </div>
                    <div class="field-group">
                        <label>Categoría</label>
                        <select name="categoria" required>
                            <option value="">Seleccione una categoría</option>
                            <option value="Agua">Agua</option>
                            <option value="Electricidad">Electricidad</option>
                            <option value="Alimentación">Alimentación</option>
                            <option value="Infraestructura">Infraestructura</option>
                            <option value="Salud">Salud</option>
                        </select>
                    </div>
                </div>
                <div class="bloque">
                    <h3>Ubicación y Estatus</h3>
                    <div class="field-group">
                        <label>Municipio</label>
                        <select name="municipio_id" id="municipio_id" class="form-control" required>
                            <option value="">Seleccione un municipio</option>
                            <?php if ($municipios && $municipios->num_rows > 0): ?>
                                <?php while ($row = $municipios->fetch_assoc()): ?>
                                    <option value="<?= $row['id'] ?>"><?= htmlspecialchars($row['nombre']) ?></option>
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
                                    <option value="<?= $row['id'] ?>" data-municipio="<?= $row['municipio_id'] ?>">
                                        <?= htmlspecialchars($row['nombre']) ?>
                                    </option>
                                <?php endwhile; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                    <div class="field-group">
                        <label>Estatus</label><br>
                        <input type="radio" name="estatus" value="Pendiente" id="pendiente" checked>
                        <label for="pendiente">Pendiente</label>
                        <input type="radio" name="estatus" value="En Proceso" id="enproceso">
                        <label for="enproceso">En Proceso</label>
                        <input type="radio" name="estatus" value="Aprobado" id="aprobado">
                        <label for="aprobado" style="color: #2b5e2b;">Aprobado</label>
                        <input type="radio" name="estatus" value="Denegado" id="denegado">
                        <label for="denegado" style="color: #c62828;">Denegado</label>
                    </div>
                </div>
            </div>
            <div class="button-group">
                <button type="submit" class="btn-guardar"><i class="bi bi-floppy"></i> Guardar</button>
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
    const todasLasOpciones = Array.from(parroquiaSelect.querySelectorAll('option[data-municipio]'));

    function filtrarParroquias() {
        const muniId = municipioSelect.value;
        parroquiaSelect.innerHTML = '<option value="">Seleccione una parroquia</option>';
        todasLasOpciones.forEach(function(opt) {
            if (!muniId || opt.dataset.municipio === muniId) {
                parroquiaSelect.appendChild(opt.cloneNode(true));
            }
        });
    }

    municipioSelect.addEventListener('change', filtrarParroquias);
});
</script>
</body>
</html>