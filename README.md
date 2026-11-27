<div align="center">

<img src="logo.jfif" alt="DeshWire Logo" width="130" style="border-radius: 50%; box-shadow: 0 4px 20px rgba(0,0,0,0.5); margin-bottom: 12px;" />

# DeshWire
### Sri Lanka & Global News Briefing

*An ultra-fast, editorial-grade real-time news wire curating live verified Sri Lankan breaking news, world geopolitics, and deep tech intelligence — 100% standalone with zero database or API keys required.*

<p align="center">
  <img src="https://img.shields.io/badge/PHP-7.2+-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP 7.2+" />
  <img src="https://img.shields.io/badge/Docker-Optional_(Not_a_Must)-2496ED?style=for-the-badge&logo=docker&logoColor=white" alt="Docker Optional" />
  <img src="https://img.shields.io/badge/Database-Zero_Dependency-10b981?style=for-the-badge" alt="Zero Database" />
  <img src="https://img.shields.io/badge/API_Keys-None_Needed-3b82f6?style=for-the-badge" alt="No API Keys" />
  <img src="https://img.shields.io/badge/Setup-1_Command_Run-f59e0b?style=for-the-badge" alt="1 Command Run" />
  <img src="https://img.shields.io/badge/Timezone-Asia%2FColombo_(%2B05%3A30)-06b6d4?style=for-the-badge" alt="Asia/Colombo" />
</p>

---

