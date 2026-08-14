<?php
/**
 * Pearlora Jewellery - Admin Testimonials Management
 */

require_once __DIR__ . '/../config/helpers.php';
require_once __DIR__ . '/includes/auth.php';

AdminAuth::requireLogin();

$action = $_GET['action'] ?? 'list';
$id = $_GET['id'] ?? 0;

// Initialize variables with default values
$testimonial = null;
$testimonials = [];
$error = null;

try {
    $db = getDB();
    
    if ($action === 'delete' && $id) {
        $stmt = $db->prepare("DELETE FROM testimonials WHERE id = ?");
        $stmt->execute([$id]);
        header('Location: ' . ADMIN_URL . '/testimonials.php?success=deleted');
        exit();
    }
    
    if ($action === 'edit' || $action === 'add') {
        if ($action === 'edit' && $id) {
            $stmt = $db->prepare("SELECT * FROM testimonials WHERE id = ?");
            $stmt->execute([$id]);
            $testimonial = $stmt->fetch();
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'customer_name' => sanitize($_POST['customer_name']),
                'rating' => (int)$_POST['rating'],
                'review' => sanitize($_POST['review']),
                'product_name' => sanitize($_POST['product_name']),
                'status' => sanitize($_POST['status'])
            ];
            
            // Handle image upload
            if (isset($_FILES['customer_image']) && $_FILES['customer_image']['tmp_name']) {
                $upload = uploadImage($_FILES['customer_image'], APP_ROOT . '/assets/images/testimonials');
                if ($upload['success']) {
                    $data['customer_image'] = $upload['filename'];
                }
            }
            
            if ($action === 'add') {
                $sql = "INSERT INTO testimonials (customer_name, customer_image, rating, review, product_name, status) VALUES (?, ?, ?, ?, ?, ?)";
                $stmt = $db->prepare($sql);
                $stmt->execute([
                    $data['customer_name'], $data['customer_image'] ?? null, $data['rating'],
                    $data['review'], $data['product_name'], $data['status']
                ]);
                header('Location: ' . ADMIN_URL . '/testimonials.php?success=added');
                exit();
            } else {
                $sql = "UPDATE testimonials SET customer_name = ?, rating = ?, review = ?, product_name = ?, status = ?";
                $params = [$data['customer_name'], $data['rating'], $data['review'], $data['product_name'], $data['status']];
                
                if (isset($data['customer_image'])) {
                    $sql .= ", customer_image = ?";
                    $params[] = $data['customer_image'];
                }
                
                $sql .= " WHERE id = ?";
                $params[] = $id;
                
                $stmt = $db->prepare($sql);
                $stmt->execute($params);
                header('Location: ' . ADMIN_URL . '/testimonials.php?success=updated');
                exit();
            }
        }
    }
    
    $stmt = $db->prepare("SELECT * FROM testimonials ORDER BY created_at DESC");
    $stmt->execute();
    $testimonials = $stmt->fetchAll() ?: [];
    
} catch (PDOException $e) {
    $error = "Database error: " . $e->getMessage();
} catch (Exception $e) {
    $error = "Error: " . $e->getMessage();
}

$page_title = ($action === 'add' ? 'Add Testimonial' : ($action === 'edit' ? 'Edit Testimonial' : 'Testimonials')) . ' - Pearlora Admin';
include __DIR__ . '/includes/header.php';
?>

<?php if ($action === 'add' || $action === 'edit'): ?>
<div class="page-header">
    <h1><?php echo $action === 'add' ? 'Add Testimonial' : 'Edit Testimonial'; ?></h1>
    <a href="<?php echo ADMIN_URL; ?>/testimonials.php" class="btn btn-outline">
        <i class="fas fa-arrow-left me-2"></i>Back to Testimonials
    </a>
</div>

