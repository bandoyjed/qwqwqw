<?php
// Database setup script for Registrar Queuing System
$host = 'localhost';
$username = 'root';
$password = '';

try {
    // Create connection without database
    $pdo = new PDO("mysql:host=$host", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Create database
    $sql = "CREATE DATABASE IF NOT EXISTS registrar_queue_system";
    $pdo->exec($sql);
    echo "Database 'registrar_queue_system' created successfully<br>";
    
    // Select the database
    $pdo->exec("USE registrar_queue_system");
    
    // Create users table
    $sql = "CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL,
        full_name VARCHAR(100) NOT NULL,
        role ENUM('admin', 'registrar') NOT NULL DEFAULT 'registrar',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    $pdo->exec($sql);
    echo "Table 'users' created successfully<br>";
    
    // Create services table
    $sql = "CREATE TABLE IF NOT EXISTS services (
        id INT AUTO_INCREMENT PRIMARY KEY,
        service_name VARCHAR(100) NOT NULL,
        description TEXT,
        is_active BOOLEAN DEFAULT TRUE,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    $pdo->exec($sql);
    echo "Table 'services' created successfully<br>";
    
    // Create queue_tickets table
    $sql = "CREATE TABLE IF NOT EXISTS queue_tickets (
        id INT AUTO_INCREMENT PRIMARY KEY,
        ticket_number VARCHAR(20) UNIQUE NOT NULL,
        service_id INT NOT NULL,
        student_name VARCHAR(100) NOT NULL,
        student_id VARCHAR(50) NOT NULL,
        phone_number VARCHAR(20),
        status ENUM('waiting', 'called', 'completed', 'skipped') DEFAULT 'waiting',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        called_at TIMESTAMP NULL,
        completed_at TIMESTAMP NULL,
        FOREIGN KEY (service_id) REFERENCES services(id)
    )";
    $pdo->exec($sql);
    echo "Table 'queue_tickets' created successfully<br>";
    
    // Insert default admin user
    $adminPassword = password_hash('admin123', PASSWORD_DEFAULT);
    $sql = "INSERT IGNORE INTO users (username, password, full_name, role) VALUES (?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['admin', $adminPassword, 'System Administrator', 'admin']);
    echo "Default admin user created (username: admin, password: admin123)<br>";
    
    // Insert default services
    $services = [
        ['TOR (Transcript of Records)', 'Request for official transcript of records'],
        ['Enrollment', 'Student enrollment and registration'],
        ['ID Validation', 'Student ID validation and verification'],
        ['Certificate', 'Request for various certificates'],
        ['Clearance', 'Student clearance processing']
    ];
    
    $sql = "INSERT IGNORE INTO services (service_name, description) VALUES (?, ?)";
    $stmt = $pdo->prepare($sql);
    foreach ($services as $service) {
        $stmt->execute($service);
    }
    echo "Default services created successfully<br>";
    
    echo "<br>Database setup completed successfully!";
    
} catch(PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
