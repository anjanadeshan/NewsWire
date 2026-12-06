<?php
/**
 * Application Configuration & Verified Keyless News Sources
 * 100% Standalone - Zero Database or API Keys Required
 * Compatible with PHP 7.2+
 */

error_reporting(E_ALL);
ini_set('display_errors', 0);

// Set default timezone to Sri Lanka (UTC+05:30) so local and international feeds align
date_default_timezone_set('Asia/Colombo');

define('APP_NAME', 'DeshWire');
define('APP_TAGLINE', 'Sri Lanka & Global News Briefing');
define('APP_VERSION', '3.1.0');
define('CACHE_TTL_SECONDS', 300); // 5-minute cache per source

/**
 * Main Categories
 */
function getNewsCategories() {
    return [
        'all' => [
            'label' => 'Quick News Briefing',
            'desc'  => 'Latest breaking headlines across Sri Lanka, World, and Tech',
        ],
        'srilanka' => [
            'label' => 'Sri Lanka',
            'desc'  => 'Sinhala & English news from Helakuru Esana, Ada Derana, The Island LK, EconomyNext & LBO',
        ],
        'world' => [
            'label' => 'International',
            'desc'  => 'Global reporting from BBC World, Al Jazeera, NYT, ABC News, France 24, DW & NPR',
        ],
        'tech' => [
            'label' => 'Tech & Science',
            'desc'  => 'Technology, AI & engineering from MIT Tech Review, The Register, Ars, HN & Space',
        ],
    ];
}

/**
 * Verified Keyless News Sources Registry
 */
