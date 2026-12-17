<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PDVAL - Sistema de Guardado</title>

    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/header.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/estilos.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/bootstrap-icons/bootstrap-icons.min.css">
    <link rel="icon" href="<?= BASE_URL ?>/assets/img/simbolo.png">

    <!-- ESTILOS PARA EL MENÚ COMPACTO -->
    <style>
        .sidebar { width: 210px !important; } 
        .main-content { margin-left: 210px !important; width: calc(100% - 210px) !important; }
        .sidebar-header { padding: 12px 10px !important; }
        .sidebar-header h2 { font-size: 1.1rem !important; }
        .sidebar-header p { font-size: 0.65rem !important; }
        
        .sidebar .nav-link { 
            font-size: 0.8rem !important; 
            padding: 8px 12px !important; 
            display: flex !important;
            align-items: center !important;
            gap: 8px !important; 
            color: #444;
        }
        .sidebar .nav-link i { 
            font-size: 1rem !important; 
            margin-right: 0 !important; 
            width: 20px; 
            text-align: center; 
        }
        .flecha { 
            margin-left: auto !important; 
            font-size: 0.7rem !important; 
            color: #999; 
        }
        .sidebar .submenu a { 
            font-size: 0.75rem !important; 
            padding: 4px 12px 4px 40px !important; 
        }
        .sidebar-footer { padding: 10px !important; }
        .btn-logout { font-size: 0.8rem !important; padding: 6px !important; }
    </style>

    <script>
        // BLOQUEO DEL BOTÓN "ATRÁS" (Seguridad)
        window.history.pushState(null, "", window.location.href);
        window.onpopstate = function () {
            window.location.href = '<?= BASE_URL ?>/logout.php';
        };
    </script>
</head>
<body>

<!-- ========== MENÚ LATERAL ========== -->
<div class="sidebar">
    <div class="sidebar-header">
        <h2>SIRCIP-PDVAL</h2>
        <p>Sistema de Guardado</p>
    </div>
    <ul class="nav flex-column">
        <li class="nav-item">
            <a class="nav-link" href="<?= BASE_URL ?>/index.php">
                <i class="bi bi-house-door"></i> <span>Principal</span>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="<?= BASE_URL ?>/modules/verificar.php" target="_blank">
                <i class="bi bi-shield-check"></i> <span>Verificar Documento</span>
            </a>
        </li>

        <!-- Ciudadano -->
        <li class="nav-item has-submenu">
            <a class="nav-link" href="#">
                <i class="bi bi-person-badge"></i> <span>Ciudadano</span>
                <i class="bi bi-chevron-down flecha"></i>
            </a>
            <ul class="submenu">
                <li><a class="nav-link" href="<?= BASE_URL ?>/modules/ciudadano/listar.php"><i class="bi bi-person"></i> Ciudadano</a></li>
                <li><a class="nav-link" href="<?= BASE_URL ?>/modules/trabajadores/listar.php"><i class="bi bi-briefcase"></i> Trabajadores</a></li>
            </ul>
        </li>

        <!-- Casa de Alimentación -->
        <li class="nav-item has-submenu">
            <a class="nav-link" href="#">
                <i class="bi bi-building"></i> <span>Casa Alimentación</span>
                <i class="bi bi-chevron-down flecha"></i>
            </a>
            <ul class="submenu">
                <li><a class="nav-link" href="<?= BASE_URL ?>/modules/casa_alimentacion/listar.php"><i class="bi bi-list-ul"></i> Registro de Casas</a></li>
                <li><a class="nav-link" href="<?= BASE_URL ?>/modules/responsable/listar.php"><i class="bi bi-person"></i> Responsables</a></li>
                <li><a class="nav-link" href="<?= BASE_URL ?>/modules/despachos_casas/listar.php"><i class="bi bi-box-seam"></i> Despachos a Casas</a></li>
            </ul>
        </li>

        <!-- CNAE -->
        <li class="nav-item has-submenu">
            <a class="nav-link" href="#">
                <i class="bi bi-book"></i> <span>CNAE</span>
                <i class="bi bi-chevron-down flecha"></i>
            </a>
            <ul class="submenu">
                <li><a class="nav-link" href="<?= BASE_URL ?>/modules/institucion/listar.php"><i class="bi bi-building"></i> Instituciones</a></li>
                <li><a class="nav-link" href="<?= BASE_URL ?>/modules/despacho_alimentos/listar.php"><i class="bi bi-box-seam"></i> Despachos CNAE</a></li>
            </ul>
        </li>

        <!-- Comunidad -->
        <li class="nav-item has-submenu">
            <a class="nav-link" href="#">
                <i class="bi bi-people"></i> <span>Comunidad</span>
                <i class="bi bi-chevron-down flecha"></i>
            </a>
            <ul class="submenu">
                <li><a class="nav-link" href="<?= BASE_URL ?>/modules/comunidad/listar.php"><i class="bi bi-list-ul"></i> Comunidades</a></li>
                <li><a class="nav-link" href="<?= BASE_URL ?>/modules/responsable_comunidad/listar.php"><i class="bi bi-person-badge"></i> Resp. Comunidad</a></li>
                <li><a class="nav-link" href="<?= BASE_URL ?>/modules/despachos_comunidades/listar.php"><i class="bi bi-box-seam"></i> Despachos a Comunidades</a></li>
            </ul>
        </li>

        <!-- Comunas y Misiones -->
        <li class="nav-item has-submenu">
            <a class="nav-link" href="#">
                <i class="bi bi-diagram-3"></i> <span>Comunas y Misiones</span>
                <i class="bi bi-chevron-down flecha"></i>
            </a>
            <ul class="submenu">
                <li><a class="nav-link" href="<?= BASE_URL ?>/modules/comunas/listar.php"><i class="bi bi-building"></i> Comunas</a></li>
                <li><a class="nav-link" href="<?= BASE_URL ?>/modules/bases_misiones/listar.php"><i class="bi bi-flag"></i> Bases de Misiones</a></li>
                <li><a class="nav-link" href="<?= BASE_URL ?>/modules/responsables_misiones/listar.php"><i class="bi bi-person-badge"></i> Resp. Misiones</a></li>
                <li><a class="nav-link" href="<?= BASE_URL ?>/modules/despachos_comunas/listar.php"><i class="bi bi-box-seam"></i> Despachos a Comunas</a></li>
                <li><a class="nav-link" href="<?= BASE_URL ?>/modules/despachos_misiones/listar.php"><i class="bi bi-box-seam"></i> Despachos a Misiones</a></li>
            </ul>
        </li>

        <!-- Red 1x10 -->
        <li class="nav-item has-submenu">
            <a class="nav-link" href="#">
                <i class="bi bi-people-fill"></i> <span>Red 1x10</span>
                <i class="bi bi-chevron-down flecha"></i>
            </a>
            <ul class="submenu">
                <li><a class="nav-link" href="<?= BASE_URL ?>/modules/red_1x10/listar.php"><i class="bi bi-people"></i> Registro 1x10</a></li>
                <!-- NUEVO SUBMÓDULO DE ELECCIONES AQUÍ -->
                <li><a class="nav-link" href="<?= BASE_URL ?>/modules/elecciones/listar.php"><i class="bi bi-check2-square"></i> Elecciones</a></li>
                <li><a class="nav-link" href="<?= BASE_URL ?>/modules/estadisticas/index.php"><i class="bi bi-pie-chart"></i> Estadísticas</a></li>
            </ul>
        </li>

        <!-- Atención al Ciudadano -->
