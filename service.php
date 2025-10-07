<?php
class Service {
    private $conn;
    private $table_name = "services";

    public $id;
    public $service_name;
    public $description;
    public $is_active;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAllActive() {
        $query = "SELECT * FROM " . $this->table_name . " WHERE is_active = 1 ORDER BY service_name";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }
}
?>
