<?php
/**
 * Check and create moderators table if needed
 */

require_once __DIR__ . '/config/helpers.php';

echo "<h2>Moderators Table Check</h2>";

try {
    $db = getDB();
    
    // Check if moderators table exists
    $stmt = $db->query("SHOW TABLES LIKE 'moderators'");
    $exists = $stmt->fetch();
    
    if (!$exists) {
        echo "<p style='color: red;'>✗ moderators table does not exist</p>";
        echo "<h3>Creating table...</h3>";
        
        $db->exec("
            CREATE TABLE `moderators` (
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
        echo "<p style='color: green;'>✓ moderators table created</p>";
    } else {
        echo "<p style='color: green;'>✓ moderators table exists</p>";
        
        // Show table structure
        echo "<h3>Table Structure:</h3>";
        $stmt = $db->query("DESCRIBE moderators");
        $columns = $stmt->fetchAll();
        echo "<pre>";
        print_r($columns);
        echo "</pre>";
        
        // Show sample data
        echo "<h3>Sample Data:</h3>";
        $stmt = $db->query("SELECT * FROM moderators LIMIT 5");
        $data = $stmt->fetchAll();
        if ($data) {
            echo "<pre>";
            print_r($data);
            echo "</pre>";
        } else {
            echo "<p>No moderators in table</p>";
        }
    }
    
    echo "<h3>Check completed!</h3>";
    echo "<p><a href='admin/moderators.php'>Go to Moderators Section</a></p>";
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
}
