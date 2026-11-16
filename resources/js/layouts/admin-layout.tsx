import React, { useState } from 'react';
import { Link, usePage, router } from '@inertiajs/react';
import { LogOut } from 'lucide-react';

interface AdminLayoutProps {
  children: React.ReactNode;
  currentPath?: string;
}

export const AdminLayout: React.FC<AdminLayoutProps> = ({ children, currentPath = 'programs' }) => {
  const { props } = usePage<any>();
  const flash = props?.flash || {};
  const [flashDismissed, setFlashDismissed] = useState(false);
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
    { id: 'settings', label: 'Payment Settings', href: '/admin/settings/payments', icon: 'qr_code_2' },
  ];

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
      <header className="sticky top-0 z-40 bg-surface-container-lowest/95 backdrop-blur border-b border-outline-variant/30 px-4 sm:px-8 py-3.5 shadow-xs">
        <div className="max-w-7xl mx-auto flex items-center justify-between gap-4">
          {/* Brand & Admin Badge */}
          <div className="flex items-center gap-3">
            <Link href="/admin/programs" className="flex items-center gap-2 group">
              <div className="w-9 h-9 rounded-xl bg-primary flex items-center justify-center text-on-primary font-bold shadow-xs group-hover:scale-105 transition-transform">
                <span className="material-symbols-outlined text-[20px]">school</span>
              </div>
              <div className="flex flex-col">
                <span className="font-headline-sm text-headline-sm font-bold text-on-surface leading-tight tracking-tight">
                  Pathway
                </span>
                <span className="text-[10px] font-semibold text-primary uppercase tracking-wider -mt-0.5">
                  Admin Console
                </span>
              </div>
            </Link>

            <span className="hidden sm:inline-block px-2.5 py-0.5 rounded-full bg-secondary-container text-on-secondary-container text-[11px] font-bold tracking-wide">
              EVALUATOR WORKFLOW
            </span>
          </div>

          {/* Navigation Links */}
          <nav className="hidden md:flex items-center gap-1">
            {navItems.map((item) => {
              const isActive = currentPath.includes(item.id);
              return (
                <Link
                  key={item.id}
                  href={item.href}
                  className={`flex items-center gap-2 px-3.5 py-2 rounded-lg font-label-md text-label-md font-semibold transition-all ${
                    isActive
                      ? 'bg-primary-container/20 text-primary border border-primary/20 shadow-xs'
                      : 'text-on-surface-variant hover:text-on-surface hover:bg-surface-container-low'
                  }`}
                >
                  <span className="material-symbols-outlined text-[18px]">{item.icon}</span>
                  <span>{item.label}</span>
                </Link>
              );
            })}
          </nav>

          {/* Actions & User Profile */}
          <div className="flex items-center gap-3">
            <Link
              href="/dashboard"
              className="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-outline-variant/40 hover:bg-surface-container-low text-on-surface-variant hover:text-on-surface font-label-sm text-label-sm font-medium transition-colors cursor-pointer"
              title="Return to Student Portal"
            >
              <span className="material-symbols-outlined text-[16px]">arrow_back</span>
              <span className="hidden sm:inline">Student Portal</span>
            </Link>

            <div className="h-6 w-px bg-outline-variant/30 hidden sm:block" />

            <div className="flex items-center gap-2.5">
              <div className="w-8 h-8 rounded-full bg-primary-container text-on-primary-container flex items-center justify-center font-bold text-label-sm">
                {adminInitials}
              </div>
              <div className="hidden lg:flex flex-col text-left">
                <span className="text-label-sm font-semibold text-on-surface leading-tight">
                  {adminName}
                </span>
                <span className="text-[11px] text-on-surface-variant">
                  {adminRole}
                </span>
              </div>
            </div>

            <div className="h-6 w-px bg-outline-variant/30 hidden sm:block" />

            <button
              onClick={() => router.post('/logout')}
              className="flex items-center gap-2 px-3 py-1.5 text-sm font-medium text-red-600 hover:text-red-700 hover:bg-red-50 rounded-lg transition-colors border border-red-200/60 cursor-pointer"
              title="Logout"
            >
              <LogOut className="w-4 h-4" />
              <span>Logout</span>
            </button>
          </div>
        </div>
      </header>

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
      <main id="main" className="flex-1 max-w-7xl mx-auto w-full px-4 sm:px-8 py-6">
        {children}
      </main>
    </div>
  );
};
