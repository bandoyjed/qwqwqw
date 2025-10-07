<?php
class QueueTicket {
    private $conn;
    private $table_name = "queue_tickets";

    public $id;
    public $ticket_number;
    public $service_id;
    public $status;
    public $student_name;
    public $student_id;
    public $phone_number;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function generateTicketNumber($service_id) {
        // Get service prefix
        $query = "SELECT service_name FROM services WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $service_id);
        $stmt->execute();
        $service = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($service) {
            $prefix = strtoupper(substr($service['service_name'], 0, 3));
            $date = date('Ymd');
            
            // Get count of tickets for today for this service
            $query = "SELECT COUNT(*) as count FROM " . $this->table_name . " 
                      WHERE service_id = ? AND DATE(created_at) = CURDATE()";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(1, $service_id);
            $stmt->execute();
            $count = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
            
            $this->ticket_number = $prefix . $date . str_pad(($count + 1), 3, '0', STR_PAD_LEFT);
            return $this->ticket_number;
        }
        return false;
    }

    public function create() {
        if (!$this->ticket_number) {
            $this->generateTicketNumber($this->service_id);
        }
        
        $query = "INSERT INTO " . $this->table_name . " 
                  (ticket_number, service_id, student_name, student_id, phone_number) 
                  VALUES (?, ?, ?, ?, ?)";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->ticket_number);
        $stmt->bindParam(2, $this->service_id);
        $stmt->bindParam(3, $this->student_name);
        $stmt->bindParam(4, $this->student_id);
        $stmt->bindParam(5, $this->phone_number);
        
        return $stmt->execute();
    }

    public function getCurrentPosition($ticket_number) {
        $query = "SELECT COUNT(*) as position FROM " . $this->table_name . " 
                  WHERE status = 'waiting' AND service_id = 
                  (SELECT service_id FROM " . $this->table_name . " WHERE ticket_number = ?)
                  AND created_at <= 
                  (SELECT created_at FROM " . $this->table_name . " WHERE ticket_number = ?)";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $ticket_number);
        $stmt->bindParam(2, $ticket_number);
        $stmt->execute();
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['position'];
    }

    public function getAllByStatus($status = 'waiting') {
        $query = "SELECT qt.*, s.service_name FROM " . $this->table_name . " qt
                  JOIN services s ON qt.service_id = s.id
                  WHERE qt.status = ? ORDER BY qt.created_at ASC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $status);
        $stmt->execute();
        return $stmt;
    }

    public function getAllByService($service_id) {
        $query = "SELECT qt.*, s.service_name FROM " . $this->table_name . " qt
                  JOIN services s ON qt.service_id = s.id
                  WHERE qt.service_id = ? AND qt.status = 'waiting' 
                  ORDER BY qt.created_at ASC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $service_id);
        $stmt->execute();
        return $stmt;
    }

    public function updateStatus($ticket_number, $status) {
        $query = "UPDATE " . $this->table_name . " SET status = ?";
        
        if($status == 'called') {
            $query .= ", called_at = NOW()";
        } elseif($status == 'completed') {
            $query .= ", completed_at = NOW()";
        }
        
        $query .= " WHERE ticket_number = ?";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $status);
        $stmt->bindParam(2, $ticket_number);
        
        return $stmt->execute();
    }

    public function getNextTicket($service_id) {
        $query = "SELECT * FROM " . $this->table_name . " 
                  WHERE service_id = ? AND status = 'waiting' 
                  ORDER BY created_at ASC LIMIT 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $service_id);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getTicketByNumber($ticket_number) {
        $query = "SELECT qt.*, s.service_name FROM " . $this->table_name . " qt
                  JOIN services s ON qt.service_id = s.id
                  WHERE qt.ticket_number = ?";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $ticket_number);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getQueueStats() {
        $query = "SELECT 
                    s.service_name,
                    COUNT(CASE WHEN qt.status = 'waiting' THEN 1 END) as waiting,
                    COUNT(CASE WHEN qt.status = 'called' THEN 1 END) as called,
                    COUNT(CASE WHEN qt.status = 'completed' THEN 1 END) as completed
                  FROM services s
                  LEFT JOIN queue_tickets qt ON s.id = qt.service_id
                  WHERE s.is_active = 1
                  GROUP BY s.id, s.service_name";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function getAllTicketsToday() {
        $query = "SELECT qt.*, s.service_name FROM " . $this->table_name . " qt
                  JOIN services s ON qt.service_id = s.id
                  WHERE DATE(qt.created_at) = CURDATE()
                  ORDER BY qt.created_at DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }
}
?>
