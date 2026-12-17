<?php
require_once __DIR__ . '/../../config.php';
require_once INCLUDES_PATH . '/protegido.php';

// Validar que sea POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('modules/ciudadano/listar.php');
}

validar_csrf($_POST['csrf_token'] ?? '');
$id = intval($_POST['id'] ?? 0);

if ($id > 0) {
    // Borrado lógico (si tuvieras una columna 'activo' sería UPDATE activo=0)
    // Aquí hacemos el DELETE físico pero controlado por POST
    $stmt = $conn->prepare("DELETE FROM ciudadanos WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
}

redirect('modules/ciudadano/listar.php');
?>