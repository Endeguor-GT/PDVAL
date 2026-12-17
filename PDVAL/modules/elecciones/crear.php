<?php
require_once __DIR__ . '/../../config.php';
require_once INCLUDES_PATH . '/protegido.php';
require_once INCLUDES_PATH . '/conexion.php';
require_once INCLUDES_PATH . '/funciones.php';

if (!$conn) die("Error de conexión.");

$municipios = $conn->query("SELECT id, nombre FROM municipios ORDER BY nombre");
$parroquias = $conn->query("SELECT id, nombre, municipio_id FROM parroquias ORDER BY nombre");
$comunas = $conn->query("SELECT id, nombre, parroquia_id FROM comunas ORDER BY nombre");
$comunidades = $conn->query("SELECT id, nombre, comuna_id FROM comunidades ORDER BY nombre");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $codigo = limpiar($_POST['codigo'] ?? '');
    $nombre = limpiar($_POST['nombre'] ?? '');
    $municipio_id = intval($_POST['municipio_id'] ?? 0);
    $parroquia_id = intval($_POST['parroquia_id'] ?? 0);
    $comuna_id = intval($_POST['comuna_id'] ?? 0);
    $comunidad_id = intval($_POST['comunidad_id'] ?? 0);

    if (empty($codigo) || empty($nombre) || $municipio_id <= 0 || $parroquia_id <= 0) {
        $error = "El código, nombre, municipio y parroquia son obligatorios.";
    } else {
        $stmt = $conn->prepare("INSERT INTO elecciones (codigo, nombre, municipio_id, parroquia_id, comuna_id, comunidad_id) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssiiii", $codigo, $nombre, $municipio_id, $parroquia_id, $comuna_id, $comunidad_id);
        if ($stmt->execute()) {
            redirect('modules/elecciones/listar.php');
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
    <title>Nueva Elección - PDVAL</title>
    <link href="<?= BASE_URL ?>/assets/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/bootstrap-icons/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/estilos.css">
    <style>
        .bloque { padding: 15px !important; margin-bottom: 15px !important; }
        .bloque h3 { font-size: 1.1rem; margin-bottom: 10px; }
        .field-group { margin-bottom: 8px !important; }
        .field-group label { font-size: 0.85rem; margin-bottom: 2px; }
        .form-control { padding: 6px 10px !important; font-size: 0.9rem !important; }
        .btn-sistema { background-color: #d1e7dd; color: #0f5132; border: 1px solid #badbcc; border-radius: 8px; font-weight: 600; display: inline-flex; align-items: center; gap: 6px; padding: 6px 15px; transition: all 0.3s; text-decoration: none; cursor: pointer; }
        .btn-sistema:hover { background-color: #badbcc; transform: translateY(-2px); }
    </style>
</head>
<body>
<?php include INCLUDES_PATH . '/header.php'; ?>
<div class="main-content">
    <div class="form-container">
        <h1>Nueva Elección</h1>
        
        <div class="bloque">
            <h3>Datos de la Elección (*)</h3>
            <form action="" method="POST">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div>
                        <div class="field-group">
                            <label>Código de la Elección (*)</label>
                            <input type="text" name="codigo" class="form-control" placeholder="Ej: ELE-2026-01" required>
                        </div>
                        <div class="field-group">
                            <label>Nombre de la Elección (*)</label>
                            <input type="text" name="nombre" class="form-control" placeholder="Ej: Elección de Voceros" required>
                        </div>
                        <div class="field-group">
                            <label>Municipio (*)</label>
                            <select name="municipio_id" id="municipio_id" class="form-control" required>
                                <option value="">Seleccione</option>
                                <?php while($row = $municipios->fetch_assoc()): ?><option value="<?= $row['id'] ?>"><?= htmlspecialchars($row['nombre']) ?></option><?php endwhile; ?>
                            </select>
                        </div>
                    </div>
                    <div>
                        <div class="field-group">
                            <label>Parroquia (*)</label>
                            <select name="parroquia_id" id="parroquia_id" class="form-control" required>
                                <option value="">Seleccione</option>
                                <?php while($row = $parroquias->fetch_assoc()): ?><option value="<?= $row['id'] ?>" data-municipio="<?= $row['municipio_id'] ?>"><?= htmlspecialchars($row['nombre']) ?></option><?php endwhile; ?>
                            </select>
                        </div>
                        <div class="field-group">
                            <label>Comuna</label>
                            <select name="comuna_id" id="comuna_id" class="form-control">
                                <option value="">Seleccione</option>
                                <?php while($row = $comunas->fetch_assoc()): ?><option value="<?= $row['id'] ?>" data-parroquia="<?= $row['parroquia_id'] ?>"><?= htmlspecialchars($row['nombre']) ?></option><?php endwhile; ?>
                            </select>
                        </div>
                        <div class="field-group">
                            <label>Comunidad</label>
                            <select name="comunidad_id" id="comunidad_id" class="form-control">
                                <option value="">Seleccione</option>
                                <?php while($row = $comunidades->fetch_assoc()): ?><option value="<?= $row['id'] ?>" data-comuna="<?= $row['comuna_id'] ?>"><?= htmlspecialchars($row['nombre']) ?></option><?php endwhile; ?>
                            </select>
                        </div>
                    </div>
                </div>
                <div style="text-align: right; margin-top: 15px;">
                    <button type="submit" class="btn-sistema"><i class="bi bi-floppy"></i> Guardar Elección</button>
                </div>
            </form>
        </div>
        <?php if (isset($error)): ?><div class="alert alert-danger mt-3"><?= $error ?></div><?php endif; ?>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const mun = document.getElementById('municipio_id'), par = document.getElementById('parroquia_id'), com = document.getElementById('comuna_id'), comu = document.getElementById('comunidad_id');
    const allParroquias = Array.from(par.querySelectorAll('option[data-municipio]'));
    const allComunas = Array.from(com.querySelectorAll('option[data-parroquia]'));
    const allComunidades = Array.from(comu.querySelectorAll('option[data-comuna]'));

    mun.addEventListener('change', function() {
        par.innerHTML = '<option value="">Seleccione</option>';
        allParroquias.forEach(opt => { if(opt.dataset.municipio === this.value) par.appendChild(opt.cloneNode(true)); });
        com.innerHTML = '<option value="">Seleccione</option>';
        comu.innerHTML = '<option value="">Seleccione</option>';
    });

    par.addEventListener('change', function() {
        com.innerHTML = '<option value="">Seleccione</option>';
        allComunas.forEach(opt => { if(opt.dataset.parroquia === this.value) com.appendChild(opt.cloneNode(true)); });
        comu.innerHTML = '<option value="">Seleccione</option>';
    });

    com.addEventListener('change', function() {
        comu.innerHTML = '<option value="">Seleccione</option>';
        allComunidades.forEach(opt => { if(opt.dataset.comuna === this.value) comu.appendChild(opt.cloneNode(true)); });
    });
});
</script>
</body>
</html>