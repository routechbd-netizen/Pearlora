<?php
/**
 * Pearlora Jewellery - Checkout Page
 */

require_once __DIR__ . '/config/helpers.php';

// Redirect if cart is empty
try {
    $db = getDB();
    
    if (isLoggedIn()) {
        $user_id = getCurrentUserId();
        $stmt = $db->prepare("SELECT COUNT(*) as count FROM cart WHERE user_id = ?");
        $stmt->execute([$user_id]);
    } else {
        $session_id = session_id();
        $stmt = $db->prepare("SELECT COUNT(*) as count FROM cart WHERE session_id = ?");
        $stmt->execute([$session_id]);
    }
    
    $result = $stmt->fetch();
    if ($result['count'] == 0) {
        redirect(SITE_URL . '/cart.php');
    }
} catch (PDOException $e) {
    redirect(SITE_URL . '/cart.php');
}

$page_title = 'Checkout - ' . SITE_NAME;

// Get cart items and user info
$cart_items = [];
$subtotal = 0;
$shipping_charge = 0;
$total = 0;
$user_data = [];

try {
    $db = getDB();
    
    // Get cart items
    if (isLoggedIn()) {
        $user_id = getCurrentUserId();
        $stmt = $db->prepare("
            SELECT c.*, p.name, p.price, p.main_image, p.stock_quantity 
            FROM cart c
            JOIN products p ON c.product_id = p.id
            WHERE c.user_id = ? AND p.status = 'active'
        ");
        $stmt->execute([$user_id]);
        
        // Get user data
        $stmt = $db->prepare("SELECT * FROM customers WHERE id = ?");
        $stmt->execute([$user_id]);
        $user_data = $stmt->fetch();
    } else {
        $session_id = session_id();
        $stmt = $db->prepare("
            SELECT c.*, p.name, p.price, p.main_image, p.stock_quantity 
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
    
    // Default shipping (will be updated based on district selection)
    $shipping_charge = SHIPPING_OUTSIDE_DHAKA;
    $total = $subtotal + $shipping_charge;
    
} catch (PDOException $e) {
    $error = "Database error: " . $e->getMessage();
}

// Bangladeshi districts
$districts = [
    'Dhaka' => 'inside_dhaka',
    'Gazipur' => 'outside_dhaka',
    'Narayanganj' => 'outside_dhaka',
    'Manikganj' => 'outside_dhaka',
    'Munshiganj' => 'outside_dhaka',
    'Rajbari' => 'outside_dhaka',
    'Faridpur' => 'outside_dhaka',
    'Gopalganj' => 'outside_dhaka',
    'Madari' => 'outside_dhaka',
    'Shariatpur' => 'outside_dhaka',
    'Kishoreganj' => 'outside_dhaka',
    'Narsingdi' => 'outside_dhaka',
    'Tangail' => 'outside_dhaka',
    'Chittagong' => 'outside_dhaka',
    'Coxs Bazar' => 'outside_dhaka',
    'Comilla' => 'outside_dhaka',
    'Brahmanbaria' => 'outside_dhaka',
    'Rangamati' => 'outside_dhaka',
    'Noakhali' => 'outside_dhaka',
    'Chandpur' => 'outside_dhaka',
    'Lakshmipur' => 'outside_dhaka',
    'Feni' => 'outside_dhaka',
    'Khagrachhari' => 'outside_dhaka',
    'Bandarban' => 'outside_dhaka',
    'Sylhet' => 'outside_dhaka',
    'Moulvibazar' => 'outside_dhaka',
    'Habiganj' => 'outside_dhaka',
    'Sunamganj' => 'outside_dhaka',
    'Rajshahi' => 'outside_dhaka',
    'Pabna' => 'outside_dhaka',
    'Sirajganj' => 'outside_dhaka',
    'Bogra' => 'outside_dhaka',
    'Naogaon' => 'outside_dhaka',
    'Natore' => 'outside_dhaka',
    'Joypurhat' => 'outside_dhaka',
    'Chapainawabganj' => 'outside_dhaka',
    'Khulna' => 'outside_dhaka',
    'Bagerhat' => 'outside_dhaka',
    'Satkhira' => 'outside_dhaka',
    'Narail' => 'outside_dhaka',
    'Jessore' => 'outside_dhaka',
    'Magura' => 'outside_dhaka',
    'Jhenaidah' => 'outside_dhaka',
    'Kushtia' => 'outside_dhaka',
    'Chuadanga' => 'outside_dhaka',
    'Meherpur' => 'outside_dhaka',
    'Barisal' => 'outside_dhaka',
    'Bhola' => 'outside_dhaka',
    'Patuakhali' => 'outside_dhaka',
    'Pirojpur' => 'outside_dhaka',
    'Barguna' => 'outside_dhaka',
    'Jhalokati' => 'outside_dhaka',
    'Rangpur' => 'outside_dhaka',
    'Dinajpur' => 'outside_dhaka',
    'Gaibandha' => 'outside_dhaka',
    'Kurigram' => 'outside_dhaka',
    'Lalmonirhat' => 'outside_dhaka',
    'Nilphamari' => 'outside_dhaka',
    'Thakurgaon' => 'outside_dhaka',
    'Panchagarh' => 'outside_dhaka',
    'Mymensingh' => 'outside_dhaka',
    'Jamalpur' => 'outside_dhaka',
    'Sherpur' => 'outside_dhaka',
    'Netrokona' => 'outside_dhaka'
];

require_once __DIR__ . '/includes/components/header.php';
?>

<section class="section" style="padding: 80px 0; background-color: var(--pearl-cream);">
    <div class="container">
        <div class="row">
            <!-- Order Summary - Mobile First, Desktop Second -->
            <div class="col-lg-4 order-1 order-lg-2">
                <div class="card">
                    <div class="card-body">
                        <h4 class="mb-4" style="font-family: 'Playfair Display', serif; color: var(--gold);">
                            Order Summary
                        </h4>

                        <div class="cart-items mb-3">
                            <?php foreach ($cart_items as $item): ?>
                                <div class="d-flex align-items-center mb-3">
                                    <img src="<?php echo SITE_URL; ?>/assets/images/products/<?php echo htmlspecialchars($item['main_image'] ?? 'placeholder.jpg'); ?>"
                                         alt="<?php echo htmlspecialchars($item['name']); ?>"
                                         class="img-fluid rounded me-3"
                                         style="width: 60px; height: 60px; object-fit: cover;">
                                    <div class="flex-grow-1">
                                        <h6 class="mb-1"><?php echo htmlspecialchars($item['name']); ?></h6>
                                        <small class="text-muted"><?php echo $item['quantity']; ?> x <?php echo formatPrice($item['price']); ?></small>
                                    </div>
                                    <span><?php echo formatPrice($item['price'] * $item['quantity']); ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <hr>

                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal</span>
                            <span id="subtotal"><?php echo formatPrice($subtotal); ?></span>
                        </div>

                        <div class="d-flex justify-content-between mb-2">
                            <span>Shipping</span>
                            <span id="shipping"><?php echo formatPrice($shipping_charge); ?></span>
                        </div>

                        <hr>

                        <div class="d-flex justify-content-between mb-4">
                            <strong>Total</strong>
                            <strong style="color: var(--gold); font-size: 20px;" id="total"><?php echo formatPrice($total); ?></strong>
                        </div>

                        <!-- Trust Badges -->
                        <div class="text-center mb-3">
                            <p class="small text-muted mb-2">Secure Payment</p>
                            <i class="fas fa-lock fa-2x" style="color: var(--gold);"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Checkout Form - Desktop First, Mobile Second -->
            <div class="col-lg-8 order-2 order-lg-1">
                <div class="card mb-4">
                    <div class="card-body">
                        <h2 class="mb-4" style="font-family: 'Playfair Display', serif; color: var(--gold);">
                            Checkout
                        </h2>

                        <form id="checkoutForm" method="POST" action="">
                            <!-- Billing Details -->
                            <h5 class="mb-3">Billing Details</h5>

                            <div class="row">
                                <div class="col-md-12 mb-3">
                                    <label class="form-label">Full Name *</label>
                                    <input type="text" class="form-control" name="billing_name" required
                                           value="<?php echo htmlspecialchars($user_data['first_name'] ?? ''); ?> <?php echo htmlspecialchars($user_data['last_name'] ?? ''); ?>">
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Phone Number *</label>
                                    <input type="tel" class="form-control" name="billing_phone" required
                                           value="<?php echo htmlspecialchars($user_data['phone'] ?? ''); ?>"
                                           placeholder="01712345678">
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Email (Optional)</label>
                                    <input type="email" class="form-control" name="billing_email"
                                           value="<?php echo htmlspecialchars($user_data['email'] ?? ''); ?>">
                                </div>

                                <div class="col-md-12 mb-3">
                                    <label class="form-label">Full Address *</label>
                                    <textarea class="form-control" name="billing_address" rows="3" required
                                              placeholder="House no, Road no, Area details"><?php echo htmlspecialchars($user_data['billing_address'] ?? ''); ?></textarea>
                                </div>

                                <div class="col-md-12 mb-3">
                                    <label class="form-label">Order Notes (Optional)</label>
                                    <textarea class="form-control" name="order_notes" rows="2"
                                              placeholder="Any special instructions for your order"></textarea>
                                </div>
                            </div>

                            <!-- Shipping Method -->
                            <h5 class="mb-3 mt-4">Shipping Method</h5>

                            <div class="mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="shipping_zone"
                                           id="inside_dhaka" value="inside_dhaka" data-cost="<?php echo SHIPPING_INSIDE_DHAKA; ?>">
                                    <label class="form-check-label" for="inside_dhaka">
                                        Inside Dhaka - <?php echo formatPrice(SHIPPING_INSIDE_DHAKA); ?>
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="shipping_zone"
                                           id="outside_dhaka" value="outside_dhaka" data-cost="<?php echo SHIPPING_OUTSIDE_DHAKA; ?>" checked>
                                    <label class="form-check-label" for="outside_dhaka">
                                        Outside Dhaka - <?php echo formatPrice(SHIPPING_OUTSIDE_DHAKA); ?>
                                    </label>
                                </div>
                                <?php // Commented out free shipping message
                                // if ($subtotal >= FREE_SHIPPING_THRESHOLD): ?>
                                    <!-- <div class="alert alert-success mt-2">
                                        <i class="fas fa-truck me-2"></i>
                                        Free shipping applied! (Order above <?php echo formatPrice(FREE_SHIPPING_THRESHOLD); ?>)
                                    </div> -->
                                <?php // endif; ?>
                            </div>

                            <!-- Payment Method -->
                            <h5 class="mb-3 mt-4">Payment Method</h5>

                            <div class="mb-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="payment_method"
                                           id="cod" value="cod" checked>
                                    <label class="form-check-label" for="cod">
                                        Cash on Delivery
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="payment_method"
                                           id="bank_transfer" value="bank_transfer">
                                    <label class="form-check-label" for="bank_transfer">
                                        Bank Transfer
                                    </label>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary btn-lg w-100" id="placeOrderBtn">
                                Place Order
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
// Initial total update on page load
document.addEventListener('DOMContentLoaded', function() {
    updateTotal();

    // Shipping zone change to update total
    document.querySelectorAll('input[name="shipping_zone"]').forEach(function(radio) {
        radio.addEventListener('change', updateTotal);
    });
});

function updateTotal() {
    const subtotal = <?php echo $subtotal; ?>;
    const selectedShipping = document.querySelector('input[name="shipping_zone"]:checked');

    if (!selectedShipping) {
        return;
    }

    const shippingCost = parseInt(selectedShipping.getAttribute('data-cost'));

    // Shipping charge (free shipping disabled)
    let finalShipping = shippingCost;

    const total = subtotal + finalShipping;

    const shippingEl = document.getElementById('shipping');
    const totalEl = document.getElementById('total');

    if (shippingEl) {
        shippingEl.textContent = '৳' + finalShipping.toFixed(2);
    }
    if (totalEl) {
        totalEl.textContent = '৳' + total.toFixed(2);
    }
}

// Form submission
document.getElementById('checkoutForm').addEventListener('submit', function(e) {
    e.preventDefault();

    const btn = document.getElementById('placeOrderBtn');
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Processing...';

    const formData = new FormData(this);

    fetch('<?php echo SITE_URL; ?>/api/process-order.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            window.location.href = '<?php echo SITE_URL; ?>/order-success.php?order_id=' + data.order_id;
        } else {
            alert(data.message);
            btn.disabled = false;
            btn.innerHTML = 'Place Order';
        }
    })
    .catch(error => {
        alert('An error occurred. Please try again.');
        btn.disabled = false;
        btn.innerHTML = 'Place Order';
    });
});
</script>

<?php require_once __DIR__ . '/includes/components/footer.php'; ?>
