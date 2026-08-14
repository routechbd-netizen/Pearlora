<?php
/**
 * Pearlora Jewellery - Helper Functions
 * 
 * This file contains common helper functions used throughout the application.
 */

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/database.php';
require_once __DIR__ . '/security.php';
require_once __DIR__ . '/performance.php';

/**
 * Sanitize input data
 */
function sanitize($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

/**
 * Generate CSRF token
 */
function generateCSRFToken() {
    if (!isset($_SESSION[CSRF_TOKEN_NAME])) {
        $_SESSION[CSRF_TOKEN_NAME] = bin2hex(random_bytes(32));
    }
    return $_SESSION[CSRF_TOKEN_NAME];
}

/**
 * Verify CSRF token
 */
function verifyCSRFToken($token) {
    return isset($_SESSION[CSRF_TOKEN_NAME]) && hash_equals($_SESSION[CSRF_TOKEN_NAME], $token);
}

/**
 * Redirect to a URL
 */
function redirect($url) {
    header("Location: $url");
    exit();
}

/**
 * Set flash message
 */
function setFlashMessage($type, $message) {
    $_SESSION['flash_message'] = [
        'type' => $type,
        'message' => $message
    ];
}

/**
 * Get flash message
 */
function getFlashMessage() {
    if (isset($_SESSION['flash_message'])) {
        $message = $_SESSION['flash_message'];
        unset($_SESSION['flash_message']);
        return $message;
    }
    return null;
}

/**
 * Check if user is logged in
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

/**
 * Check if admin is logged in
 */
function isAdminLoggedIn() {
    return isset($_SESSION['admin_id']);
}

/**
 * Get current user ID
 */
function getCurrentUserId() {
    return $_SESSION['user_id'] ?? null;
}

/**
 * Get current admin ID
 */
function getCurrentAdminId() {
    return $_SESSION['admin_id'] ?? null;
}

/**
 * Format price
 */
function formatPrice($price) {
    if ($price === null || $price === '') {
        return CURRENCY_SYMBOL . '0.00';
    }
    return CURRENCY_SYMBOL . number_format((float)$price, 2);
}

/**
 * Generate slug from string
 */
function generateSlug($string) {
    $slug = strtolower($string);
    $slug = preg_replace('/[^a-z0-9]+/', '-', $slug);
    $slug = trim($slug, '-');
    return $slug;
}

/**
 * Upload image
 */
function uploadImage($file, $destination) {
    // Check if file was uploaded
    if (!isset($file['tmp_name']) || !is_uploaded_file($file['tmp_name'])) {
        return ['success' => false, 'message' => 'No file uploaded'];
    }
    
    // Check for upload errors
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $errorMessages = [
            UPLOAD_ERR_INI_SIZE => 'File exceeds upload_max_filesize directive',
            UPLOAD_ERR_FORM_SIZE => 'File exceeds MAX_FILE_SIZE directive',
            UPLOAD_ERR_PARTIAL => 'File was only partially uploaded',
            UPLOAD_ERR_NO_FILE => 'No file was uploaded',
            UPLOAD_ERR_NO_TMP_DIR => 'Missing temporary folder',
            UPLOAD_ERR_CANT_WRITE => 'Failed to write file to disk',
            UPLOAD_ERR_EXTENSION => 'File upload stopped by extension'
        ];
        return ['success' => false, 'message' => $errorMessages[$file['error']] ?? 'Unknown upload error'];
    }
    
    // Check file size
    if ($file['size'] > MAX_FILE_SIZE) {
        return ['success' => false, 'message' => 'File size exceeds maximum limit of ' . (MAX_FILE_SIZE / 1024 / 1024) . 'MB'];
    }
    
    // Check file type
    if (!in_array($file['type'], ALLOWED_IMAGE_TYPES)) {
        return ['success' => false, 'message' => 'Invalid file type. Allowed: ' . implode(', ', ALLOWED_IMAGE_TYPES)];
    }
    
    // Generate unique filename
    $fileName = $file['name'] ?? '';
    $extension = pathinfo($fileName, PATHINFO_EXTENSION);
    if (empty($extension)) {
        return ['success' => false, 'message' => 'File has no extension'];
    }
    $filename = uniqid() . '_' . time() . '.' . $extension;
    $filepath = $destination . '/' . $filename;
    
    // Create directory if it doesn't exist
    if (!is_dir($destination)) {
        if (!mkdir($destination, 0777, true)) {
            return ['success' => false, 'message' => 'Failed to create directory: ' . $destination];
        }
    }
    
    // Check if directory is writable
    if (!is_writable($destination)) {
        return ['success' => false, 'message' => 'Directory is not writable: ' . $destination];
    }
    
    // Move uploaded file
    if (move_uploaded_file($file['tmp_name'], $filepath)) {
        return ['success' => true, 'filename' => $filename, 'path' => $filepath];
    }
    
    return ['success' => false, 'message' => 'Failed to move uploaded file to: ' . $filepath];
}

/**
 * Delete image
 */
