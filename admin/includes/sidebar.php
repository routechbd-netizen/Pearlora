<?php
/**
 * Pearlora Jewellery - Admin Sidebar Component
 */

$admin = AdminAuth::getCurrentAdmin();
$is_moderator = ($admin['role'] ?? '') === 'moderator';
$current_page = basename($_SERVER['PHP_SELF']);
?>
<aside class="admin-sidebar">
    <div class="sidebar-header">
        <h3>Pearlora Admin</h3>
    </div>
    
    <nav class="sidebar-nav">
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link <?php echo $current_page === 'index.php' ? 'active' : ''; ?>" href="<?php echo ADMIN_URL; ?>/index.php">
                    <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo $current_page === 'products.php' ? 'active' : ''; ?>" href="<?php echo ADMIN_URL; ?>/products.php">
                    <i class="fas fa-box me-2"></i>Products
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo $current_page === 'categories.php' ? 'active' : ''; ?>" href="<?php echo ADMIN_URL; ?>/categories.php">
                    <i class="fas fa-tags me-2"></i>Categories
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo $current_page === 'orders.php' ? 'active' : ''; ?>" href="<?php echo ADMIN_URL; ?>/orders.php">
                    <i class="fas fa-shopping-cart me-2"></i>Orders
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo $current_page === 'inventory.php' ? 'active' : ''; ?>" href="<?php echo ADMIN_URL; ?>/inventory.php">
                    <i class="fas fa-warehouse me-2"></i>Inventory
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo $current_page === 'customers.php' ? 'active' : ''; ?>" href="<?php echo ADMIN_URL; ?>/customers.php">
                    <i class="fas fa-users me-2"></i>Customers
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo $current_page === 'coupons.php' ? 'active' : ''; ?>" href="<?php echo ADMIN_URL; ?>/coupons.php">
                    <i class="fas fa-ticket-alt me-2"></i>Coupons
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo $current_page === 'banners.php' ? 'active' : ''; ?>" href="<?php echo ADMIN_URL; ?>/banners.php">
                    <i class="fas fa-images me-2"></i>Banners
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo $current_page === 'testimonials.php' ? 'active' : ''; ?>" href="<?php echo ADMIN_URL; ?>/testimonials.php">
                    <i class="fas fa-quote-left me-2"></i>Testimonials
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo $current_page === 'facebook-catalogue.php' ? 'active' : ''; ?>" href="<?php echo ADMIN_URL; ?>/facebook-catalogue.php">
                    <i class="fab fa-facebook me-2"></i>Facebook Catalogue
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo $current_page === 'courier-settings.php' ? 'active' : ''; ?>" href="<?php echo ADMIN_URL; ?>/courier-settings.php">
                    <i class="fas fa-truck me-2"></i>Courier Settings
                </a>
            </li>
            <?php if (!$is_moderator): ?>
            <li class="nav-item">
                <a class="nav-link <?php echo $current_page === 'moderators.php' ? 'active' : ''; ?>" href="<?php echo ADMIN_URL; ?>/moderators.php">
                    <i class="fas fa-user-shield me-2"></i>Moderators
                </a>
            </li>
            <?php endif; ?>
            <li class="nav-item">
                <a class="nav-link <?php echo $current_page === 'settings.php' ? 'active' : ''; ?>" href="<?php echo ADMIN_URL; ?>/settings.php">
                    <i class="fas fa-cog me-2"></i>Settings
                </a>
            </li>
        </ul>
    </nav>
    
    <div class="sidebar-footer">
        <a href="<?php echo SITE_URL; ?>" target="_blank" class="btn btn-outline btn-sm">
            <i class="fas fa-external-link-alt me-2"></i>View Website
        </a>
    </div>
</aside>
