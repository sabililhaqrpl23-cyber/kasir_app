<?php
class ReportController extends Controller {
    
    public function __construct() {
        $this->isLoggedIn();
        
        // Hanya ADMIN yang bisa akses laporan
        if (!Auth::isAdmin()) {
            $_SESSION['error'] = "Akses ditolak! Hanya admin yang bisa melihat laporan.";
            $this->redirect('dashboard');
            exit();
        }
    }
    
    public function index() {
        $db = Database::getInstance()->getConnection();
        
        // Daily sales (7 hari terakhir)
        $dailySales = $db->query("
            SELECT DATE(sale_date) as date, 
                   COUNT(*) as total_transactions, 
                   COALESCE(SUM(total_price), 0) as total_income
            FROM sales 
            WHERE DATE(sale_date) >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
            GROUP BY DATE(sale_date)
            ORDER BY date DESC
        ")->fetch_all(MYSQLI_ASSOC);
        
        // Top products
        $topProducts = $db->query("
            SELECT p.product_name, 
                   COALESCE(SUM(sd.qty), 0) as total_sold, 
                   COALESCE(SUM(sd.subtotal), 0) as total_revenue
            FROM products p
            LEFT JOIN sale_details sd ON p.id = sd.product_id
            GROUP BY p.id
            ORDER BY total_sold DESC
            LIMIT 10
        ")->fetch_all(MYSQLI_ASSOC);
        
        // Monthly summary
        $monthlySummary = $db->query("
            SELECT DATE_FORMAT(sale_date, '%Y-%m') as month,
                   COUNT(*) as total_transactions,
                   COALESCE(SUM(total_price), 0) as total_income
            FROM sales 
            GROUP BY DATE_FORMAT(sale_date, '%Y-%m')
            ORDER BY month DESC
            LIMIT 6
        ")->fetch_all(MYSQLI_ASSOC);
        
        $this->view('reports/index', [
            'dailySales' => $dailySales,
            'topProducts' => $topProducts,
            'monthlySummary' => $monthlySummary
        ]);
    }
}
?>