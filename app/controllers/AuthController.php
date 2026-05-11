<?php
class AuthController extends Controller {
    
    private $adminModel;
    private $userModel;
    
    public function __construct() {
        $this->adminModel = new Admin();
        $this->userModel = new User();
    }
    
    public function login() {
        if (Auth::check()) {
            $this->redirect('dashboard');
            return;
        }
        $this->view('auth/login');
    }
    
    public function authenticate() {
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        
        if (empty($email) || empty($password)) {
            $_SESSION['error'] = "Email dan password wajib diisi!";
            $this->redirect('auth/login');
            return;
        }
        
        // Cek login sebagai admin
        $admin = $this->adminModel->findByEmail($email);
        if ($admin && password_verify($password, $admin['password'])) {
            Auth::login($admin, 'admin');
            $_SESSION['success'] = "Selamat datang, Admin!";
            $this->redirect('dashboard');
            return;
        }
        
        // Cek login sebagai user
        $user = $this->userModel->findByEmail($email);
        if ($user && password_verify($password, $user['password'])) {
            if ($user['status'] != 'active') {
                $_SESSION['error'] = "Akun Anda tidak aktif!";
                $this->redirect('auth/login');
                return;
            }
            Auth::login($user, 'user');
            $_SESSION['success'] = "Selamat datang, " . $user['username'] . "!";
            $this->redirect('dashboard');
            return;
        }
        
        $_SESSION['error'] = "Email atau password salah!";
        $this->redirect('auth/login');
    }
    
    public function register() {
        if (Auth::check()) {
            $this->redirect('dashboard');
            return;
        }
        $this->view('auth/register');
    }
    
    public function store() {
        $username = $_POST['username'] ?? '';
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';
        
        // Validasi
        if (empty($username) || empty($email) || empty($password)) {
            $_SESSION['error'] = "Semua field wajib diisi!";
            $this->redirect('auth/register');
            return;
        }
        
        if ($password !== $confirm_password) {
            $_SESSION['error'] = "Password dan konfirmasi password tidak sama!";
            $this->redirect('auth/register');
            return;
        }
        
        if (strlen($password) < 4) {
            $_SESSION['error'] = "Password minimal 4 karakter!";
            $this->redirect('auth/register');
            return;
        }
        
        // Cek email sudah ada
        $existingUser = $this->userModel->findByEmail($email);
        if ($existingUser) {
            $_SESSION['error'] = "Email sudah terdaftar!";
            $this->redirect('auth/register');
            return;
        }
        
        $existingUser = $this->userModel->findByUsername($username);
        if ($existingUser) {
            $_SESSION['error'] = "Username sudah terdaftar!";
            $this->redirect('auth/register');
            return;
        }
        
        // Simpan user
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $userData = [
            'username' => $username,
            'email' => $email,
            'password' => $hashedPassword,
            'status' => 'active'
        ];
        
        if ($this->userModel->create($userData)) {
            $_SESSION['success'] = "Registrasi berhasil! Silakan login.";
            $this->redirect('auth/login');
        } else {
            $_SESSION['error'] = "Registrasi gagal! Silakan coba lagi.";
            $this->redirect('auth/register');
        }
    }
    
    public function logout() {
        Auth::logout();
        $_SESSION['success'] = "Anda telah logout.";
        $this->redirect('auth/login');
    }
}
?>