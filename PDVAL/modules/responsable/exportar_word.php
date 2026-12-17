<?php
require_once __DIR__ . '/../../config.php';
require_once INCLUDES_PATH . '/conexion.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$sql = "SELECT r.*, c.nombre_casa FROM responsables r LEFT JOIN casas c ON r.casa_id = c.id WHERE r.id = $id";
$result = $conn->query($sql);
if ($result->num_rows === 0) die("Registro no encontrado.");
$row = $result->fetch_assoc();

// Convertir el logo a Base64 para que Word lo muestre siempre
$ruta_logo = __DIR__ . '/../../assets/img/simbolo.png';
$logo_base64 = '';
if (file_exists($ruta_logo)) {
    $tipo = pathinfo($ruta_logo, PATHINFO_EXTENSION);
    $logo_base64 = 'data:image/' . $tipo . ';base64,' . base64_encode(file_get_contents($ruta_logo));
}

$num_ref = "REF-SYS-" . strtoupper(substr(md5($row['id'] . $row['cedula']), 0, 6));

// Cabeceras para Word
header("Content-Type: application/vnd.ms-word; charset=utf-8");
header("Content-Disposition: attachment; filename=Ficha_Responsable_".$row['cedula'].".doc");
header("Pragma: no-cache");
header("Expires: 0");
?>
<html xmlns:o='urn:schemas-microsoft-com:office:office' xmlns:w='urn:schemas-microsoft-com:office:word' xmlns='http://www.w3.org/TR/REC-html40'>
<head>
    <meta charset="utf-8">
    <title>Ficha de Datos - Responsable</title>
    <style>
        /* Configuración estricta para 1 sola hoja A4 */
        @page Section1 { size: 21.59cm 27.94cm; margin: 2.5cm; }
        div.Section1 { page: Section1; }
        
        body { font-family: 'Segoe UI', Arial, sans-serif; color: #333; font-size: 11pt; }
        
        /* Encabezado */
        .header { text-align: center; border-bottom: 3px solid #0f5132; padding-bottom: 10px; margin-bottom: 25px; }
        .header h1 { margin: 0; color: #0f5132; font-size: 15pt; text-transform: uppercase; letter-spacing: 1px; }
        .header h3 { margin: 5px 0 0 0; font-size: 10pt; font-weight: normal; color: #666; }
        
        /* Título del documento */
        .doc-title { text-align: center; font-size: 13pt; font-weight: bold; color: #333; margin-bottom: 5px; }
        .doc-subtitle { text-align: center; font-size: 10pt; color: #666; margin-bottom: 30px; }
        
        /* Tabla de datos estilo moderno */
        .info-table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        .info-table td { padding: 10px 12px; border-bottom: 1px solid #e0e0e0; font-size: 11pt; }
        .info-table td.label { font-weight: bold; color: #0f5132; width: 35%; background-color: #f8f9fa; border-right: 1px solid #e0e0e0; }
        .info-table td.value { color: #333; }
        
        /* Pie de página */
        .footer { margin-top: 50px; text-align: center; font-size: 9pt; color: #888; border-top: 1px solid #ccc; padding-top: 15px; }
        .footer strong { color: #555; }
    </style>
</head>
<body>

<div class="Section1">

    <!-- ENCABEZADO -->
    <div class="header">
        <?php if ($logo_base64): ?>
            <img src="<?= $logo_base64 ?>" width="90" height="90" style="height: 2.2cm; width: auto; margin-bottom: 10px;"><br>
        <?php endif; ?>
        <h1>Ministerio del Poder Popular para la Alimentación</h1>
        <h3>Sistema de Registro, Control e Información - SIRCIP-PDVAL</h3>
    </div>

    <!-- TÍTULO DEL DOCUMENTO -->
    <div class="doc-title">FICHA DE DATOS OFICIALES</div>
    <div class="doc-subtitle">Registro de Responsable de Casa de Alimentación</div>

    <!-- TABLA DE DATOS -->
    <table class="info-table">
        <tr>
            <td class="label">Cédula de Identidad:</td>
            <td class="value"><?= htmlspecialchars($row['cedula']) ?></td>
        </tr>
        <tr>
            <td class="label">Nombre y Apellido:</td>
            <td class="value"><?= htmlspecialchars($row['nombre'] . ' ' . $row['apellido']) ?></td>
        </tr>
        <tr>
            <td class="label">Teléfono:</td>
            <td class="value"><?= htmlspecialchars($row['telefono'] ?? 'No registrado') ?></td>
        </tr>
        <tr>
            <td class="label">Casa de Alimentación:</td>
            <td class="value"><?= htmlspecialchars($row['nombre_casa'] ?? '—') ?></td>
        </tr>
        <tr>
            <td class="label">Fecha de Ingreso:</td>
            <td class="value"><?= date('d/m/Y', strtotime($row['fecha_ingreso'])) ?></td>
        </tr>
        <tr>
            <td class="label">Fecha de Retiro:</td>
            <td class="value"><?= !empty($row['fecha_retiro']) ? date('d/m/Y', strtotime($row['fecha_retiro'])) : 'Activo (Sin retiro)' ?></td>
        </tr>
        <tr>
            <td class="label">Fecha de Emisión:</td>
            <td class="value"><?= date('d/m/Y H:i A') ?></td>
        </tr>
    </table>

    <!-- PIE DE PÁGINA -->
    <div class="footer">
        <strong>Documento generado automáticamente por el sistema.</strong><br>
        Ref. de Base de Datos: <?= $num_ref ?> &nbsp;|&nbsp; SIRCIP-PDVAL © <?= date('Y') ?><br>
        Este comprobante no requiere firma ni sello húmedo para su validez institucional.
    </div>

</div>

</body>
</html>