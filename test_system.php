<?php
// Test file to verify system components
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>Registrar Queue System - System Test</h1>";

// Test 1: Check if classes can be loaded
echo "<h2>Test 1: Class Loading</h2>";
try {
    require_once 'database.php';
    require_once 'user.php';
    require_once 'service.php';
    require_once 'queuticket.php';
    echo "✓ All classes loaded successfully<br>";
} catch (Exception $e) {
    echo "✗ Error loading classes: " . $e->getMessage() . "<br>";
}

// Test 2: Check database connection
echo "<h2>Test 2: Database Connection</h2>";
try {
    $database = new Database();
    $db = $database->getConnection();
    if ($db) {
        echo "✓ Database connection successful<br>";
    } else {
        echo "✗ Database connection failed<br>";
    }
} catch (Exception $e) {
    echo "✗ Database connection error: " . $e->getMessage() . "<br>";
}

// Test 3: Check if database exists
echo "<h2>Test 3: Database Existence</h2>";
try {
    $pdo = new PDO("mysql:host=localhost", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $stmt = $pdo->query("SHOW DATABASES LIKE 'registrar_queue_system'");
    if ($stmt->rowCount() > 0) {
        echo "✓ Database 'registrar_queue_system' exists<br>";
    } else {
        echo "⚠ Database 'registrar_queue_system' does not exist. Run setup_database.php first.<br>";
    }
} catch (Exception $e) {
    echo "✗ Error checking database: " . $e->getMessage() . "<br>";
}

// Test 4: Check API endpoints
echo "<h2>Test 4: API Endpoints</h2>";
$apiFiles = [
    'api/services.php',
    'api/queue.php',
    'api/auth.php',
    'api/admin.php'
];

foreach ($apiFiles as $file) {
    if (file_exists($file)) {
        echo "✓ $file exists<br>";
    } else {
        echo "✗ $file missing<br>";
    }
}

// Test 5: Check admin files
echo "<h2>Test 5: Admin Files</h2>";
$adminFiles = [
    'admin/login.php',
    'admin/dashboard.php'
];

foreach ($adminFiles as $file) {
    if (file_exists($file)) {
        echo "✓ $file exists<br>";
    } else {
        echo "✗ $file missing<br>";
    }
}

echo "<h2>System Test Complete</h2>";
echo "<p>If you see any ✗ marks above, please fix those issues before using the system.</p>";
echo "<p><a href='setup_database.php'>Run Database Setup</a> | <a href='index.php'>Go to Main Page</a></p>";
?>
