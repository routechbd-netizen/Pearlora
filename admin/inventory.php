<?php
/**
 * Pearlora Jewellery - Admin Inventory Management
 */

require_once __DIR__ . '/includes/auth.php';

AdminAuth::requireLogin();

$page_title = 'Inventory - Pearlora Admin';

$products = [];
$error = null;

try {
    $db = getDB();
    
    // Get all products with inventory data
    $stmt = $db->prepare("
        SELECT p.*, c.name as category_name,
               (SELECT SUM(quantity) FROM order_items WHERE product_id = p.id) as total_sold
        FROM products p
        LEFT JOIN categories c ON p.category_id = c.id
        ORDER BY p.id DESC
    ");
    $stmt->execute();
    $products = $stmt->fetchAll() ?: [];
    
    // Calculate inventory statistics
    $total_products = count($products);
    $total_investment = 0;
    $total_revenue = 0;
    $total_profit = 0;
    $total_loss = 0;
    $low_stock_count = 0;
    $out_of_stock_count = 0;
    $loss_products = [];
    
    foreach ($products as $product) {
        $buying_price = $product['buying_price'] ?? 0;
        $selling_price = $product['price'] ?? 0;
        $quantity = $product['stock_quantity'] ?? 0;
        $sold = $product['total_sold'] ?? 0;
        
        $investment = $buying_price * $quantity;
        $revenue = $selling_price * $sold;
        $profit = ($selling_price - $buying_price) * $sold;
        
        $total_investment += $investment;
        $total_revenue += $revenue;
        $total_profit += $profit;
        
        if ($profit < 0) {
            $total_loss += abs($profit);
            $loss_products[] = [
                'product' => $product,
                'loss' => $profit
            ];
        }
        
        if ($quantity <= 0) {
            $out_of_stock_count++;
        } elseif ($quantity <= 5) {
            $low_stock_count++;
        }
    }
    
} catch (PDOException $e) {
    $error = "Database error: " . $e->getMessage();
}

// Handle stock update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_stock'])) {
    try {
        $db = getDB();
        
        foreach ($_POST['stock'] as $product_id => $quantity) {
            $quantity = (int)$quantity;
            $buying_price = (float)($_POST['buying_price'][$product_id] ?? 0);
            
            $stmt = $db->prepare("UPDATE products SET stock_quantity = ?, buying_price = ? WHERE id = ?");
            $stmt->execute([$quantity, $buying_price, $product_id]);
        }
        
        header('Location: ' . ADMIN_URL . '/inventory.php?success=updated');
        exit();
    } catch (PDOException $e) {
        $error = "Update failed: " . $e->getMessage();
    }
}

include __DIR__ . '/includes/header.php';
?>

<div class="page-header">
    <h1>Inventory Management</h1>
    <p>Track stock, buying price, selling price, and profit/loss</p>
</div>

<?php if ($error): ?>
    <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>

<?php if (isset($_GET['success'])): ?>
    <div class="alert alert-success">Inventory updated successfully!</div>
<?php endif; ?>

<!-- Inventory Statistics -->
<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-box"></i>
            </div>
            <div class="stat-info">
                <h3><?php echo $total_products; ?></h3>
                <p>Total Products</p>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-money-bill-wave"></i>
            </div>
            <div class="stat-info">
                <h3><?php echo formatPrice($total_investment); ?></h3>
                <p>Total Investment</p>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stat-card">
            <div class="stat-icon text-success">
                <i class="fas fa-chart-line"></i>
            </div>
            <div class="stat-info">
                <h3><?php echo formatPrice($total_revenue); ?></h3>
                <p>Total Revenue</p>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stat-card">
            <div class="stat-icon text-success">
                <i class="fas fa-chart-pie"></i>
            </div>
            <div class="stat-info">
                <h3><?php echo formatPrice($total_profit); ?></h3>
                <p>Total Profit</p>
            </div>
        </div>
    </div>
</div>

