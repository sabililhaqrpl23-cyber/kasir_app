<?php
class Model {
    protected $db;
    protected $table;
    
    public function __construct($table) {
        $this->db = Database::getInstance()->getConnection();
        $this->table = $table;
    }
    
    public function all() {
        $result = $this->db->query("SELECT * FROM {$this->table} ORDER BY id DESC");
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    public function find($id) {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }
    
    public function create($data) {
        $fields = implode(", ", array_keys($data));
        $placeholders = implode(", ", array_fill(0, count($data), "?"));
        $stmt = $this->db->prepare("INSERT INTO {$this->table} ($fields) VALUES ($placeholders)");
        
        $types = str_repeat("s", count($data));
        $values = array_values($data);
        $stmt->bind_param($types, ...$values);
        
        return $stmt->execute() ? $this->db->insert_id : false;
    }
    
    public function update($id, $data) {
        $sets = [];
        foreach (array_keys($data) as $field) {
            $sets[] = "$field = ?";
        }
        $setString = implode(", ", $sets);
        $stmt = $this->db->prepare("UPDATE {$this->table} SET $setString WHERE id = ?");
        
        $types = str_repeat("s", count($data)) . "i";
        $values = array_merge(array_values($data), [$id]);
        $stmt->bind_param($types, ...$values);
        
        return $stmt->execute();
    }
    
    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
?>