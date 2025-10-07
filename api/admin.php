<?php
header('Content-Type: application/json');
session_start();
require_once '../database.php';
require_once '../queuticket.php';

// Check if user is logged in
if(!isset($_SESSION['user_id'])) {
    echo json_encode([
        'success' => false,
        'message' => 'Unauthorized access'
    ]);
    exit();
}

$database = new Database();
$db = $database->getConnection();
$queueTicket = new QueueTicket($db);

$action = $_POST['action'] ?? '';

switch ($action) {
    case 'get_stats':
        getStats();
        break;
    case 'get_queues':
        getQueues();
        break;
    case 'call_next':
        callNext();
        break;
    case 'complete_ticket':
        completeTicket();
        break;
    case 'skip_ticket':
        skipTicket();
        break;
    case 'remove_ticket':
        removeTicket();
        break;
    case 'get_all_tickets':
        getAllTickets();
        break;
    default:
        echo json_encode([
            'success' => false,
            'message' => 'Invalid action'
        ]);
        break;
}

function getStats() {
    global $queueTicket;
    
    try {
        $stmt = $queueTicket->getQueueStats();
        $stats = [];
        
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $stats[] = [
                'service_name' => $row['service_name'],
                'waiting' => (int)$row['waiting'],
                'called' => (int)$row['called'],
                'completed' => (int)$row['completed']
            ];
        }
        
        echo json_encode([
            'success' => true,
            'data' => $stats
        ]);
        
    } catch (Exception $e) {
        echo json_encode([
            'success' => false,
            'message' => 'Error loading stats: ' . $e->getMessage()
        ]);
    }
}

function getQueues() {
    global $queueTicket, $db;
    
    try {
        // Get all active services
        $query = "SELECT id, service_name FROM services WHERE is_active = 1";
        $stmt = $db->prepare($query);
        $stmt->execute();
        
        $queues = [];
        
        while ($service = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $tickets = $queueTicket->getAllByService($service['id']);
            $serviceQueues = [];
            
            while ($ticket = $tickets->fetch(PDO::FETCH_ASSOC)) {
                $serviceQueues[] = [
                    'ticket_number' => $ticket['ticket_number'],
                    'student_name' => $ticket['student_name'],
                    'student_id' => $ticket['student_id'],
                    'status' => $ticket['status'],
                    'created_at' => $ticket['created_at']
                ];
            }
            
            $queues[$service['service_name']] = $serviceQueues;
        }
        
        echo json_encode([
            'success' => true,
            'data' => $queues
        ]);
        
    } catch (Exception $e) {
        echo json_encode([
            'success' => false,
            'message' => 'Error loading queues: ' . $e->getMessage()
        ]);
    }
}

function callNext() {
    global $queueTicket;
    
    $ticket_number = $_POST['ticket_number'] ?? '';
    
    if (!$ticket_number) {
        echo json_encode([
            'success' => false,
            'message' => 'Ticket number is required'
        ]);
        return;
    }
    
    if ($queueTicket->updateStatus($ticket_number, 'called')) {
        echo json_encode([
            'success' => true,
            'message' => 'Ticket called successfully'
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Failed to call ticket'
        ]);
    }
}

function completeTicket() {
    global $queueTicket;
    
    $ticket_number = $_POST['ticket_number'] ?? '';
    
    if (!$ticket_number) {
        echo json_encode([
            'success' => false,
            'message' => 'Ticket number is required'
        ]);
        return;
    }
    
    if ($queueTicket->updateStatus($ticket_number, 'completed')) {
        echo json_encode([
            'success' => true,
            'message' => 'Ticket completed successfully'
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Failed to complete ticket'
        ]);
    }
}

function skipTicket() {
    global $queueTicket;
    
    $ticket_number = $_POST['ticket_number'] ?? '';
    
    if (!$ticket_number) {
        echo json_encode([
            'success' => false,
            'message' => 'Ticket number is required'
        ]);
        return;
    }
    
    if ($queueTicket->updateStatus($ticket_number, 'skipped')) {
        echo json_encode([
            'success' => true,
            'message' => 'Ticket skipped successfully'
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Failed to skip ticket'
        ]);
    }
}

function getAllTickets() {
    global $queueTicket;
    
    try {
        $stmt = $queueTicket->getAllTicketsToday();
        $tickets = [];
        
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $tickets[] = [
                'ticket_number' => $row['ticket_number'],
                'service_name' => $row['service_name'],
                'student_name' => $row['student_name'],
                'student_id' => $row['student_id'],
                'status' => $row['status'],
                'created_at' => $row['created_at']
            ];
        }
        
        echo json_encode([
            'success' => true,
            'data' => $tickets
        ]);
        
    } catch (Exception $e) {
        echo json_encode([
            'success' => false,
            'message' => 'Error loading tickets: ' . $e->getMessage()
        ]);
    }
}

function removeTicket() {
    global $queueTicket;
    
    $ticket_number = $_POST['ticket_number'] ?? '';
    
    if (!$ticket_number) {
        echo json_encode([
            'success' => false,
            'message' => 'Ticket number is required'
        ]);
        return;
    }
    
    if ($queueTicket->updateStatus($ticket_number, 'skipped')) {
        echo json_encode([
            'success' => true,
            'message' => 'Ticket removed from queue successfully'
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Failed to remove ticket'
        ]);
    }
}
?>
