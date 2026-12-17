<?php
require_once __DIR__ . '/../../config.php';
require_once INCLUDES_PATH . '/protegido.php';
require_once INCLUDES_PATH . '/conexion.php';
require_once INCLUDES_PATH . '/funciones.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$stmt = $conn->prepare("SELECT e.*, m.nombre AS municipio, p.nombre AS parroquia, c.nombre AS comuna, co.nombre AS comunidad 
                        FROM elecciones e 
                        LEFT JOIN municipios m ON e.municipio_id = m.id 
                        LEFT JOIN parroquias p ON e.parroquia_id = p.id 
                        LEFT JOIN comunas c ON e.comuna_id = c.id 
                        LEFT JOIN comunidades co ON e.comunidad_id = co.id 
                        WHERE e.id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
if (!$row) die("Registro no encontrado.");

// Generamos el documento con la función global
$doc_data = generar_documento($conn, 'eleccion', $row['id'], $row['codigo']);
$num_control = $doc_data['num_control'];
$codigo_validacion = $doc_data['codigo'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Constancia de Elección - <?= e($row['nombre']) ?></title>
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
        .datos strong { display: inline-block; width: 160px; color: #0f5132; }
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
        <div class="num-control">N° CONTROL: <?= e($num_control) ?></div>
    </div>
    <div class="title">CONSTANCIA DE REGISTRO DE ELECCIÓN</div>
    <div class="content">
        El sistema informático certifica que la siguiente Elección se encuentra debidamente registrada:
    </div>
    <div class="datos">
        <strong>Código:</strong> <?= e($row['codigo'] ?? '—') ?><br>
        <strong>Nombre:</strong> <?= e($row['nombre']) ?><br>
        <strong>Municipio:</strong> <?= e($row['municipio'] ?? '—') ?><br>
        <strong>Parroquia:</strong> <?= e($row['parroquia'] ?? '—') ?><br>
        <strong>Comuna:</strong> <?= e($row['comuna'] ?? '—') ?><br>
        <strong>Comunidad:</strong> <?= e($row['comunidad'] ?? '—') ?>
    </div>
    <div class="validacion-box">
        <p><strong>CÓDIGO DE VALIDACIÓN ÚNICO</strong></p>
        <p class="codigo"><?= e($codigo_validacion) ?></p>
    </div>
</body>
</html>