<?php
/**
 * Pearlora Jewellery - Security Functions
 * 
 * This file contains security functions to protect against bot attacks,
 * SQL injection, XSS, and other common vulnerabilities.
 */

require_once __DIR__ . '/config.php';

/**
 * Rate limiting to prevent brute force attacks
 */
class RateLimiter {
    private static $limits = [
        'login' => ['max_attempts' => 5, 'window' => 300], // 5 attempts per 5 minutes
        'register' => ['max_attempts' => 3, 'window' => 3600], // 3 attempts per hour
        'contact' => ['max_attempts' => 10, 'window' => 3600], // 10 attempts per hour
        'checkout' => ['max_attempts' => 20, 'window' => 3600], // 20 attempts per hour
    ];
    
    public static function check($action, $identifier = null) {
        $identifier = $identifier ?? self::getIdentifier();
        $limit = self::$limits[$action] ?? ['max_attempts' => 10, 'window' => 3600];
        
        $key = 'rate_limit_' . $action . '_' . $identifier;
        $attempts = $_SESSION[$key] ?? ['count' => 0, 'time' => time()];
        
        // Reset if window expired
        if (time() - $attempts['time'] > $limit['window']) {
            $attempts = ['count' => 0, 'time' => time()];
        }
        
        // Check if limit exceeded
        if ($attempts['count'] >= $limit['max_attempts']) {
            return false;
        }
        
        // Increment counter
        $attempts['count']++;
        $_SESSION[$key] = $attempts;
        
        return true;
    }
    
    public static function reset($action, $identifier = null) {
        $identifier = $identifier ?? self::getIdentifier();
        $key = 'rate_limit_' . $action . '_' . $identifier;
        unset($_SESSION[$key]);
    }
    
    private static function getIdentifier() {
        return $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    }
}

/**
 * Bot detection and prevention
 */
class BotProtection {
    private static $bot_patterns = [
        '/bot/i',
        '/crawl/i',
        '/spider/i',
        '/slurp/i',
        '/curl/i',
        '/wget/i',
        '/python/i',
        '/java/i',
        '/perl/i',
        '/ruby/i',
        '/php/i',
        '/http/i',
        '/scan/i',
        '/attack/i',
        '/exploit/i',
    ];
    
    private static $suspicious_patterns = [
        '/<script/i',
        '/javascript:/i',
        '/onerror=/i',
        '/onload=/i',
        '/eval\(/i',
        '/document\./i',
        '/window\./i',
    ];
    
    public static function isBot($user_agent = null) {
        $user_agent = $user_agent ?? $_SERVER['HTTP_USER_AGENT'] ?? '';
        
        foreach (self::$bot_patterns as $pattern) {
            if (preg_match($pattern, $user_agent)) {
                return true;
            }
        }
        
        return false;
    }
    
    public static function isSuspicious($input) {
        foreach (self::$suspicious_patterns as $pattern) {
            if (preg_match($pattern, $input)) {
                return true;
            }
        }
        return false;
    }
    
    public static function checkRequest() {
        // Check for suspicious headers
        $suspicious_headers = ['X-Forwarded-For', 'X-Real-IP', 'X-Originating-IP'];
        foreach ($suspicious_headers as $header) {
            if (isset($_SERVER[$header])) {
                $value = $_SERVER[$header];
                if (self::isSuspicious($value)) {
                    return false;
                }
            }
        }
        
        // Check request method
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Check for suspicious POST data
            foreach ($_POST as $key => $value) {
                if (is_string($value) && self::isSuspicious($value)) {
                    return false;
                }
            }
        }
        
        return true;
    }
    
    public static function getHoneypotField() {
        return '<div style="display:none;">
            <input type="text" name="honeypot" value="" autocomplete="off">
        </div>';
    }
    
    public static function validateHoneypot() {
        return empty($_POST['honeypot'] ?? '');
    }
}

/**
 * SQL Injection protection
 */
class SQLProtection {
    public static function sanitizeInput($input) {
        if (is_array($input)) {
            return array_map([self::class, 'sanitizeInput'], $input);
        }
        
        $input = trim($input);
        $input = stripslashes($input);
        $input = htmlspecialchars($input, ENT_QUOTES, 'UTF-8');
        
        // Remove SQL injection patterns
        $patterns = [
            '/\bUNION\b/i',
            '/\bSELECT\b/i',
            '/\bINSERT\b/i',
            '/\bUPDATE\b/i',
            '/\bDELETE\b/i',
            '/\bDROP\b/i',
            '/\b--\b/',
            '/\b;\b/',
            '/\bOR\b/i',
            '/\bAND\b/i',
            '/\bXOR\b/i',
        ];
        
        foreach ($patterns as $pattern) {
            $input = preg_replace($pattern, '', $input);
        }
        
        return $input;
    }
    
    public static function isSQLInjection($input) {
        $sql_patterns = [
            '/\bUNION\s+SELECT\b/i',
            '/\bOR\s+1\s*=\s*1\b/i',
            '/\bAND\s+1\s*=\s*1\b/i',
            '/\b;\s*DROP\b/i',
            '/\b;\s*DELETE\b/i',
            '/\b--\b/',
            '/\/\*/',
            '/\*\/',
        ];
        
        foreach ($sql_patterns as $pattern) {
            if (preg_match($pattern, $input)) {
                return true;
            }
        }
        
        return false;
    }
}

