<?php
require_once __DIR__ . '/../../config.php';
redirect('modules/votante/listar.php');
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nuevo Votante - PDVAL</title>
    <link href="<?= BASE_URL ?>/assets/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/bootstrap-icons/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/estilos.css">
    <link rel="icon" href="<?= BASE_URL ?>/assets/img/icono.png">
</head>
<body>
<?php include INCLUDES_PATH . '/header.php'; ?>
<div class="main-content">
    <div class="form-container">
        <form action="" method="POST">
            <h1>Nuevo Votante</h1>
            <div class="bloques-container">
                <div class="bloque">
                    <h3>Datos Personales</h3>
                    <div class="field-group">
                        <label>Nombre</label>
                        <input type="text" name="nombre" placeholder="Nombre" required>
                    </div>
                    <div class="field-group">
                        <label>Apellido</label>
                        <input type="text" name="apellido" placeholder="Apellido" required>
                    </div>
                    <div class="field-group">
                        <label>Cédula de Identidad</label>
                        <input type="text" name="cedula" placeholder="V-12345678" required>
                    </div>
                    <div class="field-group">
                        <label>Fecha de Nacimiento</label>
                        <input type="date" name="fecha_nacimiento" required>
                    </div>
                    <div class="field-group">
                        <label>Edad (mínimo 18 años)</label>
                        <input type="number" name="edad" min="18" placeholder="18" required>
                    </div>
                </div>
                <div class="bloque">
                    <h3>Contacto y Ubicación</h3>
                    <div class="field-group">
                        <label>Número de Teléfono</label>
                        <input type="tel" name="telefono" placeholder="0412-3456789" required>
                    </div>
                    <div class="field-group">
                        <label>Dirección</label>
                        <input type="text" name="direccion" placeholder="Calle, casa, urbanización" required>
                    </div>
                    <div class="field-group">
                        <label>Cargo</label>
                        <input type="text" name="cargo" placeholder="Ej: Secretario" required>
                    </div>
                    <div class="field-group">
                        <label>Sexo</label>
                        <select name="sexo" required>
                            <option value="" selected disabled>Seleccione una opción</option>
                            <option value="Masculino">Masculino</option>
                            <option value="Femenino">Femenino</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="button-group">
                <button type="submit" class="btn-guardar"><i class="bi bi-floppy"></i> Guardar</button>
            </div>
            <?php if (isset($error)): ?>
                <div class="alert alert-danger mt-3"><?= $error ?></div>
            <?php endif; ?>
        </form>
    </div>
</div>
</body>
</html>