<?php
require_once __DIR__ . '/../../app/models/Database.php';

echo "Running migration: Add membership_expiry column to users table...\n";

try {
    $db = Database::getInstance();
    
    // Check if column exists
    $columns = $db->fetchAll("DESCRIBE users");
    $columnExists = false;
    
    foreach ($columns as $column) {
        if ($column['Field'] === 'membership_expiry') {
            $columnExists = true;
            break;
        }
    }
    
    if ($columnExists) {
        echo "✓ Column 'membership_expiry' already exists. Skipping.\n";
    } else {
        // Add column
        $db->query("ALTER TABLE users ADD COLUMN membership_expiry DATE DEFAULT NULL AFTER membership_tier");
        echo "✓ Column 'membership_expiry' added successfully.\n";
    }
    
    echo "\nMigration completed!\n";
    
} catch (Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
    exit(1);
}
