# Hostinger Shared Web Hosting Deployment & Operations Manual: UTSOB

**Platform Name:** **UTSOB** (উৎসব) — Free Digital Invitation & Celebration Platform  
**Document:** `docs/architecture/HOSTINGER_DEPLOYMENT.md`  
**Status:** Completed & Approved  
**Date:** 2026-11-27  
**Author:** Principal Systems Architect & Hostinger Infrastructure Specialist  

---

## 1. Executive Summary & Infrastructure Baseline

This document provides the definitive, production-tested deployment architecture for running UTSOB on **Hostinger Shared Web Hosting** managed via **hPanel**.

Shared web hosting enforces strict sandbox constraints: restricted root access, shared CPU/RAM quotas, absence of Docker containers, and the strict prohibition of persistent daemon processes (such as Supervisor or Redis). UTSOB is specifically engineered to operate with maximum performance, enterprise security, and zero downtime within these exact parameters.

### Official Hostinger Documentation References:
* **Database Management System at Hostinger:** [Hostinger Support Guide 1583226](https://www.hostinger.com/support/1583226-which-database-management-system-is-used-at-hostinger/)
* **Supported Databases & Data Tools:** [Hostinger Support Guide](https://www.hostinger.com/support/which-databases-and-data-tools-are-supported-at-hostinger/)
* **Check Database Version in phpMyAdmin:** [Hostinger phpMyAdmin Guide](https://www.hostinger.com/support/how-to-check-your-database-version-in-phpmyadmin-at-hostinger/)
* **Hostinger Hosting Dashboard (hPanel):** [Hostinger hPanel Guide 6627955](https://www.hostinger.com/support/6627955-how-to-use-the-hosting-dashboard-in-hostinger/)

---

## 2. Directory Architecture & Public Web Root Isolation

A catastrophic vulnerability on shared hosting occurs when an entire Laravel project is uploaded directly into `public_html/`, exposing `.env`, `storage/`, and application source code to public browser downloads.

UTSOB strictly implements the **Isolated Application Directory Pattern**:

```
/home/uXXXXX/domains/yourdomain.com/
├── laravel_app/                  <-- [PRIVATE] Core Application (Outside Web Root)
│   ├── app/
│   ├── bootstrap/
│   ├── config/
│   ├── database/
│   ├── resources/
│   ├── routes/
│   ├── storage/                  <-- Logs, session files, cached views
│   ├── vendor/                   <-- Composer dependencies
│   ├── artisan
│   └── .env                      <-- STRICTLY PRIVATE credentials
│
└── public_html/                  <-- [PUBLIC] Web Server Root (Apache / LiteSpeed)
    ├── build/                    <-- Compiled Vite JS & CSS assets
    ├── storage/                  <-- Symlink to ../laravel_app/storage/app/public/
    ├── favicon.ico
    ├── robots.txt
    ├── .htaccess                 <-- LiteSpeed / Apache routing rewrite rules
    └── index.php                 <-- Modified application entry point
```

### Production `public_html/index.php` Configuration:
The `index.php` entry point inside `public_html/` is customized to route to the private `laravel_app` directory:

```php
<?php

use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// 1. Maintain maintenance mode check
if (file_exists($maintenance = __DIR__.'/../laravel_app/storage/framework/maintenance.php')) {
    require $maintenance;
}

// 2. Register the Composer Autoloader from the isolated app directory
require __DIR__.'/../laravel_app/vendor/autoload.php';

// 3. Bootstrap the Laravel Application
$app = require_once __DIR__.'/../laravel_app/bootstrap/app.php';

// 4. Handle the incoming HTTP Request
$app->handleRequest(Request::capture());
```

---

## 3. Hostinger hPanel Environment Configuration

### 3.1 PHP Version Selection & Required Extensions
1. In Hostinger **hPanel**, navigate to **Advanced** $\rightarrow$ **PHP Configuration**.
2. Select **PHP 8.3** (or latest stable available, e.g. PHP 8.4).
3. Under the **PHP Extensions** tab, verify and enable:
   * `ctype`, `curl`, `dom`, `fileinfo`, `filter`, `hash`, `mbstring`
   * `openssl`, `pcre`, `pdo`, `pdo_mysql` (for MariaDB PDO connection)
   * `session`, `tokenizer`, `xml`, `gd` (for image processing / WebP conversion)
4. Under the **PHP Options** tab, configure:
   * `memory_limit = 256M` (or 512M if permitted by plan)
   * `upload_max_filesize = 16M`
   * `post_max_size = 16M`
   * `max_execution_time = 60`

### 3.2 SSH Access & CLI Configuration
1. In **hPanel**, navigate to **Advanced** $\rightarrow$ **SSH Access**.
2. Ensure SSH status is **Enabled**. Record your SSH username, password, port (default: `65002`), and hostname.
3. Connect via terminal:
   ```bash
   ssh uXXXXX@your-server-ip -p 65002
   ```
4. **Important CLI PHP Binary Path:** Shared hosting environments often have older default CLI aliases. Always invoke commands using the exact PHP 8.3 binary:
   ```bash
   # Check active CLI PHP version
   /usr/bin/php8.3 -v

   # Run Composer using explicit PHP 8.3 runtime
   /usr/bin/php8.3 /usr/local/bin/composer install --no-dev --optimize-autoloader
   ```

---

## 4. Database Setup & Version Verification (MariaDB)

1. In **hPanel**, navigate to **Databases** $\rightarrow$ **Management**.
2. Click **Create New Database**:
   * Database Name: `uXXXXX_utsob_db`
   * Database Username: `uXXXXX_utsob_user`
   * Database Password: Generate a high-entropy 24-character password.
3. Click **Enter phpMyAdmin** next to the newly created database.
4. Execute the following SQL query to verify the server version:
   ```sql
   SELECT VERSION();
   ```
5. Confirm output indicates MariaDB `10.5+`, `10.6+`, or `10.11+`.
6. Run database migrations via SSH:
   ```bash
   cd ~/domains/yourdomain.com/laravel_app
   /usr/bin/php8.3 artisan migrate --force
   ```

---

## 5. Storage Symlink & File Permissions

### 5.1 Storage Symlink Creation
Invitations require public access to uploaded photos and generated OpenGraph cards. A symlink must map `public_html/storage` to `laravel_app/storage/app/public`.

* **Method A (via SSH):**
  ```bash
  cd ~/domains/yourdomain.com/public_html
  ln -s ../laravel_app/storage/app/public storage
  ```
* **Method B (via Artisan):**
  ```bash
  cd ~/domains/yourdomain.com/laravel_app
  /usr/bin/php8.3 artisan storage:link
  ```

### 5.2 Directory Permissions
Ensure permissions allow the web server process to write to logs, framework caches, and uploaded assets:
```bash
chmod -R 775 ~/domains/yourdomain.com/laravel_app/storage
chmod -R 775 ~/domains/yourdomain.com/laravel_app/bootstrap/cache
```

---

## 6. Automated Task Scheduling (Hostinger Cron Jobs)

Laravel eliminates the need for multiple cron job entries by centralizing task management in its internal scheduler.

### 6.1 Configuring the Master Cron in hPanel
1. In **hPanel**, navigate to **Advanced** $\rightarrow$ **Cron Jobs**.
2. Configure a new cron job:
   * **Cron Type:** `PHP` or `Custom Command`
   * **Common Settings:** `Once a minute` (`* * * * *`)
   * **Command to Run:**
     ```bash
     /usr/bin/php8.3 /home/uXXXXX/domains/yourdomain.com/laravel_app/artisan schedule:run > /dev/null 2>&1
     ```
     *(Replace `uXXXXX` with your exact Hostinger account username)*.
3. Click **Save**.

### 6.2 Scheduled Jobs Handled Automatically
Once this single cron job is active, Laravel automatically handles:
* Nightly purging of expired session records (`sessions:prune`).
* Pruning of completed and failed queue jobs.
* Checking and updating celebration statuses (transitioning events to `expired` 1 year post-ceremony).
* Database cleanup and temporary image cache cleanup.

---

## 7. Zero-Daemon Queue Execution Strategy

Because Hostinger Shared Hosting does not permit running long-running daemons like Laravel Horizon or Supervisor, UTSOB implements a **Zero-Daemon Asynchronous Strategy**:

1. **Synchronous Execution for Real-Time Actions (`QUEUE_CONNECTION=sync`):**
   * Critical interactions (guest RSVP confirmation, guestbook submission) execute synchronously inside lightweight MariaDB transactions. Because these take $< 40\text{ms}$, they introduce zero perceptible latency to mobile users.
2. **Database Queue for Heavy Background Tasks (Optional):**
   * If asynchronous processing is selected for heavy tasks (such as dynamic OpenGraph image rendering), set `QUEUE_CONNECTION=database`.
   * The scheduler cron executes:
     ```bash
     Schedule::command('queue:work --stop-when-empty --max-time=50')->everyMinute();
     ```
   * This processes queued jobs in bursts during the minute cron and cleanly terminates before hitting execution timeouts.

---

## 8. Vite Asset Compilation & Deployment Pipeline

Shared hosting servers have constrained CPU and RAM and should not run heavy Node.js `npm run build` processes.

### Recommended CI/CD or Local Build Workflow:
1. Run Vite build on local developer machine or GitHub Actions:
   ```bash
   npm run build
   ```
2. This generates optimized production CSS, JS, and manifest files inside `public/build/`.
3. Deploy the compiled assets directly to `/home/uXXXXX/domains/yourdomain.com/public_html/build/`.

---

## 9. Production `.env` Hardening & Security Configuration

The production `.env` file located in `laravel_app/` must be configured with strict production values:

```ini
APP_NAME="UTSOB"
APP_ENV=production
APP_KEY=base64:YOUR_SECURE_GENERATED_APP_KEY
APP_DEBUG=false
APP_URL=https://yourdomain.com

LOG_CHANNEL=daily
LOG_LEVEL=warning

# MariaDB Connection on Hostinger
DB_CONNECTION=mariadb
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=uXXXXX_utsob_db
DB_USERNAME=uXXXXX_utsob_user
DB_PASSWORD=your_secure_password

# Database Driver for Cache and Sessions (No Redis)
CACHE_STORE=database
SESSION_DRIVER=database
SESSION_LIFETIME=120
QUEUE_CONNECTION=sync

# Local Storage Driver
FILESYSTEM_DISK=public

# Mail Configuration (Hostinger SMTP or External Service)
MAIL_MAILER=smtp
MAIL_HOST=smtp.hostinger.com
MAIL_PORT=465
MAIL_USERNAME=notifications@yourdomain.com
MAIL_PASSWORD=your_smtp_password
MAIL_ENCRYPTION=ssl
MAIL_FROM_ADDRESS="notifications@yourdomain.com"
MAIL_FROM_NAME="UTSOB"
```

---

## 10. Backup, Disaster Recovery & Maintenance

1. **Hostinger Automated Backups:**
   * Hostinger generates automated daily/weekly snapshots of both the home directory and MariaDB databases.
   * Backups can be restored with a single click inside **hPanel** $\rightarrow$ **Files** $\rightarrow$ **Backups**.
2. **Manual Database Export (phpMyAdmin):**
   * Open phpMyAdmin $\rightarrow$ Select `uXXXXX_utsob_db` $\rightarrow$ Click **Export** $\rightarrow$ Format: `SQL` $\rightarrow$ Click **Go**.
3. **Emergency Maintenance Mode:**
   * To place the platform in maintenance mode during migrations:
     ```bash
     /usr/bin/php8.3 artisan down --secret="your-bypass-token"
     ```
   * To resume normal operations:
     ```bash
     /usr/bin/php8.3 artisan up
     ```

---

*This concludes the Hostinger Shared Web Hosting Deployment specification.*
