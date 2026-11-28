---
name: Academic Trust
colors:
  surface: '#f8f9ff'
  surface-dim: '#cbdbf5'
  surface-bright: '#f8f9ff'
  surface-container-lowest: '#ffffff'
  surface-container-low: '#eff4ff'
  surface-container: '#e5eeff'
  surface-container-high: '#dce9ff'
  surface-container-highest: '#d3e4fe'
  on-surface: '#0b1c30'
  on-surface-variant: '#3f4944'
  inverse-surface: '#213145'
  inverse-on-surface: '#eaf1ff'
  outline: '#6f7973'
  outline-variant: '#bec9c2'
  surface-tint: '#1b6b50'
  primary: '#00523a'
  on-primary: '#ffffff'
  primary-container: '#1b6b50'
  on-primary-container: '#9de9c7'
  inverse-primary: '#8ad6b5'
  secondary: '#49607c'
  on-secondary: '#ffffff'
  secondary-container: '#c7dfff'
  on-secondary-container: '#4b637e'
  tertiary: '#663f00'
  on-tertiary: '#ffffff'
  tertiary-container: '#865400'
  on-tertiary-container: '#ffd29e'
  error: '#ba1a1a'
  on-error: '#ffffff'
  error-container: '#ffdad6'
  on-error-container: '#93000a'
  primary-fixed: '#a6f2d0'
  primary-fixed-dim: '#8ad6b5'
  on-primary-fixed: '#002115'
  on-primary-fixed-variant: '#00513a'
  secondary-fixed: '#d1e4ff'
  secondary-fixed-dim: '#b0c9e8'
  on-secondary-fixed: '#011d35'
  on-secondary-fixed-variant: '#314863'
  tertiary-fixed: '#ffddb8'
  tertiary-fixed-dim: '#ffb95f'
  on-tertiary-fixed: '#2a1700'
  on-tertiary-fixed-variant: '#653e00'
  background: '#f8f9ff'
  on-background: '#0b1c30'
  surface-variant: '#d3e4fe'
typography:
  headline-lg:
    fontFamily: Inter
    fontSize: 32px
    fontWeight: '700'
    lineHeight: 40px
  headline-lg-mobile:
    fontFamily: Inter
    fontSize: 26px
    fontWeight: '700'
    lineHeight: 32px
  headline-md:
    fontFamily: Inter
    fontSize: 22px
    fontWeight: '600'
    lineHeight: 28px
  headline-sm:
    fontFamily: Inter
    fontSize: 18px
    fontWeight: '600'
    lineHeight: 24px
  body-lg:
    fontFamily: Inter
    fontSize: 16px
    fontWeight: '400'
    lineHeight: 24px
  body-md:
    fontFamily: Inter
    fontSize: 14px
    fontWeight: '400'
    lineHeight: 20px
  body-sm:
    fontFamily: Inter
    fontSize: 12px
    fontWeight: '400'
    lineHeight: 16px
  label-lg:
    fontFamily: Inter
    fontSize: 14px
    fontWeight: '600'
    lineHeight: 20px
  label-md:
    fontFamily: Inter
    fontSize: 12px
    fontWeight: '500'
    lineHeight: 16px
  label-sm:
    fontFamily: Inter
    fontSize: 11px
    fontWeight: '600'
    lineHeight: 14px
rounded:
  sm: 0.25rem
  DEFAULT: 0.5rem
  md: 0.75rem
  lg: 1rem
  xl: 1.5rem
  full: 9999px
spacing:
  gutter: 1rem
  margin: 1rem
  space-xs: 0.25rem
  space-sm: 0.5rem
  space-md: 1rem
  space-lg: 1.5rem
  space-xl: 2rem
---

## Brand & Style

This design system establishes an academic-professional SaaS aesthetic tailored for mobile-first higher education workflows. It balances institutional authority with accessible student clarity. The visual language is structured, composed, and distraction-free, prioritizing task completion, schedule tracking, and grade monitoring.

### Design Movement & Core Principles
- **Institutional Modernism**: Clear typographic hierarchy paired with functional, slate-tinted structural layouts that project dependability.
- **Systematic Focus**: High contrast between background planes and interactive components to minimize visual fatigue during prolonged review sessions.
- **Purposeful Restraint**: Restrained color allocation, reserving high-saturation emerald and amber accents strictly for status updates, key actions, and academic milestones.

## Colors

The palette employs deep academic navies for structure, evergreen emerald for primary interactions and affirmative states, and soft slate planes to maintain clear content separation.

### Color Tiers
- **Primary Accent (`#1B6B50`)**: Used for affirmative calls-to-action, primary indicators, and verified status badges. Hover/pressed states resolve to `#14533D` and `#124433`.
- **Secondary Institutional (`#0F2942`)**: Anchors global headers, active bottom tab bars, and primary modal crowns. Deep foundation states resolve to `#0A1B2C`.
- **Surfaces & Canvases**: Base canvas is `#F8FAFC`, layered containers utilize `#F1F5F9`, and dividers/structural outlines use `#E2E8F0`.
- **Typography**: Primary content reads at `#0F172A`, secondary metadata at `#334155`, and muted hints at `#64748B`.
- **Feedback & Semantics**: Warning states use amber (`#F59E0B` text on `#FEF3C7` background); critical error states use rose (`#EF4444` text on `#FEE2E2` background).

