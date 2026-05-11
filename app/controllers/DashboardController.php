<?php
class DashboardController extends Controller {
    
    public function __construct() {
        $this->isLoggedIn();
    }
    
    public function index() {
        $db = Database::getInstance()->getConnection();
        
        // Total produk
        $result = $db->query("SELECT COUNT(*) as total FROM products");
        $productCount = $result->fetch_assoc()['total'];
        
        // Total user
        $result = $db->query("SELECT COUNT(*) as total FROM users");
        $userCount = $result->fetch_assoc()['total'];
        
        // Transaksi hari ini
        $result = $db->query("
            SELECT COALESCE(COUNT(*), 0) as count, 
                   COALESCE(SUM(total_price), 0) as total 
            FROM sales 
            WHERE DATE(sale_date) = CURDATE()
        ");
        $todaySales = $result->fetch_assoc();
        
        // Transaksi bulan ini
        $result = $db->query("
            SELECT COALESCE(COUNT(*), 0) as count, 
                   COALESCE(SUM(total_price), 0) as total 
            FROM sales 
            WHERE MONTH(sale_date) = MONTH(CURDATE()) 
            AND YEAR(sale_date) = YEAR(CURDATE())
        ");
        $monthlySales = $result->fetch_assoc();
        
        // Recent sales
        $recentSales = $db->query("
            SELECT * FROM sales 
            ORDER BY id DESC 
            LIMIT 10
        ")->fetch_all(MYSQLI_ASSOC);
        
        $this->view('dashboard/index', [
            'productCount' => $productCount,
            'userCount' => $userCount,
            'todaySales' => $todaySales,
            'monthlySales' => $monthlySales,
            'recentSales' => $recentSales
        ]);
    }
}
?>