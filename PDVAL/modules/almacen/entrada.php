<?php
require_once __DIR__ . '/../../config.php';
require_once INCLUDES_PATH . '/protegido.php';
require_once __DIR__ . '/../../includes/conexion.php';
require_once INCLUDES_PATH . '/funciones.php';

if (!$conn) die("Error de conexión.");

$error = '';
$exito = '';
$limite_max = 200; // Límite máximo por rubro

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $p = floatval($_POST['ton_proteina'] ?? 0);
    $c = floatval($_POST['ton_carbohidratos'] ?? 0);
    $g = floatval($_POST['ton_granos'] ?? 0);
    $h = floatval($_POST['ton_hipercalorico'] ?? 0);
    $obs = limpiar($_POST['observacion'] ?? '');

    $stock = $conn->query("SELECT * FROM almacen_stock WHERE id = 1")->fetch_assoc();

    // VALIDACIÓN DEL LÍMITE DE CAPACIDAD (200 TONELADAS)
    if (($stock['ton_proteina'] + $p) > $limite_max) {
        $error = "¡Límite Excedido! Solo puedes ingresar hasta " . number_format(($limite_max - $stock['ton_proteina']), 2) . " Ton de Proteína (Capacidad Máx: 200).";
    } elseif (($stock['ton_carbohidratos'] + $c) > $limite_max) {
        $error = "¡Límite Excedido! Solo puedes ingresar hasta " . number_format(($limite_max - $stock['ton_carbohidratos']), 2) . " Ton de Carbohidratos (Capacidad Máx: 200).";
    } elseif (($stock['ton_granos'] + $g) > $limite_max) {
        $error = "¡Límite Excedido! Solo puedes ingresar hasta " . number_format(($limite_max - $stock['ton_granos']), 2) . " Ton de Granos (Capacidad Máx: 200).";
    } elseif (($stock['ton_hipercalorico'] + $h) > $limite_max) {
        $error = "¡Límite Excedido! Solo puedes ingresar hasta " . number_format(($limite_max - $stock['ton_hipercalorico']), 2) . " Ton de Hipercalórico (Capacidad Máx: 200).";
    } elseif ($p <= 0 && $c <= 0 && $g <= 0 && $h <= 0) {
        $error = "Debe ingresar al menos un insumo mayor a 0.";
    } else {
        // Registrar la entrada y sumar al stock
        $conn->query("UPDATE almacen_stock SET 
            ton_proteina = ton_proteina + $p,
            ton_carbohidratos = ton_carbohidratos + $c,
            ton_granos = ton_granos + $g,
            ton_hipercalorico = ton_hipercalorico + $h
            WHERE id = 1");

        $stmt = $conn->prepare("INSERT INTO almacen_entradas (ton_proteina, ton_carbohidratos, ton_granos, ton_hipercalorico, observacion) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("dddds", $p, $c, $g, $h, $obs);
        $stmt->execute();
        $stmt->close();

        $exito = "¡Entrada registrada con éxito! El stock ha sido actualizado.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Entrega al Almacén - PDVAL</title>
    <link href="<?= BASE_URL ?>/assets/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/bootstrap-icons/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/estilos.css">
    <style>
        .bloque { padding: 20px !important; margin-bottom: 20px !important; background: #fff; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); border: 1px solid #eaeaea;}
        .btn-sistema { background-color: #d1e7dd; color: #0f5132; border: 1px solid #badbcc; border-radius: 8px; font-weight: 600; display: inline-flex; align-items: center; gap: 6px; padding: 8px 20px; transition: all 0.3s; text-decoration: none; cursor: pointer; }
        .btn-sistema:hover { background-color: #badbcc; transform: translateY(-2px); }
        .insumo-row { display: flex; align-items: center; justify-content: space-between; background: #f8f9fa; border: 1px solid #e9ecef; border-radius: 8px; padding: 10px 15px; margin-bottom: 10px; }
        .insumo-row label { margin: 0; font-weight: bold; font-size: 1rem; }
        .insumo-row input { width: 150px; text-align: center; }
    </style>
</head>
<body>
<?php include INCLUDES_PATH . '/header.php'; ?>
<div class="main-content">
    <div class="form-container" style="max-width: 700px;">
        <h1 style="font-weight: 700; color: #0f5132;">Registrar Entrega de Insumos</h1>
        
        <?php if ($error): ?><div class="alert alert-danger shadow-sm border-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
        <?php if ($exito): ?><div class="alert alert-success shadow-sm border-success"><?= htmlspecialchars($exito) ?></div><?php endif; ?>

        <form action="" method="POST">
            <div class="bloque">
                <h3 style="font-size: 1.1rem; color: #0f5132; border-bottom: 2px solid #d1e7dd; padding-bottom: 10px;">Insumos a Ingresar (Toneladas)</h3>
                
                <div class="insumo-row">
                    <label style="color: #0d6efd;"><i class="bi bi-egg-fried"></i> Proteína</label>
                    <input type="number" step="0.01" name="ton_proteina" class="form-control" placeholder="0.00" min="0">
                </div>
                <div class="insumo-row">
                    <label style="color: #fd7e14;"><i class="bi bi-basket"></i> Carbohidratos</label>
                    <input type="number" step="0.01" name="ton_carbohidratos" class="form-control" placeholder="0.00" min="0">
                </div>
                <div class="insumo-row">
                    <label style="color: #198754;"><i class="bi bi-basket2"></i> Granos</label>
                    <input type="number" step="0.01" name="ton_granos" class="form-control" placeholder="0.00" min="0">
                </div>
                <div class="insumo-row">
                    <label style="color: #6f42c1;"><i class="bi bi-cup-hot"></i> Hipercalórico</label>
                    <input type="number" step="0.01" name="ton_hipercalorico" class="form-control" placeholder="0.00" min="0">
                </div>

                <div class="field-group mt-3">
                    <label class="form-label-custom fw-bold">Observación (Opcional)</label>
                    <input type="text" name="observacion" class="form-control" placeholder="Ej: Carga de PDVAL, Donación, etc.">
                </div>

                <div style="text-align: right; margin-top: 15px;">
                    <button type="submit" class="btn-sistema"><i class="bi bi-box-arrow-in-down"></i> Registrar Entrada</button>
                    <a href="listar.php" class="btn btn-secondary ms-2">Volver al Almacén</a>
                </div>
            </div>
        </form>
    </div>
</div>
</body>
</html>