<?php
class CategoryController extends Controller {
    
    private $categoryModel;
    
    public function __construct() {
        $this->isLoggedIn();
        
        // Hanya ADMIN yang bisa akses category controller
        if (!Auth::isAdmin()) {
            $_SESSION['error'] = "Akses ditolak! Hanya admin yang bisa mengelola kategori.";
            $this->redirect('dashboard');
            exit();
        }
        
        $this->categoryModel = new Category();
    }
    
    // Menampilkan daftar kategori (method index)
    public function index() {
        $categories = $this->categoryModel->all();
        $this->view('categories/index', ['categories' => $categories]);
    }
    
    // Form tambah kategori
    public function create() {
        $this->view('categories/form');
    }
    
    // Proses simpan kategori
    public function store() {
        $data = [
            'category_name' => $_POST['category_name'] ?? '',
            'description' => $_POST['description'] ?? ''
        ];
        
        if (empty($data['category_name'])) {
            $_SESSION['error'] = "Nama kategori wajib diisi!";
            $this->redirect('category/create');
            return;
        }
        
        if ($this->categoryModel->create($data)) {
            $_SESSION['success'] = "Kategori berhasil ditambahkan!";
        } else {
            $_SESSION['error'] = "Gagal menambahkan kategori!";
        }
        
        $this->redirect('category');
    }
    
    // Form edit kategori
    public function edit($id) {
        $category = $this->categoryModel->find($id);
        if (!$category) {
            $_SESSION['error'] = "Kategori tidak ditemukan!";
            $this->redirect('category');
            return;
        }
        
        $this->view('categories/form', ['category' => $category]);
    }
    
    // Proses update kategori
    public function update($id) {
        $data = [
            'category_name' => $_POST['category_name'] ?? '',
            'description' => $_POST['description'] ?? ''
        ];
        
        if ($this->categoryModel->update($id, $data)) {
            $_SESSION['success'] = "Kategori berhasil diupdate!";
        } else {
            $_SESSION['error'] = "Gagal mengupdate kategori!";
        }
        
        $this->redirect('category');
    }
    
    // Hapus kategori
    public function delete($id) {
        if ($this->categoryModel->delete($id)) {
            $_SESSION['success'] = "Kategori berhasil dihapus!";
        } else {
            $_SESSION['error'] = "Gagal menghapus kategori!";
        }
        
        $this->redirect('category');
    }
}
?>