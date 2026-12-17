<?php
require_once __DIR__ . '/../../config.php';
require_once INCLUDES_PATH . '/conexion.php';

// Configurar cabeceras para forzar la descarga como archivo CSV (compatible con Excel)
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=Reporte_Ciudadanos_PDVAL.csv');
header('Pragma: no-cache');
header('Expires: 0');

// Abrimos el flujo de salida
$output = fopen('php://output', 'w');

// IMPORTANTE: Agregar BOM UTF-8 para que Excel reconozca tildes y eñes
fputs($output, "\xEF\xBB\xBF");

// Escribimos la fila de cabeceras. Usamos punto y coma (;) porque es el separador por defecto en Excel en español.
fputcsv($output, ['Cédula', 'Nombre', 'Apellido', 'Fecha Nac.', 'Edad', 'Teléfono', 'Correo', 'Dirección', 'Sexo'], ';');

// Consultar los datos
$sql = "SELECT cedula, nombre, apellido, fecha_nacimiento, edad, telefono, email, direccion, sexo FROM ciudadanos ORDER BY id DESC";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        // Escribimos cada fila
        fputcsv($output, [
            $row['cedula'] ?? '',
            $row['nombre'] ?? '',
            $row['apellido'] ?? '',
            $row['fecha_nacimiento'] ?? '',
            $row['edad'] ?? '',
            $row['telefono'] ?? '',
            $row['email'] ?? '',
            $row['direccion'] ?? '',
            $row['sexo'] ?? ''
        ], ';');
    }
}

fclose($output);
exit;
?>