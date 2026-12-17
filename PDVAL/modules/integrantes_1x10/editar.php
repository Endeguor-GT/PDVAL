<?php
require_once __DIR__ . '/../../config.php';
require_once INCLUDES_PATH . '/conexion.php';
require_once INCLUDES_PATH . '/funciones.php';

if (!$conn) die("Error de conexión.");

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$registro = $conn->query("SELECT * FROM integrantes_1x10 WHERE id = $id")->fetch_assoc();
if (!$registro) redirect('modules/integrantes_1x10/listar.php');

$casos = $conn->query("SELECT id, codigo_folio, nombre_caso FROM casos_1x10 ORDER BY nombre_caso");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $telefono = limpiar($_POST['telefono'] ?? '');
    $caso_id = intval($_POST['caso_1x10_id'] ?? 0);
    $verificado = isset($_POST['verificado']) ? intval($_POST['verificado']) : 0;

    $caso_id_sql = $caso_id > 0 ? $caso_id : 'NULL';

    $sql = "UPDATE integrantes_1x10 SET
            telefono = '$telefono',
            caso_1x10_id = $caso_id_sql,
            verificado = $verificado
            WHERE id = $id";

    if ($conn->query($sql)) {
        redirect('modules/integrantes_1x10/listar.php');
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
    <title>Editar Integrante 1x10 - PDVAL</title>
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
            <h1>Editar Integrante 1x10</h1>

            <div class="bloques-container">
                <div class="bloque">
                    <h3>Datos del Ciudadano</h3>
                    <div class="field-group">
                        <label>Cédula</label>
                        <input type="text" value="<?= htmlspecialchars($registro['cedula']) ?>" readonly style="background: #f0f0f0;">
                    </div>
                    <div class="field-group">
                        <label>Nombre</label>
                        <input type="text" value="<?= htmlspecialchars($registro['nombre']) ?>" readonly style="background: #f0f0f0;">
                    </div>
                    <div class="field-group">
                        <label>Apellido</label>
                        <input type="text" value="<?= htmlspecialchars($registro['apellido']) ?>" readonly style="background: #f0f0f0;">
                    </div>
                </div>

                <div class="bloque">
                    <h3>Datos del Integrante</h3>
                    <div class="field-group">
                        <label>Teléfono de Contacto</label>
                        <input type="tel" name="telefono" value="<?= htmlspecialchars($registro['telefono'] ?? '') ?>">
                    </div>
                    <div class="field-group">
                        <label>Seleccione Caso / Grupo 1x10</label>
                        <select name="caso_1x10_id" required>
                            <option value="">Seleccione un caso</option>
                            <?php if ($casos && $casos->num_rows > 0): ?>
                                <?php while ($row = $casos->fetch_assoc()): ?>
                                    <option value="<?= $row['id'] ?>" <?= ($row['id'] == $registro['caso_1x10_id']) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars(($row['codigo_folio'] ? $row['codigo_folio'] . ' - ' : '') . $row['nombre_caso']) ?>
                                    </option>
                                <?php endwhile; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                    <div class="field-group">
                        <label>Estatus de Verificación</label><br>
                        <label style="display: inline-block; margin-right: 1rem;">
                            <input type="radio" name="verificado" value="1" <?= ($registro['verificado'] == 1) ? 'checked' : '' ?>> Sí
                        </label>
                        <label style="display: inline-block;">
                            <input type="radio" name="verificado" value="0" <?= ($registro['verificado'] == 0) ? 'checked' : '' ?>> No
                        </label>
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