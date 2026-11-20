# INTERNPROVEN — Complete Platform-Wide Rebranding Audit

**Date:** November 20, 2026  
**Target Brand:** InternProven  
**Official Domain:** https://internproven.in  
**Official Tagline:** Real Experience. Verified Skills.  
**Auditor:** Senior Brand Architect & Systems Engineer  

---

## 1. Executive Summary

This comprehensive audit evaluates all customer-facing, administrative, backend, asset, and metadata touchpoints across the platform currently branded as "Pathway". The objective is to execute an end-to-end rebranding to **InternProven** while strictly preserving live production database records, student enrollments, task progression, verified certificates, authentication sessions, and cloud infrastructure.

The rebranding transitions the platform from a generic student internship concept to an authoritative, youth-driven, verifiable professional skills accelerator.

---

## 2. Identified Branding Locations

### 2.1 Public Layout & Shared Navigation
| File Path | Current Branding Element | Required Update |
| :--- | :--- | :--- |
| `resources/js/layouts/PublicLayout.tsx` | Header brand name ("Pathway")<br>Generic "school" icon<br>Subtitle "Virtual Internship"<br>Footer copyright "© 2026 Pathway" | Replace with custom vector SVG `InternProven` horizontal logo.<br>Subtitle: "Real Experience. Verified Skills."<br>Update copyright to "© 2026 InternProven". |
| `resources/js/layouts/student-layout.tsx` | Mobile header title "Pathway"<br>Sidebar brand block "Pathway"<br>Subtitle "Virtual Internship" | Replace with custom `InternProven` logo and icon mark.<br>Update title to "InternProven" with tagline accent. |
| `resources/js/layouts/admin-layout.tsx` | Admin header brand name "Pathway"<br>Subtitle "Admin Console" | Replace with `InternProven` Admin Console mark.<br>Clean professional density. |
| `resources/js/app.tsx` | Page title template: `${title} - Pathway` | Update to `${title} — InternProven`. |

### 2.2 Public Website & Homepage
| File Path | Current Branding Element | Required Update |
| :--- | :--- | :--- |
| `resources/js/pages/Home.tsx` | Page `<Head title>`: "Pathway — Virtual Internships"<br>Hero headings and copy referencing Pathway<br>Sample certificates and passports | Title: "InternProven — Real Experience. Verified Skills."<br>Update hero messaging: "Your skills deserve more than a certificate."<br>Update feature badges, statistics, and platform descriptions. |
| `resources/js/components/homepage/HeroSection.tsx` | Hero badge and body text referencing "Pathway" | Update to "InternProven Career Accelerator" and new positioning copy. |
| `resources/js/components/homepage/HowItWorks.tsx` | "A structured Pathway virtual internship..."<br>"Pathway Certificate" | "A structured InternProven practical internship..."<br>"InternProven Verified Certificate". |
| `resources/js/components/homepage/Footer.tsx` | "Pathway" brand description<br>Footer navigation links<br>Copyright "© 2026 Pathway" | New InternProven logo vector.<br>Tagline: "Real Experience. Verified Skills."<br>Description: Practical career-development platform.<br>Copyright "© 2026 InternProven". |
| `resources/js/components/homepage/PassportCard.tsx` | "Pathway Skill Passport" | "InternProven Skill Passport". |
| `resources/js/components/homepage/SampleSkillPassport.tsx` | Sample student badges, "Pathway Verified" stamp | Update to "InternProven Verified" and brand palette. |

