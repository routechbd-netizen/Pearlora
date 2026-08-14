<?php
/**
 * Pearlora Jewellery - Admin Products Management
 */

require_once __DIR__ . '/../config/helpers.php';
require_once __DIR__ . '/includes/auth.php';

AdminAuth::requireLogin();

$action = $_GET['action'] ?? 'list';
$id = $_GET['id'] ?? 0;

// Initialize variables with default values
$categories = [];
$product = null;
$products = [];
$pagination = ['total_pages' => 1, 'has_prev' => false, 'has_next' => false];
$error = null;

try {
    $db = getDB();
    
    // Get categories for dropdown
    $stmt = $db->prepare("SELECT * FROM categories WHERE status = 'active' ORDER BY sort_order, name");
    $stmt->execute();
    $categories = $stmt->fetchAll() ?: [];
    
    // Remove gallery image
    if ($action === 'remove_gallery_image' && $id) {
        $product_id = (int)($_GET['product_id'] ?? 0);
        if ($product_id) {
            // Get image filename before deleting
            $stmt = $db->prepare("SELECT image FROM product_images WHERE id = ? AND product_id = ?");
            $stmt->execute([$id, $product_id]);
            $image = $stmt->fetch();
            
            if ($image) {
                // Delete from database
                $stmt = $db->prepare("DELETE FROM product_images WHERE id = ? AND product_id = ?");
                $stmt->execute([$id, $product_id]);
                
                // Delete file
                $filepath = APP_ROOT . '/assets/images/products/' . $image['image'];
                if (file_exists($filepath)) {
                    unlink($filepath);
                }
            }
        }
        header('Location: ' . ADMIN_URL . '/products.php?action=edit&id=' . $product_id);
        exit();
    }
    
    if ($action === 'delete' && $id) {
        $stmt = $db->prepare("DELETE FROM products WHERE id = ?");
        $stmt->execute([$id]);
        header('Location: ' . ADMIN_URL . '/products.php?success=deleted');
        exit();
    }
    
    if ($action === 'edit' || $action === 'add') {
        if ($action === 'edit' && $id) {
            $stmt = $db->prepare("SELECT * FROM products WHERE id = ?");
            $stmt->execute([$id]);
            $product = $stmt->fetch();
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'name' => sanitize($_POST['name']),
                'slug' => sanitize($_POST['slug']),
                'category_id' => (int)$_POST['category_id'],
                'sku' => sanitize($_POST['sku']),
                'description' => sanitize($_POST['description']),
                'short_description' => sanitize($_POST['short_description']),
                'price' => (float)$_POST['price'],
                'compare_price' => !empty($_POST['compare_price']) ? (float)$_POST['compare_price'] : null,
                'cost_price' => !empty($_POST['cost_price']) ? (float)$_POST['cost_price'] : null,
                'stock_quantity' => (int)$_POST['stock_quantity'],
                'stock_status' => sanitize($_POST['stock_status']),
                'low_stock_alert' => (int)$_POST['low_stock_alert'],
                'weight' => !empty($_POST['weight']) ? (float)$_POST['weight'] : null,
                'is_featured' => isset($_POST['is_featured']) ? 1 : 0,
                'is_new' => isset($_POST['is_new']) ? 1 : 0,
                'is_best_seller' => isset($_POST['is_best_seller']) ? 1 : 0,
                'status' => sanitize($_POST['status']),
                'meta_title' => sanitize($_POST['meta_title']),
                'meta_description' => sanitize($_POST['meta_description'])
            ];
            
            // Handle image upload
            if (isset($_FILES['main_image']) && $_FILES['main_image']['tmp_name']) {
                $upload = uploadImage($_FILES['main_image'], APP_ROOT . '/assets/images/products');
                if ($upload['success']) {
                    $data['main_image'] = $upload['filename'];
                } else {
                    $error = $upload['message'];
                }
            }
            
            if (!$error) {
                if ($action === 'add') {
                    $sql = "INSERT INTO products (name, slug, category_id, sku, description, short_description, price, compare_price, cost_price, stock_quantity, stock_status, low_stock_alert, weight, main_image, is_featured, is_new, is_best_seller, status, meta_title, meta_description) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
                    $stmt = $db->prepare($sql);
                    $stmt->execute([
                        $data['name'], $data['slug'], $data['category_id'], $data['sku'], $data['description'], 
                        $data['short_description'], $data['price'], $data['compare_price'], $data['cost_price'],
                        $data['stock_quantity'], $data['stock_status'], $data['low_stock_alert'], $data['weight'],
                        $data['main_image'] ?? null, $data['is_featured'], $data['is_new'], $data['is_best_seller'],
                        $data['status'], $data['meta_title'], $data['meta_description']
                    ]);
                    $product_id = $db->lastInsertId();
                    
                    // Handle gallery images
                    if (isset($_FILES['gallery_images']) && !empty($_FILES['gallery_images']['tmp_name'][0])) {
                        foreach ($_FILES['gallery_images']['tmp_name'] as $key => $tmp_name) {
                            if ($tmp_name) {
                                $file = [
                                    'name' => $_FILES['gallery_images']['name'][$key],
                                    'type' => $_FILES['gallery_images']['type'][$key],
                                    'tmp_name' => $tmp_name,
                                    'error' => $_FILES['gallery_images']['error'][$key],
                                    'size' => $_FILES['gallery_images']['size'][$key]
                                ];
                                $upload = uploadImage($file, APP_ROOT . '/assets/images/products');
                                if ($upload['success']) {
                                    $stmt = $db->prepare("INSERT INTO product_images (product_id, image) VALUES (?, ?)");
                                    $stmt->execute([$product_id, $upload['filename']]);
                                }
                            }
                        }
                    }
                    
                    header('Location: ' . ADMIN_URL . '/products.php?success=added');
                    exit();
                } else {
                    $sql = "UPDATE products SET name = ?, slug = ?, category_id = ?, sku = ?, description = ?, short_description = ?, price = ?, compare_price = ?, cost_price = ?, stock_quantity = ?, stock_status = ?, low_stock_alert = ?, weight = ?, is_featured = ?, is_new = ?, is_best_seller = ?, status = ?, meta_title = ?, meta_description = ?";
                    $params = [
                        $data['name'], $data['slug'], $data['category_id'], $data['sku'], $data['description'],
                        $data['short_description'], $data['price'], $data['compare_price'], $data['cost_price'],
                        $data['stock_quantity'], $data['stock_status'], $data['low_stock_alert'], $data['weight'],
                        $data['is_featured'], $data['is_new'], $data['is_best_seller'], $data['status'],
                        $data['meta_title'], $data['meta_description']
                    ];
                    
                    if (isset($data['main_image'])) {
                        $sql .= ", main_image = ?";
                        $params[] = $data['main_image'];
                    }
                    
                    $sql .= " WHERE id = ?";
                    $params[] = $id;
                    
                    $stmt = $db->prepare($sql);
                    $stmt->execute($params);
                    
                    // Handle gallery images for edit
                    if (isset($_FILES['gallery_images']) && !empty($_FILES['gallery_images']['tmp_name'][0])) {
                        foreach ($_FILES['gallery_images']['tmp_name'] as $key => $tmp_name) {
                            if ($tmp_name) {
                                $file = [
                                    'name' => $_FILES['gallery_images']['name'][$key],
                                    'type' => $_FILES['gallery_images']['type'][$key],
                                    'tmp_name' => $tmp_name,
                                    'error' => $_FILES['gallery_images']['error'][$key],
                                    'size' => $_FILES['gallery_images']['size'][$key]
                                ];
                                $upload = uploadImage($file, APP_ROOT . '/assets/images/products');
                                if ($upload['success']) {
                                    $stmt = $db->prepare("INSERT INTO product_images (product_id, image) VALUES (?, ?)");
                                    $stmt->execute([$id, $upload['filename']]);
                                }
                            }
                        }
                    }
                    
                    header('Location: ' . ADMIN_URL . '/products.php?success=updated');
                    exit();
                }
            }
        }
    }
    
    // Get products list
    $page = isset($_GET['p']) ? max(1, (int)$_GET['p']) : 1;
    $per_page = ADMIN_PRODUCTS_PER_PAGE;
    $offset = ($page - 1) * $per_page;
    
    $where = ["1=1"];
    $params = [];
    
    if (isset($_GET['category']) && $_GET['category']) {
        $where[] = "category_id = ?";
        $params[] = (int)$_GET['category'];
    }
    
    if (isset($_GET['status']) && $_GET['status']) {
        $where[] = "status = ?";
        $params[] = sanitize($_GET['status']);
    }
    
    if (isset($_GET['search']) && $_GET['search']) {
        $where[] = "(name LIKE ? OR sku LIKE ?)";
        $search_term = "%" . sanitize($_GET['search']) . "%";
        $params[] = $search_term;
        $params[] = $search_term;
    }
    
    $where_clause = implode(' AND ', $where);
    
    // Get total count
    $stmt = $db->prepare("SELECT COUNT(*) as total FROM products WHERE $where_clause");
    $stmt->execute($params);
    $result = $stmt->fetch();
    $total = $result ? (int)$result['total'] : 0;
    
    // Get products
    $sql = "
        SELECT p.*, c.name as category_name
        FROM products p
        LEFT JOIN categories c ON p.category_id = c.id
        WHERE $where_clause
        ORDER BY p.created_at DESC
        LIMIT $per_page OFFSET $offset
    ";
    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    $products = $stmt->fetchAll() ?: [];
    
    $pagination = paginate($total, $per_page, $page);
    
} catch (PDOException $e) {
    $error = "Database error: " . $e->getMessage();
} catch (Exception $e) {
    $error = "Error: " . $e->getMessage();
}

