<?php
/**
 * Pearlora Jewellery - Performance Optimization Functions
 */

class PerformanceOptimizer {
    /**
     * Enable HTTP/2 Server Push for critical resources
     */
    public static function enableHTTP2Push() {
        // Critical CSS
        header('Link: </assets/css/style.css>; rel=preload; as=style', false);
        // Critical JS
        header('Link: <https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js>; rel=preload; as=script', false);
        // Fonts
        header('Link: <https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Poppins:wght@300;400;500;600&display=swap>; rel=preload; as=style', false);
    }
    
    /**
     * Optimize database queries
     */
    public static function optimizeQueries() {
        // Enable query caching
        ini_set('mysql.cache_size', '16M');
        // Set default fetch mode
        PDO::FETCH_ASSOC;
    }
    
    /**
     * Enable output buffering
     */
    public static function enableOutputBuffering() {
        ob_start('ob_gzhandler');
    }
    
    /**
     * Set performance headers
     */
    public static function setPerformanceHeaders() {
        // Enable compression
        if (ob_get_level() === 0) {
            ob_start('ob_gzhandler');
        }
        
        // Cache control for static assets
        if (preg_match('/\.(css|js|png|jpg|jpeg|gif|webp|svg|ico)$/', $_SERVER['REQUEST_URI'])) {
            header('Cache-Control: public, max-age=31536000');
            header('Expires: ' . gmdate('D, d M Y H:i:s', time() + 31536000) . ' GMT');
        }
        
        // ETag support
        $etag = md5_file($_SERVER['SCRIPT_FILENAME']);
        header('ETag: "' . $etag . '"');
        
        // Check if client has cached version
        if (isset($_SERVER['HTTP_IF_NONE_MATCH']) && trim($_SERVER['HTTP_IF_NONE_MATCH'], '"') == $etag) {
            header('HTTP/1.1 304 Not Modified');
            exit();
        }
    }
    
    /**
     * Minify HTML output
     */
    public static function minifyHTML($html) {
        $html = preg_replace('/<!--(.|\s)*?-->/', '', $html);
        $html = preg_replace('/\s+/', ' ', $html);
        $html = str_replace(['> <'], ['><'], $html);
        return trim($html);
    }
    
    /**
     * Lazy load images helper
     */
    public static function getLazyImage($src, $alt, $class = '', $width = null, $height = null, $loading = 'lazy') {
        $attributes = [
            'src' => $src,
            'alt' => $alt,
            'loading' => $loading
        ];
        
        if ($class) {
            $attributes['class'] = $class;
        }
        
        if ($width) {
            $attributes['width'] = $width;
        }
        
        if ($height) {
            $attributes['height'] = $height;
        }
        
        $html = '<img';
        foreach ($attributes as $key => $value) {
            $html .= ' ' . $key . '="' . htmlspecialchars($value) . '"';
        }
        $html .= '>';
        
        return $html;
    }
    
    /**
     * Generate responsive image sources
     */
    public static function getResponsiveImage($baseSrc, $alt, $class = '', $sizes = []) {
        $defaultSizes = [
            '320w' => 320,
            '640w' => 640,
            '768w' => 768,
            '1024w' => 1024,
            '1280w' => 1280,
            '1920w' => 1920
        ];
        
        $sizes = array_merge($defaultSizes, $sizes);
        
        $html = '<picture>';
        
        foreach ($sizes as $width => $pixelWidth) {
            $src = str_replace('.jpg', '-' . $pixelWidth . '.jpg', $baseSrc);
            $src = str_replace('.png', '-' . $pixelWidth . '.png', $src);
            $html .= '<source srcset="' . $src . ' ' . $width . '" type="image/jpeg">';
        }
        
        $html .= '<img src="' . $baseSrc . '" alt="' . htmlspecialchars($alt) . '" class="' . $class . '" loading="lazy">';
        $html .= '</picture>';
        
        return $html;
    }
}

// Auto-enable performance optimizations
PerformanceOptimizer::setPerformanceHeaders();
