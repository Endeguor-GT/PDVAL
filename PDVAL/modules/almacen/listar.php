<?php
require_once __DIR__ . '/../../config.php';
require_once INCLUDES_PATH . '/protegido.php';
require_once INCLUDES_PATH . '/conexion.php';
require_once INCLUDES_PATH . '/funciones.php';

if (!$conn) die("Error de conexión.");

$stock = $conn->query("SELECT * FROM almacen_stock WHERE id = 1")->fetch_assoc();

include INCLUDES_PATH . '/header.php';
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Almacén - PDVAL</title>
    <link href="<?= BASE_URL ?>/assets/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/bootstrap-icons/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/estilos.css">
    <style>
        .btn-sistema { background-color: #d1e7dd; color: #0f5132; border: 1px solid #badbcc; border-radius: 8px; font-weight: 600; display: inline-flex; align-items: center; gap: 6px; padding: 6px 12px; transition: all 0.3s; text-decoration: none; cursor: pointer; font-size: 0.9rem;}
        .btn-sistema:hover { background-color: #badbcc; color: #0f5132; transform: translateY(-2px); }
        .stat-box { background: #fff; border: 1px solid #e0e0e0; border-radius: 10px; padding: 20px; text-align: center; box-shadow: 0 2px 8px rgba(0,0,0,0.04);}
        .limite-tag { font-size: 0.75rem; color: #777; display: block; margin-top: 5px;}
    </style>
</head>
<body>
<div class="main-content">
    <div class="form-container" style="max-width: 1100px;">
        
        <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
            <h2 class="mb-0" style="font-weight: 700; color: #0f5132;">Almacén de Insumos</h2>
            <div class="d-flex gap-2 no-print">
                <a href="historial_entradas.php" class="btn-sistema"><i class="bi bi-box-arrow-in-down"></i> Historial de Entregas al Almacén</a>
                <a href="entrada.php" class="btn-sistema"><i class="bi bi-plus-circle"></i> Registrar Entrega de Insumos</a>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-md-3">
                <div class="stat-box" style="border-left: 4px solid #0d6efd;">
                    <h6 class="text-muted fw-bold">PROTEÍNA</h6>
                    <h2 class="fw-bold text-success"><?= number_format($stock['ton_proteina'], 2, ',', '.') ?> <small style="font-size:1rem;">Ton</small></h2>
                    <span class="limite-tag">Capacidad Máxima: 200 Ton</span>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-box" style="border-left: 4px solid #fd7e14;">
                    <h6 class="text-muted fw-bold">CARBOHIDRATOS</h6>
                    <h2 class="fw-bold text-success"><?= number_format($stock['ton_carbohidratos'], 2, ',', '.') ?> <small style="font-size:1rem;">Ton</small></h2>
                    <span class="limite-tag">Capacidad Máxima: 200 Ton</span>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-box" style="border-left: 4px solid #198754;">
                    <h6 class="text-muted fw-bold">GRANOS</h6>
                    <h2 class="fw-bold text-success"><?= number_format($stock['ton_granos'], 2, ',', '.') ?> <small style="font-size:1rem;">Ton</small></h2>
                    <span class="limite-tag">Capacidad Máxima: 200 Ton</span>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-box" style="border-left: 4px solid #6f42c1;">
                    <h6 class="text-muted fw-bold">HIPERCALÓRICO</h6>
                    <h2 class="fw-bold text-success"><?= number_format($stock['ton_hipercalorico'], 2, ',', '.') ?> <small style="font-size:1rem;">Ton</small></h2>
                    <span class="limite-tag">Capacidad Máxima: 200 Ton</span>
                </div>
            </div>
        </div>

    </div>
</div>
</body>
</html>