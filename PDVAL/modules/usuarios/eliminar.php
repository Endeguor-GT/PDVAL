<?php
session_start();
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'Tecnico') {
    header('Location: ' . BASE_URL . '/index.php');
    exit();
}

require_once __DIR__ . '/../../config.php';
require_once INCLUDES_PATH . '/conexion.php';
require_once INCLUDES_PATH . '/funciones.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) {
    redirect('modules/usuarios/listar.php');
}

// Verificar que el usuario a eliminar sea Administrativo
$check = $conn->query("SELECT rol FROM usuarios WHERE id = $id");
if ($check && $check->num_rows > 0) {
    $row = $check->fetch_assoc();
    if ($row['rol'] !== 'Administrativo') {
        // No se permite eliminar a otro Técnico
        redirect('modules/usuarios/listar.php');
    }
    // No permitir que el Técnico se elimine a sí mismo
    if ($id == $_SESSION['usuario_id']) {
        redirect('modules/usuarios/listar.php');
    }
    $conn->query("DELETE FROM usuarios WHERE id = $id");
}
redirect('modules/usuarios/listar.php');
?>