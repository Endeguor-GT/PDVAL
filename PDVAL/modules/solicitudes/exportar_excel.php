<?php
require_once __DIR__ . '/../../config.php';
require_once INCLUDES_PATH . '/conexion.php';

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=Reporte_Solicitudes_PDVAL.csv');
header('Pragma: no-cache');
header('Expires: 0');

$output = fopen('php://output', 'w');
fputs($output, "\xEF\xBB\xBF");

fputcsv($output, ['Comunidad', 'Municipio', 'Parroquia', 'Motivo', 'Fecha de Registro'], ';');

$sql = "SELECT s.*, c.nombre AS comunidad, m.nombre AS municipio, p.nombre AS parroquia 
        FROM solicitudes s 
        LEFT JOIN comunidades c ON s.comunidad_id = c.id
        LEFT JOIN municipios m ON s.municipio_id = m.id 
        LEFT JOIN parroquias p ON s.parroquia_id = p.id 
        ORDER BY s.id DESC";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $fecha = !empty($row['created_at']) ? date('Y-m-d H:i', strtotime($row['created_at'])) : 'Sin fecha';
        $motivo_limpio = str_replace(["\r", "\n"], ' ', $row['motivo']);

        fputcsv($output, [
            $row['comunidad'] ?? '—', 
            $row['municipio'] ?? '—', 
            $row['parroquia'] ?? '—', 
            $motivo_limpio, 
            $fecha
        ], ';');
    }
}
fclose($output);
exit;
?>