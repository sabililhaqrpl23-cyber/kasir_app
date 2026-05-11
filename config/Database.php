<?php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'kasir_app');

// BASE_URL harus sesuai dengan folder proyek
define('BASE_URL', 'http://localhost:8000/');

define('APP_NAME', 'Aplikasi Kasir');

date_default_timezone_set('Asia/Jakarta');

error_reporting(E_ALL);
ini_set('display_errors', 1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>