### 2.3 Authentication & Student Portal Pages
| File Path | Current Branding Element | Required Update |
| :--- | :--- | :--- |
| `resources/js/pages/auth/SignIn.tsx` | "Sign in to your Pathway account" | "Sign in to your InternProven account". |
| `resources/js/pages/auth/Registration.tsx` | "Create your Pathway account"<br>"Start your virtual internship journey with Pathway" | "Create your InternProven account"<br>"Start your practical career development with InternProven". |
| `resources/js/pages/auth/EmailVerification.tsx` | Page title "Verify your email - Pathway"<br>Email verification instructions | Title "Verify your email — InternProven".<br>Branded verification guidance. |
| `resources/js/pages/auth/PasswordResetRequest.tsx` | Page title "Reset password - Pathway" | Title "Reset password — InternProven". |
| `resources/js/pages/auth/PasswordResetConfirmation.tsx` | Page title "Set new password - Pathway" | Title "Set new password — InternProven". |
| `resources/js/pages/student/Dashboard.tsx` | Welcome banner, milestone progress headers | Update brand labels to InternProven. |
| `resources/js/pages/student/ExploreInternships.tsx` | Header copy and discipline filters | Ensure brand references reflect InternProven. |
| `resources/js/pages/student/MyInternships.tsx` | Active internship labels and empty state copy | Update brand labels. |
| `resources/js/pages/student/InternshipDetail.tsx` | `<Head title="... — Pathway">`<br>Payment status & QR checkout badges | `<Head title="... — InternProven">`<br>Consistent branding. |
| `resources/js/pages/student/TaskWorkspace.tsx` | Milestone header & submission guidelines | Maintain student focus with InternProven brand cues. |
| `resources/js/pages/student/Certificates.tsx` | "Pathway Official Registry"<br>Certificate card titles & download triggers | "InternProven Official Registry"<br>InternProven verified credentials. |
| `resources/js/pages/student/PaymentCheckout.tsx` | `<Head title="Enrollment Payment - ... \| Pathway" />` | `<Head title="Enrollment Payment - ... \| InternProven" />`. |
| `resources/js/pages/student/PaymentHistory.tsx` | Transaction receipt header & titles | Update title to InternProven. |
| `resources/js/pages/student/MyProfile.tsx` | Account summary and platform affiliation | Update references to InternProven. |

### 2.4 Skill Passport & Resume Builder
| File Path | Current Branding Element | Required Update |
| :--- | :--- | :--- |
| `resources/js/pages/SkillPassport.tsx` | "Verified by Pathway"<br>Social share preview cards | "Verified by InternProven"<br>Updated brand cards. |
| `resources/js/components/skill-passport/PassportHero.tsx` | Header badge "Pathway Verified Skill Passport" | "InternProven Verified Skill Passport". |
| `resources/js/components/skill-passport/PassportFooter.tsx` | "Issued via Pathway Platform"<br>Official verification text | "Issued via InternProven Platform"<br>Official verification text. |
| `resources/js/components/skill-passport-card/SkillCard.tsx` | Canvas-drawn PNG generator text:<br>`"Pathway Skill Passport"`<br>`"VERIFIED CREDENTIAL"` | Update canvas drawing text to:<br>`"InternProven Skill Passport"`<br>`"VERIFIED CREDENTIAL"`. |
| `resources/js/components/skill-passport-editor/VisibilityToggles.tsx` | Explanatory copy about Pathway profile | Explanatory copy about InternProven profile. |
| `resources/js/pages/student/ResumeCreate.tsx` | "Import verified milestones from your Pathway internships" | "Import verified milestones from your InternProven internships". |
| `resources/js/pages/student/ResumeEditor.tsx` | Auto-fill modal & resume header | Update brand references to InternProven. |
| `resources/js/pages/student/ResumeList.tsx` | Resume list header & empty states | Update brand references to InternProven. |
| `resources/js/pages/student/ResumeLocked.tsx` | "Unlock the Pathway Resume Builder by enrolling" | "Unlock the InternProven Resume Builder by enrolling". |
| `resources/js/components/resume-editor/AutoFillButton.tsx` | "Auto-fill with Pathway Experience"<br>"Import validated accomplishments from Pathway" | "Auto-fill with InternProven Experience"<br>"Import validated accomplishments from InternProven". |
| `resources/js/components/resume-editor/CertificationsEditor.tsx` | "Pathway Verified Credentials" | "InternProven Verified Credentials". |
| `resources/views/resumes/templates/*.blade.php` | PDF HTML meta author: "Pathway Platform"<br>Footer note: "Verified via Pathway Registry" | Update author to "InternProven Platform"<br>Update footer note to "Verified via InternProven Registry" (discreet). |

### 2.5 Admin Portal
| File Path | Current Branding Element | Required Update |
| :--- | :--- | :--- |
| `resources/js/pages/admin/ProgramsList.tsx` | Console header, breadcrumbs, titles | Update titles to InternProven Admin. |
| `resources/js/pages/admin/PaymentSettings.tsx` | Default instructions: "Pathway Technologies" | Update to "InternProven". |
| `resources/js/pages/admin/PaymentVerificationQueue.tsx` | Header & verification modal titles | Update to InternProven. |
| `resources/js/pages/admin/PaymentDetail.tsx` | Verification banner titles | Update to InternProven. |

