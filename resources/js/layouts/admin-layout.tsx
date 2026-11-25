import React, { useState, useEffect, useRef } from 'react';
import { Link, usePage, router, useForm } from '@inertiajs/react';
import {
  LogOut,
  Key,
  X,
  Layers,
  ClipboardCheck,
  CreditCard,
  Award,
  FileText,
  Settings,
  ChevronDown,
  Menu,
  CheckCircle2,
  AlertTriangle,
  AlertCircle,
  LifeBuoy,
} from 'lucide-react';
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
  const [profileDropdownOpen, setProfileDropdownOpen] = useState(false);

  const triggerRef = useRef<HTMLButtonElement | null>(null);
  const drawerRef = useRef<HTMLElement | null>(null);
  const closeButtonRef = useRef<HTMLButtonElement | null>(null);
  const profileDropdownRef = useRef<HTMLDivElement | null>(null);

  const authUser = props?.auth?.user;
  const adminName = authUser?.name || 'Platform Administrator';
  const adminRole = authUser?.institution || 'Academic Evaluator';
  const adminInitials =
    adminName
      .split(' ')
      .filter(Boolean)
      .map((n: string) => n[0])
      .join('')
      .slice(0, 2)
      .toUpperCase() || 'AD';

  const navItems = [
    { id: 'programs', label: 'Programs', href: '/admin/programs', icon: Layers },
    { id: 'submissions', label: 'Review Queue', href: '/admin/submissions', icon: ClipboardCheck },
    { id: 'payments', label: 'Payments', href: '/admin/payments', icon: CreditCard },
    { id: 'certificates', label: 'Certificates', href: '/admin/certificates', icon: Award },
    { id: 'offer-letters', label: 'Offer Letters', href: '/admin/offer-letters', icon: FileText },
    { id: 'support', label: 'Support Inbox', href: '/admin/support', icon: LifeBuoy },
    { id: 'settings', label: 'Settings', href: '/admin/settings/payments', icon: Settings },
  ];

  const handleCloseDrawer = () => {
    setMobileMenuOpen(false);
    triggerRef.current?.focus();
  };

  // Close profile dropdown on outside click
  useEffect(() => {
    const handleClickOutside = (e: MouseEvent) => {
      if (profileDropdownRef.current && !profileDropdownRef.current.contains(e.target as Node)) {
        setProfileDropdownOpen(false);
      }
    };
    if (profileDropdownOpen) {
      document.addEventListener('mousedown', handleClickOutside);
    }
    return () => {
      document.removeEventListener('mousedown', handleClickOutside);
    };
  }, [profileDropdownOpen]);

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

  // Support Escape key to dismiss mobile drawer or profile dropdown
  useEffect(() => {
    const handleKeyDown = (e: KeyboardEvent) => {
      if (e.key === 'Escape') {
        if (profileDropdownOpen) {
          setProfileDropdownOpen(false);
        }
        if (mobileMenuOpen) {
          e.preventDefault();
          handleCloseDrawer();
        }
        return;
      }

      if (mobileMenuOpen && e.key === 'Tab' && drawerRef.current) {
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
  }, [mobileMenuOpen, profileDropdownOpen]);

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
      <header className="sticky top-0 z-40 bg-surface-container-lowest/95 backdrop-blur border-b border-outline-variant/30 px-4 sm:px-6 py-2.5 shadow-xs">
        <div className="max-w-7xl mx-auto flex items-center justify-between gap-4">
          {/* Brand & Admin Badge */}
          <div className="flex items-center gap-2.5 shrink-0">
            <Link href="/admin/programs" className="flex items-center group">
              <BrandLogo variant="horizontal" size="sm" adminBadge={true} showTagline={false} />
            </Link>

            <span className="hidden 2xl:inline-block px-2.5 py-0.5 rounded-full bg-secondary-container text-on-secondary-container text-[11px] font-bold tracking-wide shrink-0">
              EVALUATOR WORKFLOW
            </span>
          </div>

          {/* Navigation Links (Desktop: visible on xl and above) */}
          <nav className="hidden xl:flex items-center gap-1.5 shrink-0">
            {navItems.map((item) => {
              const isActive = currentPath.includes(item.id);
              const Icon = item.icon;
              return (
                <Link
                  key={item.id}
                  href={item.href}
                  className={`flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold transition-all shrink-0 ${
                    isActive
                      ? 'bg-primary-container/20 text-primary border border-primary/20 shadow-xs'
                      : 'text-on-surface-variant hover:text-on-surface hover:bg-surface-container-low'
                  }`}
                >
                  <Icon className="w-4 h-4 shrink-0" />
                  <span className="whitespace-nowrap">{item.label}</span>
                </Link>
              );
            })}
          </nav>

          {/* Right Actions: Admin Profile Dropdown & Mobile Menu Trigger */}
          <div className="flex items-center gap-2 shrink-0">
            {/* Admin Profile Dropdown */}
            <div className="relative" ref={profileDropdownRef}>
              <button
                type="button"
                onClick={() => setProfileDropdownOpen(!profileDropdownOpen)}
                className="flex items-center gap-2 p-1.5 sm:px-2.5 sm:py-1.5 rounded-xl border border-outline-variant/40 hover:bg-surface-container-low transition-colors cursor-pointer text-left"
                aria-expanded={profileDropdownOpen}
                aria-haspopup="menu"
                aria-label="Admin account menu"
              >
                <div
                  className="w-7 h-7 rounded-full bg-primary-container text-on-primary-container flex items-center justify-center font-bold text-xs shrink-0"
                  title={`${adminName} (${adminRole})`}
                >
                  {adminInitials}
                </div>
                <div className="hidden sm:flex flex-col text-left max-w-[140px]">
                  <span className="text-label-sm font-semibold text-on-surface leading-tight truncate">
                    {adminName}
                  </span>
                  <span className="text-[10px] text-on-surface-variant truncate">
                    {adminRole}
                  </span>
                </div>
                <ChevronDown
                  className={`w-3.5 h-3.5 text-on-surface-variant transition-transform duration-200 hidden sm:block ${
                    profileDropdownOpen ? 'rotate-180' : ''
                  }`}
                />
              </button>

              {/* Profile Dropdown Menu */}
              {profileDropdownOpen && (
                <div
                  role="menu"
                  className="absolute right-0 mt-2 w-64 rounded-xl bg-surface-container-lowest border border-outline-variant/30 shadow-lg py-2 z-50 divide-y divide-outline-variant/20 animate-in fade-in-50 zoom-in-95 duration-100"
                >
                  <div className="px-4 py-2.5">
                    <p className="text-sm font-bold text-on-surface truncate">{adminName}</p>
                    <p className="text-xs text-on-surface-variant truncate">
                      {authUser?.email || 'admin@pathway.edu.np'}
                    </p>
                    <span className="inline-block mt-1.5 px-2 py-0.5 rounded text-[10px] font-bold bg-secondary-container text-on-secondary-container">
                      {adminRole}
                    </span>
                  </div>

                  <div className="py-1">
                    <button
                      type="button"
                      role="menuitem"
                      onClick={() => {
                        setProfileDropdownOpen(false);
                        setShowPasswordModal(true);
                      }}
                      className="w-full flex items-center gap-2.5 px-4 py-2 text-xs font-medium text-on-surface-variant hover:text-on-surface hover:bg-surface-container-low transition-colors text-left cursor-pointer"
                    >
                      <Key className="w-4 h-4 text-outline" />
                      <span>Change Password</span>
                    </button>
                  </div>

                  <div className="py-1">
                    <button
                      type="button"
                      role="menuitem"
                      onClick={() => router.post('/logout')}
                      className="w-full flex items-center gap-2.5 px-4 py-2 text-xs font-medium text-red-600 hover:text-red-700 hover:bg-red-50 transition-colors text-left cursor-pointer"
                    >
                      <LogOut className="w-4 h-4" />
                      <span>Log Out</span>
                    </button>
                  </div>
                </div>
              )}
            </div>

            {/* Mobile Hamburger Button (visible below xl) */}
            <button
              ref={triggerRef}
              type="button"
              id="admin-mobile-menu-trigger"
              onClick={() => setMobileMenuOpen(!mobileMenuOpen)}
              className="xl:hidden p-2 rounded-lg text-on-surface-variant hover:bg-surface-container-low transition-colors cursor-pointer min-h-[40px] min-w-[40px] flex items-center justify-center"
              aria-label={mobileMenuOpen ? 'Close Admin Navigation Menu' : 'Open Admin Navigation Menu'}
              aria-expanded={mobileMenuOpen}
              aria-controls="admin-mobile-drawer"
              aria-haspopup="dialog"
            >
              {mobileMenuOpen ? <X className="w-5 h-5" /> : <Menu className="w-5 h-5" />}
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
        className={`fixed inset-y-0 left-0 w-72 sm:w-80 max-w-[85vw] bg-surface-container-lowest border-r border-outline-variant/20 z-50 flex flex-col justify-between transition-transform duration-300 ease-in-out xl:hidden ${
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
              className="p-2 rounded-xl text-on-surface-variant hover:bg-surface-container-low transition-colors min-h-[44px] min-w-[44px] flex items-center justify-center cursor-pointer"
              aria-label="Close navigation drawer"
            >
              <X className="w-5 h-5" />
            </button>
          </div>

          {/* Navigation Links */}
          <nav className="p-space-sm flex flex-col gap-1 flex-1">
            {navItems.map((item) => {
              const isActive = currentPath.includes(item.id);
              const Icon = item.icon;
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
                  <Icon className="w-5 h-5 shrink-0" />
                  <span>{item.label}</span>
                </Link>
              );
            })}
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
          className="xl:hidden fixed inset-0 bg-slate-900/60 backdrop-blur-xs z-40 transition-opacity"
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
              {flash.success ? (
                <CheckCircle2 className="w-5 h-5 text-primary shrink-0" />
              ) : flash.warning ? (
                <AlertTriangle className="w-5 h-5 text-tertiary shrink-0" />
              ) : (
                <AlertCircle className="w-5 h-5 text-error shrink-0" />
              )}
              <span className="font-label-md text-label-md font-medium">
                {flash.success || flash.warning || flash.error}
              </span>
            </div>
            <button
              type="button"
              onClick={() => setFlashDismissed(true)}
              className="text-on-surface-variant hover:text-on-surface p-1 cursor-pointer"
            >
              <X className="w-4 h-4" />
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
