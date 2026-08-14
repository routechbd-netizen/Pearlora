<?php
/**
 * Pearlora Jewellery - User Login Page
 */

require_once __DIR__ . '/../../config/helpers.php';

// Redirect if already logged in
if (isLoggedIn()) {
    redirect(SITE_URL . '/account.php');
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $remember = isset($_POST['remember']);
    
    if (empty($email) || empty($password)) {
        $error = 'Please fill in all fields';
    } elseif (!validateEmail($email)) {
        $error = 'Invalid email address';
    } else {
        try {
            $db = getDB();
            $stmt = $db->prepare("SELECT * FROM customers WHERE email = ? AND status = 'active'");
            $stmt->execute([$email]);
            $user = $stmt->fetch();
            
            if ($user && verifyPassword($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['first_name'] . ' ' . $user['last_name'];
                $_SESSION['user_email'] = $user['email'];
                
                // Update last login
                $stmt = $db->prepare("UPDATE customers SET last_login = NOW() WHERE id = ?");
                $stmt->execute([$user['id']]);
                
                // Remember me functionality
                if ($remember) {
                    $token = generateRandomString();
                    $stmt = $db->prepare("UPDATE customers SET reset_token = ? WHERE id = ?");
                    $stmt->execute([$token, $user['id']]);
                    setcookie('remember_me', $token . '|' . $user['id'], time() + (86400 * 30), '/');
                }
                
                // Redirect to intended page or account
                $redirect = $_GET['redirect'] ?? SITE_URL . '/account.php';
                redirect($redirect);
            } else {
                $error = 'Invalid email or password';
            }
        } catch (PDOException $e) {
            $error = 'Database error. Please try again.';
        }
    }
}

$page_title = 'Login - ' . SITE_NAME;
require_once __DIR__ . '/../components/header.php';
?>

<section class="section" style="padding: 80px 0; background-color: var(--pearl-cream);">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-5">
                        <h2 class="text-center mb-4" style="font-family: 'Playfair Display', serif; color: var(--gold);">
                            Welcome Back
                        </h2>
                        
                        <?php if ($error): ?>
                            <div class="alert alert-danger"><?php echo $error; ?></div>
                        <?php endif; ?>
                        
                        <?php if ($success): ?>
                            <div class="alert alert-success"><?php echo $success; ?></div>
                        <?php endif; ?>
                        
                        <form method="POST" action="">
                            <div class="mb-3">
                                <label class="form-label">Email Address</label>
                                <input type="email" class="form-control" name="email" required 
                                       value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Password</label>
                                <input type="password" class="form-control" name="password" required>
                            </div>
                            
                            <div class="mb-3 form-check">
                                <input type="checkbox" class="form-check-input" name="remember" id="remember">
                                <label class="form-check-label" for="remember">Remember me</label>
                            </div>
                            
                            <button type="submit" class="btn btn-primary w-100 py-2">Login</button>
                        </form>
                        
                        <div class="text-center mt-4">
                            <a href="<?php echo SITE_URL; ?>/forgot-password.php" class="text-decoration-none">
                                Forgot Password?
                            </a>
                        </div>
                        
                        <hr class="my-4">
                        
                        <div class="text-center">
                            <p class="mb-0">Don't have an account?</p>
                            <a href="<?php echo SITE_URL; ?>/register.php" class="btn btn-outline-primary mt-2">
                                Create Account
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../components/footer.php'; ?>
