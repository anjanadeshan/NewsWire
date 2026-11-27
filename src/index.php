<?php
/**
 * WorldWire — Fast Sri Lanka & Global News Briefing
 * Instant skeleton shell + parallel curl_multi AJAX feed + Quick-Scan controls
 */

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/api_loader.php';
require_once __DIR__ . '/card_template.php';

$categories = getNewsCategories();
$allSources = getNewsSources();

// AJAX Feed Endpoint
if (isset($_GET['ajax_news'])) {
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
    header('Pragma: no-cache');
    header('Expires: 0');

    $category    = $_GET['category'] ?? 'all';
    $source      = $_GET['source'] ?? 'all';
    $page        = max(1, (int)($_GET['page'] ?? 1));
    $limit       = 18;
    $forceReload = isset($_GET['reload']) && $_GET['reload'] == '1';

    if (!isset($categories[$category])) {
        $category = 'all';
    }
    if ($source !== 'all' && !isset($allSources[$source])) {
        $source = 'all';
    }

    $result = getAggregatedNews($category, $source, $page, $limit, $forceReload);
    $html = '';
    foreach ($result['articles'] as $item) {
        $html .= renderNewsCardHTML($item);
    }

    echo json_encode([
        'success'        => true,
        'category'       => $category,
        'source'         => $source,
        'page'           => $page,
        'count'          => count($result['articles']),
        'total'          => $result['total'],
        'has_more'       => $result['has_more'],
        'sources_active' => $result['sources_active'],
        'sources_total'  => $result['sources_total'],
        'html'           => $html,
    ]);
    exit;
}

$activeCategory = $_GET['category'] ?? 'all';
if (!isset($categories[$activeCategory])) {
    $activeCategory = 'all';
}
$activeSource = $_GET['source'] ?? 'all';
if ($activeSource !== 'all' && !isset($allSources[$activeSource])) {
    $activeSource = 'all';
}

// Server-Side Pre-rendering for Instant First Paint, SEO & AEO Crawlers
$initialResult = getAggregatedNews($activeCategory, $activeSource, 1, 18, false);
$initialArticles = $initialResult['articles'] ?? [];
$initialTotal = $initialResult['total'] ?? 0;
$initialHasMore = $initialResult['has_more'] ?? false;
$initialActiveSources = $initialResult['sources_active'] ?? 0;
$initialTotalSources = $initialResult['sources_total'] ?? 0;

$pageTitle = APP_NAME . ' — ' . $categories[$activeCategory]['label'];
require_once __DIR__ . '/header.php';

// Prepare JSON metadata for client-side category/source switching
$clientCategories = $categories;
$clientSources = [];
foreach ($allSources as $key => $meta) {
    $clientSources[$key] = [
        'name'     => $meta['name'],
        'short'    => $meta['short'],
        'category' => $meta['category'],
        'color'    => $meta['color'],
        'lang'     => $meta['lang'],
    ];
}
?>

<!-- Briefing Header -->
<section class="briefing-header">
    <div class="briefing-title-wrap">
        <h1 class="briefing-title" id="briefing-title"><?= htmlspecialchars($categories[$activeCategory]['label']) ?></h1>
        <p class="briefing-desc" id="briefing-desc"><?= htmlspecialchars($categories[$activeCategory]['desc']) ?></p>
    </div>
    <div class="briefing-stats">
        <span class="stat-chip" id="stat-sources"><?= $initialActiveSources ?> / <?= $initialTotalSources ?> sources live</span>
        <span class="stat-chip" id="stat-stories"><?= (int)$initialTotal ?> stories</span>
    </div>
</section>

<!-- Source Sub-Filters & Quick-Scan Toolbar -->
<section class="controls-bar">
    <div class="source-pills" id="source-pills" aria-label="Filter by source">
        <!-- Populated dynamically by JS for the active category -->
    </div>

    <div class="toolbar-right">
        <div class="search-box">
            <svg class="search-icon" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
            <input type="search" id="quick-search" placeholder="Filter headlines or sources..." autocomplete="off">
        </div>

        <div class="view-toggle" role="group" aria-label="Layout view">
            <button type="button" class="view-btn active" id="view-cards-btn" data-view="cards" title="Card view">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
                <span>Cards</span>
            </button>
            <button type="button" class="view-btn" id="view-compact-btn" data-view="compact" title="Compact list view for quick scanning">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/></svg>
                <span>Compact</span>
            </button>
        </div>
    </div>
