<?php
class Controller {
    
    protected function view($view, $data = []) {
        extract($data);
        
        // Gunakan path absolut dari root proyek
        // __DIR__ = C:/xampp/htdocs/kasir_app/app/Core
        // dirname(__DIR__, 2) = C:/xampp/htdocs/kasir_app
        $rootPath = dirname(__DIR__, 2);
        $viewPath = $rootPath . '/views/' . $view . '.php';
        
        // Debug: tampilkan path yang dicari (hapus nanti)
        // echo "<!-- Mencari view: " . $viewPath . " -->";
        
        if (file_exists($viewPath)) {
            require_once $viewPath;
        } else {
            echo "<h3>Error: View tidak ditemukan</h3>";
            echo "Mencari file: " . $viewPath . "<br>";
            echo "Root path: " . $rootPath . "<br>";
            echo "Folder views: " . $rootPath . "/views/<br>";
            echo "Silakan buat file view di: " . $viewPath;
        }
    }
    
    protected function redirect($url) {
        $fullUrl = rtrim(BASE_URL, '/') . '/' . ltrim($url, '/');
        header("Location: " . $fullUrl);
        exit();
    }
    
    protected function isLoggedIn() {
        if (!isset($_SESSION['user']) || empty($_SESSION['user'])) {
            $this->redirect('auth/login');
            exit();
        }
    }
}
?>