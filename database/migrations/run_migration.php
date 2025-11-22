<?php
require_once __DIR__ . '/../../app/models/Database.php';

echo "Running migration: Add allowed_tiers column to events table...\n";

try {
    $db = Database::getInstance();
    
    // Check if column exists
    $columns = $db->fetchAll("DESCRIBE events");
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
        $db->query("ALTER TABLE events ADD COLUMN allowed_tiers VARCHAR(100) DEFAULT 'all' AFTER location");
        echo "✓ Column 'allowed_tiers' added successfully.\n";
        
        // Add index
        $db->query("ALTER TABLE events ADD INDEX idx_allowed_tiers (allowed_tiers)");
        echo "✓ Index 'idx_allowed_tiers' added successfully.\n";
    }
    
    echo "\nMigration completed! You can now create events with membership tier selection.\n";
    
} catch (Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
    exit(1);
}
