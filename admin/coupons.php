<?php
/**
 * Pearlora Jewellery - Admin Coupons Management
 */

require_once __DIR__ . '/../config/helpers.php';
require_once __DIR__ . '/includes/auth.php';

AdminAuth::requireLogin();

$action = $_GET['action'] ?? 'list';
$id = $_GET['id'] ?? 0;

// Initialize variables with default values
$coupon = null;
$coupons = [];
$error = null;

try {
    $db = getDB();
    
    if ($action === 'delete' && $id) {
        $stmt = $db->prepare("DELETE FROM coupons WHERE id = ?");
        $stmt->execute([$id]);
        header('Location: ' . ADMIN_URL . '/coupons.php?success=deleted');
        exit();
    }
    
    if ($action === 'edit' || $action === 'add') {
        if ($action === 'edit' && $id) {
            $stmt = $db->prepare("SELECT * FROM coupons WHERE id = ?");
            $stmt->execute([$id]);
            $coupon = $stmt->fetch();
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'code' => strtoupper(sanitize($_POST['code'])),
                'description' => sanitize($_POST['description']),
                'discount_type' => sanitize($_POST['discount_type']),
                'discount_value' => (float)$_POST['discount_value'],
                'min_order_amount' => (float)$_POST['min_order_amount'],
                'max_discount_amount' => !empty($_POST['max_discount_amount']) ? (float)$_POST['max_discount_amount'] : null,
                'usage_limit' => !empty($_POST['usage_limit']) ? (int)$_POST['usage_limit'] : null,
                'start_date' => !empty($_POST['start_date']) ? $_POST['start_date'] : null,
                'end_date' => !empty($_POST['end_date']) ? $_POST['end_date'] : null,
                'status' => sanitize($_POST['status'])
            ];
            
            if ($action === 'add') {
                $sql = "INSERT INTO coupons (code, description, discount_type, discount_value, min_order_amount, max_discount_amount, usage_limit, used_count, start_date, end_date, status) VALUES (?, ?, ?, ?, ?, ?, ?, 0, ?, ?, ?)";
                $stmt = $db->prepare($sql);
                $stmt->execute([
                    $data['code'], $data['description'], $data['discount_type'], $data['discount_value'],
                    $data['min_order_amount'], $data['max_discount_amount'], $data['usage_limit'],
                    $data['start_date'], $data['end_date'], $data['status']
                ]);
                header('Location: ' . ADMIN_URL . '/coupons.php?success=added');
                exit();
            } else {
                $sql = "UPDATE coupons SET code = ?, description = ?, discount_type = ?, discount_value = ?, min_order_amount = ?, max_discount_amount = ?, usage_limit = ?, start_date = ?, end_date = ?, status = ? WHERE id = ?";
                $stmt = $db->prepare($sql);
                $stmt->execute([
                    $data['code'], $data['description'], $data['discount_type'], $data['discount_value'],
                    $data['min_order_amount'], $data['max_discount_amount'], $data['usage_limit'],
                    $data['start_date'], $data['end_date'], $data['status'], $id
                ]);
                header('Location: ' . ADMIN_URL . '/coupons.php?success=updated');
                exit();
            }
        }
    }
    
    $stmt = $db->prepare("SELECT * FROM coupons ORDER BY created_at DESC");
    $stmt->execute();
    $coupons = $stmt->fetchAll() ?: [];
    
} catch (PDOException $e) {
    $error = "Database error: " . $e->getMessage();
} catch (Exception $e) {
    $error = "Error: " . $e->getMessage();
}

$page_title = ($action === 'add' ? 'Add Coupon' : ($action === 'edit' ? 'Edit Coupon' : 'Coupons')) . ' - Pearlora Admin';
include __DIR__ . '/includes/header.php';
?>

<?php if ($action === 'add' || $action === 'edit'): ?>
<div class="page-header">
    <h1><?php echo $action === 'add' ? 'Add Coupon' : 'Edit Coupon'; ?></h1>
    <a href="<?php echo ADMIN_URL; ?>/coupons.php" class="btn btn-outline">
        <i class="fas fa-arrow-left me-2"></i>Back to Coupons
    </a>
</div>

