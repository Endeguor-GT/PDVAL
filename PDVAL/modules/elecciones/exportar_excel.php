<?php
require_once __DIR__ . '/../../config.php';
require_once INCLUDES_PATH . '/conexion.php';

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=Reporte_Elecciones_PDVAL.csv');
header('Pragma: no-cache');
header('Expires: 0');

$output = fopen('php://output', 'w');
fputs($output, "\xEF\xBB\xBF");

fputcsv($output, ['Código', 'Nombre de la Elección', 'Municipio', 'Parroquia', 'Comuna', 'Comunidad'], ';');

$sql = "SELECT e.codigo, e.nombre, m.nombre AS municipio, p.nombre AS parroquia, c.nombre AS comuna, co.nombre AS comunidad
        FROM elecciones e
        LEFT JOIN municipios m ON e.municipio_id = m.id
        LEFT JOIN parroquias p ON e.parroquia_id = p.id
        LEFT JOIN comunas c ON e.comuna_id = c.id
        LEFT JOIN comunidades co ON e.comunidad_id = co.id
        ORDER BY e.id DESC";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        fputcsv($output, [
            $row['codigo'] ?? '',
            $row['nombre'] ?? '',
            $row['municipio'] ?? '',
            $row['parroquia'] ?? '',
            $row['comuna'] ?? '',
            $row['comunidad'] ?? ''
        ], ';');
    }
}
fclose($output);
exit;
?>