/**
 * InternProven Centralized Brand Configuration
 * Unified source of truth for platform identity, copy, and visual tokens.
 */

export const BRAND = {
  name: 'InternProven',
  tagline: 'Real Experience. Verified Skills.',
  domain: 'https://internproven.in',
  supportEmail: 'support@internproven.in',
  contactEmail: 'contact@internproven.in',

  colors: {
    navy: '#142B4A',
    evergreen: '#187A63',
    mint: '#2ED3B7',
    background: '#F5F7FA',
    surface: '#FFFFFF',
    textPrimary: '#172B43',
    textSecondary: '#64748B',
    border: '#E2E8F0',
  },

  seo: {
    defaultTitle: 'InternProven — Real Experience. Verified Skills.',
    defaultDescription:
      'InternProven helps students gain practical internship experience, complete real-world projects, earn verified certificates and build professional portfolios.',
    ogImage: '/og-image.png',
  },

  assets: {
    logoSvg: '/images/branding/brand-mark.png',
    logoWhiteSvg: '/images/branding/brand-mark-white.png',
    iconSvg: '/images/branding/brand-mark.png',
    monochromeSvg: '/images/branding/brand-mark.png',
    markPng: '/images/branding/brand-mark.png',
    markWhitePng: '/images/branding/brand-mark-white.png',
    icon256Png: '/images/branding/brand-icon-256.png',
    faviconSvg: '/favicon.svg?v=3',
    faviconIco: '/favicon.ico?v=3',
    ogImage: '/og-image.png',
  },

  issuer: {
    name: 'InternProven',
    registry: 'INTERNPROVEN ACADEMIC & PROFESSIONAL REGISTRY',
    authority: 'InternProven Directorate of Academic & Industry Certification',
  },
} as const;

export default BRAND;
