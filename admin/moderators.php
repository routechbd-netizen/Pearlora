<?php
/**
 * Pearlora Jewellery - Admin Moderators Management
 */

require_once __DIR__ . '/../config/helpers.php';
require_once __DIR__ . '/includes/auth.php';

// Check if admin is logged in
AdminAuth::requireLogin();

$action = $_GET['action'] ?? 'list';
$id = $_GET['id'] ?? null;

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $_SESSION['flash_message'] = [
            'type' => 'danger',
            'message' => 'Invalid CSRF token.'
        ];
        redirect(ADMIN_URL . '/moderators.php');
    }
    
    try {
        $db = getDB();
        
        if ($action === 'add' || $action === 'edit') {
            $username = sanitize($_POST['username']);
            $email = sanitize($_POST['email']);
            $full_name = sanitize($_POST['full_name']);
            $status = sanitize($_POST['status']);
            $permissions = isset($_POST['permissions']) ? json_encode($_POST['permissions']) : null;
            
            if ($action === 'add') {
                $password = $_POST['password'];
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                
                $stmt = $db->prepare("
                    INSERT INTO moderators (username, email, password, full_name, status, permissions)
                    VALUES (?, ?, ?, ?, ?, ?)
                ");
                $stmt->execute([$username, $email, $hashed_password, $full_name, $status, $permissions]);
                
                $_SESSION['flash_message'] = [
                    'type' => 'success',
                    'message' => 'Moderator added successfully!'
                ];
            } else {
                // Edit existing moderator
                $update_fields = "username = ?, email = ?, full_name = ?, status = ?, permissions = ?";
                $params = [$username, $email, $full_name, $status, $permissions];
                
                // Update password if provided
                if (!empty($_POST['password'])) {
                    $hashed_password = password_hash($_POST['password'], PASSWORD_DEFAULT);
                    $update_fields .= ", password = ?";
                    $params[] = $hashed_password;
                }
                
                $params[] = $id;
                
                $stmt = $db->prepare("UPDATE moderators SET $update_fields WHERE id = ?");
                $stmt->execute($params);
                
                $_SESSION['flash_message'] = [
                    'type' => 'success',
                    'message' => 'Moderator updated successfully!'
                ];
            }
            
            redirect(ADMIN_URL . '/moderators.php');
            
        } elseif ($action === 'delete' && $id) {
            $stmt = $db->prepare("DELETE FROM moderators WHERE id = ?");
            $stmt->execute([$id]);
            
            $_SESSION['flash_message'] = [
                'type' => 'success',
                'message' => 'Moderator deleted successfully!'
            ];
            redirect(ADMIN_URL . '/moderators.php');
        }
        
    } catch (PDOException $e) {
        $_SESSION['flash_message'] = [
            'type' => 'danger',
            'message' => 'Database error: ' . $e->getMessage()
        ];
    }
}

// Fetch moderator data for edit
$moderator = null;
if ($action === 'edit' && $id) {
    try {
        $db = getDB();
        $stmt = $db->prepare("SELECT * FROM moderators WHERE id = ?");
        $stmt->execute([$id]);
        $moderator = $stmt->fetch();
    } catch (PDOException $e) {
        $_SESSION['flash_message'] = [
            'type' => 'danger',
            'message' => 'Error fetching moderator data.'
        ];
    }
}

// Fetch all moderators for list view
$moderators = [];
try {
    $db = getDB();
    $stmt = $db->query("SELECT * FROM moderators ORDER BY created_at DESC");
    $moderators = $stmt->fetchAll();
} catch (PDOException $e) {
    // Table might not exist
    error_log("Error fetching moderators: " . $e->getMessage());
    $_SESSION['flash_message'] = [
        'type' => 'warning',
        'message' => 'Moderators table may not exist. Run setup_moderators.php first.'
    ];
}

$page_title = $action === 'add' ? 'Add Moderator' : ($action === 'edit' ? 'Edit Moderator' : 'Moderators');

include __DIR__ . '/includes/header.php';
?>

<?php if ($action === 'list'): ?>
<!-- Moderators List -->
<div class="page-header">
    <h1>Moderators</h1>
    <a href="<?php echo ADMIN_URL; ?>/moderators.php?action=add" class="btn btn-primary">
        <i class="fas fa-plus me-2"></i>Add Moderator
    </a>
</div>
    <p class="text-info">
                <a href="<?php echo SITE_URL; ?>/check_moderators_table.php" target="_blank">
                    Check/Create moderators table
                </a>
            </p>
        