[⚡ **Run (No Docker Needed)**](#-quick-start-no-docker-needed) &bull; [🐳 **Run with Docker (Optional)**](#-running-with-docker-optional) &bull; [🚀 **Deploy Public URL**](#-making-it-publicly-accessible) &bull; [📰 **News Network**](#-verified-news-network) &bull; [📁 **Architecture**](#-project-architecture)

---

</div>

> [!TIP]
> **Docker is NOT required!** DeshWire is a pure, lightweight PHP application with zero database dependencies. You can run it directly on your machine in 2 seconds using PHP's built-in server (`php -S localhost:8080 -t src`), or drop the `src/` folder into XAMPP, WAMP, Laragon, or any standard cPanel web host. Docker is merely an optional convenience.

## 📖 What is DeshWire?

**DeshWire** is a lightweight, high-performance news aggregation wire built for readers who demand clean, ad-free, and real-time updates. It unites localized **Sri Lankan journalism** (bilingual Sinhala and English) with **premier international newsrooms** and **deep technology reporting** into a single cohesive, high-speed interface.

### Why DeshWire?
- **Zero API Keys & Zero Paywalls:** Operates exclusively using public syndication endpoints and open APIs.
- **Zero Database Overhead:** Highly efficient file-based multi-thread cache (`src/cache/`) with automatic 5-minute TTL invalidation.
- **Server-Side Rendering (SSR) + Client Hydration:** Pre-renders the first batch of 18 stories directly on the server for an instant 0ms first-contentful paint, followed by seamless infinite scroll.
- **Rich Media Enrichment:** Real-time parallel OpenGraph scrapers recover high-resolution cover photos for feeds that omit images in their raw XML (Ada Derana, DW, Al Jazeera, The Island LK).
- **Ad-Free Editorial Aesthetic:** Inspired by modern editorial desks (The Atlantic, NYT, Financial Times) with deep obsidian backgrounds, typography tuned for readability, and instant modal briefing drawers.

---

## 🌐 Accessing DeshWire

### Local Development / Home Server
When running locally via Docker or PHP's built-in server:
```text
http://localhost:8080
```

### 🌍 Making It Publicly Accessible
Deploy DeshWire to the web instantly using any of the following methods:

#### Method A: Instant Zero-Config Public URL with Cloudflare Tunnel (Free)
If you are running DeshWire on your local computer or homelab and want an immediate secure public HTTPS link without port forwarding:
```bash
# 1. Install cloudflared (if not already installed)
# Windows (winget): winget install Cloudflare.cloudflared
# macOS (brew): brew install cloudflare/cloudflare/cloudflared
# Linux: sudo apt-get install cloudflared

# 2. Expose local port 8080 to a global HTTPS URL:
cloudflared tunnel --url http://localhost:8080
```
> *Cloudflare will generate a secure live link (e.g. `https://random-subdomain.trycloudflare.com`) that you can share with anyone immediately.*

#### Method B: Production VPS / Cloud Server (Native or Docker)
You can deploy DeshWire to any Linux server (Ubuntu, Debian, AlmaLinux) either directly on standard Apache/Nginx, or via Docker:

- **Direct Native Deployment (No Docker):** Install PHP 7.2+ (`sudo apt install php php-curl php-xml`) and point your Apache `DocumentRoot` or Nginx `root` directly to the `src/` folder.
- **Docker Deployment (Optional):** Run `docker compose up -d --build`.

For Nginx reverse-proxying port 8080:
```nginx
server {
    server_name news.yourdomain.com;
    location / {
        proxy_pass http://127.0.0.1:8080;
        proxy_set_header Host $host;
        proxy_set_header X-Real-IP $remote_addr;
        proxy_set_header X-Forwarded-For $proxy_add_x_forwarded_for;
        proxy_set_header X-Forwarded-Proto $scheme;
    }
}
```

---

## 📰 Verified News Network

DeshWire continuously monitors and aggregates over **18+ verified newsrooms** organized into 3 curated desks:

| Category | Source Name | Language | Format / Protocol | Enrichment |
| :--- | :--- | :--- | :--- | :--- |
| **🇱🇰 Sri Lanka** | **Helakuru Esana** | Sinhala / English | REST JSON V4 | Native Thumbnails |
| **🇱🇰 Sri Lanka** | **Ada Derana (සිංහල)** | Sinhala | RSS 2.0 | Parallel `og:image` Extraction |
| **🇱🇰 Sri Lanka** | **Ada Derana (English)** | English | RSS 2.0 | Parallel `og:image` Extraction |
| **🇱🇰 Sri Lanka** | **The Island LK** | English | RSS 2.0 | Parallel `og:image` Extraction |
| **🇱🇰 Sri Lanka** | **EconomyNext** | English | RSS 2.0 | Inline Media Extraction |
| **🇱🇰 Sri Lanka** | **Lanka Business Online (LBO)** | English | RSS 2.0 | Inline Media Extraction |
| **🌍 World** | **BBC World** | English | RSS 2.0 | Native Media Thumbnails |
| **🌍 World** | **Al Jazeera English** | English | RSS 2.0 | Parallel `og:image` Extraction |
| **🌍 World** | **The New York Times (World)** | English | RSS 2.0 | Media Content Module |
| **🌍 World** | **France 24** | English | RSS 2.0 | Enclosure Modules |
| **🌍 World** | **Deutsche Welle (DW News)** | English | RDF / XML | Parallel `og:image` Extraction |
| **🌍 World** | **NPR News** | English | RSS 2.0 | Inline Media Extraction |
| **⚡ Tech & AI** | **MIT Technology Review** | English | RSS 2.0 | Inline Media Extraction |
| **⚡ Tech & AI** | **The Register** | English | Atom 1.0 | Media Enclosures |
| **⚡ Tech & AI** | **Ars Technica** | English | RSS 2.0 | Inline Media Extraction |
| **⚡ Tech & AI** | **The Verge** | English | Atom 1.0 | Inline Media Extraction |
| **⚡ Tech & AI** | **Hacker News (Algolia Wire)** | English | REST API | Instant Story Links |
| **⚡ Tech & AI** | **Spaceflight News** | English | REST API v4 | HD Satellite Imagery |

---

## ⚡ Key Features

### 1. Hybrid Server-Side Rendering (SSR) & Instant Hydration
- No blank screens or layout shifting. The initial payload includes 18 fully rendered HTML story cards complete with semantic Schema.org microdata.
- Subsequent pages are dynamically fetched via asynchronous `fetch()` calls to `/?ajax_news=1`.

### 2. Timezone Normalization (`Asia/Colombo`)
- Enforces Sri Lankan Standard Time (`UTC+05:30`) globally across both international feeds (BBC, NYT, DW) and local feeds (Esana, Derana).
- Automatically converts relative time stamps ("5m ago", "1h ago", "Yesterday") with zero future-time skew.

### 3. Smart Media Enrichment Engine
- Multi-curl asynchronous worker crawls article pages in parallel (under 800ms) for sources whose RSS feeds omit images.
- Caches discovered high-resolution preview graphics in `src/cache/media_*.json` to eliminate redundant HTTP requests.

### 4. Advanced SEO & Answer Engine Optimization (AEO)
- **Schema.org JSON-LD**: Embeds structured `NewsMediaOrganization`, `WebSite`, and dynamic `ItemList` with nested `NewsArticle` schemas.
- **AI-Friendly Crawler Directives**: Fully configured `robots.txt`, dynamic `sitemap.xml` with automatic `.htaccess` rewrite, OpenGraph tags, and Twitter summary cards.
- Optimized for discovery across Google Search, Google News, Bing, Perplexity AI, ChatGPT, and Claude.

### 5. Quick-Scan Modal Reader & Filter Controls
- Click any headline or "Read briefing" to open an overlay drawer with clean summary paragraphs, source badges, and direct links to the original coverage.
- Filter by topic (`Quick Briefing`, `Sri Lanka`, `International`, `Tech & Science`) or isolate a specific publisher with active filter badges.

---

## ⚡ Quick Start (No Docker Needed)

DeshWire is built with standard vanilla PHP (7.2+) and requires **no MySQL, no PostgreSQL, and no external extensions**. You do **not** need Docker to run or deploy it.

### Option 1: Built-in PHP Web Server (Instant — 1 Command)
Open your terminal in the project directory and run:

```bash
cd d:\projects\dc1
php -S localhost:8080 -t src
```
*Open [**http://localhost:8080**](http://localhost:8080) in your browser. The site is live immediately!*

### Option 2: XAMPP / WampServer / Laragon
1. Copy or link the `src/` folder into your local server root:
   - **XAMPP:** `C:\xampp\htdocs\deshwire\`
   - **Laragon:** `C:\laragon\www\deshwire\`
   - **WampServer:** `C:\wamp64\www\deshwire\`
2. Open [**http://localhost/deshwire/**](http://localhost/deshwire/) in your browser.

### Option 3: Standard Shared Web Hosting (cPanel / DirectAdmin / FTP)
Because DeshWire requires zero databases and zero build steps:
1. Upload the contents of the `src/` folder directly to your host's `public_html` via FTP or cPanel File Manager.
2. Your live website is running immediately!

---

## 🐳 Running with Docker (Optional)

If you use Docker in your workflow or want containerized deployment on a cloud VPS:

### 1. Start the Container
```bash
cd d:\projects\dc1
docker compose up -d --build
```

### 2. Verify Container Status
```bash
docker compose ps
```
*`nexus_news_app` will be running on port `0.0.0.0:8080->80/tcp`.*

### 3. Open in Browser
Visit [**http://localhost:8080**](http://localhost:8080).

### 4. Stopping the Container
```bash
docker compose down
```

---

## 📁 Project Architecture

```text
d:/projects/dc1/
├── logo.jfif                 # Primary DeshWire branding logo
├── Dockerfile                # Standalone PHP 7.2 Apache container configuration
├── docker-compose.yml        # Service definition (maps port 8080 -> 80)
├── .dockerignore             # Excludes cache and development files from image builds
├── README.md                 # Project documentation & operational guide
└── src/                      # Production application root
    ├── logo.jfif             # Web asset: Navbar logo & touch icon
    ├── .htaccess             # Apache mod_rewrite rules, security headers & caching
    ├── config.php            # News sources registry, categories & timezone settings
    ├── api_loader.php        # curl_multi parallel aggregator & media enrichment
    ├── card_template.php     # Semantic HTML news card renderer with Schema microdata
    ├── header.php            # SEO/AEO metadata, OpenGraph, JSON-LD & responsive navbar
    ├── footer.php            # Dynamic footer, quick-scan briefing modal & scripts
    ├── index.php             # Main entry point (SSR pre-rendering + AJAX endpoint)
    ├── sitemap.php           # Dynamic XML sitemap generator
    └── cache/                # Auto-managed ephemeral cache directory (5-min TTL)
```

---

## 🔌 REST / AJAX Endpoint API

DeshWire provides a built-in JSON API endpoint that powers its asynchronous pagination and can be integrated into external services:

```http
GET /?ajax_news=1&category={category}&source={source}&page={page}&reload={0|1}
```

### Parameters

| Parameter | Type | Default | Description |
| :--- | :--- | :--- | :--- |
| `ajax_news` | `int` | `1` | Triggers the JSON API output mode. |
| `category` | `string` | `all` | Filter by category: `all`, `srilanka`, `world`, or `tech`. |
| `source` | `string` | `all` | Filter by specific source key (e.g. `theisland`, `aljazeera`, `esana`). |
| `page` | `int` | `1` | Pagination page number (18 articles per batch). |
| `reload` | `int` | `0` | Pass `1` to bypass file cache and force fresh cURL fetch. |

### Sample Response
```json
{
  "success": true,
  "category": "srilanka",
  "source": "theisland",
  "page": 1,
  "count": 18,
  "total": 45,
  "has_more": true,
  "sources_active": 1,
  "sources_total": 1,
  "html": "<article class=\"story-card\" id=\"card-theisland_...\">...</article>"
}
```

---

## ⚙️ Adding a New News Source

Adding a new RSS, Atom, or REST feed to DeshWire takes just a few lines of code in [src/config.php](file:///d:/projects/dc1/src/config.php):

```php
'mysource' => [
    'name'     => 'My Publication Name',
    'short'    => 'MyPub',
    'category' => 'world',          // 'srilanka', 'world', or 'tech'
    'type'     => 'rss',            // 'rss' (handles RSS/Atom/RDF) or custom parser
    'url'      => 'https://example.com/rss.xml',
    'lang'     => 'en',             // 'en' or 'si'
    'color'    => '#0284c7',        // Hex accent color for badge
],
```

If the feed lacks image enclosures, add `'mysource'` to the `enrichMissingArticleMedia()` list in [src/api_loader.php](file:///d:/projects/dc1/src/api_loader.php) to automatically enable OpenGraph image recovery.

---

## 🔒 Security & Privacy

- **No Cookies or User Tracking:** DeshWire stores zero personal information or tracking cookies.
- **Content Security:** All external article links open in new tabs with `rel="noopener noreferrer"`.
- **Sanitized Output:** All scraped strings pass through `htmlspecialchars()` and UTF-8 encoding filters to prevent XSS.

---

## 📄 License

This project is open-source under the [MIT License](LICENSE). 

*All news content, headlines, summaries, and associated imagery belong to their respective publishers and copyright owners.*
