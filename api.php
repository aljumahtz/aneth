<?php
include 'config.php';

$action = $_GET['action'] ?? '';

// GET MESSAGES
if ($action == 'fetch') {
    error_log("Fetch action called");
    $result = $conn->query("SELECT * FROM wishes ORDER BY created_at DESC");
    if (!$result) {
        error_log("Query failed: " . $conn->error);
        echo json_encode([]);
        exit;
    }
    $wishes = [];
    while($row = $result->fetch_assoc()) {
        $wishes[] = $row;
    }
    error_log("Fetched " . count($wishes) . " wishes");
    echo json_encode($wishes);
}

// SAVE MESSAGE
if ($action == 'save') {
    error_log("Save action called");
    $data = json_decode(file_get_contents('php://input'), true);
    if (!$data) {
        error_log("Invalid JSON data received");
        echo json_encode(["status" => "error", "message" => "Invalid data"]);
        exit;
    }
    $name = $conn->real_escape_string($data['name']);
    $msg = $conn->real_escape_string($data['message']);
    
    $sql = "INSERT INTO wishes (name, message) VALUES ('$name', '$msg')";
    if ($conn->query($sql)) {
        error_log("Wish saved successfully");
        echo json_encode(["status" => "success"]);
    } else {
        error_log("Save failed: " . $conn->error);
        echo json_encode(["status" => "error", "message" => $conn->error]);
    }
}
?>