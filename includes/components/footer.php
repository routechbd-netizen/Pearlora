<?php
/**
 * Pearlora Jewellery - Footer Component
 */
?>

<!-- Trust Badges -->
<div class="trust-badges">
    <div class="container">
        <div class="row">
            <div class="col-6 col-md-3">
                <div class="trust-badge">
                    <i class="fas fa-gem"></i>
                    <h5>100% Genuine Pearl</h5>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="trust-badge">
                    <i class="fas fa-money-bill-wave"></i>
                    <h5>Cash on Delivery</h5>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="trust-badge">
                    <i class="fas fa-shield-alt"></i>
                    <h5>Secure Payment</h5>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="trust-badge">
                    <i class="fas fa-shipping-fast"></i>
                    <h5>Fast Delivery</h5>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Newsletter -->
<section class="newsletter-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 text-center">
                <h2 style="font-family: 'Playfair Display', serif; color: var(--gold); margin-bottom: 20px;">
                    Subscribe to Our Newsletter
                </h2>
                <p class="mb-4">Get updates on new arrivals, exclusive offers, and more.</p>
                <form class="newsletter-form">
                    <div class="input-group">
                        <input type="email" class="form-control" placeholder="Enter your email" required>
                        <button type="submit" class="btn btn-primary">Subscribe</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="main-footer">
    <div class="container">
        <div class="row">
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="footer-about">
                    <h3 style="font-family: 'Playfair Display', serif; color: #D4AF37; margin-bottom: 20px;">
                        Pearlora
                    </h3>
                    <p class="mb-3">
                        Premium pearl jewellery for elegant women. Discover our exquisite collection of necklaces, pendant sets, rings, bracelets, and traditional payel.
                    </p>
                    <div class="footer-social">
                        <a href="<?php echo getSetting('facebook_url', '#'); ?>" target="_blank"><i class="fab fa-facebook-f"></i></a>
                        <a href="<?php echo getSetting('instagram_url', '#'); ?>" target="_blank"><i class="fab fa-instagram"></i></a>
                        <a href="<?php echo getSetting('youtube_url', '#'); ?>" target="_blank"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
            </div>

            <div class="col-lg-2 col-md-6 mb-4">
                <div class="footer-links">
                    <h4>Quick Links</h4>
                    <ul>
                        <li><a href="<?php echo SITE_URL; ?>">Home</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/shop.php">Shop</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/about.php">About Us</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/contact.php">Contact</a></li>
                    </ul>
                </div>
            </div>

            <div class="col-lg-2 col-md-6 mb-4">
                <div class="footer-links">
                    <h4>Categories</h4>
                    <ul>
                        <li><a href="<?php echo SITE_URL; ?>/shop.php?category=necklace">Necklace</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/shop.php?category=pendant-set">Pendant Set</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/shop.php?category=ring">Ring</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/shop.php?category=bracelet">Bracelet</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/shop.php?category=payel">Payel</a></li>
                    </ul>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 mb-4">
                <div class="footer-contact">
                    <h4>Contact Us</h4>
                    <ul>
                        <li>
                            <i class="fas fa-map-marker-alt me-2"></i>
                            <?php echo getSetting('site_address', 'Dhaka, Bangladesh'); ?>
                        </li>
                        <li>
                            <i class="fas fa-phone me-2"></i>
                            <?php echo getSetting('site_phone', '+880 1234-567890'); ?>
                        </li>
                        <li>
                            <i class="fas fa-envelope me-2"></i>
                            <?php echo getSetting('site_email', 'info@pearlora.com'); ?>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="footer-bottom">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <p class="mb-0">&copy; <?php echo date('Y'); ?> Pearlora Jewellery. All rights reserved.</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <div class="footer-bottom-links">
                        <a href="<?php echo SITE_URL; ?>/privacy-policy.php">Privacy Policy</a>
                        <a href="<?php echo SITE_URL; ?>/terms-conditions.php">Terms & Conditions</a>
                        <a href="<?php echo SITE_URL; ?>/return-policy.php">Return Policy</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>

<!-- Back to Top -->
<a href="#" class="back-to-top">
    <i class="fas fa-arrow-up"></i>
</a>

<!-- Footer Tracking Code -->
<?php echo getSetting('footer_code', ''); ?>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- Custom JS -->
<script src="<?php echo SITE_URL; ?>/assets/js/main.js"></script>

</body>
</html>
