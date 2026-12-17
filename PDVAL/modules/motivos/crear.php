<?php
require_once __DIR__ . '/../../config.php';
require_once INCLUDES_PATH . '/conexion.php';
require_once INCLUDES_PATH . '/funciones.php';

if (!$conn) die("Error de conexión.");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $comunidad = limpiar($_POST['comunidad']);
    $municipio = limpiar($_POST['municipio'] ?? '');
    $parroquia = limpiar($_POST['parroquia'] ?? '');
    $motivo = limpiar($_POST['motivo']);

    if (empty($comunidad) || empty($motivo)) {
        $error = "Los campos Comunidad y Motivo son obligatorios.";
    } else {
        $sql = "INSERT INTO motivos (comunidad, municipio, parroquia, motivo)
                VALUES ('$comunidad', '$municipio', '$parroquia', '$motivo')";
        if ($conn->query($sql)) {
            redirect('modules/motivos/listar.php');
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
    <title>Nuevo Motivo - PDVAL</title>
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
            <h1>Nuevo Motivo</h1>
            <div class="bloques-container">
                <div class="bloque">
                    <h3>Datos de Ubicación</h3>
                    <div class="field-group">
                        <label>Comunidad</label>
                        <input type="text" name="comunidad" placeholder="Nombre de la comunidad" required>
                    </div>
                    <div class="field-group">
                        <label>Municipio</label>
                        <input list="municipiosList" name="municipio" placeholder="Ej: Bruzual">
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
                        <input list="parroquiasList" name="parroquia" placeholder="Ej: Chivacoa">
                        <datalist id="parroquiasList">
                            <option value="San Pablo"><option value="Aroa"><option value="Chivacoa">
                            <option value="Cocorote"><option value="Independencia"><option value="Boraure">
                            <option value="Yumare"><option value="Nirgua"><option value="Sabana de Parra">
                            <option value="Yaritagua"><option value="San Felipe"><option value="Guama">
                            <option value="Urachiche"><option value="Farriar">
                        </datalist>
                    </div>
                </div>
                <div class="bloque">
                    <h3>Detalle</h3>
                    <div class="field-group">
                        <label>Motivo</label>
                        <textarea name="motivo" rows="4" placeholder="Describa el motivo..." required></textarea>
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