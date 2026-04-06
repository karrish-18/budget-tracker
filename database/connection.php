<?php
// database/connection.php
require_once('../config/app.php'); [cite: 505]

try {
    // Create a new PDO connection using the settings from app.php [cite: 605]
    $conn = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
    
    // Set error mode to exception so we can see if something goes wrong [cite: 608]
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    echo "Connection failed: " . $e->getMessage(); [cite: 608]
}
?>