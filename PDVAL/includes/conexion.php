<?php

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$host = 'localhost';
$user = 'root'; // En producción cambiar a 'pdval_user'
$password = ''; // En producción poner contraseña
$database = 'pdval_db';

try {
    $conn = new mysqli($host, $user, $password, $database);
    $conn->set_charset("utf8mb4");
} catch (mysqli_sql_exception $e) {
    // Log del error (no mostrar al usuario)
    error_log("Error de BD: " . $e->getMessage());
    die("Error interno del sistema. Por favor, contacte al administrador.");
}
?>