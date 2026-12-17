<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


if (!isset($_SESSION['usuario_id'])) {
    // Si no hay sesión, lo expulsa al login
    header('Location: ' . BASE_URL . '/login.php');
    exit();
}


if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}


if (!function_exists('validar_csrf')) {
    function validar_csrf($token) {
        if (!isset($_SESSION['csrf_token']) || $token !== $_SESSION['csrf_token']) {
            die("Error de seguridad: Token CSRF inválido o expirado. Por favor, recargue la página.");
        }
    }
}
?>