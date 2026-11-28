# INTERNPROVEN — HUMAN DEPLOYMENT APPROVAL CHECKLIST (HARDENED)

**Release Identifier:** `REL-20261122-SEO-PH1`  
**Git Commit:** `967e6fa` (`967e6fae78253a55f102726820cb11d808a58dc0`)  
**Target Production Domain:** `https://internproven.in/`  
**Verdict:** **CONDITIONALLY READY — PRODUCTION ENVIRONMENT VALIDATION PENDING**  

---

## 1. PRE-DEPLOYMENT VERIFICATION GATE

Before signing off on the production release, confirm that each of the following criteria has been audited and approved:

| # | Verification Criterion | Status & Evidence | Human Sign-Off |
| :-: | :--- | :--- | :-: |
| **1** | Exact release commit identified | `967e6fae78253a55f102726820cb11d808a58dc0` verified | [ ] |
| **2** | No moving tip deployment | Runbook checks out exact commit hash (no `git pull origin main`) | [ ] |
| **3** | No secrets in release package | `.env`, dumps, and private keys strictly excluded | [ ] |
| **4** | Pre-built frontend artifact | Pre-built `public/build/` verified with 79 physical assets | [ ] |
| **5** | Frontend rollback protection | Runbook captures `build_pre` snapshot prior to update | [ ] |
| **6** | Write quiescence sequencing | Maintenance mode & queue stop occur **before** database snapshot | [ ] |
| **7** | Standardized backup filenames | Unified on `internproven_db_prod_*.sql.gz` & `internproven_storage_prod_*.tar.gz` | [ ] |
| **8** | Backup directory permissions | Owned by `<DEPLOY_USER>:<DEPLOY_USER>`, mode `700`, files `600` | [ ] |
| **9** | Least-privilege permissions matrix | Replaced blanket `chmod 775` and `chown -R www-data` | [ ] |
| **10** | Database migrations required | **NONE (0 migrations required)** | [ ] |
| **11** | Local restore simulation tested | **20 / 20 passed** in `scratch/test_backup_restore_simulation.php` | [ ] |
| **12** | SEO automated regression suite | **74 / 74 assertions passed** (`tests/test_seo_automation.php`) | [ ] |
| **13** | Release gate verification suite | **54 / 54 assertions passed** (`scratch/release_gate_verification.php`) | [ ] |
| **14** | Security & IDOR regression suite| **20 / 20 assertions passed** (`scratch/security_workflow_regression.php`) | [ ] |
| **15** | Multi-viewport responsiveness | **18 / 18 Playwright viewports passed** without horizontal overflow | [ ] |
| **16** | Maintenance mode failure recovery| Dynamic runtime secret (`openssl rand -hex 16`); emergency `artisan up` | [ ] |
| **17** | Nginx config backup & test | Mandatory timestamped backup and `sudo nginx -t` before reload | [ ] |
| **18** | Reassessed realistic RTO & RPO | RTO: 15–30 mins; RPO: 0–15 mins (conditional on write quiescence) | [ ] |
| **19** | Dynamic sitemap formula | Formula documented; yields 70 verified URLs on local database | [ ] |
| **20** | Post-deployment smoke tests | 9 curl edge commands + 8 manual functional tests documented | [ ] |

---

## 2. PRODUCTION ACTIONS REQUIRING AUTHORIZED HUMAN EXECUTION

The automated agent has completed all local hardening. The following actions strictly require authorized human credentials:

1. **Azure VM Access:** SSH into Azure Ubuntu host.
2. **Pre-Release Snapshot with Quiescence:** Halt writers and execute MySQL and storage backup.
3. **Git Checkout:** Check out exact commit `967e6fae78253a55f102726820cb11d808a58dc0`.
4. **Permissions Enforcement:** Apply least-privilege matrix based on actual VM user/group.
5. **Nginx Reload:** Apply canonical 301 www redirect and reload Nginx.
6. **Search Console:** Submit `https://internproven.in/sitemap.xml` in GSC property.

---

## 3. FORMAL RELEASE SIGN-OFF

By signing below, the engineering leads authorize the deployment of Release `REL-20261122-SEO-PH1` to `https://internproven.in/`:

- **Technical SEO Lead:** ___________________________ Date: ____________
- **Application Security Lead:** ______________________ Date: ____________
- **DevOps / Release Manager:** ________________________ Date: ____________
