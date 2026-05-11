<?php
class SettingController extends Controller {
    
    private $settingModel;
    
    public function __construct() {
        $this->isLoggedIn();
        
        // Hanya admin yang bisa mengatur pengaturan
        if (!Auth::isAdmin()) {
            $_SESSION['error'] = "Akses ditolak! Hanya admin yang bisa mengatur pengaturan.";
            $this->redirect('dashboard');
            exit();
        }
        
        $this->settingModel = new Setting();
    }
    
    public function index() {
        $settings = $this->settingModel->getAll();
        $this->view('settings/index', ['settings' => $settings]);
    }
    
    public function update() {
        $storeName = $_POST['store_name'] ?? '';
        $storeAddress = $_POST['store_address'] ?? '';
        $storePhone = $_POST['store_phone'] ?? '';
        $storeEmail = $_POST['store_email'] ?? '';
        
        $this->settingModel->set('store_name', $storeName);
        $this->settingModel->set('store_address', $storeAddress);
        $this->settingModel->set('store_phone', $storePhone);
        $this->settingModel->set('store_email', $storeEmail);
        
        $_SESSION['success'] = "Pengaturan toko berhasil diupdate!";
        $this->redirect('setting');
    }
}
?>