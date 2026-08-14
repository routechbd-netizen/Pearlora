<?php
/**
 * Pearlora Jewellery - Moderator Login
 */

require_once __DIR__ . '/../config/helpers.php';

// Redirect if already logged in as moderator
if (isset($_SESSION['moderator_id'])) {
    redirect(ADMIN_URL . '/index.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($username) || empty($password)) {
        $error = 'Please enter username and password';
    } else {
        try {
            $db = getDB();
            
            $stmt = $db->prepare("SELECT * FROM moderators WHERE username = ? AND status = 'active'");
            $stmt->execute([$username]);
            $moderator = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if (!$moderator) {
                $error = 'Invalid username or password';
            } elseif (!password_verify($password, $moderator['password'])) {
                $error = 'Invalid username or password';
            } else {
                // Login successful
                $_SESSION['moderator_id'] = $moderator['id'];
                $_SESSION['moderator_username'] = $moderator['username'];
                $_SESSION['moderator_name'] = $moderator['full_name'];
                $_SESSION['moderator_email'] = $moderator['email'];
                $_SESSION['moderator_permissions'] = json_decode($moderator['permissions'] ?? '[]', true);
                $_SESSION['is_moderator'] = true;
                
                // Update last login
                $stmt = $db->prepare("UPDATE moderators SET last_login = NOW() WHERE id = ?");
                $stmt->execute([$moderator['id']]);
                
                redirect(ADMIN_URL . '/index.php');
            }
        } catch (PDOException $e) {
            $error = 'Database error: ' . $e->getMessage();
        }
    }
}

$page_title = 'Moderator Login';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> - Pearlora Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            overflow: hidden;
            max-width: 400px;
            width: 100%;
        }
        .login-header {
            background: linear-gradient(135deg, #D4AF37, #B8960C);
            padding: 30px;
            text-align: center;
            color: white;
        }
        .login-header h1 {
            font-size: 24px;
            font-weight: 700;
            margin: 0;
        }
        .login-header p {
            margin: 5px 0 0 0;
            opacity: 0.9;
        }
        .login-body {
            padding: 40px;
        }
        .form-control {
            border-radius: 10px;
            padding: 12px 15px;
            border: 2px solid #e9ecef;
        }
        .form-control:focus {
            border-color: #D4AF37;
            box-shadow: 0 0 0 3px rgba(212, 175, 55, 0.1);
        }
        .btn-login {
            background: linear-gradient(135deg, #D4AF37, #B8960C);
            border: none;
            border-radius: 10px;
            padding: 12px 20px;
            font-weight: 600;
            width: 100%;
        }
        .btn-login:hover {
            background: linear-gradient(135deg, #B8960C, #D4AF37);
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(212, 175, 55, 0.3);
        }
        .alert {
            border-radius: 10px;
            border: none;
        }
        .back-link {
            text-align: center;
            margin-top: 20px;
        }
        .back-link a {
            color: #667eea;
            text-decoration: none;
        }
        .back-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="login-header">
            <h1><i class="fas fa-user-shield me-2"></i>Moderator Login</h1>
            <p>Pearlora Jewellery</p>
        </div>
        <div class="login-body">
            <?php if ($error): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle me-2"></i><?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white">
                            <i class="fas fa-user text-muted"></i>
                        </span>
                        <input type="text" name="username" class="form-control" placeholder="Enter username" required autofocus>
                    </div>
                </div>
                
                <div class="mb-4">
                    <label class="form-label">Password</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white">
                            <i class="fas fa-lock text-muted"></i>
                        </span>
                        <input type="password" name="password" class="form-control" placeholder="Enter password" required>
                    </div>
                </div>
                
                <button type="submit" class="btn btn-login">
                    <i class="fas fa-sign-in-alt me-2"></i>Login
                </button>
            </form>
            
            <div class="back-link">
                <a href="<?php echo ADMIN_URL; ?>/login.php">
                    <i class="fas fa-arrow-left me-1"></i>Back to Admin Login
                </a>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
