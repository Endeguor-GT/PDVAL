<?php
require_once __DIR__ . '/../../config.php';
require_once INCLUDES_PATH . '/conexion.php';
require_once INCLUDES_PATH . '/funciones.php';

header('Content-Type: application/json');

$action = $_POST['action'] ?? $_GET['action'] ?? '';

if ($action === 'listar') {
    $id = intval($_GET['id'] ?? 0);
    // Traemos si votó o no
    $res = $conn->query("SELECT id, cedula, voto FROM red_1x10_integrantes WHERE red_1x10_id = $id");
    $data = [];
    while($row = $res->fetch_assoc()) $data[] = $row;
    echo json_encode($data);
    exit();
}

if ($action === 'agregar') {
    $id_lider = intval($_POST['id_lider'] ?? 0);
    $cedula = limpiar($_POST['cedula'] ?? '');

    $check_count = $conn->query("SELECT COUNT(*) as total FROM red_1x10_integrantes WHERE red_1x10_id = $id_lider");
    $total = $check_count->fetch_assoc()['total'];
    if ($total >= 10) {
        echo json_encode(['success' => false, 'error' => 'Límite alcanzado: Ya tiene 10 integrantes.']);
        exit();
    }

    $check_dup = $conn->query("SELECT id FROM red_1x10_integrantes WHERE red_1x10_id = $id_lider AND cedula = '$cedula'");
    if ($check_dup->num_rows > 0) {
        echo json_encode(['success' => false, 'error' => 'Cédula ya registrada por este líder.']);
        exit();
    }

    $sql = "INSERT INTO red_1x10_integrantes (red_1x10_id, cedula) VALUES ($id_lider, '$cedula')";
    if ($conn->query($sql)) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'error' => 'Error DB: ' . $conn->error]);
    }
    exit();
}

// NUEVA ACCIÓN: Cambiar el estado de votación
if ($action === 'cambiar_voto') {
    $integrante_id = intval($_POST['integrante_id'] ?? 0);
    $voto = intval($_POST['voto'] ?? 0); // 0 o 1
    $proyecto_id = intval($_POST['proyecto_id'] ?? 0);

    $proyecto_sql = $proyecto_id > 0 ? $proyecto_id : 'NULL';

    $sql = "UPDATE red_1x10_integrantes SET voto = $voto, proyecto_id = $proyecto_sql WHERE id = $integrante_id";
    if ($conn->query($sql)) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'error' => 'Error al actualizar voto.']);
    }
    exit();
}
?>