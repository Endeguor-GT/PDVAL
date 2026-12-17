<?php
require_once __DIR__ . '/../../config.php';
require_once INCLUDES_PATH . '/conexion.php';
require_once INCLUDES_PATH . '/funciones.php';

if (!$conn) die("Error de conexión.");

$id = intval($_GET['id'] ?? 0);
$registro = $conn->query("SELECT * FROM red_1x10 WHERE id = $id")->fetch_assoc();
if (!$registro) redirect('modules/red_1x10/listar.php');

$municipios = $conn->query("SELECT id, nombre FROM municipios ORDER BY nombre");
$parroquias = $conn->query("SELECT id, nombre, municipio_id FROM parroquias ORDER BY nombre");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $telefono = limpiar($_POST['telefono'] ?? '');
    $municipio_id = intval($_POST['municipio_id'] ?? 0);
    $parroquia_id = intval($_POST['parroquia_id'] ?? 0);
    $centro_votacion = limpiar($_POST['centro_votacion'] ?? '');

    $mun_sql = $municipio_id > 0 ? $municipio_id : 'NULL';
    $par_sql = $parroquia_id > 0 ? $parroquia_id : 'NULL';

    $sql = "UPDATE red_1x10 SET 
            telefono = '$telefono', 
            municipio_id = $mun_sql, 
            parroquia_id = $par_sql, 
            centro_votacion = '$centro_votacion'
            WHERE id = $id";
            
    if ($conn->query($sql)) {
        redirect('modules/red_1x10/listar.php');
    } else {
        $error = "Error: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Editar Registro 1x10 - PDVAL</title>
    <link href="<?= BASE_URL ?>/assets/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/bootstrap-icons/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/estilos.css">
</head>
<body>
<?php include INCLUDES_PATH . '/header.php'; ?>
<div class="main-content">
    <div class="form-container">
        <form action="" method="POST">
            <h1>Editar Registro 1x10</h1>
            <div class="bloques-container">
                <div class="bloque">
                    <h3>Datos del Líder</h3>
                    <div class="field-group">
                        <label>Cédula</label>
                        <input type="text" value="<?= htmlspecialchars($registro['cedula']) ?>" readonly style="background: #f0f0f0;">
                    </div>
                    <div class="field-group">
                        <label>Nombre y Apellido</label>
                        <input type="text" value="<?= htmlspecialchars($registro['nombre'] . ' ' . $registro['apellido']) ?>" readonly style="background: #f0f0f0;">
                    </div>
                    <div class="field-group">
                        <label>Cargo</label>
                        <input type="text" value="<?= htmlspecialchars($registro['cargo']) ?>" readonly style="background: #f0f0f0;">
                    </div>
                    <div class="field-group">
                        <label>Teléfono</label>
                        <input type="tel" name="telefono" value="<?= htmlspecialchars($registro['telefono']) ?>">
                    </div>
                </div>
                <div class="bloque">
                    <h3>Ubicación y Votación</h3>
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
                        <select name="parroquia_id" id="parroquia_id" class="form-control">
                            <option value="">Seleccione</option>
                            <?php while($row = $parroquias->fetch_assoc()): ?>
                                <option value="<?= $row['id'] ?>" data-municipio="<?= $row['municipio_id'] ?>" <?= ($row['id'] == $registro['parroquia_id']) ? 'selected' : '' ?>><?= htmlspecialchars($row['nombre']) ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="field-group">
                        <label>Centro de Votación</label>
                        <input type="text" name="centro_votacion" value="<?= htmlspecialchars($registro['centro_votacion']) ?>" required>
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
    const mun = document.getElementById('municipio_id');
    const par = document.getElementById('parroquia_id');
    const ops = Array.from(par.querySelectorAll('option[data-municipio]'));
    const parActual = '<?= $registro['parroquia_id'] ?>';

    function filtrar() {
        par.innerHTML = '<option value="">Seleccione</option>';
        ops.forEach(o => {
            if(!mun.value || o.dataset.municipio === mun.value) {
                const c = o.cloneNode(true);
                if(c.value === parActual) c.selected = true;
                par.appendChild(c);
            }
        });
    }
    mun.addEventListener('change', filtrar);
    filtrar(); // Ejecutar al cargar
});
</script>
</body>
</html>