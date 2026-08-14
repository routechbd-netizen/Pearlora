<?php
/**
 * Pearlora Jewellery - Admin Orders Management
 */

require_once __DIR__ . '/../config/helpers.php';
require_once __DIR__ . '/includes/auth.php';

AdminAuth::requireLogin();

$action = $_GET['action'] ?? 'list';
$id = $_GET['id'] ?? 0;

// Initialize variables with default values
$order = null;
$order_items = [];
$orders = [];
$pagination = ['total_pages' => 1, 'has_prev' => false, 'has_next' => false];
$error = null;

try {
    $db = getDB();
    
    if ($action === 'view' && $id) {
        $stmt = $db->prepare("SELECT * FROM orders WHERE id = ?");
        $stmt->execute([$id]);
        $order = $stmt->fetch();
        
        if ($order) {
            // Get order items with product details
            $stmt = $db->prepare("
                SELECT oi.*, p.name as product_name, p.main_image as product_image 
                FROM order_items oi 
                LEFT JOIN products p ON oi.product_id = p.id 
                WHERE oi.order_id = ?
            ");
            $stmt->execute([$id]);
            $order_items = $stmt->fetchAll() ?: [];
        }
        
        // Handle status update
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
            $order_status = sanitize($_POST['order_status']);
            $payment_status = sanitize($_POST['payment_status']);
            $courier_name = sanitize($_POST['courier_name'] ?? '');
            $tracking_number = sanitize($_POST['tracking_number'] ?? '');
            $tracking_link = sanitize($_POST['tracking_link'] ?? '');
            
            $stmt = $db->prepare("UPDATE orders SET order_status = ?, payment_status = ?, courier_name = ?, tracking_number = ?, tracking_link = ? WHERE id = ?");
            $stmt->execute([$order_status, $payment_status, $courier_name, $tracking_number, $tracking_link, $id]);
            
            header('Location: ' . ADMIN_URL . '/orders.php?action=view&id=' . $id . '&success=updated');
            exit();
        }
    }
    
    // Get orders list
    $page = isset($_GET['p']) ? max(1, (int)$_GET['p']) : 1;
    $per_page = 20;
    $offset = ($page - 1) * $per_page;
    
    $where = ["1=1"];
    $params = [];
    
    if (isset($_GET['status']) && $_GET['status']) {
        $where[] = "order_status = ?";
        $params[] = sanitize($_GET['status']);
    }
    
    if (isset($_GET['payment_status']) && $_GET['payment_status']) {
        $where[] = "payment_status = ?";
        $params[] = sanitize($_GET['payment_status']);
    }
    
    if (isset($_GET['search']) && $_GET['search']) {
        $where[] = "(order_number LIKE ? OR billing_name LIKE ? OR billing_phone LIKE ?)";
        $search_term = "%" . sanitize($_GET['search']) . "%";
        $params[] = $search_term;
        $params[] = $search_term;
        $params[] = $search_term;
    }
    
    $where_clause = implode(' AND ', $where);
    
    // Get total count
    $stmt = $db->prepare("SELECT COUNT(*) as total FROM orders WHERE $where_clause");
    $stmt->execute($params);
    $result = $stmt->fetch();
    $total = $result ? (int)$result['total'] : 0;
    
    // Get orders
    $sql = "
        SELECT * FROM orders 
        WHERE $where_clause
        ORDER BY created_at DESC
        LIMIT $per_page OFFSET $offset
    ";
    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    $orders = $stmt->fetchAll() ?: [];
    
    $pagination = paginate($total, $per_page, $page);
    
} catch (PDOException $e) {
    $error = "Database error: " . $e->getMessage();
} catch (Exception $e) {
    $error = "Error: " . $e->getMessage();
}

$page_title = ($action === 'view' ? 'Order Details' : 'Orders') . ' - Pearlora Admin';
include __DIR__ . '/includes/header.php';
?>

<?php if ($action === 'view' && $order): ?>
<div class="page-header">
    <h1>Order #<?php echo htmlspecialchars($order['order_number']); ?></h1>
    <a href="<?php echo ADMIN_URL; ?>/orders.php" class="btn btn-outline">
        <i class="fas fa-arrow-left me-2"></i>Back to Orders
    </a>
</div>

