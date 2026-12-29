<?php
declare(strict_types=1);
require dirname(__DIR__) . '/config/env.php';
$base = rtrim(getenv('SITE_URL') ?: 'http://localhost:8080', '/');
header('Content-Type: text/plain; charset=utf-8');
header('Cache-Control: public, max-age=3600');
echo "User-agent: *\nAllow: /\nDisallow: /contact.php\nSitemap: " . $base . "/sitemap.xml\n";
