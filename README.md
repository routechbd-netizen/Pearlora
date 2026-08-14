# Pearlora Jewellery - Premium Pearl Jewellery eCommerce Website

A complete, custom-built PHP eCommerce website for selling pearl jewellery, designed with a luxury, elegant aesthetic inspired by premium jewellery brands.

## Features

### Frontend
- **Responsive Design**: Mobile, tablet, and desktop optimized
- **Premium UI**: Elegant gold and pearl color scheme with smooth animations
- **Product Catalog**: Full product listing with filtering and pagination
- **Product Details**: Image gallery, specifications, reviews, and related products
- **Shopping Cart**: AJAX-powered cart with real-time updates
- **Checkout**: Bangladeshi shipping zones (Inside/Outside Dhaka)
- **User Authentication**: Registration, login, and user dashboard
- **Wishlist**: Save favorite products
- **Search**: Product search with autocomplete
- **SEO Optimized**: Meta tags and SEO-friendly structure

### Admin Panel
- **Dashboard**: Sales statistics, recent orders, top products
- **Product Management**: Add, edit, delete products with image uploads
- **Category Management**: Organize products by categories
- **Order Management**: View and update order status
- **Customer Management**: View customer details and order history
- **Coupon System**: Create and manage discount coupons
- **Banner Management**: Manage promotional banners
- **Testimonials**: Customer review management
- **Settings**: Configure site-wide settings

### Technical Features
- **PHP 8+ Compatible**: Modern PHP with error handling
- **PDO Database**: Secure SQL injection protection
- **CSRF Protection**: Cross-site request forgery prevention
- **Password Hashing**: Secure password storage
- **Session Security**: Secure session management
- **AJAX Operations**: Dynamic cart and wishlist functionality

## Tech Stack

- **Frontend**: HTML5, CSS3, Bootstrap 5, Vanilla JavaScript
- **Backend**: PHP 8+ (Core PHP)
- **Database**: MySQL
- **Server**: Apache/Nginx with PHP support

## Installation

### Prerequisites
- PHP 8.0 or higher
- MySQL 5.7 or higher
- Apache or Nginx web server
- XAMPP (for local development on Windows)

### Step 1: Extract Files
Extract the project files to your web server directory:
- For XAMPP: `C:\xampp\htdocs\ecommerce\`
- For live server: `/var/www/html/ecommerce/` or public_html

### Step 2: Create Database
1. Open phpMyAdmin or your MySQL client
2. Create a new database named `pearlora`
3. Import the `database.sql` file located in the project root

### Step 3: Configure Database
Edit `config/config.php` and update the database credentials:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'pearlora');
define('DB_USER', 'root');
define('DB_PASS', '');
```

### Step 4: Configure Site URL
Edit `config/config.php` and update the site URL:

```php
define('SITE_URL', 'http://localhost/ecommerce');
define('ADMIN_URL', SITE_URL . '/admin');
```

### Step 5: Set File Permissions
Ensure the following directories have write permissions:
- `assets/images/products/`
- `assets/images/banners/`
- `assets/images/testimonials/`
- `assets/images/uploads/`

### Step 6: Access the Website
- **Frontend**: `http://localhost/ecommerce`
- **Admin Panel**: `http://localhost/ecommerce/admin`

### Default Admin Credentials
- **Username**: `admin`
- **Password**: `password`

**Important**: Change the default admin password immediately after first login!

## Project Structure

