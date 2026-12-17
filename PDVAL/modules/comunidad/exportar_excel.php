<?php
require_once __DIR__ . '/../../config.php';
require_once INCLUDES_PATH . '/conexion.php';
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=Reporte_Comunidades_PDVAL.csv');
$output = fopen('php://output', 'w');
fputs($output, "\xEF\xBB\xBF");
fputcsv($output, ['Código', 'Nombre', 'Comuna', 'Municipio', 'Parroquia', 'N° Familias'], ';');
$sql = "SELECT c.*, com.nombre AS comuna, m.nombre AS municipio, p.nombre AS parroquia FROM comunidades c LEFT JOIN comunas com ON c.comuna_id = com.id LEFT JOIN municipios m ON c.municipio_id = m.id LEFT JOIN parroquias p ON c.parroquia_id = p.id ORDER BY c.id DESC";
$result = $conn->query($sql);
while ($row = $result->fetch_assoc()) {
    fputcsv($output, [$row['codigo']??'', $row['nombre']??'', $row['comuna']??'', $row['municipio']??'', $row['parroquia']??'', $row['numero_familias']??''], ';');
}
fclose($output); exit;
?>