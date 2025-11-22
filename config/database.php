<?php
/**
 * Database Configuration
 * MySQL connection settings for XAMPP environment
 */

return [
    'host' => 'localhost',
    'port' => '3306',
    'database' => 'ussp_portal',
    'username' => 'root',
    'password' => '',
    'charset' => 'utf8mb4',
    'options' => [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]
];
