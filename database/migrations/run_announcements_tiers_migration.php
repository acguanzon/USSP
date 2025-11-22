<?php
require_once __DIR__ . '/../../app/models/Database.php';

echo "Running migration: Add allowed_tiers column to announcements table...\n";

try {
    $db = Database::getInstance();
    
    // Check if column exists
    $columns = $db->fetchAll("DESCRIBE announcements");
    $columnExists = false;
    
    foreach ($columns as $column) {
        if ($column['Field'] === 'allowed_tiers') {
            $columnExists = true;
            break;
        }
    }
    
    if ($columnExists) {
        echo "✓ Column 'allowed_tiers' already exists. Skipping.\n";
    } else {
        // Add column
        $db->query("ALTER TABLE announcements ADD COLUMN allowed_tiers VARCHAR(100) DEFAULT 'all' AFTER priority");
        echo "✓ Column 'allowed_tiers' added successfully.\n";
        
        // Add index
        $db->query("ALTER TABLE announcements ADD INDEX idx_allowed_tiers (allowed_tiers)");
        echo "✓ Index 'idx_allowed_tiers' added successfully.\n";
    }
    
    echo "\nMigration completed!\n";
    
} catch (Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
    exit(1);
}
