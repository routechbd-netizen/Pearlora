# Hostinger Deployment Checklist

## Required Changes in config/config.php

### 1. Update Site URL
Change:
```php
define('SITE_URL', 'http://localhost/ecommerce');
```
To:
```php
define('SITE_URL', 'https://yourdomain.com'); // Replace with your actual Hostinger domain
```

### 2. Update Database Credentials
Change:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'pearlora');
define('DB_USER', 'root');
define('DB_PASS', '');
```
To your Hostinger database credentials (found in Hostinger hPanel → MySQL Databases):
```php
define('DB_HOST', 'localhost'); // Usually localhost on Hostinger
define('DB_NAME', 'your_database_name');
define('DB_USER', 'your_database_username');
define('DB_PASS', 'your_database_password');
```

### 3. Disable Error Reporting for Production
Change:
```php
error_reporting(E_ALL);
ini_set('display_errors', 1);
```
To:
```php
error_reporting(0);
ini_set('display_errors', 0);
```

### 4. Update Encryption Key
Change:
```php
define('ENCRYPTION_KEY', 'your-secret-encryption-key-change-this');
```
To a random secure key (generate one at: https://randomkeygen.com/)

## Database Setup on Hostinger

1. **Create Database:**
   - Go to Hostinger hPanel → MySQL Databases
   - Create a new database
   - Create a database user and password
   - Add user to database with all privileges

2. **Import Database:**
   - Export your local database (phpMyAdmin → Export)
   - Import to Hostinger database (phpMyAdmin → Import)
   - Or use the SQL files in your project

## File Upload to Hostinger

1. **Upload Files:**
   - Use File Manager or FTP (FileZilla)
   - Upload all files to `public_html` folder
   - Ensure `.htaccess` file is uploaded (if exists)

2. **Set Permissions:**
   - Folders: 755
   - Files: 644
   - Upload folders: 777 (for image uploads)

## Common Issues & Solutions

### Issue: Site not loading / 500 error
- Check error logs in Hostinger hPanel
- Verify database credentials in config.php
- Ensure all files are uploaded correctly

### Issue: Images not showing
- Check upload folder permissions (777)
- Verify UPLOAD_PATH in config.php
- Check if images were uploaded

### Issue: Login not working
- Clear browser cookies
- Check session configuration
- Verify database connection

### Issue: Admin panel not accessible
- Check if admin folder exists
- Verify .htaccess rules
- Check file permissions

## Post-Deployment Checklist

- [ ] Update SITE_URL in config.php
- [ ] Update database credentials
- [ ] Disable error reporting
- [ ] Change encryption key
- [ ] Import database to Hostinger
- [ ] Upload all files
- [ ] Set correct file permissions
- [ ] Test user registration
- [ ] Test login functionality
- [ ] Test product browsing
- [ ] Test add to cart
- [ ] Test checkout process
- [ ] Test admin panel access
- [ ] Test order management
- [ ] Verify email settings (if configured)

## Additional Notes

- Hostinger uses PHP by default, ensure PHP version is compatible (7.4+ recommended)
- SSL certificate is usually free on Hostinger - enable it in hPanel
- Check if mod_rewrite is enabled for clean URLs
- Backup your database regularly using Hostinger's backup feature
