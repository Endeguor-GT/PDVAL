<?php

require_once __DIR__ . '/../../config.php';
require_once INCLUDES_PATH . '/conexion.php';

// Le decimos al navegador que la respuesta es un JSON
header('Content-Type: application/json; charset=utf-8');

$busqueda = isset($_GET['cedula']) ? trim($_GET['cedula']) : '';

if (empty($busqueda)) {
    echo json_encode(['success' => false, 'error' => 'Cédula vacía']);
    exit;
}


$stmt = $conn->prepare("SELECT cedula, nombre, apellido, fecha_nacimiento, edad, telefono, email, sexo FROM ciudadanos WHERE cedula LIKE ? LIMIT 1");
$param = "%" . $busqueda . "%";
$stmt->bind_param("s", $param);
$stmt->execute();
$result = $stmt->get_result();

if ($result && $result->num_rows > 0) {
    $ciudadano = $result->fetch_assoc();
    echo json_encode(['success' => true, 'data' => $ciudadano]);
} else {
    echo json_encode(['success' => false, 'error' => 'No encontrado']);
}
$stmt->close();
?>