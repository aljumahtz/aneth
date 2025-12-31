<?php
// Include the database configuration
include 'config.php';

// SQL to create the 'wishes' table
$sql = "
CREATE TABLE IF NOT EXISTS wishes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);";

// Execute the query
if ($conn->query($sql) === TRUE) {
    echo "<h1>Database setup successful!</h1>";
    echo "<p>The 'wishes' table has been created (or already existed).</p>";
    echo "<p style='color:red;'><b>Important:</b> Please delete this file (setup.php) from your server immediately!</p>";
} else {
    echo "<h1>Error setting up the database</h1>";
    echo "<p>Error: " . $conn->error . "</p>";
    echo "<p style='color:red;'><b>Important:</b> Please delete this file (setup.php) from your server immediately!</p>";
}

$conn->close();
?>
