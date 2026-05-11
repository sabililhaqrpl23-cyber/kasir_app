<?php
class Product extends Model {
    public function __construct() {
        parent::__construct('products');
    }
    
    public function getAllWithRelation() {
        $result = $this->db->query("
            SELECT p.*, 
                   c.category_name, 
                   s.supplier_name 
            FROM products p
            LEFT JOIN categories c ON p.category_id = c.id
            LEFT JOIN suppliers s ON p.supplier_id = s.id
            ORDER BY p.id DESC
        ");
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    public function getByIdWithRelation($id) {
        $stmt = $this->db->prepare("
            SELECT p.*, 
                   c.category_name, 
                   s.supplier_name 
            FROM products p
            LEFT JOIN categories c ON p.category_id = c.id
            LEFT JOIN suppliers s ON p.supplier_id = s.id
            WHERE p.id = ?
        ");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }
    
    public function reduceStock($id, $qty) {
        $stmt = $this->db->prepare("UPDATE products SET stock = stock - ? WHERE id = ? AND stock >= ?");
        $stmt->bind_param("iii", $qty, $id, $qty);
        return $stmt->execute() && $stmt->affected_rows > 0;
    }
    
    public function updateStock($id, $qty) {
        $stmt = $this->db->prepare("UPDATE products SET stock = ? WHERE id = ?");
        $stmt->bind_param("ii", $qty, $id);
        return $stmt->execute();
    }
}
?>