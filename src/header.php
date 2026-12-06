<?php
/**
 * Clean Editorial Dark Header with Advanced SEO & AEO Structured Data
 */
require_once __DIR__ . '/config.php';

$categories = getNewsCategories();
$activeCategory = $_GET['category'] ?? 'all';
if (!isset($categories[$activeCategory])) {
    $activeCategory = 'all';
}

// Category-specific SEO & AEO Descriptions
$seoDescriptions = [
    'all'      => 'DeshWire is an open, real-time news wire curating live verified Sri Lankan breaking news (Helakuru Esana, Ada Derana, The Island, LBO) and global reporting (BBC, Al Jazeera, NYT, ABC News, France 24, DW, MIT Tech Review, The Register).',
    'srilanka' => 'Real-time Sri Lankan breaking news, politics, and economics featuring bilingual reports from Helakuru Esana, Ada Derana (Sinhala & English), The Island LK, and Lanka Business Online.',
    'world'    => 'Live international news, geopolitics, and global affairs aggregated from BBC World, Al Jazeera, The New York Times, ABC News, France 24, DW News, and NPR.',
    'tech'     => 'Deep technology, AI development, systems engineering, and cybersecurity briefing from MIT Technology Review, The Register, Ars Technica, Hacker News, and Spaceflight News.',
];

$pageDesc = $seoDescriptions[$activeCategory] ?? $seoDescriptions['all'];
$pageTitleText = ($activeCategory === 'all')
    ? APP_NAME . ' | ' . APP_TAGLINE
    : APP_NAME . ' | ' . $categories[$activeCategory]['label'] . ' News Briefing';

// Canonical URL resolution
$scheme = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') || (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost:8080';
$siteUrl = $scheme . '://' . $host;
$canonicalUrl = $siteUrl . ($activeCategory !== 'all' ? '/?category=' . urlencode($activeCategory) : '/');

