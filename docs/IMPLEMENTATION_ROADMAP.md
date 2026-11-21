# InternProven — Implementation Roadmap

**Document Reference:** `DOC-RMP-001`  
**Date:** November 2026  
**Guiding Principle:** Systematic, non-destructive, locally verified execution. Strict local isolation.

---

## Phase Breakdown & Execution Sequence

```mermaid
flowchart TD
    P0[Phase 0: Discovery & Audit Complete] --> P1[Phase 1: Resume PDF Redesign]
    P1 --> P2[Phase 2: Certificate PDF Redesign & Pure-PHP QR Code]
    P2 --> P3[Phase 3: Syllabus PDF Generation & Download Pipeline]
    P3 --> P4[Phase 4: Student Experience Audit & Refinement]
    P4 --> P5[Phase 5: Admin Experience Audit & Workflow Verification]
    P5 --> P6[Phase 6: Global UI/UX & Mobile Responsiveness]
    P6 --> P7[Phase 7: Security Hardening & Hidden Bug Audit]
    P7 --> P8[Phase 8: Performance, Caching & SEO Optimization]
    P8 --> P9[Phase 9: Comprehensive Automated & Manual QA Suite]
    P9 --> P10[Phase 10: Production-Readiness & Final Release Evaluation]
```

---

## Detailed Milestone Descriptions

### Phase 1: Professional Resume PDF Redesign
- **Objectives:**
  1. Audit and standardize the three templates (`modern.blade.php`, `classic.blade.php`, `minimal.blade.php`).
  2. Implement strict A4 print geometry (`@page { size: a4 portrait; margin: 12mm 15mm 15mm 15mm; }`).
  3. Ensure robust page breaking: avoid orphan section headers (`page-break-after: avoid;`) and avoid breaking inside individual job/project blocks (`page-break-inside: avoid;`).
  4. Preserve clean, ATS-compliant typography with selectable text.
  5. Test single-page and multi-page sample resumes.

### Phase 2: Premium Certificate Redesign & Pure-PHP QR Generator
- **Objectives:**
  1. Build a self-contained, offline `App\Services\QrCodeService` generating valid QR code SVG/PNG data URIs without any external network dependency.
  2. Author `resources/views/certificates/template.blade.php` featuring landscape A4 format (297mm x 210mm), Deep Navy (`#142B4A`) and Evergreen/Gold (`#187A63` / `#D4AF37`) ornamental borders, official seals, and an embedded scannable QR code linking to `/verify/{credentialId}`.
  3. Refactor `App\Services\CertificatePdfService.php` to utilize Dompdf with the new template.
  4. Ensure 100% backward compatibility with existing certificate records.

### Phase 3: Syllabus & Document Download Repair
- **Objectives:**
  1. Build `App\Services\SyllabusPdfService.php` with a branded, comprehensive syllabus template (`resources/views/syllabus/template.blade.php`).
  2. Implement public and authenticated route `GET /internships/{slug}/syllabus` handled by `InternshipController::downloadSyllabus`.
  3. Update `InternshipDetail.tsx` to bind the syllabus download button to trigger the real PDF download.
  4. Audit all five document download pipelines (Resume, Certificate, Offer Letter, Submission deliverables, Syllabus) for IDOR protection and correct HTTP headers (`Content-Type: application/pdf`, `Content-Disposition: attachment`).

### Phase 4: Student Experience Audit & Refinement
- **Objectives:**
  1. Walk through the student journey: Catalog browsing -> Program details -> Enrollment & checkout -> Task workspace -> Submission -> Review feedback -> Certificate & Skill Passport.
  2. Confirm edge cases: Free vs Paid enrollment, junior (+2) vs bachelor tiers, revision requested status, multi-file deliverables.

### Phase 5: Admin Experience Audit & Management Verification
- **Objectives:**
  1. Audit Program Management (CRUD, academic tiers, pricing updates, task reordering).
  2. Audit Submission Review Queue (approve, reject, request revision with feedback).
  3. Audit Payment Verification Console (manual QR verification, approval, rejection).
  4. Audit Offer Letter Management (issuance, resend, revocation with reason).

### Phase 6: Global UI/UX & Mobile Responsiveness
- **Objectives:**
  1. Verify viewport rendering from 320px (iPhone SE) to 1440px (Desktop).
  2. Ensure all data tables have horizontal overflow safety (`min-w-[700px]` with touch scroll).
  3. Validate contrast ratios, typography scale, and button click targets.

### Phase 7: Security Hardening & Hidden Bug Audit
- **Objectives:**
  1. Verify IDOR protection on all endpoints taking entity IDs.
  2. Harden file upload validations (MIME types, file extensions, max file size).
  3. Verify rate-limiting on sensitive endpoints (`throttle:10,1`, `throttle:60,1`).
  4. Ensure transactional boundaries on state transitions.

### Phase 8: Performance, Caching & SEO
- **Objectives:**
  1. Audit N+1 database queries; add eager loading where applicable.
  2. Verify cache keys on PDF generation.
  3. Confirm sitemap generation and OpenGraph metadata.

### Phase 9: Comprehensive Automated & Manual QA Suite
- **Objectives:**
  1. Write and execute comprehensive automated PHP test suite.
  2. Validate QR code scanability and URL resolution.
  3. Run `npm run build` to verify 0 frontend TypeScript/Vite errors.

### Phase 10: Production-Readiness & Final Release Evaluation
- **Objectives:**
  1. Review all checklist items against enterprise quality criteria.
  2. Compile `PRODUCTION_READINESS_REPORT.md` with final release classification.
