<?php
class ProductController extends Controller {
    
    private $productModel;
    private $categoryModel;
    private $supplierModel;
    
    public function __construct() {
        $this->isLoggedIn();
        
        // Hanya ADMIN yang bisa akses product controller
        if (!Auth::isAdmin()) {
            $_SESSION['error'] = "Akses ditolak! Hanya admin yang bisa mengelola produk.";
            $this->redirect('dashboard');
            exit();
        }
        
        $this->productModel = new Product();
        $this->categoryModel = new Category();
        $this->supplierModel = new Supplier();
    }
    
    public function index() {
        $products = $this->productModel->getAllWithRelation();
        $this->view('products/index', ['products' => $products]);
    }
    
    public function create() {
        $categories = $this->categoryModel->all();
        $suppliers = $this->supplierModel->all();
        $this->view('products/create', [
            'categories' => $categories,
            'suppliers' => $suppliers
        ]);
    }
    
    public function store() {
        $productCode = $_POST['product_code'] ?? '';
        $productName = $_POST['product_name'] ?? '';
        $categoryId = $_POST['category_id'] ?? 0;
        $supplierId = $_POST['supplier_id'] ?? null;
        $purchasePrice = $_POST['purchase_price'] ?? 0;
        $sellingPrice = $_POST['selling_price'] ?? 0;
        $stock = $_POST['stock'] ?? 0;
        $unit = $_POST['unit'] ?? 'pcs';
        $description = $_POST['description'] ?? '';
        
        if (empty($productCode)) {
            $productCode = 'PRD' . date('Ymd') . rand(100, 999);
        }
        
        $data = [
            'product_code' => $productCode,
            'product_name' => $productName,
            'category_id' => $categoryId,
            'supplier_id' => $supplierId ?: null,
            'purchase_price' => $purchasePrice,
            'selling_price' => $sellingPrice,
            'stock' => $stock,
            'unit' => $unit,
            'description' => $description
        ];
        
        if ($this->productModel->create($data)) {
            $_SESSION['success'] = "Produk berhasil ditambahkan!";
        } else {
            $_SESSION['error'] = "Gagal menambahkan produk!";
        }
        
        $this->redirect('product');
    }
    
    public function edit($id) {
        $product = $this->productModel->getByIdWithRelation($id);
        if (!$product) {
            $_SESSION['error'] = "Produk tidak ditemukan!";
            $this->redirect('product');
            return;
        }
        
        $categories = $this->categoryModel->all();
        $suppliers = $this->supplierModel->all();
        
        $this->view('products/edit', [
            'product' => $product,
            'categories' => $categories,
            'suppliers' => $suppliers
        ]);
    }
    
    public function update($id) {
        $data = [
            'product_name' => $_POST['product_name'] ?? '',
            'category_id' => $_POST['category_id'] ?? 0,
            'supplier_id' => $_POST['supplier_id'] ?? null,
            'purchase_price' => $_POST['purchase_price'] ?? 0,
            'selling_price' => $_POST['selling_price'] ?? 0,
            'stock' => $_POST['stock'] ?? 0,
            'unit' => $_POST['unit'] ?? 'pcs',
            'description' => $_POST['description'] ?? ''
        ];
        
        if ($this->productModel->update($id, $data)) {
            $_SESSION['success'] = "Produk berhasil diupdate!";
        } else {
            $_SESSION['error'] = "Gagal mengupdate produk!";
        }
        
        $this->redirect('product');
    }
    
    public function delete($id) {
        if ($this->productModel->delete($id)) {
            $_SESSION['success'] = "Produk berhasil dihapus!";
        } else {
            $_SESSION['error'] = "Gagal menghapus produk!";
        }
        
        $this->redirect('product');
    }
}
?>