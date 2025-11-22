<?php
require_once __DIR__ . '/../../app/models/Database.php';

echo "Running migration: Add status column to event_attendance table...\n";

try {
    $db = Database::getInstance();
    
    // Check if column exists
    $columns = $db->fetchAll("DESCRIBE event_attendance");
    $columnExists = false;
    
    foreach ($columns as $column) {
        if ($column['Field'] === 'status') {
            $columnExists = true;
            break;
        }
    }
    
    if ($columnExists) {
        echo "✓ Column 'status' already exists. Skipping.\n";
    } else {
        // Add column
        $db->query("ALTER TABLE event_attendance ADD COLUMN status ENUM('pending', 'accepted', 'rejected') DEFAULT 'pending' AFTER attended_at");
        echo "✓ Column 'status' added successfully.\n";
        
        // Add index
        $db->query("ALTER TABLE event_attendance ADD INDEX idx_status (status)");
        echo "✓ Index 'idx_status' added successfully.\n";
    }
    
    echo "\nMigration completed!\n";
    
} catch (Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
    exit(1);
}
