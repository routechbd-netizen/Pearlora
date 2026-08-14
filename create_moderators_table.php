<?php
/**
 * Quick script to create missing moderators table on Hostinger
 * Upload and run: https://pearlorabd.shop/create_moderators_table.php
 */

require_once __DIR__ . '/config/helpers.php';

echo "<h2>Creating Moderators Table</h2>";

try {
    $db = getDB();
    
    $db->exec("
        CREATE TABLE IF NOT EXISTS `moderators` (
          `id` int(11) NOT NULL AUTO_INCREMENT,
          `username` varchar(50) NOT NULL,
          `email` varchar(100) NOT NULL,
          `password` varchar(255) NOT NULL,
          `full_name` varchar(100) DEFAULT NULL,
          `status` enum('active','inactive') DEFAULT 'active',
          `permissions` text DEFAULT NULL,
          `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
          `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
          `last_login` timestamp NULL DEFAULT NULL,
          PRIMARY KEY (`id`),
          UNIQUE KEY `username` (`username`),
          UNIQUE KEY `email` (`email`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");
    
    echo "<p style='color: green;'>✓ Moderators table created successfully!</p>";
    echo "<p><a href='" . ADMIN_URL . "/index.php'>Go to Admin Dashboard</a></p>";
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>✗ Error: " . $e->getMessage() . "</p>";
}
