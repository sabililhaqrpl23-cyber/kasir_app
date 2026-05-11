<?php
class SupplierController extends Controller {
    
    private $supplierModel;
    
    public function __construct() {
        $this->isLoggedIn();
        
        if (!Auth::isAdmin()) {
            $_SESSION['error'] = "Akses ditolak! Hanya admin yang bisa mengelola supplier.";
            $this->redirect('dashboard');
            exit();
        }
        
        $this->supplierModel = new Supplier();
    }
    
    // Method index untuk menampilkan daftar supplier
    public function index() {
        $suppliers = $this->supplierModel->all();
        $this->view('suppliers/index', ['suppliers' => $suppliers]);
    }
    
    // Form tambah supplier
    public function create() {
        $this->view('suppliers/form');
    }
    
    public function store() {
        $data = [
            'supplier_name' => $_POST['supplier_name'] ?? '',
            'phone' => $_POST['phone'] ?? '',
            'email' => $_POST['email'] ?? '',
            'address' => $_POST['address'] ?? ''
        ];
        
        if (empty($data['supplier_name'])) {
            $_SESSION['error'] = "Nama supplier wajib diisi!";
            $this->redirect('supplier/create');
            return;
        }
        
        if ($this->supplierModel->create($data)) {
            $_SESSION['success'] = "Supplier berhasil ditambahkan!";
        } else {
            $_SESSION['error'] = "Gagal menambahkan supplier!";
        }
        
        $this->redirect('supplier');
    }
    
    public function edit($id) {
        $supplier = $this->supplierModel->find($id);
        if (!$supplier) {
            $_SESSION['error'] = "Supplier tidak ditemukan!";
            $this->redirect('supplier');
            return;
        }
        
        $this->view('suppliers/form', ['supplier' => $supplier]);
    }
    
    public function update($id) {
        $data = [
            'supplier_name' => $_POST['supplier_name'] ?? '',
            'phone' => $_POST['phone'] ?? '',
            'email' => $_POST['email'] ?? '',
            'address' => $_POST['address'] ?? ''
        ];
        
        if ($this->supplierModel->update($id, $data)) {
            $_SESSION['success'] = "Supplier berhasil diupdate!";
        } else {
            $_SESSION['error'] = "Gagal mengupdate supplier!";
        }
        
        $this->redirect('supplier');
    }
    
    public function delete($id) {
        if ($this->supplierModel->delete($id)) {
            $_SESSION['success'] = "Supplier berhasil dihapus!";
        } else {
            $_SESSION['error'] = "Gagal menghapus supplier!";
        }
        
        $this->redirect('supplier');
    }
}
?>