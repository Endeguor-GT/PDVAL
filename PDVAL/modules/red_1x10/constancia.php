<?php
require_once __DIR__ . '/../../config.php';
require_once INCLUDES_PATH . '/protegido.php';
require_once INCLUDES_PATH . '/conexion.php';
require_once INCLUDES_PATH . '/funciones.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$stmt = $conn->prepare("SELECT r.*, m.nombre AS municipio, p.nombre AS parroquia FROM red_1x10 r LEFT JOIN municipios m ON r.municipio_id = m.id LEFT JOIN parroquias p ON r.parroquia_id = p.id WHERE r.id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
if (!$row) die("Registro no encontrado.");

$stmt_int = $conn->prepare("SELECT cedula FROM red_1x10_integrantes WHERE red_1x10_id = ?");
$stmt_int->bind_param("i", $id);
$stmt_int->execute();
$result_int = $stmt_int->get_result();

$doc_data = generar_documento($conn, 'red_1x10', $row['id'], $row['cedula']);
$num_control = $doc_data['num_control'];
$codigo_validacion = $doc_data['codigo'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Constancia Red 1x10 - <?= e($row['nombre']) ?></title>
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
        
        .tabla-integrantes { width: 100%; border-collapse: collapse; margin-top: 20px; margin-bottom: 25px; }
        .tabla-integrantes th, .tabla-integrantes td { border: 1px solid #999; padding: 8px; text-align: center; font-size: 11pt; }
        .tabla-integrantes th { background-color: #d1e7dd; color: #0f5132; }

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
    <div class="title">CONSTANCIA DE REGISTRO RED 1x10</div>
    <div class="content">
        El sistema informático certifica que el siguiente ciudadano ha sido registrado como Líder de una Red 1x10:
    </div>
    <div class="datos">
        <strong>Cédula Líder:</strong> <?= e($row['cedula']) ?><br>
        <strong>Nombre:</strong> <?= e($row['nombre'] . ' ' . $row['apellido']) ?><br>
        <strong>Cargo:</strong> <?= e($row['cargo']) ?><br>
        <strong>Centro de Votación:</strong> <?= e($row['centro_votacion']) ?><br>
        <strong>Ubicación:</strong> <?= e($row['municipio'] . ' - ' . $row['parroquia']) ?>
    </div>
    <div class="content" style="margin-top: 20px;">
        <strong>Integrantes registrados en su red:</strong>
    </div>
    <table class="tabla-integrantes">
        <thead><tr><th>#</th><th>Cédula del Integrante</th></tr></thead>
        <tbody>
            <?php 
            $cont = 1;
            if ($result_int && $result_int->num_rows > 0) {
                while($int = $result_int->fetch_assoc()) {
                    echo "<tr><td>{$cont}</td><td>" . e($int['cedula']) . "</td></tr>";
                    $cont++;
                }
            } else {
                echo "<tr><td colspan='2'>No hay integrantes registrados aún.</td></tr>";
            }
            $stmt_int->close();
            ?>
        </tbody>
    </table>
    <div class="validacion-box">
        <p><strong>CÓDIGO DE VALIDACIÓN ÚNICO</strong></p>
        <p class="codigo"><?= e($codigo_validacion) ?></p>
    </div>
</body>
</html>