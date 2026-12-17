<?php
require_once __DIR__ . '/../../config.php';
require_once INCLUDES_PATH . '/conexion.php';
require_once INCLUDES_PATH . '/funciones.php';

$valido = null;
$mensaje = '';
$trabajador_info = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Limpiamos la cédula que escribe el usuario (quitamos puntos, guiones y espacios)
    $cedula_input = preg_replace('/[^a-zA-Z0-9]/', '', $_POST['cedula'] ?? '');
    $codigo_input = strtoupper(str_replace(' ', '', limpiar($_POST['codigo'] ?? '')));

    if (empty($cedula_input) || empty($codigo_input)) {
        $valido = false;
        $mensaje = "Debe ingresar la Cédula y el Código de Validación.";
    } else {
        // En la consulta SQL también limpiamos la cédula de la base de datos (quitamos puntos, guiones y espacios)
        $stmt = $conn->prepare("
            SELECT t.id, c.nombre, c.apellido, t.cedula 
            FROM trabajadores t 
            INNER JOIN ciudadanos c ON t.cedula = c.cedula 
            WHERE REPLACE(REPLACE(REPLACE(t.cedula, '-', ''), '.', ''), ' ', '') = ?
        ");
        $stmt->bind_param("s", $cedula_input);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            
            // Generamos el código con la cédula original (tal cual está en la BD)
            $codigo_real = strtoupper(substr(md5($row['id'] . $row['cedula']), 0, 8));

            if ($codigo_input === $codigo_real) {
                $valido = true;
                $mensaje = "¡Documento Laboral Auténtico!";
                $trabajador_info = htmlspecialchars($row['nombre'] . ' ' . $row['apellido'] . ' (C.I: ' . $row['cedula'] . ')');
            } else {
                $valido = false;
                $mensaje = "El Código de Validación NO coincide. Asegúrate de usar el código de 8 caracteres (Ej: A1B2C3D4) y NO el N° de Control.";
            }
        } else {
            $valido = false;
            $mensaje = "No existe ningún trabajador registrado con esa cédula.";
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Verificar Constancia Laboral - PDVAL</title>
    <link href="<?= BASE_URL ?>/assets/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/bootstrap-icons/bootstrap-icons.min.css">
    <style>
        body { background-color: #e8f5e9; display: flex; align-items: center; justify-content: center; min-height: 100vh; margin: 0; font-family: Arial, sans-serif; padding: 20px;}
        .verificador-box { background: white; padding: 40px; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); width: 100%; max-width: 550px; border-top: 5px solid #0f5132; }
        .logo { text-align: center; margin-bottom: 20px; }
        .logo img { height: 100px; object-fit: contain; }
        h2 { text-align: center; color: #0f5132; font-weight: bold; margin-bottom: 20px; font-size: 1.6rem; }
        .form-label { font-weight: bold; color: #333; }
        .form-control { padding: 10px 15px; font-size: 1.1rem; border-radius: 8px; border: 1px solid #ccc; margin-bottom: 15px; width: 100%;}
        .btn-verificar { background-color: #0f5132; color: white; width: 100%; padding: 12px; border: none; border-radius: 8px; font-weight: bold; font-size: 1.1rem; margin-top: 10px; transition: 0.3s; }
        .btn-verificar:hover { background-color: #0a3622; color: white; }
        .icono-alerta { font-size: 2.5rem; display: block; margin-bottom: 10px; }
    </style>
</head>
<body>

    <div class="verificador-box">
        <div class="logo">
            <img src="<?= BASE_URL ?>/assets/img/simbolo.png" alt="Logo PDVAL">
        </div>
        <h2>Verificador Laboral</h2>
        <p class="text-muted text-center mb-4">Ingrese los datos de la constancia laboral para verificar su autenticidad.</p>

        <form method="POST">
            <div>
                <label class="form-label">Cédula del Trabajador</label>
                <input type="text" name="cedula" class="form-control" placeholder="Ej: V-12345678" value="<?= isset($_POST['cedula']) ? htmlspecialchars($_POST['cedula']) : '' ?>" required>
            </div>
            <div>
                <label class="form-label">Código de Validación (8 caracteres)</label>
                <input type="text" name="codigo" class="form-control" placeholder="Ej: A1B2C3D4" value="<?= isset($_POST['codigo']) ? htmlspecialchars($_POST['codigo']) : '' ?>" required style="text-transform: uppercase;">
            </div>
            <button type="submit" class="btn-verificar"><i class="bi bi-shield-check"></i> Verificar Documento</button>
        </form>

        <?php if ($valido !== null): ?>
            <div class="alert <?= $valido ? 'alert-success' : 'alert-danger' ?> mt-4 text-center shadow-sm" style="border-radius: 10px;">
                <i class="bi <?= $valido ? 'bi-check-circle-fill' : 'bi-x-circle-fill' ?> icono-alerta <?= $valido ? 'text-success' : 'text-danger' ?>"></i>
                <p class="mb-0 mt-2 fw-bold" style="font-size: 1.05rem;"><?= $mensaje ?></p>
                <?php if ($valido): ?>
                    <hr>
                    <p class="mb-0 small">Emitida a nombre de:<br><strong style="font-size: 1.1rem; color: #0f5132;"><?= $trabajador_info ?></strong></p>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>

</body>
</html>