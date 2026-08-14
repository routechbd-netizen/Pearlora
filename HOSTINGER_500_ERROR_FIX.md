# Hostinger HTTP 500 Error Fix Guide

## Problem
HTTP ERROR 500 - All pages showing server error

## Common Causes
1. PHP syntax errors
2. .htaccess configuration issues
3. Database connection problems
4. File permission issues
5. Missing PHP extensions
6. PHP version incompatibility

## Step-by-Step Debugging

### Step 1: Upload Debug Script
1. Upload `debug.php` to Hostinger (public_html folder)
2. Access: `https://pearlorabd.shop/debug.php`
3. Review the output to identify the specific issue

### Step 2: Check .htaccess File
The .htaccess file might be causing issues on Hostinger:

**Option A: Temporarily disable .htaccess**
1. Rename `.htaccess` to `.htaccess.backup`
2. Refresh your website
3. If it works, the issue is in .htaccess

**Option B: Use Production .htaccess**
1. Replace `.htaccess` with `.htaccess.production` content
2. Make sure mod_rewrite is enabled on Hostinger

### Step 3: Check File Permissions
Ensure correct permissions:
- PHP files: 644
- Directories: 755
- config.php: 644 (not 777)

### Step 4: Verify Database Connection
1. Check if config.php has correct Hostinger credentials
2. Test database connection via Hostinger phpMyAdmin
3. Ensure database user has proper permissions

### Step 5: Check PHP Version
Hostinger supports PHP 7.4, 8.0, 8.1, 8.2
- Go to Hostinger hPanel → Hosting → Advanced → PHP Configuration
- Set PHP version to 8.0 or 8.1 (recommended)

### Step 6: Enable Error Logging
Add this to the top of your index.php temporarily:
```php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
```

### Step 7: Check for Syntax Errors
Common syntax errors that cause 500 errors:
- Missing semicolons
- Unclosed brackets
- Incorrect file paths
- Missing required files

## Quick Fixes

### Fix 1: Simple .htaccess
Replace .htaccess with minimal version:
```apache
RewriteEngine On
RewriteCond %{REQUEST_FILENAME} !-d
RewriteCond %{REQUEST_FILENAME} !-f
RewriteRule ^(.*)$ index.php [L,QSA]
```

### Fix 2: Check config.php
Ensure config.php doesn't have syntax errors:
- No extra spaces before <?php
- All quotes are properly closed
- No missing semicolons

### Fix 3: Verify Required Files
Ensure these files exist:
- config/config.php
- config/database.php
- config/helpers.php
- index.php
- .htaccess

## Most Likely Issues

Based on your setup, the most likely causes are:

1. **.htaccess issues** - The localhost .htaccess might not work on Hostinger
2. **Database credentials** - config.php might still have wrong credentials
3. **PHP version** - Hostinger might be using incompatible PHP version

## Emergency Fix

If nothing works, try this minimal setup:

1. Create a simple test file `test.php`:
```php
<?php
phpinfo();
?>
```

2. If test.php works, the issue is in your code
3. If test.php doesn't work, it's a server configuration issue

## Contact Hostinger Support

If all else fails:
- Contact Hostinger support via live chat
- Provide them with the debug.php output
- Ask them to check server error logs

## Next Steps

1. Upload debug.php first
2. Share the output with me
3. I'll provide specific fix based on the results
