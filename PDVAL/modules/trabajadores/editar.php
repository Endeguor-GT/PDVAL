<?php
require_once __DIR__ . '/../../config.php';
require_once INCLUDES_PATH . '/conexion.php';
require_once INCLUDES_PATH . '/funciones.php';

if (!$conn) die("Error de conexión.");

$tabla_existe = false;
$check = $conn->query("SHOW TABLES LIKE 'trabajadores'");
if ($check && $check->num_rows > 0) {
    $tabla_existe = true;
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) redirect('modules/trabajadores/listar.php');

if (!$tabla_existe) {
    redirect('modules/trabajadores/listar.php');
}

// Obtener el trabajador y el ciudadano
$sql = "SELECT t.*, c.nombre, c.apellido, c.fecha_nacimiento, c.edad, c.telefono, c.email, c.sexo
        FROM trabajadores t
        LEFT JOIN ciudadanos c ON t.cedula = c.cedula
        WHERE t.id = $id";
$result = $conn->query($sql);
if ($result->num_rows === 0) redirect('modules/trabajadores/listar.php');
$trabajador = $result->fetch_assoc();

// Guardar cambios
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cargo = limpiar($_POST['cargo'] ?? '');
    $fecha_ingreso = $_POST['fecha_ingreso'] ?? '';
    $fecha_retiro = $_POST['fecha_retiro'] ?? null;

    $fecha_retiro_sql = !empty($fecha_retiro) ? "'$fecha_retiro'" : "NULL";

    $sql_update = "UPDATE trabajadores SET
                    cargo = '$cargo',
                    fecha_ingreso = '$fecha_ingreso',
                    fecha_retiro = $fecha_retiro_sql
                    WHERE id = $id";

    if ($conn->query($sql_update)) {
        redirect('modules/trabajadores/listar.php');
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
    <title>Editar Trabajador - PDVAL</title>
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
            <h1>Editar Trabajador</h1>

            <div class="bloques-container">
                <div class="bloque">
                    <h3>Datos del Ciudadano</h3>
                    <div class="field-group">
                        <label>Cédula</label>
                        <input type="text" value="<?= htmlspecialchars($trabajador['cedula']) ?>" readonly style="background: #f0f0f0;">
                    </div>
                    <div class="field-group">
                        <label>Nombre</label>
                        <input type="text" value="<?= htmlspecialchars($trabajador['nombre'] ?? '') ?>" readonly style="background: #f0f0f0;">
                    </div>
                    <div class="field-group">
                        <label>Apellido</label>
                        <input type="text" value="<?= htmlspecialchars($trabajador['apellido'] ?? '') ?>" readonly style="background: #f0f0f0;">
                    </div>
                    <div class="field-group">
                        <label>Fecha de Nacimiento</label>
                        <input type="text" value="<?= htmlspecialchars($trabajador['fecha_nacimiento'] ?? '') ?>" readonly style="background: #f0f0f0;">
                    </div>
                    <div class="field-group">
                        <label>Edad</label>
                        <input type="text" value="<?= htmlspecialchars($trabajador['edad'] ?? '') ?>" readonly style="background: #f0f0f0;">
                    </div>
                    <div class="field-group">
                        <label>Teléfono</label>
                        <input type="text" value="<?= htmlspecialchars($trabajador['telefono'] ?? '') ?>" readonly style="background: #f0f0f0;">
                    </div>
                    <div class="field-group">
                        <label>Correo Electrónico</label>
                        <input type="text" value="<?= htmlspecialchars($trabajador['email'] ?? '') ?>" readonly style="background: #f0f0f0;">
                    </div>
                    <div class="field-group">
                        <label>Sexo</label>
                        <input type="text" value="<?= htmlspecialchars($trabajador['sexo'] ?? '') ?>" readonly style="background: #f0f0f0;">
                    </div>
                </div>

                <div class="bloque">
                    <h3>Datos Laborales</h3>
                    <div class="field-group">
                        <label>Cargo en la Empresa</label>
                        <input type="text" name="cargo" value="<?= htmlspecialchars($trabajador['cargo']) ?>" required>
                    </div>
                    <div class="field-group">
                        <label>Fecha de Ingreso</label>
                        <input type="date" name="fecha_ingreso" value="<?= $trabajador['fecha_ingreso'] ?>" required>
                    </div>
                    <div class="field-group">
                        <label>Fecha de Retiro</label>
                        <input type="date" name="fecha_retiro" value="<?= $trabajador['fecha_retiro'] ?? '' ?>">
                        <small class="text-muted">(Dejar vacío si aún está activo)</small>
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