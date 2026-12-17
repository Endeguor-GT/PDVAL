<?php
require_once __DIR__ . '/../config.php';
require_once INCLUDES_PATH . '/conexion.php';

$id = intval($_GET['id'] ?? 0);
$tabla = $_GET['tabla'] ?? 'entregas_casas'; // Por defecto casas

$stmt = $conn->prepare("SELECT a.*, u.nombre AS usuario_nombre, u.apellido AS usuario_apellido 
        FROM auditoria_transiciones a
        INNER JOIN usuarios u ON a.usuario_id = u.id
        WHERE a.registro_id = ? AND a.tabla_afectada = ?
        ORDER BY a.fecha_hora DESC");
$stmt->bind_param("is", $id, $tabla);
$stmt->execute();
$result = $stmt->get_result();

if ($result && $result->num_rows > 0) {
    echo '<table class="table table-sm table-bordered m-0">';
    echo '<thead class="table-light"><tr><th>Fecha y Hora</th><th>Usuario</th><th>Cambio de Estado</th></tr></thead>';
    echo '<tbody>';
    while ($row = $result->fetch_assoc()) {
        echo '<tr>';
        echo '<td>' . date('d-m-Y h:i A', strtotime($row['fecha_hora'])) . '</td>';
        echo '<td>' . htmlspecialchars($row['usuario_nombre'] . ' ' . $row['usuario_apellido']) . '</td>';
        echo '<td>';
        if ($row['estado_anterior']) {
            echo '<span class="badge bg-secondary">' . $row['estado_anterior'] . '</span> ';
        } else {
            echo '<span class="badge bg-dark">Nuevo Registro</span> ';
        }
        echo '<i class="bi bi-arrow-right"></i> <span class="badge bg-success">' . $row['estado_nuevo'] . '</span>';
        echo '</td>';
        echo '</tr>';
    }
    echo '</tbody></table>';
} else {
    echo '<div class="text-center text-muted py-4"><i class="bi bi-info-circle" style="font-size: 2rem;"></i><p>No hay historial registrado aún.</p></div>';
}
$stmt->close();
?>