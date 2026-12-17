<?php
require_once __DIR__ . '/../config.php';
require_once INCLUDES_PATH . '/protegido.php';
require_once INCLUDES_PATH . '/funciones.php';

$valido = null;
$mensaje = '';
$info_doc = '';

// Control de intentos
$ip = $_SERVER['REMOTE_ADDR'];
$ahora = time();
$limite = 5;
$tiempo_bloqueo = 900;

if (!isset($_SESSION['verificar_intentos'])) $_SESSION['verificar_intentos'] = [];
if (!isset($_SESSION['verificar_tiempo'])) $_SESSION['verificar_tiempo'] = [];

$intentos_actuales = $_SESSION['verificar_intentos'][$ip] ?? 0;
$tiempo_inicio = $_SESSION['verificar_tiempo'][$ip] ?? $ahora;

if ($intentos_actuales >= $limite) {
    if (($ahora - $tiempo_inicio) < $tiempo_bloqueo) {
        die("<div style='text-align:center; margin-top: 50px; font-family: Arial;'><h3>Demasiados intentos fallidos</h3><p>Intente de nuevo en " . ceil(($tiempo_bloqueo - ($ahora - $tiempo_inicio)) / 60) . " minutos.</p></div>");
    } else {
        $_SESSION['verificar_intentos'][$ip] = 0;
        $_SESSION['verificar_tiempo'][$ip] = $ahora;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $codigo_input = strtoupper(trim($_POST['codigo'] ?? ''));

    if (empty($codigo_input)) {
        $valido = false;
        $mensaje = "Debe ingresar el Código de Validación.";
    } else {
        // Buscamos el código directamente, SIN filtrar por tipo
        $stmt = $conn->prepare("SELECT tipo, correlativo, fecha_emision, estado FROM documentos_emitidos WHERE codigo_validacion = ?");
        $stmt->bind_param("s", $codigo_input);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            
            if ($row['estado'] === 'activo') {
                $valido = true;
                // Formateamos el nombre del tipo para que se vea bonito (ej: base_misiones -> Base Misiones)
                $tipo_mostrar = ucwords(str_replace('_', ' ', $row['tipo']));
                
                $info_doc = "<strong>Tipo de Documento:</strong> " . e($tipo_mostrar) . "<br>
                             <strong>N° Control:</strong> " . e($row['correlativo']) . "<br>
                             <strong>Fecha de Emisión:</strong> " . date('d/m/Y h:i A', strtotime($row['fecha_emision'])) . "<br>
                             <strong>Vigencia:</strong> Indefinida";
                $_SESSION['verificar_intentos'][$ip] = 0;
            } else {
                $valido = false;
                $mensaje = "El documento asociado a este código ha sido anulado.";
                $_SESSION['verificar_intentos'][$ip] = ($_SESSION['verificar_intentos'][$ip] ?? 0) + 1;
                $_SESSION['verificar_tiempo'][$ip] = $ahora;
            }
        } else {
            $valido = false;
            $mensaje = "El código de validación no existe o no es válido.";
            $_SESSION['verificar_intentos'][$ip] = ($_SESSION['verificar_intentos'][$ip] ?? 0) + 1;
            $_SESSION['verificar_tiempo'][$ip] = $ahora;
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Verificador de Documentos - PDVAL</title>
    <link href="<?= BASE_URL ?>/assets/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/bootstrap-icons/bootstrap-icons.min.css">
    <style>
        body { background-color: #e8f5e9; display: flex; align-items: center; justify-content: center; min-height: 100vh; margin: 0; font-family: Arial, sans-serif; padding: 20px;}
        .verificador-box { background: white; padding: 40px; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); width: 100%; max-width: 550px; border-top: 5px solid #0f5132; }
        .logo { text-align: center; margin-bottom: 20px; }
        .logo img { height: 100px; object-fit: contain; }
        h2 { text-align: center; color: #0f5132; font-weight: bold; margin-bottom: 20px; font-size: 1.6rem; }
        .form-label { font-weight: bold; color: #333; }
        .form-control { padding: 10px 15px; font-size: 1.5rem; border-radius: 8px; border: 1px solid #ccc; margin-bottom: 15px; width: 100%; text-align: center; font-weight: bold; letter-spacing: 5px; text-transform: uppercase;}
        .btn-verificar { background-color: #0f5132; color: white; width: 100%; padding: 12px; border: none; border-radius: 8px; font-weight: bold; font-size: 1.1rem; margin-top: 10px; transition: 0.3s; }
        .btn-verificar:hover { background-color: #0a3622; color: white; }
        .icono-alerta { font-size: 2.5rem; display: block; margin-bottom: 10px; }
    </style>
</head>
<body>
    <div class="verificador-box">
        <div class="logo"><img src="<?= BASE_URL ?>/assets/img/simbolo.png" alt="Logo PDVAL"></div>
        <h2>Verificador Global</h2>
        <p class="text-muted text-center mb-4">Ingrese el código único que aparece al pie de la constancia.</p>

        <form method="POST">
            <div>
                <label class="form-label text-center d-block">Código de Validación (8 caracteres)</label>
                <input type="text" name="codigo" class="form-control" placeholder="A1B2C3D4" value="<?= isset($_POST['codigo']) ? e($_POST['codigo']) : '' ?>" required maxlength="8">
            </div>
            <button type="submit" class="btn-verificar"><i class="bi bi-shield-check"></i> Verificar Documento</button>
        </form>

        <?php if ($valido !== null): ?>
            <div class="alert <?= $valido ? 'alert-success' : 'alert-danger' ?> mt-4 text-center shadow-sm" style="border-radius: 10px;">
                <i class="bi <?= $valido ? 'bi-check-circle-fill' : 'bi-x-circle-fill' ?> icono-alerta <?= $valido ? 'text-success' : 'text-danger' ?>"></i>
                <p class="mb-0 mt-2 fw-bold" style="font-size: 1.05rem;"><?= $valido ? '¡Documento Auténtico!' : e($mensaje) ?></p>
                <?php if ($valido): ?>
                    <hr>
                    <p class="mb-0 small"><?= $info_doc ?></p>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>