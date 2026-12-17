<?php
require_once __DIR__ . '/../../config.php';
require_once INCLUDES_PATH . '/conexion.php';
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=Reporte_Bases_Misiones_PDVAL.csv');
$output = fopen('php://output', 'w');
fputs($output, "\xEF\xBB\xBF");
fputcsv($output, ['Código', 'Nombre', 'Municipio', 'Parroquia', 'Comunidad'], ';');
$sql = "SELECT b.*, m.nombre AS municipio, p.nombre AS parroquia, c.nombre AS comunidad FROM bases_misiones b LEFT JOIN municipios m ON b.municipio_id = m.id LEFT JOIN parroquias p ON b.parroquia_id = p.id LEFT JOIN comunidades c ON b.comunidad_id = c.id ORDER BY b.id DESC";
$result = $conn->query($sql);
while ($row = $result->fetch_assoc()) {
    fputcsv($output, [
        $row['codigo']??'', 
        $row['nombre']??'', 
        $row['municipio']??'', 
        $row['parroquia']??'', 
        $row['comunidad']??''
    ], ';');
}
fclose($output); exit;
?>