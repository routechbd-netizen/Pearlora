<?php
/**
 * Pearlora Jewellery - Product Details Page
 */

require_once __DIR__ . '/config/helpers.php';

$product_id = $_GET['id'] ?? 0;

if (!$product_id) {
    redirect(SITE_URL . '/shop.php');
}

// Initialize variables with default values
$product = null;
$product_images = [];
$gallery_images = [];
$related_products = [];
$recently_viewed = [];
$reviews = [];
$avg_rating = 0;
$page_title = SITE_NAME;
$error = null;

try {
    $db = getDB();
    
    // Get product details
    $stmt = $db->prepare("
        SELECT p.*, c.name as category_name, c.slug as category_slug
        FROM products p 
        LEFT JOIN categories c ON p.category_id = c.id 
        WHERE p.id = ? AND p.status = 'active'
    ");
    $stmt->execute([$product_id]);
    $product = $stmt->fetch();
    
    if (!$product) {
        redirect(SITE_URL . '/shop.php');
    }
    
    $page_title = $product['name'] . ' - ' . SITE_NAME;
    
    // Increment product views
    $stmt = $db->prepare("UPDATE products SET views = views + 1 WHERE id = ?");
    $stmt->execute([$product_id]);
    
    // Add to recently viewed
    if (isLoggedIn()) {
        $user_id = getCurrentUserId();
        $stmt = $db->prepare("INSERT IGNORE INTO recently_viewed (user_id, product_id) VALUES (?, ?)");
        $stmt->execute([$user_id, $product_id]);
    } else {
        $session_id = session_id();
        $stmt = $db->prepare("INSERT IGNORE INTO recently_viewed (session_id, product_id) VALUES (?, ?)");
        $stmt->execute([$session_id, $product_id]);
    }
    
    // Get product images from gallery
    try {
        $stmt = $db->prepare("SELECT * FROM product_images WHERE product_id = ? ORDER BY sort_order");
        $stmt->execute([$product_id]);
        $gallery_images = $stmt->fetchAll() ?: [];
        
        // Additional debug: Try direct query
        $direct_query = "SELECT * FROM product_images WHERE product_id = $product_id";
        $direct_result = $db->query($direct_query);
        $direct_images = $direct_result ? $direct_result->fetchAll() : [];
        
        // Use direct query result if prepared statement returns empty
        if (empty($gallery_images) && !empty($direct_images)) {
            $gallery_images = $direct_images;
        }
        
        // Force use of direct query as fallback
        if (empty($gallery_images)) {
            $gallery_images = $direct_images;
        }
    } catch (PDOException $e) {
        // Table might not exist
        $gallery_images = [];
    }

    // Build product images array - always include main image first, then gallery images
    $product_images = [];

    // Add main image first
    if (!empty($product['main_image'])) {
        $product_images[] = [
            'id' => 0,
            'product_id' => $product_id,
            'image' => $product['main_image'],
            'sort_order' => 0
        ];
    }

    // Add all gallery images
    foreach ($gallery_images as $gallery_image) {
        $product_images[] = $gallery_image;
    }
    
    // Get related products
    $stmt = $db->prepare("
        SELECT p.*, c.name as category_name, c.slug as category_slug
        FROM products p 
        LEFT JOIN categories c ON p.category_id = c.id 
        WHERE p.category_id = ? AND p.id != ? AND p.status = 'active'
        ORDER BY RAND()
        LIMIT 8
    ");
    $stmt->execute([$product['category_id'], $product_id]);
    $related_products = $stmt->fetchAll() ?: [];
    
    // Get recently viewed products
    if (isLoggedIn()) {
        $user_id = getCurrentUserId();
        $stmt = $db->prepare("
            SELECT p.*, c.name as category_name, c.slug as category_slug
            FROM recently_viewed rv
            JOIN products p ON rv.product_id = p.id
            LEFT JOIN categories c ON p.category_id = c.id
            WHERE rv.user_id = ? AND rv.product_id != ? AND p.status = 'active'
            ORDER BY rv.created_at DESC
            LIMIT 4
        ");
        $stmt->execute([$user_id, $product_id]);
    } else {
        $session_id = session_id();
        $stmt = $db->prepare("
            SELECT p.*, c.name as category_name, c.slug as category_slug
            FROM recently_viewed rv
            JOIN products p ON rv.product_id = p.id
            LEFT JOIN categories c ON p.category_id = c.id
            WHERE rv.session_id = ? AND rv.product_id != ? AND p.status = 'active'
            ORDER BY rv.created_at DESC
            LIMIT 4
        ");
        $stmt->execute([$session_id, $product_id]);
    }
    $recently_viewed = $stmt->fetchAll() ?: [];
    
    // Get reviews (handle case where reviews table might not exist)
    try {
        $stmt = $db->prepare("
            SELECT r.*, u.first_name, u.last_name
            FROM reviews r
            LEFT JOIN customers u ON r.user_id = u.id
            WHERE r.product_id = ? AND r.status = 'approved'
            ORDER BY r.created_at DESC
        ");
        $stmt->execute([$product_id]);
        $reviews = $stmt->fetchAll() ?: [];
        
        // Calculate average rating
        if (!empty($reviews)) {
            $total_rating = array_sum(array_column($reviews, 'rating'));
            $avg_rating = round($total_rating / count($reviews), 1);
        }
    } catch (PDOException $e) {
        // Reviews table might not exist, continue with empty reviews
        $reviews = [];
        $avg_rating = 0;
    }
    
} catch (PDOException $e) {
    $error = "Database error: " . $e->getMessage();
} catch (Exception $e) {
    $error = "Error: " . $e->getMessage();
}

include __DIR__ . '/includes/components/header.php';
?>

<?php if ($product): ?>

<!-- Structured Data - Product Schema -->
<script type="application/ld+json">
{
  "@context": "https://schema.org/",
  "@type": "Product",
  "name": "<?php echo htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8'); ?>",
  "image": "<?php echo SITE_URL; ?>/assets/images/products/<?php echo htmlspecialchars($product['main_image'] ?? '', ENT_QUOTES, 'UTF-8'); ?>",
  "description": "<?php echo htmlspecialchars(strip_tags($product['description'] ?? ($product['short_description'] ?? '')), ENT_QUOTES, 'UTF-8'); ?>",
  "sku": "<?php echo htmlspecialchars($product['sku'] ?? '', ENT_QUOTES, 'UTF-8'); ?>",
  "brand": {
    "@type": "Brand",
    "name": "Pearlora"
  },
  "offers": {
    "@type": "Offer",
    "url": "<?php echo SITE_URL; ?>/product.php?id=<?php echo (int)$product['id']; ?>",
    "priceCurrency": "BDT",
    "price": "<?php echo htmlspecialchars($product['price'], ENT_QUOTES, 'UTF-8'); ?>",
    "availability": "<?php echo ((int)$product['stock_quantity'] > 0) ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock'; ?>",
    "seller": {
      "@type": "Organization",
      "name": "Pearlora Jewellery"
    }
  },
  "aggregateRating": {
    "@type": "AggregateRating",
    "ratingValue": "<?php echo $avg_rating; ?>",
    "reviewCount": "<?php echo count($reviews); ?>"
  }
}
</script>

<!-- Structured Data - Breadcrumb Schema -->
<script type="application/ld+json">
{
  "@context": "https://schema.org/",
  "@type": "BreadcrumbList",
  "itemListElement": [
    {
      "@type": "ListItem",
      "position": 1,
      "name": "Home",
      "item": "<?php echo SITE_URL; ?>/"
    },
    {
      "@type": "ListItem",
      "position": 2,
      "name": "Shop",
      "item": "<?php echo SITE_URL; ?>/shop.php"
    },
    {
      "@type": "ListItem",
      "position": 3,
      "name": "<?php echo htmlspecialchars($product['category_name'], ENT_QUOTES, 'UTF-8'); ?>",
      "item": "<?php echo SITE_URL; ?>/shop.php?category=<?php echo urlencode($product['category_slug']); ?>"
    },
    {
      "@type": "ListItem",
      "position": 4,
      "name": "<?php echo htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8'); ?>",
      "item": "<?php echo SITE_URL; ?>/product.php?id=<?php echo (int)$product['id']; ?>"
    }
  ]
}
</script>

<?php endif; ?>

<!-- Product Details -->
<?php if ($product): ?>
<section class="section" style="padding: 40px 0;">
    <div class="container">
        <!-- Category Title -->
        <div class="product-category-header mb-3">
            <a href="<?php echo SITE_URL; ?>/shop.php?category=<?php echo urlencode($product['category_slug'] ?? ''); ?>" 
               class="product-category-title">
                <?php echo htmlspecialchars($product['category_name'] ?? 'Category', ENT_QUOTES, 'UTF-8'); ?>
            </a>
            <span class="product-category-divider">/</span>
            <span class="product-category-text">Product Details</span>
        </div>
        
        <div class="row">

            <!-- Product Images -->
            <div class="col-lg-6 mb-2">
                <div class="product-gallery">

                    <div class="main-image mb-2">
                        <img src="<?php echo SITE_URL; ?>/assets/images/products/<?php echo htmlspecialchars($product_images[0]['image'] ?? $product['main_image']); ?>"
                             alt="<?php echo htmlspecialchars($product['name']); ?>"
                             class="img-fluid rounded"
                             id="mainProductImage"
                             style="max-height: 400px; object-fit: contain; margin: 0 auto; display: block;"
                             onerror="this.src='<?php echo SITE_URL; ?>/assets/images/placeholder.jpg';">
                    </div>

                    <?php if (!empty($gallery_images)): ?>
                        <div class="thumbnail-images">
                            <?php foreach ($gallery_images as $index => $image): ?>
                                <img
                                    src="<?php echo SITE_URL; ?>/assets/images/products/<?php echo htmlspecialchars($image['image']); ?>"
                                    class="thumbnail"
                                    data-src="<?php echo SITE_URL; ?>/assets/images/products/<?php echo htmlspecialchars($image['image']); ?>"
                                    onclick="changeMainImage(this)"
                                    onerror="this.style.display='none';"
                                    alt="Gallery image <?php echo $index + 1; ?>"
                                    style="border: 2px solid #ddd;">
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-warning mt-2" style="font-size: 12px;">
                            No gallery images (<?php echo count($gallery_images); ?> found for product ID <?php echo $product_id; ?>)
                        </div>
                    <?php endif; ?>

                </div>
            </div>

            <!-- Product Info -->
            <div class="col-lg-6">

                <div class="product-category mb-2">
                    <?php echo htmlspecialchars($product['category_name'] ?? ''); ?>
                </div>

                <h3 style="font-size: 24px; font-weight: 600; margin-bottom: 15px;"><?php echo htmlspecialchars($product['name'] ?? ''); ?></h3>

                <div class="mb-3">
                    <?php if (!empty($product['compare_price']) && $product['compare_price'] > $product['price']): ?>

                        <span class="text-decoration-line-through text-muted">
                            <?php echo formatPrice($product['compare_price']); ?>
                        </span>

                        <span class="fs-3 fw-bold text-danger">
                            <?php echo formatPrice($product['price']); ?>
                        </span>

                    <?php else: ?>

                        <span class="fs-3 fw-bold">
                            <?php echo formatPrice($product['price']); ?>
                        </span>

                    <?php endif; ?>
                </div>

                <!-- Quantity -->
                <div class="mb-2">

                    <label class="form-label" style="font-size: 14px;">
                        Quantity
                    </label>

                    <div class="d-flex align-items-center">

                        <button type="button"
                                class="btn btn-outline-secondary"
                                style="padding: 5px 12px; font-size: 14px;"
                                onclick="decrementQuantity()">
                            -
                        </button>

                        <input
                            type="number"
                            id="productQuantity"
                            class="form-control text-center mx-2"
                            style="width:60px; font-size: 14px;"
                            value="1"
                            min="1"
                            max="<?php echo $product['stock_quantity']; ?>"
                            readonly>

                        <button type="button"
                                class="btn btn-outline-secondary"
                                style="padding: 5px 12px; font-size: 14px;"
                                onclick="incrementQuantity()">
                            +
                        </button>

                    </div>

                </div>

                <!-- Buttons -->
                <div class="d-flex gap-2 flex-wrap mb-4">

                    <button
                        id="addToCartBtn"
                        class="btn btn-primary"
                        data-product-id="<?php echo $product['id']; ?>"
                        <?php echo ($product['stock_quantity'] <= 0) ? 'disabled' : ''; ?>>

                        <i class="fas fa-shopping-cart me-2"></i>
                        Add to Cart

                    </button>

                    <button
                        id="buyNowBtn"
                        class="btn btn-warning"
                        data-product-id="<?php echo $product['id']; ?>"
                        <?php echo ($product['stock_quantity'] <= 0) ? 'disabled' : ''; ?>>

                        <i class="fas fa-bolt me-2"></i>
                        Buy Now

                    </button>

                </div>

                <?php if (!empty($product['short_description'])): ?>
                    <div class="mb-4">
                        <p>
                            <?php echo nl2br(htmlspecialchars($product['short_description'])); ?>
                        </p>
                    </div>
                <?php endif; ?>

            </div>

        </div>
    </div>
</div>

<!-- Product Details Tabs -->
<div class="container mt-5">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <ul class="nav nav-tabs mb-4" id="productTabs" role="tablist">
                        <li class="nav-item">
                            <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#description">Description</button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#specifications">Specifications</button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#reviews">Reviews (<?php echo count($reviews); ?>)</button>
                        </li>
                    </ul>
                    
                    <div class="tab-content">
                        <!-- Description -->
                        <div class="tab-pane fade show active" id="description">
                            <?php if ($product['description']): ?>
                                <div class="product-description">
                                    <?php echo nl2br(htmlspecialchars($product['description'])); ?>
                                </div>
                            <?php else: ?>
                                <p class="text-muted">No description available.</p>
                            <?php endif; ?>
                        </div>
                        
                        <!-- Specifications -->
                        <div class="tab-pane fade" id="specifications">
                            <table class="table">
                                <tbody>
                                    <tr>
                                        <th>SKU</th>
                                        <td><?php echo htmlspecialchars($product['sku'] ?? 'N/A'); ?></td>
                                    </tr>
                                    <tr>
                                        <th>Category</th>
                                        <td><?php echo htmlspecialchars($product['category_name']); ?></td>
                                    </tr>
                                    <tr>
                                        <th>Weight</th>
                                        <td><?php echo $product['weight'] ? $product['weight'] . 'g' : 'N/A'; ?></td>
                                    </tr>
                                    <tr>
                                        <th>Stock Status</th>
                                        <td>
                                            <?php if ($product['stock_quantity'] <= 0): ?>
                                                <span class="badge bg-danger">Out of Stock</span>
                                            <?php elseif ($product['stock_quantity'] <= 5): ?>
                                                <span class="badge bg-warning">Low Stock</span>
                                            <?php else: ?>
                                                <span class="badge bg-success">In Stock</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        
                        <!-- Reviews -->
                        <div class="tab-pane fade" id="reviews">
                            <div class="row">
                                <div class="col-md-4 mb-4">
                                    <div class="review-summary mb-4 p-4" style="background-color: var(--pearl-cream);">
                                        <div class="text-center">
                                            <div class="average-rating mb-3">
                                                <div class="rating-number"><?php echo $avg_rating; ?></div>
                                                <div class="rating-stars">
                                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                                        <i class="fas fa-star <?php echo $i <= round($avg_rating) ? '' : 'far'; ?>"></i>
                                                    <?php endfor; ?>
                                                </div>
                                                <div class="total-reviews mt-2"><?php echo count($reviews ?? []); ?> Reviews</div>
                                            </div>
                                        </div>
                                        
                                        <?php if (isLoggedIn()): ?>
                                            <button class="btn btn-primary w-100" data-bs-toggle="modal" data-bs-target="#reviewModal">
                                                Write a Review
                                            </button>
                                        <?php else: ?>
                                            <a href="<?php echo SITE_URL; ?>/login.php" class="btn btn-primary w-100">
                                                Login to Write a Review
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                
                                <div class="col-md-8">
                                    <?php if (empty($reviews)): ?>
                                        <p class="text-muted">
                                            No reviews yet. Be the first to review this product!
                                        </p>
                                    <?php else: ?>

                                        <?php foreach ($reviews as $review): ?>

                                            <div class="review-item mb-4 pb-4" style="border-bottom:1px solid var(--light-beige);">

                                                <div class="review-header d-flex align-items-center mb-2">

                                                    <strong>
                                                        <?php echo htmlspecialchars($review['first_name'].' '.$review['last_name']); ?>
                                                    </strong>

                                                    <div class="rating-stars ms-2">
                                                        <?php for($i=1;$i<=5;$i++): ?>
                                                            <i class="fas fa-star <?php echo ($i <= $review['rating']) ? '' : 'far'; ?>"></i>
                                                        <?php endfor; ?>
                                                    </div>

                                                    <small class="text-muted ms-auto">
                                                        <?php echo date('M d, Y', strtotime($review['created_at'])); ?>
                                                    </small>

                                                </div>

                                                <p class="mb-0">
                                                    <?php echo nl2br(htmlspecialchars($review['review'])); ?>
                                                </p>

                                            </div>

                                        <?php endforeach; ?>

                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Related Products -->
<?php if (!empty($related_products)): ?>

<div class="row mt-5">
    <div class="col-12">
        <div class="section-title">
            <h2>Related Products</h2>
        </div>
    </div>
</div>

<div class="row">

<?php
$mainProduct = $product;

foreach ($related_products as $related_product):
    $product = $related_product;
?>

    <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
        <?php include __DIR__.'/includes/components/product-card.php'; ?>
    </div>

<?php
endforeach;

$product = $mainProduct;
?>

</div>

<?php endif; ?>

</div>
</section>

<!-- Review Modal -->
<div class="modal fade" id="reviewModal" tabindex="-1">

    <div class="modal-dialog">

        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Write a Review</h5>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal">
                </button>
            </div>

            <div class="modal-body">

                <form id="reviewForm">

                    <div class="mb-3">

                        <label class="form-label">
                            Rating
                        </label>

                        <div class="rating-input">

                            <?php for($i=1;$i<=5;$i++): ?>

                                <i class="far fa-star rating-star"
                                   data-rating="<?php echo $i; ?>">
                                </i>

                            <?php endfor; ?>

                        </div>

                        <input
                            type="hidden"
                            id="ratingInput"
                            name="rating"
                            value="5">

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Your Review
                        </label>

                        <textarea
                            class="form-control"
                            name="review"
                            rows="5"
                            required></textarea>

                    </div>

                    <button type="submit"
                            class="btn btn-primary">

                        Submit Review

                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

<!-- Related Products -->
<?php 
$mainProduct = $product;
if (!empty($related_products)): 
?>

<div class="container mt-5">
    <div class="row">
        <div class="col-12">
            <div class="section-title">
                <h2>Related Products</h2>
            </div>
        </div>
    </div>
    
    <div class="row">
        <?php foreach ($related_products as $related_product): ?>
            <?php $product = $related_product; ?>
            <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                <?php include __DIR__ . '/includes/components/product-card.php'; ?>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php 
endif; 
$product = $mainProduct;
?>

</section>

<!-- Review Modal -->
<div class="modal fade" id="reviewModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Write a Review</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="reviewForm">
                    <div class="mb-3">
                        <label class="form-label">Rating</label>
                        <div class="rating-input">
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <i class="far fa-star rating-star" data-rating="<?php echo $i; ?>"></i>
                            <?php endfor; ?>
                        </div>
                        <input type="hidden" name="rating" id="ratingInput" value="5">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Your Review</label>
                        <textarea class="form-control" name="review" rows="5" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Submit Review</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    // Change Main Image
    window.changeMainImage = function(thumbnail) {
        const mainImage = document.getElementById('mainProductImage');
        if (!mainImage) return;

        mainImage.src = thumbnail.dataset.src;

        document.querySelectorAll('.thumbnail').forEach(img=>{
            img.classList.remove('active');
        });

        thumbnail.classList.add('active');
    };

    // Quantity +
    window.incrementQuantity = function () {
        let qty = document.getElementById('productQuantity');

        let max = parseInt(qty.max);
        let value = parseInt(qty.value);

        if(value < max){
            qty.value = value + 1;
        }
    };

    // Quantity -
    window.decrementQuantity = function () {
        let qty = document.getElementById('productQuantity');

        let value = parseInt(qty.value);

        if(value > 1){
            qty.value = value - 1;
        }
    };

    // Rating
    document.querySelectorAll('.rating-star').forEach(function(star){

        star.addEventListener('click',function(){

            let rating = this.dataset.rating;

            document.getElementById('ratingInput').value = rating;

            document.querySelectorAll('.rating-star').forEach(function(s){

                if(parseInt(s.dataset.rating) <= rating){
                    s.classList.remove('far');
                    s.classList.add('fas');
                }else{
                    s.classList.remove('fas');
                    s.classList.add('far');
                }

            });

        });

    });

    // Review Form
    const reviewForm = document.getElementById('reviewForm');

    if(reviewForm){

        reviewForm.addEventListener('submit',function(e){

            e.preventDefault();

            let formData = new FormData(this);
            formData.append("product_id","<?php echo $product['id']; ?>");

            fetch("<?php echo SITE_URL; ?>/api/add-review.php",{

                method:"POST",
                body:formData

            })
            .then(res=>res.json())
            .then(data=>{

                if(data.success){

                    alert("Review submitted successfully.");
                    location.reload();

                }else{

                    alert(data.message);

                }

            })
            .catch(err=>{

                console.log(err);
                alert("Something went wrong.");

            });

        });

    }

    // Add To Cart
    const addBtn=document.getElementById("addToCartBtn");

    if(addBtn){

        addBtn.addEventListener("click",function(){

            let product=this.getAttribute("data-product-id");
            let quantity=document.getElementById("productQuantity").value;

            this.disabled=true;

            this.innerHTML='<span class="spinner-border spinner-border-sm me-2"></span>Adding...';

            let fd=new FormData();

            fd.append("product_id",product);
            fd.append("quantity",quantity);

            fetch("<?php echo SITE_URL;?>/api/add-to-cart.php",{

                method:"POST",
                body:fd

            })
            .then(res=>res.json())
            .then(data=>{

                if(data.success){

                    alert("Product Added Successfully");

                    document.querySelectorAll(".icon-count").forEach(function(el){

                        el.textContent=data.cart_count;

                    });

                }else{

                    alert(data.message);

                }

            })
            .catch(err=>{

                console.log(err);
                alert("Server Error");

            })
            .finally(()=>{

                addBtn.disabled=false;
                addBtn.innerHTML='<i class="fas fa-shopping-cart me-2"></i>Add to Cart';

            });

        });

    }

    // Buy Now
    const buyBtn=document.getElementById("buyNowBtn");

    if(buyBtn){

        buyBtn.addEventListener("click",function(){

            let product=this.getAttribute("data-product-id");
            let quantity=document.getElementById("productQuantity").value;

            let fd=new FormData();

            fd.append("product_id",product);
            fd.append("quantity",quantity);

            fetch("<?php echo SITE_URL;?>/api/add-to-cart.php",{

                method:"POST",
                body:fd

            })
            .then(res=>res.json())
            .then(data=>{

                if(data.success){

                    window.location.href="<?php echo SITE_URL;?>/checkout.php";

                }else{

                    alert(data.message);

                }

            })
            .catch(err=>{

                console.log(err);
                alert("Server Error");

            });

        });

    }

});
</script>

<?php include __DIR__ . '/includes/components/footer.php'; ?>

<?php else: ?>

<section class="section">
    <div class="container">
        <div class="alert alert-warning">
            Product not found.
            <a href="<?php echo SITE_URL; ?>/shop.php">Return to Shop</a>
        </div>
    </div>
</section>

<?php endif; ?>