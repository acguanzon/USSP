<?php
require_once __DIR__ . '/../../app/models/Database.php';

echo "Running migration: Add contact_number column to users table...\n";

try {
    $db = Database::getInstance();
    
    // Check if column exists
    $columns = $db->fetchAll("DESCRIBE users");
    $columnExists = false;
    
    foreach ($columns as $column) {
        if ($column['Field'] === 'contact_number') {
            $columnExists = true;
            break;
        }
    }
    
    if ($columnExists) {
        echo "✓ Column 'contact_number' already exists. Skipping.\n";
    } else {
        // Add column
        $db->query("ALTER TABLE users ADD COLUMN contact_number VARCHAR(20) AFTER email");
        echo "✓ Column 'contact_number' added successfully.\n";
    }
    
    echo "\nMigration completed!\n";
    
} catch (Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
    exit(1);
}
