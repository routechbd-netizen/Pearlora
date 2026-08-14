<?php
/**
 * Pearlora Jewellery - Admin Logout
 */

require_once __DIR__ . '/../config/helpers.php';
require_once __DIR__ . '/includes/auth.php';

$auth = new AdminAuth();
$auth->logout();

header('Location: ' . ADMIN_URL . '/login.php');
exit();
