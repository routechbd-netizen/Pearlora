<?php
/**
 * Pearlora Jewellery - Contact Us Page
 */

require_once __DIR__ . '/config/helpers.php';

$page_title = 'Contact Us - ' . SITE_NAME;
$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $phone = sanitize($_POST['phone'] ?? '');
    $subject = sanitize($_POST['subject'] ?? '');
    $message = sanitize($_POST['message'] ?? '');
    
    if (empty($name) || empty($email) || empty($message)) {
        $error = 'Please fill in all required fields';
    } elseif (!validateEmail($email)) {
        $error = 'Invalid email address';
    } else {
        // In a real application, you would send an email here
        // For now, we'll just show a success message
        $success = 'Your message has been sent successfully. We will get back to you soon.';
    }
}

require_once __DIR__ . '/includes/components/header.php';
?>

<section class="section" style="padding: 80px 0; background-color: var(--pearl-cream);">
    <div class="container">
        <div class="section-title">
            <h1>Contact Us</h1>
            <p>Get in touch with us</p>
        </div>
        
        <div class="row">
            <div class="col-lg-4 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h4 class="mb-4" style="font-family: 'Playfair Display', serif; color: var(--gold);">Contact Information</h4>
                        
                        <div class="mb-4">
                            <div class="d-flex align-items-start">
                                <i class="fas fa-map-marker-alt fa-lg me-3" style="color: var(--gold);"></i>
                                <div>
                                    <strong>Address</strong>
                                    <p class="mb-0 text-muted"><?php echo getSetting('site_address', 'Dhaka, Bangladesh'); ?></p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <div class="d-flex align-items-start">
                                <i class="fas fa-phone fa-lg me-3" style="color: var(--gold);"></i>
                                <div>
                                    <strong>Phone</strong>
                                    <p class="mb-0 text-muted"><?php echo getSetting('site_phone', '+880 1234-567890'); ?></p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <div class="d-flex align-items-start">
                                <i class="fas fa-envelope fa-lg me-3" style="color: var(--gold);"></i>
                                <div>
                                    <strong>Email</strong>
                                    <p class="mb-0 text-muted"><?php echo getSetting('site_email', 'info@pearlora.com'); ?></p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <div class="d-flex align-items-start">
                                <i class="fas fa-clock fa-lg me-3" style="color: var(--gold);"></i>
                                <div>
                                    <strong>Business Hours</strong>
                                    <p class="mb-0 text-muted">Saturday - Thursday: 10:00 AM - 8:00 PM</p>
                                    <p class="mb-0 text-muted">Friday: 3:00 PM - 9:00 PM</p>
                                </div>
                            </div>
                        </div>
                        
                        <div>
                            <h5 class="mb-3">Follow Us</h5>
                            <div class="social-links">
                                <a href="<?php echo getSetting('facebook_url', '#'); ?>" target="_blank" class="btn btn-outline-primary btn-sm me-2">
                                    <i class="fab fa-facebook-f"></i>
                                </a>
                                <a href="<?php echo getSetting('instagram_url', '#'); ?>" target="_blank" class="btn btn-outline-primary btn-sm me-2">
                                    <i class="fab fa-instagram"></i>
                                </a>
                                <a href="<?php echo getSetting('youtube_url', '#'); ?>" target="_blank" class="btn btn-outline-primary btn-sm">
                                    <i class="fab fa-youtube"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-body">
                        <h4 class="mb-4" style="font-family: 'Playfair Display', serif; color: var(--gold);">Send us a Message</h4>
                        
                        <?php if ($success): ?>
                            <div class="alert alert-success"><?php echo $success; ?></div>
                        <?php endif; ?>
                        
                        <?php if ($error): ?>
                            <div class="alert alert-danger"><?php echo $error; ?></div>
                        <?php endif; ?>
                        
                        <form method="POST" action="">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Name *</label>
                                    <input type="text" class="form-control" name="name" required 
                                           value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>">
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Email *</label>
                                    <input type="email" class="form-control" name="email" required 
                                           value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Phone</label>
                                    <input type="tel" class="form-control" name="phone" 
                                           value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>">
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Subject</label>
                                    <input type="text" class="form-control" name="subject" 
                                           value="<?php echo htmlspecialchars($_POST['subject'] ?? ''); ?>">
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Message *</label>
                                <textarea class="form-control" name="message" rows="5" required><?php echo htmlspecialchars($_POST['message'] ?? ''); ?></textarea>
                            </div>
                            
                            <button type="submit" class="btn btn-primary">Send Message</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/components/footer.php'; ?>