<div class="card">
    <div class="card-body">
        <?php if (empty($moderators)): ?>
            <p class="text-muted">No moderators found.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Full Name</th>
                            <th>Status</th>
                            <th>Last Login</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($moderators as $mod): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($mod['username']); ?></td>
                                <td><?php echo htmlspecialchars($mod['email']); ?></td>
                                <td><?php echo htmlspecialchars($mod['full_name'] ?? '-'); ?></td>
                                <td>
                                    <span class="badge badge-<?php echo $mod['status']; ?>">
                                        <?php echo ucfirst($mod['status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <?php echo $mod['last_login'] ? date('M d, Y H:i', strtotime($mod['last_login'])) : 'Never'; ?>
                                </td>
                                <td>
                                    <a href="<?php echo ADMIN_URL; ?>/moderators.php?action=edit&id=<?php echo $mod['id']; ?>" 
                                       class="btn btn-sm btn-outline">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="<?php echo ADMIN_URL; ?>/moderators.php?action=delete&id=<?php echo $mod['id']; ?>" 
                                       class="btn btn-sm btn-outline"
                                       onclick="return confirm('Are you sure you want to delete this moderator?')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php else: ?>
<!-- Add/Edit Moderator Form -->
<div class="page-header">
    <h1><?php echo $page_title; ?></h1>
    <a href="<?php echo ADMIN_URL; ?>/moderators.php" class="btn btn-outline">
        <i class="fas fa-arrow-left me-2"></i>Back
    </a>
</div>

<div class="card">
    <div class="card-body">
        <form method="POST" action="">
            <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
            
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Username *</label>
                        <input type="text" name="username" class="form-control" required
                               value="<?php echo htmlspecialchars($moderator['username'] ?? ''); ?>">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Email *</label>
                        <input type="email" name="email" class="form-control" required
                               value="<?php echo htmlspecialchars($moderator['email'] ?? ''); ?>">
                    </div>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="full_name" class="form-control"
                               value="<?php echo htmlspecialchars($moderator['full_name'] ?? ''); ?>">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="active" <?php echo ($moderator['status'] ?? '') === 'active' ? 'selected' : ''; ?>>Active</option>
                            <option value="inactive" <?php echo ($moderator['status'] ?? '') === 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Password <?php echo $action === 'edit' ? '(leave blank to keep current)' : '*'; ?></label>
                <input type="password" name="password" class="form-control" <?php echo $action === 'add' ? 'required' : ''; ?>>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Permissions</label>
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="permissions[]" value="view_orders" id="perm_orders"
                                   <?php echo $moderator && strpos($moderator['permissions'] ?? '', 'view_orders') !== false ? 'checked' : ''; ?>>
                            <label class="form-check-label" for="perm_orders">View Orders</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="permissions[]" value="edit_orders" id="perm_edit_orders"
                                   <?php echo $moderator && strpos($moderator['permissions'] ?? '', 'edit_orders') !== false ? 'checked' : ''; ?>>
                            <label class="form-check-label" for="perm_edit_orders">Edit Orders</label>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="permissions[]" value="view_products" id="perm_products"
                                   <?php echo $moderator && strpos($moderator['permissions'] ?? '', 'view_products') !== false ? 'checked' : ''; ?>>
                            <label class="form-check-label" for="perm_products">View Products</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="permissions[]" value="edit_products" id="perm_edit_products"
                                   <?php echo $moderator && strpos($moderator['permissions'] ?? '', 'edit_products') !== false ? 'checked' : ''; ?>>
                            <label class="form-check-label" for="perm_edit_products">Edit Products</label>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="permissions[]" value="view_customers" id="perm_customers"
                                   <?php echo $moderator && strpos($moderator['permissions'] ?? '', 'view_customers') !== false ? 'checked' : ''; ?>>
                            <label class="form-check-label" for="perm_customers">View Customers</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="permissions[]" value="view_reports" id="perm_reports"
                                   <?php echo $moderator && strpos($moderator['permissions'] ?? '', 'view_reports') !== false ? 'checked' : ''; ?>>
                            <label class="form-check-label" for="perm_reports">View Reports</label>
                        </div>
                    </div>
                </div>
            </div>
            
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save me-2"></i><?php echo $action === 'add' ? 'Add Moderator' : 'Update Moderator'; ?>
            </button>
        </form>
    </div>
</div>
<?php endif; ?>

<?php include __DIR__ . '/includes/footer.php'; ?>
