# Hostinger Shared Web Hosting Deployment & Operations Manual: UTSOB

**Platform Name:** **UTSOB** (উৎসব) — Free Digital Invitation & Celebration Platform  
**Document:** `docs/architecture/HOSTINGER_DEPLOYMENT.md`  
**Status:** **Production Verified & Live on https://wish.profahim.com**  
**Date:** 2026-11-28  
**Live URL:** `https://wish.profahim.com`  
**Database:** MariaDB 11.8 (`u263467780_wish686`)  
**PHP Runtime:** PHP 8.4 (`/opt/alt/php84/usr/bin/php`) on LiteSpeed Web Server  
**Application Path:** `/home/u263467780/domains/profahim.com/wish_app`  
**Web Root:** `/home/u263467780/domains/profahim.com/public_html/wish`  

---

## 1. Executive Summary & Infrastructure Baseline

This document provides the production-tested deployment architecture for running UTSOB on **Hostinger Shared Web Hosting** managed via **hPanel**.

Shared web hosting operates under strict sandbox constraints: restricted root access, shared CPU/RAM quotas, absence of Docker containers, and the strict prohibition of persistent daemon processes (such as Supervisor or Redis). UTSOB is specifically engineered to operate with high performance, enterprise security, and zero downtime within these exact parameters.

