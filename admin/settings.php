<?php
/**
 * Pearlora Jewellery - Admin Settings
 */

require_once __DIR__ . '/../config/helpers.php';
require_once __DIR__ . '/includes/auth.php';

AdminAuth::requireLogin();

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $db = getDB();
        
        $settings = [
            'site_name' => sanitize($_POST['site_name']),
            'site_tagline' => sanitize($_POST['site_tagline']),
            'site_email' => sanitize($_POST['site_email']),
            'site_phone' => sanitize($_POST['site_phone']),
            'site_address' => sanitize($_POST['site_address']),
            'currency' => sanitize($_POST['currency']),
            'shipping_cost_inside_dhaka' => (float)$_POST['shipping_cost_inside_dhaka'],
            'shipping_cost_outside_dhaka' => (float)$_POST['shipping_cost_outside_dhaka'],
            'free_shipping_threshold' => (float)$_POST['free_shipping_threshold'],
            'cod_enabled' => isset($_POST['cod_enabled']) ? '1' : '0',
            'bank_transfer_enabled' => isset($_POST['bank_transfer_enabled']) ? '1' : '0',
            'sslcommerz_enabled' => isset($_POST['sslcommerz_enabled']) ? '1' : '0',
            'meta_title' => sanitize($_POST['meta_title']),
            'meta_description' => sanitize($_POST['meta_description']),
            'facebook_url' => sanitize($_POST['facebook_url']),
            'instagram_url' => sanitize($_POST['instagram_url']),
            'youtube_url' => sanitize($_POST['youtube_url']),
            'header_code' => $_POST['header_code'] ?? '',
            'body_code' => $_POST['body_code'] ?? '',
            'footer_code' => $_POST['footer_code'] ?? ''
        ];
        
        foreach ($settings as $key => $value) {
            $stmt = $db->prepare("UPDATE settings SET setting_value = ? WHERE setting_key = ?");
            $stmt->execute([$value, $key]);
        }
        
        $success = 'Settings updated successfully';
        
    } catch (PDOException $e) {
        $error = "Database error: " . $e->getMessage();
    }
}

// Get current settings
$settings_data = [];
try {
    $db = getDB();
    $stmt = $db->prepare("SELECT * FROM settings");
    $stmt->execute();
    $rows = $stmt->fetchAll() ?: [];
    foreach ($rows as $row) {
        $settings_data[$row['setting_key']] = $row['setting_value'];
    }
} catch (PDOException $e) {
    $error = "Database error: " . $e->getMessage();
} catch (Exception $e) {
    $error = "Error: " . $e->getMessage();
}

$page_title = 'Settings - Pearlora Admin';
include __DIR__ . '/includes/header.php';
?>

<div class="page-header">
    <h1>Website Settings</h1>
</div>

