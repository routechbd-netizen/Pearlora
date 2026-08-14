<?php
/**
 * Quick Fix for Cart Functionality
 * This script will add JavaScript variables directly to pages
 * Upload and run: https://pearlorabd.shop/quick_fix_cart.php
 */

echo "<h2>Quick Fix for Cart Functionality</h2>";
echo "<p>This script will add the missing JavaScript variables to your pages.</p>";

// Step 1: Check current config
echo "<h3>Step 1: Check Current Configuration</h3>";
if (file_exists(__DIR__ . '/config/config.php')) {
    echo "<p>config.php exists</p>";
    // Try to read config (without executing)
    $config_content = file_get_contents(__DIR__ . '/config/config.php');
    if (strpos($config_content, 'SITE_URL') !== false) {
        echo "<p>SITE_URL defined in config.php</p>";
        // Extract SITE_URL value
        preg_match("/define\('SITE_URL',\s*'([^']+)'\)/", $config_content, $matches);
        if (isset($matches[1])) {
            echo "<p>Current SITE_URL: " . htmlspecialchars($matches[1]) . "</p>";
        }
    } else {
        echo "<p style='color: red;'>SITE_URL not defined in config.php</p>";
    }
} else {
    echo "<p style='color: red;'>config.php not found</p>";
}

// Step 2: Create a fixed header component
echo "<h3>Step 2: Create Fixed Header Component</h3>";
$fixed_header = '<?php
/**
 * Pearlora Jewellery - Fixed Header Component
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title ?? SITE_NAME; ?></title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="https://www.pearlorabd.shop/assets/images/favicon.ico">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="https://www.pearlorabd.shop/assets/css/style.css" rel="stylesheet">

    <!-- Global JavaScript Variables -->
    <script>
        window.SITE_URL = "https://www.pearlorabd.shop";
    </script>
</head>
<body>
';

// Write the fixed header
file_put_contents(__DIR__ . '/includes/components/header_fixed.php', $fixed_header);
echo "<p style='color: green;'>✓ Created header_fixed.php with hardcoded SITE_URL</p>";

// Step 3: Create a fixed footer component
echo "<h3>Step 3: Create Fixed Footer Component</h3>";
$fixed_footer = '<?php
/**
 * Pearlora Jewellery - Fixed Footer Component
 */
?>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- Custom JS -->
<script src="https://www.pearlorabd.shop/assets/js/main.js"></script>

</body>
</html>
';

// Write the fixed footer
file_put_contents(__DIR__ . '/includes/components/footer_fixed.php', $fixed_footer);
echo "<p style='color: green;'>✓ Created footer_fixed.php with hardcoded main.js path</p>";

// Step 4: Instructions
echo "<h3>Step 4: Apply the Fix</h3>";
echo "<p><strong>Option A: Quick Fix (Recommended)</strong></p>";
echo "<ol>";
echo "<li>In your main pages (index.php, product.php, cart.php, shop.php)</li>";
echo "<li>Change: <code>require_once __DIR__ . '/includes/components/header.php';</code></li>";
echo "<li>To: <code>require_once __DIR__ . '/includes/components/header_fixed.php';</code></li>";
echo "<li>Change: <code>require_once __DIR__ . '/includes/components/footer.php';</code></li>";
echo "<li>To: <code>require_once __DIR__ . '/includes/components/footer_fixed.php';</code></li>";
echo "</ol>";

echo "<p><strong>Option B: Replace Original Files</strong></p>";
echo "<ol>";
echo "<li>Rename header_fixed.php to header.php (backup old one first)</li>";
echo "<li>Rename footer_fixed.php to footer.php (backup old one first)</li>";
echo "</ol>";

echo "<h3>Step 5: Test</h3>";
echo "<p>After applying the fix:</p>";
echo "<ol>";
echo "<li>Clear browser cache (Ctrl+F5)</li>";
echo "<li>Test add to cart functionality</li>";
echo "<li>Check browser console (F12) for errors</li>";
echo "</ol>";

echo "<p><a href='https://www.pearlorabd.shop/test_javascript.php'>Test JavaScript Again</a></p>";
