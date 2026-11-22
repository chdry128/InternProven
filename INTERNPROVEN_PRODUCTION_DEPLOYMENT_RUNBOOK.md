# INTERNPROVEN — PRODUCTION DEPLOYMENT RUNBOOK (HARDENED)

> [!WARNING]
> **STATUS: FOR HUMAN APPROVAL — NOT EXECUTED**  
> Antigravity is operating strictly in a local development environment. Zero live connections, zero SSH sessions, zero remote pushes, and zero production database queries have been or will be executed by the agent. Every command in this runbook is designed for manual, authorized human execution by the designated Release Manager.

**Production Target:** Azure Ubuntu VM (Nginx / PHP 8.2-FPM / MySQL 8.x / Cloudflare Proxy)  
**Production Domain:** `https://internproven.in/`  
**Verified Release Baseline Commit:** `967e6fae78253a55f102726820cb11d808a58dc0`  
**Target Git Branch:** `main`  
**Database Migrations Required:** **NONE (0 migrations)**  
**Realistic Maintenance Window:** 15–30 minutes  

---

## 1. PRE-RELEASE INTEGRITY & ARTIFACT PACKAGING (LOCAL MACHINE)

Before connecting to the production server, the local operator verifies the local codebase and generates a sealed, immutable release tarball:

```bash
# 1. Confirm clean Git status on target commit 967e6fa
git status
git rev-parse HEAD # Must output: 967e6fae78253a55f102726820cb11d808a58dc0

# 2. Run local regression test harnesses
C:\xampp\php\php.exe tests/test_seo_automation.php
C:\xampp\php\php.exe scratch/test_backup_restore_simulation.php

# 3. Compile clean frontend assets
npm run build

# 4. Generate sealed, immutable release artifact
# Strictly excludes .env, credentials, local uploads, logs, tests, and temporary scratch data
tar --exclude='.env*' \
    --exclude='.git*' \
    --exclude='node_modules' \
    --exclude='storage/app/private/*' \
    --exclude='storage/app/public/*' \
    --exclude='storage/logs/*' \
    --exclude='storage/framework/cache/*' \
    --exclude='storage/framework/sessions/*' \
    --exclude='storage/framework/views/*' \
    --exclude='tests' \
    --exclude='scratch' \
    --exclude='*.sql' \
    --exclude='*.sql.gz' \
    --exclude='*.key' \
    --exclude='*.pem' \
    -czf release_seo_phase1_967e6fa.tar.gz .

# Generate deterministic SHA-256 checksum
sha256sum release_seo_phase1_967e6fa.tar.gz > release_seo_phase1_967e6fa.sha256
echo "[+] Local release artifact created: release_seo_phase1_967e6fa.tar.gz"
```

---

## 2. PRODUCTION ACCESS & BACKUP DIRECTORY INITIALIZATION

SSH into the Azure production VM as the authorized deployment operator:

```bash
# 1. Connect via SSH
ssh <DEPLOY_USER>@<production-vm-ip>

# 2. Identify and record active commit
cd /var/www/internproven
PREV_COMMIT=$(git rev-parse HEAD)
echo "[+] Active production commit before release: ${PREV_COMMIT}"

# 3. Create protected backup directory structure owned by the deploy operator
# NOTE: Owned strictly by <DEPLOY_USER> (e.g. azureuser), NOT www-data, with 700 permissions
sudo mkdir -p /var/backups/internproven/db \
              /var/backups/internproven/storage \
              /var/backups/internproven/nginx \
              /var/backups/internproven/build
sudo chown -R <DEPLOY_USER>:<DEPLOY_USER> /var/backups/internproven
sudo chmod -R 700 /var/backups/internproven
```

---

## 3. STEP 1: WRITE QUIESCENCE & MAINTENANCE MODE ACTIVATION

> [!IMPORTANT]
> **QUIESCENCE ENFORCEMENT:** Backups must be taken **only after** entering maintenance mode and stopping queue workers. This guarantees that no user writes or asynchronous jobs alter the database or filesystem during snapshotting.

```bash
# 1. Generate an unpredictable runtime bypass secret (NO hardcoded tokens)
MAINT_BYPASS_SECRET=$(openssl rand -hex 16)

# 2. Activate Laravel maintenance mode
php artisan down --secret="${MAINT_BYPASS_SECRET}" --status=503 --render="errors::503"

if [ $? -ne 0 ]; then
  echo "[-] CRITICAL: Failed to enter maintenance mode. Halting deployment."
  exit 1
fi

echo "[+] Application is in Maintenance Mode."
echo "[+] Operator Bypass URL: https://internproven.in/${MAINT_BYPASS_SECRET}"

# 3. Stop asynchronous queue workers to halt background writes
sudo systemctl stop internproven-worker 2>/dev/null || sudo supervisorctl stop internproven-worker:* 2>/dev/null || php artisan queue:restart

# 4. Verify public traffic receives HTTP 503
curl -s -o /dev/null -w "%{http_code}\n" https://internproven.in/
# Expected: 503
```

