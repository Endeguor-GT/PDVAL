<?php
require_once __DIR__ . '/config.php';
require_once INCLUDES_PATH . '/conexion.php';
require_once INCLUDES_PATH . '/funciones.php';

// Iniciamos sesión para generar el token CSRF
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$error = '';
$exito = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validar Token CSRF
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        die("Error de seguridad: Token CSRF inválido.");
    }

    $nombre = limpiar($_POST['nombre']);
    $apellido = limpiar($_POST['apellido']);
    $username = limpiar($_POST['username']);
    $password = $_POST['password'];
    $rol = $_POST['rol'];

    $stmt = $conn->prepare("SELECT id FROM usuarios WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    
    if ($stmt->get_result()->num_rows > 0) {
        $error = 'El nombre de usuario ya existe';
    } else {
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $stmt_ins = $conn->prepare("INSERT INTO usuarios (nombre, apellido, username, password, rol, activo) VALUES (?, ?, ?, ?, ?, 1)");
        $stmt_ins->bind_param("sssss", $nombre, $apellido, $username, $hashed, $rol);
        if ($stmt_ins->execute()) {
            $exito = 'Usuario creado correctamente. Ya puedes iniciar sesión.';
        } else {
            $error = 'Error interno al crear usuario.';
        }
        $stmt_ins->close();
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Crear Usuario - PDVAL</title>
    <link href="<?= BASE_URL ?>/assets/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/bootstrap-icons/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/login.css">
</head>
<body>
    <div class="register-container">
        <div class="register-left"><img src="<?= BASE_URL ?>/assets/img/simbolo.png" alt="Logo PDVAL"></div>
        <div class="register-right">
            <div class="register-card">
                <h1>Crear Usuario</h1>
                <form action="" method="POST">
                    <!-- TOKEN CSRF -->
                    <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                    
                    <div class="field-group"><label>Nombre</label><input type="text" name="nombre" required></div>
                    <div class="field-group"><label>Apellido</label><input type="text" name="apellido" required></div>
                    <div class="field-group"><label>Nombre de usuario</label><input type="text" name="username" required></div>
                    <div class="field-group"><label>Contraseña</label><input type="password" name="password" required></div>
                    <div class="field-group">
                        <label>Rol</label>
                        <select name="rol" required>
                            <option value="Administrativo">Administrativo</option>
                            <option value="Tecnico">Técnico</option>
                        </select>
                    </div>
                    <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
                    <?php if ($exito): ?><div class="alert alert-success"><?= e($exito) ?></div><?php endif; ?>
                    <button type="submit" class="btn-register">Crear cuenta</button>
                    <div class="login-link">
                        <a href="login.php">Volver al inicio de sesión</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>