### 2.6 Certificate PDF Generation & Verification
| File Path | Current Branding Element | Required Update |
| :--- | :--- | :--- |
| `app/Services/CertificatePdfService.php` | `(PATHWAY ACADEMIC & PROFESSIONAL REGISTRY)`<br>`(Pathway Directorate of Academic & Industry Certification)`<br>`(OFFICIAL SECURE CREDENTIAL * VERIFIABLE WORLDWIDE VIA PATHWAY REGISTRY)` | `(INTERNPROVEN ACADEMIC & PROFESSIONAL REGISTRY)`<br>`(InternProven Directorate of Academic & Industry Certification)`<br>`(OFFICIAL SECURE CREDENTIAL * VERIFIABLE WORLDWIDE VIA INTERNPROVEN REGISTRY)` |
| `app/Http/Controllers/Student/CertificateController.php` | Filename: `'Pathway-Certificate-...'`<br>Issuer: `'Pathway'`<br>SEO: `'Pathway Certificate Verification'` | Filename: `'InternProven-Certificate-...'`<br>Issuer: `'InternProven'`<br>SEO: `'InternProven Certificate Verification'` |
| `app/Services/CertificateService.php` | Default credential ID generation `'PW-2026-...'` | New certificates generate with `'IP-2026-...'` prefix. |
| `CertificateController.php::verify()` | ID regex `/^PW-\d{4}-.../` | Expand regex to `/^(PW\|IP)-\d{4}-([A-Z0-9]{3,4}-\d{4,6}\|[A-Z0-9]{8})$/i` to maintain 100% backward compatibility for existing certificates while validating new ones. |
| `resources/js/pages/CertificateVerification.tsx` | Header: "Pathway Official Verification"<br>Verified stamp & badge text: "Pathway Verified" | Header: "InternProven Official Verification"<br>Verified stamp & badge text: "InternProven Verified". |

### 2.7 Email Templates & Notifications
| File Path | Current Branding Element | Required Update |
| :--- | :--- | :--- |
| `config/mail.php` | `'name' => env('MAIL_FROM_NAME', 'Pathway')` | `'name' => env('MAIL_FROM_NAME', 'InternProven')`. |
| `.env` / `.env.example` | `APP_NAME=Pathway`<br>`MAIL_FROM_NAME="Pathway"` | `APP_NAME="InternProven"`<br>`MAIL_FROM_NAME="InternProven"`. |
| `app/Notifications` / `app/Mail` | Default Laravel notification layout & text | Custom branded notification templates with InternProven header, navy/evergreen accents, and footer. |
| `app/Models/Notification.php` | Stored notification messages referring to "Pathway" | Maintain existing message history in DB; new notifications use InternProven. |

### 2.8 SEO, Metadata & Favicon Assets
| File Path | Current Branding Element | Required Update |
| :--- | :--- | :--- |
| `resources/views/app.blade.php` | `<title inertia>{{ config('app.name', 'Pathway') }}</title>`<br>OpenGraph tags: `site_name="Pathway"`<br>Twitter tags<br>JSON-LD Schema: `"name": "Pathway"` | `<title inertia>{{ config('app.name', 'InternProven') }}</title>`<br>OpenGraph tags: `site_name="InternProven"`<br>Tagline: "Real Experience. Verified Skills."<br>JSON-LD Schema `"name": "InternProven"`. |
| `public/og-image.png` | Old 3.5KB placeholder image | Generate modern 1200x630 high-contrast social card with InternProven logo, navy/evergreen palette, and tagline. |
| `public/favicon.ico` & `favicon.svg` | Default / missing favicon | Create custom vector SVG favicon and `.ico` multi-resolution asset. |
| `public/manifest.json` | Web App Manifest (needs creation/update) | Create `site.webmanifest` with InternProven branding, colors `#142B4A` & `#187A63`. |
| `public/robots.txt` & `sitemap.xml` | Domain references | Verify `https://internproven.in` canonical URLs. |

---

## 3. Existing Assets & Infrastructure Evaluation

### 3.1 Existing Graphic Assets
- Currently, the application uses **no vector logo files**; all branding was rendered inline with Material Symbols (`school` icon) and CSS text.
- `public/og-image.png` is an outdated generic placeholder (3,555 bytes).
- No custom favicon SVG or multi-size `.ico` exists in `public/`.

