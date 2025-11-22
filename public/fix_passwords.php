<?php
// Fix passwords script
error_reporting(E_ALL);
ini_set('display_errors', 1);

$config = require __DIR__ . '/../config/database.php';

try {
    $dsn = "mysql:host={$config['host']};port={$config['port']};dbname={$config['database']};charset={$config['charset']}";
    $pdo = new PDO($dsn, $config['username'], $config['password'], $config['options']);
    
    echo "Updating passwords...\n";
    
    // Update Admin
    $adminPass = password_hash('admin123', PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE role = 'admin'");
    $stmt->execute([$adminPass]);
    echo "Updated admin password to 'admin123'\n";
    
    // Update Students
    $studentPass = password_hash('student123', PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE role = 'student'");
    $stmt->execute([$studentPass]);
    echo "Updated student passwords to 'student123'\n";
    
    echo "Done!\n";
    
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
