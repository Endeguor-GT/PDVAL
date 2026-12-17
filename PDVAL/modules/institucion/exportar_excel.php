<?php
require_once __DIR__ . '/../../config.php';
require_once INCLUDES_PATH . '/conexion.php';

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=Reporte_Instituciones_PDVAL.csv');

$output = fopen('php://output', 'w');
fputs($output, "\xEF\xBB\xBF");
fputcsv($output, ['Código', 'Nombre', 'Municipio', 'Parroquia', 'Comunidad'], ';');

$sql = "SELECT i.codigo, i.nombre, m.nombre AS municipio, p.nombre AS parroquia, c.nombre AS comunidad
        FROM instituciones i
        LEFT JOIN municipios m ON i.municipio_id = m.id
        LEFT JOIN parroquias p ON i.parroquia_id = p.id
        LEFT JOIN comunidades c ON i.comunidad_id = c.id
        ORDER BY i.id DESC";
$result = $conn->query($sql);

while ($row = $result->fetch_assoc()) {
    fputcsv($output, [$row['codigo']??'', $row['nombre']??'', $row['municipio']??'', $row['parroquia']??'', $row['comunidad']??''], ';');
}
fclose($output);
exit;
?>