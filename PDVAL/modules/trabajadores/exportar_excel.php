<?php
require_once __DIR__ . '/../../config.php';
require_once INCLUDES_PATH . '/conexion.php';

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=Reporte_Trabajadores_PDVAL.csv');
header('Pragma: no-cache');
header('Expires: 0');

$output = fopen('php://output', 'w');
fputs($output, "\xEF\xBB\xBF"); // BOM UTF-8

fputcsv($output, ['Cédula', 'Nombre', 'Apellido', 'Cargo', 'Fecha Ingreso', 'Fecha Retiro'], ';');

$sql = "SELECT t.cedula, c.nombre, c.apellido, t.cargo, t.fecha_ingreso, t.fecha_retiro 
        FROM trabajadores t 
        LEFT JOIN ciudadanos c ON t.cedula = c.cedula 
        ORDER BY t.id DESC";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        fputcsv($output, [
            $row['cedula'] ?? '',
            $row['nombre'] ?? '',
            $row['apellido'] ?? '',
            $row['cargo'] ?? '',
            $row['fecha_ingreso'] ?? '',
            $row['fecha_retiro'] ?? 'Activo'
        ], ';');
    }
}
fclose($output);
exit;
?>