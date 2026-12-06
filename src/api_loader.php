<?php
/**
 * Parallel Multi-Source News Aggregator
 * Uses PHP curl_multi for simultaneous RSS/Atom/RDF & JSON fetching with 5-minute file cache.
 * Compatible with PHP 7.2+ & UTF-8 / Sinhala Unicode.
 */

require_once __DIR__ . '/config.php';

/**
 * Fetch multiple sources in parallel using curl_multi, respecting per-source file cache.
 * Returns associative array: [ sourceKey => rawResponseString ]
 */
function fetchSourcesParallel(array $sourceKeys, $forceReload = false) {
    $allSources = getNewsSources();
    $cacheDir = __DIR__ . '/cache';
    if (!is_dir($cacheDir)) {
        @mkdir($cacheDir, 0777, true);
    }

    $results = [];
    $toFetch = [];

    foreach ($sourceKeys as $key) {
        if (!isset($allSources[$key])) continue;
        $cacheFile = $cacheDir . '/src_' . preg_replace('/[^a-zA-Z0-9_-]/', '_', $key) . '.cache';

        if (!$forceReload && file_exists($cacheFile) && (time() - filemtime($cacheFile) < CACHE_TTL_SECONDS)) {
            $cached = @file_get_contents($cacheFile);
            if ($cached !== false && strlen($cached) > 50) {
                $results[$key] = $cached;
                continue;
            }
        }
        $toFetch[$key] = [
            'url'       => $allSources[$key]['url'],
            'cacheFile' => $cacheFile,
        ];
    }

    if (empty($toFetch)) {
        return $results;
    }

    // Parallel fetch with curl_multi
    $mh = curl_multi_init();
    $handles = [];

    foreach ($toFetch as $key => $info) {
        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL            => $info['url'],
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_MAXREDIRS      => 4,
            CURLOPT_TIMEOUT        => 6,
            CURLOPT_CONNECTTIMEOUT => 3,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_ENCODING       => '',
            CURLOPT_USERAGENT      => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36',
            CURLOPT_HTTPHEADER     => [
                'Accept: application/rss+xml, application/atom+xml, application/xml, application/json, text/xml, */*',
                'Accept-Language: en-US,en;q=0.9,si;q=0.8',
            ],
        ]);
        curl_multi_add_handle($mh, $ch);
        $handles[$key] = $ch;
    }

    $running = null;
    do {
        $status = curl_multi_exec($mh, $running);
        if ($running) {
            curl_multi_select($mh, 0.2);
        }
    } while ($running > 0 && $status === CURLM_OK);

    foreach ($handles as $key => $ch) {
        $content = curl_multi_getcontent($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $err = curl_error($ch);
        curl_multi_remove_handle($mh, $ch);
        curl_close($ch);

        $isValid = !empty($content) && empty($err) && $httpCode >= 200 && $httpCode < 300;
        // Guard against Esana rate-limit JSON
        if ($isValid && $key === 'esana') {
            $tmp = json_decode($content, true);
            if (isset($tmp['Status']['code']) && (int)$tmp['Status']['code'] === 429) {
                $isValid = false;
            }
        }

        if ($isValid) {
            @file_put_contents($toFetch[$key]['cacheFile'], $content);
            $results[$key] = $content;
        } elseif (file_exists($toFetch[$key]['cacheFile'])) {
            $stale = @file_get_contents($toFetch[$key]['cacheFile']);
            if ($stale !== false && strlen($stale) > 50) {
                $results[$key] = $stale;
            }
        }
    }

    curl_multi_close($mh);
    return $results;
}

/**
 * Clean HTML entities and tags into readable plain text
 */
