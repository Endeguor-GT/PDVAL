<?php
require_once __DIR__ . '/../../config.php';
require_once INCLUDES_PATH . '/conexion.php';
require_once INCLUDES_PATH . '/funciones.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id == 0) {
    redirect('modules/casa_familiar/listar.php');
}

// Obtener el registro actual
$result = $conn->query("SELECT * FROM casas_familiares WHERE id = $id");
if ($result->num_rows == 0) {
    redirect('modules/casa_familiar/listar.php');
}
$registro = $result->fetch_assoc();

// Obtener todas las comunidades para el select
$comunidades = $conn->query("SELECT id, comunidad FROM comunidades ORDER BY comunidad");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $comunidad_id = intval($_POST['comunidad_id']);
    $nombre = limpiar($_POST['nombre_casa']); // name del input es nombre_casa
    $habitantes = intval($_POST['habitantes']);
    $municipio = limpiar($_POST['municipio']);
    $parroquia = limpiar($_POST['parroquia']);
    $vulnerable = isset($_POST['vulnerable']) ? 1 : 0;

    $sql = "UPDATE casas_familiares SET
            comunidad_id = $comunidad_id,
            nombre = '$nombre',
            habitantes = $habitantes,
            municipio = '$municipio',
            parroquia = '$parroquia',
            vulnerable = $vulnerable
            WHERE id = $id";

    if ($conn->query($sql)) {
        redirect('modules/casa_familiar/listar.php');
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
    <title>Editar Casa Familiar - PDVAL</title>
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
            <h1>Editar Casa Familiar</h1>
            <div class="bloques-container">
                <div class="bloque">
                    <h3>Datos de la Casa</h3>
                    <div class="field-group">
                        <label>Comunidad</label>
                        <select name="comunidad_id" required>
                            <?php while ($row = $comunidades->fetch_assoc()): ?>
                                <option value="<?= $row['id'] ?>" <?= ($row['id'] == $registro['comunidad_id']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($row['comunidad']) ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="field-group">
                        <label>Nombre de la Casa</label>
                        <input type="text" name="nombre_casa" value="<?= htmlspecialchars($registro['nombre']) ?>" required>
                    </div>
                    <div class="field-group">
                        <label>Habitantes</label>
                        <input type="number" name="habitantes" value="<?= $registro['habitantes'] ?>" required>
                    </div>
                </div>
                <div class="bloque">
                    <h3>Ubicación y Puntos</h3>
                    <div class="field-group">
                        <label>Municipio</label>
                        <input list="municipiosList" name="municipio" value="<?= htmlspecialchars($registro['municipio']) ?>" required>
                        <datalist id="municipiosList">
                            <option value="Aristides Bastidas"><option value="Bolivar"><option value="Bruzual">
                            <option value="Cocorote"><option value="Independencia"><option value="La Trinidad">
                            <option value="Manuel Monge"><option value="Nirgua"><option value="Paez">
                            <option value="Peña"><option value="San Felipe"><option value="Sucre">
                            <option value="Urachiche"><option value="Veroes">
                        </datalist>
                    </div>
                    <div class="field-group">
                        <label>Parroquia</label>
                        <input list="parroquiasList" name="parroquia" value="<?= htmlspecialchars($registro['parroquia']) ?>" required>
                        <datalist id="parroquiasList">
                            <option value="San Pablo"><option value="Aroa"><option value="Chivacoa">
                            <option value="Cocorote"><option value="Independencia"><option value="Boraure">
                            <option value="Yumare"><option value="Nirgua"><option value="Sabana de Parra">
                            <option value="Yaritagua"><option value="San Felipe"><option value="Guama">
                            <option value="Urachiche"><option value="Farriar">
                        </datalist>
                    </div>
                    <div class="field-group">
                        <label>Vulnerable</label>
                        <input type="checkbox" name="vulnerable" value="1" <?= $registro['vulnerable'] ? 'checked' : '' ?>> Marcar como vulnerable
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