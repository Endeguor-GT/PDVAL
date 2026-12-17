<?php
require_once __DIR__ . '/../../config.php';
require_once INCLUDES_PATH . '/conexion.php';
require_once INCLUDES_PATH . '/funciones.php';

if (!$conn) die("Error de conexión.");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cedula = limpiar($_POST['cedula'] ?? '');
    $cargo = limpiar($_POST['cargo'] ?? '');
    $fecha_ingreso = $_POST['fecha_ingreso'] ?? '';

    if (empty($cedula) || empty($cargo) || empty($fecha_ingreso)) {
        $error = "Debe buscar un ciudadano y llenar los campos.";
    } else {
        // PROCESO: Validar que la cédula no esté ya registrada como trabajador
        $stmt = $conn->prepare("SELECT id FROM trabajadores WHERE cedula = ?");
        $stmt->bind_param("s", $cedula);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $error = "Error: El ciudadano con cédula $cedula ya está registrado como trabajador.";
        } else {
            // INSERTAR
            $sql = "INSERT INTO trabajadores (cedula, cargo, fecha_ingreso) VALUES ('$cedula', '$cargo', '$fecha_ingreso')";
            if ($conn->query($sql)) {
                redirect('modules/trabajadores/listar.php');
            } else {
                $error = "Error al guardar: " . $conn->error;
            }
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Nuevo Trabajador - PDVAL</title>
    <link href="<?= BASE_URL ?>/assets/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/bootstrap-icons/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/estilos.css">
    <link rel="icon" href="<?= BASE_URL ?>/assets/img/icono.png">
</head>
<body>
<?php include INCLUDES_PATH . '/header.php'; ?>
<div class="main-content">
    <div class="form-container">
        <h1>Nuevo Trabajador</h1>

        <!-- SECCIÓN DE BÚSQUEDA (AHORA ARRIBA) -->
        <div class="bloque" style="margin-bottom: 20px;">
            <h3>Buscar Ciudadano (*)</h3>
            <div class="field-group">
                <label>Cédula (*)</label>
                <div style="display: flex; gap: 0.5rem; max-width: 600px;">
                    <input type="text" id="inputCedula" placeholder="Ej: V-12.345.678" style="flex: 1;" class="form-control">
                    <button type="button" class="btn-guardar" onclick="buscarCiudadano()" style="min-width: 100px;">Buscar</button>
                </div>
            </div>
            <div id="alertaBusqueda" class="mt-2"></div>
        </div>

        <!-- SECCIÓN DE DATOS DEL TRABAJADOR (ABAJO Y EN 2 COLUMNAS) -->
        <div class="bloque">
            <h3>Datos del Trabajador</h3>
            <form action="" method="POST">
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <!-- Columna Izquierda -->
                    <div>
                        <div class="field-group">
                            <label>Cédula (*)</label>
                            <input type="text" id="cedula" name="cedula" readonly style="background: #f0f0f0;">
                        </div>
                        <div class="field-group">
                            <label>Nombre (*)</label>
                            <input type="text" id="nombre" readonly style="background: #f0f0f0;">
                        </div>
                        <div class="field-group">
                            <label>Apellido (*)</label>
                            <input type="text" id="apellido" readonly style="background: #f0f0f0;">
                        </div>
                    </div>

                    <!-- Columna Derecha -->
                    <div>
                        <div class="field-group">
                            <label>Teléfono (*)</label>
                            <input type="text" id="telefono" readonly style="background: #f0f0f0;">
                        </div>
                        <div class="field-group">
                            <label>Cargo en la Empresa (*)</label>
                            <input type="text" name="cargo" id="cargo" required disabled>
                        </div>
                        <div class="field-group">
                            <label>Fecha de Ingreso (*)</label>
                            <input type="date" name="fecha_ingreso" id="fecha_ingreso" required disabled>
                        </div>
                    </div>
                </div>

                <div class="button-group" style="text-align: center; margin-top: 15px;">
                    <button type="submit" class="btn-guardar" id="btnGuardar" disabled>
                        <i class="bi bi-floppy"></i> Guardar
                    </button>
                </div>
            </form>
        </div>

        <?php if (isset($error)): ?>
            <div class="alert alert-danger mt-3"><?= $error ?></div>
        <?php endif; ?>
    </div>
</div>

<script>
function buscarCiudadano() {
    const cedula = document.getElementById('inputCedula').value.trim();
    const alerta = document.getElementById('alertaBusqueda');
    
    if (!cedula) {
        alerta.innerHTML = '<div class="alert alert-danger py-2">Ingrese una cédula.</div>';
        return;
    }

    alerta.innerHTML = '<div class="text-muted"><i class="bi bi-hourglass-split"></i> Buscando...</div>';
    
    fetch(`<?= BASE_URL ?>/modules/ciudadano/api_buscar_ciudadano.php?cedula=${encodeURIComponent(cedula)}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                document.getElementById('cedula').value = data.data.cedula;
                document.getElementById('nombre').value = data.data.nombre;
                document.getElementById('apellido').value = data.data.apellido;
                document.getElementById('telefono').value = data.data.telefono || '';
                
                document.getElementById('cargo').disabled = false;
                document.getElementById('fecha_ingreso').disabled = false;
                document.getElementById('btnGuardar').disabled = false;
                
                alerta.innerHTML = '<div class="alert alert-success py-2"><i class="bi bi-check-circle"></i> Ciudadano encontrado.</div>';
            } else {
                alerta.innerHTML = `<div class="alert alert-danger py-2">${data.error || 'No encontrado'}</div>`;
            }
        })
        .catch(error => {
            alerta.innerHTML = '<div class="alert alert-danger py-2">Error de conexión.</div>';
        });
}
</script>
</body>
</html>