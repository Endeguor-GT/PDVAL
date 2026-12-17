<?php
require_once __DIR__ . '/../../config.php';
require_once INCLUDES_PATH . '/conexion.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$sql = "SELECT * FROM ciudadanos WHERE id = $id";
$result = $conn->query($sql);
if ($result->num_rows === 0) die("Registro no encontrado.");
$row = $result->fetch_assoc();

$ruta_logo = __DIR__ . '/../../assets/img/simbolo.png';
$logo_base64 = '';
if (file_exists($ruta_logo)) {
    $tipo = pathinfo($ruta_logo, PATHINFO_EXTENSION);
    $logo_base64 = 'data:image/' . $tipo . ';base64,' . base64_encode(file_get_contents($ruta_logo));
}

$num_ref = "REF-CIU-" . strtoupper(substr(md5($row['id'] . $row['cedula']), 0, 6));

header("Content-Type: application/vnd.ms-word; charset=utf-8");
header("Content-Disposition: attachment; filename=Ficha_Ciudadano_".$row['cedula'].".doc");
header("Pragma: no-cache");
header("Expires: 0");
?>
<html xmlns:o='urn:schemas-microsoft-com:office:office' xmlns:w='urn:schemas-microsoft-com:office:word' xmlns='http://www.w3.org/TR/REC-html40'>
<head>
    <meta charset="utf-8">
    <title>Ficha de Datos - Ciudadano</title>
    <style>
        /* MÁRGENES REDUCIDOS PARA FORZAR 1 SOLA HOJA */
        @page Section1 { size: 21.59cm 27.94cm; margin: 1.5cm; }
        div.Section1 { page: Section1; }
        
        body { font-family: 'Segoe UI', Arial, sans-serif; color: #333; font-size: 10pt; line-height: 1.3; }
        
        .header { text-align: center; border-bottom: 2px solid #0f5132; padding-bottom: 5px; margin-bottom: 15px; }
        .header h1 { margin: 0; color: #0f5132; font-size: 12pt; text-transform: uppercase; letter-spacing: 1px; }
        .header h3 { margin: 2px 0 0 0; font-size: 9pt; font-weight: normal; color: #666; }
        
        .doc-title { text-align: center; font-size: 11pt; font-weight: bold; color: #333; margin-bottom: 2px; }
        .doc-subtitle { text-align: center; font-size: 9pt; color: #666; margin-bottom: 15px; }
        
        /* TABLA COMPACTA */
        .info-table { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
        .info-table td { padding: 5px 8px; border-bottom: 1px solid #e0e0e0; font-size: 10pt; }
        .info-table td.label { font-weight: bold; color: #0f5132; width: 35%; background-color: #f8f9fa; border-right: 1px solid #e0e0e0; }
        .info-table td.value { color: #333; }
        
        .footer { margin-top: 20px; text-align: center; font-size: 8pt; color: #888; border-top: 1px solid #ccc; padding-top: 10px; }
        .footer strong { color: #555; }
    </style>
</head>
<body>
<div class="Section1">
    <div class="header">
        <?php if ($logo_base64): ?>
            <!-- LOGO REDUCIDO A 1.5cm -->
            <img src="<?= $logo_base64 ?>" width="60" height="60" style="height: 1.5cm; width: auto; margin-bottom: 5px;"><br>
        <?php endif; ?>
        <h1>Ministerio del Poder Popular para la Alimentación</h1>
        <h3>Sistema de Registro, Control e Información - SIRCIP-PDVAL</h3>
    </div>

    <div class="doc-title">FICHA DE DATOS OFICIALES</div>
    <div class="doc-subtitle">Registro de Ciudadano</div>

    <table class="info-table">
        <tr><td class="label">Cédula de Identidad:</td><td class="value"><?= htmlspecialchars($row['cedula']) ?></td></tr>
        <tr><td class="label">Nombre Completo:</td><td class="value"><?= htmlspecialchars($row['nombre'] . ' ' . $row['apellido']) ?></td></tr>
        <tr><td class="label">Fecha de Nacimiento:</td><td class="value"><?= htmlspecialchars($row['fecha_nacimiento'] ?? 'No registrada') ?></td></tr>
        <tr><td class="label">Edad:</td><td class="value"><?= htmlspecialchars($row['edad'] ?? '—') ?> años</td></tr>
        <tr><td class="label">Teléfono:</td><td class="value"><?= htmlspecialchars($row['telefono'] ?? 'No registrado') ?></td></tr>
        <tr><td class="label">Correo Electrónico:</td><td class="value"><?= htmlspecialchars($row['email'] ?? 'No registrado') ?></td></tr>
        <tr><td class="label">Sexo:</td><td class="value"><?= htmlspecialchars($row['sexo'] ?? '—') ?></td></tr>
        <tr><td class="label">Dirección:</td><td class="value"><?= htmlspecialchars($row['direccion'] ?? 'No registrada') ?></td></tr>
        <tr><td class="label">Fecha de Emisión:</td><td class="value"><?= date('d/m/Y H:i A') ?></td></tr>
    </table>

    <div class="footer">
        <strong>Documento generado automáticamente por el sistema.</strong><br>
        Ref. de Base de Datos: <?= $num_ref ?> &nbsp;|&nbsp; SIRCIP-PDVAL © <?= date('Y') ?><br>
        Este comprobante no requiere firma ni sello húmedo para su validez institucional.
    </div>
</div>
</body>
</html>