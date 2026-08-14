# JavaScript Configuration Fix for Hostinger

## Problem
JavaScript test shows:
- ✗ SITE_URL not defined
- ✗ main.js functions not loaded
- ✓ Fetch API working
- ✓ AJAX working

## Root Cause
The header.php and footer.php files on Hostinger are likely old versions or weren't uploaded correctly.

## Solution

### Step 1: Re-upload Header and Footer Files
Upload these files from localhost to Hostinger:
1. `includes/components/header.php` (contains SITE_URL JavaScript variable)
2. `includes/components/footer.php` (contains main.js loading)

### Step 2: Verify Files on Hostinger
After uploading, check that:
1. `includes/components/header.php` contains this code (around line 48-50):
```javascript
<script>
    window.SITE_URL = '<?php echo SITE_URL; ?>';
</script>
```

2. `includes/components/footer.php` contains this code (around line 153):
```html
<script src="<?php echo SITE_URL; ?>/assets/js/main.js"></script>
```

### Step 3: Check main.js File
Ensure `assets/js/main.js` exists on Hostinger and is accessible:
- File path: `assets/js/main.js`
- File permissions: 644
- URL: `https://www.pearlorabd.shop/assets/js/main.js`

### Step 4: Test Again
After re-uploading:
1. Clear browser cache
2. Refresh the page
3. Test add to cart functionality
4. Check browser console (F12) for errors

## Quick Fix Script
If you want to test without re-uploading, add this to the top of your pages temporarily:

```php
<script>
    window.SITE_URL = 'https://www.pearlorabd.shop';
</script>
```

But the proper fix is to re-upload the header.php and footer.php files.
