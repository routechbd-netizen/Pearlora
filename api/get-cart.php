<?php
/**
 * Pearlora Jewellery - Get Cart API
 */

require_once __DIR__ . '/../config/helpers.php';

header('Content-Type: application/json');

try {
    $db = getDB();
    
    $cart_items = [];
    $subtotal = 0;
    
    if (isLoggedIn()) {
        $user_id = getCurrentUserId();
        $stmt = $db->prepare("
            SELECT c.*, p.name, p.price, p.main_image, p.stock_quantity as stock, p.status, p.stock_status
            FROM cart c
            JOIN products p ON c.product_id = p.id
            WHERE c.user_id = ? AND p.status = 'active'
        ");
        $stmt->execute([$user_id]);
    } else {
        $session_id = session_id();
        $stmt = $db->prepare("
            SELECT c.*, p.name, p.price, p.main_image, p.stock_quantity as stock, p.status, p.stock_status
            FROM cart c
            JOIN products p ON c.product_id = p.id
            WHERE c.session_id = ? AND p.status = 'active'
        ");
        $stmt->execute([$session_id]);
    }
    
    $cart_items = $stmt->fetchAll();
    
    foreach ($cart_items as $item) {
        $subtotal += $item['price'] * $item['quantity'];
    }
    
    echo json_encode([
        'success' => true,
        'cart' => [
            'items' => $cart_items,
            'subtotal' => $subtotal,
            'count' => count($cart_items)
        ]
    ]);
    
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database error']);
}
