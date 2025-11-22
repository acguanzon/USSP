<?php
// Simple database check script
error_reporting(E_ALL);
ini_set('display_errors', 1);

$config = require __DIR__ . '/../config/database.php';

try {
    $dsn = "mysql:host={$config['host']};port={$config['port']};dbname={$config['database']};charset={$config['charset']}";
    $pdo = new PDO($dsn, $config['username'], $config['password'], $config['options']);
    
    echo "Checking passwords...\n";
    $stmt = $pdo->query("SELECT email, password FROM users LIMIT 1");
    $user = $stmt->fetch();
    
    if ($user) {
        echo "User: {$user['email']}\n";
        if (password_verify('password', $user['password'])) {
            echo "SUCCESS: Password is 'password'\n";
        } else {
            echo "FAIL: Password is NOT 'password'\n";
        }
        
        if (password_verify('student123', $user['password'])) {
            echo "SUCCESS: Password is 'student123'\n";
        } else {
            echo "FAIL: Password is NOT 'student123'\n";
        }
    }
    
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
