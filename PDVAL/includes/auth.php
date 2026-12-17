<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header("Expires: Sat, 26 Jul 1997 05:00:00 GMT");

function estaAutenticado() {
    return isset($_SESSION['usuario_id']);
}

function esAdministrativo() {
    return isset($_SESSION['rol']) && $_SESSION['rol'] === 'Administrativo';
}

function esTecnico() {
    return isset($_SESSION['rol']) && $_SESSION['rol'] === 'Tecnico';
}

function redirigirLogin() {
    if (!estaAutenticado()) {
        $url = defined('BASE_URL') ? BASE_URL : '';
        header('Location: ' . $url . '/login.php');
        exit();
    }
}
?>