<div class="card">
    <div class="card-body">
        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <h5 class="mb-3">General Settings</h5>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Site Name</label>
                    <input type="text" class="form-control" name="site_name" 
                           value="<?php echo htmlspecialchars($settings_data['site_name'] ?? ''); ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Site Tagline</label>
                    <input type="text" class="form-control" name="site_tagline" 
                           value="<?php echo htmlspecialchars($settings_data['site_tagline'] ?? ''); ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Site Email</label>
                    <input type="email" class="form-control" name="site_email" 
                           value="<?php echo htmlspecialchars($settings_data['site_email'] ?? ''); ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Site Phone</label>
                    <input type="text" class="form-control" name="site_phone" 
                           value="<?php echo htmlspecialchars($settings_data['site_phone'] ?? ''); ?>">
                </div>
                <div class="col-12 mb-3">
                    <label class="form-label">Site Address</label>
                    <textarea class="form-control" name="site_address" rows="2"><?php echo htmlspecialchars($settings_data['site_address'] ?? ''); ?></textarea>
                </div>
            </div>
            
            <h5 class="mb-3 mt-4">Shipping Settings</h5>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label">Inside Dhaka Shipping (৳)</label>
                    <input type="number" class="form-control" name="shipping_cost_inside_dhaka" step="0.01" 
                           value="<?php echo htmlspecialchars($settings_data['shipping_cost_inside_dhaka'] ?? 70); ?>">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Outside Dhaka Shipping (৳)</label>
                    <input type="number" class="form-control" name="shipping_cost_outside_dhaka" step="0.01" 
                           value="<?php echo htmlspecialchars($settings_data['shipping_cost_outside_dhaka'] ?? 130); ?>">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Free Shipping Threshold (৳)</label>
                    <input type="number" class="form-control" name="free_shipping_threshold" step="0.01" 
                           value="<?php echo htmlspecialchars($settings_data['free_shipping_threshold'] ?? 3000); ?>">
                </div>
            </div>
            
            <h5 class="mb-3 mt-4">Payment Methods</h5>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="cod_enabled" id="cod_enabled" 
                               <?php echo ($settings_data['cod_enabled'] ?? '0') === '1' ? 'checked' : ''; ?>>
                        <label class="form-check-label" for="cod_enabled">Cash on Delivery</label>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="bank_transfer_enabled" id="bank_transfer_enabled" 
                               <?php echo ($settings_data['bank_transfer_enabled'] ?? '0') === '1' ? 'checked' : ''; ?>>
                        <label class="form-check-label" for="bank_transfer_enabled">Bank Transfer</label>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="sslcommerz_enabled" id="sslcommerz_enabled" 
                               <?php echo ($settings_data['sslcommerz_enabled'] ?? '0') === '1' ? 'checked' : ''; ?>>
                        <label class="form-check-label" for="sslcommerz_enabled">SSLCommerz</label>
                    </div>
                </div>
            </div>
            
            <h5 class="mb-3 mt-4">SEO Settings</h5>
            <div class="row">
                <div class="col-12 mb-3">
                    <label class="form-label">Meta Title</label>
                    <input type="text" class="form-control" name="meta_title" 
                           value="<?php echo htmlspecialchars($settings_data['meta_title'] ?? ''); ?>">
                </div>
                <div class="col-12 mb-3">
                    <label class="form-label">Meta Description</label>
                    <textarea class="form-control" name="meta_description" rows="3"><?php echo htmlspecialchars($settings_data['meta_description'] ?? ''); ?></textarea>
                </div>
            </div>
            
            <h5 class="mb-3 mt-4">Social Media</h5>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label">Facebook URL</label>
                    <input type="url" class="form-control" name="facebook_url"
                           value="<?php echo htmlspecialchars($settings_data['facebook_url'] ?? ''); ?>">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Instagram URL</label>
                    <input type="url" class="form-control" name="instagram_url"
                           value="<?php echo htmlspecialchars($settings_data['instagram_url'] ?? ''); ?>">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">YouTube URL</label>
                    <input type="url" class="form-control" name="youtube_url"
                           value="<?php echo htmlspecialchars($settings_data['youtube_url'] ?? ''); ?>">
                </div>
            </div>

            <h5 class="mb-3 mt-4">Tracking Codes (Meta Pixel / GTM)</h5>
            <div class="row">
                <div class="col-12 mb-3">
                    <label class="form-label">Header Code (inside &lt;head&gt;)</label>
                    <textarea class="form-control" name="header_code" rows="4" placeholder="Paste your Meta Pixel or GTM head code here"><?php echo htmlspecialchars($settings_data['header_code'] ?? ''); ?></textarea>
                    <small class="text-muted">This code will be inserted in the &lt;head&gt; section of every page.</small>
                </div>
                <div class="col-12 mb-3">
                    <label class="form-label">Body Code (after &lt;body&gt; tag)</label>
                    <textarea class="form-control" name="body_code" rows="4" placeholder="Paste your GTM body code or noscript tags here"><?php echo htmlspecialchars($settings_data['body_code'] ?? ''); ?></textarea>
                    <small class="text-muted">This code will be inserted right after the opening &lt;body&gt; tag.</small>
                </div>
                <div class="col-12 mb-3">
                    <label class="form-label">Footer Code (before &lt;/body&gt;)</label>
                    <textarea class="form-control" name="footer_code" rows="4" placeholder="Paste any additional tracking scripts here"><?php echo htmlspecialchars($settings_data['footer_code'] ?? ''); ?></textarea>
                    <small class="text-muted">This code will be inserted before the closing &lt;/body&gt; tag.</small>
                </div>
            </div>

            <button type="submit" class="btn btn-primary mt-4">Save Settings</button>
        </form>
    </div>
</div>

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
