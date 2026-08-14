<?php
/**
 * Debug Script for Hostinger HTTP 500 Error
 * Upload this file to Hostinger and access it to see error details
 */

// Enable error reporting
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

echo "<h1>Hostinger Debug Script</h1>";
echo "<h2>PHP Configuration</h2>";
echo "<p>PHP Version: " . phpversion() . "</p>";
echo "<p>Server Software: " . $_SERVER['SERVER_SOFTWARE'] . "</p>";

echo "<h2>File Permissions</h2>";
$files = [
    'config/config.php',
    'config/database.php',
    'config/helpers.php',
    'index.php',
    '.htaccess'
];

foreach ($files as $file) {
    if (file_exists(__DIR__ . '/' . $file)) {
        echo "<p>$file: " . substr(sprintf('%o', fileperms(__DIR__ . '/' . $file)), -4) . "</p>";
    } else {
        echo "<p>$file: <strong>NOT FOUND</strong></p>";
    }
}

echo "<h2>Database Connection Test</h2>";
try {
    if (file_exists(__DIR__ . '/config/config.php')) {
        require_once __DIR__ . '/config/config.php';
        echo "<p>Config file loaded successfully</p>";
        echo "<p>DB_HOST: " . DB_HOST . "</p>";
        echo "<p>DB_NAME: " . DB_NAME . "</p>";
        echo "<p>DB_USER: " . DB_USER . "</p>";
        
        try {
            $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            echo "<p style='color: green;'>✓ Database connection successful!</p>";
            
            // Test query
            $stmt = $pdo->query("SHOW TABLES");
            $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
            echo "<p>Tables found: " . implode(', ', $tables) . "</p>";
        } catch (PDOException $e) {
            echo "<p style='color: red;'>✗ Database connection failed: " . $e->getMessage() . "</p>";
        }
    } else {
        echo "<p style='color: red;'>✗ Config file not found</p>";
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>✗ Error: " . $e->getMessage() . "</p>";
}

echo "<h2>.htaccess Test</h2>";
if (file_exists(__DIR__ . '/.htaccess')) {
    echo "<p>.htaccess file exists</p>";
    $htaccess = file_get_contents(__DIR__ . '/.htaccess');
    echo "<p>First 200 characters: " . htmlspecialchars(substr($htaccess, 0, 200)) . "</p>";
} else {
    echo "<p style='color: red;'>✗ .htaccess file not found</p>";
}

echo "<h2>Required Extensions</h2>";
$required_extensions = ['pdo', 'pdo_mysql', 'mbstring', 'json', 'session'];
foreach ($required_extensions as $ext) {
    if (extension_loaded($ext)) {
        echo "<p style='color: green;'>✓ $ext: Loaded</p>";
    } else {
        echo "<p style='color: red;'>✗ $ext: Not loaded</p>";
    }
}

echo "<h2>Recent PHP Errors (if any)</h2>";
$error_log = ini_get('error_log');
if ($error_log && file_exists($error_log)) {
    echo "<p>Error log location: $error_log</p>";
    echo "<pre>" . htmlspecialchars(file_get_contents($error_log)) . "</pre>";
} else {
    echo "<p>No error log found or error logging not configured</p>";
}

echo "<h2>Test Index File</h2>";
try {
    if (file_exists(__DIR__ . '/index.php')) {
        echo "<p>index.php exists</p>";
        // Try to include just the config to test for syntax errors
        ob_start();
        try {
            require_once __DIR__ . '/config/helpers.php';
            ob_end_clean();
            echo "<p style='color: green;'>✓ config/helpers.php loaded without errors</p>";
        } catch (ParseError $e) {
            ob_end_clean();
            echo "<p style='color: red;'>✗ Parse error in helpers.php: " . $e->getMessage() . "</p>";
        }
    } else {
        echo "<p style='color: red;'>✗ index.php not found</p>";
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>✗ Error: " . $e->getMessage() . "</p>";
}
