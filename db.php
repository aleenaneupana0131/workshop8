<?php
$host = 'localhost';
$db = 'school_db'; // Ensure this database exists in your phpMyAdmin
$user = 'root';
$pass = '';

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$db;charset=utf8",
        $user,
        $pass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
        ]
    );

    // SQL code added here to ensure the table is created
    $sql = "CREATE TABLE IF NOT EXISTS employees (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100),
        title VARCHAR(100),
        skills TEXT 
    )";
    
    $pdo->exec($sql);

} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}