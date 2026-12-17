<?php
require_once __DIR__ . '/../../config.php';
require_once INCLUDES_PATH . '/conexion.php';
require_once INCLUDES_PATH . '/funciones.php';

if (!$conn) die("Error de conexión.");

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$registro = $conn->query("SELECT * FROM responsables_misiones WHERE id = $id")->fetch_assoc();
if (!$registro) redirect('modules/responsables_misiones/listar.php');

$misiones = $conn->query("SELECT id, nombre FROM bases_misiones ORDER BY nombre");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mision_id = intval($_POST['mision_id'] ?? 0);
    $nombre = limpiar($_POST['nombre']);
    $apellido = limpiar($_POST['apellido']);
    $telefono = limpiar($_POST['telefono']);

    if ($mision_id > 0 && !empty($nombre)) {
        $sql = "UPDATE responsables_misiones SET 
                mision_id = $mision_id, 
                nombre = '$nombre', 
                apellido = '$apellido', 
                telefono = '$telefono' 
                WHERE id = $id";
        if ($conn->query($sql)) {
            redirect('modules/responsables_misiones/listar.php');
        } else {
            $error = "Error al actualizar: " . $conn->error;
        }
    } else {
        $error = "Complete los campos obligatorios.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Editar Responsable de Misión - PDVAL</title>
    <link href="<?= BASE_URL ?>/assets/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/bootstrap-icons/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/estilos.css">
</head>
<body>
<?php include INCLUDES_PATH . '/header.php'; ?>
<div class="main-content">
    <div class="form-container">
        <h1>Editar Responsable de Misión</h1>
        <div class="bloques-container">
            <div class="bloque">
                <h3>Datos Personales</h3>
                <div class="field-group">
                    <label>Cédula</label>
                    <input type="text" value="<?= htmlspecialchars($registro['cedula']) ?>" readonly style="background: #f0f0f0;">
                </div>
                <div class="field-group">
                    <label>Nombre</label>
                    <input type="text" name="nombre" value="<?= htmlspecialchars($registro['nombre']) ?>" required>
                </div>
                <div class="field-group">
                    <label>Apellido</label>
                    <input type="text" name="apellido" value="<?= htmlspecialchars($registro['apellido']) ?>">
                </div>
                <div class="field-group">
                    <label>Teléfono</label>
                    <input type="tel" name="telefono" value="<?= htmlspecialchars($registro['telefono']) ?>">
                </div>
            </div>
            <div class="bloque">
                <h3>Ubicación</h3>
                <div class="field-group">
                    <label>Base de Misión (*)</label>
                    <select name="mision_id" class="form-control" required>
                        <option value="">Seleccione...</option>
                        <?php while($m = $misiones->fetch_assoc()): ?>
                            <option value="<?= $m['id'] ?>" <?= ($m['id'] == $registro['mision_id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($m['nombre']) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
            </div>
        </div>
        <div class="button-group">
            <button type="submit" class="btn-guardar"><i class="bi bi-floppy"></i> Actualizar</button>
            <a href="listar.php" class="btn-secondary" style="margin-left:10px; text-decoration:none; padding:8px 15px;">Cancelar</a>
        </div>
    </div>
</div>
</body>
</html>