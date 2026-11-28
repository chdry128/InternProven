# INTERNPROVEN JUNIOR — PRODUCTION DEPLOYMENT RUNBOOK
**Target Environment:** Azure VM (`172.198.58.62`)  
**Domain:** `https://internproven.in`  
**SSH User:** `azureuser`  
**SSH Key:** `C:\Users\chdry\Downloads\pathway_key.pem`  
**Application Directory:** `/var/www/pathway`  

---

## 1. PRE-DEPLOYMENT VERIFICATION & SAFETY CHECKS

All changes implemented for **InternProven Junior** are strictly additive and idempotent:
- Zero tables or columns were dropped.
- Zero existing student records, submissions, or certificates are modified.
- All database operations use `IF NOT EXISTS` guards and `updateOrCreate`.
- All three Junior programs are seeded with initial `status: 'draft'` to ensure production catalog stability until administrator approval.

---

## 2. STEP-BY-STEP DEPLOYMENT COMMANDS

### Step 1: Connect to Azure Production VM via SSH

Execute from PowerShell on your local machine:
```powershell
ssh -i "C:\Users\chdry\Downloads\pathway_key.pem" azureuser@172.198.58.62
```

---

### Step 2: Navigate to Project Directory & Check Status
```bash
cd /var/www/pathway
git status
```

---

### Step 3: Pull Latest Application Code
```bash
git fetch origin
git pull origin main
```

---

### Step 4: Run Safe, Additive Database Migration

Runs the new additive migration (`2026_11_20_183000_add_junior_fields_to_internships_table.php`):
```bash
php artisan migrate --force
```
*Note: This adds `academic_tier`, `status`, `target_audience`, `curriculum_connections`, and `final_project_title` to `internships`. No table drops or column truncations occur.*

---

### Step 5: Seed InternProven Junior Science Curriculum

Seeds the 3 programs and all 30 tasks with full 12-dimensional curriculum data:
```bash
php artisan db:seed --class=JuniorScienceProgramsSeeder --force
```

---

### Step 6: Verify Educational Datasets Permissions
Ensure the public junior resources directory is readable by Nginx/PHP-FPM:
```bash
sudo chown -R www-data:www-data /var/www/pathway/public/resources/junior
sudo chmod -R 755 /var/www/pathway/public/resources/junior
```

---

### Step 7: Build Frontend Assets with Vite
```bash
npm run build
```

---

### Step 8: Clear & Re-cache Application Configuration
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

---

### Step 9: Run Automated Health Check on VM
```bash
php tests/test_junior_programs.php
```
*Expected Output: `TEST SUMMARY: 64 PASSED, 0 FAILED`.*

---

## 3. PROGRAM LAUNCH (TRANSITIONING FROM DRAFT TO PUBLISHED)

Once the administrator has reviewed the programs in the Admin Portal:

### Option A: Via Admin Web Portal
1. Log in as Admin at `https://internproven.in/login`.
2. Navigate to **Admin Console** -> **Programs Management**.
3. Select any of the Junior programs:
   - *Environmental Science & Sustainability Research*
   - *Mathematics & Data Analytics*
   - *Biology & Life Science Research*
4. Change Status from `Draft` to `Published` and click **Save Changes**.

### Option B: Via Artisan Command (Instant Global Launch)
```bash
php artisan tinker --execute="App\Models\Internship::where('academic_tier', 'junior')->update(['status' => 'published']); echo 'All 3 Junior programs published!';"
```

---

## 4. ROLLBACK PROCEDURE (EMERGENCY ONLY)

In the unlikely event of an issue, rollback is instantaneous and safe:
```bash
# To unpublish the Junior programs without deleting data:
php artisan tinker --execute="App\Models\Internship::where('academic_tier', 'junior')->update(['status' => 'draft']);"

# Re-cache configuration
php artisan config:cache
```
Existing bachelor programs remain 100% operational at all times.
