<?php
/**
 * Pearlora Jewellery - Admin Customers Management
 */

require_once __DIR__ . '/../config/helpers.php';
require_once __DIR__ . '/includes/auth.php';

AdminAuth::requireLogin();

$action = $_GET['action'] ?? 'list';
$id = $_GET['id'] ?? 0;

// Initialize variables with default values
$customer = null;
$customer_orders = [];
$customers = [];
$pagination = ['total_pages' => 1, 'has_prev' => false, 'has_next' => false];
$error = null;

try {
    $db = getDB();
    
    if ($action === 'view' && $id) {
        $stmt = $db->prepare("SELECT * FROM customers WHERE id = ?");
        $stmt->execute([$id]);
        $customer = $stmt->fetch();
        
        if ($customer) {
            // Get customer orders
            $stmt = $db->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC LIMIT 10");
            $stmt->execute([$id]);
            $customer_orders = $stmt->fetchAll() ?: [];
        } else {
            $customer_orders = [];
        }
        
        // Handle status update
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
            $status = sanitize($_POST['status']);
            $stmt = $db->prepare("UPDATE customers SET status = ? WHERE id = ?");
            $stmt->execute([$status, $id]);
            header('Location: ' . ADMIN_URL . '/customers.php?action=view&id=' . $id . '&success=updated');
            exit();
        }
    }
    
    // Get customers list
    $page = isset($_GET['p']) ? max(1, (int)$_GET['p']) : 1;
    $per_page = 20;
    $offset = ($page - 1) * $per_page;
    
    $where = ["1=1"];
    $params = [];
    
    if (isset($_GET['status']) && $_GET['status']) {
        $where[] = "status = ?";
        $params[] = sanitize($_GET['status']);
    }
    
    if (isset($_GET['search']) && $_GET['search']) {
        $where[] = "(name LIKE ? OR email LIKE ? OR phone LIKE ?)";
        $search_term = "%" . sanitize($_GET['search']) . "%";
        $params[] = $search_term;
        $params[] = $search_term;
        $params[] = $search_term;
    }
    
    $where_clause = implode(' AND ', $where);
    
    // Get total count
    $stmt = $db->prepare("SELECT COUNT(*) as total FROM customers WHERE $where_clause");
    $stmt->execute($params);
    $result = $stmt->fetch();
    $total = $result ? (int)$result['total'] : 0;
    
    // Get customers
    $sql = "SELECT * FROM customers WHERE $where_clause ORDER BY created_at DESC LIMIT $per_page OFFSET $offset";
    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    $customers = $stmt->fetchAll() ?: [];
    
    $pagination = paginate($total, $per_page, $page);
    
} catch (PDOException $e) {
    $error = "Database error: " . $e->getMessage();
} catch (Exception $e) {
    $error = "Error: " . $e->getMessage();
}

$page_title = ($action === 'view' ? 'Customer Details' : 'Customers') . ' - Pearlora Admin';
include __DIR__ . '/includes/header.php';
?>

<?php if ($action === 'view' && $customer): ?>
<div class="page-header">
    <h1>Customer Details</h1>
    <a href="<?php echo ADMIN_URL; ?>/customers.php" class="btn btn-outline">
        <i class="fas fa-arrow-left me-2"></i>Back to Customers
    </a>
</div>

<div class="row">
    <div class="col-lg-8">
        <!-- Customer Information -->
        <div class="card mb-4">
            <div class="card-header">
                <h5>Customer Information</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Name:</strong> <?php echo htmlspecialchars($customer['first_name'] . ' ' . $customer['last_name']); ?></p>
                        <p><strong>Email:</strong> <?php echo htmlspecialchars($customer['email']); ?></p>
                        <p><strong>Phone:</strong> <?php echo htmlspecialchars($customer['phone']); ?></p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Status:</strong> 
                            <span class="badge badge-<?php echo $customer['status']; ?>">
                                <?php echo ucfirst($customer['status']); ?>
                            </span>
                        </p>
                        <p><strong>Email Verified:</strong> <?php echo $customer['email_verified'] ? 'Yes' : 'No'; ?></p>
                        <p><strong>Joined:</strong> <?php echo date('M d, Y', strtotime($customer['created_at'])); ?></p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Order History -->
        <div class="card">
            <div class="card-header">
                <h5>Order History</h5>
            </div>
            <div class="card-body">
                <?php if (empty($customer_orders)): ?>
                    <p class="text-muted">No orders yet.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Order ID</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($customer_orders as $order): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($order['order_number']); ?></td>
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
    
    <div class="col-lg-4">
        <!-- Status Update -->
        <div class="card">
            <div class="card-header">
                <h5>Update Status</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="">
                    <input type="hidden" name="update_status" value="1">
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select class="form-select" name="status">
                            <option value="active" <?php echo $customer['status'] === 'active' ? 'selected' : ''; ?>>Active</option>
                            <option value="inactive" <?php echo $customer['status'] === 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                            <option value="blocked" <?php echo $customer['status'] === 'blocked' ? 'selected' : ''; ?>>Blocked</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary">Update Status</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php else: ?>
<div class="page-header">
    <h1>Customers</h1>
</div>

<div class="card">
    <div class="card-body">
        <!-- Filters -->
        <form method="GET" action="" class="row g-3 mb-4">
            <div class="col-md-4">
                <input type="text" class="form-control" name="search" placeholder="Search..." 
                       value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>">
            </div>
            <div class="col-md-4">
                <select class="form-select" name="status">
                    <option value="">All Status</option>
                    <option value="active" <?php echo (isset($_GET['status']) && $_GET['status'] === 'active') ? 'selected' : ''; ?>>Active</option>
                    <option value="inactive" <?php echo (isset($_GET['status']) && $_GET['status'] === 'inactive') ? 'selected' : ''; ?>>Inactive</option>
                    <option value="blocked" <?php echo (isset($_GET['status']) && $_GET['status'] === 'blocked') ? 'selected' : ''; ?>>Blocked</option>
                </select>
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-primary">Filter</button>
                <a href="<?php echo ADMIN_URL; ?>/customers.php" class="btn btn-outline">Clear</a>
            </div>
        </form>
        
        <!-- Customers Table -->
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Status</th>
                        <th>Joined</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($customers as $cust): ?>
                        <tr>
                            <td>
                                <strong><?php echo htmlspecialchars($cust['first_name'] . ' ' . $cust['last_name']); ?></strong>
                            </td>
                            <td><?php echo htmlspecialchars($cust['email']); ?></td>
                            <td><?php echo htmlspecialchars($cust['phone']); ?></td>
                            <td>
                                <span class="badge badge-<?php echo $cust['status']; ?>">
                                    <?php echo ucfirst($cust['status']); ?>
                                </span>
                            </td>
                            <td><?php echo date('M d, Y', strtotime($cust['created_at'])); ?></td>
                            <td>
                                <a href="<?php echo ADMIN_URL; ?>/customers.php?action=view&id=<?php echo $cust['id']; ?>" class="btn btn-sm btn-outline-primary">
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
