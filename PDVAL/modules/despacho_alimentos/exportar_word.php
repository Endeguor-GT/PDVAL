<?php
require_once __DIR__ . '/../../config.php';
require_once INCLUDES_PATH . '/conexion.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$sql = "SELECT d.*, i.nombre as institucion FROM despacho_alimentos d LEFT JOIN instituciones i ON d.institucion_id = i.id WHERE d.id = $id";
$result = $conn->query($sql);
$row = $result->fetch_assoc();

$ruta_logo = __DIR__ . '/../../assets/img/simbolo.png';
$logo_base64 = '';
if (file_exists($ruta_logo)) {
    $tipo = pathinfo($ruta_logo, PATHINFO_EXTENSION);
    $logo_base64 = 'data:image/' . $tipo . ';base64,' . base64_encode(file_get_contents($ruta_logo));
}

header("Content-Type: application/vnd.ms-word; charset=utf-8");
header("Content-Disposition: attachment; filename=Comprobante_Despacho_".$row['id'].".doc");
?>
<html xmlns:o='urn:schemas-microsoft-com:office:office' xmlns:w='urn:schemas-microsoft-com:office:word' xmlns='http://www.w3.org/TR/REC-html40'>
<head>
    <meta charset="utf-8">
    <style>
        @page Section1 { size: 21.59cm 27.94cm; margin: 2cm; }
        div.Section1 { page: Section1; }
        body { font-family: Arial, sans-serif; font-size: 11pt; }
        .header { text-align: center; border-bottom: 2px solid #0f5132; padding-bottom: 8px; margin-bottom: 20px; }
        .header h2 { margin: 0; color: #0f5132; font-size: 14pt; }
        .header h4 { margin: 3px 0 0 0; font-size: 10pt; font-weight: normal; }
        .title { text-align: center; font-size: 13pt; font-weight: bold; text-decoration: underline; margin-bottom: 15px; }
        .content { text-align: justify; margin-bottom: 15px; }
        .datos-tabla { width: 100%; border-collapse: collapse; margin-bottom: 20px; background-color: #f8f9fa; }
        .datos-tabla td { padding: 8px; border-bottom: 1px solid #ddd; font-size: 11pt; }
        .datos-tabla td.label { font-weight: bold; color: #0f5132; width: 30%; }
    </style>
</head>
<body>
<div class="Section1">
    <div class="header">
        <?php if ($logo_base64): ?><img src="<?= $logo_base64 ?>" width="95" height="95" style="height: 2.5cm; width: auto;"><br><?php endif; ?>
        <h2>MINISTERIO DEL PODER POPULAR PARA LA ALIMENTACIÓN</h2>
        <h4>Sistema de Registro, Control e Información - SIRCIP-PDVAL</h4>
    </div>
    <div class="title">COMPROBANTE DE DESPACHO DE ALIMENTOS</div>
    <div class="content">Se certifica la entrega de alimentos según los siguientes detalles:</div>
    <table class="datos-tabla">
        <tr><td class="label">Institución:</td><td><?= htmlspecialchars($row['institucion'] ?? '—') ?></td></tr>
        <tr><td class="label">Fecha de Entrega:</td><td><?= date('d/m/Y', strtotime($row['fecha_entrega'])) ?></td></tr>
        <tr><td class="label">Cantidad:</td><td><?= number_format($row['cantidad_kilos'], 2, ',', '.') ?> Kg</td></tr>
        <tr><td class="label">Beneficiario:</td><td><?= htmlspecialchars($row['beneficiario']) ?></td></tr>
        <tr><td class="label">Cédula:</td><td><?= htmlspecialchars($row['cedula_beneficiario']) ?></td></tr>
    </table>
    <div class="content">Se expide la presente en San Felipe, a los <?= date('d') ?> días del mes de <?= date('m') ?> del año <?= date('Y') ?>.</div>
</div>
</body>
</html>