### 3.2 Certificate Generation Implementation
- Certificates are generated programmatically via raw PDF 1.4 stream commands inside `app/Services/CertificatePdfService.php`.
- Dimensions: Landscape A4 (842 x 595 pt).
- Color coordinates: Navy `0.09 0.17 0.27 RG` (#172B46) and Evergreen `0.11 0.47 0.36 RG` (#1D775B).
- **Critical finding:** The PDF stream is fully deterministic and independent of third-party rendering binaries like wkhtmltopdf or puppeteer. Updating the text headers and brand lines directly in `CertificatePdfService.php` ensures lightweight, pixel-perfect, print-ready PDF generation.

### 3.3 Email Implementation
- Resend email delivery is configured via Laravel's native SMTP / Resend transport.
- Verified domain on Resend is `internproven.in`.
- Default sender address: `noreply@internproven.in`.
- Default sender display name in `.env` is currently `Pathway` -> must be updated to `InternProven`.

---

## 4. Technical Identifiers: Preservation vs. Modification

To guarantee zero regression and zero downtime on the live Azure VM, we establish a strict separation:

| Category | Item | Action | Justification |
| :--- | :--- | :--- | :--- |
| **Preserve** | Database table names (`users`, `enrollments`, `payments`, etc.) | **DO NOT TOUCH** | Production data integrity. Renaming tables would cause downtime and break active queries. |
| **Preserve** | Database column names (`payment_reference`, `credential_id`, etc.) | **DO NOT TOUCH** | Preserves all existing queries and relations. |
| **Preserve** | Existing certificate records (`PW-2026-...`) | **DO NOT TOUCH** | Historical credentials issued to students must remain 100% authentic and verifiable. |
| **Preserve** | Route URLs (`/internships/...`, `/verify/{id}`, `/payments/...`) | **DO NOT TOUCH** | External backlinks, QR codes on printed certificates, and search engine indexes must not break. |
| **Preserve** | Session cookie name (`pathway_session` or backwards-compatible fallback) | **DO NOT TOUCH** | Changing session cookie name logs out all currently active users on the live site. |
| **Preserve** | Server paths (`/var/www/pathway`) | **DO NOT TOUCH** | Azure VM web root and Nginx configurations point to `/var/www/pathway`. |
| **Update** | Customer-facing UI text, headings, badges, banners | **UPDATE** | Full brand conversion to InternProven. |
| **Update** | Logo and visual iconography | **UPDATE** | Modern geometric IP monogram and wordmark. |
| **Update** | OpenGraph, Twitter, SEO meta tags, Favicons | **UPDATE** | Social sharing previews and browser identity. |
| **Update** | PDF Certificate visual headers & issuer text | **UPDATE** | Future downloads carry InternProven credentials. |
| **Update** | Verification regex in `CertificateController.php` | **EXPAND** | Support both `PW-` (existing) and `IP-` (new) credentials. |
| **Update** | Email sender display name & notification templates | **UPDATE** | Customer communications clearly branded InternProven. |

---

## 5. Risk Assessment & Compatibility Considerations

1. **Risk:** Invalidation of existing student certificates.  
   **Mitigation:** The public verification endpoint regex `/^(PW|IP)-\d{4}-.../` will explicitly accept all existing `PW-2026-` credential IDs as well as future `IP-2026-` IDs. Database `credential_id` values will not be altered.

2. **Risk:** Session termination / forced logouts during deployment.  
   **Mitigation:** Keep `SESSION_COOKIE=pathway_session` intact in `.env` on production so existing session cookies remain recognized.

3. **Risk:** Broken image assets or Vite chunk hash mismatch.  
   **Mitigation:** Place all new vector logo assets in `resources/images/branding/` and import them through Vite, while also copying static fallbacks (`favicon.ico`, `favicon.svg`, `og-image.png`) into `public/`.

4. **Risk:** Resend delivery interruption.  
   **Mitigation:** `MAIL_FROM_ADDRESS` (`noreply@internproven.in`) is already verified on Resend and remains completely untouched. Only `MAIL_FROM_NAME` is changed from "Pathway" to "InternProven".

---

## 6. Recommended Implementation Sequence

```mermaid
flowchart TD
    A["Phase 0: Complete Branding Audit (Current Step)"] --> B["Phase 1: Brand Identity & Vector Asset Generation"]
    B --> C["Phase 2: Centralized Brand Configuration (PHP & TS)"]
    C --> D["Phase 3: Public Website & Shared Layouts Rebrand"]
    D --> E["Phase 4: Student Portal Rebranding"]
    E --> F["Phase 5: Admin Portal Rebranding"]
    F --> G["Phase 6: Certificate Generation & Verification Engine"]
    G --> H["Phase 7: Skill Passport & Resume Builder Rebrand"]
    H --> I["Phase 8: Resend Email Templates & Notifications"]
    I --> J["Phase 9: SEO, Open Graph & Web App Manifest"]
    J --> K["Phase 10: Regression Testing & Production Build"]
    K --> L["Phase 11: Deployment & Rollback Guide Creation"]
```

**Approval Status:** Audit complete and verified against live codebase. Ready to commence Phase 1.