<!-- Loss Section -->
<?php if ($total_loss > 0): ?>
<div class="row mb-4">
    <div class="col-12">
        <div class="card border-danger">
            <div class="card-header bg-danger text-white">
                <h5 class="mb-0"><i class="fas fa-exclamation-triangle me-2"></i>Loss Products</h5>
            </div>
            <div class="card-body">
                <div class="alert alert-danger">
                    <strong>Total Loss:</strong> <?php echo formatPrice($total_loss); ?>
                </div>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Buying Price</th>
                                <th>Selling Price</th>
                                <th>Sold</th>
                                <th>Loss Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($loss_products as $item): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($item['product']['name']); ?></td>
                                    <td><?php echo formatPrice($item['product']['buying_price'] ?? 0); ?></td>
                                    <td><?php echo formatPrice($item['product']['price'] ?? 0); ?></td>
                                    <td><?php echo $item['product']['total_sold'] ?? 0; ?></td>
                                    <td class="text-danger"><?php echo formatPrice($item['loss']); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>
</div>

<!-- Stock Alerts -->
<div class="row mb-4">
    <div class="col-md-6">
        <div class="alert alert-warning">
            <i class="fas fa-exclamation-triangle me-2"></i>
            <strong>Low Stock:</strong> <?php echo $low_stock_count; ?> products (≤5 items)
        </div>
    </div>
    <div class="col-md-6">
        <div class="alert alert-danger">
            <i class="fas fa-times-circle me-2"></i>
            <strong>Out of Stock:</strong> <?php echo $out_of_stock_count; ?> products
        </div>
    </div>
</div>

<!-- Inventory Table -->
<div class="card">
    <div class="card-header">
        <h5>Inventory Details</h5>
    </div>
    <div class="card-body">
        <form method="POST" action="">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Category</th>
                            <th>Buying Price</th>
                            <th>Selling Price</th>
                            <th>Stock Qty</th>
                            <th>Total Sold</th>
                            <th>Investment</th>
                            <th>Revenue</th>
                            <th>Profit/Loss</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($products as $product): ?>
                            <?php
                                $buying_price = $product['buying_price'] ?? 0;
                                $selling_price = $product['price'] ?? 0;
                                $quantity = $product['stock_quantity'] ?? 0;
                                $sold = $product['total_sold'] ?? 0;
                                
                                $investment = $buying_price * $quantity;
                                $revenue = $selling_price * $sold;
                                $profit = ($selling_price - $buying_price) * $sold;
                                $profit_margin = $selling_price > 0 ? (($selling_price - $buying_price) / $selling_price) * 100 : 0;
                            ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="<?php echo SITE_URL; ?>/assets/images/products/<?php echo htmlspecialchars($product['main_image'] ?? 'placeholder.jpg'); ?>" 
                                             alt="" style="width: 40px; height: 40px; object-fit: cover; margin-right: 10px;">
                                        <div>
                                            <strong><?php echo htmlspecialchars($product['name']); ?></strong>
                                            <br><small>ID: <?php echo $product['id']; ?></small>
                                        </div>
                                    </div>
                                </td>
                                <td><?php echo htmlspecialchars($product['category_name'] ?? 'Uncategorized'); ?></td>
                                <td>
                                    <input type="number" step="0.01" class="form-control form-control-sm" 
                                           name="buying_price[<?php echo $product['id']; ?>]"
                                           value="<?php echo $buying_price; ?>"
                                           style="width: 100px;">
                                </td>
                                <td><?php echo formatPrice($selling_price); ?></td>
                                <td>
                                    <input type="number" class="form-control form-control-sm" 
                                           name="stock[<?php echo $product['id']; ?>]"
                                           value="<?php echo $quantity; ?>"
                                           style="width: 80px;">
                                </td>
                                <td><?php echo $sold; ?></td>
                                <td><?php echo formatPrice($investment); ?></td>
                                <td><?php echo formatPrice($revenue); ?></td>
                                <td class="<?php echo $profit >= 0 ? 'text-success' : 'text-danger'; ?>">
                                    <?php echo formatPrice($profit); ?>
                                    <br><small><?php echo number_format($profit_margin, 1); ?>%</small>
                                </td>
                                <td>
                                    <?php if ($quantity <= 0): ?>
                                        <span class="badge badge-danger">Out of Stock</span>
                                    <?php elseif ($quantity <= 5): ?>
                                        <span class="badge badge-warning">Low Stock</span>
                                    <?php else: ?>
                                        <span class="badge badge-success">In Stock</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            
            <button type="submit" name="update_stock" class="btn btn-primary mt-3">
                <i class="fas fa-save me-2"></i>Update Inventory
            </button>
        </form>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
