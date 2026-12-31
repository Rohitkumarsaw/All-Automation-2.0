<?php
header('Content-Type: application/xml; charset=utf-8');

$baseUrl = 'https://allautomation.in';
$today = date('Y-m-d');

$pages = [
    ['loc' => '/',           'priority' => '1.0', 'changefreq' => 'weekly'],
    ['loc' => '/services',   'priority' => '0.9', 'changefreq' => 'weekly'],
    ['loc' => '/ai-calling', 'priority' => '0.9', 'changefreq' => 'weekly'],
    ['loc' => '/domains',    'priority' => '0.8', 'changefreq' => 'weekly'],
    ['loc' => '/roi',        'priority' => '0.8', 'changefreq' => 'monthly'],
    ['loc' => '/about',      'priority' => '0.8', 'changefreq' => 'monthly'],
    ['loc' => '/team',       'priority' => '0.7', 'changefreq' => 'monthly'],
    ['loc' => '/privacy',    'priority' => '0.3', 'changefreq' => 'yearly'],
    ['loc' => '/terms',      'priority' => '0.3', 'changefreq' => 'yearly'],
];

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

foreach ($pages as $page) {
    echo "  <url>\n";
    echo "    <loc>" . htmlspecialchars($baseUrl . $page['loc']) . "</loc>\n";
    echo "    <lastmod>{$today}</lastmod>\n";
    echo "    <changefreq>{$page['changefreq']}</changefreq>\n";
    echo "    <priority>{$page['priority']}</priority>\n";
    echo "  </url>\n";
}

echo '</urlset>';
