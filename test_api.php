<?php
/**
 * Test API Endpoints on Hostinger
 * Upload and run: https://pearlorabd.shop/test_api.php
 */

require_once __DIR__ . '/config/helpers.php';

echo "<h2>API Endpoint Tests</h2>";

// Test 1: Direct API call test
echo "<h3>1. Direct API Call Test (Add to Cart)</h3>";
echo "<p>Testing: " . SITE_URL . "/api/add-to-cart.php</p>";

// Simulate a POST request
$_POST['product_id'] = 1;
$_POST['quantity'] = 1;

// Start session if not started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Include the API file
ob_start();
try {
    include __DIR__ . '/api/add-to-cart.php';
    $output = ob_get_clean();
    echo "<p>API Response: " . htmlspecialchars($output) . "</p>";
} catch (Exception $e) {
    ob_end_clean();
    echo "<p style='color: red;'>✗ Error: " . $e->getMessage() . "</p>";
}

// Test 2: Check .htaccess blocking
echo "<h3>2. .htaccess API Access Test</h3>";
if (file_exists(__DIR__ . '/.htaccess')) {
    $htaccess = file_get_contents(__DIR__ . '/.htaccess');
    if (strpos($htaccess, 'api') !== false) {
        echo "<p style='color: orange;'>⚠ .htaccess contains 'api' - might be blocking API requests</p>";
        echo "<p>Check if there are rules blocking the api folder</p>";
    } else {
        echo "<p style='color: green;'>✓ .htaccess doesn't seem to block api folder</p>";
    }
} else {
    echo "<p style='color: orange;'>⚠ .htaccess file not found</p>";
}

// Test 3: Check JavaScript loading
echo "<h3>3. JavaScript Files Check</h3>";
$js_files = [
    'assets/js/main.js',
    'includes/components/footer.php'
];
foreach ($js_files as $file) {
    $exists = file_exists(__DIR__ . '/' . $file) ? '✓' : '✗';
    echo "<p>$exists $file</p>";
}

// Test 4: Check SITE_URL in config
echo "<h3>4. SITE_URL Configuration</h3>";
echo "<p>SITE_URL: " . SITE_URL . "</p>";
echo "<p>ADMIN_URL: " . ADMIN_URL . "</p>";

// Test 5: Test get-cart API
echo "<h3>5. Get Cart API Test</h3>";
ob_start();
try {
    include __DIR__ . '/api/get-cart.php';
    $output = ob_get_clean();
    echo "<p>API Response: " . htmlspecialchars($output) . "</p>";
} catch (Exception $e) {
    ob_end_clean();
    echo "<p style='color: red;'>✗ Error: " . $e->getMessage() . "</p>";
}

echo "<h3>Test Complete</h3>";
echo "<p><strong>Next Steps:</strong></p>";
echo "<ul>";
echo "<li>Check browser console (F12) for JavaScript errors when clicking add to cart</li>";
echo "<li>Verify main.js is loading in page source</li>";
echo "<li>Check if .htaccess is blocking API requests</li>";
echo "<li>Test the actual cart page: <a href='" . SITE_URL . "/cart.php'>" . SITE_URL . "/cart.php</a></li>";
echo "</ul>";
