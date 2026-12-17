<?php
require_once __DIR__ . '/../../config.php';
require_once INCLUDES_PATH . '/protegido.php';
require_once INCLUDES_PATH . '/conexion.php';
require_once INCLUDES_PATH . '/funciones.php';

if (!$conn) die("Error de conexión.");
$error = '';
$exito = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $p = floatval($_POST['ton_proteina'] ?? 0);
    $c = floatval($_POST['ton_carbohidratos'] ?? 0);
    $g = floatval($_POST['ton_granos'] ?? 0);
    $h = floatval($_POST['ton_hipercalorico'] ?? 0);

    $sql = "UPDATE almacen_inventario SET ton_proteina = $p, ton_carbohidratos = $c, ton_granos = $g, ton_hipercalorico = $h WHERE id = 1";
    if ($conn->query($sql)) {
        $exito = "Inventario general actualizado correctamente.";
    } else {
        $error = "Error al guardar: " . $conn->error;
    }
}

$inventario = $conn->query("SELECT * FROM almacen_inventario WHERE id = 1")->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Configurar Almacén - PDVAL</title>
    <link href="<?= BASE_URL ?>/assets/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/bootstrap-icons/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/estilos.css">
    <style>
        .bloque { padding: 20px !important; margin-bottom: 20px !important; background: #fff; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); border: 1px solid #eaeaea;}
        .field-group { margin-bottom: 15px !important; }
        .field-group label { font-size: 0.9rem; font-weight: 600; margin-bottom: 5px; color: #444;}
        .form-control { padding: 10px 12px !important; font-size: 0.95rem !important; border-radius: 6px; border: 1px solid #ced4da;}
        .btn-sistema { background-color: #d1e7dd; color: #0f5132; border: 1px solid #badbcc; border-radius: 8px; font-weight: 600; display: inline-flex; align-items: center; gap: 6px; padding: 8px 20px; transition: all 0.3s; text-decoration: none; cursor: pointer; }
        .btn-sistema:hover { background-color: #badbcc; transform: translateY(-2px); }
    </style>
</head>
<body>
<?php include INCLUDES_PATH . '/header.php'; ?>
<div class="main-content">
    <div class="form-container" style="max-width: 800px;">
        <h1 style="font-weight: 700; color: #0f5132;">Configurar Almacén Global</h1>
        
        <?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>
        <?php if ($exito): ?><div class="alert alert-success"><?= $exito ?></div><?php endif; ?>

        <form action="" method="POST">
            <div class="bloque">
                <h3 style="font-size: 1.1rem; color: #0f5132; border-bottom: 2px solid #d1e7dd; padding-bottom: 10px;">Límites Generales del Almacén (*)</h3>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div class="field-group">
                        <label>Proteína Total (Toneladas)</label>
                        <input type="number" step="0.01" name="ton_proteina" class="form-control" value="<?= $inventario['ton_proteina'] ?>" required>
                    </div>
                    <div class="field-group">
                        <label>Carbohidratos Totales (Toneladas)</label>
                        <input type="number" step="0.01" name="ton_carbohidratos" class="form-control" value="<?= $inventario['ton_carbohidratos'] ?>" required>
                    </div>
                    <div class="field-group">
                        <label>Granos Totales (Toneladas)</label>
                        <input type="number" step="0.01" name="ton_granos" class="form-control" value="<?= $inventario['ton_granos'] ?>" required>
                    </div>
                    <div class="field-group">
                        <label>Hipercalórico Total (Toneladas)</label>
                        <input type="number" step="0.01" name="ton_hipercalorico" class="form-control" value="<?= $inventario['ton_hipercalorico'] ?>" required>
                    </div>
                </div>

                <div style="text-align: right; margin-top: 15px;">
                    <button type="submit" class="btn-sistema"><i class="bi bi-floppy"></i> Guardar Límites Globales</button>
                    <a href="listar.php" class="btn btn-secondary ms-2">Ver Almacén</a>
                </div>
            </div>
        </form>
    </div>
</div>
</body>
</html>