<?php
require_once __DIR__ . '/../../config.php';
require_once INCLUDES_PATH . '/protegido.php';
require_once INCLUDES_PATH . '/conexion.php';
require_once INCLUDES_PATH . '/funciones.php';

if (!$conn) die("Error de conexión.");

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$registro = $conn->query("SELECT s.*, c.nombre AS comunidad, m.nombre AS municipio, p.nombre AS parroquia 
                          FROM solicitudes s 
                          LEFT JOIN comunidades c ON s.comunidad_id = c.id
                          LEFT JOIN municipios m ON s.municipio_id = m.id
                          LEFT JOIN parroquias p ON s.parroquia_id = p.id
                          WHERE s.id = $id")->fetch_assoc();

if (!$registro) redirect('modules/solicitudes/listar.php');

$es_solo_lectura = ($registro['estado'] != 'Recibida');
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$es_solo_lectura) {
    $notas_revision = limpiar($_POST['notas_revision'] ?? '');
    $evidencia_foto = $registro['evidencia_foto']; 
    
    if (isset($_FILES['evidencia_foto']) && $_FILES['evidencia_foto']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = __DIR__ . '/../../uploads/evidencias/';
        if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);

        $file_name = time() . '_' . basename($_FILES['evidencia_foto']['name']);
        $file_path = $upload_dir . $file_name;
        $extension = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        
        if (in_array($extension, ['jpg', 'jpeg', 'png', 'gif'])) {
            if (move_uploaded_file($_FILES['evidencia_foto']['tmp_name'], $file_path)) {
                $evidencia_foto = 'uploads/evidencias/' . $file_name;
            } else {
                $error = "Error al mover el archivo.";
            }
        } else {
            $error = "Formato no permitido. Usa JPG, PNG o GIF.";
        }
    } elseif (empty($evidencia_foto)) {
        $error = "Debe subir una foto como evidencia para completar la revisión.";
    }

    if (empty($error)) {
        $nuevo_estado = 'Finalizado';
        // Usamos try-catch para capturar si faltan columnas
        try {
            $stmt = $conn->prepare("UPDATE solicitudes SET evidencia_foto = ?, notas_revision = ?, estado = ? WHERE id = ?");
            if (!$stmt) throw new Exception($conn->error);
            
            $stmt->bind_param("sssi", $evidencia_foto, $notas_revision, $nuevo_estado, $id);
            
            if ($stmt->execute()) {
                redirect('modules/solicitudes/listar.php');
            } else {
                $error = "Error SQL: " . $stmt->error;
            }
        } catch (Exception $e) {
            $error = "Error de Base de Datos (¿Faltan columnas?): " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Revisión - PDVAL</title>
    <link href="<?= BASE_URL ?>/assets/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/bootstrap-icons/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/estilos.css">
    <style>
        .bloque { padding: 20px !important; margin-bottom: 20px !important; background: #fff; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); border: 1px solid #eaeaea;}
        .bloque h3 { font-size: 1.2rem; margin-bottom: 15px; color: #0f5132; border-bottom: 2px solid #d1e7dd; padding-bottom: 10px;}
        .field-group { margin-bottom: 15px !important; }
        .field-group label { font-size: 0.9rem; font-weight: 600; margin-bottom: 5px; color: #444;}
        .form-control { padding: 10px 12px !important; font-size: 0.95rem !important; border-radius: 6px; border: 1px solid #ced4da;}
        .btn-sistema { background-color: #d1e7dd; color: #0f5132; border: 1px solid #badbcc; border-radius: 8px; font-weight: 600; display: inline-flex; align-items: center; gap: 6px; padding: 8px 20px; transition: all 0.3s; text-decoration: none; cursor: pointer; }
        .btn-sistema:hover { background-color: #badbcc; transform: translateY(-2px); }
        .btn-secondary-custom { background-color: #e2e3e5; color: #333; border: 1px solid #d3d4d5; border-radius: 8px; font-weight: 600; padding: 8px 20px; text-decoration: none; transition: 0.3s;}
        .btn-secondary-custom:hover { background-color: #d3d4d5; }
        .info-solicitud { background: #f8f9fa; padding: 15px; border-left: 4px solid #0f5132; border-radius: 6px; margin-bottom: 20px; }
        .foto-preview { max-width: 100%; max-height: 300px; border-radius: 8px; border: 2px solid #badbcc; margin-top: 10px; object-fit: cover; }
    </style>
</head>
<body>
<?php include INCLUDES_PATH . '/header.php'; ?>
<div class="main-content">
    <div class="form-container" style="max-width: 800px;">
        <h1 style="font-weight: 700; color: #0f5132;"><?= $es_solo_lectura ? 'Ver Solicitud Finalizada' : 'Atender Solicitud' ?> #<?= $id ?></h1>
        
        <div class="info-solicitud">
            <h5 class="mb-2"><strong>Motivo:</strong> <?= htmlspecialchars($registro['motivo']) ?></h5>
            <p class="mb-1 text-muted"><i class="bi bi-geo-alt-fill"></i> Ubicación: <?= htmlspecialchars($registro['comunidad'] ?? '—') ?> (<?= htmlspecialchars($registro['municipio'] ?? '') ?>, <?= htmlspecialchars($registro['parroquia'] ?? '') ?>)</p>
            <p class="mb-0 mt-2"><strong>Estado Actual:</strong> <span class="badge bg-success"><?= $registro['estado'] ?></span></p>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-danger py-3 fw-bold"><i class="bi bi-exclamation-triangle-fill"></i> <?= $error ?></div>
        <?php endif; ?>

        <form action="" method="POST" enctype="multipart/form-data">
            <div class="bloque">
                <h3><?= $es_solo_lectura ? 'Evidencia Cargada' : 'Evidencia y Notas (*)' ?></h3>
                
                <?php if ($es_solo_lectura): ?>
                    <div class="alert alert-success py-2"><i class="bi bi-check-circle-fill"></i> Esta solicitud ya fue finalizada y no se puede modificar.</div>
                <?php endif; ?>

                <div class="field-group">
                    <label>Notas de Revisión / Resolución</label>
                    <textarea name="notas_revision" class="form-control" rows="3" placeholder="Detalles de la atención..." <?= $es_solo_lectura ? 'readonly' : '' ?>><?= htmlspecialchars($registro['notas_revision'] ?? '') ?></textarea>
                </div>

                <div class="field-group">
                    <label>Foto como Evidencia</label>
                    <?php if (!$es_solo_lectura): ?>
                        <input type="file" name="evidencia_foto" class="form-control" accept="image/*" <?= empty($registro['evidencia_foto']) ? 'required' : '' ?>>
                    <?php endif; ?>
                    
                    <?php if (!empty($registro['evidencia_foto'])): ?>
                        <div class="mt-3">
                            <span class="badge bg-success mb-2"><i class="bi bi-check-circle"></i> Foto cargada</span><br>
                            <img src="<?= BASE_URL ?>/<?= $registro['evidencia_foto'] ?>" class="foto-preview">
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="listar.php" class="btn-secondary-custom">Volver a la Lista</a>
                
                <?php if (!$es_solo_lectura): ?>
                    <button type="submit" class="btn-sistema">
                        <i class="bi bi-check-circle-fill"></i> Finalizar y Guardar
                    </button>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>
</body>
</html>