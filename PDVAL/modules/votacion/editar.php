<?php
require_once __DIR__ . '/../../config.php';
require_once INCLUDES_PATH . '/conexion.php';
require_once INCLUDES_PATH . '/funciones.php';

if (!$conn) die("Error de conexión.");

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) {
    redirect('modules/votacion/listar.php');
}

$sql = "SELECT * FROM votos WHERE id = $id";
$result = $conn->query($sql);
if ($result->num_rows === 0) {
    redirect('modules/votacion/listar.php');
}
$voto = $result->fetch_assoc();

$cedula = $voto['cedula_ciudadano'];
$ciudadano = null;
if ($cedula) {
    $ciudadano_result = $conn->query("SELECT * FROM ciudadanos WHERE cedula = '$cedula'");
    if ($ciudadano_result && $ciudadano_result->num_rows > 0) {
        $ciudadano = $ciudadano_result->fetch_assoc();
    }
}

$proyectos = $conn->query("SELECT id, nombre FROM proyectos_comunitarios ORDER BY nombre");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $proyecto_id = intval($_POST['proyecto_id'] ?? 0);
    $aprobado = intval($_POST['aprobado'] ?? 0);

    if ($proyecto_id <= 0) {
        $error = "Debe seleccionar un proyecto.";
    } else {
        $sql_update = "UPDATE votos SET
                        proyecto_id = $proyecto_id,
                        aprobado = $aprobado
                        WHERE id = $id";
        if ($conn->query($sql_update)) {
            redirect('modules/votacion/listar.php');
        } else {
            $error = "Error al actualizar: " . $conn->error;
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Voto - PDVAL</title>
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
            <h1>Editar Voto</h1>

            <div class="bloques-container">
                <div class="bloque">
                    <h3>Datos del Ciudadano</h3>
                    <div class="field-group">
                        <label>Cédula</label>
                        <input type="text" value="<?= htmlspecialchars($cedula) ?>" readonly style="background: #f0f0f0;">
                    </div>
                    <div class="field-group">
                        <label>Nombre</label>
                        <input type="text" value="<?= htmlspecialchars($ciudadano['nombre'] ?? '') ?>" readonly style="background: #f0f0f0;">
                    </div>
                    <div class="field-group">
                        <label>Apellido</label>
                        <input type="text" value="<?= htmlspecialchars($ciudadano['apellido'] ?? '') ?>" readonly style="background: #f0f0f0;">
                    </div>
                    <div class="field-group">
                        <label>Sexo</label>
                        <input type="text" value="<?= htmlspecialchars($ciudadano['sexo'] ?? '') ?>" readonly style="background: #f0f0f0;">
                    </div>
                </div>

                <div class="bloque">
                    <h3>Datos del Voto</h3>
                    <div class="field-group">
                        <label>Proyecto</label>
                        <select name="proyecto_id" required>
                            <option value="">Seleccione un proyecto</option>
                            <?php if ($proyectos && $proyectos->num_rows > 0): ?>
                                <?php while ($row = $proyectos->fetch_assoc()): ?>
                                    <option value="<?= $row['id'] ?>" <?= ($row['id'] == $voto['proyecto_id']) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($row['nombre']) ?>
                                    </option>
                                <?php endwhile; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                    <div class="field-group">
                        <label>Votación Aprobada</label><br>
                        <label style="display: inline-block; margin-right: 1.5rem;">
                            <input type="radio" name="aprobado" value="1" <?= $voto['aprobado'] == 1 ? 'checked' : '' ?>> Sí
                        </label>
                        <label style="display: inline-block;">
                            <input type="radio" name="aprobado" value="0" <?= $voto['aprobado'] == 0 ? 'checked' : '' ?>> No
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