## Typography

Typography relies entirely on Inter to ensure clean rendering on dense mobile viewports.

### Scale Application
- **Headlines**: `headline-lg-mobile` anchors screen-level dashboard headers, snapping down from desktop equivalents to preserve viewport space. `headline-sm` governs section grouping and course cards.
- **Body Text**: `body-md` is standard for course descriptions, assignment prompts, and notification feeds.
- **Labels & Microcopy**: `label-sm` is reserved for all-caps section metadata and pill badges, while `label-md` powers tab bar items and button labels.

## Layout & Spacing

The layout model is mobile-first, adopting a strict fluid column grid with constrained margins to prioritize thumb-reach zones.

### Grid & Margins
- **Mobile Viewports (<640px)**: 4-column fluid layout with `margin: 1rem` (`16px`) and `gutter: 1rem` (`16px`).
- **Tablet / Large Handhelds (≥640px)**: 8-column layout expanding canvas margins to `1.5rem` (`24px`).
- **Rhythm**: Element stacking within cards relies on `space-sm` (`8px`) for tight pairings and `space-md` (`16px`) for section division. Outer card margins maintain `space-lg` (`24px`) clearance from navigation controls.

## Elevation & Depth

Visual hierarchy uses crisp 1px borders paired with subtle, low-opacity ambient shadows to avoid muddy visuals on high-DPI screens.

### Depth Strategies
- **Base Level (Canvas)**: `#F8FAFC` flat surface with zero elevation.
- **Card Tier**: Surfaces use `#FFFFFF` bounded by a `1px solid #E2E8F0` border and an ambient shadow (`0 1px 3px rgba(15, 41, 66, 0.05), 0 1px 2px rgba(15, 41, 66, 0.03)`).
- **Floating Overlays & Menus**: Active dropdowns and bottom sheets use `#FFFFFF` bounded by `#E2E8F0` with a elevated shadow (`0 8px 24px rgba(15, 41, 66, 0.08)`).
- **Navigation Bars**: Pinned top headers and persistent bottom tab bars use high-clarity background fills (`#FFFFFF` or `#0F2942`) with standard edge borders rather than blurred fills.

## Shapes

The shape system provides balanced structural cards with soft, approachable interaction surfaces.

### Corner Radii Guidelines
- **Base Radius (`0.5rem` / `8px`)**: Input fields, utility dropdowns, standard buttons, and small progress meters.
- **Card Containers (`1rem` to `1.25rem` / `16px` to `20px`)**: Used for assignment cards, course module blocks, and modal bottom sheets.
- **Pills / Status Chips**: Fully rounded pill shapes (`9999px`) reserved specifically for academic status indicators, term tags, and category chips.

## Components

### Buttons
- **Primary**: Background `#1B6B50`, text `#FFFFFF`, border-radius `8px`, vertical padding `12px`, horizontal padding `16px`. Active/pressed shifts to `#14533D`.
- **Secondary**: Background `#F1F5F9`, text `#0F2942`, border `1px solid #E2E8F0`. Hover/active shifts to `#E2E8F0`.
- **Destructive**: Background `#FEE2E2`, text `#EF4444`, border `1px solid #FECACA`.

### Badges & Status Pills
- Pill badges feature a height of `24px`, horizontal padding of `10px`, font `label-sm`, and fully rounded ends (`9999px`).
- **Active/Complete**: Background `#E6F4EA`, text `#14533D`.
- **Warning/Pending**: Background `#FEF3C7`, text `#B45309`.
- **Alert/Overdue**: Background `#FEE2E2`, text `#B91C1C`.

### Form Controls
- **Input Fields**: Height `44px` for touch targets, background `#FFFFFF`, border `1px solid #E2E8F0`, corner radius `8px`. Active focus state triggers a `2px` ring in `#1B6B50`.
- **Checkboxes & Radios**: Size `20px`, border `1.5px solid #64748B`, switching to filled `#1B6B50` when selected.

### Cards
- White background (`#FFFFFF`), `16px` or `20px` corner radius, `1px solid #E2E8F0` border, `16px` inner padding. Header metadata sits separated by subtle `1px solid #F1F5F9` divider lines.

### Navigation Architecture
- **Top App Bar**: Height `56px`, background `#FFFFFF` or `#0F2942`, displaying active screen title and leading navigational back/menu icon with a minimum `44x44px` tap target.
- **Bottom Tab Bar**: Height `64px` plus device home-indicator inset, fixed at bottom with top border `1px solid #E2E8F0`. Features 4–5 core destinations using 24px line icons and `label-sm` labels. Inactive color `#64748B`, active color `#1B6B50`.