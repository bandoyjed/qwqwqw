<?php
header('Content-Type: application/json');
require_once '../database.php';
require_once '../queuticket.php';

$database = new Database();
$db = $database->getConnection();
$queueTicket = new QueueTicket($db);

$action = $_POST['action'] ?? '';

switch ($action) {
    case 'create':
        createTicket();
        break;
    case 'check_position':
        checkPosition();
        break;
    case 'check_status':
        checkStatus();
        break;
    default:
        echo json_encode([
            'success' => false,
            'message' => 'Invalid action'
        ]);
        break;
}

function createTicket() {
    global $queueTicket;
    
    $service_id = $_POST['service_id'] ?? '';
    $student_name = $_POST['student_name'] ?? '';
    $student_id = $_POST['student_id'] ?? '';
    $phone_number = $_POST['phone_number'] ?? '';
    
    if (!$service_id || !$student_name) {
        echo json_encode([
            'success' => false,
            'message' => 'Service ID and Student Name are required'
        ]);
        return;
    }
    
    $queueTicket->service_id = $service_id;
    $queueTicket->student_name = $student_name;
    $queueTicket->student_id = $student_id;
    $queueTicket->phone_number = $phone_number;
    
    if ($queueTicket->create()) {
        echo json_encode([
            'success' => true,
            'data' => [
                'ticket_number' => $queueTicket->ticket_number
            ]
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Failed to create ticket'
        ]);
    }
}

function checkPosition() {
    global $queueTicket;
    
    $ticket_number = $_POST['ticket_number'] ?? '';
    
    if (!$ticket_number) {
        echo json_encode([
            'success' => false,
            'message' => 'Ticket number is required'
        ]);
        return;
    }
    
    $position = $queueTicket->getCurrentPosition($ticket_number);
    
    echo json_encode([
        'success' => true,
        'data' => [
            'position' => $position
        ]
    ]);
}

function checkStatus() {
    global $queueTicket;
    
    $ticket_number = $_POST['ticket_number'] ?? '';
    
    if (!$ticket_number) {
        echo json_encode([
            'success' => false,
            'message' => 'Ticket number is required'
        ]);
        return;
    }
    
    $ticket = $queueTicket->getTicketByNumber($ticket_number);
    
    if (!$ticket) {
        echo json_encode([
            'success' => false,
            'message' => 'Ticket not found'
        ]);
        return;
    }
    
    echo json_encode([
        'success' => true,
        'data' => [
            'status' => $ticket['status'],
            'ticket_number' => $ticket['ticket_number'],
            'student_name' => $ticket['student_name'],
            'service_name' => $ticket['service_name'],
            'called_at' => $ticket['called_at']
        ]
    ]);
}
?>
