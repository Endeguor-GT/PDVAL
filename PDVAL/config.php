<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$doc_root = str_replace('\\', '/', $_SERVER['DOCUMENT_ROOT']);
$script_file = str_replace('\\', '/', $_SERVER['SCRIPT_FILENAME']);
$relative = str_replace($doc_root, '', $script_file);
$parts = explode('/', trim($relative, '/'));
$base_folder = '/' . $parts[0];

define('BASE_URL', $base_folder);
define('BASE_PATH', __DIR__);
define('INCLUDES_PATH', BASE_PATH . '/includes');
define('ASSETS_PATH', BASE_PATH . '/assets');

// Clave secreta para firmas digitales (Cámbiala por una propia de 32+ caracteres)
define('CLAVE_SECRETA', 'SIRCIP-PDVAL-SECRET-KEY-2026-XYZ-9988');
?>