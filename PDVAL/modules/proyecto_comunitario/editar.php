<?php
require_once __DIR__ . '/../../config.php';
require_once INCLUDES_PATH . '/conexion.php';
require_once INCLUDES_PATH . '/funciones.php';

if (!$conn) die("Error de conexión.");

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$registro = $conn->query("SELECT * FROM proyectos_comunitarios WHERE id = $id")->fetch_assoc();
if (!$registro) redirect('modules/proyecto_comunitario/listar.php');

$municipios = $conn->query("SELECT id, nombre FROM municipios ORDER BY nombre");
$parroquias = $conn->query("SELECT id, nombre, municipio_id FROM parroquias ORDER BY nombre");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = limpiar($_POST['nombre']);
    $municipio_id = intval($_POST['municipio_id'] ?? 0);
    $parroquia_id = intval($_POST['parroquia_id'] ?? 0);
    $estado = $_POST['estado'] ?? 'Pendiente';

    $mun_sql = $municipio_id > 0 ? $municipio_id : 'NULL';
    $par_sql = $parroquia_id > 0 ? $parroquia_id : 'NULL';

    $sql = "UPDATE proyectos_comunitarios SET nombre='$nombre', municipio_id=$mun_sql, parroquia_id=$par_sql, estado='$estado' WHERE id=$id";
    if ($conn->query($sql)) redirect('modules/proyecto_comunitario/listar.php');
    else $error = "Error: " . $conn->error;
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Editar Proyecto - PDVAL</title>
    <link href="<?= BASE_URL ?>/assets/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/bootstrap-icons/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/estilos.css">
</head>
<body>
<?php include INCLUDES_PATH . '/header.php'; ?>
<div class="main-content">
    <div class="form-container">
        <form action="" method="POST">
            <h1>Editar Proyecto</h1>
            <div class="bloques-container">
                <div class="bloque">
                    <h3>Datos del Proyecto</h3>
                    <div class="field-group">
                        <label>Nombre del Proyecto (*)</label>
                        <input type="text" name="nombre" value="<?= htmlspecialchars($registro['nombre']) ?>" required>
                    </div>
                </div>
                <div class="bloque">
                    <h3>Ubicación y Estado</h3>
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

                    <!-- ESTADO CORREGIDO CON ESTILOS EN LÍNEA FORZADOS -->
                    <div class="field-group">
                        <label>Estado</label>
                        
                        <div style="display: flex; align-items: center; margin-bottom: 8px; margin-top: 8px;">
                            <input type="radio" name="estado" value="Aprobado" id="aprobado" style="width: 18px !important; height: 18px !important; margin: 0 !important; margin-right: 8px !important; cursor: pointer;" <?= $registro['estado'] == 'Aprobado' ? 'checked' : '' ?>>
                            <label for="aprobado" style="margin: 0 !important; font-weight: normal !important; font-size: 0.95rem; cursor: pointer;">Aprobado</label>
                        </div>
                        
                        <div style="display: flex; align-items: center; margin-bottom: 8px;">
                            <input type="radio" name="estado" value="Denegado" id="denegado" style="width: 18px !important; height: 18px !important; margin: 0 !important; margin-right: 8px !important; cursor: pointer;" <?= $registro['estado'] == 'Denegado' ? 'checked' : '' ?>>
                            <label for="denegado" style="margin: 0 !important; font-weight: normal !important; font-size: 0.95rem; cursor: pointer;">Denegado</label>
                        </div>
                        
                        <div style="display: flex; align-items: center;">
                            <input type="radio" name="estado" value="Pendiente" id="pendiente" style="width: 18px !important; height: 18px !important; margin: 0 !important; margin-right: 8px !important; cursor: pointer;" <?= $registro['estado'] == 'Pendiente' ? 'checked' : '' ?>>
                            <label for="pendiente" style="margin: 0 !important; font-weight: normal !important; font-size: 0.95rem; cursor: pointer;">Pendiente</label>
                        </div>
                    </div>

                </div>
            </div>
            <div class="button-group">
                <button type="submit" class="btn-guardar"><i class="bi bi-floppy"></i> Actualizar</button>
                <a href="listar.php" class="btn-secondary" style="margin-left:10px; text-decoration:none; padding:8px 15px;">Cancelar</a>
            </div>
        </form>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const mun = document.getElementById('municipio_id'), par = document.getElementById('parroquia_id');
    const allParroquias = Array.from(par.querySelectorAll('option[data-municipio]'));
    const currentPar = par.value;
    function filtrar() {
        par.innerHTML = '<option value="">Seleccione</option>';
        allParroquias.forEach(opt => { 
            if(!mun.value || opt.dataset.municipio === mun.value) {
                const clone = opt.cloneNode(true);
                if(clone.value === currentPar) clone.selected = true;
                par.appendChild(clone);
            }
        });
    }
    mun.addEventListener('change', filtrar);
    filtrar();
});
</script>
</body>
</html>