<?php
/**
 * Pearlora Jewellery - Order Success Page
 */

require_once __DIR__ . '/config/helpers.php';

$order_id = (int)($_GET['order_id'] ?? 0);

if ($order_id <= 0) {
    redirect(SITE_URL . '/shop.php');
}

$page_title = 'Order Successful - ' . SITE_NAME;

// Get order details
$order = null;

try {
    $db = getDB();

    $stmt = $db->prepare("SELECT * FROM orders WHERE id = ?");
    $stmt->execute([$order_id]);

    $order = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$order) {
        redirect(SITE_URL . '/shop.php');
    }

} catch (PDOException $e) {
    error_log("Order Success Page Error: " . $e->getMessage());
    redirect(SITE_URL . '/shop.php');
}

require_once __DIR__ . '/includes/components/header.php';
?>

<section class="section" style="padding: 80px 0; background-color: var(--pearl-cream);">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card text-center">
                    <div class="card-body py-5">

                        <div class="mb-4">
                            <i class="fas fa-check-circle fa-5x" style="color: var(--success);"></i>
                        </div>

                        <h1 style="font-family: 'Playfair Display', serif; color: var(--gold); margin-bottom: 20px;">
                            Order Successful!
                        </h1>

                        <p class="lead mb-4">
                            Thank you for your order. Your order has been placed successfully.
                        </p>

                        <div class="alert alert-info d-inline-block">
                            <strong>Order Number:</strong>
                            <?php echo htmlspecialchars($order['order_number']); ?>
                        </div>

                        <div class="mt-4">
                            <p class="mb-2">
                                We will send you an email confirmation with your order details.
                            </p>
                            <p class="mb-4">
                                You can track your order status in your account dashboard.
                            </p>
                        </div>

                        <div class="mt-5">
                            <a href="<?php echo SITE_URL; ?>/shop.php" class="btn btn-primary btn-lg me-3">
                                Continue Shopping
                            </a>

                            <?php if (isLoggedIn()): ?>
                                <a href="<?php echo SITE_URL; ?>/account.php" class="btn btn-outline btn-lg">
                                    View My Orders
                                </a>
                            <?php endif; ?>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/components/footer.php'; ?>