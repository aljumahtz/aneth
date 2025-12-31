<?php
$host = "127.0.0.1";
$user = "root"; // Default XAMPP user
$pass = "";     // Default XAMPP password is empty
$dbname = "birthday_db";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    error_log("Database connection failed: " . $conn->connect_error);
    die("Connection failed: " . $conn->connect_error);
} else {
    error_log("Database connected successfully");
}
?>