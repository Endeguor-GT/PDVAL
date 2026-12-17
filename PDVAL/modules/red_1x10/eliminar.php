<?php
require_once __DIR__ . '/../../config.php';
require_once INCLUDES_PATH . '/conexion.php';
require_once INCLUDES_PATH . '/funciones.php';

$id = intval($_GET['id'] ?? 0);
if ($id > 0) {
    // Al borrar el líder, por el ON DELETE CASCADE se borran sus integrantes
    $conn->query("DELETE FROM red_1x10 WHERE id = $id");
}
redirect('modules/red_1x10/listar.php');
?>