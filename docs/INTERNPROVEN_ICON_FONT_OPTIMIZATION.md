# INTERNPROVEN — MATERIAL SYMBOLS FONT OPTIMIZATION REPORT

**Document ID:** PERF-FONT-20261122  
**Platform:** InternProven (`https://internproven.in/`)  
**Scope:** Material Symbols Outlined Web Font Optimization  
**Date:** November 22, 2026  
**Status:** COMPLETE & VERIFIED  

---

## 1. Executive Summary

During the mobile UI overhaul of InternProven, the icon system was transitioned from Google Fonts CDN dependency to an offline-first bundle using the official `@material-symbols/svg-600` / `material-symbols` package. While this eliminated external network requests and guaranteed offline functionality, the default variable font file (`material-symbols-outlined.woff2`) introduced a **4,025,760-byte (3.84 MB)** payload into production client bundles.

Through font analysis and OpenType GSUB table pruning, we engineered a custom font subsetting pipeline that reduced the font size to **125,664 bytes (122.72 KB)** — achieving a **96.88% payload reduction (3.90 MB saved)** while preserving **100% of all 154 application icons**, complete ligature support, and full offline fidelity.

---

## 2. Technical Investigation: Why the Font Was ~4.02 MB

Inspection of `node_modules/material-symbols/material-symbols-outlined.woff2` using `fonttools` revealed:

1. **Massive Icon Catalog:**
   The original variable font contains **6,683 glyphs** covering every icon Google has designed across the entire Material Design specification.
2. **Variable Font Axes:**
   The font contains variable variation data tables (`gvar`, `fvar`, `STAT`), enabling continuous interpolation across Weight (`wght` 100–700), Fill (`FILL` 0–1), Grade (`GRAD` -25–200), and Optical Size (`opsz` 20–48).
3. **The OpenType GSUB Ligature Closure Problem:**
   Material Symbols relies on OpenType GSUB features (`rclt` and `rlig`) to render icons via text ligatures (e.g. typing the string `dashboard` within a `<span className="material-symbols-outlined">dashboard</span>` element substitutes the 9 individual character glyphs with a single composite icon glyph).
   - In Lookup 0 (ExtensionSubst Type 4 LigatureSubst), the font maintains **4,319 ligatures**.
   - Standard font subsetting with `--text="abcdefghijklmnopqrstuvwxyz_"` causes fonttools' layout closure algorithm to detect that *nearly every English word in the font can be constructed from the alphabet*.
   - As a result, standard character-range subsetting retained **6,204 glyphs out of 6,683** (yielding a negligible 5.19% reduction down to 3.81 MB).

---

## 3. Subsetting & Optimization Methodology

To safely subset the font without breaking ligature substitutions or dropping icons:

### Step 1: Complete Icon Inventory
We scanned every source file across `resources/js/` (React/Inertia pages, layouts, and components), `resources/views/` (Blade templates), and backend configuration files using multi-line and token-aware scanners. A total of **154 unique icon ligatures** were identified as actively used across public, student, and administrator workflows (including `calendar_today`, `play_circle`, `qr_code_2`, `payments`, etc.).

### Step 2: OpenType GSUB Table Pruning
Using `fontTools.ttLib`, we programmatically traversed the OpenType `GSUB` table and:
1. Pruned all `LigatureSubst` entries except those matching our target icon strings.
2. Extracted the exact component glyphs required to assemble those ligatures (the 26 Latin letters `a-z`, digits `0-9`, and `underscore`).
3. Retained the target icon glyphs mapped to their respective Unicode private-use areas and ligature outputs.

### Step 3: Lossless WOFF2 Compilation
With unneeded ligatures eliminated from the dependency graph, `fontTools.subset` cleanly discarded all 6,415 unused glyphs and variable variations. The resulting asset was compiled with Brotli compression at maximum quality (`--flavor=woff2 --glyph-names --no-hinting`).

---

## 4. Before vs. After Metrics

| Metric | Original Asset | Optimized Subset | Delta | % Change |
| :--- | :--- | :--- | :--- | :--- |
| **File Size (bytes)** | 4,025,760 bytes | 125,664 bytes | -3,900,096 bytes | **-96.88%** |
| **File Size (formatted)** | 3.84 MB | 122.72 KB | -3.72 MB | **-96.88%** |
| **Total Glyphs** | 6,683 glyphs | 268 glyphs | -6,415 glyphs | **-95.99%** |
| **GSUB Ligatures** | 4,319 ligatures | 206 ligatures | -4,113 ligatures | **-95.23%** |
| **Application Icon Coverage** | 154 / 154 (100%) | 154 / 154 (100%) | 0 missing | **100% Coverage** |
| **Vite Production Chunk** | 4.02 MB asset | 125.66 KB asset | -3.90 MB | **-96.88%** |

---

## 5. Verification & Testing

### A. Headless Chrome Ligature Rendering Test
We created an automated Puppeteer test (`scratch/test_font_render.cjs`) loading the subset font with base64 data URI in Google Chrome.
- **Assertion:** If a ligature fails to substitute into a single glyph, the text string (e.g. `account_balance` with 15 characters at 24px) renders with a bounding box width $> 100\text{px}$. A valid ligature renders with width $\le 32\text{px}$.
- **Result:** **154 / 154 icons passed** (100.0% ligature match, 0 failures).

### B. Offline Loading Verification
The font file is stored at `resources/fonts/material-symbols-outlined.woff2` and referenced locally via `@font-face` in `resources/css/app.css`:
```css
@font-face {
  font-family: 'Material Symbols Outlined';
  font-style: normal;
  font-weight: 100 700;
  font-display: block;
  src: url('../fonts/material-symbols-outlined.woff2') format('woff2');
}
```
Vite bundles this font into `public/build/assets/material-symbols-outlined-B0K9Psyd.woff2`. Zero external network calls are made to Google Fonts or external CDNs.

### C. Application-Wide Automated Route Check
The full automated responsive test suite verified all 30 application routes. Across all tested pages and viewports:
- **0 unrendered icon text strings** detected.
- **0 missing glyph boxes** (tofu/rectangles).
- Both mobile slide-out navigation drawers and desktop headers render crisp, perfectly aligned vector glyphs.

---

## 6. Maintenance & Extensibility

If new icons are introduced to InternProven in future development:
1. Run `py scratch/find_all_icons.cjs` (or add the icon name to `scratch/used_icons.json`).
2. Run `py scratch/build_optimized_subset.py`.
3. Run `npm run build` to update the bundled asset.
