<?php
require_once __DIR__ . '/config.php';

// 1. Iniciar sesión para poder destruirla
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 2. Desvincular todas las variables de sesión
$_SESSION = array();

// 3. Borrar la cookie de sesión del navegador
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// 4. Destruir la sesión en el servidor
session_destroy();

// 5. Redirigir al login con un parámetro de seguridad
header("Location: " . BASE_URL . "/login.php?logout=1");
exit();
?>