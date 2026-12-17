<?php
require_once __DIR__ . '/../../config.php';
require_once INCLUDES_PATH . '/protegido.php';
require_once INCLUDES_PATH . '/funciones.php';
include INCLUDES_PATH . '/header.php';

// AQUÍ VA TU CONSULTA SQL
$sql = "
    SELECT c.id, c.codigo, c.nombre_casa, c.direccion, 
           m.nombre AS municipio, p.nombre AS parroquia, com.nombre AS comunidad
    FROM casas c
    LEFT JOIN municipios m ON c.municipio_id = m.id
    LEFT JOIN parroquias p ON c.parroquia_id = p.id
    LEFT JOIN comunidades com ON c.comunidad_id = com.id
    ORDER BY c.id DESC
";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Casas de Alimentación - PDVAL</title>
    <link href="<?= BASE_URL ?>/assets/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/bootstrap-icons/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/estilos.css">
    <style>
        .btn-top {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 16px;
            border-radius: 8px;
            font-weight: 600;
            text-decoration: none !important;
            transition: all 0.3s;
            font-size: 0.95rem;
            background-color: #d1e7dd;
            color: #0f5132 !important;
            border: 1px solid #badbcc;
        }
        .btn-top:hover { 
            background-color: #badbcc; 
            color: #0f5132 !important; 
            transform: translateY(-2px); 
        }

        .btn-accion { 
            border-radius: 6px !important;    
            width: 34px !important;           
            height: 34px !important;          
            padding: 0 !important;            
            font-size: 1rem !important;       
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: none !important;          
            text-decoration: none !important;
            transition: 0.2s;
            margin: 0 2px;
            box-sizing: border-box;
        }
        
        .btn-pdf { background-color: #f8d7da; color: #dc3545 !important; }
        .btn-pdf:hover { background-color: #f5c2c7; }
        
        .btn-word { background-color: #cfe2ff; color: #0d6efd !important; }
        .btn-word:hover { background-color: #b6d4fe; }
        
        .btn-editar { background-color: #fff3cd; color: #ffc107 !important; }
        .btn-editar:hover { background-color: #ffecb5; color: #997404 !important; }
        
        .btn-borrar { background-color: #f8d7da; color: #dc3545 !important; cursor: pointer; }
        .btn-borrar:hover { background-color: #f5c2c7; }

        /* VENTANA EMERGENTE PERSONALIZADA */
        .custom-modal-overlay {
            display: none; 
            position: fixed; 
            top: 0; left: 0; 
            width: 100vw; height: 100vh; 
            background-color: rgba(0, 0, 0, 0.6); 
            z-index: 99999; 
            justify-content: center; 
            align-items: center;
            backdrop-filter: blur(3px);
        }

        .custom-modal-content {
            background-color: #fff;
            border-radius: 12px;
            width: 90%;
            max-width: 500px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            overflow: hidden;
            animation: aparecerModal 0.3s ease-out;
        }

        @keyframes aparecerModal {
            from { transform: translateY(-20px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        .custom-modal-header {
            background-color: #dc3545;
            color: white;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .custom-modal-header h5 { margin: 0; font-weight: 700; font-size: 1.1rem; }

        .custom-modal-close {
            background: transparent;
            border: none;
            color: white;
            font-size: 1.5rem;
            cursor: pointer;
            line-height: 1;
        }

        .custom-modal-body { padding: 20px; text-align: center; }

        .custom-modal-footer {
            background-color: #f8f9fa;
            padding: 15px 20px;
            border-top: 1px solid #eaeaea;
            display: flex;
            justify-content: space-between;
        }

        .btn-cerrar-custom {
            background-color: #e2e3e5;
            color: #333;
            border: 1px solid #d3d4d5;
            border-radius: 8px;
            font-weight: 600;
            padding: 8px 20px;
            cursor: pointer;
            transition: 0.3s;
        }
        .btn-cerrar-custom:hover { background-color: #d3d4d5; }

        .btn-eliminar-custom {
            background-color: #dc3545;
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            padding: 8px 20px;
            cursor: pointer;
            transition: 0.3s;
            text-decoration: none;
        }
        .btn-eliminar-custom:hover { background-color: #bb2d3b; color: white; }
        .btn-eliminar-custom.disabled { background-color: #e4606d; pointer-events: none; opacity: 0.6; }
    </style>
</head>
<body>
<div class="main-content">
    <div class="form-container" style="max-width: 95% !important; width: 95% !important;">
        
        <div class="mb-4 d-flex justify-content-between align-items-center">
            <h2 class="mb-0" style="font-weight: 700; color: #0f5132;">Casas de Alimentación</h2>
        </div>

        <div class="mb-4 d-flex gap-2 flex-wrap">
            <a href="exportar_pdf_global.php" class="btn-top" target="_blank">
                <i class="bi bi-file-pdf"></i> PDF Global
            </a>
            <a href="exportar_excel.php" class="btn-top" target="_blank">
                <i class="bi bi-file-excel"></i> Excel Global
            </a>
            <a href="crear.php" class="btn-top">
                <i class="bi bi-plus-circle"></i> Nueva Casa
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered custom-table align-middle">
                <thead style="background-color: #d1e7dd; color: #0f5132;">
                    <tr>
                        <th>Código</th>
                        <th>Nombre</th>
                        <th>Dirección</th>
                        <th>Municipio</th>
                        <th>Parroquia</th>
                        <th>Comunidad</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result && $result->num_rows > 0): ?>
                        <?php while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['codigo']) ?></td>
                            <td><?= htmlspecialchars($row['nombre_casa']) ?></td>
                            <td><?= htmlspecialchars($row['direccion']) ?></td>
                            <td><?= htmlspecialchars($row['municipio']) ?></td>
                            <td><?= htmlspecialchars($row['parroquia']) ?></td>
                            <td><?= htmlspecialchars($row['comunidad']) ?></td>
                            <td class="text-center">
                                
                                <!-- Aquí está la magia: target="_blank" abre en otra pestaña -->
                                <a href="constancia.php?id=<?= $row['id'] ?>" target="_blank" class="btn-accion btn-pdf" title="PDF"><i class="bi bi-file-earmark-pdf"></i></a>
                                <a href="exportar_word.php?id=<?= $row['id'] ?>" target="_blank" class="btn-accion btn-word" title="Word"><i class="bi bi-file-earmark-word"></i></a>
                                
                                <a href="editar.php?id=<?= $row['id'] ?>" class="btn-accion btn-editar" title="Editar"><i class="bi bi-pencil"></i></a>
                                
                                <button type="button" class="btn-accion btn-borrar" 
                                        onclick="abrirModalEliminar(<?= $row['id'] ?>, '<?= htmlspecialchars($row['nombre_casa']) ?>')" 
                                        title="Eliminar">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="7" class="text-center text-muted">No hay casas de alimentación registradas.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- MODAL DE ELIMINACIÓN -->
<div class="custom-modal-overlay" id="miModalEliminar">
    <div class="custom-modal-content">
        <div class="custom-modal-header">
            <h5><i class="bi bi-exclamation-triangle-fill me-2"></i> Confirmar Eliminación</h5>
            <button type="button" class="custom-modal-close" onclick="cerrarModalEliminar()">&times;</button>
        </div>
        
        <div class="custom-modal-body">
            <p class="mb-3 fs-5">Estás a punto de eliminar la entidad: <br><strong id="nombreEntidadEliminar" class="text-danger"></strong></p>
            
            <p class="text-muted mb-2">Para confirmar esta acción, escribe la palabra <strong>eliminar</strong> en el campo de abajo:</p>
            <input type="text" id="inputConfirmarEliminar" class="form-control text-center fs-5" placeholder="Escribe aquí..." autocomplete="off" oninput="verificarPalabraEliminar()" style="border: 1px solid #ced4da; border-radius: 8px; padding: 10px;">
        </div>

        <div class="custom-modal-footer">
            <button type="button" class="btn-cerrar-custom" onclick="cerrarModalEliminar()">Cancelar</button>
            
            <a href="#" id="btnEjecutarEliminar" class="btn-eliminar-custom disabled">
                <i class="bi bi-trash"></i> Eliminar
            </a>
        </div>
    </div>
</div>

<script>
    let urlEliminar = '';

    function abrirModalEliminar(id, nombre) {
        urlEliminar = 'eliminar.php?id=' + id; 
        document.getElementById('nombreEntidadEliminar').textContent = nombre;
        
        document.getElementById('inputConfirmarEliminar').value = '';
        document.getElementById('btnEjecutarEliminar').classList.add('disabled');
        document.getElementById('btnEjecutarEliminar').setAttribute('href', '#');
        
        document.getElementById('miModalEliminar').style.display = 'flex';
    }

    function cerrarModalEliminar() {
        document.getElementById('miModalEliminar').style.display = 'none';
    }

    function verificarPalabraEliminar() {
        let palabra = document.getElementById('inputConfirmarEliminar').value.toLowerCase().trim();
        let btn = document.getElementById('btnEjecutarEliminar');

        if (palabra === 'eliminar') {
            btn.classList.remove('disabled');
            btn.setAttribute('href', urlEliminar);
        } else {
            btn.classList.add('disabled');
            btn.setAttribute('href', '#');
        }
    }

    document.getElementById('miModalEliminar').addEventListener('click', function(e) {
        if (e.target === this) {
            cerrarModalEliminar();
        }
    });
</script>
</body>
</html>