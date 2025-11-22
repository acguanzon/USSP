<?php
// Simple database check script
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "Checking database connection...\n";

$configPath = __DIR__ . '/../config/database.php';
if (!file_exists($configPath)) {
    die("Config file not found at $configPath\n");
}

$config = require $configPath;

try {
    $dsn = "mysql:host={$config['host']};port={$config['port']};dbname={$config['database']};charset={$config['charset']}";
    $pdo = new PDO($dsn, $config['username'], $config['password'], $config['options']);
    echo "Database connection successful!\n";
    
    // Check users table
    $stmt = $pdo->query("SELECT count(*) FROM users");
    $count = $stmt->fetchColumn();
    echo "Number of users in database: $count\n";
    
    if ($count > 0) {
        echo "Listing users:\n";
        $stmt = $pdo->query("SELECT id, email, role, password FROM users");
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            echo "ID: {$row['id']}, Email: {$row['email']}, Role: {$row['role']}\n";
            // Verify password 'student123'
            if (password_verify('student123', $row['password'])) {
                echo "  - Password 'student123' matches.\n";
            } else if (password_verify('admin123', $row['password'])) {
                echo "  - Password 'admin123' matches.\n";
            } else {
                echo "  - Password does NOT match default 'student123' or 'admin123'.\n";
            }
        }
    } else {
        echo "Users table is empty! You need to run the seed.sql script.\n";
    }
    
} catch (PDOException $e) {
    echo "Database connection failed: " . $e->getMessage() . "\n";
    if (strpos($e->getMessage(), "Unknown database") !== false) {
        echo "The database '{$config['database']}' does not exist.\n";
    }
}
