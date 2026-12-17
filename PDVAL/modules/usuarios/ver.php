<?php
session_start();
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'Tecnico') {
    header('Location: ' . BASE_URL . '/index.php');
    exit();
}

require_once __DIR__ . '/../../config.php';
require_once INCLUDES_PATH . '/conexion.php';
require_once INCLUDES_PATH . '/funciones.php';
include INCLUDES_PATH . '/header.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) {
    redirect('modules/usuarios/listar.php');
}

$sql = "SELECT * FROM usuarios WHERE id = $id";
$result = $conn->query($sql);
if ($result->num_rows === 0) {
    redirect('modules/usuarios/listar.php');
}
$usuario = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalles del Usuario - PDVAL</title>
    <link href="<?= BASE_URL ?>/assets/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/bootstrap-icons/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/estilos.css">
    <link rel="icon" href="<?= BASE_URL ?>/assets/img/icono.png">
</head>
<body>
<div class="main-content">
    <div class="form-container">
        <h2>Detalles del Usuario</h2>
        <div class="row">
            <div class="col-md-6">
                <div class="field-group">
                    <label>Nombre completo</label>
                    <p class="form-control-static"><?= htmlspecialchars($usuario['nombre'] . ' ' . $usuario['apellido']) ?></p>
                </div>
                <div class="field-group">
                    <label>Usuario</label>
                    <p class="form-control-static"><?= htmlspecialchars($usuario['username']) ?></p>
                </div>
                <div class="field-group">
                    <label>Rol</label>
                    <p class="form-control-static"><span class="badge <?= $usuario['rol'] == 'Administrativo' ? 'bg-success' : 'bg-info' ?>"><?= $usuario['rol'] ?></span></p>
                </div>
                <div class="field-group">
                    <label>Fecha de Creación</label>
                    <p class="form-control-static"><?= date('d-m-Y H:i', strtotime($usuario['created_at'])) ?></p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="field-group">
                    <label>Contraseña (enmascarada)</label>
                    <p class="form-control-static"><?= str_repeat('•', 10) ?></p>
                    <button class="btn btn-secondary btn-sm mt-2" onclick="alert('Contraseña almacenada de forma segura (hash).')">Revelar</button>
                    <small class="text-muted d-block">La contraseña se almacena encriptada, no se puede mostrar.</small>
                </div>
                <div class="field-group mt-4">
                    <a href="listar.php" class="btn-secondary">← Volver a la lista</a>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>