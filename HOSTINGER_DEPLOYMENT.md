# Hostinger Deployment Guide

## Pre-Deployment Checklist

### 1. Update Config for Production
Update `config/config.php` with Hostinger credentials:
```php
define('SITE_URL', 'https://pearlorabd.shop');
define('DB_HOST', 'localhost');
define('DB_NAME', 'u964920539_pearlora_ecom');
define('DB_USER', 'u964920539_pearlora_ecom');
define('DB_PASS', '@Pearlorabd#shop01');
error_reporting(0);
ini_set('display_errors', 0);
```

### 2. Run Database Setup on Hostinger
- Go to Hostinger phpMyAdmin
- Import your local database
- Run the setup script or manually add:
  - `buying_price` column to products table
  - `courier_settings` table
  - `wishlist` table

## Deployment Methods

### Method 1: FileZilla FTP (Recommended)

1. **Get FTP Credentials from Hostinger:**
   - Log in to Hostinger hPanel
   - Go to Files → FTP Accounts
   - Note FTP Host, Username, and Password

2. **Upload Files:**
   - Install FileZilla
   - Connect with Hostinger FTP credentials
   - Upload all files to `public_html` folder
   - **Exclude** `config/config.php` (upload manually with production settings)

3. **Set Permissions:**
   - Right-click `assets/images/uploads` folder
   - File permissions → 777
   - Apply to all subdirectories

### Method 2: Hostinger File Manager

1. **Compress Local Files:**
   - Select all files in `C:\xampp\htdocs\ecommerce`
   - Right-click → Send to → Compressed (zipped) folder

2. **Upload to Hostinger:**
   - Go to Hostinger hPanel → Files → File Manager
   - Navigate to `public_html`
   - Upload the ZIP file
   - Right-click ZIP → Extract

3. **Update Config:**
   - Edit `config/config.php` in File Manager
   - Replace with production credentials

### Method 3: Git Deployment (Advanced)

See `GIT_DEPLOYMENT_GUIDE.md` for automatic Git deployment.

## Post-Deployment Steps

### 1. Test the Site
- Visit `https://pearlorabd.shop`
- Check all pages load correctly
- Test add to cart functionality
- Test checkout process
- Test admin login

### 2. Set Folder Permissions
```bash
# Via SSH or File Manager
chmod 777 assets/images/uploads
```

### 3. Import Database
- Export local database via phpMyAdmin
- Import to Hostinger phpMyAdmin
- Run setup script: `https://pearlorabd.shop/setup_database.php`

### 4. Test Admin Panel
- Visit `https://pearlorabd.shop/admin/`
- Login with admin credentials
- Test all admin features

## Common Issues & Solutions

### Database Connection Error
**Problem:** Access denied for user
**Solution:** Verify DB credentials in config.php match Hostinger database

### 404 Errors
**Problem:** Pages not found
**Solution:** Check .htaccess file exists and mod_rewrite is enabled

### File Upload Errors
**Problem:** Images not uploading
**Solution:** Set folder permissions to 777 for uploads directory

### Session Issues
**Problem:** Login not working
**Solution:** Check session save path permissions

### SSL Issues
**Problem:** Mixed content warnings
**Solution:** Ensure all URLs use HTTPS in config.php

## Quick Deployment Command

If using FTP, upload these files in order:
1. All files except `config/config.php`
2. Manually upload `config/config.php` with production settings
3. Import database
4. Run `setup_database.php` on live server
5. Set folder permissions

## Backup Before Deployment

Always backup your Hostinger site before deploying:
1. Backup current files via File Manager
2. Export current database via phpMyAdmin
3. Keep backups for at least 7 days

## Rollback Plan

If deployment fails:
1. Restore previous files from backup
2. Restore database from backup
3. Check error logs in Hostinger hPanel
