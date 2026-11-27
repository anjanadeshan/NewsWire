<?php
/**
 * Dynamic XML Sitemap for DeshWire
 * Hourly updates for Category Landing Pages & Fresh Indexing
 */

require_once __DIR__ . '/config.php';

header('Content-Type: application/xml; charset=utf-8');

$scheme = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') || (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost:8080';
$siteUrl = $scheme . '://' . $host;

$categories = getNewsCategories();
$currentDate = date('Y-m-d\TH:i:sP');

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"
        xmlns:news="http://www.google.com/schemas/sitemap-news/0.9">
    <!-- Homepage / Quick Briefing -->
    <url>
        <loc><?= htmlspecialchars($siteUrl) ?>/</loc>
        <lastmod><?= $currentDate ?></lastmod>
        <changefreq>hourly</changefreq>
        <priority>1.0</priority>
    </url>

<?php foreach ($categories as $catKey => $catMeta): ?>
    <?php if ($catKey === 'all') continue; ?>
    <url>
        <loc><?= htmlspecialchars($siteUrl) ?>/?category=<?= urlencode($catKey) ?></loc>
        <lastmod><?= $currentDate ?></lastmod>
        <changefreq>hourly</changefreq>
        <priority>0.9</priority>
    </url>
<?php endforeach; ?>
</urlset>
