<?php
/**
 * Pearlora Jewellery - Update Cart API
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

$cart_id = (int)($_POST['cart_id'] ?? 0);
$quantity = (int)($_POST['quantity'] ?? 1);

if ($cart_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid cart item']);
    exit();
}

if ($quantity <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid quantity']);
    exit();
}

try {
    $db = getDB();
    
    // Get user ID or session ID
    $user_id = null;
    $session_id = null;
    
    if (isLoggedIn()) {
        $user_id = getCurrentUserId();
    } else {
        $session_id = session_id();
        if (empty($session_id)) {
            session_regenerate_id(true);
            $session_id = session_id();
        }
    }
    
    // Get cart item with product details
    if ($user_id) {
        $stmt = $db->prepare("
            SELECT c.*, p.stock_quantity 
            FROM cart c
            JOIN products p ON c.product_id = p.id
            WHERE c.id = ? AND c.user_id = ?
        ");
        $stmt->execute([$cart_id, $user_id]);
    } else {
        $stmt = $db->prepare("
            SELECT c.*, p.stock_quantity 
            FROM cart c
            JOIN products p ON c.product_id = p.id
            WHERE c.id = ? AND c.session_id = ?
        ");
        $stmt->execute([$cart_id, $session_id]);
    }
    
    $cart_item = $stmt->fetch();
    
    if (!$cart_item) {
        echo json_encode(['success' => false, 'message' => 'Cart item not found']);
        exit();
    }
    
    // Check stock
    if ($cart_item['stock_quantity'] < $quantity) {
        echo json_encode(['success' => false, 'message' => 'Insufficient stock']);
        exit();
    }
    
    // Update quantity
    if ($user_id) {
        $stmt = $db->prepare("UPDATE cart SET quantity = ? WHERE id = ? AND user_id = ?");
        $stmt->execute([$quantity, $cart_id, $user_id]);
    } else {
        $stmt = $db->prepare("UPDATE cart SET quantity = ? WHERE id = ? AND session_id = ?");
        $stmt->execute([$quantity, $cart_id, $session_id]);
    }
    
    $cart_count = getCartCount();
    
    echo json_encode([
        'success' => true,
        'message' => 'Cart updated successfully',
        'cart_count' => $cart_count
    ]);
    
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
}
