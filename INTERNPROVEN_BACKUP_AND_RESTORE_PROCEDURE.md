# INTERNPROVEN — BACKUP AND RESTORE PROCEDURE & SIMULATION AUDIT (HARDENED)

**Project:** InternProven (`https://internproven.in/`)  
**Workspace:** `D:\internshipProject`  
**Classification:** Production Infrastructure, Backup & Disaster Recovery Standard  
**Revision:** Hardened Release Baseline (Quiescence & Filename Standardization)  
**Date:** 2026-11-22  

---

## 1. REASSESSED RECOVERY OBJECTIVES (RTO & RPO)

Previous documentation claimed an "RTO under 5 minutes" and "zero data loss" based solely on a small local database test. An objective, evidence-based assessment separates measured local benchmarks from production estimates:

| Metric | Measured Benchmark (Local Sandbox) | Realistic Production Target | Critical Assumptions & Evidence Gap |
| :--- | :---: | :---: | :--- |
| **Recovery Point Objective (RPO)** | **0 Data Loss** (verified in isolation) | **0 to 15 Minutes** (conditional on quiescence) | **Quiescence Prerequisite:** RPO approaches 0 only if web traffic, queue workers, and scheduler jobs are fully paused prior to snapshotting. If an emergency rollback to pre-release snapshot occurs after post-deployment testing, RPO is equal to the duration of the deployment window (any transactions during that window are rolled back). |
| **Recovery Time Objective (RTO)** | **0.563s** backup / **0.630s** restore (1.43 MB) | **15 to 30 Minutes** | **Production Scale Unknown:** Production database size, network transfer latency, and Azure VM disk I/O are unmeasured. 15–30 minutes realistically covers incident detection, decision tree approval, checksum verification, decompression, database restore, cache rebuilding, and human smoke testing. |

---

## 2. STANDARDIZED BACKUP FILENAME CONVENTION

To eliminate cross-document naming discrepancies (e.g. `internproven_prod_...` vs `db_prod_...`), the following deterministic convention is standardized across all backup, verification, rollback, and restoration scripts:

| Component | Standardized Filename Pattern | Example Filename |
| :--- | :--- | :--- |
| **Database Raw Dump** | `internproven_db_prod_${BACKUP_TIMESTAMP}.sql` | `internproven_db_prod_20261122_163000.sql` |
| **Database Compressed** | `internproven_db_prod_${BACKUP_TIMESTAMP}.sql.gz` | `internproven_db_prod_20261122_163000.sql.gz` |
| **Database Checksum** | `internproven_db_prod_${BACKUP_TIMESTAMP}.sql.gz.sha256` | `internproven_db_prod_20261122_163000.sql.gz.sha256` |
| **Storage Compressed** | `internproven_storage_prod_${BACKUP_TIMESTAMP}.tar.gz` | `internproven_storage_prod_20261122_163000.tar.gz` |
| **Storage Checksum** | `internproven_storage_prod_${BACKUP_TIMESTAMP}.tar.gz.sha256` | `internproven_storage_prod_20261122_163000.tar.gz.sha256` |
| **Nginx Config Backup** | `internproven_nginx_${BACKUP_TIMESTAMP}.conf` | `internproven_nginx_20261122_163000.conf` |
| **Frontend Build Snapshot**| `internproven_build_pre_${BACKUP_TIMESTAMP}.tar.gz` | `internproven_build_pre_20261122_163000.tar.gz` |

---

## 3. BACKUP DIRECTORY OWNERSHIP & SECURITY ARCHITECTURE

### 3.1 Ownership Model
- **Backup Directory:** `/var/backups/internproven/` (and subdirectories `/db`, `/storage`, `/nginx`, `/build`).
- **Owner & Group:** Owned exclusively by the deployment operator (`<DEPLOY_USER>:<DEPLOY_USER>`, e.g. `azureuser:azureuser`).
- **Permissions:** Strict `chmod 700` (`drwx------`) on directories and `chmod 600` (`-rw-------`) on backup and checksum files.
- **Web Server Isolation:** The PHP-FPM / Nginx web server user (`<WEB_USER>`, e.g. `www-data`) has **ZERO access** to backup directories. If the web server process is compromised, database snapshots and backups cannot be read or tampered with.

```bash
# Setup protected backup directory (executed once with sudo by deploy operator)
sudo mkdir -p /var/backups/internproven/db \
              /var/backups/internproven/storage \
              /var/backups/internproven/nginx \
              /var/backups/internproven/build
sudo chown -R <DEPLOY_USER>:<DEPLOY_USER> /var/backups/internproven
sudo chmod -R 700 /var/backups/internproven
```

---

## 4. WRITE QUIESCENCE & BACKUP SEQUENCING PROTOCOL

To ensure data consistency and prevent partial or corrupted snapshots, backups must be executed **only after** all application writers have been quiesced:

