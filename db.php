<?php
$host = 'localhost';
$db   = 'school_db'; // Ensure this DB exists in phpMyAdmin
$user = 'root';
$pass = '';

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$db;charset=utf8",
        $user,
        $pass,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );

    // Auto-create table if it doesn't exist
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