function getNewsSources() {
    return [
        // --- SRI LANKA ---
        'esana' => [
            'name'     => 'Helakuru Esana',
            'short'    => 'Esana (සිංහල)',
            'category' => 'srilanka',
            'type'     => 'esana_json',
            'url'      => 'https://esana-api.vercel.app/EsanaV4',
            'lang'     => 'si',
            'color'    => '#f59e0b',
        ],
        'adaderana_si' => [
            'name'     => 'Ada Derana (සිංහල)',
            'short'    => 'Derana (සිංහල)',
            'category' => 'srilanka',
            'type'     => 'rss',
            'url'      => 'https://sinhala.adaderana.lk/rss.php',
            'lang'     => 'si',
            'color'    => '#ef4444',
        ],
        'adaderana_en' => [
            'name'     => 'Ada Derana (EN)',
            'short'    => 'Derana (EN)',
            'category' => 'srilanka',
            'type'     => 'rss',
            'url'      => 'https://www.adaderana.lk/rss.php',
            'lang'     => 'en',
            'color'    => '#dc2626',
        ],
        'economynext' => [
            'name'     => 'EconomyNext',
            'short'    => 'EconomyNext',
            'category' => 'srilanka',
            'type'     => 'rss',
            'url'      => 'https://economynext.com/feed/',
            'lang'     => 'en',
            'color'    => '#10b981',
        ],
        'lbo' => [
            'name'     => 'Lanka Business Online',
            'short'    => 'LBO',
            'category' => 'srilanka',
            'type'     => 'rss',
            'url'      => 'https://www.lankabusinessonline.com/feed/',
            'lang'     => 'en',
            'color'    => '#0ea5e9',
        ],
        'theisland' => [
            'name'     => 'The Island LK',
            'short'    => 'The Island',
            'category' => 'srilanka',
            'type'     => 'rss',
            'url'      => 'https://island.lk/feed/',
            'lang'     => 'en',
            'color'    => '#0284c7',
        ],

        // --- INTERNATIONAL ---
        'bbc_world' => [
            'name'     => 'BBC World',
            'short'    => 'BBC World',
            'category' => 'world',
            'type'     => 'rss',
            'url'      => 'https://feeds.bbci.co.uk/news/world/rss.xml',
            'lang'     => 'en',
            'color'    => '#b91c1c',
        ],
        'aljazeera' => [
            'name'     => 'Al Jazeera',
            'short'    => 'Al Jazeera',
            'category' => 'world',
            'type'     => 'rss',
            'url'      => 'https://www.aljazeera.com/xml/rss/all.xml',
            'lang'     => 'en',
            'color'    => '#d97706',
        ],
        'nyt_world' => [
            'name'     => 'NYT World',
            'short'    => 'NY Times',
            'category' => 'world',
            'type'     => 'rss',
            'url'      => 'https://rss.nytimes.com/services/xml/rss/nyt/World.xml',
            'lang'     => 'en',
            'color'    => '#64748b',
        ],
        'france24' => [
            'name'     => 'France 24',
            'short'    => 'France 24',
            'category' => 'world',
            'type'     => 'rss',
            'url'      => 'https://www.france24.com/en/rss',
            'lang'     => 'en',
            'color'    => '#0284c7',
        ],
        'dw_world' => [
            'name'     => 'DW News',
            'short'    => 'DW World',
            'category' => 'world',
            'type'     => 'rss',
            'url'      => 'https://rss.dw.com/rdf/rss-en-world',
            'lang'     => 'en',
            'color'    => '#2563eb',
        ],
        'npr_world' => [
            'name'     => 'NPR World',
            'short'    => 'NPR',
            'category' => 'world',
            'type'     => 'rss',
            'url'      => 'https://feeds.npr.org/1004/rss.xml',
            'lang'     => 'en',
            'color'    => '#4f46e5',
        ],
        'abcnews' => [
            'name'     => 'ABC News',
            'short'    => 'ABC News',
            'category' => 'world',
            'type'     => 'rss',
            'url'      => 'https://abcnews.go.com/abcnews/topstories',
            'lang'     => 'en',
            'color'    => '#0369a1',
        ],

        // --- TECH & SCIENCE ---
        'bbc_tech' => [
            'name'     => 'BBC Technology',
            'short'    => 'BBC Tech',
            'category' => 'tech',
            'type'     => 'rss',
            'url'      => 'https://feeds.bbci.co.uk/news/technology/rss.xml',
            'lang'     => 'en',
            'color'    => '#b91c1c',
        ],
        'mit' => [
            'name'     => 'MIT Tech Review',
            'short'    => 'MIT Tech',
            'category' => 'tech',
            'type'     => 'rss',
            'url'      => 'https://www.technologyreview.com/feed/',
            'lang'     => 'en',
            'color'    => '#10b981',
        ],
        'theregister' => [
            'name'     => 'The Register',
            'short'    => 'The Register',
            'category' => 'tech',
            'type'     => 'rss',
            'url'      => 'https://www.theregister.com/headlines.atom',
            'lang'     => 'en',
            'color'    => '#dc2626',
        ],
        'arstechnica' => [
            'name'     => 'Ars Technica',
            'short'    => 'Ars Technica',
            'category' => 'tech',
            'type'     => 'rss',
            'url'      => 'https://feeds.arstechnica.com/arstechnica/index',
            'lang'     => 'en',
            'color'    => '#ea580c',
        ],
        'hackernews' => [
            'name'     => 'Hacker News',
            'short'    => 'Hacker News',
            'category' => 'tech',
            'type'     => 'hn_json',
            'url'      => 'https://hn.algolia.com/api/v1/search?tags=front_page&hitsPerPage=18',
            'lang'     => 'en',
            'color'    => '#f97316',
        ],
        'devto' => [
            'name'     => 'Dev.to',
            'short'    => 'Dev.to',
            'category' => 'tech',
            'type'     => 'devto_json',
            'url'      => 'https://dev.to/api/articles?per_page=18',
            'lang'     => 'en',
            'color'    => '#8b5cf6',
        ],
        'spaceflight' => [
            'name'     => 'Spaceflight News',
            'short'    => 'Spaceflight',
            'category' => 'tech',
            'type'     => 'space_json',
            'url'      => 'https://api.spaceflightnewsapi.net/v4/articles/?limit=18',
            'lang'     => 'en',
            'color'    => '#06b6d4',
        ],
    ];
}
