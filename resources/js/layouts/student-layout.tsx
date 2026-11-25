import React, { useState, useEffect, useRef } from 'react';
import { usePage, router, Link } from '@inertiajs/react';
import { mockCurrentUser } from '../data/mock-user';
import { Avatar } from '../components/ui/avatar';
import { BrandLogo } from '../components/branding/BrandLogo';
import { navigateTo, getBreadcrumbsForPath } from '../lib/navigation';

export interface StudentLayoutProps {
  currentPath: string;
  onNavigate?: (path: string) => void;
  breadcrumbs?: { label: string; path?: string }[];
  children: React.ReactNode;
}

export const StudentLayout: React.FC<StudentLayoutProps> = ({
  currentPath,
  onNavigate,
  breadcrumbs,
  children,
}) => {
  const [mobileMenuOpen, setMobileMenuOpen] = useState(false);
  const [profileDropdownOpen, setProfileDropdownOpen] = useState(false);

  const triggerRef = useRef<HTMLButtonElement | null>(null);
  const drawerRef = useRef<HTMLElement | null>(null);
  const closeButtonRef = useRef<HTMLButtonElement | null>(null);

  // Read authenticated session user from Inertia page props
  const pageProps = usePage<any>()?.props || {};
  const authUser = pageProps.auth?.user;

  const userName = authUser?.name || mockCurrentUser.name;
  const userRole = authUser?.role || 'student';
  const isAdmin = userRole === 'admin';
  const userInitials = authUser?.name
    ? authUser.name.split(' ').map((n: string) => n[0] ?? '').slice(0, 2).join('').toUpperCase()
    : mockCurrentUser.avatarInitials;
  const userDegree = authUser?.degree || (isAdmin ? 'Platform Administrator' : 'Student Participant');
  const userLocation = authUser?.location || mockCurrentUser.location;

  const activeBreadcrumbs = breadcrumbs || getBreadcrumbsForPath(currentPath);
  const unreadNotificationsCount = typeof pageProps.unreadNotificationsCount === 'number'
    ? pageProps.unreadNotificationsCount
    : (pageProps.notifications
      ? pageProps.notifications.filter((n: any) => !n.isRead).length
      : 0);

  const navigationItems = [
    { id: 'dashboard', label: 'Dashboard', icon: 'dashboard' },
    { id: 'explore_internships', label: 'Explore Internships', icon: 'travel_explore' },
    { id: 'my_internships', label: 'My Internships', icon: 'work' },
    { id: 'task_workspace', label: 'Task Workspace', icon: 'terminal' },
    { id: 'my_submissions', label: 'My Submissions', icon: 'task_alt' },
    {
      id: 'notifications',
      label: 'Notifications',
      icon: 'notifications',
      badge: unreadNotificationsCount > 0 ? unreadNotificationsCount : undefined,
    },
    { id: 'certificates', label: 'Certificates', icon: 'workspace_premium' },
    { id: 'payments', label: 'My Payments', icon: 'receipt_long' },
    { id: 'skill_passport', label: 'Skill Passport', icon: 'badge' },
    { id: 'resume', label: 'Resume Builder', icon: 'description' },
    { id: 'support', label: 'Support & Helpdesk', icon: 'support_agent' },
    { id: 'my_profile', label: 'My Profile', icon: 'person' },
  ];

  const handleNavClick = (path: string) => {
    if (onNavigate) {
      onNavigate(path);
    } else {
      navigateTo(path);
    }
    setMobileMenuOpen(false);
  };

  const handleSignOut = () => {
    if (typeof window !== 'undefined' && authUser) {
      router.post('/logout');
    } else {
      handleNavClick('sign_in');
    }
  };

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
    <div className="min-h-screen bg-background font-body-md text-on-surface antialiased flex flex-col">
      {/* WCAG 2.2 Skip to Content Link */}
      <a
        href="#main"
        className="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-[100] focus:px-4 focus:py-2 focus:bg-[#187A63] focus:text-white focus:font-semibold focus:rounded-xl focus:shadow-lg focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#187A63]"
      >
        Skip to content
      </a>

      {/* Admin Preview Mode Alert Banner */}
      {isAdmin && (
        <div className="bg-primary text-on-primary px-4 py-2.5 text-xs font-semibold flex items-center justify-between sticky top-0 z-50 shadow-md">
          <div className="flex items-center gap-2">
            <span className="material-symbols-outlined text-[18px]">visibility</span>
            <span>
              Administrator Preview Mode: viewing Student Portal as <strong>{userName}</strong>.
            </span>
          </div>
          <Link
            href="/admin/programs"
            className="inline-flex items-center gap-1 px-3 py-1 bg-surface-container-lowest text-primary rounded-lg text-xs font-bold hover:bg-surface-container transition-colors shadow-xs"
          >
            <span>Return to Admin Console</span>
            <span className="material-symbols-outlined text-[14px]">arrow_forward</span>
          </Link>
        </div>
      )}

      {/* Mobile Top App Bar (Viewport < 1024px) */}
      <div className={`lg:hidden fixed left-0 right-0 h-16 bg-surface-container-lowest border-b border-outline-variant/30 z-40 flex items-center justify-between px-4 ${isAdmin ? 'top-10' : 'top-0'}`}>
        <div className="flex items-center gap-2.5">
          <button
            ref={triggerRef}
            type="button"
            id="student-mobile-menu-trigger"
            onClick={() => setMobileMenuOpen(!mobileMenuOpen)}
            className="p-2 -ml-2 rounded-lg text-secondary hover:bg-surface-container-low transition-colors"
            aria-label={mobileMenuOpen ? 'Close Navigation Menu' : 'Open Navigation Menu'}
            aria-expanded={mobileMenuOpen}
            aria-controls="student-mobile-drawer"
            aria-haspopup="dialog"
          >
            <span className="material-symbols-outlined text-[24px]">
              {mobileMenuOpen ? 'close' : 'menu'}
            </span>
          </button>
          <Link href="/dashboard" className="flex items-center gap-2.5 hover:opacity-90 transition-opacity">
            <BrandLogo variant="horizontal" size="sm" showTagline={false} />
          </Link>
        </div>

        <div className="flex items-center gap-2">
          <button
            type="button"
            onClick={() => handleNavClick('notifications')}
            className="relative p-2 rounded-full text-secondary hover:bg-surface-container transition-colors"
          >
            <span className="material-symbols-outlined text-[20px]">notifications</span>
            {unreadNotificationsCount > 0 && (
              <span className="absolute top-1.5 right-1.5 w-2 h-2 rounded-full bg-error ring-2 ring-surface-container-lowest"></span>
            )}
          </button>
          <div
            onClick={() => handleNavClick('my_profile')}
            className="cursor-pointer"
          >
            <Avatar initials={userInitials} size="sm" />
          </div>
        </div>
      </div>

      {/* Responsive Layout Container */}
      <div className="flex-1 flex w-full">
        {/* Sidebar & Mobile Slide-Out Drawer */}
        <aside
          ref={drawerRef}
          id="student-mobile-drawer"
          role="dialog"
          aria-modal={mobileMenuOpen ? 'true' : undefined}
          aria-label="Student Navigation Menu"
          tabIndex={-1}
          className={`fixed inset-y-0 left-0 w-72 sm:w-80 max-w-[85vw] lg:w-60 bg-surface-container-lowest border-r border-outline-variant/20 z-50 flex flex-col justify-between transition-transform duration-300 ease-in-out lg:translate-x-0 ${mobileMenuOpen ? 'translate-x-0 shadow-2xl' : '-translate-x-full'
            } ${isAdmin ? 'top-10' : 'top-0'}`}
        >
          {/* Top Logo and Navigation Menu */}
          <div className="flex flex-col flex-1 overflow-y-auto">
            {/* Brand Logo & Close Button (Mobile Only Header) */}
            <div className="p-4 sm:p-space-lg flex items-center justify-between border-b border-outline-variant/20">
              <Link
                href="/dashboard"
                onClick={handleCloseDrawer}
                className="flex items-center hover:opacity-90 transition-opacity"
              >
                <BrandLogo variant="horizontal" size="md" />
              </Link>
              <button
                ref={closeButtonRef}
                type="button"
                onClick={handleCloseDrawer}
                className="lg:hidden p-2 rounded-xl text-on-surface-variant hover:bg-surface-container-low transition-colors"
                aria-label="Close navigation drawer"
              >
                <span className="material-symbols-outlined text-[22px]">close</span>
              </button>
            </div>

            {/* Navigation Link List */}
            <nav className="p-space-sm flex flex-col gap-1 flex-1">
              {navigationItems.map((item) => {
                const isActive = currentPath === item.id ||
                  (item.id === 'skill_passport' && (currentPath === 'skill_passport_editor' || currentPath === 'skill_passport')) ||
                  (item.id === 'resume' && (currentPath === 'resume' || currentPath === 'resume_list' || currentPath === 'resume_create' || currentPath === 'resume_editor' || currentPath === 'resume_locked'));
                return (
                  <button
                    key={item.id}
                    onClick={() => handleNavClick(item.id)}
                    className={`w-full flex items-center justify-between px-space-md py-3 rounded-xl font-label-md text-label-md transition-all text-left cursor-pointer min-h-[44px] ${isActive
                      ? 'bg-primary-container text-on-primary-container font-semibold shadow-xs'
                      : 'text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface'
                      }`}
                  >
                    <div className="flex items-center gap-space-sm">
                      <span
                        className={`material-symbols-outlined text-[20px] ${isActive ? 'text-primary' : 'text-outline'
                          }`}
                      >
                        {item.icon}
                      </span>
                      <span>{item.label}</span>
                    </div>
                    {item.badge !== undefined && (
                      <span
                        className={`px-2 py-0.5 rounded-full text-[11px] font-bold ${isActive
                          ? 'bg-primary text-on-primary'
                          : 'bg-primary-container text-on-primary-container'
                          }`}
                      >
                        {item.badge}
                      </span>
                    )}
                  </button>
                );
              })}
            </nav>
          </div>

          {/* User Account Card at Sidebar Bottom */}
          <div className="p-space-sm border-t border-outline-variant/20 bg-surface-container-low/40 shrink-0 space-y-2">
            <div
              onClick={() => handleNavClick('my_profile')}
              className="flex items-center justify-between p-2 rounded-lg hover:bg-surface-container-lowest cursor-pointer transition-colors"
            >
              <div className="flex items-center gap-2.5 min-w-0">
                <Avatar initials={userInitials} size="md" />
                <div className="flex flex-col min-w-0">
                  <span className="font-label-md text-label-md text-on-surface font-semibold truncate">
                    {userName}
                  </span>
                  <span className="font-label-sm text-[11px] text-on-surface-variant truncate">
                    {userDegree}
                  </span>
                </div>
              </div>
              <span className="material-symbols-outlined text-secondary text-[18px]">
                expand_less
              </span>
            </div>
            <div className="px-2 flex items-center gap-1.5 text-on-surface-variant font-label-sm text-[11px]">
              <span className="material-symbols-outlined text-[14px]">location_on</span>
              <span className="truncate">{userLocation}</span>
            </div>

            {/* Mobile Drawer Quick Sign Out */}
            <div className="lg:hidden pt-2 border-t border-outline-variant/20">
              <button
                type="button"
                onClick={handleSignOut}
                className="w-full flex items-center justify-center gap-2 px-3 py-2.5 rounded-xl text-error bg-error-container/10 hover:bg-error-container/20 border border-error/20 font-label-md text-label-md font-semibold transition-colors cursor-pointer min-h-[44px]"
              >
                <span className="material-symbols-outlined text-[18px]">logout</span>
                <span>Sign Out</span>
              </button>
            </div>
          </div>
        </aside>

        {/* Backdrop for mobile navigation drawer */}
        {mobileMenuOpen && (
          <div
            className="lg:hidden fixed inset-0 bg-slate-900/60 backdrop-blur-xs z-40 transition-opacity"
            onClick={handleCloseDrawer}
            aria-hidden="true"
          />
        )}

        {/* Content Area */}
        <div className="lg:pl-60 flex-1 flex flex-col min-w-0 w-full">
          {/* Top Header (Desktop) */}
          <header className={`hidden lg:flex fixed left-60 right-0 h-16 bg-surface-container-lowest/95 backdrop-blur-md border-b border-outline-variant/20 z-30 items-center justify-between px-space-lg ${isAdmin ? 'top-10' : 'top-0'}`}>
            {/* Breadcrumbs */}
            <div className="flex items-center gap-2 text-on-surface-variant font-body-sm text-body-sm">
              {activeBreadcrumbs.map((crumb, idx) => (
                <React.Fragment key={idx}>
                  {idx > 0 && (
                    <span className="material-symbols-outlined text-[16px] text-outline">
                      chevron_right
                    </span>
                  )}
                  {crumb.path ? (
                    <button
                      onClick={() => handleNavClick(crumb.path!)}
                      className="hover:text-on-surface transition-colors cursor-pointer"
                    >
                      {crumb.label}
                    </button>
                  ) : (
                    <span
                      className={
                        idx === activeBreadcrumbs.length - 1
                          ? 'text-on-surface font-label-md text-label-md font-semibold'
                          : ''
                      }
                    >
                      {crumb.label}
                    </span>
                  )}
                </React.Fragment>
              ))}
            </div>

            {/* Right Header Controls */}
            <div className="flex items-center gap-space-md">
              <button
                type="button"
                onClick={() => handleNavClick('notifications')}
                className="relative p-2 rounded-full text-on-surface-variant hover:bg-surface-container hover:text-on-surface transition-colors cursor-pointer"
                title="Notifications"
              >
                <span className="material-symbols-outlined text-[20px]">notifications</span>
                {unreadNotificationsCount > 0 && (
                  <span className="absolute top-1.5 right-1.5 w-2 h-2 rounded-full bg-error ring-2 ring-surface-container-lowest"></span>
                )}
              </button>

              {/* Profile Dropdown Chip */}
              <div className="relative">
                <button
                  type="button"
                  onClick={() => setProfileDropdownOpen(!profileDropdownOpen)}
                  className="flex items-center gap-2.5 pl-3 border-l border-outline-variant/30 cursor-pointer hover:opacity-90 transition-opacity"
                >
                  <div className="w-8 h-8 rounded-full bg-primary flex items-center justify-center text-on-primary">
                    <span className="material-symbols-outlined text-[18px]">person</span>
                  </div>
                  <div className="flex flex-col text-left">
                    <span className="font-label-sm text-label-sm text-on-surface font-semibold leading-tight">
                      {userName}
                    </span>
                    <span className="font-label-sm text-[10px] text-secondary">
                      {isAdmin ? 'Administrator' : 'Student'}
                    </span>
                  </div>
                  <span className="material-symbols-outlined text-secondary text-[16px]">
                    keyboard_arrow_down
                  </span>
                </button>

                {profileDropdownOpen && (
                  <div className="absolute right-0 mt-2 w-48 bg-surface-container-lowest rounded-xl shadow-lg border border-outline-variant/30 py-1.5 z-50">
                    <button
                      onClick={() => {
                        handleNavClick('my_profile');
                        setProfileDropdownOpen(false);
                      }}
                      className="w-full text-left px-4 py-2 text-label-md text-on-surface hover:bg-surface-container-low transition-colors flex items-center gap-2 cursor-pointer"
                    >
                      <span className="material-symbols-outlined text-[18px]">person</span>
                      Profile & Settings
                    </button>
                    <button
                      onClick={() => {
                        handleNavClick('my_submissions');
                        setProfileDropdownOpen(false);
                      }}
                      className="w-full text-left px-4 py-2 text-label-md text-on-surface hover:bg-surface-container-low transition-colors flex items-center gap-2 cursor-pointer"
                    >
                      <span className="material-symbols-outlined text-[18px]">task_alt</span>
                      My Submissions
                    </button>
                    {isAdmin && (
                      <Link
                        href="/admin/programs"
                        className="w-full text-left px-4 py-2 text-label-md text-primary hover:bg-surface-container-low transition-colors flex items-center gap-2 font-bold cursor-pointer"
                      >
                        <span className="material-symbols-outlined text-[18px]">admin_panel_settings</span>
                        Admin Console
                      </Link>
                    )}
                    <div className="my-1 border-t border-outline-variant/20" />
                    <button
                      onClick={handleSignOut}
                      className="w-full text-left px-4 py-2 text-label-md text-error hover:bg-error-container/20 transition-colors flex items-center gap-2 cursor-pointer"
                    >
                      <span className="material-symbols-outlined text-[18px]">logout</span>
                      Sign Out
                    </button>
                  </div>
                )}
              </div>
            </div>
          </header>

          {/* Page Container */}
          <main id="main" aria-hidden={mobileMenuOpen ? 'true' : undefined} className={`w-full min-w-0 pt-20 lg:pt-20 min-h-screen bg-background p-4 sm:p-space-md lg:p-space-lg max-w-[1440px] mx-auto flex-1`}>
            {children}
          </main>
        </div>
      </div>
    </div>
  );
};