$page_title = ($action === 'add' ? 'Add Product' : ($action === 'edit' ? 'Edit Product' : 'Products')) . ' - Pearlora Admin';
include __DIR__ . '/includes/header.php';
?>

<?php if ($action === 'add' || $action === 'edit'): ?>
<div class="page-header">
    <h1><?php echo $action === 'add' ? 'Add Product' : 'Edit Product'; ?></h1>
    <a href="<?php echo ADMIN_URL; ?>/products.php" class="btn btn-outline">
        <i class="fas fa-arrow-left me-2"></i>Back to Products
    </a>
</div>

<div class="card">
    <div class="card-body">
        <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="POST" action="" enctype="multipart/form-data">
            <div class="row">
                <div class="col-lg-8">
                    <div class="mb-3">
                        <label class="form-label">Product Name *</label>
                        <input type="text" class="form-control" name="name" required 
                               value="<?php echo htmlspecialchars($product['name'] ?? ''); ?>"
                               oninput="generateSlug(this.value, 'slug')">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Slug *</label>
                        <input type="text" class="form-control" name="slug" required 
                               value="<?php echo htmlspecialchars($product['slug'] ?? ''); ?>">
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Category *</label>
                            <select class="form-select" name="category_id" required>
                                <option value="">Select Category</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?php echo $cat['id']; ?>" 
                                            <?php echo (isset($product) && $product['category_id'] == $cat['id']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($cat['name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">SKU</label>
                            <input type="text" class="form-control" name="sku" 
                                   value="<?php echo htmlspecialchars($product['sku'] ?? ''); ?>">
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Short Description</label>
                        <textarea class="form-control" name="short_description" rows="3"><?php echo htmlspecialchars($product['short_description'] ?? ''); ?></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" name="description" rows="6"><?php echo htmlspecialchars($product['description'] ?? ''); ?></textarea>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Price *</label>
                            <input type="number" class="form-control" name="price" step="0.01" required 
                                   value="<?php echo htmlspecialchars($product['price'] ?? ''); ?>">
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Compare Price</label>
                            <input type="number" class="form-control" name="compare_price" step="0.01" 
                                   value="<?php echo htmlspecialchars($product['compare_price'] ?? ''); ?>">
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Cost Price</label>
                            <input type="number" class="form-control" name="cost_price" step="0.01" 
                                   value="<?php echo htmlspecialchars($product['cost_price'] ?? ''); ?>">
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Stock Quantity *</label>
                            <input type="number" class="form-control" name="stock_quantity" required 
                                   value="<?php echo htmlspecialchars($product['stock_quantity'] ?? 0); ?>">
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Stock Status *</label>
                            <select class="form-select" name="stock_status" required>
                                <option value="in_stock" <?php echo (isset($product) && $product['stock_status'] === 'in_stock') ? 'selected' : ''; ?>>In Stock</option>
                                <option value="low_stock" <?php echo (isset($product) && $product['stock_status'] === 'low_stock') ? 'selected' : ''; ?>>Low Stock</option>
                                <option value="out_of_stock" <?php echo (isset($product) && $product['stock_status'] === 'out_of_stock') ? 'selected' : ''; ?>>Out of Stock</option>
                            </select>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Low Stock Alert</label>
                            <input type="number" class="form-control" name="low_stock_alert" 
                                   value="<?php echo htmlspecialchars($product['low_stock_alert'] ?? 5); ?>">
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Weight (g)</label>
                            <input type="number" class="form-control" name="weight" step="0.01" 
                                   value="<?php echo htmlspecialchars($product['weight'] ?? ''); ?>">
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Main Image</label>
                            <input type="file" class="form-control" name="main_image" accept="image/*" id="mainImageInput">
                            <?php if (isset($product) && $product['main_image']): ?>
                                <img src="<?php echo SITE_URL; ?>/assets/images/products/<?php echo htmlspecialchars($product['main_image']); ?>" 
                                     class="img-fluid mt-2" style="max-height: 100px;" id="mainImagePreview">
                            <?php else: ?>
                                <img src="" class="img-fluid mt-2 d-none" style="max-height: 100px;" id="mainImagePreview">
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Product Gallery Images</label>
                        <input type="file" class="form-control" name="gallery_images[]" accept="image/*" multiple id="galleryImagesInput">
                        <div class="mt-2" id="galleryPreview">
                            <?php 
                            if (isset($product) && $product['id']) {
                                try {
                                    $stmt = $db->prepare("SELECT * FROM product_images WHERE product_id = ? ORDER BY id ASC");
                                    $stmt->execute([$product['id']]);
                                    $gallery_images = $stmt->fetchAll() ?: [];
                                    foreach ($gallery_images as $img): ?>
                                        <div class="gallery-item position-relative d-inline-block me-2 mb-2">
                                            <img src="<?php echo SITE_URL; ?>/assets/images/products/<?php echo htmlspecialchars($img['image']); ?>" 
                                                 class="img-fluid rounded" style="width: 80px; height: 80px; object-fit: cover;">
                                            <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0" 
                                                    onclick="removeGalleryImage(<?php echo $img['id']; ?>)">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </div>
                                    <?php endforeach;
                                } catch (PDOException $e) {
                                    // Gallery images table might not exist
                                }
                            }
                            ?>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="is_featured" id="is_featured" 
                                       <?php echo (isset($product) && $product['is_featured']) ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="is_featured">Featured Product</label>
                            </div>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="is_new" id="is_new" 
                                       <?php echo (isset($product) && $product['is_new']) ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="is_new">New Arrival</label>
                            </div>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="is_best_seller" id="is_best_seller" 
                                       <?php echo (isset($product) && $product['is_best_seller']) ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="is_best_seller">Best Seller</label>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Status *</label>
                        <select class="form-select" name="status" required>
                            <option value="active" <?php echo (isset($product) && $product['status'] === 'active') ? 'selected' : ''; ?>>Active</option>
                            <option value="inactive" <?php echo (isset($product) && $product['status'] === 'inactive') ? 'selected' : ''; ?>>Inactive</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Meta Title</label>
                        <input type="text" class="form-control" name="meta_title" 
                               value="<?php echo htmlspecialchars($product['meta_title'] ?? ''); ?>">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Meta Description</label>
                        <textarea class="form-control" name="meta_description" rows="3"><?php echo htmlspecialchars($product['meta_description'] ?? ''); ?></textarea>
                    </div>
                </div>
            </div>
            
            <button type="submit" class="btn btn-primary">
                <?php echo $action === 'add' ? 'Add Product' : 'Update Product'; ?>
            </button>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Main image preview
    const mainImageInput = document.getElementById('mainImageInput');
    const mainImagePreview = document.getElementById('mainImagePreview');
    
    if (mainImageInput) {
        mainImageInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    mainImagePreview.src = e.target.result;
                    mainImagePreview.classList.remove('d-none');
                }
                reader.readAsDataURL(file);
            }
        });
    }
    
    // Gallery images preview
    const galleryImagesInput = document.getElementById('galleryImagesInput');
    const galleryPreview = document.getElementById('galleryPreview');
    
    if (galleryImagesInput) {
        galleryImagesInput.addEventListener('change', function(e) {
            const files = Array.from(e.target.files);
            
            files.forEach(function(file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const div = document.createElement('div');
                    div.className = 'gallery-item position-relative d-inline-block me-2 mb-2';
                    div.innerHTML = `
                        <img src="${e.target.result}" class="img-fluid rounded" style="width: 80px; height: 80px; object-fit: cover;">
                        <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0" onclick="this.parentElement.remove()">
                            <i class="fas fa-times"></i>
                        </button>
                    `;
                    galleryPreview.appendChild(div);
                }
                reader.readAsDataURL(file);
            });
        });
    }
});

