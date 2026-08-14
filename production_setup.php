<?php
/**
 * Production Database Setup Script
 * Run this on Hostinger after uploading to create all required tables
 */

require_once __DIR__ . '/config/helpers.php';

echo "<h2>Production Database Setup</h2>";
echo "<p><strong>IMPORTANT:</strong> This script will create/modify database tables for production.</p>";

try {
    $db = getDB();
    
    echo "<h3>1. Adding buying_price column to products table...</h3>";
    try {
        $db->exec("ALTER TABLE `products` ADD COLUMN `buying_price` decimal(10,2) DEFAULT 0.00 AFTER `price`");
        echo "<p style='color: green;'>✓ buying_price column added successfully</p>";
    } catch (PDOException $e) {
        if (strpos($e->getMessage(), 'Duplicate column name') !== false) {
            echo "<p style='color: orange;'>⚠ buying_price column already exists</p>";
        } else {
            echo "<p style='color: red;'>✗ Error: " . $e->getMessage() . "</p>";
        }
    }
    
    echo "<h3>2. Creating courier_settings table...</h3>";
    try {
        $db->exec("
            CREATE TABLE IF NOT EXISTS `courier_settings` (
              `id` int(11) NOT NULL AUTO_INCREMENT,
              `courier_name` varchar(50) NOT NULL,
              `api_key` varchar(255) DEFAULT NULL,
              `api_secret` varchar(255) DEFAULT NULL,
              `api_endpoint` varchar(255) DEFAULT NULL,
              `is_active` tinyint(1) DEFAULT 0,
              `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
              `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
              PRIMARY KEY (`id`),
              UNIQUE KEY `courier_name` (`courier_name`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ");
        echo "<p style='color: green;'>✓ courier_settings table created successfully</p>";
    } catch (PDOException $e) {
        echo "<p style='color: red;'>✗ Error: " . $e->getMessage() . "</p>";
    }
    
    echo "<h3>3. Inserting default courier options...</h3>";
    try {
        $couriers = ['pathao', 'redx', 'steadfast', 'paperfly', 'ecourier'];
        foreach ($couriers as $courier) {
            $stmt = $db->prepare("INSERT IGNORE INTO courier_settings (courier_name, is_active) VALUES (?, 0)");
            $stmt->execute([$courier]);
        }
        echo "<p style='color: green;'>✓ Default courier options inserted</p>";
    } catch (PDOException $e) {
        echo "<p style='color: red;'>✗ Error: " . $e->getMessage() . "</p>";
    }
    
    echo "<h3>4. Creating wishlist table...</h3>";
    try {
        $db->exec("
            CREATE TABLE IF NOT EXISTS `wishlist` (
              `id` int(11) NOT NULL AUTO_INCREMENT,
              `user_id` int(11) DEFAULT NULL,
              `session_id` varchar(255) DEFAULT NULL,
              `product_id` int(11) NOT NULL,
              `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
              PRIMARY KEY (`id`),
              KEY `idx_user_id` (`user_id`),
              KEY `idx_session_id` (`session_id`),
              KEY `idx_product_id` (`product_id`),
              UNIQUE KEY `unique_wishlist` (`user_id`, `product_id`),
              UNIQUE KEY `unique_wishlist_session` (`session_id`, `product_id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ");
        echo "<p style='color: green;'>✓ wishlist table created successfully</p>";
    } catch (PDOException $e) {
        echo "<p style='color: red;'>✗ Error: " . $e->getMessage() . "</p>";
    }
    
    echo "<h3>5. Creating moderators table...</h3>";
    try {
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
        echo "<p style='color: green;'>✓ moderators table created successfully</p>";
    } catch (PDOException $e) {
        echo "<p style='color: red;'>✗ Error: " . $e->getMessage() . "</p>";
    }
    
    echo "<h3>6. Checking product_images table...</h3>";
    try {
        $db->exec("
            CREATE TABLE IF NOT EXISTS `product_images` (
              `id` int(11) NOT NULL AUTO_INCREMENT,
              `product_id` int(11) NOT NULL,
              `image` varchar(255) NOT NULL,
              `sort_order` int(11) DEFAULT 0,
              `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
              PRIMARY KEY (`id`),
              KEY `idx_product_id` (`product_id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ");
        echo "<p style='color: green;'>✓ product_images table created successfully</p>";
    } catch (PDOException $e) {
        echo "<p style='color: red;'>✗ Error: " . $e->getMessage() . "</p>";
    }
    
    echo "<h3 style='color: green;'>✓ Production database setup completed!</h3>";
    echo "<p><a href='" . ADMIN_URL . "/index.php'>Go to Admin Dashboard</a></p>";
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>Database connection error: " . $e->getMessage() . "</p>";
}
