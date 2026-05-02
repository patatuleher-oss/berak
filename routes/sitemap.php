<?php

header('Content-Type: application/xml; charset=utf-8');
echo "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

$urls = [
    ['/', '1.0', 'daily'],
    ['/pricing', '0.9', 'daily'],
    ['/blog', '0.7', 'weekly'],
    ['/login', '0.4', 'monthly'],
    ['/register', '0.6', 'monthly'],
];
foreach ($urls as [$u, $p, $f]) {
    echo "<url><loc>" . e(url($u)) . "</loc><changefreq>$f</changefreq><priority>$p</priority></url>\n";
}

try {
    foreach (db_all("SELECT slug, updated_at FROM blog_posts WHERE status='published' ORDER BY published_at DESC LIMIT 5000") as $b) {
        echo "<url><loc>" . e(url('/blog/' . $b['slug'] . '.html')) . "</loc><lastmod>" . e(date('Y-m-d', strtotime($b['updated_at']))) . "</lastmod><changefreq>weekly</changefreq><priority>0.6</priority></url>\n";
    }
} catch (Throwable $e) {}

echo '</urlset>';
