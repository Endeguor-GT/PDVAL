<?php
require_once __DIR__ . '/../../config.php';
require_once INCLUDES_PATH . '/conexion.php';
require_once INCLUDES_PATH . '/funciones.php';

$comunidades = $conn->query("SELECT id, comunidad FROM comunidades ORDER BY comunidad");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $comunidad_id = intval($_POST['comunidad_id']);
    $nombre_casa = limpiar($_POST['nombre_casa']);
    $habitantes = intval($_POST['habitantes']);
    $municipio = limpiar($_POST['municipio']);
    $parroquia = limpiar($_POST['parroquia']);
    $vulnerable = isset($_POST['vulnerable']) ? 1 : 0;

    $sql = "INSERT INTO casas_familiares (comunidad_id, nombre, habitantes, municipio, parroquia, vulnerable)
        VALUES ($comunidad_id, '$nombre_casa', $habitantes, '$municipio', '$parroquia', $vulnerable)";

    if ($conn->query($sql)) {
        redirect('modules/casa_familiar/listar.php');
    } else {
        $error = "Error: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nueva Casa Familiar - PDVAL</title>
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
            <h1>Nueva Casa Familiar</h1>
            <div class="bloques-container">
                <div class="bloque">
                    <h3>Datos de la Casa</h3>
                    <div class="field-group">
                        <label>Comunidad</label>
                        <select name="comunidad_id" required>
                            <option value="">Seleccione una comunidad</option>
                            <?php while ($row = $comunidades->fetch_assoc()): ?>
                                <option value="<?= $row['id'] ?>"><?= htmlspecialchars($row['comunidad']) ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="field-group">
                        <label>Nombre de la Casa</label>
                        <input type="text" name="nombre_casa" placeholder="Ej: Casa Familiar Pérez" required>
                    </div>
                    <div class="field-group">
                        <label>Número de Habitantes</label>
                        <input type="number" name="habitantes" placeholder="Cantidad de personas" required>
                    </div>
                </div>
                <div class="bloque">
                    <h3>Ubicación y Puntos</h3>
                    <div class="field-group">
                        <label>Municipio</label>
                        <input list="municipiosList" name="municipio" placeholder="Ej: Bruzual" required>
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
                        <input list="parroquiasList" name="parroquia" placeholder="Ej: Chivacoa" required>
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
                        <input type="checkbox" name="vulnerable" value="1"> Marcar como vulnerable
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
</body>
</html>