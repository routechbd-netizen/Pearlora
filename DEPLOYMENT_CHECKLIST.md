# Production Deployment Checklist

## Pre-Deployment Checklist

### Database Setup
- [ ] Run `production_setup.php` on Hostinger after upload
- [ ] Verify all tables created successfully
- [ ] Check `moderators` table exists
- [ ] Check `courier_settings` table exists  
- [ ] Check `wishlist` table exists
- [ ] Check `product_images` table exists
- [ ] Verify `buying_price` column added to products table

### Configuration Files
- [ ] Update `config/config.php` with Hostinger database credentials
- [ ] Update `SITE_URL` to `https://www.pearlorabd.shop`
- [ ] Update `ADMIN_URL` to `https://www.pearlorabd.shop/admin`
- [ ] Verify database connection works

### Security Configuration
- [ ] Replace `.htaccess` with `.htaccess.production` content
- [ ] Enable HTTPS redirect
- [ ] Enable www redirect
- [ ] Enable bot blocking rules
- [ ] Enable file access restrictions
- [ ] Verify security headers are working

### File Upload
- [ ] Upload all files via FTP/File Manager
- [ ] Exclude development files:
  - `setup_database.php`
  - `check_moderators_table.php`
  - `check_gallery.php`
  - `setup_moderators.php`
  - `.htaccess` (replace with production version)
- [ ] Verify file permissions (644 for files, 755 for directories)

### SEO Configuration
- [ ] Update `robots.txt` sitemap URL to production
- [ ] Verify sitemap.xml generates correctly
- [ ] Test meta tags on homepage
- [ ] Verify Schema.org markup
- [ ] Check canonical URLs

### Admin Panel
- [ ] Test admin login
- [ ] Test moderator login
- [ ] Verify moderator permissions work
- [ ] Test moderator management
- [ ] Verify mobile responsiveness

## Post-Deployment Checklist

### Testing
- [ ] Test homepage loads correctly
- [ ] Test product pages
- [ ] Test category pages
- [ ] Test shopping cart
- [ ] Test checkout process
- [ ] Test user registration/login
- [ ] Test admin panel access
- [ ] Test moderator panel access

### Security Verification
- [ ] Test HTTPS redirect works
- [ ] Test www redirect works
- [ ] Verify admin panel is protected
- [ ] Test bot blocking (optional)
- [ ] Check security headers in browser dev tools

### Performance
- [ ] Test page load speed
- [ ] Verify caching works
- [ ] Check image optimization
- [ ] Test mobile performance

### SEO Verification
- [ ] Submit sitemap to Google Search Console
- [ ] Verify robots.txt is accessible
- [ ] Test meta tags with SEO tools
- [ ] Check structured data with Google Rich Results Test
- [ ] Verify canonical URLs

## Important Notes

### Database Credentials (Hostinger)
- DB_HOST: 'localhost'
- DB_NAME: 'u964920539_pearlora_ecom'
- DB_USER: 'u964920539_pearlora_ecom'
- DB_PASS: '@Pearlorabd#shop01'

### Files to Exclude from Upload
- `setup_database.php` (use `production_setup.php` instead)
- `check_moderators_table.php`
- `check_gallery.php`
- `setup_moderators.php`
- Development `.htaccess` (use production version)

### Critical Steps
1. **First**: Upload all files except setup scripts
2. **Second**: Replace `.htaccess` with production version
3. **Third**: Run `production_setup.php` to create tables
4. **Fourth**: Test admin panel and create moderators
5. **Fifth**: Verify all functionality works

### Troubleshooting
- If 404 errors occur: Check `.htaccess` and mod_rewrite
- If database errors occur: Verify credentials in config.php
- If admin panel fails: Check session configuration
- If SEO not working: Verify robots.txt and sitemap.xml

## Rollback Plan
If deployment fails:
1. Keep backup of original files
2. Restore previous `.htaccess`
3. Revert database changes if needed
4. Contact Hostinger support if server issues

## Contact Support
- Hostinger Support: Available 24/7
- Database issues: Check phpMyAdmin
- File issues: Check File Manager
- Domain issues: Check DNS settings
