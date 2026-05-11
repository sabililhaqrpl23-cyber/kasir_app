<?php
class Sale extends Model {
    public function __construct() {
        parent::__construct('sales');
    }
    
    public function getAllWithDetails() {
        $result = $this->db->query("
            SELECT s.*, 
                   COUNT(sd.id) as total_items 
            FROM sales s
            LEFT JOIN sale_details sd ON s.id = sd.sale_id
            GROUP BY s.id
            ORDER BY s.id DESC
        ");
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    public function getWithDetails($id) {
        $stmt = $this->db->prepare("
            SELECT s.* 
            FROM sales s 
            WHERE s.id = ?
        ");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $sale = $stmt->get_result()->fetch_assoc();
        
        if ($sale) {
            $stmt = $this->db->prepare("
                SELECT sd.*, p.product_name, p.product_code
                FROM sale_details sd
                JOIN products p ON sd.product_id = p.id
                WHERE sd.sale_id = ?
            ");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $sale['items'] = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        }
        
        return $sale;
    }
    
    public function getTodaySales() {
        $result = $this->db->query("
            SELECT COUNT(*) as total_transactions, 
                   COALESCE(SUM(total_price), 0) as total_income
            FROM sales 
            WHERE DATE(sale_date) = CURDATE()
        ");
        return $result->fetch_assoc();
    }
    
    public function getMonthlySales() {
        $result = $this->db->query("
            SELECT COUNT(*) as total_transactions, 
                   COALESCE(SUM(total_price), 0) as total_income
            FROM sales 
            WHERE MONTH(sale_date) = MONTH(CURDATE()) 
            AND YEAR(sale_date) = YEAR(CURDATE())
        ");
        return $result->fetch_assoc();
    }
}
?>