<?php
require_once __DIR__ . '/../../config.php';
require_once INCLUDES_PATH . '/protegido.php';
require_once INCLUDES_PATH . '/conexion.php';
require_once INCLUDES_PATH . '/funciones.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$stmt = $conn->prepare("SELECT s.*, c.nombre AS comunidad, m.nombre AS municipio, p.nombre AS parroquia 
                        FROM solicitudes s 
                        LEFT JOIN comunidades c ON s.comunidad_id = c.id
                        LEFT JOIN municipios m ON s.municipio_id = m.id
                        LEFT JOIN parroquias p ON s.parroquia_id = p.id
                        WHERE s.id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
if (!$row) die("Registro no encontrado.");

$doc_data = generar_documento($conn, 'revision', $row['id'], $row['id']);
$num_control = $doc_data['num_control'];
$codigo_validacion = $doc_data['codigo'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Constancia de Revisión - <?= e($row['motivo']) ?></title>
    <style>
        /* Márgenes ajustados para aprovechar la hoja */
        @page { size: A4; margin: 12mm; }
        body { font-family: Arial, sans-serif; margin: 0; color: #333; font-size: 10pt; }
        
        /* Cabecera compacta */
        .header { text-align: center; margin-bottom: 10px; border-bottom: 2px solid #0f5132; padding-bottom: 10px; }
        .header img { max-height: 70px; margin-bottom: 5px; object-fit: contain; }
        .header h2 { margin: 0; font-size: 14pt; color: #0f5132; }
        .header h4 { margin: 2px 0 0 0; font-size: 9pt; font-weight: normal; color: #555; }
        
        /* Barra de control */
        .control-bar { display: flex; justify-content: space-between; margin-bottom: 15px; font-size: 9pt; font-weight: bold; }
        .num-control { color: #b02a37; }
        
        .title { text-align: center; font-size: 12pt; font-weight: bold; margin-bottom: 10px; text-decoration: underline;}
        
        /* Contenedor de 2 columnas (Datos e Imagen) */
        .content-wrapper {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 20px;
            margin-bottom: 15px;
        }
        
        /* Columna de datos */
        .datos-col {
            flex: 1; /* Ocupa el 50% */
            background: #f8f9fa;
            padding: 12px;
            border-left: 4px solid #0f5132;
            font-size: 9.5pt;
            line-height: 1.5;
        }
        .datos-col strong { color: #0f5132; display: inline-block; width: 110px; }

        /* Columna de la imagen */
        .imagen-col {
            flex: 1; /* Ocupa el otro 50% */
            text-align: center;
        }
        .evidencia-box {
            border: 2px dashed #0f5132;
            padding: 10px;
            background-color: #f8f9fa;
            border-radius: 8px;
        }
        .evidencia-box p { margin: 0 0 8px 0; font-size: 9pt; font-weight: bold; color: #0f5132; }
        .evidencia-img {
            max-width: 100%;
            max-height: 220px; /* Forzamos a que no sea muy alta */
            border-radius: 4px;
            border: 1px solid #badbcc;
            object-fit: contain;
        }

        /* Caja de validación */
        .validacion-box { 
            border: 2px dashed #0f5132; 
            padding: 10px; 
            text-align: center; 
            background-color: #f8f9fa; 
            page-break-inside: avoid;
        }
        .codigo { font-size: 14pt; font-weight: bold; letter-spacing: 2px; color: #0f5132; margin: 5px 0 0 0 !important; }
        
        @media print { .no-print { display: none !important; } }
        .btn-print { background: #0d6efd; color: white; padding: 8px 16px; border: none; border-radius: 5px; cursor: pointer; margin-right: 10px; text-decoration: none;}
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
    
    <div class="title">CONSTANCIA DE ATENCIÓN AL CIUDADANO</div>
    
    <!-- DISEÑO EN 2 COLUMNAS -->
    <div class="content-wrapper">
        <!-- Columna Izquierda: Datos -->
        <div class="datos-col">
            <strong>Motivo:</strong> <?= e($row['motivo'] ?? '—') ?><br>
            <strong>Registro:</strong> <?= date('d/m/Y h:i A', strtotime($row['created_at'])) ?><br>
            <strong>Estado:</strong> <?= e($row['estado'] ?? '—') ?><br>
            <strong>Comunidad:</strong> <?= e($row['comunidad'] ?? '—') ?><br>
            <strong>Municipio:</strong> <?= e($row['municipio'] ?? '—') ?><br>
            <strong>Parroquia:</strong> <?= e($row['parroquia'] ?? '—') ?><br>
            <strong>Resolución:</strong> <?= e($row['notas_revision'] ?? '—') ?>
        </div>

        <!-- Columna Derecha: Foto -->
        <div class="imagen-col">
            <?php if (!empty($row['evidencia_foto'])): ?>
                <div class="evidencia-box">
                    <p>📷 EVIDENCIA FOTOGRÁFICA</p>
                    <img src="<?= BASE_URL ?>/<?= $row['evidencia_foto'] ?>" class="evidencia-img" alt="Evidencia">
                </div>
            <?php else: ?>
                <div class="evidencia-box" style="padding: 40px 10px; color: #999;">
                    <p>📷 SIN EVIDENCIA</p>
                    <small>No se adjuntó fotografía.</small>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Caja de validación al final -->
    <div class="validacion-box">
        <p style="margin:0; font-size: 9pt;"><strong>CÓDIGO DE VALIDACIÓN ÚNICO</strong></p>
        <p class="codigo"><?= e($codigo_validacion) ?></p>
    </div>
</body>
</html>