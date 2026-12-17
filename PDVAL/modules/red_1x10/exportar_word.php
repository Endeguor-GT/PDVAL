<?php
require_once __DIR__ . '/../../config.php';
require_once INCLUDES_PATH . '/conexion.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$sql = "SELECT r.*, m.nombre AS municipio, p.nombre AS parroquia
        FROM red_1x10 r
        LEFT JOIN municipios m ON r.municipio_id = m.id
        LEFT JOIN parroquias p ON r.parroquia_id = p.id
        WHERE r.id = $id";
$result = $conn->query($sql);
$row = $result->fetch_assoc();

$sql_int = "SELECT cedula FROM red_1x10_integrantes WHERE red_1x10_id = $id";
$result_int = $conn->query($sql_int);

$ruta_logo = __DIR__ . '/../../assets/img/simbolo.png';
$logo_base64 = '';
if (file_exists($ruta_logo)) {
    $tipo = pathinfo($ruta_logo, PATHINFO_EXTENSION);
    $logo_base64 = 'data:image/' . $tipo . ';base64,' . base64_encode(file_get_contents($ruta_logo));
}

header("Content-Type: application/vnd.ms-word; charset=utf-8");
header("Content-Disposition: attachment; filename=Constancia_1x10_".$row['cedula'].".doc");
?>
<html xmlns:o='urn:schemas-microsoft-com:office:office' xmlns:w='urn:schemas-microsoft-com:office:word' xmlns='http://www.w3.org/TR/REC-html40'>
<head>
    <meta charset="utf-8">
    <style>
        @page Section1 { size: 21.59cm 27.94cm; margin: 1.5cm 2cm; }
        div.Section1 { page: Section1; }
        body { font-family: Arial, sans-serif; font-size: 10pt; }
        .header { text-align: center; border-bottom: 2px solid #0f5132; padding-bottom: 8px; margin-bottom: 15px; }
        .header h2 { margin: 0; color: #0f5132; font-size: 14pt; }
        .title { text-align: center; font-size: 13pt; font-weight: bold; text-decoration: underline; margin-bottom: 15px; }
        .content { text-align: justify; margin-bottom: 15px; }
        
        .datos-tabla { width: 100%; border-collapse: collapse; margin-bottom: 15px; background-color: #f8f9fa; }
        .datos-tabla td { padding: 6px; border-bottom: 1px solid #ddd; font-size: 10pt; }
        .datos-tabla td.label { font-weight: bold; color: #0f5132; width: 30%; }

        .tabla-integrantes { width: 100%; border-collapse: collapse; margin-top: 10px; }
        .tabla-integrantes th, .tabla-integrantes td { border: 1px solid #999; padding: 5px; text-align: center; font-size: 10pt; }
        .tabla-integrantes th { background-color: #d1e7dd; color: #0f5132; }
    </style>
</head>
<body>
<div class="Section1">
    <div class="header">
        <?php if ($logo_base64): ?><img src="<?= $logo_base64 ?>" width="80" height="80" style="height: 2cm; width: auto;"><br><?php endif; ?>
        <h2>MINISTERIO DEL PODER POPULAR PARA LA ALIMENTACIÓN</h2>
        <h4>Sistema de Registro, Control e Información - SIRCIP-PDVAL</h4>
    </div>
    <div class="title">CONSTANCIA DE REGISTRO RED 1x10</div>
    <div class="content">Se certifica que el siguiente ciudadano ha sido registrado como Líder de una Red 1x10:</div>
    
    <table class="datos-tabla">
        <tr><td class="label">Cédula Líder:</td><td><?= htmlspecialchars($row['cedula']) ?></td></tr>
        <tr><td class="label">Nombre:</td><td><?= htmlspecialchars($row['nombre'] . ' ' . $row['apellido']) ?></td></tr>
        <tr><td class="label">Cargo:</td><td><?= htmlspecialchars($row['cargo']) ?></td></tr>
        <tr><td class="label">Centro Votación:</td><td><?= htmlspecialchars($row['centro_votacion']) ?></td></tr>
        <tr><td class="label">Ubicación:</td><td><?= htmlspecialchars($row['municipio'] . ' - ' . $row['parroquia']) ?></td></tr>
    </table>

    <div class="content"><strong>Integrantes registrados en su red:</strong></div>
    <table class="tabla-integrantes">
        <thead><tr><th>#</th><th>Cédula del Integrante</th></tr></thead>
        <tbody>
            <?php 
            $cont = 1;
            if ($result_int && $result_int->num_rows > 0) {
                while($int = $result_int->fetch_assoc()) {
                    echo "<tr><td>{$cont}</td><td>" . htmlspecialchars($int['cedula']) . "</td></tr>";
                    $cont++;
                }
            } else {
                echo "<tr><td colspan='2'>No hay integrantes registrados aún.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>
</body>
</html>