---

## 4. STEP 2: PRE-DEPLOYMENT BACKUPS (WITH WRITE QUIESCENCE)

With writes fully halted, create timestamped, transactionally consistent snapshots:

```bash
BACKUP_TIMESTAMP=$(date +%Y%m%d_%H%M%S)

# 1. Snapshot Frontend Build Directory (Enables complete frontend rollback)
tar -czpf /var/backups/internproven/build/internproven_build_pre_${BACKUP_TIMESTAMP}.tar.gz -C /var/www/internproven/public build
chmod 600 /var/backups/internproven/build/internproven_build_pre_${BACKUP_TIMESTAMP}.tar.gz

# 2. Database Snapshot (Standardized Naming: internproven_db_prod_TIMESTAMP.sql.gz)
DB_RAW="/var/backups/internproven/db/internproven_db_prod_${BACKUP_TIMESTAMP}.sql"
DB_GZ="${DB_RAW}.gz"
DB_SHA="${DB_GZ}.sha256"

# Passwords must NEVER be passed as CLI args (-pPassword)
mysqldump --defaults-extra-file=/home/<DEPLOY_USER>/.my-deploy.cnf \
  --single-transaction \
  --quick \
  --routines \
  --triggers \
  internproven_db > "${DB_RAW}"

if [ $? -ne 0 ] || [ ! -s "${DB_RAW}" ]; then
  echo "[-] CRITICAL: mysqldump failed or produced empty file. Halting deployment."
  php artisan up # Abort and resume service
  exit 1
fi

gzip -9 "${DB_RAW}"
sha256sum "${DB_GZ}" > "${DB_SHA}"
chmod 600 "${DB_GZ}" "${DB_SHA}"
echo "[+] Database backup verified: ${DB_GZ}"

# 3. Storage Snapshot (Standardized Naming: internproven_storage_prod_TIMESTAMP.tar.gz)
STORAGE_GZ="/var/backups/internproven/storage/internproven_storage_prod_${BACKUP_TIMESTAMP}.tar.gz"
STORAGE_SHA="${STORAGE_GZ}.sha256"

# Architecture B (In-Place) or Architecture A (Shared):
STORAGE_DIR="/var/www/internproven/storage"
tar -czpf "${STORAGE_GZ}" -C "${STORAGE_DIR}" app/private app/public

if [ $? -ne 0 ] || [ ! -s "${STORAGE_GZ}" ]; then
  echo "[-] CRITICAL: Storage backup failed. Halting deployment."
  php artisan up
  exit 1
fi

sha256sum "${STORAGE_GZ}" > "${STORAGE_SHA}"
chmod 600 "${STORAGE_GZ}" "${STORAGE_SHA}"
echo "[+] Storage backup verified: ${STORAGE_GZ}"
```

---

## 5. STEP 3: CODE DEPLOYMENT & LARAVEL OPTIMIZATION

### Path A: Atomic Release Structure (Recommended)
```bash
RELEASE_ID="release_${BACKUP_TIMESTAMP}"
RELEASE_DIR="/var/www/internproven/releases/${RELEASE_ID}"

mkdir -p "${RELEASE_DIR}"
# Extract verified release artifact
tar -xzf /tmp/release_seo_phase1_967e6fa.tar.gz -C "${RELEASE_DIR}"

# Symlink persistent shared resources
ln -s /var/www/internproven/shared/.env "${RELEASE_DIR}/.env"
rm -rf "${RELEASE_DIR}/storage"
ln -s /var/www/internproven/shared/storage "${RELEASE_DIR}/storage"

cd "${RELEASE_DIR}"
composer install --no-dev --optimize-autoloader --no-interaction
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan sitemap:generate

# Atomic switch
ln -nfs "${RELEASE_DIR}" /var/www/internproven/current
```

### Path B: In-Place Deployment (Direct VM Worktree)
> [!IMPORTANT]
> **NO MOVING TIP:** Never run `git pull origin main`. Check out the exact reviewed commit hash.

```bash
cd /var/www/internproven

# 1. Fetch and checkout EXACT reviewed commit hash
git fetch origin main
git checkout 967e6fae78253a55f102726820cb11d808a58dc0

# Verify active commit
DEPLOYED_COMMIT=$(git rev-parse HEAD)
if [ "${DEPLOYED_COMMIT}" != "967e6fae78253a55f102726820cb11d808a58dc0" ]; then
  echo "[-] CRITICAL: Deployed commit does not match reviewed commit 967e6fa! Aborting."
  git checkout "${PREV_COMMIT}"
  php artisan up
  exit 1
fi
echo "[+] Active commit verified: ${DEPLOYED_COMMIT}"

# 2. Update Composer autoloader
composer install --no-dev --optimize-autoloader --no-interaction

# 3. Synchronize pre-built frontend build assets
# Transfer local public/build/ to avoid memory exhaustion on 1-2GB RAM VM
# scp -r public/build/ <DEPLOY_USER>@<production-vm-ip>:/var/www/internproven/public/

# Verify manifest exists
if [ ! -f "public/build/manifest.json" ]; then
  echo "[-] CRITICAL: public/build/manifest.json is missing!"
  exit 1
fi

# 4. Flush and rebuild Laravel performance caches
php artisan config:clear
php artisan route:clear
php artisan view:clear

php artisan config:cache
php artisan route:cache
php artisan view:cache

# 5. Generate production XML sitemap and robots.txt
php artisan sitemap:generate
```

