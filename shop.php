<?php
/**
 * Pearlora Jewellery - Shop Page
 */

require_once __DIR__ . '/config/helpers.php';

$page_title = 'Shop - ' . SITE_NAME;

// Get filter parameters
$category_slug = $_GET['category'] ?? '';
$sort = $_GET['sort'] ?? 'latest';
$search = $_GET['search'] ?? '';
$price_min = $_GET['price_min'] ?? '';
$price_max = $_GET['price_max'] ?? '';
$page = isset($_GET['p']) ? max(1, (int)$_GET['p']) : 1;

// Build query
$where = ["p.status = 'active'"];
$params = [];

// Category filter
if ($category_slug) {
    $where[] = "c.slug = ?";
    $params[] = $category_slug;
}

// Search filter
if ($search) {
    $where[] = "(p.name LIKE ? OR p.description LIKE ?)";
    $search_term = "%" . $search . "%";
    $params[] = $search_term;
    $params[] = $search_term;
}

// Price filter
if ($price_min) {
    $where[] = "p.price >= ?";
    $params[] = (float)$price_min;
}
if ($price_max) {
    $where[] = "p.price <= ?";
    $params[] = (float)$price_max;
}

// Sort order
$sort_order = "p.created_at DESC";
switch ($sort) {
    case 'price_low':
        $sort_order = "p.price ASC";
        break;
    case 'price_high':
        $sort_order = "p.price DESC";
        break;
    case 'popular':
        $sort_order = "p.views DESC";
        break;
    case 'rating':
        $sort_order = "p.id DESC"; // Would need to join reviews for actual rating
        break;
    default:
        $sort_order = "p.created_at DESC";
}

$where_clause = implode(' AND ', $where);

// Get products
$products = [];
$total = 0;
$categories_list = [];

try {
    $db = getDB();
    
    // Get total count
    $count_sql = "SELECT COUNT(*) as total FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE $where_clause";
    $stmt = $db->prepare($count_sql);
    $stmt->execute($params);
    $result = $stmt->fetch();
    $total = $result ? (int)$result['total'] : 0;
    
    // Get products with pagination
    $offset = ($page - 1) * PRODUCTS_PER_PAGE;
    $sql = "
        SELECT p.*, c.name as category_name, c.slug as category_slug
        FROM products p
        LEFT JOIN categories c ON p.category_id = c.id
        WHERE $where_clause
        ORDER BY $sort_order
        LIMIT " . PRODUCTS_PER_PAGE . " OFFSET $offset
    ";
    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    $products = $stmt->fetchAll() ?: [];
    
    // Get categories for filter
    $stmt = $db->prepare("SELECT * FROM categories WHERE status = 'active' ORDER BY sort_order, name");
    $stmt->execute();
    $categories_list = $stmt->fetchAll() ?: [];
    
    $pagination = paginate($total, PRODUCTS_PER_PAGE, $page);
    
} catch (PDOException $e) {
    $error = "Database error: " . $e->getMessage();
}

require_once __DIR__ . '/includes/components/header.php';
?>

