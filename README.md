# ⚡ NEXUS // Dockerized PHP 7.2 + MySQL Modern News App

A modern, futuristic black-themed web application built to help you **master Docker fundamentals** using a classic multi-container stack: **PHP 7.2 (Apache)** and **MySQL 8.0**.

---

## 🚀 Key Features

1. **Page 1: Multi-Source Live News Stream (`/index.php`)**:
   - **🇱🇰 Sri Lankan Sinhala News**: Direct integration with the free **Helakuru Esana API** (`https://esana-api.vercel.app/EsanaV3`) supporting full Sinhala Unicode (`utf8mb4`) and bilingual English subtitles!
   - **🚀 Space & Astronomy**: Spaceflight News API (`api.spaceflightnewsapi.net`).
   - **💻 Global Tech Wire**: Hacker News Algolia API (`hn.algolia.com`).
   - **⚡ Developer & Engineering**: Dev.to Articles API (`dev.to/api/articles`).
   - **Interactive Channel Filter**: Easily toggle between `ALL`, `HELAKURU ESANA`, `SPACEFLIGHT`, `HACKER NEWS`, or `DEV.TO`.
   - **"STORE TO DB"**: Instantly commits the selected article (in English or Sinhala) directly into the MySQL database vault with AJAX feedback.
   - **⚡ "Load More" Pagination**: Dynamic async pagination appends new batches of transmissions without page reload.

2. **Page 2: Database News Vault (`/saved.php`)**:
   - Reads saved news directly from the MySQL database table (`saved_news`).
   - **⚡ "Load More" Pagination**: SQL `LIMIT` and `OFFSET` queries dynamically load additional archived records on demand.
   - Beautiful Noto Sans Sinhala font rendering for Sinhala articles.
   - Real-time client-side keyword search filter across Sinhala and English text.
   - **"PURGE FROM DB"** button to delete records and test SQL `DELETE` queries.

3. **Modern Futuristic Black Theme**:
   - Cyberpunk HUD styling with deep obsidian darks, glowing neon cyan (`#00f0ff`) and electric violet accents.
   - Glassmorphic cards with smooth hover animations.
   - Top status ticker displaying real-time Docker bridge, PHP 7.2, and MySQL connection status.

---

## 📂 Project Structure

```text
d:/projects/dc1/
├── Dockerfile              # Instructions to build the PHP 7.2 + Apache image with PDO MySQL
├── docker-compose.yml      # Orchestrates PHP, MySQL, and phpMyAdmin containers
├── .dockerignore           # Excludes unnecessary files from the Docker image build
├── sql/
│   └── init.sql            # Automatically executed by MySQL to create database schema on boot
├── src/                    # PHP application code (Live-mounted into container)
│   ├── config.php          # Database credentials & API endpoints
│   ├── db.php              # PDO database handler with pagination queries & auto-retry
│   ├── api_loader.php      # Multi-source API aggregator with page/limit offset support
│   ├── card_template.php   # Reusable cyber card HTML renderer
│   ├── actions.php         # Controller handling Save and Delete actions (AJAX & POST)
│   ├── header.php          # Cyberpunk navigation & system status HUD
│   ├── footer.php          # Futuristic footer & global async event handlers
│   ├── index.php           # Page 1: Multi-source live news stream with Load More
│   ├── saved.php           # Page 2: Database news vault with Load More
│   └── css/
│       └── style.css       # Ultra-modern futuristic black styling
└── README.md               # Your step-by-step Docker learning guide
```


---

## 🐳 Step-by-Step Guide: Running with Docker

### Step 1: Open Terminal in the Project Directory
Make sure your terminal (PowerShell, Command Prompt, or Bash) is in the project folder:
```powershell
cd d:\projects\dc1
```

### Step 2: Build & Start the Containers
Run Docker Compose in detached mode (`-d` runs in background; `--build` compiles your Dockerfile):
```bash
docker-compose up -d --build
```

