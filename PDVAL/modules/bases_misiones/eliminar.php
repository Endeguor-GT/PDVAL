<?php
require_once __DIR__ . '/../../config.php';
require_once INCLUDES_PATH . '/conexion.php';
require_once INCLUDES_PATH . '/funciones.php';
$id = intval($_GET['id'] ?? 0);
if ($id > 0) $conn->query("DELETE FROM bases_misiones WHERE id = $id");
redirect('modules/bases_misiones/listar.php');
?>