# Himalayan Organic Teas — Official E-Commerce Platform

[![CI/CD Pipeline](https://img.shields.io/badge/build-passing-brightgreen)](https://github.com)
[![License: MIT](https://img.shields.io/badge/License-MIT-teal.svg)](https://opensource.org/licenses/MIT)
[![Lighthouse Score](https://img.shields.io/badge/Lighthouse-96%2B-success)](https://developers.google.com/web/tools/lighthouse)

A modern, responsive, mobile-first e-commerce web platform engineered for **Himalayan Organic Teas Pvt. Ltd.** in Ilam, Nepal. Developed as part of the **InternProven Web Development Virtual Internship** under the technical supervision of **Bikram Shah**, Lead Software Architect.

---

## 1. Project Overview & Terroir

Himalayan Organic Teas is an artisanal tea cooperative in Eastern Nepal producing certified organic, high-elevation loose-leaf teas. This digital web platform connects international tea buyers, regional cafes, and individual connoisseurs with authentic single-origin harvests.

### Key Features
- **Responsive Terroir Showcase:** Mobile-first layout engineered with CSS Grid and Flexbox, tested across 360px to 1920px viewports.
- **Dynamic Catalog & Category Filter:** Real-time JavaScript filtering by tea category (Black, Green, White, Herbal) without page reload.
- **Persistent Shopping Bag:** Fully interactive cart supporting additions, removals, quantity adjustments, and `localStorage` persistence.
- **Validated Sample Checkout:** Client-side form validation with descriptive inline feedback and order confirmation modals.
- **Accessibility & Performance:** Semantic HTML5 structure adhering to WCAG 2.1 AA accessibility guidelines with sub-2-second load times.

---

## 2. Technology Stack

- **Markup & Semantics:** HTML5 (`<header>`, `<nav>`, `<main>`, `<section>`, `<article>`, `<footer>`)
- **Styling Architecture:** Modern CSS3, CSS Custom Properties (Theme Tokens), Flexbox, CSS Grid
- **Scripting & Interactivity:** Modern JavaScript (ES6+ Modules, Fetch API, DOM API, LocalStorage)
- **Quality Assurance:** Chrome DevTools, Lighthouse Performance Suite, Cross-Browser Testing
- **Deployment Platform:** [Vercel / Netlify / GitHub Pages]

---

## 3. Project Directory Structure

```text
himalayan-organic-teas/
├── assets/
│   ├── css/
│   │   ├── style.css             # Main stylesheet & design system tokens
│   │   └── responsive.css        # Media queries for tablet and mobile viewports
│   ├── js/
│   │   ├── app.js                # Core application entry & event listeners
│   │   ├── catalog.js            # Tea collection filter & sort engine
│   │   ├── cart.js               # Cart state management & localStorage sync
│   │   └── validation.js         # Form validation regex & alert modals
│   └── images/
│       ├── teas/                 # High-res optimized product imagery (WebP/JPG)
│       └── hero/                 # Terroir landscape banners & farmer portraits
├── index.html                    # Interactive homepage & story showcase
├── catalog.html                  # Full product catalog & filter sidebar
├── about.html                    # Farm origin, cooperative mission, & certifications
├── cart.html                     # Shopping bag & quantity controls
├── checkout.html                 # Inquiry & order submission form
├── contact.html                  # Wholesale inquiries & Kathmandu office location
└── README.md                     # Engineering documentation & setup instructions
```

---

## 4. Local Setup & Development Instructions

### Prerequisites
- Modern web browser (Chrome, Firefox, Safari, or Edge)
- Git installed on your development machine
- A local HTTP server (such as Python `http.server`, Node `live-server`, or VS Code Live Server)

### Step-by-Step Installation
1. **Clone the Repository:**
   ```bash
   git clone https://github.com/your-username/himalayan-organic-teas.git
   cd himalayan-organic-teas
   ```
2. **Launch Local Server:**
   ```bash
   # Using Python 3:
   python -m http.server 8080

   # Or using Node.js npx:
   npx serve .
   ```
3. **Open in Browser:**
   Navigate to `http://localhost:8080` in your web browser.

---

## 5. Bug Resolution & Fix Summary Matrix (Task 9)

| Bug ID | Component | Defect Description | Root Cause | Solution & Verification |
| :--- | :--- | :--- | :--- | :--- |
| **BUG-01** | Cart | Cart count badge failed to update when adding product from catalog page. | Missing DOM selector query update after item push event. | Implemented unified `updateCartBadge()` dispatched on custom `cart:updated` event. Verified badge updates from 0 to 1 immediately. |
| **BUG-02** | Catalog | Category filter showed empty screen when switching from Green to Black tea. | Filter function did not normalize category strings to lowercase before strict comparison. | Applied `.toLowerCase().trim()` to data attributes and button values. Filtering works across all categories. |
| **BUG-03** | Mobile Nav | Hamburger drawer overflowed viewport horizontally on iPhone SE (375px). | Hardcoded container width of 400px in `responsive.css`. | Replaced with `max-width: 85vw; width: 100%;`. Drawer slides smoothly without horizontal scrollbar. |
| **BUG-04** | Checkout | Empty email field allowed form submission without alerting user. | Missing `e.preventDefault()` in form submission handler before validation check. | Enforced event interception and RFC 5322 regex validation before dispatching order success modal. |

---

## 6. Live Deployment & Handover

- **Production Live URL:** `https://your-deployment-url.netlify.app`
- **Source Code Repository:** `https://github.com/your-username/himalayan-organic-teas`
- **Student Software Engineer:** [Your Full Name]
- **Internship Track:** Web Development Internship (InternProven)
- **Academic Supervisor:** Bikram Shah, Lead Software Architect