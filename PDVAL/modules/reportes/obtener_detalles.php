<?php
// Forzamos a que el navegador sepa que esto es un JSON
header('Content-Type: application/json; charset=utf-8');

// Ocultamos errores visuales de PHP para que no rompan el JSON
ini_set('display_errors', 0);
error_reporting(E_ALL);

// Capturamos cualquier error fatal de PHP
register_shutdown_function(function() {
    $error = error_get_last();
    if ($error !== NULL && in_array($error['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR])) {
        echo json_encode(['error' => 'Error Fatal de PHP: ' . $error['message'] . ' en la línea ' . $error['line']]);
        exit;
    }
});

// 1. INCLUIMOS LOS ARCHIVOS NECESARIOS PARA QUE $conn EXISTA
require_once __DIR__ . '/../../config.php';

// Si config.php no crea $conn, intentamos incluir el archivo de conexión o protegido
if (!isset($conn)) {
    if (file_exists(INCLUDES_PATH . '/conexion.php')) {
        require_once INCLUDES_PATH . '/conexion.php';
    } elseif (file_exists(INCLUDES_PATH . '/protegido.php')) {
        // Protegido a veces inicializa la sesión y la conexión
        require_once INCLUDES_PATH . '/protegido.php';
    }
}

$datos = [];
$mes = $_GET['mes'] ?? '';
$destino = $_GET['destino'] ?? '';

// Si aún así $conn no existe, lanzamos el error
if (!isset($conn)) {
    echo json_encode(['error' => 'La variable de conexión $conn no está definida. Revisa tu archivo config.php o conexion.php.']);
    exit;
}

if ($mes && $destino) {
    try {
        switch ($destino) {
            case 'Casas':
                $sql = "SELECT c.nombre_casa AS nombre, (e.ton_proteina + e.ton_carbohidratos + e.ton_granos + e.ton_hipercalorico) AS ton FROM entregas_casas e INNER JOIN casas c ON e.casa_id = c.id WHERE e.estado = 'Finalizado' AND DATE_FORMAT(e.fecha_entrega, '%Y-%m') = ?";
                break;
            case 'CNAE':
                $sql = "SELECT i.nombre AS nombre, (e.ton_proteina + e.ton_carbohidratos + e.ton_granos + e.ton_hipercalorico) AS ton FROM despacho_alimentos e INNER JOIN instituciones i ON e.institucion_id = i.id WHERE e.estado = 'Finalizado' AND DATE_FORMAT(e.fecha_entrega, '%Y-%m') = ?";
                break;
            case 'Comunidades':
                $sql = "SELECT c.nombre AS nombre, (e.ton_proteina + e.ton_carbohidratos + e.ton_granos + e.ton_hipercalorico) AS ton FROM entregas_comunidades e INNER JOIN comunidades c ON e.comunidad_id = c.id WHERE e.estado = 'Finalizado' AND DATE_FORMAT(e.fecha_entrega, '%Y-%m') = ?";
                break;
            case 'Comunas':
                $sql = "SELECT c.nombre AS nombre, (e.ton_proteina + e.ton_carbohidratos + e.ton_granos + e.ton_hipercalorico) AS ton FROM entregas_comunas e INNER JOIN comunas c ON e.comuna_id = c.id WHERE e.estado = 'Finalizado' AND DATE_FORMAT(e.fecha_entrega, '%Y-%m') = ?";
                break;
            case 'Misiones':
                $sql = "SELECT m.nombre AS nombre, (e.ton_proteina + e.ton_carbohidratos + e.ton_granos + e.ton_hipercalorico) AS ton FROM entregas_misiones e INNER JOIN bases_misiones m ON e.mision_id = m.id WHERE e.estado = 'Finalizado' AND DATE_FORMAT(e.fecha_entrega, '%Y-%m') = ?";
                break;
            default:
                echo json_encode(['error' => 'Destino no reconocido: ' . $destino]);
                exit;
        }

        if (isset($sql)) {
            $stmt = $conn->prepare($sql);
            if (!$stmt) {
                throw new Exception("La consulta falló. Detalle de MySQL: " . $conn->error);
            }

            $stmt->bind_param("s", $mes);
            $stmt->execute();
            $result = $stmt->get_result();

            while ($row = $result->fetch_assoc()) {
                $datos[] = [
                    'nombre' => htmlspecialchars($row['nombre']),
                    'ton' => number_format($row['ton'], 2, ',', '.')
                ];
            }
            $stmt->close();
        }
    } catch (Throwable $e) {
        echo json_encode(['error' => 'Error en Base de Datos: ' . $e->getMessage()]);
        exit;
    }
}

echo json_encode($datos);
exit;