<section class="section shop-page" style="padding: 40px 0; background-color: var(--pearl-cream);">
    <div class="container">
        <!-- Page Header -->
        <div class="page-header text-center mb-3">
            <h1 class="page-title">
                <?php if ($category_slug): ?>
                    <?php echo htmlspecialchars($category_slug); ?>
                <?php else: ?>
                    Shop
                <?php endif; ?>
            </h1>
            <p class="page-subtitle">
                <?php if ($category_slug): ?>
                    Explore our beautiful <?php echo htmlspecialchars($category_slug); ?> collection
                <?php else: ?>
                    Discover our exquisite pearl jewellery collection
                <?php endif; ?>
            </p>
        </div>
        
        <div class="row">
            <!-- Products Grid - Mobile First -->
            <div class="col-lg-9 order-1 order-lg-1">
                <!-- Search and Sort -->
                <div class="card mb-4 search-sort-card">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-md-6">
                                <form method="GET" action="" class="d-flex">
                                    <?php if ($category_slug): ?>
                                        <input type="hidden" name="category" value="<?php echo $category_slug; ?>">
                                    <?php endif; ?>
                                    <input type="text" class="form-control me-2" name="search" 
                                           placeholder="Search products..." value="<?php echo htmlspecialchars($search); ?>">
                                    <button type="submit" class="btn btn-primary">Search</button>
                                </form>
                            </div>
                            <div class="col-md-6 text-md-end mt-3 mt-md-0">
                                <div class="d-flex align-items-center justify-content-md-end">
                                    <span class="me-2">Sort by:</span>
                                    <select class="form-select form-select-sm" style="width: auto;" onchange="location.href=this.value">
                                        <option value="<?php echo SITE_URL; ?>/shop.php?category=<?php echo $category_slug; ?>&search=<?php echo urlencode($search); ?>&sort=latest" 
                                                <?php echo $sort === 'latest' ? 'selected' : ''; ?>>Latest</option>
                                        <option value="<?php echo SITE_URL; ?>/shop.php?category=<?php echo $category_slug; ?>&search=<?php echo urlencode($search); ?>&sort=price_low" 
                                                <?php echo $sort === 'price_low' ? 'selected' : ''; ?>>Price: Low to High</option>
                                        <option value="<?php echo SITE_URL; ?>/shop.php?category=<?php echo $category_slug; ?>&search=<?php echo urlencode($search); ?>&sort=price_high" 
                                                <?php echo $sort === 'price_high' ? 'selected' : ''; ?>>Price: High to Low</option>
                                        <option value="<?php echo SITE_URL; ?>/shop.php?category=<?php echo $category_slug; ?>&search=<?php echo urlencode($search); ?>&sort=popular" 
                                                <?php echo $sort === 'popular' ? 'selected' : ''; ?>>Popular</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Results Count -->
                <div class="mb-3">
                    <p class="text-muted">
                        Showing <?php echo count($products); ?> of <?php echo $total; ?> products
                        <?php if ($category_slug): ?>
                            in "<?php echo htmlspecialchars($category_slug); ?>"
                        <?php endif; ?>
                        <?php if ($search): ?>
                            for "<?php echo htmlspecialchars($search); ?>"
                        <?php endif; ?>
                    </p>
                </div>
                
                <!-- Products Grid -->
                <?php if (empty($products)): ?>
                    <div class="card">
                        <div class="card-body text-center py-5">
                            <i class="fas fa-search fa-3x mb-3 text-muted"></i>
                            <h4>No products found</h4>
                            <p class="text-muted">Try adjusting your filters or search terms.</p>
                            <a href="<?php echo SITE_URL; ?>/shop.php" class="btn btn-primary">View All Products</a>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="row">
                        <?php foreach ($products as $product): ?>
                            <div class="col-lg-4 col-md-4 col-sm-6 col-6 mb-4">
                                <?php
                                $product['category_slug'] = $product['category_slug'] ?? '';
                                include __DIR__ . '/includes/components/product-card.php';
                                ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <!-- Pagination -->
                    <?php if ($pagination['total_pages'] > 1): ?>
                        <nav aria-label="Page navigation" class="mt-4">
                            <ul class="pagination justify-content-center">
                                <?php if ($pagination['has_prev']): ?>
                                    <li class="page-item">
                                        <a class="page-link" href="<?php echo SITE_URL; ?>/shop.php?category=<?php echo $category_slug; ?>&search=<?php echo urlencode($search); ?>&sort=<?php echo $sort; ?>&p=<?php echo $page - 1; ?>">Previous</a>
                                    </li>
                                <?php endif; ?>
                                
                                <?php for ($i = 1; $i <= $pagination['total_pages']; $i++): ?>
                                    <li class="page-item <?php echo $i === $page ? 'active' : ''; ?>">
                                        <a class="page-link" href="<?php echo SITE_URL; ?>/shop.php?category=<?php echo $category_slug; ?>&search=<?php echo urlencode($search); ?>&sort=<?php echo $sort; ?>&p=<?php echo $i; ?>">
                                            <?php echo $i; ?>
                                        </a>
                                    </li>
                                <?php endfor; ?>
                                
                                <?php if ($pagination['has_next']): ?>
                                    <li class="page-item">
                                        <a class="page-link" href="<?php echo SITE_URL; ?>/shop.php?category=<?php echo $category_slug; ?>&search=<?php echo urlencode($search); ?>&sort=<?php echo $sort; ?>&p=<?php echo $page + 1; ?>">Next</a>
                                    </li>
                                <?php endif; ?>
                            </ul>
                        </nav>
                    <?php endif; ?>
                <?php endif; ?>
            </div>

            <!-- Sidebar Filters - Desktop First, Mobile Second -->
            <div class="col-lg-3 order-2 order-lg-2 mb-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="mb-4">Filters</h5>

                        <!-- Category Filter -->
                        <div class="mb-4">
                            <h6 class="mb-3">Categories</h6>
                            <ul class="list-unstyled">
                                <li class="mb-2">
                                    <a href="<?php echo SITE_URL; ?>/shop.php" class="<?php echo !$category_slug ? 'fw-bold' : ''; ?>">
                                        All Categories
                                    </a>
                                </li>
                                <?php foreach ($categories_list as $cat): ?>
                                    <li class="mb-2">
                                        <a href="<?php echo SITE_URL; ?>/shop.php?category=<?php echo $cat['slug']; ?>"
                                           class="<?php echo $category_slug === $cat['slug'] ? 'fw-bold' : ''; ?>">
                                            <?php echo htmlspecialchars($cat['name']); ?>
                                        </a>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>

                        <!-- Price Filter -->
                        <div class="mb-4">
                            <h6 class="mb-3">Price Range</h6>
                            <form method="GET" action="">
                                <?php if ($category_slug): ?>
                                    <input type="hidden" name="category" value="<?php echo $category_slug; ?>">
                                <?php endif; ?>
                                <?php if ($sort): ?>
                                    <input type="hidden" name="sort" value="<?php echo $sort; ?>">
                                <?php endif; ?>
                                <?php if ($search): ?>
                                    <input type="hidden" name="search" value="<?php echo htmlspecialchars($search); ?>">
                                <?php endif; ?>
                                <div class="row g-2">
                                    <div class="col-6">
                                        <input type="number" class="form-control form-control-sm" name="price_min"
                                               placeholder="Min" value="<?php echo htmlspecialchars($price_min); ?>">
                                    </div>
                                    <div class="col-6">
                                        <input type="number" class="form-control form-control-sm" name="price_max"
                                               placeholder="Max" value="<?php echo htmlspecialchars($price_max); ?>">
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-sm btn-outline w-100 mt-2">Apply</button>
                            </form>
                        </div>

                        <!-- Clear Filters -->
                        <?php if ($category_slug || $price_min || $price_max || $search): ?>
                            <a href="<?php echo SITE_URL; ?>/shop.php" class="btn btn-sm btn-outline-danger w-100">
                                Clear Filters
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/components/footer.php'; ?>
