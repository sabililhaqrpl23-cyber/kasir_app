<?php
class SaleDetail extends Model {
    public function __construct() {
        parent::__construct('sale_details');
    }
    
    public function getBySaleId($sale_id) {
        $stmt = $this->db->prepare("
            SELECT sd.*, p.product_name, p.product_code
            FROM sale_details sd
            JOIN products p ON sd.product_id = p.id
            WHERE sd.sale_id = ?
        ");
        $stmt->bind_param("i", $sale_id);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
}
?>