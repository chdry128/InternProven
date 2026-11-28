# INTERNPROVEN — PHASE 15 PRODUCTION MIGRATION & ROLLBACK PLAN
**Standard Operating Procedure for Controlled Staging & Production Deployment**

- **Date:** November 24, 2026
- **Target Platform:** InternProven (`https://internproven.in/`)
- **Target Infrastructure:** Azure Ubuntu VM (`172.198.58.62`) — Path: `/var/www/pathway`
- **Execution Authority:** Antigravity Autonomous Systems Directorate
- **Status:** **PROPOSED SPECIFICATION ONLY — NO REMOTE EXECUTION UNDERTAKEN**

---

## 1. Pre-Deployment Backup Protocol

Prior to deploying any application code, templates, or database updates, complete snapshots must be captured under write quiescence:

### Step 1.1: Quiesce Application Writes
Activate Laravel maintenance mode with an administrative bypass secret:
```bash
php artisan down --secret="internproven-staging-deploy-202611" --render="errors.503"
supervisorctl stop pathway-worker:*
```

### Step 1.2: Production Database Backup
Execute a full mysqldump with single-transaction, routine, and trigger preservation:
```bash
BACKUP_DATE=$(date +%Y%m%d_%H%M%S)
mkdir -p /var/backups/internproven/db
mysqldump -u pathway_user -p --single-transaction --routines --triggers --quick --lock-tables=false pathway_db | gzip > /var/backups/internproven/db/pathway_db_pre_release_${BACKUP_DATE}.sql.gz
sha256sum /var/backups/internproven/db/pathway_db_pre_release_${BACKUP_DATE}.sql.gz > /var/backups/internproven/db/pathway_db_pre_release_${BACKUP_DATE}.sql.gz.sha256
chmod 600 /var/backups/internproven/db/pathway_db_pre_release_${BACKUP_DATE}.sql.gz*
```

### Step 1.3: Verify Backup Restorability
Verify database backup gzip integrity without altering production tables:
```bash
gzip -t /var/backups/internproven/db/pathway_db_pre_release_${BACKUP_DATE}.sql.gz && echo "DATABASE BACKUP GZIP OK"
```

### Step 1.4: Persistent Storage Backup
Backup all existing private deliverables, student submission attachments, and offer letters:
```bash
mkdir -p /var/backups/internproven/storage
tar -czf /var/backups/internproven/storage/storage_private_${BACKUP_DATE}.tar.gz -C /var/www/pathway/storage/app private/
sha256sum /var/backups/internproven/storage/storage_private_${BACKUP_DATE}.tar.gz > /var/backups/internproven/storage/storage_private_${BACKUP_DATE}.tar.gz.sha256
chmod 600 /var/backups/internproven/storage/storage_private_${BACKUP_DATE}.tar.gz*
```

### Step 1.5: Current Codebase Snapshot
Create an archive of the active deployment directory:
```bash
mkdir -p /var/backups/internproven/code
tar -czf /var/backups/internproven/code/code_pre_release_${BACKUP_DATE}.tar.gz -C /var/www pathway/
```

---

## 2. Exact Deployment Execution Order

Follow this strict linear sequence during the deployment window:

```mermaid
flowchart TD
    A["1. Enter Maintenance Mode"] --> B["2. Verify Backups"]
    B --> C["3. Upload Release Bundles"]
    C --> D["4. Extract Application Code"]
    D --> E["5. Extract Storage Templates"]
    E --> F["6. Enforce Ownership & Permissions"]
    F --> G["7. Execute Non-Destructive Data Migration"]
    G --> H["8. Clear & Warm Laravel Caches"]
    H --> I["9. Restart Queue Workers"]
    I --> J["10. Execute Automated Smoke Tests"]
    J --> K{"Smoke Tests Pass?"}
    K -- Yes --> L["11. Lift Maintenance Mode (php artisan up)"]
    K -- No --> M["Execute Emergency Rollback Protocol"]
```

### Step-by-Step Commands:
1. **Upload Release Bundles to Host:**
   - Application archive: `release_app_v2.tar.gz`
   - Templates archive: `release_storage_templates.tar.gz`
   - Verify SHA-256 checksums match local build.
2. **Extract Application Code:**
   ```bash
   tar -xzf /tmp/release_app_v2.tar.gz -C /var/www/pathway/
   ```
3. **Extract Storage Starter Templates:**
   ```bash
   mkdir -p /var/www/pathway/storage/app/templates
   tar -xzf /tmp/release_storage_templates.tar.gz -C /var/www/pathway/storage/app/templates/
   ```
4. **Enforce File Ownership & Permissions:**
   ```bash
   chown -R azureuser:www-data /var/www/pathway
   find /var/www/pathway -type d -exec chmod 755 {} \;
   find /var/www/pathway -type f -exec chmod 644 {} \;
   chmod 640 /var/www/pathway/.env
   chmod 750 /var/www/pathway/artisan
   chmod -R 770 /var/www/pathway/storage/app/private
   chmod -R 775 /var/www/pathway/storage/app/public /var/www/pathway/storage/framework /var/www/pathway/storage/logs
   ```
5. **Verify Composer Classmap & Package Discovery:**
   ```bash
   composer dump-autoload --optimize --no-dev
   php artisan package:discover --ansi
   ```
