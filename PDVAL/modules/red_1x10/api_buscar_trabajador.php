<?php
require_once __DIR__ . '/../../config.php';
require_once INCLUDES_PATH . '/conexion.php';

header('Content-Type: application/json; charset=utf-8');

$busqueda = isset($_GET['cedula']) ? trim($_GET['cedula']) : '';

if (empty($busqueda)) {
    echo json_encode(['success' => false, 'error' => 'Cédula vacía']);
    exit;
}

// Buscamos en trabajadores uniendo con ciudadanos
$stmt = $conn->prepare("SELECT t.cedula, c.nombre, c.apellido, c.telefono, t.cargo 
                        FROM trabajadores t 
                        INNER JOIN ciudadanos c ON t.cedula = c.cedula 
                        WHERE t.cedula LIKE ? LIMIT 1");
$param = "%" . $busqueda . "%";
$stmt->bind_param("s", $param);
$stmt->execute();
$result = $stmt->get_result();

if ($result && $result->num_rows > 0) {
    $trabajador = $result->fetch_assoc();
    echo json_encode(['success' => true, 'data' => $trabajador]);
} else {
    echo json_encode(['success' => false, 'error' => 'No se encontró un trabajador con esa cédula']);
}
$stmt->close();
?>