<div class="row">
    <div class="col-lg-8">
        <!-- Order Details -->
        <div class="card mb-4">
            <div class="card-header">
                <h5>Order Information</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Order ID:</strong> <?php echo $order['id']; ?></p>
                        <p><strong>Order Number:</strong> <?php echo htmlspecialchars($order['order_number']); ?></p>
                        <p><strong>Date:</strong> <?php echo date('M d, Y H:i', strtotime($order['created_at'])); ?></p>
                        <p><strong>Payment Method:</strong> <?php echo ucfirst($order['payment_method']); ?></p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Order Status:</strong> 
                            <span class="badge badge-<?php echo $order['order_status']; ?>">
                                <?php echo ucfirst($order['order_status']); ?>
                            </span>
                        </p>
                        <p><strong>Payment Status:</strong> 
                            <span class="badge badge-<?php echo $order['payment_status']; ?>">
                                <?php echo ucfirst($order['payment_status']); ?>
                            </span>
                        </p>
                        <p><strong>Shipping Zone:</strong> <?php echo ucfirst(str_replace('_', ' ', $order['shipping_zone'])); ?></p>
                        <p><strong>Shipping Charge:</strong> <?php echo formatPrice($order['shipping_charge']); ?></p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Customer Information -->
        <div class="card mb-4">
            <div class="card-header">
                <h5>Customer Information</h5>
            </div>
            <div class="card-body">
                <p><strong>Name:</strong> <?php echo htmlspecialchars($order['billing_name']); ?></p>
                <p><strong>Phone:</strong> <?php echo htmlspecialchars($order['billing_phone']); ?></p>
                <p><strong>Email:</strong> <?php echo htmlspecialchars($order['billing_email'] ?? 'N/A'); ?></p>
                <p><strong>Address:</strong> <?php echo htmlspecialchars($order['billing_address']); ?></p>
                <p><strong>District:</strong> <?php echo htmlspecialchars($order['billing_district']); ?></p>
                <p><strong>Area:</strong> <?php echo htmlspecialchars($order['billing_area']); ?></p>
                <?php if ($order['order_notes']): ?>
                    <p><strong>Order Notes:</strong> <?php echo htmlspecialchars($order['order_notes']); ?></p>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Order Items -->
        <div class="card mb-4">
            <div class="card-header">
                <h5>Order Items</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($order_items as $item): ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <?php if ($item['product_image']): ?>
                                                <img src="<?php echo SITE_URL; ?>/assets/images/products/<?php echo htmlspecialchars($item['product_image'] ?? ''); ?>" 
                                                     alt="<?php echo htmlspecialchars($item['product_name'] ?? ''); ?>" 
                                                     class="img-fluid rounded me-2" style="width: 50px; height: 50px; object-fit: cover;">
                                            <?php endif; ?>
                                            <span><?php echo htmlspecialchars($item['product_name'] ?? ''); ?></span>
                                        </div>
                                    </td>
                                    <td><?php echo formatPrice($item['price']); ?></td>
                                    <td><?php echo $item['quantity']; ?></td>
                                    <td><?php echo formatPrice($item['subtotal']); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
        <!-- Status Update -->
        <div class="card">
            <div class="card-header">
                <h5>Update Status</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="">
                    <input type="hidden" name="update_status" value="1">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Order Status</label>
                            <select class="form-select" name="order_status">
                                <option value="pending" <?php echo $order['order_status'] === 'pending' ? 'selected' : ''; ?>>Pending</option>
                                <option value="confirmed" <?php echo $order['order_status'] === 'confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                                <option value="processing" <?php echo $order['order_status'] === 'processing' ? 'selected' : ''; ?>>Processing</option>
                                <option value="shipped" <?php echo $order['order_status'] === 'shipped' ? 'selected' : ''; ?>>Shipped</option>
                                <option value="delivered" <?php echo $order['order_status'] === 'delivered' ? 'selected' : ''; ?>>Delivered</option>
                                <option value="cancelled" <?php echo $order['order_status'] === 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                <option value="returned" <?php echo $order['order_status'] === 'returned' ? 'selected' : ''; ?>>Returned</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Payment Status</label>
                            <select class="form-select" name="payment_status">
                                <option value="pending" <?php echo $order['payment_status'] === 'pending' ? 'selected' : ''; ?>>Pending</option>
                                <option value="paid" <?php echo $order['payment_status'] === 'paid' ? 'selected' : ''; ?>>Paid</option>
                                <option value="failed" <?php echo $order['payment_status'] === 'failed' ? 'selected' : ''; ?>>Failed</option>
                                <option value="refunded" <?php echo $order['payment_status'] === 'refunded' ? 'selected' : ''; ?>>Refunded</option>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Courier Name</label>
                            <input type="text" class="form-control" name="courier_name" value="<?php echo htmlspecialchars($order['courier_name'] ?? ''); ?>" placeholder="e.g., Pathao, RedX">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Tracking Number</label>
                            <input type="text" class="form-control" name="tracking_number" value="<?php echo htmlspecialchars($order['tracking_number'] ?? ''); ?>" placeholder="Tracking number">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Tracking Link</label>
                            <input type="url" class="form-control" name="tracking_link" value="<?php echo htmlspecialchars($order['tracking_link'] ?? ''); ?>" placeholder="https://...">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">Update Status</button>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <!-- Order Summary -->
        <div class="card">
            <div class="card-header">
                <h5>Order Summary</h5>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between mb-2">
                    <span>Subtotal</span>
                    <span><?php echo formatPrice($order['subtotal']); ?></span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span>Shipping</span>
                    <span><?php echo formatPrice($order['shipping_charge']); ?></span>
                </div>
                <?php if (($order['discount_amount'] ?? 0) > 0): ?>
                    <div class="d-flex justify-content-between mb-2 text-success">
                        <span>Discount</span>
                        <span>-<?php echo formatPrice($order['discount_amount'] ?? 0); ?></span>
                    </div>
                <?php endif; ?>
                <hr>
                <div class="d-flex justify-content-between">
                    <strong>Total</strong>
                    <strong><?php echo formatPrice($order['total']); ?></strong>
                </div>
                <?php if ($order['coupon_code'] ?? ''): ?>
                    <p class="small text-muted mt-2">Coupon: <?php echo htmlspecialchars($order['coupon_code'] ?? ''); ?></p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php else: ?>
