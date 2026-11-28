# InternProven — Production Deployment Guide

**Target Infrastructure:** Microsoft Azure Virtual Machine  
**Host IP:** `172.198.58.62`  
**User:** `azureuser`  
**SSH Key:** `C:\Users\chdry\Downloads\pathway_key.pem`  
**Remote Project Path:** `/var/www/pathway`  
**Production Domain:** `https://internproven.in`  
**Date:** November 20, 2026

---

## 1. Pre-Deployment Checklist

Before deploying, ensure:
- [x] All local changes are committed to git on branch `main`.
- [x] Local frontend build (`npm run build`) completed with 0 errors.
- [x] PHP syntax check completed with 0 errors.
- [x] SSH key permissions on Windows are valid.
- [x] Cloudflare SSL mode is configured to **Full** (or **Flexible**).

---

## 2. Step-by-Step Deployment Procedure

### Step 1: Commit and Push Local Changes
From your local project directory (`d:\internshipProject`):

```bash
git add -A
git commit -m "feat(branding): complete platform rebrand from Pathway to InternProven"
git push origin main
```

---

### Step 2: Connect to Azure VM via SSH
Open PowerShell or your preferred terminal on Windows:

```powershell
ssh -i "C:\Users\chdry\Downloads\pathway_key.pem" azureuser@172.198.58.62
```

---

### Step 3: Backup Database & Existing Code (Zero-Downtime Safety)
Once inside the Azure VM, create a quick snapshot of the current state:

```bash
# Navigate to the app directory
cd /var/www/pathway

# Create a timestamped database backup
mysqldump -u pathway -p pathway > ~/db_backup_pre_rebrand_$(date +%Y%m%d_%H%M%S).sql

# Verify backup was created
ls -lh ~/db_backup*.sql
```

---

### Step 4: Pull Latest Code from Repository
```bash
cd /var/www/pathway

# Fetch and fast-forward to latest commit
git pull origin main
```

---

### Step 5: Update Remote Environment File (`.env`)
Verify the `.env` on the Azure VM has the new brand variables:

```bash
# Check existing APP_NAME and MAIL settings
grep -E "APP_NAME|MAIL_FROM_NAME|APP_URL" /var/www/pathway/.env
```

If necessary, update them:
```bash
sed -i 's/^APP_NAME=.*/APP_NAME=InternProven/' /var/www/pathway/.env
sed -i 's/^MAIL_FROM_NAME=.*/MAIL_FROM_NAME="InternProven"/' /var/www/pathway/.env
sed -i 's|^APP_URL=.*|APP_URL=https://internproven.in|' /var/www/pathway/.env
```

---

### Step 6: Build Production Frontend Assets
```bash
cd /var/www/pathway

# Install any dependencies if modified (optional check)
npm install --no-audit --prefer-offline

# Compile production assets
npm run build
```

---

### Step 7: Clear & Rebuild Laravel Caches
```bash
cd /var/www/pathway

# Clear old configuration and views
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Re-optimize Laravel for production
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

---

### Step 8: Reload PHP-FPM & Nginx
```bash
sudo systemctl reload php8.2-fpm
sudo systemctl reload nginx
```

---

## 3. Post-Deployment Verification Steps

Perform the following verification checks on the live site:

1. **Homepage:**
   - Visit `https://internproven.in`
   - Verify page title in browser tab reads `InternProven — Real Experience. Verified Skills.`.
   - Verify vector logo, header, and footer copyright read `© 2026 InternProven`.
   - Verify favicon shows the new geometric IP checkmark.

2. **Authentication Flow:**
   - Visit `https://internproven.in/login`
   - Verify the login card and side banner display `InternProven`.
   - Visit `https://internproven.in/register`
   - Test sign in with student or admin account.

3. **Student Portal:**
   - Visit `https://internproven.in/dashboard`
   - Check sidebar logo, breadcrumb, and banner.

4. **Certificate Verification:**
   - Visit `https://internproven.in/verify/PW-2026-BIZ-89421` (or any existing credential).
   - Verify that the certificate renders as valid under the `Official InternProven Registry`.
   - Click "Download Certificate PDF" and open the downloaded document.
   - Verify the PDF header displays `INTERNPROVEN ACADEMIC & PROFESSIONAL REGISTRY`.

5. **Skill Passport:**
   - Visit `https://internproven.in/student/abhay-c` (or your student slug).
   - Verify the page header, skills, approved projects, and footer attribution.

---

## 4. Rollback Plan

In the unlikely event that an issue is encountered in production:

1. **Rollback Git Commit:**
   ```bash
   cd /var/www/pathway
   git checkout HEAD~1
   npm run build
   php artisan config:cache
   php artisan route:cache
   sudo systemctl reload php8.2-fpm nginx
   ```

2. **Restore Database Backup (If needed):**
   ```bash
   mysql -u pathway -p pathway < ~/db_backup_pre_rebrand_*.sql
   ```
