<?php
/**
 * Pearlora Jewellery - Admin Profile Settings
 */

require_once __DIR__ . '/../config/helpers.php';
require_once __DIR__ . '/includes/auth.php';

AdminAuth::requireLogin();

$page_title = 'My Profile - Pearlora Admin';

$admin = AdminAuth::getCurrentAdmin();
$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $db = getDB();
        
        $full_name = sanitize($_POST['full_name']);
        $email = sanitize($_POST['email']);
        $current_password = $_POST['current_password'] ?? '';
        $new_password = $_POST['new_password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';
        
        // Update basic info
        $stmt = $db->prepare("UPDATE admins SET full_name = ?, email = ? WHERE id = ?");
        $stmt->execute([$full_name, $email, $admin['id']]);
        
        // Update password if provided
        if ($current_password && $new_password) {
            // Verify current password
            $stmt = $db->prepare("SELECT password FROM admins WHERE id = ?");
            $stmt->execute([$admin['id']]);
            $admin_data = $stmt->fetch();
            
            if (password_verify($current_password, $admin_data['password'])) {
                if ($new_password === $confirm_password) {
                    $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                    $stmt = $db->prepare("UPDATE admins SET password = ? WHERE id = ?");
                    $stmt->execute([$hashed_password, $admin['id']]);
                    $success = 'Profile updated successfully';
                } else {
                    $error = 'New passwords do not match';
                }
            } else {
                $error = 'Current password is incorrect';
            }
        } else {
            $success = 'Profile updated successfully';
        }
        
        // Refresh admin data
        $admin = AdminAuth::getCurrentAdmin();
        
    } catch (PDOException $e) {
        $error = "Database error: " . $e->getMessage();
    }
}

include __DIR__ . '/includes/header.php';
?>

<div class="page-header">
    <h1>My Profile</h1>
</div>

<div class="card">
    <div class="card-body">
        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <h5 class="mb-3">Profile Information</h5>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Full Name</label>
                    <input type="text" class="form-control" name="full_name" 
                           value="<?php echo htmlspecialchars($admin['full_name'] ?? ''); ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" class="form-control" name="email" 
                           value="<?php echo htmlspecialchars($admin['email'] ?? ''); ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" class="form-control" value="<?php echo htmlspecialchars($admin['username'] ?? ''); ?>" readonly>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Role</label>
                    <input type="text" class="form-control" value="<?php echo ucfirst($admin['role'] ?? 'admin'); ?>" readonly>
                </div>
            </div>
            
            <hr class="my-4">
            
            <h5 class="mb-3">Change Password</h5>
            <p class="text-muted mb-3">Leave blank if you don't want to change your password</p>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label">Current Password</label>
                    <input type="password" class="form-control" name="current_password">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">New Password</label>
                    <input type="password" class="form-control" name="new_password">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Confirm New Password</label>
                    <input type="password" class="form-control" name="confirm_password">
                </div>
            </div>
            
            <button type="submit" class="btn btn-primary mt-4">Update Profile</button>
        </form>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
