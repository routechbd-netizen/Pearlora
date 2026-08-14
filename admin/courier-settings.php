<?php
/**
 * Pearlora Jewellery - Admin Courier Settings
 */

require_once __DIR__ . '/includes/auth.php';

AdminAuth::requireLogin();

$page_title = 'Courier Settings - Pearlora Admin';

$courier_settings = [];
$error = null;
$success = null;

try {
    $db = getDB();
    
    // Get all courier settings
    $stmt = $db->query("SELECT * FROM courier_settings ORDER BY courier_name");
    $courier_settings = $stmt->fetchAll() ?: [];
    
    // Handle form submission
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_settings'])) {
        foreach ($_POST['couriers'] as $courier_name => $settings) {
            $api_key = sanitize($settings['api_key'] ?? '');
            $api_secret = sanitize($settings['api_secret'] ?? '');
            $api_endpoint = sanitize($settings['api_endpoint'] ?? '');
            $is_active = isset($settings['is_active']) ? 1 : 0;
            
            $stmt = $db->prepare("
                UPDATE courier_settings 
                SET api_key = ?, api_secret = ?, api_endpoint = ?, is_active = ? 
                WHERE courier_name = ?
            ");
            $stmt->execute([$api_key, $api_secret, $api_endpoint, $is_active, $courier_name]);
        }
        
        $success = 'Courier settings updated successfully!';
    }
} catch (PDOException $e) {
    $error = "Database error: " . $e->getMessage();
}

include __DIR__ . '/includes/header.php';
?>

<div class="page-header">
    <h1>Courier Settings</h1>
    <p>Configure courier API credentials for shipment integration</p>
</div>

<?php if ($error): ?>
    <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>

<?php if ($success): ?>
    <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
<?php endif; ?>

<div class="card">
    <div class="card-header">
        <h5>Courier API Configuration</h5>
    </div>
    <div class="card-body">
        <form method="POST" action="">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Courier Name</th>
                            <th>API Key</th>
                            <th>API Secret</th>
                            <th>API Endpoint</th>
                            <th>Active</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($courier_settings as $courier): ?>
                            <tr>
                                <td>
                                    <strong><?php echo ucfirst($courier['courier_name']); ?></strong>
                                </td>
                                <td>
                                    <input type="text" class="form-control" 
                                           name="couriers[<?php echo $courier['courier_name']; ?>][api_key]"
                                           value="<?php echo htmlspecialchars($courier['api_key'] ?? ''); ?>"
                                           placeholder="Enter API Key">
                                </td>
                                <td>
                                    <input type="text" class="form-control" 
                                           name="couriers[<?php echo $courier['courier_name']; ?>][api_secret]"
                                           value="<?php echo htmlspecialchars($courier['api_secret'] ?? ''); ?>"
                                           placeholder="Enter API Secret">
                                </td>
                                <td>
                                    <input type="text" class="form-control" 
                                           name="couriers[<?php echo $courier['courier_name']; ?>][api_endpoint]"
                                           value="<?php echo htmlspecialchars($courier['api_endpoint'] ?? ''); ?>"
                                           placeholder="https://api.example.com">
                                </td>
                                <td>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" 
                                               name="couriers[<?php echo $courier['courier_name']; ?>][is_active]"
                                               value="1"
                                               <?php echo $courier['is_active'] ? 'checked' : ''; ?>>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            
            <div class="alert alert-info mt-3">
                <strong>Note:</strong> Only one courier can be active at a time. The active courier will be used for creating shipments.
            </div>
            
            <button type="submit" name="save_settings" class="btn btn-primary mt-3">
                Save Settings
            </button>
        </form>
    </div>
</div>

<div class="card mt-4">
    <div class="card-header">
        <h5>Courier API Documentation Links</h5>
    </div>
    <div class="card-body">
        <ul class="list-group">
            <li class="list-group-item">
                <strong>Pathao:</strong> <a href="https://docs.pathao.com/" target="_blank">https://docs.pathao.com/</a>
            </li>
            <li class="list-group-item">
                <strong>RedX:</strong> <a href="https://redx.com.bd/developer-api" target="_blank">https://redx.com.bd/developer-api</a>
            </li>
            <li class="list-group-item">
                <strong>Steadfast:</strong> <a href="https://steadfast.com.bd/api-documentation" target="_blank">https://steadfast.com.bd/api-documentation</a>
            </li>
            <li class="list-group-item">
                <strong>Paperfly:</strong> <a href="https://paperfly.com.bd/api" target="_blank">https://paperfly.com.bd/api</a>
            </li>
            <li class="list-group-item">
                <strong>eCourier:</strong> <a href="https://ecourier.com.bd/api" target="_blank">https://ecourier.com.bd/api</a>
            </li>
        </ul>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
