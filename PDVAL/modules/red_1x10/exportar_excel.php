<?php
require_once __DIR__ . '/../../config.php';
require_once INCLUDES_PATH . '/conexion.php';

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=Reporte_Red_1x10_PDVAL.csv');
header('Pragma: no-cache');
header('Expires: 0');

$output = fopen('php://output', 'w');
fputs($output, "\xEF\xBB\xBF"); // BOM UTF-8 para que Excel lea bien las tildes

// Cabeceras del Excel (Agregamos la última columna)
fputcsv($output, [
    'Cédula Líder', 
    'Nombre', 
    'Apellido', 
    'Cargo', 
    'Municipio', 
    'Parroquia', 
    'Centro de Votación', 
    'Cédulas Registradas (Integrantes)'
], ';');

// Consulta con GROUP_CONCAT para juntar las cédulas de los integrantes
$sql = "SELECT r.cedula, r.nombre, r.apellido, r.cargo, 
               m.nombre AS municipio, p.nombre AS parroquia, r.centro_votacion,
               GROUP_CONCAT(i.cedula SEPARATOR ' | ') AS integrantes
        FROM red_1x10 r
        LEFT JOIN municipios m ON r.municipio_id = m.id
        LEFT JOIN parroquias p ON r.parroquia_id = p.id
        LEFT JOIN red_1x10_integrantes i ON r.id = i.red_1x10_id
        GROUP BY r.id, r.cedula, r.nombre, r.apellido, r.cargo, m.nombre, p.nombre, r.centro_votacion
        ORDER BY r.id DESC";

$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        // Si el líder no tiene integrantes, mostramos un texto por defecto
        $integrantes = !empty($row['integrantes']) ? $row['integrantes'] : 'Sin integrantes';
        
        fputcsv($output, [
            $row['cedula'] ?? '', 
            $row['nombre'] ?? '', 
            $row['apellido'] ?? '', 
            $row['cargo'] ?? '', 
            $row['municipio'] ?? '', 
            $row['parroquia'] ?? '', 
            $row['centro_votacion'] ?? '',
            $integrantes // Aquí van las cédulas
        ], ';');
    }
}
fclose($output);
exit;
?>