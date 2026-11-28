# PHASE 17: LOCAL DATABASE RESET REPORT

**Platform:** InternProven Virtual Internship Platform  
**Phase:** 17 — Controlled Local Test-Data Reset  
**Execution Date:** November 24, 2026  
**Environment:** Local MySQL Database (`pathway_db` on `127.0.0.1:3306`)  
**Status:** COMPLETED WITH 100% FOREIGN KEY INTEGRITY

---

## 1. Pre-Reset Safety & Backup Creation

Prior to any destructive deletion, a complete database dump was generated and verified:
- **Backup Path:** `database/backups/pathway_db_pre_phase17_reset_backup.sql`
- **Backup File Size:** 2,664,832 bytes (2.66 MB)
- **Engine:** MySQLdump v8.x via XAMPP
- **Status:** Verified and preserved on disk.

---

## 2. Foreign-Key Dependency Inspection & Deletion Sequence

To avoid foreign-key constraint violations and prevent orphaned records, all tables were inspected via `INFORMATION_SCHEMA.KEY_COLUMN_USAGE`. The deletions were executed in an atomic transaction according to strict dependency order:

1. `audit_logs` (deleted rows where `user_id != 3`): 53 rows removed.
2. `notifications` (test student notification records): 379 rows removed.
3. `submissions` (test student submissions & review feedback): 35 rows removed.
4. `certificates` (test student issued certificates): 44 rows removed.
5. `offer_letters` (test student generated offer letters): 40 rows removed.
6. `payments` (test student payment records): 5 rows removed.
7. `enrollments` (test student enrollment records): 40 rows removed.
8. `resumes` (test student generated resumes): 177 rows removed.
9. `skill_passport_settings` (test student portfolio handle settings): 12 rows removed.
10. `password_reset_tokens` (test tokens): 1 row removed.
11. `users` (all student accounts where `id != 3`): 237 accounts removed.
12. `storage/app/private/deliverables` (test student deliverable files): 90 files deleted.
13. `storage/app/public/payment` (test payment receipt uploads): 1 file deleted.

---

## 3. Database State Comparison: Before vs. After Reset

| Database Table | Pre-Reset Row Count | Post-Reset Row Count | Status | Notes |
| :--- | :---: | :---: | :---: | :--- |
| `users` | 238 | **1** | **CLEAN** | Admin account (`id = 3`, `admin@pathway.edu.np`) preserved |
| `users (students)` | 237 | **0** | **CLEAN** | 100% of test student accounts removed |
| `enrollments` | 40 | **0** | **CLEAN** | Clean slate for live student enrollments |
| `submissions` | 35 | **0** | **CLEAN** | All test attempts and review notes removed |
| `certificates` | 44 | **0** | **CLEAN** | All test certificates removed |
| `offer_letters` | 40 | **0** | **CLEAN** | All test offer letters removed |
| `payments` | 5 | **0** | **CLEAN** | All test payments removed |
| `resumes` | 177 | **0** | **CLEAN** | All test resumes removed |
| `notifications` | 379 | **0** | **CLEAN** | All test notification logs removed |
| `skill_passport_settings`| 12 | **0** | **CLEAN** | All test handles removed |
| `internships` | 13 | **13** | **PRESERVED** | 12 published programs + 1 draft program intact |
| `tasks` | 116 | **116** | **PRESERVED** | 114 published assignments intact |
| `curriculum_versions` | 13 | **13** | **PRESERVED** | All 13 batches intact with rubrics and deliverables |
| `offer_letter_settings` | 1 | **1** | **PRESERVED** | Official offer letter config preserved |
| `payment_settings` | 1 | **1** | **PRESERVED** | Global QR payment settings preserved |
| `migrations` | 25 | **25** | **PRESERVED** | Schema migration history intact |

---

## 4. Storage Artifacts Clean-Up

- `storage/app/private/deliverables`: 90 test PDF and text submission files removed.
- `storage/app/public/payment`: 1 test screenshot removed.
- `storage/app/templates`: **195 official assignment starter templates and guidelines PRESERVED 100%.**
