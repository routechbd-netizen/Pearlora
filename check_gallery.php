<?php
/**
 * Check product_images table
 */

require_once __DIR__ . '/config/helpers.php';

echo "<h2>Product Images Table Check</h2>";

try {
    $db = getDB();
    
    // Check if table exists
    $stmt = $db->query("SHOW TABLES LIKE 'product_images'");
    $exists = $stmt->fetch();
    
    if ($exists) {
        echo "<p style='color: green;'>✓ product_images table exists</p>";
        
        // Show table structure
        echo "<h3>Table Structure:</h3>";
        $stmt = $db->query("DESCRIBE product_images");
        $columns = $stmt->fetchAll();
        echo "<pre>";
        print_r($columns);
        echo "</pre>";
        
        // Show sample data
        echo "<h3>Sample Data:</h3>";
        $stmt = $db->query("SELECT * FROM product_images LIMIT 5");
        $data = $stmt->fetchAll();
        if ($data) {
            echo "<pre>";
            print_r($data);
            echo "</pre>";
        } else {
            echo "<p>No data in product_images table</p>";
        }
    } else {
        echo "<p style='color: red;'>✗ product_images table does not exist</p>";
        echo "<h3>Creating table...</h3>";
        
        $db->exec("
            CREATE TABLE `product_images` (
              `id` int(11) NOT NULL AUTO_INCREMENT,
              `product_id` int(11) NOT NULL,
              `image` varchar(255) NOT NULL,
              `sort_order` int(11) DEFAULT 0,
              `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
              PRIMARY KEY (`id`),
              KEY `idx_product_id` (`product_id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ");
        echo "<p style='color: green;'>✓ product_images table created</p>";
    }
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
}
