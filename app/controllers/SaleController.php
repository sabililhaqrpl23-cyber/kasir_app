<?php
class SaleController extends Controller {
    
    private $productModel;
    private $saleModel;
    private $saleDetailModel;
    
    public function __construct() {
        $this->isLoggedIn();
        $this->productModel = new Product();
        $this->saleModel = new Sale();
        $this->saleDetailModel = new SaleDetail();
    }
    
    // ========== KERANJANG BELANJA ==========
    
    public function cart() {
        $cart = $_SESSION['cart'] ?? [];
        $total = 0;
        foreach ($cart as $item) {
            $total += $item['selling_price'] * $item['qty'];
        }
        
        $this->view('sales/cart', ['cart' => $cart, 'total' => $total]);
    }
    
    public function addToCart() {
        $productId = $_POST['product_id'] ?? 0;
        $qty = $_POST['qty'] ?? 1;
        
        $product = $this->productModel->find($productId);
        
        if (!$product) {
            $_SESSION['error'] = "Produk tidak ditemukan!";
            $this->redirect('sale/cart');
            return;
        }
        
        if ($product['stock'] < $qty) {
            $_SESSION['error'] = "Stok tidak mencukupi! Stok tersedia: " . $product['stock'];
            $this->redirect('sale/cart');
            return;
        }
        
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
        
        if (isset($_SESSION['cart'][$productId])) {
            $newQty = $_SESSION['cart'][$productId]['qty'] + $qty;
            if ($product['stock'] < $newQty) {
                $_SESSION['error'] = "Stok tidak mencukupi! Stok tersedia: " . $product['stock'];
                $this->redirect('sale/cart');
                return;
            }
            $_SESSION['cart'][$productId]['qty'] = $newQty;
        } else {
            $_SESSION['cart'][$productId] = [
                'id' => $product['id'],
                'product_code' => $product['product_code'],
                'product_name' => $product['product_name'],
                'selling_price' => $product['selling_price'],
                'qty' => $qty
            ];
        }
        
        $_SESSION['success'] = "Produk ditambahkan ke keranjang!";
        $this->redirect('sale/cart');
    }
    
    public function updateCart() {
        foreach ($_POST['qty'] ?? [] as $id => $qty) {
            if ($qty <= 0) {
                unset($_SESSION['cart'][$id]);
            } else {
                $_SESSION['cart'][$id]['qty'] = $qty;
            }
        }
        
        $_SESSION['success'] = "Keranjang berhasil diupdate!";
        $this->redirect('sale/cart');
    }
    
    public function removeFromCart($id) {
        unset($_SESSION['cart'][$id]);
        $_SESSION['success'] = "Item dihapus dari keranjang!";
        $this->redirect('sale/cart');
    }
    
    // ========== CHECKOUT & INVOICE ==========
    
    public function checkout() {
        $cart = $_SESSION['cart'] ?? [];
        
        if (empty($cart)) {
            $_SESSION['error'] = "Keranjang kosong!";
            $this->redirect('sale/cart');
            return;
        }
        
        $total = 0;
        foreach ($cart as $item) {
            $product = $this->productModel->find($item['id']);
            if (!$product || $product['stock'] < $item['qty']) {
                $_SESSION['error'] = "Stok produk '{$item['product_name']}' tidak mencukupi!";
                $this->redirect('sale/cart');
                return;
            }
            $total += $item['selling_price'] * $item['qty'];
        }
        
        $invoiceNumber = 'INV-' . date('Ymd') . '-' . rand(1000, 9999);
        $cashierName = $_SESSION['user']['username'];
        $customerName = $_POST['customer_name'] ?? 'Umum';
        $paidAmount = $_POST['paid_amount'] ?? $total;
        $changeAmount = $paidAmount - $total;
        $paymentMethod = $_POST['payment_method'] ?? 'cash';
        
        $saleData = [
            'invoice_number' => $invoiceNumber,
            'cashier_name' => $cashierName,
            'customer_name' => $customerName,
            'total_price' => $total,
            'paid_amount' => $paidAmount,
            'change_amount' => $changeAmount,
            'payment_method' => $paymentMethod
        ];
        
        $saleId = $this->saleModel->create($saleData);
        
        if ($saleId) {
            foreach ($cart as $item) {
                $subtotal = $item['selling_price'] * $item['qty'];
                $detailData = [
                    'sale_id' => $saleId,
                    'product_id' => $item['id'],
                    'qty' => $item['qty'],
                    'price' => $item['selling_price'],
                    'subtotal' => $subtotal
                ];
                $this->saleDetailModel->create($detailData);
                $this->productModel->reduceStock($item['id'], $item['qty']);
            }
            
            unset($_SESSION['cart']);
            $_SESSION['success'] = "Transaksi berhasil! Invoice: $invoiceNumber";
            $this->redirect('sale/invoice/' . $saleId);
        } else {
            $_SESSION['error'] = "Transaksi gagal!";
            $this->redirect('sale/cart');
        }
    }
    
    public function invoice($id) {
        $sale = $this->saleModel->getWithDetails($id);
        
        if (!$sale) {
            $_SESSION['error'] = "Transaksi tidak ditemukan!";
            $this->redirect('dashboard');
            return;
        }
        
        $this->view('sales/invoice', ['sale' => $sale]);
    }
    
    // ========== RIWAYAT TRANSAKSI ==========
    
    public function history() {
        $isAdmin = Auth::isAdmin();
        $db = Database::getInstance()->getConnection();
        
        if ($isAdmin) {
            // Admin melihat semua transaksi
            $result = $db->query("
                SELECT * FROM sales 
                ORDER BY id DESC 
                LIMIT 50
            ");
        } else {
            // Kasir hanya melihat transaksinya sendiri
            $username = $_SESSION['user']['username'];
            $result = $db->query("
                SELECT * FROM sales 
                WHERE cashier_name = '$username' 
                ORDER BY id DESC 
                LIMIT 50
            ");
        }
        
        $sales = $result->fetch_all(MYSQLI_ASSOC);
        $this->view('sales/history', ['sales' => $sales]);
    }
}
?>