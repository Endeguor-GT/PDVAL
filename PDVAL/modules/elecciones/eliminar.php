<?php
require_once __DIR__ . '/../../config.php';
require_once INCLUDES_PATH . '/protegido.php';
require_once INCLUDES_PATH . '/conexion.php';
require_once INCLUDES_PATH . '/funciones.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id > 0) {
    // 1. Verificamos si ya tiene integrantes asignados en el 1x10
    $check = $conn->query("SELECT COUNT(*) as total FROM red_1x10_integrantes WHERE proyecto_id = $id");
    $res = $check->fetch_assoc();
    
    if ($res['total'] > 0) {
        // Si tiene votos, NO lo borramos. Redirigimos con un mensaje (puedes usar sesiones si quieres mostrar alerta)
        echo "<script>
                alert('No se puede eliminar esta elección porque ya tiene votantes asignados en la Red 1x10.');
                window.location.href = 'listar.php';
              </script>";
        exit;
    }

    // 2. Si no tiene votos, lo eliminamos de forma segura
    $stmt = $conn->prepare("DELETE FROM elecciones WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
}

redirect('modules/elecciones/listar.php');
?>