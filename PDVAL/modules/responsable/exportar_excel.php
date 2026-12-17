<?php
require_once __DIR__ . '/../../config.php';
require_once INCLUDES_PATH . '/conexion.php';
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=Reporte_Responsables_PDVAL.csv');
$output = fopen('php://output', 'w');
fputs($output, "\xEF\xBB\xBF");
fputcsv($output, ['Cédula', 'Nombre', 'Apellido', 'Casa', 'Ingreso', 'Retiro'], ';');
$sql = "SELECT r.*, c.nombre_casa FROM responsables r LEFT JOIN casas c ON r.casa_id = c.id ORDER BY r.id DESC";
$result = $conn->query($sql);
while ($row = $result->fetch_assoc()) {
    fputcsv($output, [$row['cedula']??'', $row['nombre']??'', $row['apellido']??'', $row['nombre_casa']??'', $row['fecha_ingreso']??'', $row['fecha_retiro']??'Activo'], ';');
}
fclose($output); exit;
?>