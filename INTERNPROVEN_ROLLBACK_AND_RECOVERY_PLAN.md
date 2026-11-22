# INTERNPROVEN — ROLLBACK & DISASTER RECOVERY PLAN (HARDENED)

> [!WARNING]
> **CRITICAL PRODUCTION SAFETY RULE**  
> Never execute `git reset --hard HEAD~1` on a production server. This destroys untracked runtime configurations, invalidates compiled assets, leaves stale bytecode in OPcache, and disrupts active deployment history. Follow the surgical recovery protocols below.

**Project:** InternProven (`https://internproven.in/`)  
**Production Domain:** `https://internproven.in/`  
**Verified Baseline Commit:** `967e6fae78253a55f102726820cb11d808a58dc0`  
**Realistic Rollback RTO:** 15–30 minutes  
**Rollback Authority:** Release Manager / Lead DevOps Engineer  

---

## 1. ROLLBACK DECISION TREE

```
                                  [INCIDENT DETECTED]
                                           │
             ┌─────────────────────────────┼─────────────────────────────┐
             ▼                             ▼                             ▼
    [CASE A: Code Failure]       [CASE B: Frontend Failure]    [CASE C: Nginx Failure]
    • Checkout PREV_COMMIT       • Restore build_pre archive   • Restore timestamped conf
    • Restore build_pre archive  • Rebuild view cache          • sudo nginx -t
    • Rebuild all caches         • Reload web server           • sudo systemctl reload nginx
    • Reload PHP-FPM (OPcache)   • NO DB RESTORE               • NO DB RESTORE
    • NO DB RESTORE              •                             •
             │                             │                             │
             └─────────────────────────────┼─────────────────────────────┘
                                           │
             ┌─────────────────────────────┴─────────────────────────────┐
             ▼                                                           ▼
    [CASE D: DB Corruption]                                     [CASE E: Storage Loss]
    • STOP: Assess scope                                        • Restore storage_prod archive
    • Formal human approval                                     • Re-link storage/app/
    • Restore internproven_db_prod                              • Verify chmod 770 / chown
    • Note post-backup data loss                                • Recheck download routes
```

---

## 2. EMERGENCY ROLLBACK PROCEDURES

### 2.1 Entering Rollback Maintenance Mode
If fatal runtime exceptions occur, isolate public traffic immediately:
```bash
ROLLBACK_SECRET=$(openssl rand -hex 16)
php artisan down --secret="${ROLLBACK_SECRET}" --status=503 --render="errors::503"
echo "[!] Application isolated. Operator bypass URL: https://internproven.in/${ROLLBACK_SECRET}"

# Pause queue workers
sudo systemctl stop internproven-worker 2>/dev/null || sudo supervisorctl stop internproven-worker:* 2>/dev/null
```

---

### CASE A: Complete Application Release Rollback (Backend + Frontend)
**Objective:** Restore the exact previous backend commit AND matching frontend build artifact without modifying database records.

```bash
cd /var/www/internproven

# 1. Checkout the verified previous commit recorded in Step 2 of the Runbook
git checkout ${PREV_COMMIT}

# 2. Restore matching previous frontend build artifact
BUILD_BACKUP="/var/backups/internproven/build/internproven_build_pre_${BACKUP_TIMESTAMP}.tar.gz"
if [ -f "${BUILD_BACKUP}" ]; then
  rm -rf public/build
  tar -xzpf "${BUILD_BACKUP}" -C /var/www/internproven/public/
  echo "[+] Matching frontend build artifact restored."
else
  echo "[!] Warning: Pre-release build snapshot not found. Rebuilding from lockfile..."
  npm ci --prefer-offline --no-audit && npm run build
fi

# 3. Refresh Composer autoloader
composer install --no-dev --optimize-autoloader --no-interaction

# 4. Flush and rebuild Laravel performance caches
php artisan config:clear
php artisan route:clear
php artisan view:clear

php artisan config:cache
php artisan route:cache
php artisan view:cache

# 5. Reload PHP-FPM to flush stale OPcache bytecode
sudo systemctl reload php8.2-fpm

# 6. Bring application back online and resume workers
php artisan up
sudo systemctl start internproven-worker 2>/dev/null || sudo supervisorctl start internproven-worker:* 2>/dev/null

# 7. Execute immediate smoke test
curl -sI https://internproven.in/ | grep "HTTP/"
```
> [!NOTE]
> **Data Integrity:** Because zero database migrations were introduced in Phase 1, the previous application code is 100% backward compatible with the live database. No database rollback is required.

---

### CASE B: Front-End Asset Failure (Vite Hydration Errors / CSS Breakage)
**Objective:** Restore previous compiled assets without touching backend code or database.

```bash
cd /var/www/internproven

BUILD_BACKUP="/var/backups/internproven/build/internproven_build_pre_${BACKUP_TIMESTAMP}.tar.gz"
rm -rf public/build
tar -xzpf "${BUILD_BACKUP}" -C /var/www/internproven/public/

# Flush compiled views
php artisan view:clear
php artisan view:cache

sudo systemctl reload nginx
test -f public/build/manifest.json && echo "[+] Front-end build restored successfully."
```

