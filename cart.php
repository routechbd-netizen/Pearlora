<?php
/**
 * Pearlora Jewellery - Shopping Cart Page
 */

require_once __DIR__ . '/config/helpers.php';

$page_title = 'Shopping Cart - ' . SITE_NAME;

// Get cart items
$cart_items = [];
$subtotal = 0;
$shipping_charge = 0;
$total = 0;
$coupon_discount = 0;

try {
    $db = getDB();
    
    if (isLoggedIn()) {
        $user_id = getCurrentUserId();
        $stmt = $db->prepare("
            SELECT c.*, p.name, p.price, p.main_image, p.stock_quantity as stock, p.status, p.stock_status
            FROM cart c
            JOIN products p ON c.product_id = p.id
            WHERE c.user_id = ? AND p.status = 'active'
        ");
        $stmt->execute([$user_id]);
    } else {
        $session_id = session_id();
        $stmt = $db->prepare("
            SELECT c.*, p.name, p.price, p.main_image, p.stock_quantity as stock, p.status, p.stock_status
            FROM cart c
            JOIN products p ON c.product_id = p.id
            WHERE c.session_id = ? AND p.status = 'active'
        ");
        $stmt->execute([$session_id]);
    }
    
    $cart_items = $stmt->fetchAll();
    
    foreach ($cart_items as $item) {
        $subtotal += $item['price'] * $item['quantity'];
    }
    
    // Calculate shipping (default to outside Dhaka for cart page)
    $shipping_charge = calculateShipping($subtotal, 'Outside Dhaka');
    
    // Calculate total
    $total = $subtotal + $shipping_charge - $coupon_discount;
    
} catch (PDOException $e) {
    $error = "Database error: " . $e->getMessage();
}

require_once __DIR__ . '/includes/components/header.php';
?>

<section class="section cart-page" style="padding: 80px 0; background-color: var(--pearl-cream);">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <div class="card mb-4">
                    <div class="card-body">
                        <h2 class="mb-4" style="font-family: 'Playfair Display', serif; color: var(--gold);">
                            Shopping Cart
                        </h2>
                        
                        <?php if (empty($cart_items)): ?>
                            <div class="text-center py-5">
                                <i class="fas fa-shopping-bag fa-4x mb-3" style="color: var(--text-muted);"></i>
                                <h4 class="mb-3">Your cart is empty</h4>
                                <p class="text-muted mb-4">Looks like you haven't added any items to your cart yet.</p>
                                <a href="<?php echo SITE_URL; ?>/shop.php" class="btn btn-primary">
                                    Continue Shopping
                                </a>
                            </div>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>Product</th>
                                            <th>Price</th>
                                            <th>Quantity</th>
                                            <th>Total</th>
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($cart_items as $item): ?>
                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <img src="<?php echo SITE_URL; ?>/assets/images/products/<?php echo htmlspecialchars($item['main_image'] ?? 'placeholder.jpg'); ?>" 
                                                             alt="<?php echo htmlspecialchars($item['name']); ?>" 
                                                             class="img-fluid rounded me-3" 
                                                             style="width: 80px; height: 80px; object-fit: cover;">
                                                        <div>
                                                            <h6 class="mb-1"><?php echo htmlspecialchars($item['name']); ?></h6>
                                                            <small class="text-muted">
                                                                <?php if ($item['stock'] <= 0): ?>
                                                                    <span class="stock-badge out-of-stock">Out of Stock</span>
                                                                <?php elseif ($item['stock'] <= 5): ?>
                                                                    <span class="stock-badge low-stock">Low Stock (<?php echo $item['stock']; ?>)</span>
                                                                <?php else: ?>
                                                                    <span class="stock-badge in-stock">In Stock</span>
                                                                <?php endif; ?>
                                                            </small>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td><?php echo formatPrice($item['price']); ?></td>
                                                <td>
                                                    <div class="quantity-selector">
                                                        <button type="button" class="quantity-btn quantity-minus" onclick="updateCartQuantity(<?php echo $item['id']; ?>, <?php echo $item['quantity'] - 1; ?>)">-</button>
                                                        <input type="number" class="quantity-input update-cart-quantity" 
                                                               data-cart-id="<?php echo $item['id']; ?>" 
                                                               value="<?php echo $item['quantity']; ?>" 
                                                               min="1" max="<?php echo $item['stock']; ?>" readonly>
                                                        <button type="button" class="quantity-btn quantity-plus" onclick="updateCartQuantity(<?php echo $item['id']; ?>, <?php echo $item['quantity'] + 1; ?>)">+</button>
                                                    </div>
                                                </td>
                                                <td><?php echo formatPrice($item['price'] * $item['quantity']); ?></td>
                                                <td>
                                                    <button class="btn btn-sm btn-outline-danger remove-from-cart-btn" 
                                                            data-cart-id="<?php echo $item['id']; ?>">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Coupon Section -->
                <?php if (!empty($cart_items)): ?>
                    <div class="card">
                        <div class="card-body">
                            <h5 class="mb-3">Apply Coupon</h5>
                            <form class="coupon-form">
                                <div class="input-group">
                                    <input type="text" class="form-control" name="coupon_code" placeholder="Enter coupon code" required>
                                    <button type="submit" class="btn btn-primary">Apply</button>
                                </div>
                            </form>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
            
            <div class="col-lg-4">
                <?php if (!empty($cart_items)): ?>
                    <div class="card">
                        <div class="card-body">
                            <h4 class="mb-4" style="font-family: 'Playfair Display', serif; color: var(--gold);">
                                Order Summary
                            </h4>
                            
                            <div class="d-flex justify-content-between mb-3">
                                <span>Subtotal</span>
                                <span><?php echo formatPrice($subtotal); ?></span>
                            </div>
                            
                            <div class="d-flex justify-content-between mb-3">
                                <span>Shipping</span>
                                <span><?php echo formatPrice($shipping_charge); ?></span>
                            </div>
                            
                            <?php if ($coupon_discount > 0): ?>
                                <div class="d-flex justify-content-between mb-3 text-success">
                                    <span>Discount</span>
                                    <span>-<?php echo formatPrice($coupon_discount); ?></span>
                                </div>
                            <?php endif; ?>
                            
                            <hr>
                            
                            <div class="d-flex justify-content-between mb-4">
                                <strong>Total</strong>
                                <strong style="color: var(--gold); font-size: 18px;"><?php echo formatPrice($total); ?></strong>
                            </div>
                            
                            <a href="<?php echo SITE_URL; ?>/checkout.php" class="btn btn-primary w-100 mb-3">
                                Proceed to Checkout
                            </a>
                            
                            <a href="<?php echo SITE_URL; ?>/shop.php" class="btn btn-outline w-100">
                                Continue Shopping
                            </a>
                        </div>
                    </div>
                    
                    <!-- Trust Badges -->
                    <div class="card mt-3">
                        <div class="card-body">
                            <div class="row text-center">
                                <div class="col-6 mb-3">
                                    <i class="fas fa-shield-alt fa-2x mb-2" style="color: var(--gold);"></i>
                                    <p class="small mb-0">Secure Payment</p>
                                </div>
                                <div class="col-6 mb-3">
                                    <i class="fas fa-truck fa-2x mb-2" style="color: var(--gold);"></i>
                                    <p class="small mb-0">Fast Delivery</p>
                                </div>
                                <div class="col-6">
                                    <i class="fas fa-undo fa-2x mb-2" style="color: var(--gold);"></i>
                                    <p class="small mb-0">Easy Returns</p>
                                </div>
                                <div class="col-6">
                                    <i class="fas fa-headset fa-2x mb-2" style="color: var(--gold);"></i>
                                    <p class="small mb-0">24/7 Support</p>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Update cart quantity
    window.updateCartQuantity = function(cartId, newQuantity) {
        if (newQuantity < 1) return;
        
        const formData = new FormData();
        formData.append('cart_id', cartId);
        formData.append('quantity', newQuantity);
        
        fetch('<?php echo SITE_URL; ?>/api/update-cart.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert(data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred. Please try again.');
        });
    }

    // Remove from cart
    document.querySelectorAll('.remove-from-cart-btn').forEach(button => {
        button.addEventListener('click', function() {
            if (!confirm('Are you sure you want to remove this item?')) return;
            
            const cartId = this.getAttribute('data-cart-id');
            
            const formData = new FormData();
            formData.append('cart_id', cartId);
            
            fetch('<?php echo SITE_URL; ?>/api/remove-from-cart.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert(data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred. Please try again.');
            });
        });
    });

    // Coupon form submission
    const couponForm = document.querySelector('.coupon-form');
    if (couponForm) {
        couponForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            
            fetch('<?php echo SITE_URL; ?>/api/apply-coupon.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Coupon applied successfully!');
                    location.reload();
                } else {
                    alert(data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred. Please try again.');
            });
        });
    }
});
</script>

<?php require_once __DIR__ . '/includes/components/footer.php'; ?>
