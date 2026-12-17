<?php
require_once __DIR__ . '/../../config.php';
require_once INCLUDES_PATH . '/conexion.php';

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=Reporte_Casas_PDVAL.csv');
header('Pragma: no-cache');
header('Expires: 0');

$output = fopen('php://output', 'w');
fputs($output, "\xEF\xBB\xBF"); // BOM UTF-8

fputcsv($output, ['Código', 'Nombre de Casa', 'Dirección', 'Municipio', 'Parroquia', 'Comunidad'], ';');

$sql = "SELECT c.codigo, c.nombre_casa, c.direccion, m.nombre AS municipio, p.nombre AS parroquia, co.nombre AS comunidad
        FROM casas c
        LEFT JOIN municipios m ON c.municipio_id = m.id
        LEFT JOIN parroquias p ON c.parroquia_id = p.id
        LEFT JOIN comunidades co ON c.comunidad_id = co.id
        ORDER BY c.id DESC";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        fputcsv($output, [
            $row['codigo'] ?? '',
            $row['nombre_casa'] ?? '',
            $row['direccion'] ?? '',
            $row['municipio'] ?? '',
            $row['parroquia'] ?? '',
            $row['comunidad'] ?? ''
        ], ';');
    }
}
fclose($output);
exit;
?>