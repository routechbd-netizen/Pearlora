<?php
/**
 * Pearlora Jewellery - SEO Optimization Functions
 * 
 * This file contains SEO functions to optimize the website for search engines
 */

class SEO {
    private static $default_meta = [
        'title' => 'Pearlora Jewellery - Premium Gold & Diamond Jewelry',
        'description' => 'Discover exquisite gold and diamond jewelry at Pearlora. Shop rings, necklaces, earrings, bracelets and more with free shipping across Bangladesh.',
        'keywords' => 'jewelry, gold jewelry, diamond jewelry, rings, necklaces, earrings, bracelets, Bangladesh jewelry shop, online jewelry',
        'og_title' => 'Pearlora Jewellery - Premium Gold & Diamond Jewelry',
        'og_description' => 'Discover exquisite gold and diamond jewelry at Pearlora. Shop rings, necklaces, earrings, bracelets and more.',
        'og_image' => '',
        'canonical' => '',
        'robots' => 'index, follow'
    ];
    
    public static function generateMetaTags($custom_meta = []) {
        $meta = array_merge(self::$default_meta, $custom_meta);
        
        // Set canonical URL if not provided
        if (empty($meta['canonical'])) {
            $meta['canonical'] = self::getCurrentURL();
        }
        
        // Set OG image if not provided
        if (empty($meta['og_image'])) {
            $meta['og_image'] = SITE_URL . '/assets/images/logo.png';
        }
        
        $tags = [];
        
        // Basic meta tags
        $tags[] = '<meta name="description" content="' . htmlspecialchars($meta['description']) . '">';
        $tags[] = '<meta name="keywords" content="' . htmlspecialchars($meta['keywords']) . '">';
        $tags[] = '<meta name="robots" content="' . htmlspecialchars($meta['robots']) . '">';
        $tags[] = '<meta name="author" content="Pearlora Jewellery">';
        
        // Open Graph tags
        $tags[] = '<meta property="og:title" content="' . htmlspecialchars($meta['og_title']) . '">';
        $tags[] = '<meta property="og:description" content="' . htmlspecialchars($meta['og_description']) . '">';
        $tags[] = '<meta property="og:image" content="' . htmlspecialchars($meta['og_image']) . '">';
        $tags[] = '<meta property="og:url" content="' . htmlspecialchars($meta['canonical']) . '">';
        $tags[] = '<meta property="og:type" content="website">';
        $tags[] = '<meta property="og:site_name" content="Pearlora Jewellery">';
        
        // Twitter Card tags
        $tags[] = '<meta name="twitter:card" content="summary_large_image">';
        $tags[] = '<meta name="twitter:title" content="' . htmlspecialchars($meta['og_title']) . '">';
        $tags[] = '<meta name="twitter:description" content="' . htmlspecialchars($meta['og_description']) . '">';
        $tags[] = '<meta name="twitter:image" content="' . htmlspecialchars($meta['og_image']) . '">';
        
        // Canonical URL
        $tags[] = '<link rel="canonical" href="' . htmlspecialchars($meta['canonical']) . '">';
        
        return implode("\n", $tags);
    }
    
    public static function generateSchema($type, $data = []) {
        $schema = [
            '@context' => 'https://schema.org',
            '@type' => $type
        ];
        
        switch ($type) {
            case 'Organization':
                $schema = array_merge($schema, [
                    'name' => 'Pearlora Jewellery',
                    'url' => SITE_URL,
                    'logo' => SITE_URL . '/assets/images/logo.png',
                    'description' => 'Premium gold and diamond jewelry shop in Bangladesh',
                    'address' => [
                        '@type' => 'PostalAddress',
                        'addressCountry' => 'BD'
                    ],
                    'contactPoint' => [
                        '@type' => 'ContactPoint',
                        'telephone' => '+8801XXXXXXXXX',
                        'contactType' => 'customer service'
                    ]
                ]);
                break;
                
            case 'Product':
                $schema = array_merge($schema, [
                    'name' => $data['name'] ?? '',
                    'description' => $data['description'] ?? '',
                    'image' => $data['image'] ?? '',
                    'url' => $data['url'] ?? '',
                    'offers' => [
                        '@type' => 'Offer',
                        'price' => $data['price'] ?? 0,
                        'priceCurrency' => 'BDT',
                        'availability' => $data['availability'] ?? 'https://schema.org/InStock'
                    ]
                ]);
                break;
                
            case 'WebSite':
                $schema = array_merge($schema, [
                    'name' => 'Pearlora Jewellery',
                    'url' => SITE_URL,
                    'potentialAction' => [
                        '@type' => 'SearchAction',
                        'target' => SITE_URL . '/search?q={search_term_string}',
                        'query-input' => 'required name=search_term_string'
                    ]
                ]);
                break;
        }
        
        return '<script type="application/ld+json">' . json_encode($schema, JSON_UNESCAPED_SLASHES) . '</script>';
    }
    
