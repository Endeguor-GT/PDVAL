<?php
require_once __DIR__ . '/../../config.php';
require_once INCLUDES_PATH . '/conexion.php';
require_once INCLUDES_PATH . '/funciones.php';

$valido = null;
$mensaje = '';
$ciudadano_info = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cedula = limpiar($_POST['cedula'] ?? '');
    $codigo_input = strtoupper(limpiar($_POST['codigo'] ?? ''));

    if (empty($cedula) || empty($codigo_input)) {
        $valido = false;
        $mensaje = "Debe ingresar la Cédula y el Código de Validación.";
    } else {
        // Buscamos al ciudadano por cédula
        $stmt = $conn->prepare("SELECT id, nombre, apellido, cedula FROM ciudadanos WHERE cedula = ?");
        $stmt->bind_param("s", $cedula);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            // Volvemos a generar el código con la misma fórmula
            $codigo_real = strtoupper(substr(md5($row['id'] . $row['cedula']), 0, 8));

            if ($codigo_input === $codigo_real) {
                $valido = true;
                $mensaje = "¡Documento Auténtico! La constancia fue emitida válidamente por el sistema.";
                $ciudadano_info = htmlspecialchars($row['nombre'] . ' ' . $row['apellido'] . ' (C.I: ' . $row['cedula'] . ')');
            } else {
                $valido = false;
                $mensaje = "El Código de Validación NO coincide con la cédula ingresada.";
            }
        } else {
            $valido = false;
            $mensaje = "No existe ningún ciudadano registrado con esa cédula.";
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Verificar Constancia - PDVAL</title>
    <link href="<?= BASE_URL ?>/assets/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/bootstrap-icons/bootstrap-icons.min.css">
    <style>
        body { background-color: #e8f5e9; display: flex; align-items: center; justify-content: center; height: 100vh; margin: 0; font-family: Arial, sans-serif; }
        .verificador-box { background: white; padding: 40px; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); width: 100%; max-width: 500px; border-top: 5px solid #0f5132; }
        .logo { text-align: center; margin-bottom: 20px; }
        .logo img { height: 80px; }
        h2 { text-align: center; color: #0f5132; font-weight: bold; margin-bottom: 20px; font-size: 1.5rem; }
        .btn-verificar { background-color: #0f5132; color: white; width: 100%; padding: 12px; border: none; border-radius: 8px; font-weight: bold; margin-top: 10px; transition: 0.3s; }
        .btn-verificar:hover { background-color: #0a3622; color: white; }
    </style>
</head>
<body>

    <div class="verificador-box">
        <div class="logo">
            <img src="<?= BASE_URL ?>/assets/img/simbolo.png" alt="Logo PDVAL">
        </div>
        <h2>Verificador de Constancias</h2>
        <p class="text-muted text-center mb-4">Ingrese los datos que aparecen en la constancia para verificar su autenticidad.</p>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label fw-bold">Cédula del Ciudadano</label>
                <input type="text" name="cedula" class="form-control" placeholder="Ej: V-12345678" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">Código de Validación</label>
                <input type="text" name="codigo" class="form-control" placeholder="Ej: A1B2C3D4" required style="text-transform: uppercase;">
            </div>
            <button type="submit" class="btn-verificar"><i class="bi bi-shield-check"></i> Verificar Documento</button>
        </form>

        <?php if ($valido !== null): ?>
            <div class="alert <?= $valido ? 'alert-success' : 'alert-danger' ?> mt-4 text-center shadow-sm">
                <i class="bi <?= $valido ? 'bi-check-circle-fill' : 'bi-x-circle-fill' ?>" style="font-size: 2rem;"></i>
                <p class="mb-0 mt-2 fw-bold"><?= $mensaje ?></p>
                <?php if ($valido): ?>
                    <hr>
                    <p class="mb-0 small">Emitida a nombre de:<br><strong><?= $ciudadano_info ?></strong></p>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>

</body>
</html>