---

## 6. STEP 4: LEAST-PRIVILEGE PERMISSIONS MATRIX ENFORCEMENT

Replace dangerous blanket `chown -R www-data` and `chmod -R 775` with this least-privilege matrix:

```bash
cd /var/www/internproven

# 1. Application Source Code: Owned by deploy user, readable by web server group
sudo chown -R <DEPLOY_USER>:<WEB_GROUP> /var/www/internproven
sudo find /var/www/internproven -type d -exec chmod 755 {} +
sudo find /var/www/internproven -type f -exec chmod 644 {} +

# 2. Environment Configuration: Read-only to web group, world has ZERO permissions
sudo chmod 640 .env

# 3. Executable Artisan CLI
sudo chmod 750 artisan

# 4. Bootstrap Cache: Writable by PHP-FPM and deploy user for caching
sudo chmod -R 775 bootstrap/cache
sudo find bootstrap/cache -type f -exec chmod 664 {} +

# 5. Storage Framework & Logs: Writable by PHP-FPM and deploy user
sudo chmod -R 775 storage/framework storage/logs
sudo find storage/framework storage/logs -type f -exec chmod 664 {} +

# 6. Storage Private (Confidential Student Records): RESTRICTED
# NO world access. Writable only by PHP-FPM and deploy user.
sudo chmod -R 770 storage/app/private
sudo find storage/app/private -type f -exec chmod 660 {} +

# 7. Storage Public (Symlinked Assets): Standard public read
sudo chmod -R 775 storage/app/public
sudo find storage/app/public -type f -exec chmod 664 {} +

# 8. Web Root Static Sitemap & Robots: Read-only to web server
sudo chmod 644 public/robots.txt public/sitemap.xml
```

---

## 7. STEP 5: NGINX CONFIGURATION & HEADER DEDUPLICATION

Before editing Nginx configuration, create an explicit timestamped backup:

```bash
NGINX_CONF="/etc/nginx/sites-available/internproven"
NGINX_BACKUP="/var/backups/internproven/nginx/internproven_nginx_${BACKUP_TIMESTAMP}.conf"

# 1. Backup current active Nginx configuration
sudo cp "${NGINX_CONF}" "${NGINX_BACKUP}"
sudo chmod 600 "${NGINX_BACKUP}"

# 2. Edit Nginx configuration to add WWW 301 and remove duplicate headers
# A. Add canonical 301 redirect server block:
# server {
#     listen 80;
#     listen 443 ssl http2;
#     server_name www.internproven.in;
#     return 301 https://internproven.in$request_uri;
# }
#
# B. In primary internproven.in server block:
# Ensure duplicate security headers are commented out (Laravel middleware manages them):
# # add_header X-Frame-Options "SAMEORIGIN" always;
# # add_header X-Content-Type-Options "nosniff" always;

# 3. Test Nginx syntax
sudo nginx -t

# 4. Automated Recovery on syntax error
if [ $? -ne 0 ]; then
  echo "[-] CRITICAL: Nginx syntax check failed! Reverting to timestamped backup..."
  sudo cp "${NGINX_BACKUP}" "${NGINX_CONF}"
  sudo nginx -t
  exit 1
fi

# 5. Reload services cleanly
sudo systemctl reload nginx
sudo systemctl reload php8.2-fpm
```

---

## 8. STEP 6: VERIFY UNDER MAINTENANCE, BRING ONLINE & RESUME WORKERS

```bash
# 1. Verify health using maintenance bypass cookie / URL
# Open browser and visit: https://internproven.in/${MAINT_BYPASS_SECRET}
# Confirm homepage, login, and catalog load cleanly.

# 2. Deactivate maintenance mode
php artisan up

# 3. Restart queue workers
sudo systemctl start internproven-worker 2>/dev/null || sudo supervisorctl start internproven-worker:* 2>/dev/null

# 4. Immediate Live Verification
curl -sI https://internproven.in/ | grep -E "HTTP/|canonical|x-frame-options"
curl -sI https://www.internproven.in/ | grep -E "HTTP/|Location:"
curl -s https://internproven.in/robots.txt | grep "Sitemap:"
curl -s https://internproven.in/sitemap.xml | grep -c "<loc>"
```
