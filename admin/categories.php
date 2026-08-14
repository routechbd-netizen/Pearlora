<?php
/**
 * Pearlora Jewellery - Admin Categories Management
 */

require_once __DIR__ . '/../config/helpers.php';
require_once __DIR__ . '/includes/auth.php';

AdminAuth::requireLogin();

$action = $_GET['action'] ?? 'list';
$id = $_GET['id'] ?? 0;

// Initialize variables with default values
$category = null;
$categories = [];
$error = null;

try {
    $db = getDB();
    
    if ($action === 'delete' && $id) {
        $stmt = $db->prepare("DELETE FROM categories WHERE id = ?");
        $stmt->execute([$id]);
        header('Location: ' . ADMIN_URL . '/categories.php?success=deleted');
        exit();
    }
    
    if ($action === 'edit' || $action === 'add') {
        if ($action === 'edit' && $id) {
            $stmt = $db->prepare("SELECT * FROM categories WHERE id = ?");
            $stmt->execute([$id]);
            $category = $stmt->fetch();
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'name' => sanitize($_POST['name']),
                'slug' => sanitize($_POST['slug']),
                'description' => sanitize($_POST['description']),
                'sort_order' => (int)$_POST['sort_order'],
                'status' => sanitize($_POST['status']),
                'meta_title' => sanitize($_POST['meta_title']),
                'meta_description' => sanitize($_POST['meta_description'])
            ];
            
            // Handle image upload
            if (isset($_FILES['image']) && $_FILES['image']['tmp_name']) {
                $upload = uploadImage($_FILES['image'], APP_ROOT . '/assets/images/categories');
                if ($upload['success']) {
                    $data['image'] = $upload['filename'];
                } else {
                    $error = $upload['message'];
                }
            }
            
            if (!$error) {
                if ($action === 'add') {
                    $sql = "INSERT INTO categories (name, slug, description, image, sort_order, status, meta_title, meta_description) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
                    $stmt = $db->prepare($sql);
                    $stmt->execute([
                        $data['name'], $data['slug'], $data['description'], 
                        $data['image'] ?? null, $data['sort_order'], $data['status'],
                        $data['meta_title'], $data['meta_description']
                    ]);
                    header('Location: ' . ADMIN_URL . '/categories.php?success=added');
                    exit();
                } else {
                    $sql = "UPDATE categories SET name = ?, slug = ?, description = ?, sort_order = ?, status = ?, meta_title = ?, meta_description = ?";
                    $params = [$data['name'], $data['slug'], $data['description'], $data['sort_order'], $data['status'], $data['meta_title'], $data['meta_description']];
                    
                    if (isset($data['image'])) {
                        $sql .= ", image = ?";
                        $params[] = $data['image'];
                    }
                    
                    $sql .= " WHERE id = ?";
                    $params[] = $id;
                    
                    $stmt = $db->prepare($sql);
                    $stmt->execute($params);
                    header('Location: ' . ADMIN_URL . '/categories.php?success=updated');
                    exit();
                }
            }
        }
    }
    
    $stmt = $db->prepare("SELECT * FROM categories ORDER BY sort_order, name");
    $stmt->execute();
    $categories = $stmt->fetchAll() ?: [];
    
} catch (PDOException $e) {
    $error = "Database error: " . $e->getMessage();
} catch (Exception $e) {
    $error = "Error: " . $e->getMessage();
}

$page_title = ($action === 'add' ? 'Add Category' : ($action === 'edit' ? 'Edit Category' : 'Categories')) . ' - Pearlora Admin';
include __DIR__ . '/includes/header.php';
?>

<?php if ($action === 'add' || $action === 'edit'): ?>
<div class="page-header">
    <h1><?php echo $action === 'add' ? 'Add Category' : 'Edit Category'; ?></h1>
    <a href="<?php echo ADMIN_URL; ?>/categories.php" class="btn btn-outline">
        <i class="fas fa-arrow-left me-2"></i>Back to Categories
    </a>
</div>

