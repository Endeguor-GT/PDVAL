<?php
require_once __DIR__ . '/../../config.php';
require_once INCLUDES_PATH . '/conexion.php';
require_once INCLUDES_PATH . '/funciones.php';

if (!$conn) die("Error de conexión.");

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$registro = $conn->query("SELECT * FROM motivos WHERE id = $id")->fetch_assoc();
if (!$registro) redirect('modules/motivos/listar.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $comunidad = limpiar($_POST['comunidad']);
    $municipio = limpiar($_POST['municipio'] ?? '');
    $parroquia = limpiar($_POST['parroquia'] ?? '');
    $motivo = limpiar($_POST['motivo']);

    $sql = "UPDATE motivos SET
            comunidad = '$comunidad',
            municipio = '$municipio',
            parroquia = '$parroquia',
            motivo = '$motivo'
            WHERE id = $id";

    if ($conn->query($sql)) {
        redirect('modules/motivos/listar.php');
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
    <title>Editar Motivo - PDVAL</title>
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
            <h1>Editar Motivo</h1>
            <div class="bloques-container">
                <div class="bloque">
                    <h3>Datos de Ubicación</h3>
                    <div class="field-group">
                        <label>Comunidad</label>
                        <input type="text" name="comunidad" value="<?= htmlspecialchars($registro['comunidad']) ?>" required>
                    </div>
                    <div class="field-group">
                        <label>Municipio</label>
                        <input list="municipiosList" name="municipio" value="<?= htmlspecialchars($registro['municipio'] ?? '') ?>" placeholder="Ej: Bruzual">
                        <datalist id="municipiosList">...</datalist>
                    </div>
                    <div class="field-group">
                        <label>Parroquia</label>
                        <input list="parroquiasList" name="parroquia" value="<?= htmlspecialchars($registro['parroquia'] ?? '') ?>" placeholder="Ej: Chivacoa">
                        <datalist id="parroquiasList">...</datalist>
                    </div>
                </div>
                <div class="bloque">
                    <h3>Detalle</h3>
                    <div class="field-group">
                        <label>Motivo</label>
                        <textarea name="motivo" rows="4" required><?= htmlspecialchars($registro['motivo']) ?></textarea>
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
</body>
</html>