<li class="nav-item has-submenu">
    <a class="nav-link" href="#">
        <i class="bi bi-chat-dots"></i> <span>Atención Ciudadano</span>
        <i class="bi bi-chevron-down flecha"></i>
    </a>
    <ul class="submenu">
        <li><a class="nav-link" href="<?= BASE_URL ?>/modules/solicitudes/listar.php"><i class="bi bi-list-ul"></i> Solicitudes</a></li>
      
        <li><a class="nav-link" href="<?= BASE_URL ?>/modules/solicitudes/revision_listar.php"><i class="bi bi-clipboard-check"></i> Revisión Solicitudes</a></li>
    </ul>
</li>

        <!-- Gestión de Usuarios (Solo Técnico) -->
        <?php if (isset($_SESSION['rol']) && trim($_SESSION['rol']) === 'Tecnico'): ?>
        <li class="nav-item">
            <a class="nav-link" href="<?= BASE_URL ?>/modules/usuarios/listar.php">
                <i class="bi bi-shield-lock"></i> <span>Gestión Usuarios</span>
            </a>
        </li>
        <?php endif; ?>

        <!-- Respaldo del Sistema (Solo Administrativo) -->
        <?php if (isset($_SESSION['rol']) && trim($_SESSION['rol']) === 'Administrativo'): ?>
        <li class="nav-item">
            <a class="nav-link" href="<?= BASE_URL ?>/modules/respaldo.php">
                <i class="bi bi-cloud-arrow-down"></i> <span>Respaldar Sistema</span>
            </a>
        </li>
        <?php endif; ?>
    </ul>
    <!-- Almacén -->
<li class="nav-item">
    <a class="nav-link" href="<?= BASE_URL ?>/modules/almacen/listar.php">
        <i class="bi bi-box"></i> <span>Almacén</span>
    </a>
</li>

    <div class="sidebar-footer">
        <form action="<?= BASE_URL ?>/logout.php" method="post">
            <button type="submit" class="btn-logout">
                <i class="bi bi-box-arrow-right"></i> Cerrar sesión
            </button>
        </form>
    </div>
</div>