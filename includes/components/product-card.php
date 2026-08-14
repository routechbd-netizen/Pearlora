<?php
/**
 * Pearlora Jewellery - Product Card Component
 * This file is included in product grids
 */

if (!isset($product)) {
    return;
}

$product_image = $product['main_image'] ?? 'placeholder.jpg';
$product_name = htmlspecialchars($product['name']);
$product_price = formatPrice($product['price']);
$product_slug = $product['slug'] ?? '';
$category_slug = $product['category_slug'] ?? '';
$product_id = $product['id'];
$stock_quantity = $product['stock_quantity'] ?? 0;
$stock_status = $product['stock_status'] ?? 'in_stock';
?>

<div class="product-card">
    <div class="product-image">
        <a href="<?php echo SITE_URL; ?>/product.php?id=<?php echo $product_id; ?>">
            <img src="<?php echo SITE_URL; ?>/assets/images/products/<?php echo htmlspecialchars($product_image); ?>" 
                 alt="<?php echo $product_name; ?>">
        </a>
        
        <?php if ($product['compare_price'] && $product['compare_price'] > $product['price']): ?>
            <div class="product-badges">
                <span class="product-badge sale">Sale</span>
            </div>
        <?php endif; ?>
        
        <div class="product-actions">
            <button class="product-action-btn quick-view-btn" data-product-id="<?php echo $product_id; ?>">
                <i class="far fa-eye"></i>
            </button>
        </div>
    </div>
    
    <div class="product-info">
        <div class="product-category">
            <?php if (!empty($product['category_slug'])): ?>
                <a href="<?php echo SITE_URL; ?>/shop.php?category=<?php echo $product['category_slug']; ?>">
                    <?php echo htmlspecialchars($product['category_name'] ?? ''); ?>
                </a>
            <?php else: ?>
                <?php echo htmlspecialchars($product['category_name'] ?? ''); ?>
            <?php endif; ?>
        </div>
        <a href="<?php echo SITE_URL; ?>/product.php?id=<?php echo $product_id; ?>" class="product-name">
            <?php echo $product_name; ?>
        </a>
        
        <div class="product-price">
            <span class="current-price"><?php echo $product_price; ?></span>
            <?php if ($product['compare_price'] && $product['compare_price'] > $product['price']): ?>
                <span class="old-price"><?php echo formatPrice($product['compare_price']); ?></span>
                <?php 
                $discount = round((($product['compare_price'] - $product['price']) / $product['compare_price']) * 100);
                ?>
                <span class="discount-badge"><?php echo $discount; ?>% OFF</span>
            <?php endif; ?>
        </div>
        
        <!-- Stock Status -->
        <?php if ($stock_quantity <= 0): ?>
            <div class="mb-2">
                <span class="stock-badge out-of-stock">Out of Stock</span>
            </div>
        <?php elseif ($stock_quantity <= 5): ?>
            <div class="mb-2">
                <span class="stock-badge low-stock">Low Stock (<?php echo $stock_quantity; ?>)</span>
            </div>
        <?php endif; ?>
        
        <div class="product-buttons">
            <button class="btn btn-outline add-to-cart-btn" 
                    data-product-id="<?php echo $product_id; ?>" 
                    data-quantity="1"
                    <?php echo $stock_quantity <= 0 ? 'disabled' : ''; ?>>
                Add to Cart
            </button>
            <button class="btn btn-primary buy-now-btn" 
                    data-product-id="<?php echo $product_id; ?>" 
                    data-quantity="1"
                    <?php echo $stock_quantity <= 0 ? 'disabled' : ''; ?>>
                Buy Now
            </button>
        </div>
    </div>
</div>
