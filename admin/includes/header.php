<?php
/**
 * Pearlora Jewellery - Admin Header Component
 */

$admin = AdminAuth::getCurrentAdmin();
$is_moderator = ($admin['role'] ?? '') === 'moderator';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? htmlspecialchars($page_title) : 'Admin Dashboard'; ?> - Pearlora Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="<?php echo ADMIN_URL; ?>/assets/css/admin.css" rel="stylesheet">
</head>
<body>
<div class="admin-wrapper">
    <?php include __DIR__ . '/sidebar.php'; ?>
    
    <div class="sidebar-overlay"></div>
    
    <div class="admin-main">
        <header class="admin-header">
            <div class="container-fluid">
                <div class="row align-items-center">
                    <div class="col">
                        <button class="sidebar-toggle">
                            <i class="fas fa-bars"></i>
                        </button>
                    </div>
                    <div class="col-auto">
                        <div class="admin-user">
                            <div class="dropdown">
                                <button class="btn dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                    <i class="fas fa-user-circle me-2"></i>
                                    <?php echo htmlspecialchars($admin['full_name'] ?? 'Admin'); ?>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <?php if ($is_moderator): ?>
                                        <li><a class="dropdown-item" href="<?php echo ADMIN_URL; ?>/moderator-profile.php"><i class="fas fa-user me-2"></i>Profile</a></li>
                                    <?php else: ?>
                                        <li><a class="dropdown-item" href="<?php echo ADMIN_URL; ?>/profile.php"><i class="fas fa-user me-2"></i>Profile</a></li>
                                        <li><a class="dropdown-item" href="<?php echo ADMIN_URL; ?>/settings.php"><i class="fas fa-cog me-2"></i>Settings</a></li>
                                        <li><a class="dropdown-item" href="<?php echo ADMIN_URL; ?>/moderators.php"><i class="fas fa-user-shield me-2"></i>Moderators</a></li>
                                    <?php endif; ?>
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item" href="<?php echo ADMIN_URL; ?>/logout.php"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>
        
        <main class="admin-content">
            <div class="container-fluid">
