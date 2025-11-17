<?php
// Include initialize.php so we have DB constants
require_once __DIR__ . '/initialize.php';

// Attempt database connection
$conn = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
} 
echo "Database connection successful!";
?>