// Remove gallery image
function removeGalleryImage(imageId) {
    if (confirm('Are you sure you want to remove this image?')) {
        window.location.href = '<?php echo ADMIN_URL; ?>/products.php?action=remove_gallery_image&id=' + imageId + '&product_id=<?php echo $product['id'] ?? 0; ?>';
    }
}

// Generate slug
function generateSlug(text, targetId) {
    const slug = text.toLowerCase()
        .replace(/[^a-z0-9]+/g, '-')
        .replace(/(^-|-$)/g, '');
    document.getElementById(targetId).value = slug;
}
</script>

<?php else: ?>
<div class="page-header">
    <h1>Products</h1>
    <a href="<?php echo ADMIN_URL; ?>/products.php?action=add" class="btn btn-primary">
        <i class="fas fa-plus me-2"></i>Add Product
    </a>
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
                <select class="form-select" name="category">
                    <option value="">All Categories</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo $cat['id']; ?>" 
                                <?php echo (isset($_GET['category']) && $_GET['category'] == $cat['id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($cat['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <select class="form-select" name="status">
                    <option value="">All Status</option>
                    <option value="active" <?php echo (isset($_GET['status']) && $_GET['status'] === 'active') ? 'selected' : ''; ?>>Active</option>
                    <option value="inactive" <?php echo (isset($_GET['status']) && $_GET['status'] === 'inactive') ? 'selected' : ''; ?>>Inactive</option>
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary">Filter</button>
                <a href="<?php echo ADMIN_URL; ?>/products.php" class="btn btn-outline">Clear</a>
            </div>
        </form>
        
        <!-- Products Table -->
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $prod): ?>
                        <tr>
                            <td>
                                <?php if ($prod['main_image']): ?>
                                    <img src="<?php echo SITE_URL; ?>/assets/images/products/<?php echo htmlspecialchars($prod['main_image']); ?>" 
                                         alt="<?php echo htmlspecialchars($prod['name']); ?>" 
                                         class="img-fluid rounded" style="width: 50px; height: 50px; object-fit: cover;">
                                <?php else: ?>
                                    <div class="bg-light rounded d-flex align-items-center justify-content-center" 
                                         style="width: 50px; height: 50px;">
                                        <i class="fas fa-image text-muted"></i>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <strong><?php echo htmlspecialchars($prod['name']); ?></strong><br>
                                <small class="text-muted"><?php echo htmlspecialchars($prod['sku'] ?? ''); ?></small>
                            </td>
                            <td><?php echo htmlspecialchars($prod['category_name'] ?? ''); ?></td>
                            <td><?php echo formatPrice($prod['price']); ?></td>
                            <td>
                                <?php if ($prod['stock_quantity'] <= 0): ?>
                                    <span class="text-danger"><?php echo $prod['stock_quantity']; ?></span>
                                <?php elseif ($prod['stock_quantity'] <= 5): ?>
                                    <span class="text-warning"><?php echo $prod['stock_quantity']; ?></span>
                                <?php else: ?>
                                    <?php echo $prod['stock_quantity']; ?>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="badge badge-<?php echo $prod['status']; ?>">
                                    <?php echo ucfirst($prod['status']); ?>
                                </span>
                            </td>
                            <td>
                                <a href="<?php echo ADMIN_URL; ?>/products.php?action=edit&id=<?php echo $prod['id']; ?>" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="<?php echo ADMIN_URL; ?>/products.php?action=delete&id=<?php echo $prod['id']; ?>" 
                                   class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure?');">
                                    <i class="fas fa-trash"></i>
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