</section>

<!-- News Feed Container (Server-Side Rendered for immediate crawlability & zero layout shift) -->
<section class="news-feed view-cards" id="news-feed" aria-live="polite">
    <?php if (!empty($initialArticles)): ?>
        <?php foreach ($initialArticles as $item): ?>
            <?= renderNewsCardHTML($item) ?>
        <?php endforeach; ?>
    <?php else: ?>
        <?php for ($i = 0; $i < 9; $i++): ?>
            <div class="skeleton-card" aria-hidden="true">
                <div class="skeleton-media shimmer"></div>
                <div class="skeleton-body">
                    <div class="skeleton-line short shimmer"></div>
                    <div class="skeleton-line title shimmer"></div>
                    <div class="skeleton-line title-2 shimmer"></div>
                    <div class="skeleton-line text shimmer"></div>
                </div>
            </div>
        <?php endfor; ?>
    <?php endif; ?>
</section>

<!-- Empty Search / Error State -->
<div class="empty-state" id="empty-state" style="display:none;">
    <p class="empty-title" id="empty-title">No matching stories</p>
    <p class="empty-desc" id="empty-desc">Try clearing your search filter or refreshing the feed.</p>
    <button type="button" class="btn-secondary" id="btn-reset-filters">Reset filters</button>
</div>

<!-- Pagination -->
<div class="pagination-bar" id="pagination-bar" style="<?= empty($initialArticles) ? 'display:none;' : 'display:flex;' ?>">
    <button type="button" class="btn-load-more" id="btn-load-more" style="<?= $initialHasMore ? 'display:inline-flex;' : 'display:none;' ?>">
        Load more stories
    </button>
    <span class="pagination-meta" id="pagination-meta">Showing <?= count($initialArticles) ?> of <?= (int)$initialTotal ?> stories</span>
</div>