---

### CASE C: Nginx Configuration Failure (Syntax Error / Redirect Loops)
**Objective:** Revert to the timestamped backup created immediately before Nginx modification.

```bash
NGINX_CONF="/etc/nginx/sites-available/internproven"
NGINX_BACKUP="/var/backups/internproven/nginx/internproven_nginx_${BACKUP_TIMESTAMP}.conf"

if [ -f "${NGINX_BACKUP}" ]; then
  sudo cp "${NGINX_BACKUP}" "${NGINX_CONF}"
  sudo nginx -t
  if [ $? -eq 0 ]; then
    sudo systemctl reload nginx
    echo "[+] Nginx configuration successfully rolled back."
  else
    echo "[-] CRITICAL: Rolled back Nginx configuration has syntax errors!"
    exit 1
  fi
else
  echo "[-] CRITICAL: Timestamped Nginx backup not found at ${NGINX_BACKUP}!"
  exit 1
fi
```

---

### CASE D: Database Corruption Incident (Catastrophic Data Loss Only)
> [!CAUTION]
> **DATA LOSS WARNING:** Restoring the database snapshot will overwrite all student accounts, enrollments, and task submissions created between the backup timestamp and the restore moment. Execute ONLY when data corruption is proven and approved by the Release Manager.

```bash
# 1. Maintain application isolation
php artisan down --secret="${ROLLBACK_SECRET}" --status=503

# 2. Verify pre-deployment backup checksum
DB_BACKUP_DIR="/var/backups/internproven/db"
cd "${DB_BACKUP_DIR}"

DB_FILE="internproven_db_prod_${BACKUP_TIMESTAMP}.sql.gz"
DB_SHA="${DB_FILE}.sha256"

sha256sum -c "${DB_SHA}"
if [ $? -ne 0 ]; then
  echo "[-] Checksum mismatch! Corrupt backup file. Aborting."
  exit 1
fi

# 3. Decompress and restore database
gunzip -k "${DB_FILE}"
mysql --defaults-extra-file=/home/<DEPLOY_USER>/.my-deploy.cnf internproven_db < "internproven_db_prod_${BACKUP_TIMESTAMP}.sql"

# Clean up uncompressed SQL file
rm -f "internproven_db_prod_${BACKUP_TIMESTAMP}.sql"

# 4. Flush cache
cd /var/www/internproven
php artisan cache:clear

# 5. Bring application up and resume workers
php artisan up
sudo systemctl start internproven-worker 2>/dev/null

echo "[!] DATABASE RESTORATION COMPLETE. A post-incident review must be filed immediately."
```

---

### CASE E: Uploaded Storage Corruption (Deliverables or Certificates)
**Objective:** Restore private or public storage files without affecting source code or database.

```bash
STORAGE_BACKUP="/var/backups/internproven/storage/internproven_storage_prod_${BACKUP_TIMESTAMP}.tar.gz"
STORAGE_SHA="${STORAGE_BACKUP}.sha256"

# 1. Verify storage archive checksum
sha256sum -c "${STORAGE_SHA}"
if [ $? -ne 0 ]; then
  echo "[-] Storage backup checksum mismatch! Aborting."
  exit 1
fi

# 2. Extract into storage root
STORAGE_ROOT="/var/www/internproven/storage"
tar -xzpf "${STORAGE_BACKUP}" -C "${STORAGE_ROOT}/"

# 3. Re-enforce least-privilege permissions
sudo chown -R <DEPLOY_USER>:<WEB_GROUP> "${STORAGE_ROOT}"
sudo chmod -R 770 "${STORAGE_ROOT}/app/private"
sudo chmod -R 775 "${STORAGE_ROOT}/app/public"
sudo find "${STORAGE_ROOT}/app/private" -type f -exec chmod 660 {} +
sudo find "${STORAGE_ROOT}/app/public" -type f -exec chmod 664 {} +

# 4. Ensure public storage symlink is intact
cd /var/www/internproven
php artisan storage:link
```

---

## 3. POST-ROLLBACK VALIDATION CHECKLIST

Following any rollback execution, run these mandatory checks before signing off:

- [ ] **HTTP Status:** `curl -sI https://internproven.in/` returns `HTTP/2 200`.
- [ ] **Authentication:** Test student login at `https://internproven.in/login`.
- [ ] **Student Dashboard:** Access `/dashboard` and verify course enrollment cards render.
- [ ] **Admin Portal:** Access `/admin` and confirm navigation functions.
- [ ] **Offer Letter Access:** Verify `/offer-letters/{id}/download` serves student PDF securely.
- [ ] **Public Verification:** Verify `/verify/{credential_id}` resolves without error.
- [ ] **Log Inspection:** Run `tail -n 50 /var/www/internproven/storage/logs/laravel.log` to confirm zero unhandled fatal exceptions.
