<?php
require_once __DIR__ . '/../../config.php';
require_once INCLUDES_PATH . '/conexion.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$sql = "SELECT d.*, i.nombre as institucion 
        FROM despacho_alimentos d 
        LEFT JOIN instituciones i ON d.institucion_id = i.id 
        WHERE d.id = $id";
$result = $conn->query($sql);
if ($result->num_rows === 0) die("Registro no encontrado.");
$row = $result->fetch_assoc();

$num_control = "PDVAL-DESP-" . date('Y') . "-" . str_pad($row['id'], 4, "0", STR_PAD_LEFT);
$codigo_validacion = strtoupper(substr(md5($row['id'] . $row['cedula_beneficiario']), 0, 8));
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Comprobante Despacho - <?= $num_control ?></title>
    <style>
        @page { size: A4; margin: 15mm; }
        body { font-family: Arial, sans-serif; margin: 0; color: #333; font-size: 11pt; }
        .header { text-align: center; margin-bottom: 15px; }
        .header img { max-height: 120px; margin-bottom: 10px; object-fit: contain; }
        .header h2 { margin: 0; font-size: 16pt; color: #0f5132; }
        .header h4 { margin: 3px 0 0 0; font-size: 10pt; font-weight: normal; color: #555; }
        .control-bar { display: flex; justify-content: space-between; border-bottom: 2px solid #0f5132; padding-bottom: 5px; margin-bottom: 25px; font-size: 10pt; font-weight: bold; }
        .num-control { color: #b02a37; }
        .title { text-align: center; font-size: 14pt; font-weight: bold; text-decoration: underline; margin-bottom: 20px; }
        .content { line-height: 1.6; text-align: justify; margin-bottom: 15px; }
        .datos { margin: 0 0 20px 20px; line-height: 1.6; background: #f8f9fa; padding: 15px; border-left: 4px solid #0f5132; }
        .datos strong { display: inline-block; width: 180px; color: #0f5132; }
        .validacion-box { margin-top: 25px; border: 2px dashed #0f5132; padding: 15px; text-align: center; background-color: #f8f9fa; }
        .codigo { font-size: 16pt; font-weight: bold; letter-spacing: 2px; color: #0f5132; margin: 8px 0 !important; }
        @media print { .no-print { display: none !important; } }
        .btn-print { background: #0d6efd; color: white; padding: 8px 16px; border: none; border-radius: 5px; cursor: pointer; margin-right: 10px; }
    </style>
</head>
<body onload="window.print()">
    <div class="no-print" style="background: #eee; padding: 10px; text-align: center; margin-bottom: 20px;">
        <button class="btn-print" onclick="window.print()">🖨️ Guardar PDF</button>
        <button class="btn-print" style="background: #dc3545;" onclick="window.close()">❌ Cerrar</button>
    </div>
    <div class="header">
        <img src="<?= BASE_URL ?>/assets/img/simbolo.png" alt="Logo PDVAL">
        <h2>MINISTERIO DEL PODER POPULAR PARA LA ALIMENTACIÓN</h2>
        <h4>Sistema de Registro, Control e Información - SIRCIP-PDVAL</h4>
    </div>
    <div class="control-bar">
        <div>Fecha: <?= date('d/m/Y') ?></div>
        <div class="num-control">N° CONTROL: <?= $num_control ?></div>
    </div>
    <div class="title">COMPROBANTE DE DESPACHO DE ALIMENTOS</div>
    <div class="content">
        El sistema informático certifica la entrega de alimentos según los siguientes detalles:
    </div>
    <div class="datos">
        <strong>Institución:</strong> <?= htmlspecialchars($row['institucion'] ?? '—') ?><br>
        <strong>Fecha de Entrega:</strong> <?= date('d/m/Y', strtotime($row['fecha_entrega'])) ?><br>
        <strong>Cantidad Entregada:</strong> <?= number_format($row['cantidad_kilos'], 2, ',', '.') ?> Kg<br>
        <strong>Beneficiario:</strong> <?= htmlspecialchars($row['beneficiario']) ?><br>
        <strong>Cédula:</strong> <?= htmlspecialchars($row['cedula_beneficiario']) ?>
    </div>
    <div class="validacion-box">
        <p><strong>CÓDIGO DE VALIDACIÓN ÚNICO</strong></p>
        <p class="codigo"><?= $codigo_validacion ?></p>
    </div>
</body>
</html>