// Select a representative image for OG/Twitter tags
$ogImage = !empty($initialArticles[0]['image_url']) ? $initialArticles[0]['image_url'] : $siteUrl . '/logo.jfif';
?>
<!DOCTYPE html>
<html lang="en" prefix="og: https://ogp.me/ns#">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
    <title><?= htmlspecialchars($pageTitleText) ?></title>
    <meta name="description" content="<?= htmlspecialchars($pageDesc) ?>">
    <meta name="keywords" content="Sri Lanka news, Helakuru Esana, Ada Derana, live world news, BBC world, Al Jazeera, MIT Tech Review, The Register, tech briefing, breaking headlines">
    <meta name="news_keywords" content="Sri Lanka, Breaking News, World Politics, Artificial Intelligence, Technology, Geopolitics">
    <meta name="author" content="<?= htmlspecialchars(APP_NAME) ?>">
    <link rel="canonical" href="<?= htmlspecialchars($canonicalUrl) ?>">

    <!-- Search Engine & AI Crawler Directives (SEO + AEO) -->
    <meta name="robots" content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1">
    <meta name="googlebot" content="index, follow, max-snippet:-1, max-image-preview:large">
    <meta name="bingbot" content="index, follow, max-snippet:-1, max-image-preview:large">

    <!-- Open Graph / Facebook / LinkedIn / WhatsApp / Telegram -->
    <meta property="og:site_name" content="<?= htmlspecialchars(APP_NAME) ?>">
    <meta property="og:type" content="website">
    <meta property="og:title" content="<?= htmlspecialchars($pageTitleText) ?>">
    <meta property="og:description" content="<?= htmlspecialchars($pageDesc) ?>">
    <meta property="og:url" content="<?= htmlspecialchars($canonicalUrl) ?>">
    <meta property="og:image" content="<?= htmlspecialchars($ogImage) ?>">
    <meta property="og:locale" content="en_US">
    <meta property="og:locale:alternate" content="si_LK">

    <!-- Twitter / X Cards -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= htmlspecialchars($pageTitleText) ?>">
    <meta name="twitter:description" content="<?= htmlspecialchars($pageDesc) ?>">
    <meta name="twitter:image" content="<?= htmlspecialchars($ogImage) ?>">

    <!-- Preconnect & DNS-Prefetch for Fast Loading & Core Web Vitals -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="dns-prefetch" href="https://media.adaderanaenglish.lk">
    <link rel="dns-prefetch" href="https://media.adaderanasinhala.lk">
    <link rel="dns-prefetch" href="https://www.aljazeera.com">
    <link rel="dns-prefetch" href="https://static.dw.com">
    <link rel="dns-prefetch" href="https://wp.technologyreview.com">
    <link rel="dns-prefetch" href="https://image.theregister.com">

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Newsreader:opsz,wght@6..72,500;6..72,600&family=Noto+Sans+Sinhala:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <link rel="icon" type="image/jpeg" href="logo.jfif">
    <link rel="apple-touch-icon" href="logo.jfif">

    <!-- Schema.org JSON-LD Structured Data for Search & AI Answer Engines (AEO) -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@graph": [
            {
                "@type": "WebSite",
                "@id": "<?= $siteUrl ?>/#website",
                "url": "<?= $siteUrl ?>/",
                "name": "<?= htmlspecialchars(APP_NAME) ?>",
                "description": "<?= htmlspecialchars(APP_TAGLINE) ?>",
                "inLanguage": ["en", "si"],
                "publisher": {
                    "@type": "NewsMediaOrganization",
                    "name": "<?= htmlspecialchars(APP_NAME) ?>",
                    "url": "<?= $siteUrl ?>/"
                },
                "potentialAction": {
                    "@type": "SearchAction",
                    "target": {
                        "@type": "EntryPoint",
                        "urlTemplate": "<?= $siteUrl ?>/?q={search_term_string}"
                    },
                    "query-input": "required name=search_term_string"
                }
            },
            {
                "@type": "NewsMediaOrganization",
                "@id": "<?= $siteUrl ?>/#organization",
                "name": "<?= htmlspecialchars(APP_NAME) ?>",
                "url": "<?= $siteUrl ?>/",
                "sameAs": [
                    "https://www.adaderana.lk/",
                    "https://www.aljazeera.com/",
                    "https://www.bbc.com/news",
                    "https://www.technologyreview.com/"
                ]
            }
            <?php if (!empty($initialArticles)): ?>
            ,
            {
                "@type": "ItemList",
                "@id": "<?= htmlspecialchars($canonicalUrl) ?>#newslist",
                "name": "<?= htmlspecialchars($pageTitleText) ?>",
                "description": "<?= htmlspecialchars($pageDesc) ?>",
                "numberOfItems": <?= count($initialArticles) ?>,
                "itemListElement": [
                    <?php
                    $jsonItems = [];
                    foreach ($initialArticles as $idx => $art) {
                        $jsonItem = [
                            "@type"         => "ListItem",
                            "position"      => $idx + 1,
                            "item"          => [
                                "@type"         => "NewsArticle",
                                "headline"      => $art['title'],
                                "description"   => $art['summary'],
                                "url"           => $art['source_url'],
                                "datePublished" => !empty($art['timestamp']) ? date('c', $art['timestamp']) : date('c'),
                                "inLanguage"    => ($art['language'] ?? 'en') === 'si' ? 'si' : 'en',
                                "publisher"     => [
                                    "@type" => "Organization",
                                    "name"  => $art['source_name'],
                                ],
                            ]
                        ];
                        if (!empty($art['image_url'])) {
                            $jsonItem['item']['image'] = $art['image_url'];
                        }
                        $jsonItems[] = json_encode($jsonItem, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
                    }
                    echo implode(",\n                    ", $jsonItems);
                    ?>
                ]
            }
            <?php endif; ?>
        ]
    }
    </script>
</head>
<body>
    <!-- Top Slim Loading Bar -->
    <div class="top-progress-bar" id="top-progress-bar" aria-hidden="true"></div>

    <!-- Editorial Masthead -->
    <header class="site-header">
        <div class="container header-inner">
            <a href="./" class="brand" aria-label="<?= htmlspecialchars(APP_NAME) ?> Home">
                <img src="logo.jfif" alt="<?= htmlspecialchars(APP_NAME) ?>" class="brand-logo" width="150" height="40">
            </a>

            <nav class="category-nav" id="category-nav" aria-label="News Categories">
                <?php foreach ($categories as $catKey => $catInfo): ?>
                    <a href="?category=<?= htmlspecialchars($catKey) ?>"
                       class="cat-tab <?= $activeCategory === $catKey ? 'active' : '' ?>"
                       data-category="<?= htmlspecialchars($catKey) ?>">
                        <?= htmlspecialchars($catInfo['label']) ?>
                    </a>
                <?php endforeach; ?>
            </nav>

            <div class="header-actions">
                <span class="live-status" id="feed-status-pill" title="Feed sync status">
                    <span class="status-dot"></span>
                    <span id="feed-status-text">Live</span>
                </span>
                <button type="button" class="btn-icon-text" id="btn-refresh-feeds" title="Force refresh all active sources">
                    <svg class="icon-spin-target" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12a9 9 0 1 1-9-9c2.52 0 4.93 1 6.74 2.74L21 8"/><path d="M21 3v5h-5"/></svg>
                    <span>Refresh</span>
                </button>
            </div>
        </div>
    </header>

    <main class="container main-content">
