<?php
// database.php - Database connection configuration

$host = 'localhost';
$db_name = 'birthday_celebration';
$db_user = 'root';
$db_pass = '';

try {
    $conn = new mysqli($host, $db_user, $db_pass, $db_name);
    
    // Check connection
    if ($conn->connect_error) {
        die(json_encode(['success' => false, 'message' => 'Database connection failed: ' . $conn->connect_error]));
    }
    
    // Set charset to UTF-8
    $conn->set_charset("utf8mb4");
    
} catch (Exception $e) {
    die(json_encode(['success' => false, 'message' => 'Connection error: ' . $e->getMessage()]));
}
?>
