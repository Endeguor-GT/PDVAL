<?php
require_once __DIR__ . '/../../config.php';
require_once INCLUDES_PATH . '/conexion.php';
require_once INCLUDES_PATH . '/funciones.php';

if (!$conn) die("Error de conexión.");

$misiones = $conn->query("SELECT id, nombre FROM bases_misiones ORDER BY nombre");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mision_id = intval($_POST['mision_id'] ?? 0);
    $cedula = limpiar($_POST['cedula']);
    $nombre = limpiar($_POST['nombre']);
    $apellido = limpiar($_POST['apellido']);
    $telefono = limpiar($_POST['telefono']);

    if ($mision_id > 0 && !empty($cedula) && !empty($nombre)) {
        // Validar que no esté ya registrado en esa misma misión
        $check = $conn->query("SELECT id FROM responsables_misiones WHERE cedula = '$cedula' AND mision_id = $mision_id");
        if ($check->num_rows > 0) {
            $error = "Este ciudadano ya es responsable de esta Base de Misión.";
        } else {
            $sql = "INSERT INTO responsables_misiones (mision_id, cedula, nombre, apellido, telefono) 
                    VALUES ($mision_id, '$cedula', '$nombre', '$apellido', '$telefono')";
            if ($conn->query($sql)) {
                redirect('modules/responsables_misiones/listar.php');
            } else {
                $error = "Error al guardar: " . $conn->error;
            }
        }
    } else {
        $error = "Debe buscar un ciudadano y seleccionar una misión.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Nuevo Responsable de Misión - PDVAL</title>
    <link href="<?= BASE_URL ?>/assets/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/bootstrap-icons/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/estilos.css">
    <style>
        /* Estilos para compactar y evitar scroll */
        .form-container h1 { font-size: 1.5rem; margin-bottom: 15px; }
        .bloque { padding: 15px !important; margin-bottom: 15px !important; }
        .bloque h3 { font-size: 1.1rem; margin-bottom: 10px; }
        .field-group { margin-bottom: 8px !important; }
        .field-group label { font-size: 0.85rem; margin-bottom: 2px; }
        .form-control { padding: 6px 10px !important; font-size: 0.9rem !important; }

        /* Botones verdes institucionales */
        .btn-sistema {
            background-color: #d1e7dd;
            color: #0f5132;
            border: 1px solid #badbcc;
            border-radius: 8px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 6px 15px;
            transition: all 0.3s;
            text-decoration: none;
            cursor: pointer;
            font-size: 0.9rem;
        }
        .btn-sistema:hover {
            background-color: #badbcc;
            color: #0f5132;
            transform: translateY(-2px);
        }
    </style>
</head>
<body>
<?php include INCLUDES_PATH . '/header.php'; ?>
<div class="main-content">
    <div class="form-container">
        <h1>Nuevo Responsable de Misión</h1>

        <!-- BLOQUE DE BÚSQUEDA (Diseño original pero compacto) -->
        <div class="bloque">
            <h3>Buscar Ciudadano (*)</h3>
            <div class="field-group" style="margin-bottom: 0 !important;">
                <label>Cédula (*)</label>
                <div style="display: flex; gap: 10px; align-items: center;">
                    <input type="text" id="inputCedula" placeholder="Ej: V-12.345.678" class="form-control" style="flex: 1;">
                    <button type="button" class="btn-sistema" onclick="buscarCiudadano()">
                        <i class="bi bi-search"></i> Buscar
                    </button>
                </div>
                <div id="alertaBusqueda" class="mt-2"></div>
            </div>
        </div>

        <!-- DATOS DEL RESPONSABLE -->
        <div class="bloque">
            <h3>Datos del Responsable (*)</h3>
            <form action="" method="POST">
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    
                    <!-- Columna Izquierda: Datos Personales -->
                    <div>
                        <div class="field-group">
                            <label>Cédula (*)</label>
                            <input type="text" name="cedula" id="cedula" readonly style="background: #f0f0f0;">
                        </div>
                        <div class="field-group">
                            <label>Nombre (*)</label>
                            <input type="text" name="nombre" id="nombre" readonly style="background: #f0f0f0;">
                        </div>
                        <div class="field-group">
                            <label>Apellido (*)</label>
                            <input type="text" name="apellido" id="apellido" readonly style="background: #f0f0f0;">
                        </div>
                    </div>

                    <!-- Columna Derecha: Contacto y Asignación -->
                    <div>
                        <div class="field-group">
                            <label>Teléfono (*)</label>
                            <input type="tel" name="telefono" id="telefono" readonly style="background: #f0f0f0;">
                        </div>
                        <div class="field-group">
                            <label>Base de Misión (*)</label>
                            <select name="mision_id" id="selectMision" class="form-control" required disabled>
                                <option value="">Seleccione...</option>
                                <?php while($m = $misiones->fetch_assoc()): ?>
                                    <option value="<?= $m['id'] ?>"><?= htmlspecialchars($m['nombre']) ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Botón de Guardar -->
                <div style="text-align: right; margin-top: 15px;">
                    <button type="submit" class="btn-sistema" id="btnGuardar" disabled>
                        <i class="bi bi-floppy"></i> Guardar Responsable
                    </button>
                </div>
            </form>
        </div>
        
        <!-- Mensajes de error -->
        <?php if (isset($error)): ?><div class="alert alert-danger mt-2" style="padding: 8px;"><?= $error ?></div><?php endif; ?>
    </div>
</div>

<script>
function buscarCiudadano() {
    const cedula = document.getElementById('inputCedula').value.trim();
    const alerta = document.getElementById('alertaBusqueda');
    
    if (!cedula) {
        alerta.innerHTML = '<span class="text-danger fw-bold">Ingrese una cédula.</span>';
        return;
    }

    alerta.innerHTML = '<span class="text-muted"><i class="bi bi-hourglass-split"></i> Buscando...</span>';
    
    fetch(`<?= BASE_URL ?>/modules/ciudadano/api_buscar_ciudadano.php?cedula=${encodeURIComponent(cedula)}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                document.getElementById('cedula').value = data.data.cedula;
                document.getElementById('nombre').value = data.data.nombre;
                document.getElementById('apellido').value = data.data.apellido;
                document.getElementById('telefono').value = data.data.telefono || '';
                
                document.getElementById('selectMision').disabled = false;
                document.getElementById('btnGuardar').disabled = false;
                
                alerta.innerHTML = '<span class="text-success fw-bold"><i class="bi bi-check-circle"></i> Ciudadano encontrado.</span>';
            } else {
                alerta.innerHTML = `<span class="text-danger fw-bold">${data.error || 'No encontrado'}</span>`;
                document.getElementById('btnGuardar').disabled = true;
            }
        })
        .catch(error => {
            alerta.innerHTML = '<span class="text-danger fw-bold">Error de conexión.</span>';
        });
}
</script>
</body>
</html>