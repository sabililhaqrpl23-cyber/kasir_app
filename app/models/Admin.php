<?php
class Admin extends Model {
    public function __construct() {
        parent::__construct('admin');
    }
    
    public function findByEmail($email) {
        $stmt = $this->db->prepare("SELECT * FROM admin WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }
    
    public function findByUsername($username) {
        $stmt = $this->db->prepare("SELECT * FROM admin WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }
}
?>