<div class="card">
    <div class="card-body">
        <form method="POST" action="">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Coupon Code *</label>
                    <input type="text" class="form-control" name="code" required 
                           value="<?php echo htmlspecialchars($coupon['code'] ?? ''); ?>"
                           style="text-transform: uppercase;">
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label">Description</label>
                    <input type="text" class="form-control" name="description" 
                           value="<?php echo htmlspecialchars($coupon['description'] ?? ''); ?>">
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Discount Type *</label>
                    <select class="form-select" name="discount_type" required>
                        <option value="percentage" <?php echo (isset($coupon) && $coupon['discount_type'] === 'percentage') ? 'selected' : ''; ?>>Percentage</option>
                        <option value="fixed" <?php echo (isset($coupon) && $coupon['discount_type'] === 'fixed') ? 'selected' : ''; ?>>Fixed Amount</option>
                    </select>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label">Discount Value *</label>
                    <input type="number" class="form-control" name="discount_value" step="0.01" required 
                           value="<?php echo htmlspecialchars($coupon['discount_value'] ?? ''); ?>">
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Minimum Order Amount</label>
                    <input type="number" class="form-control" name="min_order_amount" step="0.01" 
                           value="<?php echo htmlspecialchars($coupon['min_order_amount'] ?? 0); ?>">
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label">Maximum Discount Amount</label>
                    <input type="number" class="form-control" name="max_discount_amount" step="0.01" 
                           value="<?php echo htmlspecialchars($coupon['max_discount_amount'] ?? ''); ?>">
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Usage Limit</label>
                    <input type="number" class="form-control" name="usage_limit" 
                           value="<?php echo htmlspecialchars($coupon['usage_limit'] ?? ''); ?>"
                           placeholder="Leave empty for unlimited">
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label">Status *</label>
                    <select class="form-select" name="status" required>
                        <option value="active" <?php echo (isset($coupon) && $coupon['status'] === 'active') ? 'selected' : ''; ?>>Active</option>
                        <option value="inactive" <?php echo (isset($coupon) && $coupon['status'] === 'inactive') ? 'selected' : ''; ?>>Inactive</option>
                    </select>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Start Date</label>
                    <input type="date" class="form-control" name="start_date" 
                           value="<?php echo htmlspecialchars($coupon['start_date'] ?? ''); ?>">
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label">End Date</label>
                    <input type="date" class="form-control" name="end_date" 
                           value="<?php echo htmlspecialchars($coupon['end_date'] ?? ''); ?>">
                </div>
            </div>
            
            <button type="submit" class="btn btn-primary">
                <?php echo $action === 'add' ? 'Add Coupon' : 'Update Coupon'; ?>
            </button>
        </form>
    </div>
</div>

<?php else: ?>
<div class="page-header">
    <h1>Coupons</h1>
    <a href="<?php echo ADMIN_URL; ?>/coupons.php?action=add" class="btn btn-primary">
        <i class="fas fa-plus me-2"></i>Add Coupon
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Code</th>
                        <th>Description</th>
                        <th>Discount</th>
                        <th>Min Order</th>
                        <th>Usage</th>
                        <th>Date Range</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($coupons as $coup): ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars($coup['code']); ?></strong></td>
                            <td><?php echo htmlspecialchars($coup['description'] ?? '-'); ?></td>
                            <td>
                                <?php if ($coup['discount_type'] === 'percentage'): ?>
                                    <?php echo $coup['discount_value']; ?>%
                                <?php else: ?>
                                    <?php echo formatPrice($coup['discount_value']); ?>
                                <?php endif; ?>
                            </td>
                            <td><?php echo formatPrice($coup['min_order_amount']); ?></td>
                            <td>
                                <?php echo $coup['used_count']; ?>
                                <?php if ($coup['usage_limit']): ?>
                                    / <?php echo $coup['usage_limit']; ?>
                                <?php else: ?>
                                    / Unlimited
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($coup['start_date'] || $coup['end_date']): ?>
                                    <?php echo date('M d, Y', strtotime($coup['start_date'] ?? $coup['created_at'])); ?> - 
                                    <?php echo $coup['end_date'] ? date('M d, Y', strtotime($coup['end_date'])) : 'Ongoing'; ?>
                                <?php else: ?>
                                    -
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="badge badge-<?php echo $coup['status']; ?>">
                                    <?php echo ucfirst($coup['status']); ?>
                                </span>
                            </td>
                            <td>
                                <a href="<?php echo ADMIN_URL; ?>/coupons.php?action=edit&id=<?php echo $coup['id']; ?>" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="<?php echo ADMIN_URL; ?>/coupons.php?action=delete&id=<?php echo $coup['id']; ?>" 
                                   class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure?');">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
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
