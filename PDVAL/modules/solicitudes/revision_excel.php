<?php
require_once __DIR__ . '/../../config.php';
require_once INCLUDES_PATH . '/conexion.php';

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=Reporte_Revisiones_PDVAL.csv');
header('Pragma: no-cache');
header('Expires: 0');

$output = fopen('php://output', 'w');
fputs($output, "\xEF\xBB\xBF");

fputcsv($output, ['Fecha', 'Motivo', 'Comunidad', 'Municipio', 'Parroquia', 'Estado', 'Notas'], ';');

$sql = "SELECT s.*, c.nombre AS comunidad, m.nombre AS municipio, p.nombre AS parroquia
        FROM solicitudes s
        LEFT JOIN comunidades c ON s.comunidad_id = c.id
        LEFT JOIN municipios m ON s.municipio_id = m.id
        LEFT JOIN parroquias p ON s.parroquia_id = p.id
        WHERE s.estado = 'Atendido'
        ORDER BY s.created_at DESC";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        fputcsv($output, [
            date('d-m-Y', strtotime($row['created_at'])),
            $row['motivo'] ?? '',
            $row['comunidad'] ?? '',
            $row['municipio'] ?? '',
            $row['parroquia'] ?? '',
            $row['estado'] ?? '',
            $row['notas_revision'] ?? ''
        ], ';');
    }
}
fclose($output);
exit;
?>