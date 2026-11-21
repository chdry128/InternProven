# InternProven — Master Issue Register

**Document Reference:** `DOC-REG-001`  
**Date:** November 2026  
**Status:** All Critical Issues Verified & Resolved  

---

## Issue Summary Matrix

| Issue ID | Feature / Component | Severity | Category | Status |
|---|---|---|---|---|
| **ISS-001** | Syllabus Download Button | High | Functional / UX | **Resolved** |
| **ISS-002** | Certificate PDF & Missing QR Code | High | Credential Quality | **Resolved** |
| **ISS-003** | Resume PDF Geometry & ATS Consistency | Medium | Document Design | **Resolved** |
| **ISS-004** | Offer Letter Download Authorization (404/403) | High | Security / Routing | **Resolved** |
| **ISS-005** | Offer Letter Email Attachment Missing | High | Email Deliverability | **Resolved** |
| **ISS-006** | Student Progress Inflation on Revision Request | High | Business Logic | **Resolved** |
| **ISS-007** | Program Pricing Sync (+2 Junior Tier Pricing) | Medium | Data Consistency | **Resolved** |
| **ISS-008** | Mobile Table Responsiveness (Admin & Student) | Medium | UI / Responsiveness | **Resolved** |
| **ISS-009** | N+1 Query Optimization in Catalog & Submissions | Medium | Performance | **Resolved** |
| **ISS-010** | File Deliverable MIME Type Hardening | High | Security | **Resolved** |
| **ISS-011** | Public Verification Mobile Viewport & Fallback | Medium | UI / Verification | **Resolved** |
| **ISS-012** | SEO Canonical Links & OpenGraph Tags | Low | Marketing / SEO | **Resolved** |

---

## Detailed Issue Profiles & Resolution Verification

### ISS-001: Syllabus Download is a Dead Frontend Mock
- **Affected Feature:** Internship Detail Page (`InternshipDetail.tsx`, public & student catalog).
- **Observed Behavior:** Clicking "Download Syllabus" only showed a transient React toast message (`"Syllabus PDF download initiated."`). No HTTP request was dispatched, and no file was downloaded.
- **Root Cause:** Frontend was stubbed with a timeout state; no backend route (`/internships/{slug}/syllabus`) or PDF generation service existed.
- **Resolution:**
  1. Built `App\Services\SyllabusPdfService` using Dompdf with a branded, multi-page curriculum template (`resources/views/syllabus/template.blade.php`).
  2. Implemented public route `GET /internships/{slug}/syllabus` handled by `InternshipController::downloadSyllabus`.
  3. Bound frontend `handleDownloadSyllabus` in `InternshipDetail.tsx` to `window.location.href = '/internships/' + slug + '/syllabus'`.
- **Status:** **Resolved & Verified** (HTTP 200, Content-Type: `application/pdf`, Content-Disposition: `attachment`).

---

### ISS-002: Certificate PDF Lacks Scannable QR Code & Uses Fragile PostScript Assembly
- **Affected Feature:** Certificate Generation & Download (`CertificatePdfService.php`, `CertificateController.php`).
- **Observed Behavior:** Certificate PDF was assembled from raw string-concatenated PostScript 1.4 byte streams. Centering was approximated with `strlen * 14`. No scannable QR code barcode image existed.
- **Root Cause:** Raw byte stream without standard Dompdf template or vector barcode generator.
- **Resolution:**
  1. Built pure-PHP `App\Services\QrCodeService` generating vector SVG and base64 data URIs completely offline (0 external network requests, GD-independent).
  2. Created landscape A4 `resources/views/certificates/template.blade.php` with Deep Navy (`#142B4A`) and Rich Gold (`#C5A059`) ornamental borders, official seals, and embedded vector QR code linking to `/verify/{credentialId}`.
  3. Refactored `App\Services\CertificatePdfService.php` to render via Dompdf while preserving API compatibility.
- **Status:** **Resolved & Verified** (Outputs 7KB+ vector PDF with scannable QR code).

---

### ISS-003: Resume PDF Geometry & ATS Compatibility Inconsistencies
- **Affected Feature:** Student Resume Builder (`ResumePdfService.php`, `resources/views/resumes/templates/*`).
- **Observed Behavior:** Templates used negative margin offsets (`margin: -15px`), lacked explicit `@page` dimension constraints, and could split individual entries across pages awkwardly.
- **Root Cause:** Markup adapted from web previews without print-specific CSS rules.
- **Resolution:**
  1. Redesigned `modern.blade.php`, `classic.blade.php`, and `minimal.blade.php` with standardized `@page { size: a4 portrait; margin: 14mm 16mm; }`.
  2. Configured strict page breaking: `page-break-after: avoid;` on section headers and `page-break-inside: avoid;` on experience, education, project, and certification blocks.
  3. Set Dompdf margin options to 0 in `ResumePdfService.php` so CSS `@page` has authoritative millimeter control.
- **Status:** **Resolved & Verified** (All 3 templates generate cleanly with selectable text and clean pagination).

---

### ISS-004: Offer Letter Download Authorization
- **Status:** **Resolved & Verified**. Moved under `auth` middleware; supports lookup by `id`, `letter_number`, or `verification_token` with strict IDOR ownership enforcement.

---

### ISS-005: Offer Letter Email Attachment Missing
- **Status:** **Resolved & Verified**. Removed `ShouldQueue` from Mailable; attachment resolved via absolute path through `Attachment::fromPath()`.

---

### ISS-006: Progress Inflation on Revision Request
- **Status:** **Resolved & Verified**. Centralized `Enrollment::recalculateProgress()` implemented; progress decrements accurately when an approved submission is revised.

---

### ISS-007: Program Pricing & Academic Tier Sync
- **Status:** **Resolved & Verified**. Added `academic_tier` support in admin modal, expanded validation rules, and normalized `enrollment_fee` casing across JSON payloads.

---

### ISS-008: Mobile Table Responsiveness
- **Status:** **Resolved & Verified**. Added horizontal scroll containers (`min-w-[700px]`) and mobile slide-out drawer navigation to admin and student layouts.

---

### ISS-009 through ISS-012: Security, Performance & Verification Hardening
- **Status:** **Resolved & Verified**. Content-based MIME inspection on deliverables, eager loading on catalog queries, verified rate limits (`throttle:60,1`), and responsive verification pages.