function cleanSummaryText($html, $maxLen = 280) {
    $text = html_entity_decode((string)$html, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $text = strip_tags($text);
    $text = preg_replace('/\s+/u', ' ', $text);
    $text = trim($text);
    if ($maxLen > 0 && mb_strlen($text, 'UTF-8') > $maxLen) {
        $text = mb_substr($text, 0, $maxLen, 'UTF-8') . '…';
    }
    return $text;
}

/**
 * Format Unix timestamp into concise relative or readable string
 */
function formatNewsTimestamp($ts) {
    if (!$ts || $ts <= 0) {
        return 'Recent';
    }
    $diff = time() - $ts;
    if ($diff < 60) {
        return 'Just now';
    } elseif ($diff < 3600) {
        return floor($diff / 60) . 'm ago';
    } elseif ($diff < 86400) {
        return floor($diff / 3600) . 'h ago';
    }
    return date('M j, H:i', $ts);
}

/**
 * Extract best image URL from an RSS/Atom/RDF item
 */
function extractFeedItemImage($entry, $rawHtml = '') {
    $namespaces = $entry->getNamespaces(true);

    // 1. media:content or media:thumbnail
    if (isset($namespaces['media'])) {
        $media = $entry->children($namespaces['media']);
        if (isset($media->thumbnail)) {
            $bestUrl = '';
            $bestWidth = -1;
            foreach ($media->thumbnail as $mt) {
                $attrs = $mt->attributes();
                if (!empty($attrs['url'])) {
                    $w = isset($attrs['width']) ? (int)$attrs['width'] : 0;
                    if ($w >= $bestWidth) {
                        $bestWidth = $w;
                        $bestUrl = (string)$attrs['url'];
                    }
                }
            }
            if ($bestUrl !== '') return $bestUrl;
        }
        if (isset($media->content)) {
            foreach ($media->content as $mc) {
                $attrs = $mc->attributes();
                if (!empty($attrs['url'])) return (string)$attrs['url'];
            }
        }
        if (isset($media->group->content)) {
            $attrs = $media->group->content->attributes();
            if (!empty($attrs['url'])) return (string)$attrs['url'];
        }
    }

    // 2. enclosure
    if (isset($entry->enclosure)) {
        $attrs = $entry->enclosure->attributes();
        $type = (string)($attrs['type'] ?? '');
        if (!empty($attrs['url']) && (strpos($type, 'image') !== false || preg_match('/\.(jpe?g|png|webp|gif)(\?|$)/i', (string)$attrs['url']))) {
            return (string)$attrs['url'];
        }
    }

    // 3. First <img> inside description or content:encoded
    if (!empty($rawHtml) && preg_match('/<img[^>]+src=["\']([^"\']+)["\']/i', $rawHtml, $m)) {
        $src = html_entity_decode($m[1], ENT_QUOTES, 'UTF-8');
        if (strpos($src, 'http') === 0 && strpos($src, 'pixel') === false && strpos($src, '1x1') === false) {
            return $src;
        }
    }

    return '';
}

/**
 * Parse RSS 2.0, Atom, or RDF XML feed into normalized article arrays
 */
function parseRssOrAtomFeed($xmlString, $sourceKey, array $meta, $maxItems = 18) {
    if (empty($xmlString)) return [];

    libxml_use_internal_errors(true);
    $xml = @simplexml_load_string($xmlString, 'SimpleXMLElement', LIBXML_NOCDATA);
    libxml_clear_errors();
    if (!$xml) return [];

    $entries = [];
    $isAtom = false;

    if (isset($xml->channel->item)) {
        // RSS 2.0
        $entries = $xml->channel->item;
    } elseif (isset($xml->item)) {
        // RDF (e.g. DW World)
        $entries = $xml->item;
    } elseif (isset($xml->entry)) {
        // Atom (e.g. The Register)
        $entries = $xml->entry;
        $isAtom = true;
    }

    $items = [];
    $count = 0;

    foreach ($entries as $entry) {
        if ($count >= $maxItems) break;

        $namespaces = $entry->getNamespaces(true);
        $title = cleanSummaryText((string)$entry->title, 220);
        if (empty($title)) continue;

        // Link extraction
        $link = '';
        if ($isAtom) {
            foreach ($entry->link as $l) {
                $attrs = $l->attributes();
                if ((string)($attrs['rel'] ?? 'alternate') === 'alternate' && !empty($attrs['href'])) {
                    $link = (string)$attrs['href'];
                    break;
                }
            }
            if (empty($link) && isset($entry->link['href'])) {
                $link = (string)$entry->link['href'];
            }
        } else {
            $link = trim((string)$entry->link);
        }

        // Content / Description extraction
        $rawContent = '';
        if ($isAtom) {
            $rawContent = (string)($entry->content ?? $entry->summary ?? '');
        } else {
            $rawContent = (string)($entry->description ?? '');
            if (isset($namespaces['content'])) {
                $contentNs = $entry->children($namespaces['content']);
                if (!empty($contentNs->encoded)) {
                    $encoded = (string)$contentNs->encoded;
                    if (strlen($encoded) > strlen($rawContent)) {
                        $rawContent = $encoded;
                    }
                }
            }
        }

        $summary = cleanSummaryText($rawContent, 300);
        if (empty($summary)) {
            $summary = $title;
        }

        // Date extraction
        $dateStr = '';
        if ($isAtom) {
            $dateStr = (string)($entry->published ?? $entry->updated ?? '');
        } else {
            $dateStr = (string)($entry->pubDate ?? '');
            if (empty($dateStr) && isset($namespaces['dc'])) {
                $dc = $entry->children($namespaces['dc']);
                $dateStr = (string)($dc->date ?? '');
            }
        }
        $ts = !empty($dateStr) ? @strtotime($dateStr) : 0;
        if (!$ts || $ts > time() + 300) {
            $ts = min(time(), $ts ?: (time() - ($count * 60)));
        }

        $imgUrl = extractFeedItemImage($entry, $rawContent);

        $items[] = [
            'external_id'  => $sourceKey . '_' . substr(md5($link ?: $title), 0, 10),
            'title'        => $title,
            'subtitle_en'  => '',
            'summary'      => $summary,
            'source_url'   => $link ?: '#',
            'image_url'    => $imgUrl,
            'source_name'  => $meta['name'],
            'source_key'   => $sourceKey,
            'source_color' => $meta['color'],
            'category'     => $meta['category'],
            'language'     => $meta['lang'],
            'timestamp'    => $ts,
            'published_at' => formatNewsTimestamp($ts),
        ];
        $count++;
    }

    return $items;
}

/**
 * Parse Helakuru Esana JSON (with seed fallback)
 */
function parseEsanaFeed($rawJson, array $meta, $maxItems = 20) {
    $posts = [];
    if (!empty($rawJson)) {
        $json = json_decode($rawJson, true);
        $posts = $json['data'] ?? ($json['Posts'] ?? []);
    }

    if (empty($posts) || !is_array($posts)) {
        $seedFile = __DIR__ . '/cache_esana_seed.json';
        if (file_exists($seedFile)) {
            $seedJson = json_decode(@file_get_contents($seedFile), true);
            if (!empty($seedJson['data']) && is_array($seedJson['data'])) {
                $posts = $seedJson['data'];
            }
        }
    }

    $items = [];
    $count = 0;
    foreach ($posts as $post) {
        if ($count >= $maxItems) break;

        $summary = '';
        $contentBlocks = !empty($post['contentSi']) && is_array($post['contentSi'])
            ? $post['contentSi']
            : (!empty($post['content']) && is_array($post['content']) ? $post['content'] : []);

        if (!empty($contentBlocks)) {
            $paragraphs = [];
            foreach ($contentBlocks as $block) {
                if (!empty($block['data'])) {
                    $paragraphs[] = trim($block['data']);
                }
            }
            $summary = implode(' ', array_slice($paragraphs, 0, 2));
        }

        if (empty($summary) && !empty($post['titleEn'])) {
            $summary = $post['titleEn'];
        }

        $title = !empty($post['titleSi']) ? $post['titleSi'] : ($post['title'] ?? ($post['titleEn'] ?? 'හෙළකුරු එසැණ පුවත'));
        
        // Helakuru published string is in Sri Lanka local time (YYYY-MM-DD HH:MM:SS)
        $pubString = !empty($post['published']) ? trim($post['published']) : '';
        $ts = 0;
        if (!empty($pubString)) {
            // Append +05:30 if no timezone is present
            if (!preg_match('/[Zz]|[\+\-]\d{2}:?\d{2}$/', $pubString)) {
                $pubString .= ' +05:30';
            }
            $ts = @strtotime($pubString);
        }
        if (!$ts || $ts > time() + 300) {
            $ts = min(time(), $ts ?: (time() - ($count * 120)));
        }

        $items[] = [
            'external_id'  => 'esana_' . ($post['id'] ?? substr(md5($title), 0, 8)),
            'title'        => $title,
            'subtitle_en'  => $post['titleEn'] ?? '',
            'summary'      => $summary ?: 'වැඩිදුර තොරතුරු සඳහා ප්‍රවෘත්තිය කියවන්න.',
            'source_url'   => $post['share_url'] ?? ($post['link'] ?? 'https://www.helakuru.lk/esana'),
            'image_url'    => $post['cover'] ?? ($post['thumb'] ?? ''),
            'source_name'  => $meta['name'],
            'source_key'   => 'esana',
            'source_color' => $meta['color'],
            'category'     => $meta['category'],
            'language'     => 'si',
            'timestamp'    => $ts ?: time(),
            'published_at' => formatNewsTimestamp($ts),
        ];
        $count++;
    }

    return $items;
}

/**
 * Parse Hacker News Algolia JSON
 */
function parseHackerNewsFeed($rawJson, array $meta, $maxItems = 18) {
    $json = !empty($rawJson) ? json_decode($rawJson, true) : null;
    if (empty($json['hits']) || !is_array($json['hits'])) return [];

    $items = [];
    foreach (array_slice($json['hits'], 0, $maxItems) as $hit) {
        if (empty($hit['title'])) continue;
        $ts = !empty($hit['created_at']) ? @strtotime($hit['created_at']) : time();
        $items[] = [
            'external_id'  => 'hn_' . ($hit['objectID'] ?? uniqid()),
            'title'        => $hit['title'],
            'subtitle_en'  => '',
            'summary'      => sprintf('%d points • %d comments • by @%s', $hit['points'] ?? 0, $hit['num_comments'] ?? 0, $hit['author'] ?? 'anon'),
            'source_url'   => !empty($hit['url']) ? $hit['url'] : 'https://news.ycombinator.com/item?id=' . ($hit['objectID'] ?? ''),
            'image_url'    => '',
            'source_name'  => $meta['name'],
            'source_key'   => 'hackernews',
            'source_color' => $meta['color'],
            'category'     => $meta['category'],
            'language'     => 'en',
            'timestamp'    => $ts ?: time(),
            'published_at' => formatNewsTimestamp($ts),
        ];
    }
    return $items;
}

/**
 * Parse Dev.to JSON
 */
function parseDevToFeed($rawJson, array $meta, $maxItems = 18) {
    $json = !empty($rawJson) ? json_decode($rawJson, true) : null;
    if (empty($json) || !is_array($json)) return [];

    $items = [];
    foreach (array_slice($json, 0, $maxItems) as $article) {
        if (empty($article['title'])) continue;
        $ts = !empty($article['published_at']) ? @strtotime($article['published_at']) : time();
        $items[] = [
            'external_id'  => 'devto_' . ($article['id'] ?? uniqid()),
            'title'        => $article['title'],
            'subtitle_en'  => '',
            'summary'      => $article['description'] ?? 'Developer article on Dev.to.',
            'source_url'   => $article['url'] ?? '#',
            'image_url'    => $article['cover_image'] ?? ($article['social_image'] ?? ''),
            'source_name'  => $meta['name'],
            'source_key'   => 'devto',
            'source_color' => $meta['color'],
            'category'     => $meta['category'],
            'language'     => 'en',
            'timestamp'    => $ts ?: time(),
            'published_at' => formatNewsTimestamp($ts),
        ];
    }
    return $items;
}

/**
 * Parse Spaceflight News JSON
 */
function parseSpaceflightFeed($rawJson, array $meta, $maxItems = 18) {
    $json = !empty($rawJson) ? json_decode($rawJson, true) : null;
    if (empty($json['results']) || !is_array($json['results'])) return [];

    $items = [];
    foreach (array_slice($json['results'], 0, $maxItems) as $item) {
        if (empty($item['title'])) continue;
        $ts = !empty($item['published_at']) ? @strtotime($item['published_at']) : time();
        $items[] = [
            'external_id'  => 'space_' . ($item['id'] ?? uniqid()),
            'title'        => $item['title'],
            'subtitle_en'  => '',
            'summary'      => cleanSummaryText($item['summary'] ?? '', 280),
            'source_url'   => $item['url'] ?? '#',
            'image_url'    => $item['image_url'] ?? '',
            'source_name'  => $item['news_site'] ?? $meta['name'],
            'source_key'   => 'spaceflight',
            'source_color' => $meta['color'],
            'category'     => $meta['category'],
            'language'     => 'en',
            'timestamp'    => $ts ?: time(),
            'published_at' => formatNewsTimestamp($ts),
        ];
    }
    return $items;
}

/**
 * Enrich articles whose RSS feeds lack images or full body (such as Ada Derana and Al Jazeera)
 * by fetching og:image/twitter:image and article paragraphs in parallel via curl_multi.
 */
function enrichMissingArticleMedia(array &$items, $sourcePrefix, $maxFetch = 12, $forceReload = false) {
    if (empty($items)) return;

    $cacheDir = __DIR__ . '/cache';
    if (!is_dir($cacheDir)) {
        @mkdir($cacheDir, 0777, true);
    }

    $toFetch = [];
    foreach ($items as $idx => &$item) {
        if (!empty($item['image_url'])) continue;

        $url = $item['source_url'] ?? '';
        if (empty($url) || $url === '#') continue;

        $metaFile = $cacheDir . '/media_' . preg_replace('/[^a-zA-Z0-9_-]/', '_', $sourcePrefix) . '_' . md5($url) . '.json';
        if (!$forceReload && file_exists($metaFile) && (time() - filemtime($metaFile) < 7200)) {
            $cached = json_decode(@file_get_contents($metaFile), true);
            if (is_array($cached)) {
                if (!empty($cached['image'])) $item['image_url'] = $cached['image'];
                if (!empty($cached['summary']) && (empty($item['summary']) || mb_strlen($item['summary']) < 80)) {
                    $item['summary'] = $cached['summary'];
                }
                continue;
            }
        }

        if (count($toFetch) < $maxFetch) {
            $toFetch[$idx] = [
                'url'      => $url,
                'metaFile' => $metaFile,
            ];
        }
    }
    unset($item);

    if (empty($toFetch)) return;

    $mh = curl_multi_init();
    $handles = [];
    foreach ($toFetch as $idx => $info) {
        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL            => $info['url'],
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_MAXREDIRS      => 3,
            CURLOPT_TIMEOUT        => 4,
            CURLOPT_CONNECTTIMEOUT => 2,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_ENCODING       => '',
            CURLOPT_USERAGENT      => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36',
        ]);
        curl_multi_add_handle($mh, $ch);
        $handles[$idx] = $ch;
    }

    $running = null;
    do {
        $status = curl_multi_exec($mh, $running);
        if ($running) {
            curl_multi_select($mh, 0.2);
        }
    } while ($running > 0 && $status === CURLM_OK);

    foreach ($handles as $idx => $ch) {
        $html = curl_multi_getcontent($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_multi_remove_handle($mh, $ch);
        curl_close($ch);

        if (empty($html) || $httpCode < 200 || $httpCode >= 300) continue;

        $image = '';
        if (preg_match('/<meta[^>]+property=["\']og:image["\'][^>]+content=["\']([^"\']+)["\']/i', $html, $m) ||
            preg_match('/<meta[^>]+content=["\']([^"\']+)["\'][^>]+property=["\']og:image["\']/i', $html, $m) ||
            preg_match('/<meta[^>]+name=["\']twitter:image["\'][^>]+content=["\']([^"\']+)["\']/i', $html, $m)) {
            $image = html_entity_decode(trim($m[1]), ENT_QUOTES, 'UTF-8');
        }

        // Extract paragraphs if for Ada Derana or if existing summary is too short
        $summary = '';
        if (strpos($sourcePrefix, 'adaderana') !== false) {
            $paragraphs = [];
            if (preg_match_all('/<p\b[^>]*>(.*?)<\/p>/is', $html, $pm)) {
                foreach ($pm[1] as $rawP) {
                    $cleanP = cleanSummaryText($rawP, 0);
                    if (mb_strlen($cleanP, 'UTF-8') >= 55 &&
                        stripos($cleanP, 'cookie') === false &&
                        stripos($cleanP, 'copyright') === false &&
                        stripos($cleanP, 'Ada Derana') === false) {
                        $paragraphs[] = $cleanP;
                        if (count($paragraphs) >= 3) break;
                    }
                }
            }
            $summary = !empty($paragraphs) ? implode("\n", $paragraphs) : '';
        }

        if (!empty($image)) $items[$idx]['image_url'] = $image;
        if (!empty($summary)) $items[$idx]['summary'] = $summary;

        @file_put_contents($toFetch[$idx]['metaFile'], json_encode([
            'image'   => $image,
            'summary' => $summary,
        ], JSON_UNESCAPED_UNICODE));
    }

    curl_multi_close($mh);
}

