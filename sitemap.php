<?php
header('Content-Type: application/xml; charset=UTF-8');
$base = 'https://allautomation.in';

$pages = [
    ['file' => 'index.php',      'loc' => '/',               'priority' => '1.0', 'changefreq' => 'weekly'],
    ['file' => 'services.php',   'loc' => '/services.php',   'priority' => '0.9', 'changefreq' => 'monthly'],
    ['file' => 'about.php',      'loc' => '/about.php',      'priority' => '0.8', 'changefreq' => 'monthly'],
    ['file' => 'ai-calling.php', 'loc' => '/ai-calling.php', 'priority' => '0.9', 'changefreq' => 'monthly'],
    ['file' => 'domains.php',    'loc' => '/domains.php',    'priority' => '0.8', 'changefreq' => 'weekly'],
    ['file' => 'roi.php',        'loc' => '/roi.php',        'priority' => '0.8', 'changefreq' => 'monthly'],
    ['file' => 'playground.php', 'loc' => '/playground.php', 'priority' => '0.7', 'changefreq' => 'monthly'],
    ['file' => 'team.php',       'loc' => '/team.php',       'priority' => '0.7', 'changefreq' => 'monthly'],
    ['file' => 'privacy.php',    'loc' => '/privacy.php',    'priority' => '0.3', 'changefreq' => 'yearly'],
    ['file' => 'terms.php',      'loc' => '/terms.php',      'priority' => '0.3', 'changefreq' => 'yearly'],
];

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
foreach ($pages as $p) {
    if (!is_file(__DIR__ . '/' . $p['file'])) continue;
    $lastmod = date('Y-m-d', filemtime(__DIR__ . '/' . $p['file']));
    echo "  <url>\n";
    echo "    <loc>" . htmlspecialchars($base . $p['loc'], ENT_XML1) . "</loc>\n";
    echo "    <lastmod>{$lastmod}</lastmod>\n";
    echo "    <changefreq>{$p['changefreq']}</changefreq>\n";
    echo "    <priority>{$p['priority']}</priority>\n";
    echo "  </url>\n";
}
echo '</urlset>';
