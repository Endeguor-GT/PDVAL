<?php
require_once __DIR__ . '/../../config.php';
require_once INCLUDES_PATH . '/conexion.php';
require_once INCLUDES_PATH . '/funciones.php';

if (!$conn) die("Error de conexión.");

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$registro = $conn->query("SELECT * FROM despacho_alimentos WHERE id = $id")->fetch_assoc();
if (!$registro) redirect('modules/despacho_alimentos/listar.php');

$instituciones = $conn->query("SELECT id, nombre FROM instituciones ORDER BY nombre");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $institucion_id = intval($_POST['institucion_id']);
    $fecha_entrega = $_POST['fecha_entrega'];
    $cantidad_kilos = floatval($_POST['cantidad_kilos']);
    $beneficiario = limpiar($_POST['beneficiario']);
    $cedula_beneficiario = limpiar($_POST['cedula_beneficiario']);

    $sql = "UPDATE despacho_alimentos SET
            institucion_id = $institucion_id,
            fecha_entrega = '$fecha_entrega',
            cantidad_kilos = $cantidad_kilos,
            beneficiario = '$beneficiario',
            cedula_beneficiario = '$cedula_beneficiario'
            WHERE id = $id";

    if ($conn->query($sql)) {
        redirect('modules/despacho_alimentos/listar.php');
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
    <title>Editar Despacho de Alimentos - PDVAL</title>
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
            <h1>Editar Despacho de Alimentos</h1>
            <div class="bloques-container">
                <div class="bloque">
                    <h3>Datos del Despacho</h3>
                    <div class="field-group">
                        <label>Institución</label>
                        <select name="institucion_id" class="form-control" required>
                            <option value="">Seleccione una institución</option>
                            <?php if ($instituciones && $instituciones->num_rows > 0): ?>
                                <?php while ($row = $instituciones->fetch_assoc()): ?>
                                    <option value="<?= $row['id'] ?>" <?= ($row['id'] == $registro['institucion_id']) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($row['nombre']) ?>
                                    </option>
                                <?php endwhile; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                    <div class="field-group">
                        <label>Fecha de Entrega</label>
                        <input type="date" name="fecha_entrega" value="<?= $registro['fecha_entrega'] ?>" required>
                    </div>
                </div>
                <div class="bloque">
                    <h3>Detalles</h3>
                    <div class="field-group">
                        <label>Cantidad (Kg)</label>
                        <input type="number" step="0.01" name="cantidad_kilos" value="<?= $registro['cantidad_kilos'] ?>" required>
                    </div>
                    <div class="field-group">
                        <label>Beneficiario</label>
                        <input type="text" name="beneficiario" value="<?= htmlspecialchars($registro['beneficiario']) ?>" required>
                    </div>
                    <div class="field-group">
                        <label>Cédula del Beneficiario</label>
                        <input type="text" name="cedula_beneficiario" value="<?= htmlspecialchars($registro['cedula_beneficiario']) ?>" required>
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