function deleteImage($filepath) {
    if (file_exists($filepath)) {
        unlink($filepath);
        return true;
    }
    return false;
}

/**
 * Truncate text
 */
function truncateText($text, $length = 100) {
    if (strlen($text) <= $length) {
        return $text;
    }
    return substr($text, 0, $length) . '...';
}

/**
 * Get setting value
 */
function getSetting($key, $default = null) {
    try {
        $db = getDB();
        $stmt = $db->prepare("SELECT setting_value FROM settings WHERE setting_key = ?");
        $stmt->execute([$key]);
        $result = $stmt->fetch();
        return $result ? $result['setting_value'] : $default;
    } catch (PDOException $e) {
        return $default;
    }
}

/**
 * Update setting value
 */
function updateSetting($key, $value) {
    try {
        $db = getDB();
        $stmt = $db->prepare("UPDATE settings SET setting_value = ? WHERE setting_key = ?");
        return $stmt->execute([$value, $key]);
    } catch (PDOException $e) {
        return false;
    }
}

/**
 * Generate order number
 */
function generateOrderNumber() {
    return 'PO' . date('Ymd') . str_pad(rand(0, 9999), 4, '0', STR_PAD_LEFT);
}

/**
 * Send email (placeholder - configure SMTP)
 */
function sendEmail($to, $subject, $message, $headers = '') {
    // This is a basic mail function. For production, use PHPMailer or similar
    $default_headers = "From: " . getSetting('site_email', 'noreply@pearlora.com') . "\r\n";
    $default_headers .= "MIME-Version: 1.0\r\n";
    $default_headers .= "Content-Type: text/html; charset=UTF-8\r\n";
    
    $headers = $headers ? $headers : $default_headers;
    
    return mail($to, $subject, $message, $headers);
}

/**
 * Get cart count
 */
function getCartCount() {
    try {
        $db = getDB();
        if (isLoggedIn()) {
            $user_id = getCurrentUserId();
            $stmt = $db->prepare("SELECT SUM(quantity) as count FROM cart WHERE user_id = ?");
            $stmt->execute([$user_id]);
        } else {
            $session_id = session_id();
            $stmt = $db->prepare("SELECT SUM(quantity) as count FROM cart WHERE session_id = ?");
            $stmt->execute([$session_id]);
        }
        $result = $stmt->fetch();
        return $result['count'] ? (int)$result['count'] : 0;
    } catch (PDOException $e) {
        return 0;
    }
}

/**
 * Get wishlist count
 */
function getWishlistCount() {
    if (!isLoggedIn()) {
        return 0;
    }
    
    try {
        $db = getDB();
        $user_id = getCurrentUserId();
        $stmt = $db->prepare("SELECT COUNT(*) as count FROM wishlist WHERE user_id = ?");
        $stmt->execute([$user_id]);
        $result = $stmt->fetch();
        return (int)$result['count'];
    } catch (PDOException $e) {
        return 0;
    }
}

/**
 * Get cart count helper
 */
function paginate($total, $per_page, $current_page) {
    $total_pages = ceil($total / $per_page);
    $offset = ($current_page - 1) * $per_page;
    $start = $offset + 1;
    $end = $offset + $per_page;
    if ($end > $total) {
        $end = $total;
    }
    return [
        'total' => $total,
        'per_page' => $per_page,
        'current_page' => $current_page,
        'total_pages' => $total_pages,
        'offset' => $offset,
        'has_next' => $current_page < $total_pages,
        'has_prev' => $current_page > 1
    ];
}

/**
 * Get client IP address
 */
function getClientIP() {
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        return $_SERVER['HTTP_CLIENT_IP'];
    } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        return $_SERVER['HTTP_X_FORWARDED_FOR'];
    } else {
        return $_SERVER['REMOTE_ADDR'];
    }
}

/**
 * Validate email
 */
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Validate phone number (Bangladesh format)
 */
function validatePhone($phone) {
    return preg_match('/^(\+880|0)?1[3-9]\d{8}$/', $phone);
}

/**
 * Hash password
 */
function hashPassword($password) {
    return password_hash($password, PASSWORD_DEFAULT);
}

/**
 * Verify password
 */
function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

/**
 * Generate random string
 */
function generateRandomString($length = 32) {
    return bin2hex(random_bytes($length / 2));
}

/**
 * Calculate shipping charge
 */
function calculateShipping($subtotal, $district) {
    // Free shipping for orders above threshold
    if ($subtotal >= FREE_SHIPPING_THRESHOLD) {
        return 0;
    }
    
    // Inside Dhaka
    $inside_dhaka_districts = ['Dhaka'];
    if (in_array($district, $inside_dhaka_districts)) {
        return SHIPPING_INSIDE_DHAKA;
    }
    
    // Outside Dhaka
    return SHIPPING_OUTSIDE_DHAKA;
}

/**
 * Debug helper (remove in production)
 */
function debug($var) {
    echo '<pre>';
    print_r($var);
    echo '</pre>';
}
