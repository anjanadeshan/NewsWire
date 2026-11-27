<?php
/**
 * Clean Editorial News Card & Compact Row Component
 */

function renderNewsCardHTML($item) {
    $isSinhala = ($item['language'] ?? 'en') === 'si';
    $imgUrl = !empty($item['image_url']) ? htmlspecialchars($item['image_url']) : '';
    $sourceName = htmlspecialchars($item['source_name'] ?? 'Wire');
    $sourceKey = htmlspecialchars($item['source_key'] ?? '');
    $sourceColor = htmlspecialchars($item['source_color'] ?? '#3b82f6');
    $publishedAt = htmlspecialchars($item['published_at'] ?? 'Recent');
    $title = htmlspecialchars($item['title'] ?? 'News Story');
    $subtitleEn = !empty($item['subtitle_en']) ? htmlspecialchars($item['subtitle_en']) : '';
    $summary = htmlspecialchars($item['summary'] ?? '');
    $sourceUrl = htmlspecialchars($item['source_url'] ?? '#');
    $externalId = htmlspecialchars($item['external_id'] ?? uniqid('story_'));

    $titleClass = $isSinhala ? 'story-title sinhala-text' : 'story-title';
    $descClass = $isSinhala ? 'story-summary sinhala-text' : 'story-summary';
    $searchBlob = htmlspecialchars(mb_strtolower($item['title'] . ' ' . $item['subtitle_en'] . ' ' . $item['source_name'] . ' ' . $item['summary'], 'UTF-8'));

    ob_start();
    ?>
    <article class="story-card" id="card-<?= $externalId ?>" data-search="<?= $searchBlob ?>" data-source="<?= $sourceKey ?>" itemscope itemtype="https://schema.org/NewsArticle">
        <meta itemprop="inLanguage" content="<?= $isSinhala ? 'si' : 'en' ?>">
        
        <div class="story-media">
            <?php if (!empty($imgUrl)): ?>
                <img src="<?= $imgUrl ?>"
                     alt="<?= $title ?>"
                     class="story-img"
                     loading="lazy"
                     itemprop="image"
                     onerror="this.parentElement.classList.add('no-img'); this.remove();">
            <?php else: ?>
                <div class="story-placeholder" style="--src-color: <?= $sourceColor ?>;">
                    <span><?= htmlspecialchars(mb_substr($item['source_name'] ?? 'W', 0, 2, 'UTF-8')) ?></span>
                </div>
            <?php endif; ?>
        </div>

        <div class="story-body">
            <div class="story-meta">
                <span class="source-badge" itemprop="publisher" itemscope itemtype="https://schema.org/Organization">
                    <span class="source-dot" style="background-color: <?= $sourceColor ?>;"></span>
                    <span itemprop="name"><?= $sourceName ?></span>
                </span>
                <span class="meta-sep">&middot;</span>
                <time class="story-time" itemprop="datePublished" datetime="<?= !empty($item['timestamp']) ? date('c', $item['timestamp']) : date('c') ?>"><?= $publishedAt ?></time>
                <?php if ($isSinhala): ?>
                    <span class="lang-pill">සිංහල</span>
                <?php endif; ?>
            </div>

            <h2 class="<?= $titleClass ?>" itemprop="headline">
                <a href="<?= $sourceUrl ?>"
                   itemprop="url"
                   class="story-link modal-trigger"
                   data-title="<?= $title ?>"
                   data-subtitle="<?= $subtitleEn ?>"
                   data-summary="<?= $summary ?>"
                   data-image="<?= $imgUrl ?>"
                   data-source="<?= $sourceName ?>"
                   data-color="<?= $sourceColor ?>"
                   data-date="<?= $publishedAt ?>"
                   data-url="<?= $sourceUrl ?>"
                   data-sinhala="<?= $isSinhala ? '1' : '0' ?>">
                    <?= $title ?>
                </a>
            </h2>

            <?php if (!empty($subtitleEn)): ?>
                <p class="story-subtitle-en" itemprop="alternativeHeadline"><?= $subtitleEn ?></p>
            <?php endif; ?>

            <p class="<?= $descClass ?>" itemprop="description"><?= $summary ?></p>

            <div class="story-actions">
                <button type="button"
                        class="btn-read modal-trigger"
                        data-title="<?= $title ?>"
                        data-subtitle="<?= $subtitleEn ?>"
                        data-summary="<?= $summary ?>"
                        data-image="<?= $imgUrl ?>"
                        data-source="<?= $sourceName ?>"
                        data-color="<?= $sourceColor ?>"
                        data-date="<?= $publishedAt ?>"
                        data-url="<?= $sourceUrl ?>"
                        data-sinhala="<?= $isSinhala ? '1' : '0' ?>">
                    Read briefing
                </button>
                <a href="<?= $sourceUrl ?>" target="_blank" rel="noopener noreferrer" class="btn-external" title="Open original article">
                    Original &nearr;
                </a>
            </div>
        </div>
    </article>
    <?php
    return ob_get_clean();
}