    public static function generateBreadcrumbs($breadcrumbs) {
        $itemList = [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => []
        ];
        
        foreach ($breadcrumbs as $index => $breadcrumb) {
            $itemList['itemListElement'][] = [
                '@type' => 'ListItem',
                'position' => $index + 1,
                'name' => $breadcrumb['name'],
                'item' => $breadcrumb['url']
            ];
        }
        
        return '<script type="application/ld+json">' . json_encode($itemList, JSON_UNESCAPED_SLASHES) . '</script>';
    }
    
    public static function getCurrentURL() {
        $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
        return $protocol . '://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
    }
    
    public static function cleanURL($string) {
        $string = strtolower($string);
        $string = preg_replace('/[^a-z0-9\s-]/', '', $string);
        $string = preg_replace('/[\s-]+/', '-', $string);
        $string = trim($string, '-');
        return $string;
    }
    
    public static function generateSitemap() {
        try {
            $db = getDB();
            
            // Base URLs
            $urls = [
                ['loc' => SITE_URL . '/', 'priority' => '1.0', 'changefreq' => 'daily'],
                ['loc' => SITE_URL . '/shop.php', 'priority' => '0.9', 'changefreq' => 'daily'],
                ['loc' => SITE_URL . '/about.php', 'priority' => '0.8', 'changefreq' => 'monthly'],
                ['loc' => SITE_URL . '/contact.php', 'priority' => '0.7', 'changefreq' => 'monthly']
            ];
            
            // Product URLs
            $stmt = $db->query("SELECT id, slug, updated_at FROM products WHERE status = 'active'");
            $products = $stmt->fetchAll();
            
            foreach ($products as $product) {
                $urls[] = [
                    'loc' => SITE_URL . '/product/' . $product['slug'],
                    'priority' => '0.8',
                    'changefreq' => 'weekly',
                    'lastmod' => $product['updated_at']
                ];
            }
            
            // Category URLs
            $stmt = $db->query("SELECT slug, updated_at FROM categories WHERE status = 'active'");
            $categories = $stmt->fetchAll();
            
            foreach ($categories as $category) {
                $urls[] = [
                    'loc' => SITE_URL . '/category/' . $category['slug'],
                    'priority' => '0.7',
                    'changefreq' => 'weekly',
                    'lastmod' => $category['updated_at']
                ];
            }
            
            // Generate XML
            $xml = '<?xml version="1.0" encoding="UTF-8"?>';
            $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
            
            foreach ($urls as $url) {
                $xml .= '<url>';
                $xml .= '<loc>' . htmlspecialchars($url['loc']) . '</loc>';
                $xml .= '<priority>' . $url['priority'] . '</priority>';
                $xml .= '<changefreq>' . $url['changefreq'] . '</changefreq>';
                if (isset($url['lastmod'])) {
                    $xml .= '<lastmod>' . date('Y-m-d', strtotime($url['lastmod'])) . '</lastmod>';
                }
                $xml .= '</url>';
            }
            
            $xml .= '</urlset>';
            
            return $xml;
            
        } catch (PDOException $e) {
            return false;
        }
    }
    
    public static function generateRobotsTxt() {
        $robots = "User-agent: *\n";
        $robots .= "Allow: /\n";
        $robots .= "Disallow: /admin/\n";
        $robots .= "Disallow: /config/\n";
        $robots .= "Disallow: /assets/\n";
        $robots .= "Disallow: /setup_\n";
        $robots .= "Disallow: /check_\n";
        $robots .= "\n";
        $robots .= "Sitemap: " . SITE_URL . "/sitemap.xml\n";
        
        return $robots;
    }
    
    public static function optimizeImages($image_path) {
        // This would typically use image optimization libraries
        // For now, we'll return the path as-is
        return $image_path;
    }
    
    public static function getAltText($product_name, $category = '') {
        $alt = $product_name;
        if ($category) {
            $alt .= ' - ' . $category;
        }
        $alt .= ' | Pearlora Jewellery';
        return $alt;
    }
}

// Helper function to include SEO in pages
function includeSEO($custom_meta = []) {
    echo SEO::generateMetaTags($custom_meta);
}
