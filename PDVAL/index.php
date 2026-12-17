<?php
require_once __DIR__ . '/config.php';
require_once INCLUDES_PATH . '/protegido.php';
require_once INCLUDES_PATH . '/funciones.php';

// 1. Conteos Generales (Dejamos solo los que se usan, o los que quieras conservar en lógica)
$total_1x10 = $conn->query("SELECT COUNT(*) as t FROM red_1x10")->fetch_assoc()['t'];

// 2. Toneladas Totales (Sumando todas las tablas de despacho Finalizadas)
$sql_ton = "
    SELECT SUM(total) as gran_total FROM (
        SELECT SUM(ton_proteina + ton_carbohidratos + ton_granos + ton_hipercalorico) AS total FROM entregas_casas WHERE estado = 'Finalizado'
        UNION ALL
        SELECT SUM(ton_proteina + ton_carbohidratos + ton_granos + ton_hipercalorico) AS total FROM despacho_alimentos WHERE estado = 'Finalizado'
        UNION ALL
        SELECT SUM(ton_proteina + ton_carbohidratos + ton_granos + ton_hipercalorico) AS total FROM entregas_comunidades WHERE estado = 'Finalizado'
        UNION ALL
        SELECT SUM(ton_proteina + ton_carbohidratos + ton_granos + ton_hipercalorico) AS total FROM entregas_comunas WHERE estado = 'Finalizado'
        UNION ALL
        SELECT SUM(ton_proteina + ton_carbohidratos + ton_granos + ton_hipercalorico) AS total FROM entregas_misiones WHERE estado = 'Finalizado'
    ) AS subquery
";
$res_ton = $conn->query($sql_ton)->fetch_assoc();
$total_toneladas = $res_ton['gran_total'] ?? 0;

include INCLUDES_PATH . '/header.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel Principal - SIRCIP-PDVAL</title>
    <link href="<?= BASE_URL ?>/assets/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/bootstrap-icons/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/estilos.css">
    <style>
        /* ESTILOS DE LA TARJETA SUPERIOR */
        .stat-box { 
            background: #fff; 
            border: 1px solid #e0e0e0; 
            border-radius: 10px; 
            padding: 20px; 
            display: flex; 
            align-items: center; 
            box-shadow: 0 2px 8px rgba(0,0,0,0.04); 
            height: 100%; 
            transition: 0.2s;
        }
        .stat-box:hover { border-color: #0f5132; box-shadow: 0 4px 12px rgba(15,81,50,0.1); }
        .stat-icon { 
            width: 60px; 
            height: 60px; 
            background: #e8f5e9; 
            color: #0f5132; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            border-radius: 8px; 
            font-size: 2rem; 
            margin-right: 20px; 
        }
        .stat-info h6 { margin: 0; font-size: 0.85rem; color: #777; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px;}
        .stat-info h3 { margin: 0; font-size: 2rem; color: #333; font-weight: bold; }
        
        /* CONTENEDOR DE LOS CUADROS CENTRADOS */
        .menu-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 15px;
            margin-bottom: 25px;
        }

        /* ESTILOS DE LOS CUADROS PEQUEÑOS */
        .menu-card { 
            background: #fff; 
            border-radius: 12px; 
            width: 130px; 
            height: 130px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            text-decoration: none; 
            color: #444; 
            border: 1px solid #eaeaea; 
            transition: 0.3s; 
            box-shadow: 0 2px 5px rgba(0,0,0,0.02);
            padding: 10px;
        }
        
        .menu-card:hover { 
            border-color: #0f5132; 
            color: #0f5132; 
            transform: translateY(-5px); 
            box-shadow: 0 6px 15px rgba(15,81,50,0.15); 
        }
        
        .menu-card i { 
            font-size: 2.2rem; 
            color: #0f5132; 
            margin-bottom: 10px; 
            display: block; 
        }
        
        .menu-card span { 
            font-weight: 700; 
            font-size: 0.75rem; 
            line-height: 1.2;
        }

        /* Títulos de sección */
        .section-title {
            font-size: 1.1rem;
            font-weight: 800;
            color: #0f5132;
            text-align: center;
            margin-bottom: 15px;
            margin-top: 10px;
        }
    </style>
</head>
<body>
<div class="main-content">
    <div class="form-container" style="max-width: 1100px;">
        
        <!-- Encabezado -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="mb-1" style="font-weight: 800; color: #0f5132;">Panel Principal</h2>
                <p class="text-muted mb-0">Resumen general del sistema SIRCIP-PDVAL</p>
            </div>
            <span class="badge bg-white text-dark border px-3 py-2 shadow-sm">
                <i class="bi bi-calendar3 text-success"></i> <?= date('d/m/Y') ?>
            </span>
        </div>
        
        <!-- Tarjeta de Estadística Principal (Solo Total Despachado) -->
        <div class="row g-3 mb-5">
            <div class="col-12"> <!-- Ocupa todo el ancho disponible -->
                <div class="stat-box" style="border-left: 6px solid #0f5132;">
                    <div class="stat-icon"><i class="bi bi-box-seam"></i></div>
                    <div class="stat-info">
                        <h6>Total Despachado</h6>
                        <h3><?= number_format($total_toneladas, 2, ',', '.') ?> <span style="font-size: 1.2rem;">Toneladas</span></h3>
                    </div>
                </div>
            </div>
        </div>

        <!-- Accesos Directos (Reportes y Procesos) -->
        <div class="section-title">Reportes y Estadísticas</div>
        <div class="menu-container">
            <a href="<?= BASE_URL ?>/modules/reportes/despachos_mes.php" class="menu-card">
                <i class="bi bi-bar-chart-line"></i>
                <span>Despachos<br>por Mes</span>
            </a>
            <a href="<?= BASE_URL ?>/modules/estadisticas/index.php" class="menu-card">
                <i class="bi bi-pie-chart"></i>
                <span>Votos<br>1x10</span>
            </a>
            <a href="<?= BASE_URL ?>/modules/verificar.php" target="_blank" class="menu-card">
                <i class="bi bi-shield-check"></i>
                <span>Verificador</span>
            </a>
            <a href="<?= BASE_URL ?>/modules/solicitudes/listar.php" class="menu-card">
                <i class="bi bi-chat-dots"></i>
                <span>Atención al<br>Ciudadano</span>
            </a>
        </div>

        <div class="section-title">Registros y Procesos</div>
        <div class="menu-container">
            <!-- Se eliminó style="border-bottom: 3px solid #0dcaf0;" de los 4 enlaces -->
            <a href="<?= BASE_URL ?>/modules/despachos_casas/listar.php" class="menu-card">
                <i class="bi bi-house-door"></i>
                <span>Despachos<br>a Casas</span>
            </a>
            <a href="<?= BASE_URL ?>/modules/despacho_alimentos/listar.php" class="menu-card">
                <i class="bi bi-building"></i>
                <span>Despachos<br>CNAE</span>
            </a>
            <a href="<?= BASE_URL ?>/modules/despachos_comunidades/listar.php" class="menu-card">
                <i class="bi bi-people"></i>
                <span>Despachos<br>Comunidades</span>
            </a>
            <a href="<?= BASE_URL ?>/modules/despachos_misiones/listar.php" class="menu-card">
                <i class="bi bi-flag"></i>
                <span>Despachos<br>Misiones</span>
            </a>
        </div>

    </div>
</div>
</body>
</html>