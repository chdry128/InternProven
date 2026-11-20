# InternProven — Official Brand Guidelines

**Version:** 1.0  
**Effective Date:** November 20, 2026  
**Official Domain:** https://internproven.in  
**Official Tagline:** Real Experience. Verified Skills.  

---

## 1. Brand Essence & Positioning

### Brand Name
**InternProven**  
Always capitalize as **InternProven** (capital "I", capital "P", one word, no spaces or hyphens).  
*Never use: Intern Proven, Internproven, Intern-Proven, or Pathway.*

### Tagline
**Real Experience. Verified Skills.**  
Appears in all primary horizontal lockups, homepage hero, footer, and social sharing metadata.

### Brand Promise
InternProven helps ambitious students and emerging professionals transform academic learning into demonstrable, verifiable, real-world skills through structured virtual internships, mentor evaluations, and industry credentials.

### Brand Personality & Voice
- **Youthful & Energetic:** Dynamic, accessible, and motivating without being silly or childish.
- **Professional & Trustworthy:** Rigorous standards, verifiable accomplishments, enterprise-ready credentials.
- **Career-Focused:** Practical outcomes, measurable competencies, and job-ready portfolios.
- **Empowering & Direct:** Clear instructions, encouraging milestones, and actionable rubric feedback.

---

## 2. Logo System

The InternProven mark combines the structured vertical foundation of the letter **"I"** with the dynamic forward loop of the letter **"P"**, punctuated by an integrated precision **verification checkmark**. This represents the bridge between individual ambition ("I") and proven competency ("P").

### 2.1 Logo Variants

| Variant | Filename | Primary Use Case |
| :--- | :--- | :--- |
| **Primary Horizontal** | `internproven-logo.svg` | Main web navigation, public headers, official documents, login/register headers. |
| **White on Dark** | `internproven-logo-white.svg` | Dark footers, hero overlays, dark mode UI, promotional banners. |
| **Compact Monogram Icon** | `internproven-icon.svg` | Mobile navigation, browser favicon, app icons, social avatars, dashboard sidebar. |
| **Monochrome** | `internproven-monochrome.svg` | Black-and-white print documents, single-color receipts, monochrome certificates. |
| **Favicon** | `favicon.ico`, `favicon.svg` | Browser tabs, bookmarks, mobile home screen shortcuts. |
| **Social Card (OG)** | `og-image.png` (1200x630) | Open Graph social previews on LinkedIn, Twitter/X, WhatsApp, Slack, and Discord. |

### 2.2 Clearspace & Sizing Rules
- **Minimum Clearspace:** Maintain a minimum clear zone equal to 50% of the icon width (`0.5X`) around the wordmark and icon.
- **Minimum Size (Horizontal):** 140px width in digital applications.
- **Minimum Size (Icon only):** 20px x 20px (SVG) / 16px x 16px (Favicon).
- **Aspect Ratio:** Never stretch, distort, shear, or recolor the individual mark components arbitrarily.

---

## 3. Brand Color Palette

InternProven preserves and elevates the classic navy and evergreen identity, engineered for optimal contrast, legibility, and WCAG 2.2 AA accessibility.

### 3.1 Primary Brand Colors

```
+-----------------------------------------------------------------+
| Deep Navy         | Evergreen         | Vibrant Mint (Accent)   |
| #142B4A           | #187A63           | #2ED3B7                 |
| rgb(20, 43, 74)   | rgb(24, 122, 99)  | rgb(46, 211, 183)       |
+-----------------------------------------------------------------+
```

- **Deep Navy (`#142B4A`):** Core foundation color. Conveys stability, institutional authority, and intellectual rigor.
- **Evergreen (`#187A63`):** Primary action color. Represents career growth, practical progress, and real-world achievement.
- **Vibrant Mint (`#2ED3B7`):** Precision accent for verified checkmarks, status highlights, and active milestone completion.

### 3.2 Neutral Palette

| Token | Hex Value | Usage |
| :--- | :--- | :--- |
| **Background Canvas** | `#F5F7FA` | Primary page canvas, light container fills. |
| **Card White** | `#FFFFFF` | Surfaces, elevated cards, modals, form inputs. |
| **Primary Text** | `#172B43` | Main headings, body copy, active navigation labels. |
| **Secondary Text** | `#64748B` | Subheadings, dates, timestamps, subtle metadata. |
| **Border Slate** | `#E2E8F0` | Card borders, dividers, subtle separators. |
| **Muted Fill** | `#EDF2F7` | Disabled buttons, inactive task cards, tag chips. |