/**
 * XSS Protection
 */
class XSSProtection {
    public static function sanitize($input) {
        if (is_array($input)) {
            return array_map([self::class, 'sanitize'], $input);
        }
        
        return htmlspecialchars($input, ENT_QUOTES, 'UTF-8');
    }
    
    public static function cleanInput($input) {
        if (is_array($input)) {
            return array_map([self::class, 'cleanInput'], $input);
        }
        
        // Remove dangerous HTML tags
        $dangerous_tags = [
            '<script', '</script>',
            '<iframe', '</iframe>',
            '<object', '</object>',
            '<embed', '</embed>',
            '<form', '</form>',
            '<input', '<button',
            '<link', '<meta',
            'javascript:', 'vbscript:',
            'onload=', 'onerror=',
            'onclick=', 'onmouseover='
        ];
        
        $input = str_ireplace($dangerous_tags, '', $input);
        
        return $input;
    }
}

/**
 * IP-based protection
 */
class IPProtection {
    private static $blocked_ips = [];
    private static $rate_limits = [];
    
    public static function isBlocked($ip = null) {
        $ip = $ip ?? $_SERVER['REMOTE_ADDR'] ?? 'unknown';
        return in_array($ip, self::$blocked_ips);
    }
    
    public static function blockIP($ip = null) {
        $ip = $ip ?? $_SERVER['REMOTE_ADDR'] ?? 'unknown';
        if (!in_array($ip, self::$blocked_ips)) {
            self::$blocked_ips[] = $ip;
            // Log the blocked IP
            error_log("Blocked IP: $ip");
        }
    }
    
    public static function unblockIP($ip) {
        $key = array_search($ip, self::$blocked_ips);
        if ($key !== false) {
            unset(self::$blocked_ips[$key]);
        }
    }
    
    public static function checkRateLimit($ip = null, $max_requests = 100, $window = 3600) {
        $ip = $ip ?? $_SERVER['REMOTE_ADDR'] ?? 'unknown';
        $now = time();
        
        if (!isset(self::$rate_limits[$ip])) {
            self::$rate_limits[$ip] = ['count' => 0, 'time' => $now];
        }
        
        $data = self::$rate_limits[$ip];
        
        // Reset if window expired
        if ($now - $data['time'] > $window) {
            self::$rate_limits[$ip] = ['count' => 0, 'time' => $now];
            return true;
        }
        
        // Check if limit exceeded
        if ($data['count'] >= $max_requests) {
            return false;
        }
        
        // Increment counter
        self::$rate_limits[$ip]['count']++;
        
        return true;
    }
}

/**
 * Security headers
 */
class SecurityHeaders {
    public static function setHeaders() {
        // Prevent clickjacking
        header('X-Frame-Options: SAMEORIGIN');
        
        // Prevent MIME type sniffing
        header('X-Content-Type-Options: nosniff');
        
        // Enable XSS protection
        header('X-XSS-Protection: 1; mode=block');
        
        // Prevent referrer leakage
        header('Referrer-Policy: strict-origin-when-cross-origin');
        
        // Content Security Policy
        header("Content-Security-Policy: default-src 'self'; script-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net https://cdnjs.cloudflare.com; style-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net https://cdnjs.cloudflare.com; img-src 'self' data: https:; font-src 'self' https://cdnjs.cloudflare.com;");
        
        // HSTS (only on HTTPS)
        if (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') {
            header('Strict-Transport-Security: max-age=31536000; includeSubDomains');
        }
    }
}

/**
 * Input validation
 */
class InputValidator {
    public static function validateEmail($email) {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }
    
    public static function validateURL($url) {
        return filter_var($url, FILTER_VALIDATE_URL) !== false;
    }
    
    public static function validateInteger($value, $min = null, $max = null) {
        if (!filter_var($value, FILTER_VALIDATE_INT)) {
            return false;
        }
        
        if ($min !== null && $value < $min) {
            return false;
        }
        
        if ($max !== null && $value > $max) {
            return false;
        }
        
        return true;
    }
    
    public static function validateString($value, $min_length = 0, $max_length = null) {
        if (!is_string($value)) {
            return false;
        }
        
        if (strlen($value) < $min_length) {
            return false;
        }
        
        if ($max_length !== null && strlen($value) > $max_length) {
            return false;
        }
        
        return true;
    }
}

/**
 * Initialize security measures
 */
function initializeSecurity() {
    // Set security headers
    SecurityHeaders::setHeaders();
    
    // Start session if not started
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    
    // Regenerate session ID periodically
    if (!isset($_SESSION['last_regeneration'])) {
        $_SESSION['last_regeneration'] = time();
    } elseif (time() - $_SESSION['last_regeneration'] > 1800) { // 30 minutes
        session_regenerate_id(true);
        $_SESSION['last_regeneration'] = time();
    }
    
    // Check for blocked IPs
    if (IPProtection::isBlocked()) {
        http_response_code(403);
        die('Access denied');
    }
    
    // Check request for suspicious activity
    if (!BotProtection::checkRequest()) {
        http_response_code(400);
        die('Bad request');
    }
}

// Auto-initialize on include
initializeSecurity();