6. **Execute Non-Destructive Curriculum Data Migration:**
   ```bash
   php artisan migrate --force
   ```
7. **Perform Offer Letter Backfill Dry Run:**
   ```bash
   php artisan offer-letters:backfill --dry-run
   ```
   If unissued historical enrollments are found:
   ```bash
   php artisan offer-letters:backfill
   ```
8. **Clear & Rebuild Laravel Caches:**
   ```bash
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   php artisan sitemap:generate
   ```
9. **Restart Queue Workers & Web Services:**
   ```bash
   supervisorctl restart pathway-worker:*
   systemctl reload php8.3-fpm
   systemctl reload nginx
   ```
10. **Execute Live Smoke Tests via Bypass URL:**
    Access `https://internproven.in/?internproven-staging-deploy-202611` and run the verification checklist.
11. **Lift Maintenance Mode:**
    ```bash
    php artisan up
    ```

---

## 3. Post-Deployment Smoke Test Protocol

Before opening the platform to public users, execute these 15 edge verification tests:

| # | Test Target | Verification Action | Expected Result |
| :-: | :--- | :--- | :--- |
| **1** | Homepage | `curl -I https://internproven.in/` | `HTTP/1.1 200 OK` |
| **2** | Catalog (All) | `curl -s https://internproven.in/explore?tier=all` | Exactly 12 programs present |
| **3** | Catalog (Junior) | `curl -s https://internproven.in/explore?tier=junior` | Exactly 3 programs present (Bio, Env, Math) |
| **4** | Catalog (Bachelor)| `curl -s https://internproven.in/explore?tier=bachelor` | Exactly 9 programs present |
| **5** | Draft Isolation | `curl -I https://internproven.in/internships/testing` | `HTTP/1.1 404 Not Found` |
| **6** | Program Detail | `curl -s https://internproven.in/internships/mathematics-data-analytics` | Renders 1,295-char overview & HIA details |
| **7** | Syllabus View | `curl -s https://internproven.in/internships/web-development-internship/syllabus` | Lists 10 tasks, 60 passing score, 100-pt rubrics |
| **8** | Template Download | `curl -I https://internproven.in/tasks/templates/Himalayan_Organic_Teas_Client_Brief.pdf` | `HTTP/1.1 200 OK` (binary stream, size ~5.5 KB) |
| **9** | Student Workspace | Authenticate as test student, visit `/tasks` | Renders `SubmissionFormUniversal` without JS errors |
| **10** | Student Submission| Submit test payload on Task 1 | Transitions to `pending_review` |
| **11** | Admin Review | Authenticate as admin, evaluate Task 1 | Rubric criteria save cleanly, total score calculated |
| **12** | Sequential Unlock | Check Task 2 status after passing score | Task 2 automatically unlocked |
| **13** | Offer Letter PDF | Download student offer letter PDF | Generates valid PDF > 10 KB with QR code |
| **14** | XML Sitemap | `curl -s https://internproven.in/sitemap.xml` | Valid XML containing 12 programs & syllabi |
| **15** | Material Symbols | Verify browser console on mobile drawer | 0 missing icons, 0 tofu characters |

---

## 4. Emergency Rollback Protocol

### Rollback Decision Triggers
Initiate immediate rollback if ANY of the following occur:
1. `php artisan migrate --force` throws an unrecoverable database exception.
2. Web requests return HTTP 500 across core routes (`/explore`, `/tasks`, `/login`).
3. Student submissions throw fatal TypeScript runtime errors due to component bundle failure.
4. Database integrity checks show corrupted or deleted historical submissions.

### Non-Destructive Code Rollback (Preserves New Submissions)
> [!IMPORTANT]
> **DO NOT restore the entire database snapshot if students or testers have submitted work during or immediately prior to the deployment.**  
> A full database restore would wipe out legitimate student records. Roll back the application code and storage first:

```bash
# 1. Quiesce
php artisan down --secret="internproven-rollback"
supervisorctl stop pathway-worker:*

# 2. Revert Application Code to Pre-Release Snapshot
tar -xzf /var/backups/internproven/code/code_pre_release_${BACKUP_DATE}.tar.gz -C /var/www/

# 3. Enforce Permissions
chown -R azureuser:www-data /var/www/pathway
chmod -R 770 /var/www/pathway/storage/app/private

# 4. Clear Caches
php artisan config:clear
php artisan route:clear
php artisan view:clear

# 5. Restart Services
supervisorctl start pathway-worker:*
systemctl reload php8.3-fpm
systemctl reload nginx

# 6. Lift Maintenance Mode
php artisan up
```

### Full Disaster Recovery (Database & Code Restoration)
If the database structure itself suffered unrecoverable schema corruption:
```bash
# Drop corrupted database and recreate
mysql -u pathway_user -p -e "DROP DATABASE pathway_db; CREATE DATABASE pathway_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# Restore pre-deployment database snapshot
gunzip < /var/backups/internproven/db/pathway_db_pre_release_${BACKUP_DATE}.sql.gz | mysql -u pathway_user -p pathway_db

# Restore private storage
tar -xzf /var/backups/internproven/storage/storage_private_${BACKUP_DATE}.tar.gz -C /var/www/pathway/storage/app/
```
