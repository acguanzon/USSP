<?php
require_once __DIR__ . '/../../app/models/Database.php';

echo "Running migration: Create carousel_slides table...\n";

try {
    $db = Database::getInstance();
    
    // Check if table exists
    $tables = $db->fetchAll("SHOW TABLES LIKE 'carousel_slides'");
    
    if (!empty($tables)) {
        echo "✓ Table 'carousel_slides' already exists. Skipping.\n";
    } else {
        // Create table
        $sql = "CREATE TABLE IF NOT EXISTS carousel_slides (
            id INT AUTO_INCREMENT PRIMARY KEY,
            title VARCHAR(255) NOT NULL,
            image_path VARCHAR(255) NOT NULL,
            display_order INT NOT NULL DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_display_order (display_order)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
        
        $db->query($sql);
        echo "✓ Table 'carousel_slides' created successfully.\n";
        echo "✓ Index 'idx_display_order' added successfully.\n";
    }
    
    echo "\nMigration completed! You can now manage carousel slides from /admin/carousel\n";
    
} catch (Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
    exit(1);
}
