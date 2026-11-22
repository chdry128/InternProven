import React, { useState, useEffect, useRef } from 'react';
import { Link, usePage, router, useForm } from '@inertiajs/react';
import { LogOut, Key, X } from 'lucide-react';
import { BrandLogo } from '../components/branding/BrandLogo';

interface AdminLayoutProps {
  children: React.ReactNode;
  currentPath?: string;
}

export const AdminLayout: React.FC<AdminLayoutProps> = ({ children, currentPath = 'programs' }) => {
  const { props } = usePage<any>();
  const flash = props?.flash || {};
  const [flashDismissed, setFlashDismissed] = useState(false);
  const [showPasswordModal, setShowPasswordModal] = useState(false);
  const [mobileMenuOpen, setMobileMenuOpen] = useState(false);

  const triggerRef = useRef<HTMLButtonElement | null>(null);
  const drawerRef = useRef<HTMLElement | null>(null);
  const closeButtonRef = useRef<HTMLButtonElement | null>(null);

  const authUser = props?.auth?.user;
  const adminName = authUser?.name || 'Platform Administrator';
  const adminRole = authUser?.institution || 'Academic Evaluator';
  const adminInitials = adminName
    .split(' ')
    .filter(Boolean)
    .map((n: string) => n[0])
    .join('')
    .slice(0, 2)
    .toUpperCase() || 'AD';

  const navItems = [
    { id: 'programs', label: 'Programs & Tasks', href: '/admin/programs', icon: 'layers' },
    { id: 'submissions', label: 'Review Queue', href: '/admin/submissions', icon: 'rate_review' },
    { id: 'payments', label: 'Payments', href: '/admin/payments', icon: 'payments' },
    { id: 'certificates', label: 'Certificates Ledger', href: '/admin/certificates', icon: 'workspace_premium' },
    { id: 'offer-letters', label: 'Offer Letters', href: '/admin/offer-letters', icon: 'description' },
    { id: 'settings', label: 'Payment Settings', href: '/admin/settings/payments', icon: 'qr_code_2' },
  ];

  const handleCloseDrawer = () => {
    setMobileMenuOpen(false);
    triggerRef.current?.focus();
  };

  // Lock background body scroll and manage focus when mobile drawer is open
  useEffect(() => {
    if (mobileMenuOpen) {
      document.body.style.overflow = 'hidden';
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

  // Support Escape key to dismiss mobile drawer and trap focus within it
  useEffect(() => {
    const handleKeyDown = (e: KeyboardEvent) => {
      if (!mobileMenuOpen) return;

      if (e.key === 'Escape') {
        e.preventDefault();
        handleCloseDrawer();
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

  return (
    <div className="min-h-screen bg-surface flex flex-col font-body-md text-on-surface antialiased">
      {/* WCAG 2.2 Skip to Content Link */}
      <a
        href="#main"
        className="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-[100] focus:px-4 focus:py-2 focus:bg-[#187A63] focus:text-white focus:font-semibold focus:rounded-xl focus:shadow-lg focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#187A63]"
      >
        Skip to content
      </a>

      {/* Top Admin Header Bar */}
      <header className="sticky top-0 z-40 bg-surface-container-lowest/95 backdrop-blur border-b border-outline-variant/30 px-3 sm:px-4 lg:px-4 xl:px-6 py-2.5 shadow-xs">
        <div className="max-w-7xl mx-auto flex items-center justify-between gap-1.5 sm:gap-2">
          {/* Brand & Admin Badge */}
          <div className="flex items-center gap-2 shrink-0 min-w-0">
            <Link href="/admin/programs" className="flex items-center group">
              <BrandLogo variant="horizontal" size="sm" adminBadge={true} showTagline={false} />
            </Link>

            <span className="hidden 2xl:inline-block px-2.5 py-0.5 rounded-full bg-secondary-container text-on-secondary-container text-[11px] font-bold tracking-wide">
              EVALUATOR WORKFLOW
            </span>
          </div>

          {/* Navigation Links (Desktop) */}
          <nav className="hidden lg:flex items-center gap-0.5 xl:gap-1 min-w-0">
            {navItems.map((item) => {
              const isActive = currentPath.includes(item.id);
              return (
                <Link
                  key={item.id}
                  href={item.href}
                  className={`flex items-center gap-1 xl:gap-1.5 px-1.5 xl:px-3 py-1.5 rounded-lg text-xs xl:text-sm font-semibold transition-all shrink-0 ${
                    isActive
                      ? 'bg-primary-container/20 text-primary border border-primary/20 shadow-xs'
                      : 'text-on-surface-variant hover:text-on-surface hover:bg-surface-container-low'
                  }`}
                >
                  <span className="material-symbols-outlined text-[16px] xl:text-[18px]">{item.icon}</span>
                  <span className="whitespace-nowrap">{item.label}</span>
                </Link>
              );
            })}
          </nav>

          {/* Actions & User Profile */}
          <div className="flex items-center gap-1.5 sm:gap-2 shrink-0">
            <Link
              href="/dashboard"
              className="hidden sm:inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg border border-outline-variant/40 hover:bg-surface-container-low text-on-surface-variant hover:text-on-surface text-xs font-medium transition-colors cursor-pointer"
              title="Return to Student Portal"
            >
              <span className="material-symbols-outlined text-[16px]">arrow_back</span>
              <span className="hidden xl:inline">Student Portal</span>
            </Link>

            <div className="h-5 w-px bg-outline-variant/30 hidden lg:block" />

            <div className="hidden sm:flex items-center gap-2">
              <div className="w-7 h-7 rounded-full bg-primary-container text-on-primary-container flex items-center justify-center font-bold text-xs" title={`${adminName} (${adminRole})`}>
                {adminInitials}
              </div>
              <div className="hidden 2xl:flex flex-col text-left">
                <span className="text-label-sm font-semibold text-on-surface leading-tight">
                  {adminName}
                </span>
                <span className="text-[11px] text-on-surface-variant">
                  {adminRole}
                </span>
              </div>
            </div>

            <div className="h-5 w-px bg-outline-variant/30 hidden lg:block" />

            <button
              onClick={() => setShowPasswordModal(true)}
              className="hidden lg:flex items-center gap-1 px-2.5 py-1.5 text-xs font-medium text-on-surface-variant hover:text-on-surface hover:bg-surface-container-low rounded-lg transition-colors border border-outline-variant/30 cursor-pointer"
              title="Change Password"
            >
              <Key className="w-3.5 h-3.5" />
              <span className="hidden xl:inline">Password</span>
            </button>

            <button
              onClick={() => router.post('/logout')}
              className="hidden lg:flex items-center gap-1 px-2.5 py-1.5 text-xs font-medium text-red-600 hover:text-red-700 hover:bg-red-50 rounded-lg transition-colors border border-red-200/60 cursor-pointer"
              title="Logout"
            >
              <LogOut className="w-3.5 h-3.5" />
              <span className="hidden xl:inline">Logout</span>
            </button>

            {/* Mobile Hamburger Button */}
            <button
              ref={triggerRef}
              type="button"
              id="admin-mobile-menu-trigger"
              onClick={() => setMobileMenuOpen(!mobileMenuOpen)}
              className="lg:hidden p-2 rounded-lg text-on-surface-variant hover:bg-surface-container-low transition-colors cursor-pointer min-h-[44px] min-w-[44px] flex items-center justify-center"
              aria-label={mobileMenuOpen ? 'Close Admin Navigation Menu' : 'Open Admin Navigation Menu'}
              aria-expanded={mobileMenuOpen}
              aria-controls="admin-mobile-drawer"
              aria-haspopup="dialog"
            >
              <span className="material-symbols-outlined text-[24px]">
                {mobileMenuOpen ? 'close' : 'menu'}
              </span>
            </button>
          </div>
        </div>
      </header>

      {/* Admin Mobile Slide-Out Drawer (Slides in from Left) */}
      <aside
        ref={drawerRef}
        id="admin-mobile-drawer"
        role="dialog"
        aria-modal="true"
        aria-label="Admin Navigation Menu"
        tabIndex={-1}
        className={`fixed inset-y-0 left-0 w-72 sm:w-80 max-w-[85vw] bg-surface-container-lowest border-r border-outline-variant/20 z-50 flex flex-col justify-between transition-transform duration-300 ease-in-out lg:hidden ${
          mobileMenuOpen ? 'translate-x-0 shadow-2xl' : '-translate-x-full'
        }`}
      >
        <div className="flex flex-col flex-1 overflow-y-auto">
          {/* Drawer Header */}
          <div className="p-4 flex items-center justify-between border-b border-outline-variant/20">
            <Link
              href="/admin/programs"
              onClick={handleCloseDrawer}
              className="flex items-center hover:opacity-90 transition-opacity"
            >
              <BrandLogo variant="horizontal" size="sm" adminBadge={true} showTagline={false} />
            </Link>
            <button
              ref={closeButtonRef}
              type="button"
              onClick={handleCloseDrawer}
              className="p-2 rounded-xl text-on-surface-variant hover:bg-surface-container-low transition-colors min-h-[44px] min-w-[44px] flex items-center justify-center"
              aria-label="Close navigation drawer"
            >
              <span className="material-symbols-outlined text-[22px]">close</span>
            </button>
          </div>

          {/* Navigation Links */}
          <nav className="p-space-sm flex flex-col gap-1 flex-1">
            {navItems.map((item) => {
              const isActive = currentPath.includes(item.id);
              return (
                <Link
                  key={item.id}
                  href={item.href}
                  onClick={handleCloseDrawer}
                  className={`flex items-center gap-2.5 px-3.5 py-3 rounded-xl font-label-md text-label-md font-semibold transition-all min-h-[44px] ${
                    isActive
                      ? 'bg-primary-container/20 text-primary border border-primary/20 shadow-xs'
                      : 'text-on-surface-variant hover:text-on-surface hover:bg-surface-container-low'
                  }`}
                >
                  <span className="material-symbols-outlined text-[20px]">{item.icon}</span>
                  <span>{item.label}</span>
                </Link>
              );
            })}

            <div className="my-2 border-t border-outline-variant/20" />

            <Link
              href="/dashboard"
              onClick={handleCloseDrawer}
              className="flex items-center gap-2.5 px-3.5 py-3 rounded-xl text-on-surface-variant hover:bg-surface-container-low font-label-md text-label-md font-semibold min-h-[44px]"
            >
              <span className="material-symbols-outlined text-[18px]">arrow_back</span>
              <span>Return to Student Portal</span>
            </Link>
          </nav>
        </div>

        {/* Drawer Bottom Admin Profile & Actions */}
        <div className="p-space-sm border-t border-outline-variant/20 bg-surface-container-low/40 shrink-0 space-y-3">
          <div className="flex items-center gap-2.5 p-2 rounded-lg bg-surface-container-lowest border border-outline-variant/20">
            <div className="w-9 h-9 rounded-full bg-primary-container text-on-primary-container flex items-center justify-center font-bold text-label-sm">
              {adminInitials}
            </div>
            <div className="flex flex-col min-w-0">
              <span className="text-label-sm font-semibold text-on-surface truncate">
                {adminName}
              </span>
              <span className="text-[11px] text-on-surface-variant truncate">
                {adminRole}
              </span>
            </div>
          </div>

          <div className="flex flex-col gap-1.5 pt-1">
            <button
              onClick={() => {
                handleCloseDrawer();
                setShowPasswordModal(true);
              }}
              className="w-full flex items-center justify-center gap-2 px-3 py-2.5 rounded-xl border border-outline-variant/30 text-on-surface-variant hover:bg-surface-container-low font-label-md text-label-md font-medium transition-colors cursor-pointer min-h-[44px]"
            >
              <Key className="w-4 h-4" />
              <span>Change Password</span>
            </button>

            <button
              onClick={() => router.post('/logout')}
              className="w-full flex items-center justify-center gap-2 px-3 py-2.5 rounded-xl text-error bg-error-container/10 hover:bg-error-container/20 border border-error/20 font-label-md text-label-md font-semibold transition-colors cursor-pointer min-h-[44px]"
            >
              <LogOut className="w-4 h-4" />
              <span>Logout</span>
            </button>
          </div>
        </div>
      </aside>

      {/* Backdrop for Admin mobile drawer */}
      {mobileMenuOpen && (
        <div
          className="lg:hidden fixed inset-0 bg-slate-900/60 backdrop-blur-xs z-40 transition-opacity"
          onClick={handleCloseDrawer}
          aria-hidden="true"
        />
      )}

      {/* Admin Change Password Modal */}
      <AdminPasswordModal isOpen={showPasswordModal} onClose={() => setShowPasswordModal(false)} />

      {/* Flash Status Banners */}
      {!flashDismissed && (flash?.success || flash?.warning || flash?.error) && (
        <div className="max-w-7xl mx-auto w-full px-4 sm:px-8 pt-4">
          <div
            className={`p-4 rounded-xl flex items-center justify-between border shadow-sm ${
              flash.success
                ? 'bg-primary-fixed/20 text-on-primary-fixed border-primary/30'
                : flash.warning
                ? 'bg-tertiary-fixed/30 text-on-tertiary-fixed border-tertiary/40'
                : 'bg-error-container text-on-error-container border-error/30'
            }`}
          >
            <div className="flex items-center gap-3">
              <span className="material-symbols-outlined text-[22px]">
                {flash.success ? 'check_circle' : flash.warning ? 'warning' : 'error'}
              </span>
              <span className="font-label-md text-label-md font-medium">
                {flash.success || flash.warning || flash.error}
              </span>
            </div>
            <button
              type="button"
              onClick={() => setFlashDismissed(true)}
              className="text-on-surface-variant hover:text-on-surface p-1"
            >
              <span className="material-symbols-outlined text-[18px]">close</span>
            </button>
          </div>
        </div>
      )}

      {/* Main Admin Content Container */}
      <main id="main" aria-hidden={mobileMenuOpen ? 'true' : undefined} className="flex-1 max-w-7xl mx-auto w-full min-w-0 px-4 sm:px-8 py-6">
        {children}
      </main>
    </div>
  );
};

const AdminPasswordModal: React.FC<{ isOpen: boolean; onClose: () => void }> = ({ isOpen, onClose }) => {
  const { data, setData, patch, processing, recentlySuccessful, errors, reset } = useForm({
    current_password: '',
    password: '',
    password_confirmation: '',
  });

  if (!isOpen) return null;

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    patch('/password', {
      preserveScroll: true,
      onSuccess: () => {
        reset();
        setTimeout(onClose, 1200);
      },
    });
  };

  return (
    <div className="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-xs p-4">
      <div className="bg-surface rounded-2xl shadow-xl border border-outline-variant/30 max-w-md w-full p-6 relative max-h-[90vh] overflow-y-auto">
        <div className="flex items-center justify-between mb-4">
          <div className="flex items-center gap-2">
            <div className="w-8 h-8 rounded-lg bg-primary/10 text-primary flex items-center justify-center">
              <Key className="w-4 h-4" />
            </div>
            <h3 className="font-headline-sm text-headline-sm font-bold text-on-surface">Change Password</h3>
          </div>
          <button onClick={onClose} className="p-1 rounded-lg text-on-surface-variant hover:text-on-surface hover:bg-surface-container">
            <X className="w-5 h-5" />
          </button>
        </div>

        <form onSubmit={handleSubmit} className="space-y-4">
          <div>
            <label className="block text-label-md font-semibold text-on-surface mb-1">Current Password</label>
            <input
              type="password"
              value={data.current_password}
              onChange={(e) => setData('current_password', e.target.value)}
              className="w-full h-10 px-3 rounded-lg bg-surface-container-low border border-outline-variant/30 text-sm focus:ring-2 focus:ring-primary focus:outline-none"
              required
            />
            {errors.current_password && <p className="text-error text-xs mt-1">{errors.current_password}</p>}
          </div>

          <div>
            <label className="block text-label-md font-semibold text-on-surface mb-1">New Password</label>
            <input
              type="password"
              value={data.password}
              onChange={(e) => setData('password', e.target.value)}
              className="w-full h-10 px-3 rounded-lg bg-surface-container-low border border-outline-variant/30 text-sm focus:ring-2 focus:ring-primary focus:outline-none"
              required
            />
            <p className="text-[11px] text-on-surface-variant mt-1">Minimum 8 characters with upper, lower, & numbers.</p>
            {errors.password && <p className="text-error text-xs mt-1">{errors.password}</p>}
          </div>

          <div>
            <label className="block text-label-md font-semibold text-on-surface mb-1">Confirm New Password</label>
            <input
              type="password"
              value={data.password_confirmation}
              onChange={(e) => setData('password_confirmation', e.target.value)}
              className="w-full h-10 px-3 rounded-lg bg-surface-container-low border border-outline-variant/30 text-sm focus:ring-2 focus:ring-primary focus:outline-none"
              required
            />
            {errors.password_confirmation && <p className="text-error text-xs mt-1">{errors.password_confirmation}</p>}
          </div>

          <div className="pt-2 flex items-center justify-end gap-2">
            <button
              type="button"
              onClick={onClose}
              className="px-4 py-2 rounded-lg border border-outline-variant/40 text-sm font-medium hover:bg-surface-container cursor-pointer"
            >
              Cancel
            </button>
            <button
              type="submit"
              disabled={processing}
              className="px-4 py-2 rounded-lg bg-primary hover:bg-primary-hover text-on-primary text-sm font-semibold shadow-xs disabled:opacity-50 cursor-pointer"
            >
              {processing ? 'Updating...' : 'Update Password'}
            </button>
          </div>

          {recentlySuccessful && (
            <div className="p-2.5 rounded-lg bg-primary/10 text-primary text-xs font-semibold flex items-center gap-1.5">
              <span>Password updated successfully!</span>
            </div>
          )}
        </form>
      </div>
    </div>
  );
};
