<?php
/**
 * Pearlora Jewellery - XML Sitemap Generator
 */

require_once __DIR__ . '/config/helpers.php';

header('Content-Type: application/xml; charset=utf-8');

echo '<?xml version="1.0" encoding="UTF-8"?>';
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';

try {
    $db = getDB();
    
    // Homepage
    echo '<url>';
    echo '<loc>' . SITE_URL . '/</loc>';
    echo '<lastmod>' . date('Y-m-d') . '</lastmod>';
    echo '<changefreq>daily</changefreq>';
    echo '<priority>1.0</priority>';
    echo '</url>';
    
    // Shop page
    echo '<url>';
    echo '<loc>' . SITE_URL . '/shop.php</loc>';
    echo '<lastmod>' . date('Y-m-d') . '</lastmod>';
    echo '<changefreq>daily</changefreq>';
    echo '<priority>0.9</priority>';
    echo '</url>';
    
    // Categories
    $stmt = $db->prepare("SELECT slug, updated_at FROM categories WHERE status = 'active'");
    $stmt->execute();
    $categories = $stmt->fetchAll() ?: [];
    
    foreach ($categories as $category) {
        echo '<url>';
        echo '<loc>' . SITE_URL . '/shop.php?category=' . $category['slug'] . '</loc>';
        echo '<lastmod>' . date('Y-m-d', strtotime($category['updated_at'])) . '</lastmod>';
        echo '<changefreq>weekly</changefreq>';
        echo '<priority>0.8</priority>';
        echo '</url>';
    }
    
    // Products
    $stmt = $db->prepare("SELECT id, slug, updated_at FROM products WHERE status = 'active'");
    $stmt->execute();
    $products = $stmt->fetchAll() ?: [];
    
    foreach ($products as $product) {
        echo '<url>';
        echo '<loc>' . SITE_URL . '/product.php?id=' . $product['id'] . '</loc>';
        echo '<lastmod>' . date('Y-m-d', strtotime($product['updated_at'])) . '</lastmod>';
        echo '<changefreq>weekly</changefreq>';
        echo '<priority>0.7</priority>';
        echo '</url>';
    }
    
    // Static pages
    $static_pages = [
        'about.php' => 'monthly',
        'contact.php' => 'monthly',
        'login.php' => 'monthly',
        'register.php' => 'monthly'
    ];
    
    foreach ($static_pages as $page => $freq) {
        echo '<url>';
        echo '<loc>' . SITE_URL . '/' . $page . '</loc>';
        echo '<lastmod>' . date('Y-m-d') . '</lastmod>';
        echo '<changefreq>' . $freq . '</changefreq>';
        echo '<priority>0.5</priority>';
        echo '</url>';
    }
    
} catch (PDOException $e) {
    // Continue with static pages only
}

echo '</urlset>';
