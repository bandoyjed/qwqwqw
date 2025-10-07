<?php
header('Content-Type: application/json');
require_once '../database.php';
require_once '../service.php';

$database = new Database();
$db = $database->getConnection();
$service = new Service($db);

try {
    $stmt = $service->getAllActive();
    $services = [];
    
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $services[] = [
            'id' => $row['id'],
            'service_name' => $row['service_name'],
            'description' => $row['description']
        ];
    }
    
    echo json_encode([
        'success' => true,
        'data' => $services
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Error loading services: ' . $e->getMessage()
    ]);
}
?>
