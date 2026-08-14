<?php
/**
 * Test Cart Functionality on Hostinger
 * Upload and run: https://pearlorabd.shop/test_cart.php
 */

require_once __DIR__ . '/config/helpers.php';

echo "<h2>Cart Functionality Test</h2>";

// Test 1: Database connection
echo "<h3>1. Database Connection</h3>";
try {
    $db = getDB();
    echo "<p style='color: green;'>✓ Database connected</p>";
} catch (Exception $e) {
    echo "<p style='color: red;'>✗ Database error: " . $e->getMessage() . "</p>";
}

// Test 2: Check cart table
echo "<h3>2. Cart Table</h3>";
try {
    $db = getDB();
    $stmt = $db->query("SHOW TABLES LIKE 'cart'");
    if ($stmt->rowCount() > 0) {
        echo "<p style='color: green;'>✓ Cart table exists</p>";
        
        // Check structure
        $stmt = $db->query("DESCRIBE cart");
        $columns = $stmt->fetchAll(PDO::FETCH_COLUMN);
        echo "<p>Columns: " . implode(', ', $columns) . "</p>";
    } else {
        echo "<p style='color: red;'>✗ Cart table missing</p>";
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>✗ Error: " . $e->getMessage() . "</p>";
}

// Test 3: Check products table
echo "<h3>3. Products Table</h3>";
try {
    $db = getDB();
    $stmt = $db->query("SELECT COUNT(*) FROM products WHERE status = 'active'");
    $count = $stmt->fetchColumn();
    echo "<p>Active products: $count</p>";
} catch (Exception $e) {
    echo "<p style='color: red;'>✗ Error: " . $e->getMessage() . "</p>";
}

// Test 4: Test add to cart API
echo "<h3>4. Add to Cart API Test</h3>";
echo "<p>API file exists: " . (file_exists(__DIR__ . '/api/add-to-cart.php') ? 'Yes' : 'No') . "</p>";

// Test 5: Session
echo "<h3>5. Session Test</h3>";
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
echo "<p>Session ID: " . session_id() . "</p>";
echo "<p>Session active: Yes</p>";

// Test 6: Check if cart.php loads
echo "<h3>6. Cart Page File</h3>";
if (file_exists(__DIR__ . '/cart.php')) {
    echo "<p style='color: green;'>✓ cart.php exists</p>";
} else {
    echo "<p style='color: red;'>✗ cart.php missing</p>";
}

// Test 7: Check API files
echo "<h3>7. API Files</h3>";
$api_files = [
    'api/add-to-cart.php',
    'api/remove-from-cart.php',
    'api/update-cart.php',
    'api/get-cart.php'
];
foreach ($api_files as $file) {
    $exists = file_exists(__DIR__ . '/' . $file) ? '✓' : '✗';
    echo "<p>$exists $file</p>";
}

echo "<h3>Test Complete</h3>";
echo "<p><a href='" . SITE_URL . "/cart.php'>Go to Cart Page</a></p>";
echo "<p><a href='" . SITE_URL . "/shop.php'>Go to Shop</a></p>";
