<?php
/**
 * Pearlora Jewellery - Header Component
 */

require_once __DIR__ . '/../../config/seo.php';

if (!isset($page_title)) {
    $page_title = SITE_NAME;
}

// Generate SEO meta tags
$seo_meta = [
    'title' => $page_title,
    'description' => getSetting('meta_description', 'Premium Pearl Jewellery in Bangladesh'),
    'keywords' => getSetting('meta_keywords', 'pearl jewellery, pearl necklace, pearl pendant, pearl ring, pearl bracelet, bangladeshi jewellery, premium jewellery'),
    'og_image' => SITE_URL . '/assets/images/og-image.jpg'
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($page_title); ?></title>
    
    <!-- SEO Meta Tags -->
    <?php echo SEO::generateMetaTags($seo_meta); ?>
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="<?php echo SITE_URL; ?>/assets/images/favicon.ico">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="<?php echo SITE_URL; ?>/assets/css/style.css" rel="stylesheet">

    <!-- Header Tracking Code -->
    <?php echo getSetting('header_code', ''); ?>

    <!-- Global JavaScript Variables -->
    <script>
        window.SITE_URL = '<?php echo SITE_URL; ?>';
    </script>
</head>
<body>

<!-- Body Tracking Code -->
<?php echo getSetting('body_code', ''); ?>

<!-- Top Bar -->
<div class="top-bar">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <div class="top-bar-left">
                    <span><i class="fas fa-phone me-2"></i><?php echo getSetting('site_phone', '+880 1234-567890'); ?></span>
                    <span class="ms-3"><i class="fas fa-envelope me-2"></i><?php echo getSetting('site_email', 'info@pearlora.com'); ?></span>
                </div>
            </div>
            <div class="col-md-6 text-md-end">
                <div class="top-bar-right">
                    <a href="<?php echo getSetting('facebook_url', '#'); ?>" target="_blank"><i class="fab fa-facebook-f"></i></a>
                    <a href="<?php echo getSetting('instagram_url', '#'); ?>" target="_blank"><i class="fab fa-instagram"></i></a>
                    <a href="<?php echo getSetting('youtube_url', '#'); ?>" target="_blank"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Header -->
<header class="main-header" id="mainHeader">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-3">
                <a href="<?php echo SITE_URL; ?>" class="logo">
                    <img src="<?php echo SITE_URL; ?>/assets/images/logo.png" alt="Pearlora Jewellery" style="height: 50px;">
                </a>
            </div>
            
            <div class="col-lg-6">
                <nav class="main-nav">
                    <ul class="nav-menu">
                        <li><a href="<?php echo SITE_URL; ?>">Home</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/shop.php">Shop</a></li>
                        <li class="dropdown">
                            <a href="#" class="dropdown-toggle" data-bs-toggle="dropdown">Categories <i class="fas fa-chevron-down ms-1"></i></a>
                            <ul class="dropdown-menu">
                                <li><a href="<?php echo SITE_URL; ?>/shop.php?category=necklace">Necklace</a></li>
                                <li><a href="<?php echo SITE_URL; ?>/shop.php?category=pendant-set">Pendant Set</a></li>
                                <li><a href="<?php echo SITE_URL; ?>/shop.php?category=ring">Ring</a></li>
                                <li><a href="<?php echo SITE_URL; ?>/shop.php?category=bracelet">Bracelet</a></li>
                                <li><a href="<?php echo SITE_URL; ?>/shop.php?category=payel">Payel</a></li>
                            </ul>
                        </li>
                        <li><a href="<?php echo SITE_URL; ?>/about.php">About</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/contact.php">Contact</a></li>
                    </ul>
                </nav>
            </div>
            
            <div class="col-lg-3">
                <div class="header-icons">
                    <a href="<?php echo SITE_URL; ?>/search.php" class="header-icon">
                        <i class="fas fa-search"></i>
                    </a>
                    <a href="<?php echo SITE_URL; ?>/cart.php" class="header-icon cart-icon">
                        <i class="fas fa-shopping-bag"></i>
                        <span class="icon-count"><?php echo getCartCount(); ?></span>
                    </a>
                    <?php if (isLoggedIn()): ?>
                        <a href="<?php echo SITE_URL; ?>/account.php" class="header-icon">
                            <i class="fas fa-user"></i>
                        </a>
                    <?php else: ?>
                        <a href="<?php echo SITE_URL; ?>/login.php" class="header-icon">
                            <i class="fas fa-user"></i>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</header>

<!-- Mobile Header -->
<div class="mobile-header">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-3">
                <button class="mobile-menu-toggle">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
            <div class="col-6 text-center">
                <a href="<?php echo SITE_URL; ?>" class="logo">
                    <img src="<?php echo SITE_URL; ?>/assets/images/logo.png" alt="Pearlora Jewellery" style="height: 40px;">
                </a>
            </div>
            <div class="col-3 text-end">
                <a href="<?php echo SITE_URL; ?>/cart.php" class="header-icon">
                    <i class="fas fa-shopping-bag"></i>
                    <span class="icon-count"><?php echo getCartCount(); ?></span>
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Mobile Menu -->
<div class="mobile-menu">
    <div class="mobile-menu-close">
        <i class="fas fa-times"></i>
    </div>
    <ul class="mobile-nav">
        <li><a href="<?php echo SITE_URL; ?>">Home</a></li>
        <li><a href="<?php echo SITE_URL; ?>/shop.php">Shop</a></li>
        <li><a href="<?php echo SITE_URL; ?>/shop.php?category=necklace">Necklace</a></li>
        <li><a href="<?php echo SITE_URL; ?>/shop.php?category=pendant-set">Pendant Set</a></li>
        <li><a href="<?php echo SITE_URL; ?>/shop.php?category=ring">Ring</a></li>
        <li><a href="<?php echo SITE_URL; ?>/shop.php?category=bracelet">Bracelet</a></li>
        <li><a href="<?php echo SITE_URL; ?>/shop.php?category=payel">Payel</a></li>
        <li><a href="<?php echo SITE_URL; ?>/about.php">About</a></li>
        <li><a href="<?php echo SITE_URL; ?>/contact.php">Contact</a></li>
        <?php if (isLoggedIn()): ?>
            <li><a href="<?php echo SITE_URL; ?>/account.php">My Account</a></li>
            <li><a href="<?php echo SITE_URL; ?>/logout.php">Logout</a></li>
        <?php else: ?>
            <li><a href="<?php echo SITE_URL; ?>/login.php">Login</a></li>
            <li><a href="<?php echo SITE_URL; ?>/register.php">Register</a></li>
        <?php endif; ?>
    </ul>
</div>

<!-- Mobile Overlay -->
<div class="mobile-overlay"></div>

<!-- Flash Messages -->
<?php $flash = getFlashMessage(); ?>
<?php if ($flash): ?>
    <div class="alert alert-<?php echo $flash['type']; ?> alert-dismissible fade show position-fixed top-0 start-50 translate-middle-x mt-5" style="z-index: 9999;" role="alert">
        <?php echo htmlspecialchars($flash['message']); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<!-- Schema.org Markup -->
<?php echo SEO::generateSchema('Organization'); ?>
<?php echo SEO::generateSchema('WebSite'); ?>
