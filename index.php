<?php
/**
 * Pearlora Jewellery - Home Page
 */

require_once __DIR__ . '/config/helpers.php';
require_once __DIR__ . '/config/seo.php';

$page_title = 'Home - ' . SITE_NAME;

// Get featured products, new arrivals, best sellers, categories, testimonials, banners
$featured_products = [];
$new_arrivals = [];
$best_sellers = [];
$categories = [];
$testimonials = [];
$banners = [];
$ring_collection = [];
$bracelet_collection = [];

try {
    $db = getDB();
    
    // Get featured products
    $stmt = $db->prepare("
        SELECT p.*
        FROM products p
        WHERE p.is_featured = 1 AND p.status = 'active'
        ORDER BY p.created_at DESC
        LIMIT 8
    ");
    $stmt->execute();
    $featured_products = $stmt->fetchAll() ?: [];

    // Get new arrivals
    $stmt = $db->prepare("
        SELECT p.*
        FROM products p
        WHERE p.is_new = 1 AND p.status = 'active'
        ORDER BY p.created_at DESC
        LIMIT 8
    ");
    $stmt->execute();
    $new_arrivals = $stmt->fetchAll() ?: [];

    // Get best sellers
    $stmt = $db->prepare("
        SELECT p.*
        FROM products p
        WHERE p.is_best_seller = 1 AND p.status = 'active'
        ORDER BY p.created_at DESC
        LIMIT 8
    ");
    $stmt->execute();
    $best_sellers = $stmt->fetchAll() ?: [];
    
    // Get categories
    $stmt = $db->prepare("SELECT * FROM categories WHERE status = 'active' ORDER BY id DESC LIMIT 5");
    $stmt->execute();
    $categories = $stmt->fetchAll() ?: [];
    
    // Get testimonials
    $stmt = $db->prepare("SELECT * FROM testimonials WHERE status = 'active' ORDER BY id DESC LIMIT 3");
    $stmt->execute();
    $testimonials = $stmt->fetchAll() ?: [];
    
    // Get banners
    $stmt = $db->prepare("SELECT * FROM banners WHERE status = 'active' ORDER BY id DESC");
    $stmt->execute();
    $banners = $stmt->fetchAll() ?: [];

    // Get ring collection
    $stmt = $db->prepare("
        SELECT p.*, c.slug as category_slug
        FROM products p
        LEFT JOIN categories c ON p.category_id = c.id
        WHERE c.slug = 'ring' AND p.status = 'active'
        ORDER BY p.created_at DESC
        LIMIT 8
    ");
    $stmt->execute();
    $ring_collection = $stmt->fetchAll() ?: [];

    // Get bracelet collection
    $stmt = $db->prepare("
        SELECT p.*, c.slug as category_slug
        FROM products p
        LEFT JOIN categories c ON p.category_id = c.id
        WHERE c.slug = 'bracelet' AND p.status = 'active'
        ORDER BY p.created_at DESC
        LIMIT 8
    ");
    $stmt->execute();
    $bracelet_collection = $stmt->fetchAll() ?: [];

} catch (PDOException $e) {
    $error = "Database error: " . $e->getMessage();
}

require_once __DIR__ . '/includes/components/header.php';
?>

<!-- Structured Data - Organization Schema -->
<script type="application/ld+json">
{
  "@context": "https://schema.org/",
  "@type": "Organization",
  "name": "Pearlora Jewellery",
  "url": "<?php echo SITE_URL; ?>/",
  "logo": "<?php echo SITE_URL; ?>/assets/images/logo.png",
  "description": "Premium Pearl Jewellery in Bangladesh",
  "address": {
    "@type": "PostalAddress",
    "streetAddress": "<?php echo getSetting('site_address', 'Dhaka, Bangladesh'); ?>",
    "addressLocality": "Dhaka",
    "addressCountry": "BD"
  },
  "contactPoint": {
    "@type": "ContactPoint",
    "telephone": "<?php echo getSetting('site_phone', '+880 1234-567890'); ?>",
    "contactType": "customer service"
  },
  "sameAs": [
    "<?php echo getSetting('facebook_url', '#'); ?>",
    "<?php echo getSetting('instagram_url', '#'); ?>",
    "<?php echo getSetting('youtube_url', '#'); ?>"
  ]
}
</script>

<!-- Structured Data - Website Schema -->
<script type="application/ld+json">
{
  "@context": "https://schema.org/",
  "@type": "WebSite",
  "name": "Pearlora Jewellery",
  "url": "<?php echo SITE_URL; ?>/",
  "potentialAction": {
    "@type": "SearchAction",
    "target": "<?php echo SITE_URL; ?>/shop.php?search={search_term_string}",
    "query-input": "required name=search_term_string"
  }
}
</script>

<!-- Hero Section -->
<?php if (!empty($banners)): ?>
<section class="hero-section">
    <div id="bannerCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="5000">
        <div class="carousel-inner">
            <?php foreach ($banners as $index => $banner): ?>
                <div class="carousel-item <?php echo $index === 0 ? 'active' : ''; ?>">
                    <?php if ($banner['image']): ?>
                        <picture>
                            <source srcset="<?php echo SITE_URL; ?>/assets/images/banners/<?php echo htmlspecialchars($banner['image']); ?>" type="image/jpeg">
                            <img src="<?php echo SITE_URL; ?>/assets/images/banners/<?php echo htmlspecialchars($banner['image']); ?>"
                                 alt="<?php echo htmlspecialchars($banner['title'] ?? 'Pearlora Jewellery Banner'); ?>"
                                 class="d-block w-100"
                                 loading="<?php echo $index === 0 ? 'eager' : 'lazy'; ?>"
                                 width="1920"
                                 height="600"
                                 fetchpriority="<?php echo $index === 0 ? 'high' : 'auto'; ?>">
                        </picture>
                    <?php endif; ?>
                    <?php if ($banner['title']): ?>
                        <div class="carousel-caption">
                            <h2><?php echo htmlspecialchars($banner['title']); ?></h2>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
        <?php if (count($banners) > 1): ?>
            <button class="carousel-control-prev" type="button" data-bs-target="#bannerCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#bannerCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        <?php endif; ?>
    </div>
</section>
<?php else: ?>
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <div class="hero-content">
                    <h1>Premium Pearl Jewellery for Elegant Women</h1>
                    <p>Discover our exquisite collection of handcrafted pearl jewellery. Each piece tells a story of elegance and timeless beauty.</p>
                    <div class="hero-buttons">
                        <a href="<?php echo SITE_URL; ?>/shop.php" class="btn btn-primary btn-lg">Shop Now</a>
                        <a href="<?php echo SITE_URL; ?>/shop.php?category=necklace" class="btn btn-outline btn-lg">View Collection</a>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="hero-image">
                    <img src="<?php echo SITE_URL; ?>/assets/images/hero-banner.jpg" alt="Pearl Jewellery" class="img-fluid" onerror="this.src='<?php echo SITE_URL; ?>/assets/images/products/hero-pearl.jpg'">
                </div>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Featured Collections -->
<section class="section">
    <div class="container">
        <div class="section-title">
            <h2>Featured Collections</h2>
            <p>Explore our most popular pearl jewellery collections</p>
        </div>
        
        <div class="row">
            <?php foreach (array_slice($categories, 0, 6) as $category): ?>
                <div class="col-lg-2 col-md-4 col-sm-6 col-6 mb-4">
                    <a href="<?php echo SITE_URL; ?>/shop.php?category=<?php echo $category['slug']; ?>" class="category-card-link">
                        <div class="category-card">
                            <div class="category-image">
                                <?php if ($category['image']): ?>
                                    <img src="<?php echo SITE_URL; ?>/assets/images/categories/<?php echo htmlspecialchars($category['image']); ?>"
                                         alt="Category" class="img-fluid">
                                <?php else: ?>
                                    <div class="category-placeholder">
                                        <i class="fas fa-image fa-3x"></i>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="category-info">
                                <h3><?php echo htmlspecialchars($category['slug'] ?? 'Category'); ?></h3>
                            </div>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- New Arrivals -->
<section class="section" style="background-color: var(--pearl-cream);">
    <div class="container">
        <div class="section-title">
            <h2>New Arrivals</h2>
            <p>Be the first to discover our latest pearl jewellery pieces</p>
        </div>
        
        <div class="row">
            <?php foreach (array_slice($new_arrivals, 0, 16) as $product): ?>
                <div class="col-lg-3 col-md-4 col-sm-6 col-6 mb-4">
                    <?php include __DIR__ . '/includes/components/product-card.php'; ?>
                </div>
            <?php endforeach; ?>
        </div>
        
        <div class="text-center mt-4">
            <a href="<?php echo SITE_URL; ?>/shop.php?filter=new" class="btn btn-outline">View All New Arrivals</a>
        </div>
    </div>
</section>

<!-- Best Sellers -->
<section class="section">
    <div class="container">
        <div class="section-title">
            <h2>Best Sellers</h2>
            <p>Our most loved and popular pearl jewellery pieces</p>
        </div>
        
        <div class="row">
            <?php foreach (array_slice($best_sellers, 0, 16) as $product): ?>
                <div class="col-lg-3 col-md-4 col-sm-6 col-6 mb-4">
                    <?php include __DIR__ . '/includes/components/product-card.php'; ?>
                </div>
            <?php endforeach; ?>
        </div>
        
        <div class="text-center mt-4">
            <a href="<?php echo SITE_URL; ?>/shop.php?filter=bestseller" class="btn btn-outline">View All Best Sellers</a>
        </div>
    </div>
</section>

<!-- Ring Collection -->
<?php if (!empty($ring_collection)): ?>
<section class="section" style="background-color: var(--pearl-cream);">
    <div class="container">
        <div class="section-title">
            <h2>New Ring Collection</h2>
            <p>Discover our exquisite pearl rings</p>
        </div>

        <div class="row">
            <?php foreach (array_slice($ring_collection, 0, 8) as $product): ?>
                <div class="col-lg-3 col-md-4 col-sm-6 col-6 mb-4">
                    <?php include __DIR__ . '/includes/components/product-card.php'; ?>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="text-center mt-4">
            <a href="<?php echo SITE_URL; ?>/shop.php?category=ring" class="btn btn-outline">View All Rings</a>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Bracelet Collection -->
<?php if (!empty($bracelet_collection)): ?>
<section class="section">
    <div class="container">
        <div class="section-title">
            <h2>New Bracelet Collection</h2>
            <p>Elegant pearl bracelets for every occasion</p>
        </div>

        <div class="row">
            <?php foreach (array_slice($bracelet_collection, 0, 8) as $product): ?>
                <div class="col-lg-3 col-md-4 col-sm-6 col-6 mb-4">
                    <?php include __DIR__ . '/includes/components/product-card.php'; ?>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="text-center mt-4">
            <a href="<?php echo SITE_URL; ?>/shop.php?category=bracelet" class="btn btn-outline">View All Bracelets</a>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Why Choose Us -->
<section class="section" style="background-color: var(--pearl-cream);">
    <div class="container">
        <div class="section-title">
            <h2>Why Choose Pearlora</h2>
            <p>What makes us different from others</p>
        </div>
        
        <div class="row">
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="feature-box text-center">
                    <div class="feature-icon">
                        <i class="fas fa-gem fa-3x"></i>
                    </div>
                    <h4>100% Genuine Pearl</h4>
                    <p>We use only authentic, high-quality pearls in all our jewellery pieces.</p>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="feature-box text-center">
                    <div class="feature-icon">
                        <i class="fas fa-hand-holding-heart fa-3x"></i>
                    </div>
                    <h4>Handcrafted with Love</h4>
                    <p>Each piece is carefully handcrafted by skilled artisans.</p>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="feature-box text-center">
                    <div class="feature-icon">
                        <i class="fas fa-shipping-fast fa-3x"></i>
                    </div>
                    <h4>Fast Delivery</h4>
                    <p>Quick and reliable delivery across Bangladesh.</p>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="feature-box text-center">
                    <div class="feature-icon">
                        <i class="fas fa-headset fa-3x"></i>
                    </div>
                    <h4>24/7 Support</h4>
                    <p>Our customer support team is always ready to help you.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials -->
<section class="section">
    <div class="container">
        <div class="section-title">
            <h2>What Our Customers Say</h2>
            <p>Real reviews from our satisfied customers</p>
        </div>
        
        <div class="row">
            <?php foreach ($testimonials as $testimonial): ?>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="testimonial-card">
                        <div class="testimonial-header">
                            <?php if ($testimonial['customer_image']): ?>
                                <img src="<?php echo SITE_URL; ?>/assets/images/testimonials/<?php echo htmlspecialchars($testimonial['customer_image']); ?>"
                                     alt="Customer" class="img-fluid rounded-circle">
                            <?php else: ?>
                                <div class="testimonial-avatar">
                                    C
                                </div>
                            <?php endif; ?>
                            <div class="testimonial-info">
                                <h5>Customer</h5>
                                <div class="rating-stars">
                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                        <i class="fas fa-star <?php echo $i <= ($testimonial['rating'] ?? 5) ? '' : 'far'; ?>"></i>
                                    <?php endfor; ?>
                                </div>
                            </div>
                        </div>
                        <div class="testimonial-body">
                            <p>"<?php echo htmlspecialchars($testimonial['review'] ?? 'Great product!'); ?>"</p>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/components/footer.php'; ?>