<div class="card">
    <div class="card-body">
        <form method="POST" action="" enctype="multipart/form-data">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Customer Name *</label>
                    <input type="text" class="form-control" name="customer_name" required 
                           value="<?php echo htmlspecialchars($testimonial['customer_name'] ?? ''); ?>">
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label">Rating *</label>
                    <select class="form-select" name="rating" required>
                        <option value="5" <?php echo (isset($testimonial) && $testimonial['rating'] == 5) ? 'selected' : ''; ?>>5 Stars</option>
                        <option value="4" <?php echo (isset($testimonial) && $testimonial['rating'] == 4) ? 'selected' : ''; ?>>4 Stars</option>
                        <option value="3" <?php echo (isset($testimonial) && $testimonial['rating'] == 3) ? 'selected' : ''; ?>>3 Stars</option>
                        <option value="2" <?php echo (isset($testimonial) && $testimonial['rating'] == 2) ? 'selected' : ''; ?>>2 Stars</option>
                        <option value="1" <?php echo (isset($testimonial) && $testimonial['rating'] == 1) ? 'selected' : ''; ?>>1 Star</option>
                    </select>
                </div>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Customer Image</label>
                <input type="file" class="form-control" name="customer_image" accept="image/*">
                <?php if (isset($testimonial) && $testimonial['customer_image']): ?>
                    <img src="<?php echo SITE_URL; ?>/assets/images/testimonials/<?php echo htmlspecialchars($testimonial['customer_image']); ?>" 
                         class="img-fluid mt-2 rounded-circle" style="max-height: 100px;">
                <?php endif; ?>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Review *</label>
                <textarea class="form-control" name="review" rows="4" required><?php echo htmlspecialchars($testimonial['review'] ?? ''); ?></textarea>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Product Name (Optional)</label>
                <input type="text" class="form-control" name="product_name" 
                       value="<?php echo htmlspecialchars($testimonial['product_name'] ?? ''); ?>">
            </div>
            
            <div class="mb-3">
                <label class="form-label">Status *</label>
                <select class="form-select" name="status" required>
                    <option value="active" <?php echo (isset($testimonial) && $testimonial['status'] === 'active') ? 'selected' : ''; ?>>Active</option>
                    <option value="inactive" <?php echo (isset($testimonial) && $testimonial['status'] === 'inactive') ? 'selected' : ''; ?>>Inactive</option>
                </select>
            </div>
            
            <button type="submit" class="btn btn-primary">
                <?php echo $action === 'add' ? 'Add Testimonial' : 'Update Testimonial'; ?>
            </button>
        </form>
    </div>
</div>

<?php else: ?>
<div class="page-header">
    <h1>Testimonials</h1>
    <a href="<?php echo ADMIN_URL; ?>/testimonials.php?action=add" class="btn btn-primary">
        <i class="fas fa-plus me-2"></i>Add Testimonial
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Customer</th>
                        <th>Rating</th>
                        <th>Review</th>
                        <th>Product</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($testimonials as $test): ?>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <?php if ($test['customer_image']): ?>
                                        <img src="<?php echo SITE_URL; ?>/assets/images/testimonials/<?php echo htmlspecialchars($test['customer_image']); ?>" 
                                             alt="<?php echo htmlspecialchars($test['customer_name']); ?>" 
                                             class="img-fluid rounded-circle me-2" style="width: 40px; height: 40px; object-fit: cover;">
                                    <?php endif; ?>
                                    <strong><?php echo htmlspecialchars($test['customer_name']); ?></strong>
                                </div>
                            </td>
                            <td>
                                <div class="rating-stars">
                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                        <i class="fas fa-star <?php echo $i <= $test['rating'] ? '' : 'far'; ?>"></i>
                                    <?php endfor; ?>
                                </div>
                            </td>
                            <td><?php echo htmlspecialchars(substr($test['review'], 0, 100)) . '...'; ?></td>
                            <td><?php echo htmlspecialchars($test['product_name'] ?? '-'); ?></td>
                            <td>
                                <span class="badge badge-<?php echo $test['status']; ?>">
                                    <?php echo ucfirst($test['status']); ?>
                                </span>
                            </td>
                            <td><?php echo date('M d, Y', strtotime($test['created_at'])); ?></td>
                            <td>
                                <a href="<?php echo ADMIN_URL; ?>/testimonials.php?action=edit&id=<?php echo $test['id']; ?>" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="<?php echo ADMIN_URL; ?>/testimonials.php?action=delete&id=<?php echo $test['id']; ?>" 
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
