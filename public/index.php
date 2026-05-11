<?php
require_once __DIR__ . '/../config/database.php';

// Autoloader
spl_autoload_register(function($class) {
    $paths = [
        __DIR__ . '/../app/Controllers/',
        __DIR__ . '/../app/Models/',
        __DIR__ . '/../app/Helpers/',
        __DIR__ . '/../app/Core/'
    ];
    
    foreach ($paths as $path) {
        $file = $path . $class . '.php';
        if (file_exists($file)) {
            require_once $file;
            return true;
        }
    }
    return false;
});

// Routing
$requestUri = $_SERVER['REQUEST_URI'];
$path = parse_url($requestUri, PHP_URL_PATH);
$path = ltrim($path, '/');

// Hapus prefix 'public' jika ada
if (strpos($path, 'public/') === 0) {
    $path = substr($path, 7);
}

// Jika path kosong, default ke auth/login
if (empty($path)) {
    $path = 'auth/login';
}

$parts = explode('/', $path);
$controllerName = ucfirst($parts[0]) . 'Controller';
$method = isset($parts[1]) ? $parts[1] : 'index';
$param = isset($parts[2]) ? $parts[2] : null;

// Eksekusi controller
if (class_exists($controllerName)) {
    $controller = new $controllerName();
    if (method_exists($controller, $method)) {
        if ($param !== null) {
            $controller->$method($param);
        } else {
            $controller->$method();
        }
    } else {
        echo "Error: Method '$method' tidak ditemukan di $controllerName";
    }
} else {
    echo "Error: Controller '$controllerName' tidak ditemukan";
}
?>