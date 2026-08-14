<?php
/**
 * Pearlora Jewellery - About Us Page
 */

require_once __DIR__ . '/config/helpers.php';

$page_title = 'About Us - ' . SITE_NAME;
require_once __DIR__ . '/includes/components/header.php';
?>

<section class="section" style="padding: 80px 0; background-color: var(--pearl-cream);">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 style="font-family: 'Playfair Display', serif; color: var(--gold); margin-bottom: 30px;">
                    Our Story
                </h1>
                <p class="lead mb-4">
                    Pearlora Jewellery was founded with a passion for bringing the timeless elegance of pearls to modern women who appreciate sophistication and quality.
                </p>
                <p class="mb-4">
                    Since our inception, we have been dedicated to crafting exquisite pearl jewellery that celebrates the unique beauty of every woman. Our pieces are designed to be worn with confidence, whether for a special occasion or as an everyday expression of elegance.
                </p>
                <p>
                    We source only the finest pearls from trusted suppliers and work with skilled artisans who share our commitment to excellence. Each piece in our collection is carefully crafted to ensure it meets our exacting standards of quality and beauty.
                </p>
            </div>
            <div class="col-lg-6">
                <img src="<?php echo SITE_URL; ?>/assets/images/products/pearl-jewelry.jpg" alt="Pearl Jewellery" class="img-fluid rounded">
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-title">
            <h2>Our Values</h2>
            <p>The principles that guide everything we do</p>
        </div>
        
        <div class="row">
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="text-center">
                    <div class="mb-3">
                        <i class="fas fa-gem fa-3x" style="color: var(--gold);"></i>
                    </div>
                    <h4 style="font-family: 'Playfair Display', serif;">Quality</h4>
                    <p class="text-muted">We never compromise on quality. Every pearl is carefully selected and every piece is meticulously crafted.</p>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="text-center">
                    <div class="mb-3">
                        <i class="fas fa-heart fa-3x" style="color: var(--gold);"></i>
                    </div>
                    <h4 style="font-family: 'Playfair Display', serif;">Passion</h4>
                    <p class="text-muted">Our love for pearls and jewellery drives us to create pieces that inspire and delight.</p>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="text-center">
                    <div class="mb-3">
                        <i class="fas fa-handshake fa-3x" style="color: var(--gold);"></i>
                    </div>
                    <h4 style="font-family: 'Playfair Display', serif;">Trust</h4>
                    <p class="text-muted">We believe in building lasting relationships with our customers through honesty and integrity.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section" style="background-color: var(--pearl-cream);">
    <div class="container">
        <div class="section-title">
            <h2>Why Choose Us</h2>
            <p>What sets Pearlora apart</p>
        </div>
        
        <div class="row">
            <div class="col-lg-6 mb-4">
                <div class="d-flex">
                    <div class="me-3">
                        <i class="fas fa-check-circle fa-2x" style="color: var(--gold);"></i>
                    </div>
                    <div>
                        <h5>100% Genuine Pearls</h5>
                        <p class="text-muted">We guarantee the authenticity of every pearl we use in our jewellery.</p>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-6 mb-4">
                <div class="d-flex">
                    <div class="me-3">
                        <i class="fas fa-check-circle fa-2x" style="color: var(--gold);"></i>
                    </div>
                    <div>
                        <h5>Handcrafted Excellence</h5>
                        <p class="text-muted">Each piece is carefully handcrafted by skilled artisans with years of experience.</p>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-6 mb-4">
                <div class="d-flex">
                    <div class="me-3">
                        <i class="fas fa-check-circle fa-2x" style="color: var(--gold);"></i>
                    </div>
                    <div>
                        <h5>Cash on Delivery</h5>
                        <p class="text-muted">Shop with confidence using our convenient cash on delivery payment option.</p>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-6 mb-4">
                <div class="d-flex">
                    <div class="me-3">
                        <i class="fas fa-check-circle fa-2x" style="color: var(--gold);"></i>
                    </div>
                    <div>
                        <h5>Fast Delivery</h5>
                        <p class="text-muted">We ensure quick and reliable delivery across Bangladesh.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/components/footer.php'; ?>
