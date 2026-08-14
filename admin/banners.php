<?php
/**
 * Pearlora Jewellery - Admin Banners Management
 */

require_once __DIR__ . '/../config/helpers.php';
require_once __DIR__ . '/includes/auth.php';

AdminAuth::requireLogin();

$action = $_GET['action'] ?? 'list';
$id = $_GET['id'] ?? 0;

// Initialize variables with default values
$banner = null;
$banners = [];
$error = null;

try {
    $db = getDB();
    
    if ($action === 'delete' && $id) {
        $stmt = $db->prepare("DELETE FROM banners WHERE id = ?");
        $stmt->execute([$id]);
        header('Location: ' . ADMIN_URL . '/banners.php?success=deleted');
        exit();
    }
    
    if ($action === 'edit' || $action === 'add') {
        if ($action === 'edit' && $id) {
            $stmt = $db->prepare("SELECT * FROM banners WHERE id = ?");
            $stmt->execute([$id]);
            $banner = $stmt->fetch();
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'title' => sanitize($_POST['title']),
                'status' => sanitize($_POST['status'])
            ];
            
            // Handle image upload
            if (isset($_FILES['image']) && $_FILES['image']['tmp_name']) {
                $upload = uploadImage($_FILES['image'], APP_ROOT . '/assets/images/banners');
                if ($upload['success']) {
                    $data['image'] = $upload['filename'];
                } else {
                    $error = $upload['message'];
                }
            }

            // Don't proceed if there's an error
            if ($error) {
                // Error will be displayed in the form
            } elseif ($action === 'add') {
                if (empty($data['image'])) {
                    $error = 'Banner image is required';
                } else {
                    $sql = "INSERT INTO banners (title, image, status) VALUES (?, ?, ?)";
                    $stmt = $db->prepare($sql);
                    $stmt->execute([
                        $data['title'], $data['image'],
                        $data['status']
                    ]);
                    header('Location: ' . ADMIN_URL . '/banners.php?success=added');
                    exit();
                }
            } else {
                $sql = "UPDATE banners SET title = ?, status = ?";
                $params = [$data['title'], $data['status']];

                if (isset($data['image'])) {
                    $sql .= ", image = ?";
                    $params[] = $data['image'];
                }

                $sql .= " WHERE id = ?";
                $params[] = $id;

                $stmt = $db->prepare($sql);
                $stmt->execute($params);
                header('Location: ' . ADMIN_URL . '/banners.php?success=updated');
                exit();
            }
        }
    }
    
    $stmt = $db->prepare("SELECT * FROM banners ORDER BY id DESC");
    $stmt->execute();
    $banners = $stmt->fetchAll() ?: [];
    
} catch (PDOException $e) {
    $error = "Database error: " . $e->getMessage();
} catch (Exception $e) {
    $error = "Error: " . $e->getMessage();
}

$page_title = ($action === 'add' ? 'Add Banner' : ($action === 'edit' ? 'Edit Banner' : 'Banners')) . ' - Pearlora Admin';
include __DIR__ . '/includes/header.php';
?>

<?php if ($action === 'add' || $action === 'edit'): ?>
<div class="page-header">
    <h1><?php echo $action === 'add' ? 'Add Banner' : 'Edit Banner'; ?></h1>
    <a href="<?php echo ADMIN_URL; ?>/banners.php" class="btn btn-outline">
        <i class="fas fa-arrow-left me-2"></i>Back to Banners
    </a>
</div>

<div class="card">
    <div class="card-body">
        <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        <form method="POST" action="" enctype="multipart/form-data">
            <div class="mb-3">
                <label class="form-label">Title</label>
                <input type="text" class="form-control" name="title"
                       value="<?php echo htmlspecialchars($banner['title'] ?? ''); ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Banner Image <?php echo $action === 'add' ? '*' : '(Leave empty to keep current)'; ?></label>
                <input type="file" class="form-control" name="image" accept="image/*" <?php echo $action === 'add' ? 'required' : ''; ?>>
                <?php if (isset($banner) && $banner['image']): ?>
                    <img src="<?php echo SITE_URL; ?>/assets/images/banners/<?php echo htmlspecialchars($banner['image']); ?>"
                         class="img-fluid mt-2" style="max-height: 200px;">
                <?php endif; ?>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Status *</label>
                    <select class="form-select" name="status" required>
                        <option value="active" <?php echo (isset($banner) && $banner['status'] === 'active') ? 'selected' : ''; ?>>Active</option>
                        <option value="inactive" <?php echo (isset($banner) && $banner['status'] === 'inactive') ? 'selected' : ''; ?>>Inactive</option>
                    </select>
                </div>
            </div>

            <button type="submit" class="btn btn-primary">
                <?php echo $action === 'add' ? 'Add Banner' : 'Update Banner'; ?>
            </button>
        </form>
    </div>
</div>

<?php else: ?>
<div class="page-header">
    <h1>Banners</h1>
    <a href="<?php echo ADMIN_URL; ?>/banners.php?action=add" class="btn btn-primary">
        <i class="fas fa-plus me-2"></i>Add Banner
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Title</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($banners as $ban): ?>
                        <tr>
                            <td>
                                <?php if ($ban['image']): ?>
                                    <img src="<?php echo SITE_URL; ?>/assets/images/banners/<?php echo htmlspecialchars($ban['image']); ?>" 
                                         alt="<?php echo htmlspecialchars($ban['title']); ?>" 
                                         class="img-fluid rounded" style="width: 100px; height: 50px; object-fit: cover;">
                                <?php else: ?>
                                    <div class="bg-light rounded d-flex align-items-center justify-content-center" 
                                         style="width: 100px; height: 50px;">
                                        <i class="fas fa-image text-muted"></i>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td><strong><?php echo htmlspecialchars($ban['title']); ?></strong></td>
                            <td>
                                <span class="badge badge-<?php echo $ban['status']; ?>">
                                    <?php echo ucfirst($ban['status']); ?>
                                </span>
                            </td>
                            <td>
                                <a href="<?php echo ADMIN_URL; ?>/banners.php?action=edit&id=<?php echo $ban['id']; ?>" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="<?php echo ADMIN_URL; ?>/banners.php?action=delete&id=<?php echo $ban['id']; ?>" 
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
