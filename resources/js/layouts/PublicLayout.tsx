import { useState, useEffect, useRef } from 'react';
import type { ReactNode } from 'react';
import { Link } from '@inertiajs/react';
import { BrandLogo } from '../components/branding/BrandLogo';

interface PublicLayoutProps {
  children: ReactNode;
}

export default function PublicLayout({ children }: PublicLayoutProps) {
  const [mobileMenuOpen, setMobileMenuOpen] = useState(false);
  const triggerRef = useRef<HTMLButtonElement | null>(null);
  const drawerRef = useRef<HTMLElement | null>(null);
  const closeButtonRef = useRef<HTMLButtonElement | null>(null);

  // Lock background body scroll and manage focus when mobile drawer is toggled
  useEffect(() => {
    if (mobileMenuOpen) {
      document.body.style.overflow = 'hidden';
      // Shift focus to close button inside drawer for keyboard / screen reader users
      const timer = setTimeout(() => {
        closeButtonRef.current?.focus();
      }, 50);
      return () => clearTimeout(timer);
    } else {
      document.body.style.overflow = '';
    }
    return () => {
      document.body.style.overflow = '';
    };
  }, [mobileMenuOpen]);

  // Handle Escape key and focus trap inside the drawer
  useEffect(() => {
    const handleKeyDown = (e: KeyboardEvent) => {
      if (!mobileMenuOpen) return;

      if (e.key === 'Escape') {
        e.preventDefault();
        setMobileMenuOpen(false);
        triggerRef.current?.focus();
        return;
      }

      if (e.key === 'Tab' && drawerRef.current) {
        const focusableElements = drawerRef.current.querySelectorAll<HTMLElement>(
          'button, [href], input, select, textarea, [tabindex]:not([tabindex="-1"])'
        );
        if (focusableElements.length === 0) return;

        const firstElement = focusableElements[0];
        const lastElement = focusableElements[focusableElements.length - 1];

        if (e.shiftKey && document.activeElement === firstElement) {
          e.preventDefault();
          lastElement.focus();
        } else if (!e.shiftKey && document.activeElement === lastElement) {
          e.preventDefault();
          firstElement.focus();
        }
      }
    };

    window.addEventListener('keydown', handleKeyDown);
    return () => window.removeEventListener('keydown', handleKeyDown);
  }, [mobileMenuOpen]);

  const handleCloseDrawer = () => {
    setMobileMenuOpen(false);
    triggerRef.current?.focus();
  };

  const publicNavLinks = [
    { label: 'Explore Internships', href: '/explore', icon: 'travel_explore' },
    { label: 'Verify Certificate', href: '/verify', icon: 'workspace_premium' },
    { label: 'Verify Offer Letter', href: '/verify-offer-letter', icon: 'description' },
  ];

  return (
    <div className="min-h-screen flex flex-col bg-[#F8F9FA] text-slate-800 antialiased font-sans selection:bg-[#187A63] selection:text-white">
      {/* WCAG 2.2 Skip to Content link */}
      <a
        href="#main"
        className="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-[100] focus:px-4 focus:py-2 focus:bg-[#187A63] focus:text-white focus:font-semibold focus:rounded-xl focus:shadow-lg focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#187A63]"
      >
        Skip to content
      </a>

      {/* Public Top Navigation Bar */}
      <header className="sticky top-0 z-40 w-full bg-white/95 backdrop-blur-md border-b border-slate-200/80 shadow-xs">
        <div className="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-2">
          {/* Brand Logo & Name */}
          <Link href="/" className="flex items-center group hover:opacity-95 transition-opacity shrink min-w-0">
            <BrandLogo variant="horizontal" size="sm" className="hidden sm:flex" />
            <BrandLogo variant="horizontal" size="sm" showTagline={false} className="sm:hidden" />
          </Link>

          {/* Center Navigation Links (Desktop) */}
          <nav className="hidden md:flex items-center space-x-6 text-sm font-semibold text-slate-600">
            {publicNavLinks.map((item) => (
              <Link
                key={item.href}
                href={item.href}
                className="hover:text-[#187A63] transition-colors"
              >
                {item.label}
              </Link>
            ))}
          </nav>

          {/* Right Action Buttons */}
          <div className="flex items-center space-x-1 sm:space-x-3 shrink-0">
            <Link
              href="/login"
              className="px-2 sm:px-4 py-2 text-xs sm:text-sm font-semibold text-slate-700 hover:text-[#142B4A] transition-colors"
            >
              Sign in
            </Link>
            <Link
              href="/register"
              className="px-3 sm:px-5 py-1.5 sm:py-2 text-xs sm:text-sm font-semibold text-white bg-[#187A63] hover:bg-[#13614F] rounded-xl shadow-xs transition-all hover:shadow-sm"
            >
              <span className="hidden xs:inline sm:inline">Sign up free</span>
              <span className="xs:hidden sm:hidden">Sign up</span>
            </Link>

            {/* Mobile Hamburger Trigger */}
            <button
              ref={triggerRef}
              type="button"
              id="public-mobile-menu-trigger"
              onClick={() => setMobileMenuOpen(!mobileMenuOpen)}
              className="md:hidden p-2 rounded-xl text-slate-600 hover:bg-slate-100 transition-colors min-h-[44px] min-w-[44px] flex items-center justify-center cursor-pointer"
              aria-label={mobileMenuOpen ? 'Close navigation menu' : 'Open navigation menu'}
              aria-expanded={mobileMenuOpen}
              aria-controls="public-mobile-drawer"
              aria-haspopup="dialog"
            >
              <span className="material-symbols-outlined text-[24px]">
                {mobileMenuOpen ? 'close' : 'menu'}
              </span>
            </button>
          </div>
        </div>
      </header>

      {/* Mobile Slide-Out Drawer */}
      <aside
        ref={drawerRef}
        id="public-mobile-drawer"
        role="dialog"
        aria-modal="true"
        aria-label="Public Navigation Menu"
        tabIndex={-1}
        className={`fixed inset-y-0 left-0 w-72 sm:w-80 max-w-[85vw] bg-white border-r border-slate-200 z-50 flex flex-col justify-between transition-transform duration-300 ease-in-out md:hidden ${mobileMenuOpen ? 'translate-x-0 shadow-2xl' : '-translate-x-full'
          }`}
      >
        <div className="flex flex-col flex-1 overflow-y-auto">
          {/* Drawer Header */}
          <div className="p-4 flex items-center justify-between border-b border-slate-100">
            <Link
              href="/"
              onClick={handleCloseDrawer}
              className="flex items-center hover:opacity-90 transition-opacity"
            >
              <BrandLogo variant="horizontal" size="sm" showTagline={false} />
            </Link>
            <button
              ref={closeButtonRef}
              type="button"
              onClick={handleCloseDrawer}
              className="p-2 rounded-xl text-slate-500 hover:bg-slate-100 transition-colors min-h-[44px] min-w-[44px] flex items-center justify-center cursor-pointer"
              aria-label="Close navigation drawer"
            >
              <span className="material-symbols-outlined text-[22px]">close</span>
            </button>
          </div>

          {/* Navigation Links */}
          <nav className="p-3 flex flex-col gap-1 flex-1">
            <Link
              href="/"
              onClick={handleCloseDrawer}
              className="flex items-center gap-3 px-3.5 py-3 rounded-xl font-medium text-sm text-slate-700 hover:bg-slate-50 hover:text-[#187A63] transition-colors min-h-[44px]"
            >
              <span className="material-symbols-outlined text-[20px] text-slate-400">home</span>
              <span>Home</span>
            </Link>
            {publicNavLinks.map((item) => (
              <Link
                key={item.href}
                href={item.href}
                onClick={handleCloseDrawer}
                className="flex items-center gap-3 px-3.5 py-3 rounded-xl font-medium text-sm text-slate-700 hover:bg-slate-50 hover:text-[#187A63] transition-colors min-h-[44px]"
              >
                <span className="material-symbols-outlined text-[20px] text-[#187A63]">
                  {item.icon}
                </span>
                <span>{item.label}</span>
              </Link>
            ))}
          </nav>
        </div>

        {/* Drawer Footer Actions */}
        <div className="p-4 border-t border-slate-100 bg-slate-50 flex flex-col gap-2 shrink-0">
          <Link
            href="/login"
            onClick={handleCloseDrawer}
            className="w-full flex items-center justify-center px-4 py-2.5 rounded-xl border border-slate-300 font-semibold text-sm text-slate-700 hover:bg-white transition-colors min-h-[44px]"
          >
            Sign in
          </Link>
          <Link
            href="/register"
            onClick={handleCloseDrawer}
            className="w-full flex items-center justify-center px-4 py-2.5 rounded-xl bg-[#187A63] hover:bg-[#13614F] text-white font-semibold text-sm shadow-xs transition-colors min-h-[44px]"
          >
            Sign up free
          </Link>
        </div>
      </aside>

      {/* Backdrop Overlay */}
      {mobileMenuOpen && (
        <div
          className="fixed inset-0 bg-slate-900/60 backdrop-blur-xs z-40 md:hidden transition-opacity"
          onClick={handleCloseDrawer}
          aria-hidden="true"
        />
      )}

      {/* Main Content Area */}
      <main id="main" className="flex-1 flex flex-col" aria-hidden={mobileMenuOpen ? 'true' : undefined}>
        {children}
      </main>

      {/* Public Footer */}
      <footer className="w-full bg-white border-t border-slate-200/80 py-6 text-center text-xs text-slate-500" aria-hidden={mobileMenuOpen ? 'true' : undefined}>
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-2">
          <span>© 2026 InternProven · Real Experience. Verified Skills.</span>
          <span className="text-slate-400">Practical Career Development Platform</span>
        </div>
      </footer>
    </div>
  );
}
