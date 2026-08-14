# Hostinger Database Connection Fix

## Problem
Database Connection Error: SQLSTATE[HY000] [1045] Access denied for user 'root'@'localhost' (using password: NO)

## Solution
Your `config/config.php` file still has localhost database credentials. You need to update it with Hostinger credentials.

## Steps to Fix

### 1. Access Hostinger File Manager
- Log in to Hostinger hPanel
- Go to File Manager
- Navigate to your website root (public_html)

### 2. Edit config.php
- Find `config/config.php` file
- Right-click and select "Edit"
- Replace the database credentials with:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'u964920539_pearlora_ecom');
define('DB_USER', 'u964920539_pearlora_ecom');
define('DB_PASS', '@Pearlorabd#shop01');
```

### 3. Update Site URLs
Also update the site URLs in the same file:

```php
define('SITE_URL', 'https://www.pearlorabd.shop');
define('ADMIN_URL', 'https://www.pearlorabd.shop/admin');
```

### 4. Save and Test
- Save the file
- Refresh your website
- The database connection should now work

## Alternative: Upload New Config File

If you prefer, you can:
1. Use the `config.hostinger.php` file I created
2. Upload it to Hostinger
3. Rename it to `config.php` (backup the old one first)

## Verify Database Credentials

If the above doesn't work, verify your Hostinger database credentials:
1. Go to Hostinger hPanel → Databases
2. Check your database name, username, and password
3. Update config.php with the correct credentials

## Run Database Setup

After fixing the connection, run:
`https://pearlorabd.shop/production_setup.php`

This will create all required tables.
