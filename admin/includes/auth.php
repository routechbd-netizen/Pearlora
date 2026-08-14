<?php
require_once __DIR__ . '/../../config/helpers.php';

class AdminAuth
{
    private $db;

    public function __construct()
    {
        $this->db = getDB();
    }

    public function login($username, $password)
    {
        try {
            $stmt = $this->db->prepare("SELECT * FROM admins WHERE username=? AND status='active'");
            $stmt->execute([$username]);
            $admin = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$admin) {
                return ['success' => false, 'message' => 'Username not found'];
            }

            if (!password_verify($password, $admin['password'])) {
                return ['success' => false, 'message' => 'Password is incorrect'];
            }

            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_username'] = $admin['username'];
            $_SESSION['admin_name'] = $admin['full_name'];
            $_SESSION['admin_role'] = $admin['role'];

            $stmt = $this->db->prepare("UPDATE admins SET last_login = NOW() WHERE id = ?");
            $stmt->execute([$admin['id']]);

            return [
                'success' => true,
                'message' => 'Login successful'
            ];

        } catch (PDOException $e) {
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    public static function logout()
    {
        // Clear both admin and moderator sessions
        unset($_SESSION['admin_id']);
        unset($_SESSION['admin_username']);
        unset($_SESSION['admin_name']);
        unset($_SESSION['admin_role']);
        
        unset($_SESSION['moderator_id']);
        unset($_SESSION['moderator_username']);
        unset($_SESSION['moderator_name']);
        unset($_SESSION['moderator_email']);
        unset($_SESSION['moderator_permissions']);
        unset($_SESSION['is_moderator']);

        if (session_status() === PHP_SESSION_ACTIVE) {
            session_destroy();
        }

        return [
            'success' => true,
            'message' => 'Logout successful'
        ];
    }

    public static function isLoggedIn()
    {
        return isset($_SESSION['admin_id']) || isset($_SESSION['moderator_id']);
    }

    public static function getCurrentAdmin()
    {
        if (!self::isLoggedIn()) {
            return null;
        }

        try {
            $db = getDB();

            // Check if moderator
            if (isset($_SESSION['moderator_id'])) {
                $stmt = $db->prepare("
                    SELECT id, username, full_name, email, 'moderator' as role, last_login, permissions
                    FROM moderators
                    WHERE id = ?
                ");
                $stmt->execute([$_SESSION['moderator_id']]);
                $moderator = $stmt->fetch(PDO::FETCH_ASSOC);
                if ($moderator) {
                    $moderator['permissions'] = json_decode($moderator['permissions'] ?? '[]', true);
                    return $moderator;
                }
            }

            // Check if admin
            if (isset($_SESSION['admin_id'])) {
                $stmt = $db->prepare("
                    SELECT id, username, full_name, email, role, last_login
                    FROM admins
                    WHERE id = ?
                ");
                $stmt->execute([$_SESSION['admin_id']]);
                return $stmt->fetch(PDO::FETCH_ASSOC);
            }

            return null;

        } catch (PDOException $e) {
            return null;
        }
    }

    public static function requireLogin()
    {
        if (!self::isLoggedIn()) {
            header("Location: " . ADMIN_URL . "/login.php");
            exit();
        }
    }

    public static function hasPermission($permission)
    {
        // For now, all logged-in admins have all permissions
        // This can be enhanced later with role-based permissions
        if (!self::isLoggedIn()) {
            return false;
        }

        $admin = self::getCurrentAdmin();
        
        // Super admin has all permissions
        if ($admin && ($admin['role'] === 'admin' || $admin['role'] === 'super_admin')) {
            return true;
        }

        // Check moderator permissions
        if ($admin && $admin['role'] === 'moderator') {
            $permissions = $admin['permissions'] ?? [];
            return in_array($permission, $permissions);
        }

        return false;
    }

    public static function requirePermission($permission)
    {
        if (!self::hasPermission($permission)) {
            $_SESSION['flash_message'] = [
                'type' => 'danger',
                'message' => 'You do not have permission to access this page.'
            ];
            header("Location: " . ADMIN_URL . "/index.php");
            exit();
        }
    }
}

function requireAdmin()
{
    AdminAuth::requireLogin();
}