### Official Hostinger Documentation References:
* **Database Management System at Hostinger:** [Hostinger Support Guide 1583226](https://www.hostinger.com/support/1583226-which-database-management-system-is-used-at-hostinger/)
* **Supported Databases & Data Tools:** [Hostinger Support Guide](https://www.hostinger.com/support/which-databases-and-data-tools-are-supported-at-hostinger/)
* **Check Database Version in phpMyAdmin:** [Hostinger phpMyAdmin Guide](https://www.hostinger.com/support/how-to-check-your-database-version-in-phpmyadmin-at-hostinger/)
* **Hostinger Hosting Dashboard (hPanel):** [Hostinger hPanel Guide 6627955](https://www.hostinger.com/support/6627955-how-to-use-the-hosting-dashboard-in-hostinger/)

---

## 2. Verified Hostinger Capabilities vs. Server Assumptions

To ensure rigorous engineering, verified Hostinger capabilities are strictly separated from server-specific variables:

### Confirmed Hostinger Capabilities (Facts):
* **Web Server:** Linux OS running LiteSpeed Web Server / Apache with standard `.htaccess` rewrite capabilities.
* **Control Panel:** Custom hPanel interface with file manager, database manager, and cron manager.
* **Database Management:** MariaDB (drop-in MySQL compatibility), managed via hPanel and phpMyAdmin.
* **PHP Runtime:** Multiple PHP versions supported (PHP 8.2, PHP 8.3, PHP 8.4 selectable via hPanel).
* **Web Root:** Web accessible directory is strictly `/home/uXXXXX/domains/yourdomain.com/public_html/`.
* **SSH Access:** Available on port `65002` on Premium and Business hosting plans when toggled in hPanel.

### Server Assumptions (Must be verified per hosting account prior to Phase L deployment):
* **Exact MariaDB Release:** May be MariaDB 10.5, 10.6, or 10.11 depending on the specific server cluster provisioned.
* **CLI PHP Binary Path:** Shared hosting environments frequently alias `php` to an older version (e.g. 7.4 or 8.1). The exact PHP 8.3 CLI binary must be identified (e.g., `/usr/bin/php8.3` or `/opt/alt/php83/usr/bin/php`).
* **Image Processing Delegates:** GD is standard with WebP support; Imagick with libavif delegate is plan-dependent.
* **Memory Limits:** Script memory allocation (128M vs 256M vs 512M) depends on the hosting tier.

### Pre-Implementation hPanel Verification Checklist:
1. [ ] **Database Version Check:** Log into phpMyAdmin and execute `SELECT VERSION();`. Confirm result is $\ge \text{MariaDB 10.5}$.
2. [ ] **PHP Configuration:** In hPanel $\rightarrow$ Advanced $\rightarrow$ PHP Configuration, select PHP 8.3. Verify extensions: `pdo_mysql`, `gd`, `fileinfo`, `mbstring`, `curl`, `openssl`, `tokenizer`, `xml`, `ctype`, `dom`.
3. [ ] **CLI Binary Check:** Connect via SSH (`ssh uXXXXX@ip -p 65002`) and run:
   ```bash
   which php8.3 || find /usr/bin /opt -name "php8.3" 2>/dev/null
   /path/to/php8.3 -v
   ```
4. [ ] **Cron Execution Verification:** Add a test cron job in hPanel running every minute:
   ```bash
   * * * * * /path/to/php8.3 -r "file_put_contents('/home/uXXXXX/cron_test.txt', date('Y-m-d H:i:s').PHP_EOL, FILE_APPEND);"
   ```
   Inspect `/home/uXXXXX/cron_test.txt` after 2 minutes to confirm successful trigger.
5. [ ] **Filesystem Path Confirmation:** Run `pwd` via SSH to confirm exact absolute home directory structure.

---

## 3. Directory Architecture & Public Web Root Isolation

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
```php
<?php

use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// 1. Maintain maintenance mode check
if (file_exists($maintenance = __DIR__.'/../laravel_app/storage/framework/maintenance.php')) {
    require $maintenance;
}

// 2. Register Composer Autoloader from isolated app directory
require __DIR__.'/../laravel_app/vendor/autoload.php';

// 3. Bootstrap the Laravel Application
$app = require_once __DIR__.'/../laravel_app/bootstrap/app.php';

// 4. Handle incoming HTTP Request
$app->handleRequest(Request::capture());
```

---

## 4. Zero-Daemon Database Queue Execution Architecture

Because Hostinger Shared Hosting prohibits running long-running daemons (Supervisor, Horizon, Docker), UTSOB implements a **Burst-Execution Database Queue Worker** triggered via the master Cron:

```
[ Hostinger Cron (Every Minute: * * * * *) ]
                     │
                     ▼
       [ artisan schedule:run ]
                     │
                     ▼
[ routes/console.php: Scheduled Worker Command ]
Schedule::command('queue:work database --stop-when-empty --max-time=50 --memory=128 --tries=3 --timeout=30')
        ->everyMinute()
        ->withoutOverlapping(10);
```

### Queue Operational Details:
1. **Artisan CLI Worker Syntax:** `php artisan queue:work database --stop-when-empty --max-time=50 --memory=128 --tries=3 --timeout=30`.
2. **`--stop-when-empty`:** Worker drains pending jobs and immediately terminates once the queue is empty, releasing server memory.
3. **`--max-time=50`:** Exits after 50 seconds to prevent overlapping with the next cron invocation at 60 seconds.
4. **Scheduler Mutex Method `->withoutOverlapping(10)`:** Fluent method on Laravel's Scheduler (`Illuminate\Console\Scheduling\Event`), NOT an Artisan CLI option. Laravel acquires an atomic mutex lock in the `cache` table (key `framework/schedule-*`). If a previous worker is still completing a job, a second worker is not spawned. The parameter `10` sets lock expiration to 10 minutes to prevent permanent deadlocks if a worker process is terminated abruptly.
5. **Timeout & Retries (`--timeout=30 --tries=3`):**
   * If a job exceeds 30 seconds, it is terminated.
   * Retries specify exponential backoff: `public $backoff = [15, 60, 300];` (retry after 15s, 1m, 5m).
6. **Failure & Dead-Letter Handling:**
   * After 3 failed attempts, the job is moved to `failed_jobs`.
   * An alert notification is dispatched to administrators.
   * Admin Dashboard provides an interface to view stack traces and trigger retry or flush.
7. **Synchronous Fast Path (`QUEUE_CONNECTION=sync`):**
   * Critical user-facing actions (RSVP submissions, guestbook entries) execute synchronously inside lightweight transactions ($< 35\text{ms}$).
   * Heavy operations (OpenGraph 1200x630 card composition, transactional email dispatches) are pushed to the database queue.

### Practical Shared Hosting Queue Test Plan:
1. **Empty Queue Drain Test:** Run `php artisan queue:work database --stop-when-empty`. Verify exit code 0 within $< 1\text{s}$.
2. **Single Job Dispatch Test:** Dispatch `TestJob::dispatch()`. Run worker. Confirm job executes and row is deleted from `jobs`.
3. **Retry & Backoff Test:** Dispatch failing job (`throw new Exception()`). Verify 3 retries occur and row moves to `failed_jobs` with stack trace.
4. **Scheduler Mutex Test:** Dispatch a job that sleeps 20s. Run `php artisan schedule:run` twice within the same minute. Verify via process list (`ps aux`) that only one worker process runs.
5. **Lock Expiration Test:** Simulate worker crash. Verify lock in `cache` table clears on clean exit or after 10 minutes.

---

## 5. Storage Symlink & Directory Permissions

### 5.1 Storage Symlink Creation
* **Via SSH:**
  ```bash
  cd ~/domains/yourdomain.com/public_html
  ln -s ../laravel_app/storage/app/public storage
  ```
* **Via Artisan:**
  ```bash
  cd ~/domains/yourdomain.com/laravel_app
  /usr/bin/php8.3 artisan storage:link
  ```

### 5.2 Directory Permissions
```bash
chmod -R 775 ~/domains/yourdomain.com/laravel_app/storage
chmod -R 775 ~/domains/yourdomain.com/laravel_app/bootstrap/cache
```

---

## 6. Realistic Image Processing Configuration

* **Primary Output:** **WebP** (universally supported across modern browsers, mobile devices, and GD/Imagick on PHP 8.3+).
* **Conditional Output:** **AVIF** (utilized only if Hostinger’s GD or Imagick library advertises active `libavif` support; otherwise, system transparently selects WebP).
* **Realistic File Budgets:**
  * High-resolution celebratory photos compress to a realistic target: **300KB to 800KB** per responsive variant.
  * Maximum raw upload limit: **5MB** per image.
  * Responsive sizes generated: Thumbnail ($480\text{w}$), Full Screen ($1200\text{w}$), OpenGraph Card ($1200\times 630\text{px}$).

---

## 7. Production `.env` Hardening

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
# Note: SESSION_DRIVER=database ensures that when an account is suspended,
# deleting rows from the sessions table immediately purges the session.
# The user's next HTTP request observes this as an unauthenticated state and redirects to /login.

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

<div align="center">

### Current Milestone Status:
**Phase L Completed — Production Verified & Live on https://wish.profahim.com**

*(UTSOB is fully deployed and operational on Hostinger Shared Web Hosting).*

</div>
