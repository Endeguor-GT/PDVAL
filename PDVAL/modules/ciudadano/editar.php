<?php
require_once __DIR__ . '/../../config.php';
require_once INCLUDES_PATH . '/conexion.php';
require_once INCLUDES_PATH . '/funciones.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$registro = $conn->query("SELECT * FROM ciudadanos WHERE id = $id")->fetch_assoc();

if (!$registro) redirect('modules/ciudadano/listar.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Recibimos y limpiamos los datos
    $nombre = limpiar($_POST['nombre'] ?? '');
    $apellido = limpiar($_POST['apellido'] ?? '');
    $cedula = limpiar($_POST['cedula'] ?? '');
    $fecha_nacimiento = !empty($_POST['fecha_nacimiento']) ? $_POST['fecha_nacimiento'] : null;
    $edad = intval($_POST['edad'] ?? 0);
    $telefono = limpiar($_POST['telefono'] ?? '');
    $email = limpiar($_POST['email'] ?? '');
    $direccion = limpiar($_POST['direccion'] ?? '');
    $sexo = $_POST['sexo'] ?? '';

    if (empty($nombre) || empty($apellido) || empty($cedula)) {
        $error = "Los campos Nombre, Apellido y Cédula son obligatorios.";
    } else {
        // Validar que la cédula no esté duplicada en OTRO ciudadano
        $stmt = $conn->prepare("SELECT id FROM ciudadanos WHERE cedula = ? AND id != ?");
        $stmt->bind_param("si", $cedula, $id);
        $stmt->execute();
        if ($stmt->get_result()->num_rows > 0) {
            $error = "Error: La cédula $cedula ya está registrada en otro ciudadano.";
        } else {
            // Preparamos la sentencia UPDATE
            $fecha_nac_sql = !empty($fecha_nacimiento) ? "'$fecha_nacimiento'" : "NULL";
            
            $sql = "UPDATE ciudadanos SET 
                    nombre = '$nombre', 
                    apellido = '$apellido', 
                    cedula = '$cedula', 
                    fecha_nacimiento = $fecha_nac_sql, 
                    edad = $edad, 
                    telefono = '$telefono', 
                    email = '$email', 
                    direccion = '$direccion', 
                    sexo = '$sexo' 
                    WHERE id = $id";

            if ($conn->query($sql)) {
                redirect('modules/ciudadano/listar.php');
            } else {
                $error = "Error al actualizar: " . $conn->error;
            }
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Ciudadano - PDVAL</title>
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
            <h1>Editar Ciudadano</h1>

            <div class="bloques-container">
                <div class="bloque">
                    <h3>Datos Personales</h3>
                    <div class="field-group">
                        <label>Nombre</label>
                        <input type="text" name="nombre" value="<?= htmlspecialchars($registro['nombre']) ?>" required>
                    </div>
                    <div class="field-group">
                        <label>Apellido</label>
                        <input type="text" name="apellido" value="<?= htmlspecialchars($registro['apellido']) ?>" required>
                    </div>
                    <div class="field-group">
                        <label>Cédula</label>
                        <input type="text" name="cedula" value="<?= htmlspecialchars($registro['cedula']) ?>" required>
                    </div>
                    <div class="field-group">
                        <label>Fecha de Nacimiento</label>
                        <!-- Se cargó el valor de la BD -->
                        <input type="date" name="fecha_nacimiento" value="<?= htmlspecialchars($registro['fecha_nacimiento'] ?? '') ?>">
                    </div>
                    <div class="field-group">
                        <label>Edad</label>
                        <input type="number" name="edad" value="<?= $registro['edad'] ?>" required>
                    </div>
                </div>
                <div class="bloque">
                    <h3>Contacto y Ubicación</h3>
                    <div class="field-group">
                        <label>Teléfono</label>
                        <input type="tel" name="telefono" value="<?= htmlspecialchars($registro['telefono'] ?? '') ?>">
                    </div>
                    <div class="field-group">
                        <label>Correo electrónico</label>
                        <input type="email" name="email" value="<?= htmlspecialchars($registro['email'] ?? '') ?>">
                    </div>
                    <div class="field-group">
                        <label>Dirección</label>
                        <!-- Se cargó el valor de la BD -->
                        <input type="text" name="direccion" value="<?= htmlspecialchars($registro['direccion'] ?? '') ?>">
                    </div>
                    <!-- 
                        NOTA: En crear.php no vi campo "cargo", si en tu BD no existe la columna, 
                        puedes borrar este field-group. Si sí existe, se actualizará correctamente. 
                    -->
                    <div class="field-group">
                        <label>Cargo</label>
                        <input type="text" name="cargo" value="<?= htmlspecialchars($registro['cargo'] ?? '') ?>">
                    </div>
                    <div class="field-group">
                        <label>Sexo</label>
                        <select name="sexo">
                            <option value="">Seleccione</option>
                            <!-- Se marca la opción que tiene guardada el usuario -->
                            <option value="Masculino" <?= (isset($registro['sexo']) && $registro['sexo'] === 'Masculino') ? 'selected' : '' ?>>Masculino</option>
                            <option value="Femenino" <?= (isset($registro['sexo']) && $registro['sexo'] === 'Femenino') ? 'selected' : '' ?>>Femenino</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Mensaje de error -->
            <?php if (isset($error)): ?>
                <div class="alert alert-danger mt-3"><?= $error ?></div>
            <?php endif; ?>

            <div class="button-group">
                <button type="submit" class="btn-guardar"><i class="bi bi-floppy"></i> Actualizar</button>
                <a href="listar.php" class="btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>
</body>
</html>