```
[1. ENTER MAINTENANCE MODE] ──> [2. STOP QUEUE WORKERS & CRON] ──> [3. VERIFY QUIESCENCE (503)]
                                                                               │
[6. DEPLOY CODE / REBUILD] <── [5. STORAGE SNAPSHOT] <── [4. DATABASE SNAPSHOT]
```

### Detailed Sequence:
1. **Enter Maintenance Mode:**
   ```bash
   MAINT_BYPASS_SECRET=$(openssl rand -hex 16)
   php artisan down --secret="${MAINT_BYPASS_SECRET}" --status=503 --render="errors::503"
   ```
2. **Stop Asynchronous Queue Workers:**
   ```bash
   # Stop systemd queue daemon or supervisor
   sudo systemctl stop internproven-worker 2>/dev/null || sudo supervisorctl stop internproven-worker:* 2>/dev/null || php artisan queue:restart
   ```
3. **Verify Quiescence:**
   ```bash
   # Confirm HTTP 503 is returned to public traffic
   curl -s -o /dev/null -w "%{http_code}\n" https://internproven.in/
   # Expected: 503
   ```
4. **Execute Database Snapshot:**
   ```bash
   BACKUP_TIMESTAMP=$(date +%Y%m%d_%H%M%S)
   DB_RAW="/var/backups/internproven/db/internproven_db_prod_${BACKUP_TIMESTAMP}.sql"
   DB_GZ="${DB_RAW}.gz"
   DB_SHA="${DB_GZ}.sha256"

   mysqldump --defaults-extra-file=/home/<DEPLOY_USER>/.my-deploy.cnf \
     --single-transaction \
     --quick \
     --routines \
     --triggers \
     internproven_db > "${DB_RAW}"

   if [ $? -ne 0 ] || [ ! -s "${DB_RAW}" ]; then
     echo "[-] CRITICAL: mysqldump failed or produced empty file. Halting."
     exit 1
   fi

   gzip -9 "${DB_RAW}"
   sha256sum "${DB_GZ}" > "${DB_SHA}"
   chmod 600 "${DB_GZ}" "${DB_SHA}"
   echo "[+] Verified database backup: ${DB_GZ}"
   ```
5. **Execute Storage Snapshot (Dual Filesystem):**
   ```bash
   STORAGE_GZ="/var/backups/internproven/storage/internproven_storage_prod_${BACKUP_TIMESTAMP}.tar.gz"
   STORAGE_SHA="${STORAGE_GZ}.sha256"

   # Target path depending on deployment architecture:
   # Architecture A (Shared): /var/www/internproven/shared/storage
   # Architecture B (In-Place): /var/www/internproven/storage
   STORAGE_ROOT="/var/www/internproven/storage"

   tar -czpf "${STORAGE_GZ}" -C "${STORAGE_ROOT}" app/private app/public

   if [ $? -ne 0 ] || [ ! -s "${STORAGE_GZ}" ]; then
     echo "[-] CRITICAL: Storage backup failed. Halting."
     exit 1
   fi

   sha256sum "${STORAGE_GZ}" > "${STORAGE_SHA}"
   chmod 600 "${STORAGE_GZ}" "${STORAGE_SHA}"
   echo "[+] Verified storage backup: ${STORAGE_GZ}"
   ```

---

## 5. LOCAL SIMULATION TEST EVIDENCE

The enhanced simulation harness (`scratch/test_backup_restore_simulation.php`) was executed locally to empirically prove the quiescence, reconciled filenames, and dual-storage backup protocols:

**Test Harness:** `scratch/test_backup_restore_simulation.php`  
**Execution Timestamp:** 2026-11-22 16:33:17  
**Result:** **20 PASSED, 0 FAILED** (Duration: 1.669s)

### Empirical Assertions Verified:
1. `Maintenance mode & write quiescence state confirmed before backup`: **PASS**
2. `mysqldump exit status is 0`: **PASS** (`Exit code: 0`)
3. `Raw SQL dump has non-zero size`: **PASS** (`1,430,714 bytes in 0.563s`)
4. `Compressed archive created (.sql.gz)`: **PASS** (`311,404 bytes`)
5. `Generated SHA-256 checksum file`: **PASS** (`910a50c5ffa10377...`)
6. `Created isolated target database pathway_restore_test`: **PASS**
7. `MySQL restore exit status is 0`: **PASS** (`0.630s`)
8. `Table count matches exactly`: **PASS** (`21 / 21 tables`)
9. `Key business tables row counts match exactly`: **PASS** (`users: 238/238, internships: 12/12, certificates: 44/44, submissions: 39/39, tasks: 178/178, enrollments: 33/33, offer_letters: 32/32`)
10. `Created storage archive (.tar.gz)`: **PASS** (`487 bytes`)
11. `Extracted storage archive successfully`: **PASS**
12. `Restored storage files match original SHA-256 checksums`: **PASS** (100% bit-for-bit identity across private offer letters, deliverables, and public QR codes)
13. `Strict exclusion regexes block all prohibited secrets, logs & private data`: **PASS**
14. `All manifest assets exist on disk with non-zero size`: **PASS** (`79 / 79 assets verified`)
