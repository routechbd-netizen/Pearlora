<?php
/**
 * Pearlora Jewellery - Facebook Product Catalogue Export
 */

require_once __DIR__ . '/includes/auth.php';

AdminAuth::requireLogin();

$page_title = 'Facebook Catalogue - Pearlora Admin';

$products = [];
$error = null;

try {
    $db = getDB();
    
    // Get all active products
    $stmt = $db->prepare("
        SELECT p.*, c.name as category_name
        FROM products p
        LEFT JOIN categories c ON p.category_id = c.id
        WHERE p.status = 'active'
        ORDER BY p.id
    ");
    $stmt->execute();
    $products = $stmt->fetchAll() ?: [];
    
} catch (PDOException $e) {
    $error = "Database error: " . $e->getMessage();
}

// Generate CSV for Facebook Catalogue
if (isset($_GET['export']) && $_GET['export'] === 'csv') {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="facebook_catalogue.csv"');
    
    $output = fopen('php://output', 'w');
    
    // Facebook Catalogue headers
    fputcsv($output, [
        'id',
        'title',
        'description',
        'availability',
        'condition',
        'price',
        'link',
        'image_link',
        'brand',
        'google_product_category'
    ]);
    
    foreach ($products as $product) {
        $availability = $product['stock_quantity'] > 0 ? 'in stock' : 'out of stock';
        $price = number_format($product['price'], 2) . ' BDT';
        $link = SITE_URL . '/product.php?id=' . $product['id'];
        $image_link = SITE_URL . '/assets/images/products/' . ($product['main_image'] ?? 'placeholder.jpg');
        
        fputcsv($output, [
            $product['id'],
            $product['name'],
            strip_tags($product['description'] ?? ''),
            $availability,
            'new',
            $price,
            $link,
            $image_link,
            'Pearlora',
            $product['category_name'] ?? 'Jewelry'
        ]);
    }
    
    fclose($output);
    exit();
}

include __DIR__ . '/includes/header.php';
?>

<div class="page-header">
    <h1>Facebook Product Catalogue</h1>
    <p>Export products for Facebook Ads and Instagram Shopping</p>
</div>

<?php if ($error): ?>
    <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>

<div class="card">
    <div class="card-header">
        <h5>Export Options</h5>
    </div>
    <div class="card-body">
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="alert alert-info">
                    <strong>How to use:</strong>
                    <ol class="mb-0 mt-2">
                        <li>Click "Export CSV" to download the product catalogue</li>
                        <li>Go to Facebook Commerce Manager</li>
                        <li>Create a new catalogue or select existing one</li>
                        <li>Upload the CSV file</li>
                        <li>Use for Facebook Ads and Instagram Shopping</li>
                    </ol>
                </div>
            </div>
            <div class="col-md-6 text-end">
                <a href="?export=csv" class="btn btn-primary btn-lg">
                    <i class="fas fa-download me-2"></i>Export CSV
                </a>
            </div>
        </div>
        
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Product Name</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Category</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $product): ?>
                        <tr>
                            <td><?php echo $product['id']; ?></td>
                            <td><?php echo htmlspecialchars($product['name']); ?></td>
                            <td><?php echo formatPrice($product['price']); ?></td>
                            <td><?php echo $product['stock_quantity']; ?></td>
                            <td><?php echo htmlspecialchars($product['category_name'] ?? 'Uncategorized'); ?></td>
                            <td>
                                <span class="badge badge-<?php echo $product['stock_quantity'] > 0 ? 'success' : 'danger'; ?>">
                                    <?php echo $product['stock_quantity'] > 0 ? 'In Stock' : 'Out of Stock'; ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <p class="text-muted mt-3">
            Total products: <?php echo count($products); ?>
        </p>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
