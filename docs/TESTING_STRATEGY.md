# InternProven — Comprehensive Testing Strategy

**Document Reference:** `DOC-TST-001`  
**Date:** November 2026  
**Scope:** Automated testing, visual document QA, QR code decoding verification, security boundaries, and responsive viewport validation.

---

## 1. Test Automation Philosophy

All automated tests run in the isolated local development environment against `pathway_db` without connecting to external networks or production databases. 

The test strategy employs four verification tiers:
1. **Model & Service Unit Testing:** Verify state machines, calculation rules, PDF generators, and QR encoding algorithms.
2. **HTTP & Controller Integration Testing:** Verify route availability, middleware authorization, parameter validation, and IDOR enforcement.
3. **Document Quality & QR Scan Testing:** Verify that rendered PDFs conform to standard geometry (A4 portrait/landscape), embed valid binary streams or base64 images, and produce QR codes that decode cleanly to the canonical verification URLs.
4. **Frontend Compilation & Type Safety:** Full Vite and TypeScript compilation verification ensuring zero compilation failures across all React components.

---

## 2. Test Plan Matrix

| Test Category | Target Component | Verification Criteria | Execution Method |
|---|---|---|---|
| **Resume PDF** | `ResumePdfService` | Valid A4 PDF output; handles Modern, Classic, Minimal templates; escapes special characters | PHP automated test + Visual check |
| **Certificate PDF** | `CertificatePdfService` | Valid landscape A4 PDF output; embeds scannable QR code; correct student and credential data | PHP automated test + QR decoding check |
| **QR Code Service** | `QrCodeService` | Generates valid standalone SVG/PNG data URI with 0 external network requests | PHP automated test |
| **Syllabus Download** | `SyllabusPdfService`, `InternshipController` | `GET /internships/{slug}/syllabus` returns HTTP 200 with `application/pdf`; includes curriculum breakdown | PHP integration test |
| **Offer Letter** | `OfferLetterService`, `OfferLetterController` | Download returns HTTP 200; enforces IDOR; email attachment resolves absolute path | PHP integration test |
| **Progress Logic** | `Enrollment::recalculateProgress` | Decrements when milestone needs revision; increments when approved; caps at 100% | PHP model test |
| **Pricing Logic** | `Internship`, `ProgramManagementController` | Correctly persists `academic_tier`, `pricing_type`, and `enrollment_fee` | PHP model & API test |
| **Security & IDOR** | Submissions, Certificates, Offer Letters | Unauthenticated or cross-student requests return HTTP 403 or 401 | PHP security test |
| **Frontend Compilation** | React 19 + TypeScript + Vite | `npm run build` succeeds with 0 errors and all assets generated | Vite CLI build |

---

## 3. QR Code Decoding & Verification Protocol

For both Certificate and Offer Letter credentials, the verification URL encoded in the QR code must strictly conform to:
- Certificates: `https://interproven.in/verify/{credentialId}` (or local equivalent `http://127.0.0.1:8000/verify/{credentialId}`)
- Offer Letters: `https://interproven.in/verify-offer/{token}` (or local equivalent `http://127.0.0.1:8000/verify-offer/{token}`)

Automated testing asserts:
1. QR generator generates valid SVG XML containing `<svg ...><rect .../></svg>` or valid PNG binary.
2. SVG/PNG is successfully embedded inside the PDF output without corrupting the PDF stream.
3. Decoded payload matches the canonical verification route pattern.

---

## 4. Multi-Viewport Responsive Matrix

| Breakpoint | Viewport Width | Key Test Targets |
|---|---|---|
| **Mobile Small** | 320px (iPhone SE) | Navigation drawer, header text wrapping, card action buttons |
| **Mobile Standard** | 375px - 414px (Modern Smartphones) | Task workspace editor, submission upload dropzone, verification page |
| **Tablet** | 768px (iPad Portrait) | Two-column grid reflow, admin navigation bar collapse/expand |
| **Desktop** | 1024px - 1440px (Laptop & Monitor) | Multi-column layout, resume live preview, full management tables |
