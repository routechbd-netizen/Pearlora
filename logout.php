<?php
/**
 * Pearlora Jewellery - User Logout
 */

require_once __DIR__ . '/config/helpers.php';

// Destroy session
session_unset();
session_destroy();

// Redirect to home page
redirect(SITE_URL . '/');
