# nexteck365

**Nexteck365** is a production-ready, multi-tenant AI-Powered Lead Generation, Lead Scoring, and Cold Email Automation SaaS CRM built with Laravel 12, MySQL, Bootstrap 5, and OpenAI.

---

## Key Modules & Capabilities

1. **Multi-Tenant Architecture**:
   - Strict data isolation using `business_id` scopes and `BelongsToTenant` trait.
   - Dual-role authentication: **Super Admin** (global management) and **Business Admin** (tenant-isolated dashboard).
2. **AI Lead Scoring (OpenAI)**:
   - Evaluates prospect compatibility against the business profile and target audience.
   - Generates calibrated 0-100 scores, category tiers (Hot, Warm, Medium, Low), detailed reasoning, and opportunities.
3. **Automated 4-Touch Email Sequences**:
   - Automated multi-touch sequences (Day 1 Intro, Day 5 Follow-up, Day 9 Value Prop, Day 14 Final Follow-up).
   - Real-time email delivery, pixel open tracking, click tracking, and automated unsubscribe suppression.
   - Smart AI reply classification (Interested, Not Interested, Meeting Requested, Unsubscribe) that automatically halts sequences upon reply.
4. **Date-Wise Blog Management**:
   - Rich text editor with Quill.js, manual entry, or one-click OpenAI article generator.
   - Featured image upload/generation and manual website posting verification tracking (`is_posted_on_website`).
5. **Multi-Platform Daily Social Media Planner**:
   - Daily date-wise social planner supporting **Instagram**, **Facebook**, **LinkedIn**, and **TikTok**.
   - OpenAI generator for hooks, captions with emojis, trending hashtags, and creative artwork.
   - Per-platform independent publication tracking flags (`[Insta Done]`, `[FB Done]`, `[LinkedIn Done]`, `[TikTok Done]`).
6. **Modern Clean SaaS UI**:
   - High-contrast white SaaS dashboard design with Google's **Plus Jakarta Sans** typography.
   - Smooth fixed sidebar with mousewheel scrolling and expand/collapse toggle with auto-hover.

---

## Server Requirements

- **PHP**: >= 8.2
- **MySQL / MariaDB**: >= 5.7 / >= 10.3
- **PHP Extensions**: `BCMath`, `Ctype`, `cURL`, `DOM`, `Fileinfo`, `JSON`, `Mbstring`, `OpenSSL`, `PCRE`, `PDO`, `pdo_mysql`, `Tokenizer`, `XML`
- **Apache / Nginx** with `mod_rewrite` enabled

---

## cPanel Deployment & Configuration Guide

### Step 1: Upload Files to cPanel
1. In cPanel **File Manager**, upload the project zip file or clone the Git repository into your account directory (e.g. `/home/username/nexteck365`).
2. Point your cPanel domain's Document Root to the project's **`public`** directory:
   - Example Document Root: `/home/username/nexteck365/public` (or move contents of `public/` to `public_html/` and update `index.php`).

### Step 2: Configure Environment (`.env`)
1. Create or edit your `.env` file in the project root:
   ```env
   APP_NAME="Nexteck365"
   APP_ENV=production
   APP_KEY=base64:...
   APP_DEBUG=false
   APP_URL=https://yourdomain.com

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=your_cpanel_dbname
   DB_USERNAME=your_cpanel_dbuser
   DB_PASSWORD=your_cpanel_dbpassword

   OPENAI_API_KEY=your_openai_api_key_here
   OPENAI_MODEL=gpt-4o-mini
   ```

### Step 3: Run Setup via Browser (No SSH Required!)
If you do not have SSH terminal access in cPanel, visit the built-in **Web Setup Wizard** in your browser:

👉 **`https://yourdomain.com/cpanel-setup`**

From this page, you can execute all required Artisan commands in one click:
- **⚡ Run Migrate & Seed**: Creates all database tables and inserts Super Admin & demo businesses.
- **Link Storage Folder**: Runs `storage:link` so uploaded media and avatars work publicly.
- **Generate Secret Key**: Sets `APP_KEY` if not present.
- **Clear & Optimize Cache**: Caches routes and configuration for maximum speed.

#### Direct URL Shortcuts for cPanel:
- `https://yourdomain.com/cpanel-setup/migrate-seed` (Migrate & Seed all in one)
- `https://yourdomain.com/cpanel-setup/migrate` (Migrations only)
- `https://yourdomain.com/cpanel-setup/seed` (Seeders only)
- `https://yourdomain.com/cpanel-setup/storage-link` (Create public storage symlink)
- `https://yourdomain.com/cpanel-setup/clear-cache` (Clear all cached configuration)
- `https://yourdomain.com/cpanel-setup/optimize` (Cache for production speed)

---

### Step 4: Configure cPanel Cron Job
To automate outbound email sequences, track email replies, and process background AI scoring:
1. In cPanel, navigate to **Cron Jobs**.
2. Select **Once Per Minute** (`* * * * *`).
3. Set the command:
   ```bash
   * * * * * cd /home/username/nexteck365 && php artisan schedule:run >> /dev/null 2>&1
   ```
*(Replace `/home/username/nexteck365` with your actual cPanel file path).*

---

## Default Login Credentials

After seeding, the following accounts are immediately available:

| Role | Email | Password | Access Level |
| :--- | :--- | :--- | :--- |
| **Super Admin** | `admin@nexteck365.com` | `password123` | Complete platform control, all businesses, system settings |
| **Business Admin #1** | `admin@cloudsphere.io` | `password123` | CloudSphere Solutions isolated workspace |
| **Business Admin #2** | `admin@apexgrowth.com` | `password123` | Apex B2B Growth Engine isolated workspace |

---

## Local Development Quickstart

```bash
# 1. Clone the repository
git clone https://github.com/infoharry99/nexteck365.git
cd nexteck365

# 2. Install dependencies
composer install

# 3. Environment configuration
cp .env.example .env
php artisan key:generate

# 4. Migrate and Seed Database
php artisan migrate --seed

# 5. Create storage link
php artisan storage:link

# 6. Run test suite
php artisan test

# 7. Start local development server
php artisan serve
```

---

## License

Nexteck365 is proprietary commercial software. All rights reserved.
