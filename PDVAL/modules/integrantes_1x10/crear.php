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

$casos = $conn->query("SELECT id, codigo_folio, nombre_caso FROM casos_1x10 ORDER BY nombre_caso");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cedula = limpiar($_POST['cedula'] ?? '');
    $nombre = limpiar($_POST['nombre'] ?? '');
    $apellido = limpiar($_POST['apellido'] ?? '');
    $telefono = limpiar($_POST['telefono'] ?? '');
    $caso_id = intval($_POST['caso_1x10_id'] ?? 0);
    $verificado = isset($_POST['verificado']) ? intval($_POST['verificado']) : 0;

    $caso_id_sql = $caso_id > 0 ? $caso_id : 'NULL';

    if (empty($cedula) || empty($nombre)) {
        $error = "Debe buscar un ciudadano primero.";
    } else {
        $sql = "INSERT INTO integrantes_1x10 (cedula, nombre, apellido, telefono, caso_1x10_id, verificado)
                VALUES ('$cedula', '$nombre', '$apellido', '$telefono', $caso_id_sql, $verificado)";
        if ($conn->query($sql)) {
            redirect('modules/integrantes_1x10/listar.php');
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
    <title>Nuevo Integrante 1x10 - PDVAL</title>
    <link href="<?= BASE_URL ?>/assets/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/bootstrap-icons/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/estilos.css">
    <link rel="icon" href="<?= BASE_URL ?>/assets/img/icono.png">
</head>
<body>
<?php include INCLUDES_PATH . '/header.php'; ?>
<div class="main-content">
    <div class="form-container">
        <h1>Nuevo Integrante 1x10</h1>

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
                        <?= htmlspecialchars($ciudadano['nombre'] . ' ' . $ciudadano['apellido']) ?>
                    </div>
                <?php endif; ?>
            </div>

            <div class="bloque">
                <h3>Datos del Integrante 1x10</h3>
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
                        <label>Teléfono de Contacto</label>
                        <input type="tel" name="telefono" value="<?= htmlspecialchars($ciudadano['telefono'] ?? '') ?>" <?= !$ciudadano ? 'disabled' : '' ?>>
                    </div>
                    <input type="hidden" name="nombre" value="<?= htmlspecialchars($ciudadano['nombre'] ?? '') ?>">
                    <input type="hidden" name="apellido" value="<?= htmlspecialchars($ciudadano['apellido'] ?? '') ?>">

                    <div class="field-group">
                        <label>Seleccione Caso / Grupo 1x10</label>
                        <select name="caso_1x10_id" required <?= !$ciudadano ? 'disabled' : '' ?>>
                            <option value="">Seleccione un caso</option>
                            <?php if ($casos && $casos->num_rows > 0): ?>
                                <?php while ($row = $casos->fetch_assoc()): ?>
                                    <option value="<?= $row['id'] ?>">
                                        <?= htmlspecialchars(($row['codigo_folio'] ? $row['codigo_folio'] . ' - ' : '') . $row['nombre_caso']) ?>
                                    </option>
                                <?php endwhile; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                    <div class="field-group">
                        <label>Estatus de Verificación</label><br>
                        <label style="display: inline-block; margin-right: 1rem;">
                            <input type="radio" name="verificado" value="1" <?= !$ciudadano ? 'disabled' : '' ?>> Sí
                        </label>
                        <label style="display: inline-block;">
                            <input type="radio" name="verificado" value="0" checked <?= !$ciudadano ? 'disabled' : '' ?>> No
                        </label>
                    </div>

                    <div class="button-group">
                        <button type="submit" class="btn-guardar" <?= !$ciudadano ? 'disabled' : '' ?>>
                            <i class="bi bi-floppy"></i> Guardar Integrante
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