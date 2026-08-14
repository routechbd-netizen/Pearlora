<?php
/**
 * Pearlora Jewellery - Apply Coupon API
 */

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../config/helpers.php';

header('Content-Type: application/json');

// Ensure session is started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit();
}

$coupon_code = trim($_POST['coupon_code'] ?? '');

if (empty($coupon_code)) {
    echo json_encode(['success' => false, 'message' => 'Please enter a coupon code']);
    exit();
}

try {
    $db = getDB();
    
    // Check if coupon exists and is valid
    $stmt = $db->prepare("SELECT * FROM coupons WHERE code = ? AND status = 'active' AND (expiry_date IS NULL OR expiry_date > NOW())");
    $stmt->execute([$coupon_code]);
    $coupon = $stmt->fetch();
    
    if (!$coupon) {
        echo json_encode(['success' => false, 'message' => 'Invalid or expired coupon code']);
        exit();
    }
    
    // Check if coupon has usage limit
    if ($coupon['usage_limit'] && $coupon['used_count'] >= $coupon['usage_limit']) {
        echo json_encode(['success' => false, 'message' => 'Coupon usage limit exceeded']);
        exit();
    }
    
    // Store coupon in session
    $_SESSION['coupon_code'] = $coupon['code'];
    $_SESSION['coupon_discount'] = $coupon['discount'];
    $_SESSION['coupon_type'] = $coupon['discount_type']; // 'fixed' or 'percentage'
    
    echo json_encode([
        'success' => true,
        'message' => 'Coupon applied successfully',
        'discount' => $coupon['discount'],
        'type' => $coupon['discount_type']
    ]);
    
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
}
