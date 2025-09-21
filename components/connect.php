<?php

$db_name = 'mysql:host=localhost;dbname=food_db;charset=utf8mb4';
$user_name = 'root';
$user_password = '';

try {
    $conn = new PDO($db_name, $user_name, $user_password);
    // Set PDO error mode to exception for better error handling
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // If connection fails, display error message and stop script
    die('Database connection failed: ' . $e->getMessage());
}
?>