<div class="card">
    <div class="card-body">
        <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="POST" action="" enctype="multipart/form-data">
            <div class="mb-3">
                <label class="form-label">Category Name *</label>
                <input type="text" class="form-control" name="name" required 
                       value="<?php echo htmlspecialchars($category['name'] ?? ''); ?>"
                       oninput="generateSlug(this.value, 'slug')">
            </div>
            
            <div class="mb-3">
                <label class="form-label">Slug *</label>
                <input type="text" class="form-control" name="slug" required 
                       value="<?php echo htmlspecialchars($category['slug'] ?? ''); ?>">
            </div>
            
            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea class="form-control" name="description" rows="4"><?php echo htmlspecialchars($category['description'] ?? ''); ?></textarea>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Category Image</label>
                <input type="file" class="form-control" name="image" accept="image/*">
                <?php if (isset($category) && $category['image']): ?>
                    <img src="<?php echo SITE_URL; ?>/assets/images/categories/<?php echo htmlspecialchars($category['image']); ?>" 
                         class="img-fluid mt-2" style="max-height: 100px;">
                <?php endif; ?>
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Sort Order</label>
                    <input type="number" class="form-control" name="sort_order" 
                           value="<?php echo htmlspecialchars($category['sort_order'] ?? 0); ?>">
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label">Status *</label>
                    <select class="form-select" name="status" required>
                        <option value="active" <?php echo (isset($category) && $category['status'] === 'active') ? 'selected' : ''; ?>>Active</option>
                        <option value="inactive" <?php echo (isset($category) && $category['status'] === 'inactive') ? 'selected' : ''; ?>>Inactive</option>
                    </select>
                </div>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Meta Title</label>
                <input type="text" class="form-control" name="meta_title" 
                       value="<?php echo htmlspecialchars($category['meta_title'] ?? ''); ?>">
            </div>
            
            <div class="mb-3">
                <label class="form-label">Meta Description</label>
                <textarea class="form-control" name="meta_description" rows="3"><?php echo htmlspecialchars($category['meta_description'] ?? ''); ?></textarea>
            </div>
            
            <button type="submit" class="btn btn-primary">
                <?php echo $action === 'add' ? 'Add Category' : 'Update Category'; ?>
            </button>
        </form>
    </div>
</div>

<?php else: ?>
<div class="page-header">
    <h1>Categories</h1>
    <a href="<?php echo ADMIN_URL; ?>/categories.php?action=add" class="btn btn-primary">
        <i class="fas fa-plus me-2"></i>Add Category
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Slug</th>
                        <th>Sort Order</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($categories as $cat): ?>
                        <tr>
                            <td>
                                <?php if ($cat['image']): ?>
                                    <img src="<?php echo SITE_URL; ?>/assets/images/categories/<?php echo htmlspecialchars($cat['image']); ?>" 
                                         alt="<?php echo htmlspecialchars($cat['name']); ?>" 
                                         class="img-fluid rounded" style="width: 50px; height: 50px; object-fit: cover;">
                                <?php else: ?>
                                    <div class="bg-light rounded d-flex align-items-center justify-content-center" 
                                         style="width: 50px; height: 50px;">
                                        <i class="fas fa-image text-muted"></i>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td><strong><?php echo htmlspecialchars($cat['name']); ?></strong></td>
                            <td><?php echo htmlspecialchars($cat['slug']); ?></td>
                            <td><?php echo $cat['sort_order']; ?></td>
                            <td>
                                <span class="badge badge-<?php echo $cat['status']; ?>">
                                    <?php echo ucfirst($cat['status']); ?>
                                </span>
                            </td>
                            <td>
                                <a href="<?php echo ADMIN_URL; ?>/categories.php?action=edit&id=<?php echo $cat['id']; ?>" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="<?php echo ADMIN_URL; ?>/categories.php?action=delete&id=<?php echo $cat['id']; ?>" 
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

<script>
function generateSlug(text, targetId) {
    const slug = text.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    document.getElementById(targetId).value = slug;
}
</script>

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