<div class="page-header">
    <h1>Orders</h1>
</div>

<div class="card">
    <div class="card-body">
        <!-- Filters -->
        <form method="GET" action="" class="row g-3 mb-4">
            <div class="col-md-3">
                <input type="text" class="form-control" name="search" placeholder="Search..." 
                       value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>">
            </div>
            <div class="col-md-3">
                <select class="form-select" name="status">
                    <option value="">All Status</option>
                    <option value="pending" <?php echo (isset($_GET['status']) && $_GET['status'] === 'pending') ? 'selected' : ''; ?>>Pending</option>
                    <option value="confirmed" <?php echo (isset($_GET['status']) && $_GET['status'] === 'confirmed') ? 'selected' : ''; ?>>Confirmed</option>
                    <option value="processing" <?php echo (isset($_GET['status']) && $_GET['status'] === 'processing') ? 'selected' : ''; ?>>Processing</option>
                    <option value="shipped" <?php echo (isset($_GET['status']) && $_GET['status'] === 'shipped') ? 'selected' : ''; ?>>Shipped</option>
                    <option value="delivered" <?php echo (isset($_GET['status']) && $_GET['status'] === 'delivered') ? 'selected' : ''; ?>>Delivered</option>
                    <option value="cancelled" <?php echo (isset($_GET['status']) && $_GET['status'] === 'cancelled') ? 'selected' : ''; ?>>Cancelled</option>
                </select>
            </div>
            <div class="col-md-3">
                <select class="form-select" name="payment_status">
                    <option value="">All Payment Status</option>
                    <option value="pending" <?php echo (isset($_GET['payment_status']) && $_GET['payment_status'] === 'pending') ? 'selected' : ''; ?>>Pending</option>
                    <option value="paid" <?php echo (isset($_GET['payment_status']) && $_GET['payment_status'] === 'paid') ? 'selected' : ''; ?>>Paid</option>
                    <option value="failed" <?php echo (isset($_GET['payment_status']) && $_GET['payment_status'] === 'failed') ? 'selected' : ''; ?>>Failed</option>
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary">Filter</button>
                <a href="<?php echo ADMIN_URL; ?>/orders.php" class="btn btn-outline">Clear</a>
            </div>
        </form>
        
        <!-- Orders Table -->
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Payment</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $ord): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($ord['order_number']); ?></td>
                            <td>
                                <strong><?php echo htmlspecialchars($ord['billing_name']); ?></strong><br>
                                <small class="text-muted"><?php echo htmlspecialchars($ord['billing_phone']); ?></small>
                            </td>
                            <td><?php echo formatPrice($ord['total']); ?></td>
                            <td>
                                <span class="badge badge-<?php echo $ord['order_status']; ?>">
                                    <?php echo ucfirst($ord['order_status']); ?>
                                </span>
                            </td>
                            <td>
                                <span class="badge badge-<?php echo $ord['payment_status']; ?>">
                                    <?php echo ucfirst($ord['payment_status']); ?>
                                </span>
                            </td>
                            <td><?php echo date('M d, Y', strtotime($ord['created_at'])); ?></td>
                            <td>
                                <a href="<?php echo ADMIN_URL; ?>/orders.php?action=view&id=<?php echo $ord['id']; ?>" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        <?php if ($pagination['total_pages'] > 1): ?>
            <nav class="mt-4">
                <ul class="pagination">
                    <?php if ($pagination['has_prev']): ?>
                        <li class="page-item">
                            <a class="page-link" href="?p=<?php echo $page - 1; ?>">Previous</a>
                        </li>
                    <?php endif; ?>
                    
                    <?php for ($i = 1; $i <= $pagination['total_pages']; $i++): ?>
                        <li class="page-item <?php echo $i === $page ? 'active' : ''; ?>">
                            <a class="page-link" href="?p=<?php echo $i; ?>"><?php echo $i; ?></a>
                        </li>
                    <?php endfor; ?>
                    
                    <?php if ($pagination['has_next']): ?>
                        <li class="page-item">
                            <a class="page-link" href="?p=<?php echo $page + 1; ?>">Next</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </nav>
        <?php endif; ?>
    </div>
</div>
<?php endif; ?>

</div>
</main>

<footer class="admin-footer">
    <div class="container-fluid">
        <p>&copy; <?php echo date('Y'); ?> Pearlora Jewellery. All rights reserved.</p>
    </div>
</footer>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?php echo ADMIN_URL; ?>/assets/js/admin.js"></script>
</body>
</html>
