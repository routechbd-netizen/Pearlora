<?php
/**
 * Test file to check gallery images setup
 */

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/database.php';

echo "<h1>Gallery Images Debug Test</h1>";

try {
    $db = getDB();
    
    // Check if product_images table exists
    $stmt = $db->prepare("SHOW TABLES LIKE 'product_images'");
    $stmt->execute();
    $table_exists = $stmt->fetch();
    
    if ($table_exists) {
        echo "<p style='color: green;'>✓ product_images table exists</p>";
        
        // Check how many records exist
        $stmt = $db->prepare("SELECT COUNT(*) as count FROM product_images");
        $stmt->execute();
        $count = $stmt->fetch();
        echo "<p>Total gallery images in database: " . $count['count'] . "</p>";
        
        // Show some sample data
        if ($count['count'] > 0) {
            $stmt = $db->prepare("SELECT * FROM product_images LIMIT 5");
            $stmt->execute();
            $images = $stmt->fetchAll();
            echo "<h3>Sample gallery images:</h3>";
            echo "<table border='1' cellpadding='5'>";
            echo "<tr><th>ID</th><th>Product ID</th><th>Image File</th></tr>";
            foreach ($images as $img) {
                echo "<tr>";
                echo "<td>" . $img['id'] . "</td>";
                echo "<td>" . $img['product_id'] . "</td>";
                echo "<td>" . htmlspecialchars($img['image']) . "</td>";
                echo "</tr>";
            }
            echo "</table>";
        } else {
            echo "<p style='color: orange;'>⚠ No gallery images found in database</p>";
            echo "<p>You need to add gallery images through the admin panel:</p>";
            echo "<ol>";
            echo "<li>Go to Admin Panel → Products</li>";
            echo "<li>Edit a product</li>";
            echo "<li>Scroll to 'Product Gallery Images' section</li>";
            echo "<li>Select multiple images and save</li>";
            echo "</ol>";
        }
    } else {
        echo "<p style='color: red;'>✗ product_images table does NOT exist</p>";
        echo "<p>Please run the SQL file: create_product_images_table.sql in phpMyAdmin</p>";
    }
    
    // Check products table
    $stmt = $db->prepare("SELECT id, name, main_image FROM products");
    $stmt->execute();
    $products = $stmt->fetchAll();
    echo "<p>Total products in database: " . count($products) . "</p>";
    
    echo "<h3>All products with gallery image count:</h3>";
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>Product ID</th><th>Product Name</th><th>Gallery Images</th><th>Main Image</th><th>Gallery Files</th></tr>";
    foreach ($products as $prod) {
        $stmt = $db->prepare("SELECT * FROM product_images WHERE product_id = ?");
        $stmt->execute([$prod['id']]);
        $gallery_data = $stmt->fetchAll();
        $gallery_count = count($gallery_data);
        $gallery_files = !empty($gallery_data) ? implode(', ', array_column($gallery_data, 'image')) : 'None';
        echo "<tr>";
        echo "<td>" . $prod['id'] . "</td>";
        echo "<td>" . htmlspecialchars($prod['name']) . "</td>";
        echo "<td>" . $gallery_count . "</td>";
        echo "<td>" . htmlspecialchars($prod['main_image'] ?? 'None') . "</td>";
        echo "<td>" . htmlspecialchars($gallery_files) . "</td>";
        echo "</tr>";
    }
    echo "</table>";
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>Database error: " . $e->getMessage() . "</p>";
}