function enrichAdaDeranaItems(array &$items, $maxFetch = 12, $forceReload = false) {
    enrichMissingArticleMedia($items, 'adaderana', $maxFetch, $forceReload);
}

/**
 * Main Aggregator: Fetches requested category or specific source in parallel,
 * deduplicates, sorts newest-first, and paginates cleanly.
 */
function getAggregatedNews($category = 'all', $sourceFilter = 'all', $page = 1, $limit = 18, $forceReload = false) {
    $allSources = getNewsSources();
    $targetKeys = [];

    if ($sourceFilter !== 'all' && isset($allSources[$sourceFilter])) {
        $targetKeys = [$sourceFilter];
    } else {
        foreach ($allSources as $key => $meta) {
            if ($category === 'all' || $meta['category'] === $category) {
                $targetKeys[] = $key;
            }
        }
    }

    $rawPayloads = fetchSourcesParallel($targetKeys, $forceReload);
    $allItems = [];
    $sourcesActive = 0;

    // In 'all' briefing mode, cap per source so one feed doesn't flood the stream
    $perSourceCap = ($category === 'all' && $sourceFilter === 'all') ? 6 : 18;

    foreach ($targetKeys as $key) {
        $meta = $allSources[$key];
        $raw = $rawPayloads[$key] ?? '';
        $parsed = [];

        switch ($meta['type']) {
            case 'esana_json':
                $parsed = parseEsanaFeed($raw, $meta, $perSourceCap);
                break;
            case 'hn_json':
                $parsed = parseHackerNewsFeed($raw, $meta, $perSourceCap);
                break;
            case 'devto_json':
                $parsed = parseDevToFeed($raw, $meta, $perSourceCap);
                break;
            case 'space_json':
                $parsed = parseSpaceflightFeed($raw, $meta, $perSourceCap);
                break;
            case 'rss':
            default:
                $parsed = parseRssOrAtomFeed($raw, $key, $meta, $perSourceCap);
                break;
        }

        if (!empty($parsed)) {
            if ($key === 'adaderana_si' || $key === 'adaderana_en' || $key === 'aljazeera' || $key === 'dw_world' || $key === 'theisland') {
                enrichMissingArticleMedia($parsed, $key, 12, $forceReload);
            }
            $sourcesActive++;
            foreach ($parsed as $item) {
                $allItems[] = $item;
            }
        }
    }

    // Deduplicate by normalized URL or title
    $seen = [];
    $unique = [];
    foreach ($allItems as $item) {
        $normUrl = strtolower(preg_replace('/\?.*$/', '', $item['source_url']));
        $normTitle = mb_strtolower(trim($item['title']), 'UTF-8');
        if (isset($seen[$normUrl]) || isset($seen[$normTitle])) {
            continue;
        }
        $seen[$normUrl] = true;
        $seen[$normTitle] = true;
        $unique[] = $item;
    }

    // Sort newest first
    usort($unique, function ($a, $b) {
        return ($b['timestamp'] ?? 0) <=> ($a['timestamp'] ?? 0);
    });

    $total = count($unique);
    if ($limit === 'all') {
        return [
            'articles'       => $unique,
            'total'          => $total,
            'has_more'       => false,
            'sources_active' => $sourcesActive,
            'sources_total'  => count($targetKeys),
        ];
    }

    $page = max(1, (int)$page);
    $limit = max(1, (int)$limit);
    $offset = ($page - 1) * $limit;
    $slice = array_slice($unique, $offset, $limit);

    return [
        'articles'       => $slice,
        'total'          => $total,
        'has_more'       => ($offset + count($slice)) < $total,
        'sources_active' => $sourcesActive,
        'sources_total'  => count($targetKeys),
    ];
}
