<?php
require_once __DIR__ . '/../../config.php';
require_once INCLUDES_PATH . '/protegido.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validar_csrf($_POST['csrf_token'] ?? '');

    // 1. Normalizar Cédula (Quitar puntos y guiones, dejar solo letras y números)
    $cedula_raw = $_POST['cedula'] ?? '';
    $cedula = strtoupper(preg_replace('/[^a-zA-Z0-9]/', '', $cedula_raw));

    $nombre = limpiar($_POST['nombre'] ?? '');
    $apellido = limpiar($_POST['apellido'] ?? '');
    $telefono = limpiar($_POST['telefono'] ?? '');
    $email = limpiar($_POST['email'] ?? '');
    $fecha_nacimiento = !empty($_POST['fecha_nacimiento']) ? $_POST['fecha_nacimiento'] : null;
    $edad = intval($_POST['edad'] ?? 0);
    $direccion = limpiar($_POST['direccion'] ?? '');
    $sexo = $_POST['sexo'] ?? '';
    $usuario_id = $_SESSION['usuario_id'];

    if (empty($cedula) || empty($nombre) || empty($apellido) || empty($sexo)) {
        $error = "Los campos Cédula, Nombre, Apellido y Sexo son obligatorios.";
    } else {
        // Verificar duplicado con Prepared Statement
        $stmt = $conn->prepare("SELECT id FROM ciudadanos WHERE cedula = ?");
        $stmt->bind_param("s", $cedula);
        $stmt->execute();
        if ($stmt->get_result()->num_rows > 0) {
            $error = "Error: La cédula $cedula ya está registrada.";
        } else {
            // Insertar con Prepared Statement
            $sql = "INSERT INTO ciudadanos (cedula, nombre, apellido, telefono, email, fecha_nacimiento, edad, direccion, sexo) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt_ins = $conn->prepare($sql);
            $stmt_ins->bind_param("ssssssiss", $cedula, $nombre, $apellido, $telefono, $email, $fecha_nacimiento, $edad, $direccion, $sexo);
            
            if ($stmt_ins->execute()) {
                $nuevo_id = $stmt_ins->insert_id;
                
                // Registrar en Auditoría General
                $accion = 'CREAR';
                $tabla_afectada = 'ciudadanos';
                $valores_despues = json_encode([
                    'cedula' => $cedula, 'nombre' => $nombre, 'apellido' => $apellido, 'sexo' => $sexo
                ]);
                
                $stmt_aud = $conn->prepare("INSERT INTO auditoria_cambios (usuario_id, tabla, registro_id, accion, valores_despues) VALUES (?, ?, ?, ?, ?)");
                $stmt_aud->bind_param("isiss", $usuario_id, $tabla_afectada, $nuevo_id, $accion, $valores_despues);
                $stmt_aud->execute();

                redirect('modules/ciudadano/listar.php');
            } else {
                $error = "Error al guardar el ciudadano.";
            }
            $stmt_ins->close();
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Nuevo Ciudadano - PDVAL</title>
    <link href="<?= BASE_URL ?>/assets/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/bootstrap-icons/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/estilos.css">
</head>
<body>
<?php include INCLUDES_PATH . '/header.php'; ?>
<div class="main-content">
    <div class="form-container">
        <form action="" method="POST">
            <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
            <h1>Nuevo Ciudadano</h1>
            <div class="bloques-container">
                <div class="bloque">
                    <!-- Se agregó el (*) aquí -->
                    <h3>Datos Personales (*)</h3>
                    <div class="field-group">
                        <label>Cédula (*)</label>
                        <input type="text" name="cedula" placeholder="Ej: V-12345678" required>
                    </div>
                    <div class="field-group">
                        <label>Nombre (*)</label>
                        <input type="text" name="nombre" placeholder="Ej: Juan Carlos" required>
                    </div>
                    <div class="field-group">
                        <label>Apellido (*)</label>
                        <input type="text" name="apellido" placeholder="Ej: Pérez Rodríguez" required>
                    </div>
                    <div class="field-group">
                        <!-- Se agregó el (*) aquí -->
                        <label>Fecha de Nacimiento (*)</label>
                        <input type="date" name="fecha_nacimiento" placeholder="dd/mm/aaaa">
                    </div>
                    <div class="field-group">
                        <!-- Se agregó el (*) aquí -->
                        <label>Edad (*)</label>
                        <input type="number" name="edad" min="1" placeholder="Ej: 35">
                    </div>
                </div>
                <div class="bloque">
                    <!-- Se agregó el (*) aquí -->
                    <h3>Contacto y Ubicación (*)</h3>
                    <div class="field-group">
                        <!-- Se agregó el (*) aquí -->
                        <label>Teléfono (*)</label>
                        <input type="tel" name="telefono" placeholder="Ej: 0414-1234567">
                    </div>
                    <div class="field-group">
                        <!-- Se agregó el (*) aquí -->
                        <label>Correo electrónico (*)</label>
                        <input type="email" name="email" placeholder="Ej: correo@ejemplo.com">
                    </div>
                    <div class="field-group">
                        <!-- Se agregó el (*) aquí -->
                        <label>Dirección (*)</label>
                        <input type="text" name="direccion" placeholder="Ej: Av. Principal, Sector Centro, Casa #12">
                    </div>
                    <div class="field-group">
                        <label>Sexo (*)</label>
                        <select name="sexo" required>
                            <option value="">Seleccione una opción</option>
                            <option value="Masculino">Masculino</option>
                            <option value="Femenino">Femenino</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="button-group">
                <button type="submit" class="btn-guardar"><i class="bi bi-floppy"></i> Guardar Ciudadano</button>
            </div>
            <?php if (!empty($error)): ?><div class="alert alert-danger mt-3"><?= e($error) ?></div><?php endif; ?>
        </form>
    </div>
</div>
</body>
</html>