---

## 4. Typography

### Primary Font Family
**Inter** (`sans-serif`)  
Google Fonts / System Fallback: `-apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif`.

### Hierarchy & Scale

| Style | Tailwind Class | Size / Line Height | Weight | Application |
| :--- | :--- | :--- | :--- | :--- |
| **Display Hero** | `text-4xl sm:text-5xl lg:text-6xl` | 36px–60px / 1.1 | 800 (Extrabold) | Homepage hero headline |
| **Page Headline** | `text-2xl sm:text-3xl` | 24px–30px / 1.25 | 700 (Bold) | Dashboard, catalog, syllabus headers |
| **Section Title** | `text-xl sm:text-2xl` | 20px–24px / 1.3 | 700 (Bold) | Feature blocks, milestone titles |
| **Card Heading** | `text-base sm:text-lg` | 16px–18px / 1.4 | 600 (Semibold) | Internship cards, rubric items |
| **Body Standard** | `text-sm sm:text-base` | 14px–16px / 1.5 | 400 (Regular) / 500 | Explanatory copy, task briefs |
| **Tagline / Monospace** | `text-[10px] sm:text-xs` | 10px–12px / 1.4 | 700 / Tracking: 1.5px | Brand subtext, credential ID codes |

---

## 5. UI & Component Branding Guidelines

### 5.1 Buttons & Interactive Elements
- **Primary CTA:** Solid Evergreen `#187A63` with white text. Hover state: `#13614F`. Border-radius: `rounded-xl` (12px).
- **Secondary CTA:** Navy outline or ghost button with `#142B4A` text.
- **Verification Badges:** Soft emerald fill `#ECFDF5` with `#065F46` text and `#A7F3D0` border.

### 5.2 Header & Navigation
- Stickied top bar with `bg-white/95 backdrop-blur-md border-b border-slate-200/80`.
- Display horizontal `BrandLogo` with the official tagline on desktop viewports.
- Responsive mobile drawer displaying compact `BrandLogo` and student profile avatar.

### 5.3 Student Portal & Workspace
- Sidebar background: `#FFFFFF` with `#E2E8F0` right border.
- Active menu indicator: Solid evergreen pill or emerald accent left border with `#187A63` icon tint.
- Task workspace: Clean, distraction-free environment highlighting instructions, rubrics, and submission dropzones.

---

## 6. Certificate Branding System

### 6.1 Layout & Visual Identity
- **Orientation:** Landscape A4 (842 x 595 pt).
- **Header:** `INTERNPROVEN ACADEMIC & PROFESSIONAL REGISTRY`.
- **Title:** `CERTIFICATE OF COMPLETION` with evergreen decorative underline.
- **Recipient Section:** Prominent student name in Deep Navy `#142B4A`.
- **Program & Hours:** Dynamic internship title and verified practical project hours.
- **Security Footer:** Official Credential ID (`IP-2026-XXXXXXXX` or historical `PW-2026-XXXXXXXX`), issue date, evaluation authority, live verification URL, and QR code.
- **Border:** Dual-tone structural framing with Deep Navy outer band and Evergreen fine inner line with corner accents.

### 6.2 Backward Compatibility
- Existing certificates with IDs like `PW-2026-...` are permanently valid and verified worldwide.
- Newly generated certificates will use the `IP-2026-` credential prefix.
- Verification URLs (`/verify/{credentialId}`) resolve seamlessly regardless of prefix.

---

## 7. Email & Communication Branding (Resend)

### 7.1 Sender Configuration
- **Sender Name:** `InternProven`
- **Sender Email:** `noreply@internproven.in`
- **Reply-To:** `support@internproven.in`

### 7.2 Email Template Design
- **Header:** Deep navy container with centered InternProven logo and tagline.
- **Body:** Clean white card with high-contrast text and evergreen action buttons.
- **Footer:** Official InternProven signoff:
  ```
  InternProven — Real Experience. Verified Skills.
  Practical virtual internships for emerging professionals.
  https://internproven.in
  ```
