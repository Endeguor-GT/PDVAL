<?php
require_once __DIR__ . '/../../config.php';
require_once INCLUDES_PATH . '/conexion.php';
require_once INCLUDES_PATH . '/funciones.php';

if (!$conn) die("Error de conexión.");

$instituciones = $conn->query("SELECT id, nombre FROM instituciones ORDER BY nombre");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $institucion_id = intval($_POST['institucion_id']);
    $fecha_entrega = $_POST['fecha_entrega'];
    $cantidad_kilos = floatval($_POST['cantidad_kilos']);
    $beneficiario = limpiar($_POST['beneficiario']);
    $cedula_beneficiario = limpiar($_POST['cedula_beneficiario']);

    if ($institucion_id <= 0) {
        $error = "Debe seleccionar una institución.";
    } else {
        $sql = "INSERT INTO despacho_alimentos (institucion_id, fecha_entrega, cantidad_kilos, beneficiario, cedula_beneficiario)
                VALUES ($institucion_id, '$fecha_entrega', $cantidad_kilos, '$beneficiario', '$cedula_beneficiario')";

        if ($conn->query($sql)) {
            redirect('modules/despacho_alimentos/listar.php');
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
    <title>Nuevo Despacho de Alimentos - PDVAL</title>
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
            <h1>Nuevo Despacho de Alimentos</h1>
            <div class="bloques-container">
                <div class="bloque">
                    <h3>Datos del Despacho</h3>
                    <div class="field-group">
                        <label>Institución</label>
                        <select name="institucion_id" class="form-control" required>
                            <option value="">Seleccione una institución</option>
                            <?php if ($instituciones && $instituciones->num_rows > 0): ?>
                                <?php while ($row = $instituciones->fetch_assoc()): ?>
                                    <option value="<?= $row['id'] ?>"><?= htmlspecialchars($row['nombre']) ?></option>
                                <?php endwhile; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                    <div class="field-group">
                        <label>Fecha de Entrega</label>
                        <input type="date" name="fecha_entrega" required>
                    </div>
                </div>
                <div class="bloque">
                    <h3>Detalles</h3>
                    <div class="field-group">
                        <label>Cantidad (Kg)</label>
                        <input type="number" step="0.01" name="cantidad_kilos" placeholder="Ej: 250.50" required>
                    </div>
                    <div class="field-group">
                        <label>Beneficiario</label>
                        <input type="text" name="beneficiario" placeholder="Nombre completo" required>
                    </div>
                    <div class="field-group">
                        <label>Cédula del Beneficiario</label>
                        <input type="text" name="cedula_beneficiario" placeholder="V-12345678" required>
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