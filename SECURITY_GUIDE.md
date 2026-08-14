# Website Security Guide

## Security Features Implemented

### 1. Bot Protection
- **Rate Limiting**: Prevents brute force attacks on login, registration, contact forms
- **Bot Detection**: Identifies and blocks suspicious user agents
- **Honeypot Fields**: Invisible form fields to trap automated bots
- **Request Validation**: Checks for suspicious patterns in requests

### 2. SQL Injection Protection
- **Input Sanitization**: Removes dangerous SQL patterns from user input
- **Pattern Detection**: Identifies common SQL injection attempts
- **Prepared Statements**: Uses PDO prepared statements for all database queries

### 3. XSS Protection
- **Input Sanitization**: Escapes HTML special characters
- **Content Cleaning**: Removes dangerous HTML tags and attributes
- **Content Security Policy**: Restricts script sources

### 4. IP-Based Protection
- **IP Blocking**: Blocks malicious IP addresses
- **Rate Limiting**: Limits requests per IP per time window
- **Request Tracking**: Monitors suspicious activity patterns

### 5. Security Headers
- **X-Frame-Options**: Prevents clickjacking
- **X-Content-Type-Options**: Prevents MIME sniffing
- **X-XSS-Protection**: Enables browser XSS protection
- **Referrer-Policy**: Controls referrer information
- **Content Security Policy**: Restricts resource loading
- **HSTS**: Enforces HTTPS connections

### 6. Input Validation
- **Email Validation**: Validates email formats
- **URL Validation**: Validates URL formats
- **Integer Validation**: Validates numeric ranges
- **String Validation**: Validates length and content

## How to Use Security Features

### Include Security in Your Pages
```php
require_once __DIR__ . '/config/security.php';
```

### Rate Limiting
```php
// Check rate limit before processing
if (!RateLimiter::check('login')) {
    die('Too many attempts. Please try again later.');
}
```

### Bot Protection
```php
// Add honeypot field to forms
echo BotProtection::getHoneypotField();

// Validate honeypot on form submission
if (!BotProtection::validateHoneypot()) {
    die('Bot detected');
}
```

### SQL Protection
```php
// Sanitize user input
$safe_input = SQLProtection::sanitizeInput($user_input);

// Check for SQL injection
if (SQLProtection::isSQLInjection($user_input)) {
    die('SQL injection detected');
}
```

### XSS Protection
```php
// Sanitize output
$safe_output = XSSProtection::sanitize($user_input);

// Clean input
$clean_input = XSSProtection::cleanInput($user_input);
```

### IP Protection
```php
// Block malicious IP
IPProtection::blockIP();

// Check if IP is blocked
if (IPProtection::isBlocked()) {
    die('Access denied');
}

// Check rate limit
if (!IPProtection::checkRateLimit()) {
    die('Rate limit exceeded');
}
```

## .htaccess Security Rules

### Bot Blocking
Blocks common bot user agents:
- bot, crawl, spider, slurp
- curl, wget, python, java
- perl, ruby, php, http
- scan, attack, exploit

### File Protection
- Prevents directory browsing
- Blocks access to sensitive files (.htaccess, .env, config.php, security.php)
- Blocks access to hidden files
- Limits request size to prevent DoS attacks

### Security Headers
- X-XSS-Protection: 1; mode=block
- X-Content-Type-Options: nosniff
- X-Frame-Options: SAMEORIGIN
- Referrer-Policy: strict-origin-when-cross-origin
- Permissions-Policy: geolocation=(), microphone=(), camera=()

## Best Practices

1. **Always sanitize user input** before processing
2. **Use prepared statements** for all database queries
3. **Implement rate limiting** on all public forms
4. **Use honeypot fields** on contact and registration forms
5. **Keep security systems updated** regularly
6. **Monitor logs** for suspicious activity
7. **Use HTTPS** in production
8. **Keep software updated** (PHP, MySQL, server)

## Testing Security

### Test Rate Limiting
```bash
# Make multiple requests to test rate limiting
for i in {1..10}; do curl -X POST http://localhost/ecommerce/login.php; done
```

### Test Bot Protection
```bash
# Test with bot user agent
curl -A "bot" http://localhost/ecommerce/
```

### Test SQL Injection
```bash
# Test SQL injection attempts
curl -X POST http://localhost/ecommerce/login.php -d "username=' OR '1'='1"
```

## Moderators Section

### Setup
Run `setup_moderators.php` to create the moderators table.

### Features
- Add/edit/delete moderators
- Permission-based access control
- Status management (active/inactive)
- Last login tracking

### Permissions
- view_orders
- edit_orders
- view_products
- edit_products
- view_customers
- view_reports

### Access Control
Use `AdminAuth::hasPermission('permission_name')` to check permissions.

## Emergency Response

If you detect an attack:
1. Check error logs for suspicious activity
2. Block malicious IPs using IPProtection::blockIP()
3. Review rate limiting logs
4. Update security rules
5. Notify hosting provider if needed

## Maintenance

### Regular Tasks
- Review security logs weekly
- Update security patterns monthly
- Test security measures quarterly
- Update PHP and server software regularly

### Monitoring
Monitor these metrics:
- Failed login attempts
- Rate limit violations
- Blocked IPs
- Suspicious request patterns
- SQL injection attempts
- XSS attempts
