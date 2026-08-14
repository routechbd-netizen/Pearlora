<?php
/**
 * Generate XML Sitemap
 */

require_once __DIR__ . '/config/helpers.php';
require_once __DIR__ . '/config/seo.php';

header('Content-Type: application/xml');
echo SEO::generateSitemap();
