<?php
/**
 * Pearlora Jewellery - Process Order API
 */

require_once __DIR__ . '/../config/helpers.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit();
}

// Get form data
$billing_name = sanitize($_POST['billing_name'] ?? '');
$billing_phone = sanitize($_POST['billing_phone'] ?? '');
$billing_email = sanitize($_POST['billing_email'] ?? '');
$billing_address = sanitize($_POST['billing_address'] ?? '');
$billing_district = sanitize($_POST['billing_district'] ?? '');
$billing_area = sanitize($_POST['billing_area'] ?? '');
$shipping_zone = sanitize($_POST['shipping_zone'] ?? 'outside_dhaka');
$payment_method = sanitize($_POST['payment_method'] ?? 'cod');
$order_notes = sanitize($_POST['order_notes'] ?? '');

// Validation
if (empty($billing_name) || empty($billing_phone) || empty($billing_address)) {
    echo json_encode(['success' => false, 'message' => 'Please fill in all required fields']);
    exit();
}

if (!validatePhone($billing_phone)) {
    echo json_encode(['success' => false, 'message' => 'Invalid phone number']);
    exit();
}

if (!empty($billing_email) && !validateEmail($billing_email)) {
    echo json_encode(['success' => false, 'message' => 'Invalid email address']);
    exit();
}

try {
    $db = getDB();
    $db->beginTransaction();
    
    // Get cart items
    $cart_items = [];
    $subtotal = 0;
    
    if (isLoggedIn()) {
        $user_id = getCurrentUserId();
        $stmt = $db->prepare("
            SELECT c.*, p.price, p.main_image, p.stock_quantity
            FROM cart c
            JOIN products p ON c.product_id = p.id
            WHERE c.user_id = ? AND p.status = 'active'
        ");
        $stmt->execute([$user_id]);
    } else {
        $session_id = session_id();
        $stmt = $db->prepare("
            SELECT c.*, p.price, p.main_image, p.stock_quantity
            FROM cart c
            JOIN products p ON c.product_id = p.id
            WHERE c.session_id = ? AND p.status = 'active'
        ");
        $stmt->execute([$session_id]);
    }
    
    $cart_items = $stmt->fetchAll();
    
    if (empty($cart_items)) {
        echo json_encode(['success' => false, 'message' => 'Your cart is empty']);
        exit();
    }
    
    // Calculate subtotal and check stock
    foreach ($cart_items as $item) {
        if ($item['stock_quantity'] < $item['quantity']) {
            echo json_encode(['success' => false, 'message' => 'Insufficient stock for product']);
            exit();
        }
        $subtotal += $item['price'] * $item['quantity'];
    }
    
    // Calculate shipping based on zone
    if ($shipping_zone === 'inside_dhaka') {
        $shipping_charge = SHIPPING_INSIDE_DHAKA;
    } else {
        $shipping_charge = SHIPPING_OUTSIDE_DHAKA;
    }

    // Check for free shipping (commented out to disable free shipping)
    // if ($subtotal >= FREE_SHIPPING_THRESHOLD) {
    //     $shipping_charge = 0;
    // }

    // Calculate total
    $total = $subtotal + $shipping_charge;
    
    // Generate order number
    $order_number = generateOrderNumber();
    
    // Insert order
    $stmt = $db->prepare("
        INSERT INTO orders (
            order_number, user_id, billing_name, billing_phone, billing_email, 
            billing_address, billing_district, billing_area, shipping_zone, 
            shipping_charge, subtotal, total, payment_method, order_status, 
            payment_status, order_notes
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");
    
    if (isLoggedIn()) {
        $stmt->execute([
            $order_number, $user_id, $billing_name, $billing_phone, $billing_email,
            $billing_address, $billing_district, $billing_area, $shipping_zone,
            $shipping_charge, $subtotal, $total, $payment_method, 'pending',
            'pending', $order_notes
        ]);
    } else {
        $stmt->execute([
            $order_number, null, $billing_name, $billing_phone, $billing_email,
            $billing_address, $billing_district, $billing_area, $shipping_zone,
            $shipping_charge, $subtotal, $total, $payment_method, 'pending',
            'pending', $order_notes
        ]);
    }
    
    $order_id = $db->lastInsertId();
    
    // Insert order items and reduce stock
    foreach ($cart_items as $item) {
        $item_subtotal = $item['price'] * $item['quantity'];

        $stmt = $db->prepare("
            INSERT INTO order_items (order_id, product_id, product_image, price, quantity, subtotal)
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            $order_id, $item['product_id'], $item['main_image'],
            $item['price'], $item['quantity'], $item_subtotal
        ]);

        // Reduce stock
        $stmt = $db->prepare("UPDATE products SET stock_quantity = stock_quantity - ? WHERE id = ?");
        $stmt->execute([$item['quantity'], $item['product_id']]);
    }
    
    // Clear cart
    if (isLoggedIn()) {
        $stmt = $db->prepare("DELETE FROM cart WHERE user_id = ?");
        $stmt->execute([$user_id]);
    } else {
        $stmt = $db->prepare("DELETE FROM cart WHERE session_id = ?");
        $stmt->execute([$session_id]);
    }
    
    $db->commit();
    
    echo json_encode([
        'success' => true,
        'message' => 'Order placed successfully',
        'order_id' => $order_id,
        'order_number' => $order_number
    ]);
    
} catch (PDOException $e) {
    $db->rollBack();
    error_log("Order Processing Error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
