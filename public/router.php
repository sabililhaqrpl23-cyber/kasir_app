<?php
// router.php
$path = parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH);

// Jika request ke file statis di folder public, serve langsung
$publicPath = __DIR__ . '/public' . $path;
if (file_exists($publicPath) && !is_dir($publicPath)) {
    return false;
}

// Arahkan ke index.php
require_once __DIR__ . '/public/index.php';
?>