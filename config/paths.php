<?php
// Detectar la ruta base automáticamente
$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
$host = $_SERVER['HTTP_HOST'];
$script_path = dirname($_SERVER['SCRIPT_NAME']);

// Configurar BASE_URL
define('BASE_URL', $protocol . '://' . $host . $script_path);
define('SITE_ROOT', realpath(dirname(__FILE__) . '/../'));

// Función para URLs absolutas
function absolute_url($path = '') {
    return BASE_URL . '/' . ltrim($path, '/');
}

// Función para rutas de archivos
function file_path($type, $name) {
    $paths = [
        'controller' => SITE_ROOT . '/config/controllers/' . $name . '.php',
        'view' => SITE_ROOT . '/fronted_html/' . $name . '.php',
        'css' => absolute_url('css/' . $name . '.css'),
        'js' => absolute_url('js/' . $name . '.js')
    ];
    return $paths[$type] ?? '';
}
?>