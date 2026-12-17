<?php
require_once __DIR__ . '/../../config.php';
require_once INCLUDES_PATH . '/conexion.php';
require_once INCLUDES_PATH . '/funciones.php';

if (!$conn) die("Error de conexión.");

$busqueda = isset($_GET['buscar']) ? limpiar($_GET['buscar']) : '';
$ciudadano = null;

if (!empty($busqueda)) {
    $sql = "SELECT * FROM ciudadanos WHERE cedula LIKE '%$busqueda%' LIMIT 1";
    $result = $conn->query($sql);
    if ($result && $result->num_rows > 0) {
        $ciudadano = $result->fetch_assoc();
    }
}

$proyectos = $conn->query("SELECT id, nombre FROM proyectos_comunitarios ORDER BY nombre");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cedula = limpiar($_POST['cedula'] ?? '');
    $proyecto_id = intval($_POST['proyecto_id'] ?? 0);
    $aprobado = isset($_POST['aprobado']) ? 1 : 0;

    if (empty($cedula) || $proyecto_id <= 0) {
        $error = "Debe seleccionar un ciudadano y un proyecto.";
    } else {
        $sql = "INSERT INTO votos (cedula_ciudadano, proyecto_id, aprobado)
                VALUES ('$cedula', $proyecto_id, $aprobado)";
        if ($conn->query($sql)) {
            redirect('modules/votacion/listar.php');
        } else {
            $error = "Error al guardar el voto: " . $conn->error;
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Voto - PDVAL</title>
    <link href="<?= BASE_URL ?>/assets/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/bootstrap-icons/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/estilos.css">
    <link rel="icon" href="<?= BASE_URL ?>/assets/img/icono.png">
</head>
<body>
<?php include INCLUDES_PATH . '/header.php'; ?>
<div class="main-content">
    <div class="form-container">
        <h1>Registro de Voto</h1>

        <div class="bloques-container">
            <div class="bloque">
                <h3>Buscar Ciudadano</h3>
                <form action="" method="GET">
                    <div class="field-group">
                        <label>Cédula del Ciudadano</label>
                        <div style="display: flex; gap: 0.5rem;">
                            <input type="text" name="buscar" placeholder="Ej: V-12.345.678" value="<?= htmlspecialchars($busqueda) ?>" style="flex: 1;">
                            <button type="submit" class="btn-guardar" style="min-width: 100px;">Buscar</button>
                        </div>
                    </div>
                </form>

                <?php if (!empty($busqueda) && !$ciudadano): ?>
                    <div class="alert alert-danger mt-2">No se encontró ningún ciudadano con esa cédula.</div>
                <?php endif; ?>

                <?php if ($ciudadano): ?>
                    <div class="alert alert-success mt-2">
                        <strong>Ciudadano encontrado:</strong><br>
                        <?= htmlspecialchars($ciudadano['nombre'] . ' ' . $ciudadano['apellido']) ?><br>
                        Cédula: <?= htmlspecialchars($ciudadano['cedula']) ?><br>
                        Sexo: <?= htmlspecialchars($ciudadano['sexo'] ?? '—') ?>
                    </div>
                <?php endif; ?>
            </div>

            <div class="bloque">
                <h3>Datos del Voto</h3>
                <form action="" method="POST">
                    <div class="field-group">
                        <label>Cédula</label>
                        <input type="text" name="cedula" value="<?= htmlspecialchars($ciudadano['cedula'] ?? '') ?>" readonly style="background: #f0f0f0;">
                    </div>
                    <div class="field-group">
                        <label>Nombre y Apellido</label>
                        <input type="text" value="<?= htmlspecialchars(($ciudadano['nombre'] ?? '') . ' ' . ($ciudadano['apellido'] ?? '')) ?>" readonly style="background: #f0f0f0;">
                    </div>
                    <div class="field-group">
                        <label>Proyecto</label>
                        <select name="proyecto_id" required>
                            <option value="">Seleccione un proyecto</option>
                            <?php if ($proyectos && $proyectos->num_rows > 0): ?>
                                <?php while ($row = $proyectos->fetch_assoc()): ?>
                                    <option value="<?= $row['id'] ?>"><?= htmlspecialchars($row['nombre']) ?></option>
                                <?php endwhile; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                    <div class="field-group">
                        <label>Votación Aprobada</label><br>
                        <label style="display: inline-block; margin-right: 1rem;">
                            <input type="radio" name="aprobado" value="1" checked> Sí
                        </label>
                        <label style="display: inline-block;">
                            <input type="radio" name="aprobado" value="0"> No
                        </label>
                    </div>
                    <div class="button-group">
                        <button type="submit" class="btn-guardar" <?= !$ciudadano ? 'disabled' : '' ?>>
                            <i class="bi bi-floppy"></i> Guardar Voto
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <?php if (isset($error)): ?>
            <div class="alert alert-danger mt-3"><?= $error ?></div>
        <?php endif; ?>
    </div>
</div>
</body>
</html>