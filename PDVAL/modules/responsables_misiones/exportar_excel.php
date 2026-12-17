<?php
require_once __DIR__ . '/../../config.php';
require_once INCLUDES_PATH . '/conexion.php';

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=Reporte_Responsables_Misiones_PDVAL.csv');
header('Pragma: no-cache');
header('Expires: 0');

$output = fopen('php://output', 'w');
fputs($output, "\xEF\xBB\xBF"); // BOM UTF-8 para tildes

fputcsv($output, ['Cédula', 'Nombre Completo', 'Teléfono', 'Base de Misión'], ';');

$sql = "SELECT r.cedula, r.nombre, r.apellido, r.telefono, b.nombre AS mision_nombre
        FROM responsables_misiones r
        INNER JOIN bases_misiones b ON r.mision_id = b.id
        ORDER BY r.id DESC";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        fputcsv($output, [
            $row['cedula'] ?? '',
            $row['nombre'] . ' ' . $row['apellido'],
            $row['telefono'] ?? '',
            $row['mision_nombre'] ?? ''
        ], ';');
    }
}
fclose($output);
exit;
?>