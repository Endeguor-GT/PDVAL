<?php
require_once __DIR__ . '/config.php';
require_once INCLUDES_PATH . '/conexion.php';
require_once INCLUDES_PATH . '/funciones.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = limpiar($_POST['username']);
    $password = $_POST['password'];

    // Consulta preparada para evitar inyección SQL
    $stmt = $conn->prepare("SELECT * FROM usuarios WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            session_regenerate_id(true); // Seguridad: Renueva el ID de sesión
            $_SESSION['usuario'] = $user['username'];
            $_SESSION['rol'] = trim($user['rol']);
            $_SESSION['usuario_id'] = $user['id'];
            header('Location: index.php');
            exit();
        } else {
            $error = 'Contraseña incorrecta';
        }
    } else {
        $error = 'Usuario no encontrado';
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Iniciar Sesión - PDVAL</title>
    
    <!-- ETIQUETAS DE SEGURIDAD: Evitan que el navegador guarde esta página en la caché -->
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    
    <link href="<?= BASE_URL ?>/assets/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/bootstrap-icons/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/login.css">
</head>
<body>
    <div class="login-container">
        <div class="login-left"><img src="<?= BASE_URL ?>/assets/img/simbolo.png" alt="Bienvenida PDVAL"></div>
        <div class="login-right">
            <div class="login-card">
                <h1>Iniciar Sesión</h1>
                <form action="" method="POST">
                    <div class="field-group"><label>Usuario</label><input type="text" name="username" required></div>
                    <div class="field-group"><label>Contraseña</label><input type="password" name="password" required></div>
                    <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
                    <button type="submit" class="btn-login">Acceder</button>
                    
                    <!-- BOTÓN DE CREAR USUARIO RESTAURADO -->
                    <div class="registro-link">
                        <a href="crear_usuario.php">Crear usuario</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- SCRIPT DE SEGURIDAD: Bloquea las flechas del navegador -->
    <script>
        // Inserta un estado falso para que el usuario no pueda ir hacia atrás
        history.pushState(null, null, location.href);
        
        // Si el usuario presiona "Atrás", lo obliga a ir hacia "Adelante" (quedarse en el login)
        window.onpopstate = function () {
            history.go(1);
        };
    </script>
</body>
</html>