> **What Docker is doing here:**
> 1. Reads `docker-compose.yml`.
> 2. Builds the `web` container using `Dockerfile` (installs `pdo_mysql` into PHP 7.2).
> 3. Downloads `mysql:8.0` image and creates an isolated database container.
> 4. Creates a private virtual network (`cyber_net`) so PHP can speak directly to MySQL using the hostname `db`.
> 5. Mounts `sql/init.sql` so the `saved_news` table is created automatically!

---

### Step 3: Verify Containers are Running
Run:
```bash
docker-compose ps
```
You will see three running containers:
- `cyber_php_app` &mdash; listening on port `8080` (maps to internal Apache port 80).
- `cyber_mysql_db` &mdash; listening on port `3307` (maps to internal MySQL port 3306).
- `cyber_phpmyadmin` &mdash; listening on port `8081` (maps to internal phpMyAdmin port 80).

---

### Step 4: Open the Applications in Your Browser

1. **Main PHP 7.2 Web App:**
   ```text
   http://localhost:8080
   ```
   - Click **"STORE TO DB"** on any news card on Page 1.
   - Navigate to **"02 // DATABASE VAULT"** (`http://localhost:8080/saved.php`) to see the news stored inside MySQL!

2. **phpMyAdmin Database GUI:**
   ```text
   http://localhost:8081
   ```
   - **Server:** `db`
   - **Username:** `root`
   - **Password:** `cyberpass123`
   - **Database:** `news_db`
   *(Auto-login is configured via environment variables, so it logs you in automatically!)*


---

## 🎓 Essential Docker Commands for Beginners

Here are the commands you should practice to learn Docker:

### 1. View Live Logs
To monitor what the PHP web container is doing in real-time:
```bash
docker-compose logs -f web
```
*(Press `Ctrl + C` to exit logs)*

To check MySQL logs:
```bash
docker-compose logs -f db
```

---

### 2. Enter the PHP Container (Interactive Terminal)
You can enter inside the running PHP 7.2 container just like SSHing into a Linux server:
```bash
docker exec -it cyber_php_app bash
```
Inside the container, try running:
```bash
php -v
php -m | grep pdo
cat /etc/os-release
exit
```

---

### 3. Connect Directly to MySQL via Terminal CLI
To query the database directly inside the MySQL container:
```bash
docker exec -it cyber_mysql_db mysql -u root -pcyberpass123 news_db
```
Inside the MySQL prompt, run:
```sql
SHOW TABLES;
SELECT id, title, created_at FROM saved_news;
EXIT;
```

---

### 4. Live Code Editing (No Rebuild Needed!)
In `docker-compose.yml`, we specified:
```yaml
volumes:
  - ./src:/var/www/html
```
This is called a **Bind Mount**. Any change you make to any `.php` or `.css` file inside the local `src/` folder on your computer updates **instantly** in the browser upon refresh without needing to rebuild or restart Docker!

---

### 5. Stopping the Containers
To stop the containers when you are done:
```bash
docker-compose down
```
*(Your saved database records are preserved safely in the Docker named volume `db_data`)*

---

### 6. Completely Reset / Wipe the Database
If you want to clear all data and start completely fresh:
```bash
docker-compose down -v
```
*(The `-v` flag deletes the database volume)*

---

## 💡 Important Docker Concepts Explained

| Concept | Explanation |
| :--- | :--- |
| **Image** | The blueprint/recipe (e.g., `php:7.2-apache`). Immutable template. |
| **Container** | A running instance of an image (like a lightweight virtual computer). |
| **Port Mapping (`8080:80`)** | Forwards traffic from your host computer port `8080` to container port `80`. |
| **Volume (`db_data`)** | Persistent storage outside the container filesystem so database data survives restarts. |
| **Network (`cyber_net`)** | Automatic DNS resolution allows PHP to reach MySQL using `host="db"` rather than hardcoded IP addresses. |
| **`mysql_native_password`** | PHP 7.2 was released before MySQL 8.0's new `caching_sha2_password` authentication algorithm. The flag `--default-authentication-plugin=mysql_native_password` ensures smooth compatibility! |