```
ecommerce/
├── admin/
│   ├── includes/
│   │   ├── auth.php          # Admin authentication
│   │   ├── header.php        # Admin header component
│   │   └── sidebar.php       # Admin sidebar navigation
│   ├── assets/
│   │   ├── css/
│   │   │   └── admin.css      # Admin styles
│   │   └── js/
│   │       └── admin.js       # Admin JavaScript
│   ├── index.php             # Admin dashboard
│   ├── login.php             # Admin login
│   ├── logout.php            # Admin logout
│   ├── products.php          # Product management
│   ├── categories.php        # Category management
│   ├── orders.php            # Order management
│   ├── customers.php         # Customer management
│   ├── coupons.php           # Coupon management
│   ├── banners.php           # Banner management
│   ├── testimonials.php      # Testimonial management
│   └── settings.php          # Site settings
├── api/
│   ├── add-to-cart.php       # Add to cart API
│   ├── get-cart.php          # Get cart items API
│   ├── remove-from-cart.php  # Remove from cart API
│   ├── update-cart.php       # Update cart quantity API
│   ├── add-to-wishlist.php   # Add to wishlist API
│   ├── remove-from-wishlist.php # Remove from wishlist API
│   └── process-order.php    # Process order API
├── assets/
│   ├── css/
│   │   └── style.css          # Main stylesheet
│   ├── js/
│   │   └── main.js            # Main JavaScript
│   └── images/
│       ├── products/         # Product images
│       ├── banners/          # Banner images
│       ├── testimonials/      # Testimonial images
│       └── uploads/          # User uploads
├── config/
│   ├── config.php            # Main configuration
│   ├── database.php          # Database connection
│   └── helpers.php          # Helper functions
├── includes/
│   ├── components/
│   │   ├── header.php        # Frontend header
│   │   ├── footer.php        # Frontend footer
│   │   └── product-card.php  # Product card component
│   └── pages/
│       ├── login.php          # User login
│       └── register.php       # User registration
├── index.php                 # Home page
├── shop.php                  # Shop page
├── product.php               # Product details page
├── cart.php                  # Shopping cart
├── checkout.php              # Checkout page
├── about.php                 # About us page
├── contact.php               # Contact us page
├── database.sql              # Database schema
└── README.md                 # This file
```

## Database Schema

The database includes the following tables:
- `admins` - Admin users
- `customers` - Customer accounts
- `categories` - Product categories
- `products` - Product information
- `product_images` - Additional product images
- `cart` - Shopping cart items
- `orders` - Customer orders
- `order_items` - Items in each order
- `wishlist` - User wishlist items
- `coupons` - Discount coupons
- `banners` - Promotional banners
- `testimonials` - Customer reviews
- `settings` - Site configuration
- `reviews` - Product reviews
- `recently_viewed` - User browsing history

## Shipping Configuration

### Default Shipping Rates
- **Inside Dhaka**: ৳70
- **Outside Dhaka**: ৳130
- **Free Shipping**: Orders above ৳3000

### Supported Districts
All 64 districts of Bangladesh are supported, with automatic shipping zone detection based on district selection.

## Payment Methods

- **Cash on Delivery (COD)**: Enabled by default
- **Bank Transfer**: Manual bank payment option
- **SSLCommerz**: Ready for integration (requires API credentials)

## Security Features

- SQL Injection protection via PDO prepared statements
- XSS filtering on all user inputs
- CSRF token validation on forms
- Secure password hashing (bcrypt)
- Session security with HTTP-only cookies
- File upload validation

## Customization

### Changing Colors
Edit `assets/css/style.css` and modify the CSS variables:
```css
:root {
    --gold: #D4AF37;
    --gold-light: #E8C872;
    --pearl-cream: #F8F4EF;
    --soft-pink: #E8CFC4;
}
```

### Adding New Categories
1. Log in to the admin panel
2. Navigate to Categories
3. Add new category with name, slug, and description

### Adding Products
1. Log in to the admin panel
2. Navigate to Products
3. Click "Add Product"
4. Fill in product details and upload images

## Troubleshooting

### Database Connection Error
- Verify database credentials in `config/config.php`
- Ensure MySQL server is running
- Check if the database `pearlora` exists

### Image Upload Not Working
- Check directory permissions for image folders
- Verify `UPLOAD_PATH` in `config/config.php`
- Ensure PHP file upload settings are correct

### Session Issues
- Check session save path in php.ini
- Ensure `session_start()` is called before any output
- Verify cookie settings in browser

## Support

For issues or questions, please contact:
- Email: info@pearlora.com
- Phone: +880 1234-567890

## License

This project is proprietary software. All rights reserved.

## Credits

- Design inspired by premium jewellery brands
- Built with PHP, MySQL, Bootstrap 5
- Icons by Font Awesome
- Fonts: Playfair Display, Poppins (Google Fonts)

---

**Version**: 1.0.0  
**Last Updated**: July 2026