<script>
(function () {
    var CATEGORIES = <?= json_encode($clientCategories, JSON_UNESCAPED_UNICODE) ?>;
    var SOURCES = <?= json_encode($clientSources, JSON_UNESCAPED_UNICODE) ?>;

    var state = {
        category: <?= json_encode($activeCategory) ?>,
        source: <?= json_encode($activeSource) ?>,
        page: 1,
        loading: false,
        hasMore: <?= json_encode($initialHasMore) ?>,
        displayedCount: <?= count($initialArticles) ?>,
        totalCount: <?= (int)$initialTotal ?>,
        view: localStorage.getItem('worldwire_view') || 'cards'
    };

    var feedEl = document.getElementById('news-feed');
    var progressEl = document.getElementById('top-progress-bar');
    var statusPill = document.getElementById('feed-status-pill');
    var statusText = document.getElementById('feed-status-text');
    var refreshBtn = document.getElementById('btn-refresh-feeds');
    var titleEl = document.getElementById('briefing-title');
    var descEl = document.getElementById('briefing-desc');
    var statSources = document.getElementById('stat-sources');
    var statStories = document.getElementById('stat-stories');
    var sourcePillsEl = document.getElementById('source-pills');
    var searchInput = document.getElementById('quick-search');
    var viewCardsBtn = document.getElementById('view-cards-btn');
    var viewCompactBtn = document.getElementById('view-compact-btn');
    var emptyState = document.getElementById('empty-state');
    var paginationBar = document.getElementById('pagination-bar');
    var loadMoreBtn = document.getElementById('btn-load-more');
    var paginationMeta = document.getElementById('pagination-meta');
    var resetBtn = document.getElementById('btn-reset-filters');

    function setViewMode(mode) {
        state.view = mode === 'compact' ? 'compact' : 'cards';
        localStorage.setItem('worldwire_view', state.view);
        feedEl.className = 'news-feed view-' + state.view;
        viewCardsBtn.classList.toggle('active', state.view === 'cards');
        viewCompactBtn.classList.toggle('active', state.view === 'compact');
    }

    function setLoadingUI(isLoading, message) {
        state.loading = isLoading;
        progressEl.classList.toggle('active', isLoading);
        statusPill.classList.toggle('syncing', isLoading);
        refreshBtn.classList.toggle('spinning', isLoading);
        refreshBtn.disabled = isLoading;
        statusText.textContent = message || (isLoading ? 'Syncing…' : 'Live');
    }

    function renderSkeletons(count) {
        var html = '';
        for (var i = 0; i < count; i++) {
            html += '<div class="skeleton-card" aria-hidden="true">' +
                '<div class="skeleton-media shimmer"></div>' +
                '<div class="skeleton-body">' +
                '<div class="skeleton-line short shimmer"></div>' +
                '<div class="skeleton-line title shimmer"></div>' +
                '<div class="skeleton-line title-2 shimmer"></div>' +
                '<div class="skeleton-line text shimmer"></div>' +
                '</div></div>';
        }
        return html;
    }

    function renderSourcePills() {
        var html = '<button type="button" class="source-pill ' + (state.source === 'all' ? 'active' : '') + '" data-source="all">All Sources</button>';
        Object.keys(SOURCES).forEach(function (key) {
            var s = SOURCES[key];
            if (state.category === 'all' || s.category === state.category) {
                var activeClass = state.source === key ? 'active' : '';
                html += '<button type="button" class="source-pill ' + activeClass + '" data-source="' + key + '">' +
                    '<span class="source-dot" style="background-color:' + s.color + ';"></span>' +
                    s.short +
                    '</button>';
            }
        });
        sourcePillsEl.innerHTML = html;
    }

    function updateHeaderAndCategoryTabs() {
        var cat = CATEGORIES[state.category] || CATEGORIES.all;
        titleEl.textContent = cat.label;
        descEl.textContent = cat.desc;
        document.title = 'DeshWire — ' + cat.label;

        document.querySelectorAll('#category-nav .cat-tab').forEach(function (tab) {
            tab.classList.toggle('active', tab.getAttribute('data-category') === state.category);
        });
    }

    function applySearchFilter() {
        var q = (searchInput.value || '').trim().toLowerCase();
        var cards = feedEl.querySelectorAll('.story-card');
        var visible = 0;
        cards.forEach(function (card) {
            var blob = card.getAttribute('data-search') || '';
            var match = q === '' || blob.indexOf(q) !== -1;
            card.style.display = match ? '' : 'none';
            if (match) visible++;
        });

        if (cards.length > 0 && visible === 0) {
            emptyState.style.display = 'block';
            document.getElementById('empty-title').textContent = 'No stories match "' + searchInput.value + '"';
            document.getElementById('empty-desc').textContent = 'Try another keyword or clear the search filter.';
        } else if (cards.length > 0) {
            emptyState.style.display = 'none';
        }
    }

    function fetchFeed(opts) {
        opts = opts || {};
        var append = !!opts.append;
        var reload = !!opts.reload;

        if (state.loading) return;

        if (!append) {
            state.page = 1;
            state.displayedCount = 0;
            feedEl.innerHTML = renderSkeletons(9);
            emptyState.style.display = 'none';
            paginationBar.style.display = 'none';
            statSources.textContent = 'Fetching feeds…';
        } else {
            loadMoreBtn.disabled = true;
            loadMoreBtn.textContent = 'Loading more…';
        }

        var msg = reload ? 'Refreshing wires…' : 'Syncing feeds…';
        setLoadingUI(true, msg);

        var url = '?ajax_news=1&category=' + encodeURIComponent(state.category) +
                  '&source=' + encodeURIComponent(state.source) +
                  '&page=' + state.page +
                  (reload ? '&reload=1' : '') +
                  '&_t=' + Date.now();

        fetch(url, { cache: 'no-store' })
            .then(function (res) { return res.json(); })
            .then(function (data) {
                if (!data || !data.success) throw new Error('Invalid response');

                if (!append) {
                    feedEl.innerHTML = data.html || '';
                } else {
                    var temp = document.createElement('div');
                    temp.innerHTML = data.html || '';
                    while (temp.firstChild) {
                        feedEl.appendChild(temp.firstChild);
                    }
                }

                state.displayedCount += data.count;
                state.totalCount = data.total;
                state.hasMore = !!data.has_more;

                statSources.textContent = data.sources_active + ' / ' + data.sources_total + ' sources live';
                statStories.textContent = data.total + ' stories';

                if (state.displayedCount === 0) {
                    emptyState.style.display = 'block';
                    document.getElementById('empty-title').textContent = 'No stories available right now';
                    document.getElementById('empty-desc').textContent = 'The selected feed may be temporarily unreachable. Try refreshing.';
                    paginationBar.style.display = 'none';
                } else {
                    emptyState.style.display = 'none';
                    paginationBar.style.display = 'flex';
                    paginationMeta.textContent = 'Showing ' + state.displayedCount + ' of ' + state.totalCount + ' stories';
                    loadMoreBtn.style.display = state.hasMore ? 'inline-flex' : 'none';
                    loadMoreBtn.disabled = false;
                    loadMoreBtn.textContent = 'Load more stories';
                }

                applySearchFilter();
                setLoadingUI(false, 'Live');
            })
            .catch(function (err) {
                console.error('Feed error:', err);
                if (!append) {
                    feedEl.innerHTML = '';
                    emptyState.style.display = 'block';
                    document.getElementById('empty-title').textContent = 'Could not load news feeds';
                    document.getElementById('empty-desc').textContent = 'Check your network connection and click Refresh.';
                } else {
                    loadMoreBtn.disabled = false;
                    loadMoreBtn.textContent = 'Retry loading more';
                }
                statSources.textContent = 'Sync error';
                setLoadingUI(false, 'Offline');
            });
    }

    function pushUrlState() {
        var params = new URLSearchParams();
        if (state.category !== 'all') params.set('category', state.category);
        if (state.source !== 'all') params.set('source', state.source);
        var qs = params.toString();
        var cleanPath = window.location.pathname.replace(/\/index\.php$/i, '/') || './';
        var nextUrl = cleanPath + (qs ? '?' + qs : '');
        if (window.history && window.history.pushState) {
            window.history.pushState({ category: state.category, source: state.source }, '', nextUrl);
        }
    }

    // Category Tabs
    document.querySelectorAll('#category-nav .cat-tab').forEach(function (tab) {
        tab.addEventListener('click', function (e) {
            e.preventDefault();
            var nextCat = tab.getAttribute('data-category') || 'all';
            if (nextCat === state.category && state.source === 'all') return;
            state.category = nextCat;
            state.source = 'all';
            searchInput.value = '';
            updateHeaderAndCategoryTabs();
            renderSourcePills();
            pushUrlState();
            fetchFeed({ append: false });
        });
    });

    // Source Filter Pills
    sourcePillsEl.addEventListener('click', function (e) {
        var pill = e.target.closest('.source-pill');
        if (!pill) return;
        var nextSrc = pill.getAttribute('data-source') || 'all';
        if (nextSrc === state.source) return;
        state.source = nextSrc;
        renderSourcePills();
        pushUrlState();
        fetchFeed({ append: false });
    });

    // Refresh Button
    refreshBtn.addEventListener('click', function () {
        fetchFeed({ append: false, reload: true });
    });

    // Load More
    loadMoreBtn.addEventListener('click', function () {
        if (state.loading || !state.hasMore) return;
        state.page += 1;
        fetchFeed({ append: true });
    });

    // View Toggle
    viewCardsBtn.addEventListener('click', function () { setViewMode('cards'); });
    viewCompactBtn.addEventListener('click', function () { setViewMode('compact'); });

    // Instant Search
    searchInput.addEventListener('input', applySearchFilter);

    // Reset Filters
    resetBtn.addEventListener('click', function () {
        searchInput.value = '';
        state.source = 'all';
        renderSourcePills();
        pushUrlState();
        fetchFeed({ append: false });
    });

    // Browser Back/Forward
    window.addEventListener('popstate', function (e) {
        var params = new URLSearchParams(window.location.search);
        state.category = params.get('category') || 'all';
        state.source = params.get('source') || 'all';
        updateHeaderAndCategoryTabs();
        renderSourcePills();
        fetchFeed({ append: false });
    });

    // Initial Boot
    setViewMode(state.view);
    updateHeaderAndCategoryTabs();
    renderSourcePills();
    if (state.displayedCount === 0) {
        fetchFeed({ append: false });
    } else {
        applySearchFilter();
    }
})();
</script>

<?php require_once __DIR__ . '/footer.php'; ?>
