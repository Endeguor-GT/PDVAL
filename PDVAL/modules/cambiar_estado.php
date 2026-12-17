<?php
require_once __DIR__ . '/../config.php';
require_once INCLUDES_PATH . '/protegido.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validar_csrf($_POST['csrf_token'] ?? '');

    $tabla = $_POST['tabla'] ?? '';
    $registro_id = intval($_POST['registro_id'] ?? 0);
    $nuevo_estado = $_POST['nuevo_estado'] ?? '';
    $usuario_id = $_SESSION['usuario_id'];

    // 1. DEFINICIÓN DE FLUJOS POR TABLA
    $flujos = [
        'entregas_casas' => ['Creado' => 'En revision', 'En revision' => 'Aprobado', 'Aprobado' => 'Procesando', 'Procesando' => 'Finalizado'],
        'despacho_alimentos' => ['Creado' => 'En revision', 'En revision' => 'Aprobado', 'Aprobado' => 'Procesando', 'Procesando' => 'Finalizado'],
        'entregas_comunidades' => ['Creado' => 'En revision', 'En revision' => 'Aprobado', 'Aprobado' => 'Procesando', 'Procesando' => 'Finalizado'],
        'entregas_comunas' => ['Creado' => 'En revision', 'En revision' => 'Aprobado', 'Aprobado' => 'Procesando', 'Procesando' => 'Finalizado'],
        'entregas_misiones' => ['Creado' => 'En revision', 'En revision' => 'Aprobado', 'Aprobado' => 'Procesando', 'Procesando' => 'Finalizado'],
        'red_1x10' => ['Pendiente' => 'En Proceso', 'En Proceso' => 'Votado', 'Votado' => 'Aprobado'],
        'solicitudes' => ['Recibida' => 'En Proceso', 'En Proceso' => 'Resuelta', 'Resuelta' => 'Cerrada']
    ];

    if (array_key_exists($tabla, $flujos) && $registro_id > 0) {
        $flujo_actual = $flujos[$tabla];

        $stmt = $conn->prepare("SELECT estado FROM $tabla WHERE id = ?");
        $stmt->bind_param("i", $registro_id);
        $stmt->execute();
        $res = $stmt->get_result()->fetch_assoc();
        
        if ($res) {
            $estado_actual = $res['estado'];

            if (isset($flujo_actual[$estado_actual]) && $flujo_actual[$estado_actual] === $nuevo_estado) {
                $conn->begin_transaction();
                try {
                    // UPDATE Condicional (Evita que dos usuarios cambien el estado al mismo tiempo)
                    $stmt_upd = $conn->prepare("UPDATE $tabla SET estado = ? WHERE id = ? AND estado = ?");
                    $stmt_upd->bind_param("sis", $nuevo_estado, $registro_id, $estado_actual);
                    $stmt_upd->execute();

                    if ($stmt_upd->affected_rows > 0) {
                        $stmt_aud = $conn->prepare("INSERT INTO auditoria_transiciones (tabla_afectada, registro_id, usuario_id, estado_anterior, estado_nuevo) VALUES (?, ?, ?, ?, ?)");
                        $stmt_aud->bind_param("siiss", $tabla, $registro_id, $usuario_id, $estado_actual, $nuevo_estado);
                        $stmt_aud->execute();
                        $conn->commit();
                    } else {
                        throw new Exception("El registro ya fue modificado por otro usuario.");
                    }
                } catch (Exception $e) {
                    $conn->rollback();
                }
            }
        }
    }
    header("Location: " . $_SERVER['HTTP_REFERER']);
    exit();
}
?>