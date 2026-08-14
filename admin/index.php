<?php
/**
 * Pearlora Jewellery - Admin Dashboard
 */

require_once __DIR__ . '/../config/helpers.php';
require_once __DIR__ . '/includes/auth.php';

AdminAuth::requireLogin();

$page_title = 'Dashboard - Pearlora Admin';

// Initialize variables with default values
$total_products = 0;
$total_orders = 0;
$total_customers = 0;
$total_revenue = 0;
$recent_orders = [];
$top_products = [];
$low_stock_products = [];
$error = null;

// Order status counts and revenue (matching database schema)
$order_statuses = ['pending', 'confirmed', 'processing', 'shipped', 'delivered', 'cancelled'];
$status_counts = [];
$status_revenue = [];

try {
    $db = getDB();
    
    // Get total products
    $stmt = $db->prepare("SELECT COUNT(*) as total FROM products WHERE status = 'active'");
    $stmt->execute();
    $result = $stmt->fetch();
    $total_products = $result ? (int)$result['total'] : 0;
    
    // Get total orders
    $stmt = $db->prepare("SELECT COUNT(*) as total FROM orders");
    $stmt->execute();
    $result = $stmt->fetch();
    $total_orders = $result ? (int)$result['total'] : 0;
    
    // Get total customers (removed status check as column may not exist in actual DB)
    $stmt = $db->prepare("SELECT COUNT(*) as total FROM customers");
    $stmt->execute();
    $result = $stmt->fetch();
    $total_customers = $result ? (int)$result['total'] : 0;
    
    // Get total revenue
    $stmt = $db->prepare("SELECT SUM(total) as total FROM orders WHERE payment_status = 'paid'");
    $stmt->execute();
    $result = $stmt->fetch();
    $total_revenue = $result ? (float)($result['total'] ?? 0) : 0;
    
    // Get order status counts and revenue
    foreach ($order_statuses as $status) {
        // Count (all orders regardless of payment status)
        $stmt = $db->prepare("SELECT COUNT(*) as total FROM orders WHERE order_status = ?");
        $stmt->execute([$status]);
        $result = $stmt->fetch();
        $status_counts[$status] = $result ? (int)$result['total'] : 0;
        
        // Revenue (all orders with this status - not just paid)
        $stmt = $db->prepare("SELECT SUM(total) as total FROM orders WHERE order_status = ?");
        $stmt->execute([$status]);
        $result = $stmt->fetch();
        $status_revenue[$status] = $result ? (float)($result['total'] ?? 0) : 0;
    }
    
    // Get recent orders (use billing_name since customers table has different structure)
    $stmt = $db->prepare("
        SELECT o.* 
        FROM orders o 
        ORDER BY o.created_at DESC 
        LIMIT 10
    ");
    $stmt->execute();
    $recent_orders = $stmt->fetchAll() ?: [];
    
    // Get top products
    $stmt = $db->prepare("
        SELECT p.*, c.name as category_name,
               (SELECT SUM(quantity) FROM order_items WHERE product_id = p.id) as total_sold
        FROM products p
        LEFT JOIN categories c ON p.category_id = c.id
        WHERE p.status = 'active'
        ORDER BY total_sold DESC
        LIMIT 5
    ");
    $stmt->execute();
    $top_products = $stmt->fetchAll() ?: [];
    
    // Get low stock products
    $stmt = $db->prepare("
        SELECT p.*, c.name as category_name
        FROM products p
        LEFT JOIN categories c ON p.category_id = c.id
        WHERE p.status = 'active' AND p.stock_quantity <= p.low_stock_alert
        ORDER BY p.stock_quantity ASC
        LIMIT 5
    ");
    $stmt->execute();
    $low_stock_products = $stmt->fetchAll() ?: [];
    
} catch (PDOException $e) {
    $error = "Database error: " . $e->getMessage();
    error_log("Admin Dashboard Error: " . $e->getMessage());
} catch (Exception $e) {
    $error = "Error: " . $e->getMessage();
    error_log("Admin Dashboard Error: " . $e->getMessage());
}

// Debug: Log variables
error_log("Dashboard Data - Products: $total_products, Orders: $total_orders, Customers: $total_customers, Revenue: $total_revenue");
error_log("Status Counts: " . print_r($status_counts, true));
error_log("Recent Orders Count: " . count($recent_orders));

include __DIR__ . '/includes/header.php';
?>

<!-- Dashboard Stats -->
<div class="row mb-4">
    <div class="col-6 col-md-3 mb-3">
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-box"></i>
            </div>
            <div class="stat-info">
                <h3><?php echo $total_products; ?></h3>
                <p>Products</p>
            </div>
        </div>
    </div>
    
    <div class="col-6 col-md-3 mb-3">
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-shopping-cart"></i>
            </div>
            <div class="stat-info">
                <h3><?php echo $total_orders; ?></h3>
                <p>Orders</p>
            </div>
        </div>
    </div>
    
    <div class="col-6 col-md-3 mb-3">
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-users"></i>
            </div>
            <div class="stat-info">
                <h3><?php echo $total_customers; ?></h3>
                <p>Customers</p>
            </div>
        </div>
    </div>
    
    <div class="col-6 col-md-3 mb-3">
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-dollar-sign"></i>
            </div>
            <div class="stat-info">
                <h3><?php echo formatPrice($total_revenue); ?></h3>
                <p>Revenue</p>
            </div>
        </div>
    </div>
</div>

<!-- Order Status Stats -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5>Order Status</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-4 col-md-2 mb-3">
                        <div class="status-card status-pending">
                            <div class="status-count"><?php echo $status_counts['pending'] ?? 0; ?></div>
                            <div class="status-label">Pending</div>
                            <div class="status-revenue"><?php echo formatPrice($status_revenue['pending'] ?? 0); ?></div>
                        </div>
                    </div>
                    <div class="col-4 col-md-2 mb-3">
                        <div class="status-card status-confirmed">
                            <div class="status-count"><?php echo $status_counts['confirmed'] ?? 0; ?></div>
                            <div class="status-label">Confirmed</div>
                            <div class="status-revenue"><?php echo formatPrice($status_revenue['confirmed'] ?? 0); ?></div>
                        </div>
                    </div>
                    <div class="col-4 col-md-2 mb-3">
                        <div class="status-card status-processing">
                            <div class="status-count"><?php echo $status_counts['processing'] ?? 0; ?></div>
                            <div class="status-label">Processing</div>
                            <div class="status-revenue"><?php echo formatPrice($status_revenue['processing'] ?? 0); ?></div>
                        </div>
                    </div>
                    <div class="col-4 col-md-2 mb-3">
                        <div class="status-card status-shipped">
                            <div class="status-count"><?php echo $status_counts['shipped'] ?? 0; ?></div>
                            <div class="status-label">Shipped</div>
                            <div class="status-revenue"><?php echo formatPrice($status_revenue['shipped'] ?? 0); ?></div>
                        </div>
                    </div>
                    <div class="col-4 col-md-2 mb-3">
                        <div class="status-card status-delivered">
                            <div class="status-count"><?php echo $status_counts['delivered'] ?? 0; ?></div>
                            <div class="status-label">Delivered</div>
                            <div class="status-revenue"><?php echo formatPrice($status_revenue['delivered'] ?? 0); ?></div>
                        </div>
                    </div>
                    <div class="col-4 col-md-2 mb-3">
                        <div class="status-card status-cancelled">
                            <div class="status-count"><?php echo $status_counts['cancelled'] ?? 0; ?></div>
                            <div class="status-label">Cancelled</div>
                            <div class="status-revenue"><?php echo formatPrice($status_revenue['cancelled'] ?? 0); ?></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Orders -->
<div class="row mb-4">
    <div class="col-12 col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5>Recent Orders</h5>
                <a href="<?php echo ADMIN_URL; ?>/orders.php" class="btn btn-sm btn-outline">View All</a>
            </div>
            <div class="card-body">
                <?php if (empty($recent_orders)): ?>
                    <p class="text-muted">No orders yet.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Order ID</th>
                                    <th>Customer</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recent_orders as $order): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($order['order_number']); ?></td>
                                        <td>
                                            <?php echo htmlspecialchars($order['billing_name'] ?? 'Guest'); ?>
                                        </td>
                                        <td><?php echo formatPrice($order['total']); ?></td>
                                        <td>
                                            <span class="badge badge-<?php echo $order['order_status']; ?>">
                                                <?php echo ucfirst($order['order_status']); ?>
                                            </span>
                                        </td>
                                        <td><?php echo date('M d, Y', strtotime($order['created_at'])); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <div class="col-12 col-lg-4">
        <div class="card">
            <div class="card-header">
                <h5>Low Stock Alert</h5>
            </div>
            <div class="card-body">
                <?php if (empty($low_stock_products)): ?>
                    <p class="text-muted">All products are in stock.</p>
                <?php else: ?>
                    <div class="list-group">
                        <?php foreach ($low_stock_products as $product): ?>
                            <a href="<?php echo ADMIN_URL; ?>/products.php?action=edit&id=<?php echo $product['id']; ?>" class="list-group-item">
                                <div class="d-flex w-100 justify-content-between">
                                    <h6 class="mb-1"><?php echo htmlspecialchars($product['name']); ?></h6>
                                    <small class="text-danger"><?php echo $product['stock_quantity']; ?> left</small>
                                </div>
                                <small class="text-muted"><?php echo htmlspecialchars($product['category_name']); ?></small>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Top Products -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5>Top Selling Products</h5>
                <a href="<?php echo ADMIN_URL; ?>/products.php" class="btn btn-sm btn-outline">View All</a>
            </div>
            <div class="card-body">
                <?php if (empty($top_products)): ?>
                    <p class="text-muted">No products yet.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Category</th>
                                    <th>Price</th>
                                    <th>Sold</th>
                                    <th>Stock</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($top_products as $product): ?>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <?php if ($product['main_image']): ?>
                                                    <img src="<?php echo SITE_URL; ?>/assets/images/products/<?php echo htmlspecialchars($product['main_image']); ?>" 
                                                         alt="<?php echo htmlspecialchars($product['name']); ?>" 
                                                         class="img-fluid rounded me-2" style="width: 40px; height: 40px; object-fit: cover;">
                                                <?php endif; ?>
                                                <span><?php echo htmlspecialchars($product['name']); ?></span>
                                            </div>
                                        </td>
                                        <td><?php echo htmlspecialchars($product['category_name']); ?></td>
                                        <td><?php echo formatPrice($product['price']); ?></td>
                                        <td><?php echo (int)($product['total_sold'] ?? 0); ?></td>
                                        <td>
                                            <?php if ($product['stock_quantity'] <= 5): ?>
                                                <span class="text-danger"><?php echo $product['stock_quantity']; ?></span>
                                            <?php else: ?>
                                                <?php echo $product['stock_quantity']; ?>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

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
