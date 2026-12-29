<?php
declare(strict_types=1);
require dirname(__DIR__) . '/config/env.php';
$base = rtrim(getenv('SITE_URL') ?: 'http://localhost:8080', '/');
header('Content-Type: application/xml; charset=utf-8');
header('Cache-Control: public, max-age=3600');
$location = htmlspecialchars($base . '/', ENT_XML1 | ENT_QUOTES, 'UTF-8');
$lastmod = date('Y-m-d');
echo "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n";
?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
  <url><loc><?= $location ?></loc><lastmod><?= $lastmod ?></lastmod><changefreq>monthly</changefreq><priority>1.0</priority></url>
</urlset>
