import React, { useState } from 'react';
import { mockCurrentUser } from '../data/mock-user';
import { mockNotifications } from '../data/mock-notifications';
import { Avatar } from '../components/ui/avatar';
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

  const activeBreadcrumbs = breadcrumbs || getBreadcrumbsForPath(currentPath);
  const unreadNotificationsCount = mockNotifications.filter((n) => !n.isRead).length;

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

  return (
    <div className="min-h-screen bg-background font-body-md text-on-surface antialiased flex flex-col">
      {/* Mobile Top App Bar (Viewport < 1024px) */}
      <div className="lg:hidden fixed top-0 left-0 right-0 h-16 bg-surface-container-lowest border-b border-outline-variant/30 z-50 flex items-center justify-between px-4">
        <div className="flex items-center gap-2.5">
          <button
            type="button"
            onClick={() => setMobileMenuOpen(!mobileMenuOpen)}
            className="p-2 -ml-2 rounded-lg text-secondary hover:bg-surface-container-low transition-colors"
            aria-label="Toggle Navigation Menu"
          >
            <span className="material-symbols-outlined text-[24px]">
              {mobileMenuOpen ? 'close' : 'menu'}
            </span>
          </button>
          <div className="w-8 h-8 rounded-lg bg-primary-container flex items-center justify-center text-on-primary">
            <span className="material-symbols-outlined text-[20px]">signal_cellular_alt</span>
          </div>
          <span className="font-label-lg text-on-surface font-semibold tracking-tight">Pathway</span>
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
          <button
            type="button"
            onClick={() => handleNavClick('my_profile')}
            className="flex items-center"
          >
            <Avatar initials={mockCurrentUser.avatarInitials} size="sm" />
          </button>
        </div>
      </div>

      {/* Sidebar Backdrop on Mobile */}
      {mobileMenuOpen && (
        <div
          className="lg:hidden fixed inset-0 bg-navy-dark/40 backdrop-blur-sm z-40 transition-opacity"
          onClick={() => setMobileMenuOpen(false)}
        />
      )}

      {/* Sidebar (Fixed on Desktop, Slide-over on Mobile) */}
      <aside
        className={`fixed left-0 top-0 h-screen w-60 bg-surface-container-lowest border-r border-outline-variant/30 flex flex-col justify-between z-40 transition-transform duration-300 lg:translate-x-0 ${
          mobileMenuOpen ? 'translate-x-0' : '-translate-x-full'
        }`}
      >
        <div className="flex flex-col flex-1 overflow-y-auto">
          {/* Brand Wordmark & Logo */}
          <div className="h-16 px-space-md flex items-center gap-space-sm border-b border-outline-variant/20 shrink-0">
            <div className="w-8 h-8 rounded-lg bg-primary-container flex items-center justify-center text-on-primary shadow-xs">
              <span className="material-symbols-outlined text-[20px]">signal_cellular_alt</span>
            </div>
            <div className="flex flex-col">
              <span className="font-label-lg text-label-lg text-on-surface font-semibold tracking-tight leading-tight">
                Pathway
              </span>
              <span className="font-label-sm text-[10px] uppercase tracking-wider text-secondary font-medium">
                Student Portal
              </span>
            </div>
          </div>

          {/* Navigation Links */}
          <nav className="flex flex-col gap-1 p-space-sm">
            {navigationItems.map((item) => {
              const isActive = currentPath === item.id;
              return (
                <button
                  key={item.id}
                  onClick={() => handleNavClick(item.id)}
                  className={`w-full flex items-center justify-between px-space-sm py-2.5 rounded-lg transition-colors text-left ${
                    isActive
                      ? 'bg-surface-container text-primary font-semibold'
                      : 'text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface'
                  }`}
                >
                  <div className="flex items-center gap-space-sm">
                    <span
                      className={`material-symbols-outlined text-[20px] ${
                        isActive ? 'text-primary' : 'text-secondary'
                      }`}
                    >
                      {item.icon}
                    </span>
                    <span className="font-label-md text-label-md">{item.label}</span>
                  </div>
                  {item.badge !== undefined && (
                    <span className="h-5 px-1.5 rounded-full bg-error text-on-error font-label-sm text-[10px] font-semibold flex items-center justify-center min-w-[20px]">
                      {item.badge}
                    </span>
                  )}
                </button>
              );
            })}

            {/* Quick Link to Auth Switcher */}
            <div className="pt-2 mt-2 border-t border-outline-variant/20">
              <button
                onClick={() => handleNavClick('sign_in')}
                className={`w-full flex items-center gap-space-sm px-space-sm py-2 rounded-lg text-left text-secondary hover:bg-surface-container-low hover:text-on-surface transition-colors ${
                  currentPath.startsWith('auth_') || currentPath === 'sign_in' ? 'bg-surface-container-low text-primary font-medium' : ''
                }`}
              >
                <span className="material-symbols-outlined text-[18px]">lock</span>
                <span className="font-label-sm text-[12px]">Auth Screens Preview</span>
              </button>
            </div>
          </nav>
        </div>

        {/* User Card at Sidebar Bottom */}
        <div className="p-space-sm border-t border-outline-variant/20 bg-surface-container-low/40 shrink-0">
          <div
            onClick={() => handleNavClick('my_profile')}
            className="flex items-center justify-between p-2 rounded-lg hover:bg-surface-container-lowest cursor-pointer transition-colors"
          >
            <div className="flex items-center gap-2.5">
              <Avatar initials={mockCurrentUser.avatarInitials} size="md" />
              <div className="flex flex-col min-w-0">
                <span className="font-label-md text-label-md text-on-surface font-medium truncate">
                  {mockCurrentUser.name}
                </span>
                <span className="font-label-sm text-[11px] text-on-surface-variant truncate">
                  BBA · TU
                </span>
              </div>
            </div>
            <span className="material-symbols-outlined text-secondary text-[18px]">
              expand_less
            </span>
          </div>
          <div className="px-2 pt-1.5 flex items-center gap-1.5 text-on-surface-variant font-label-sm text-[11px]">
            <span className="material-symbols-outlined text-[14px]">location_on</span>
            <span>{mockCurrentUser.location}</span>
          </div>
        </div>
      </aside>

      {/* Main Content Area */}
      <div className="lg:pl-60 flex-1 flex flex-col">
        {/* Top Header (Desktop) */}
        <header className="hidden lg:flex fixed top-0 left-60 right-0 h-16 bg-surface-container-lowest/95 backdrop-blur-md border-b border-outline-variant/20 z-30 items-center justify-between px-space-lg">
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
              className="relative p-2 rounded-full text-on-surface-variant hover:bg-surface-container hover:text-on-surface transition-colors"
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
                    {mockCurrentUser.name}
                  </span>
                  <span className="font-label-sm text-[10px] text-secondary">Student</span>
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
                    className="w-full text-left px-4 py-2 text-label-md text-on-surface hover:bg-surface-container-low transition-colors flex items-center gap-2"
                  >
                    <span className="material-symbols-outlined text-[18px]">person</span>
                    Profile & Settings
                  </button>
                  <button
                    onClick={() => {
                      handleNavClick('my_submissions');
                      setProfileDropdownOpen(false);
                    }}
                    className="w-full text-left px-4 py-2 text-label-md text-on-surface hover:bg-surface-container-low transition-colors flex items-center gap-2"
                  >
                    <span className="material-symbols-outlined text-[18px]">task_alt</span>
                    My Submissions
                  </button>
                  <div className="my-1 border-t border-outline-variant/20" />
                  <button
                    onClick={() => {
                      handleNavClick('sign_in');
                      setProfileDropdownOpen(false);
                    }}
                    className="w-full text-left px-4 py-2 text-label-md text-error hover:bg-error-container/20 transition-colors flex items-center gap-2"
                  >
                    <span className="material-symbols-outlined text-[18px]">logout</span>
                    Sign Out (Mock)
                  </button>
                </div>
              )}
            </div>
          </div>
        </header>

        {/* Page Container */}
        <main className="w-full pt-16 lg:pt-16 min-h-screen bg-background p-4 sm:p-space-md lg:p-space-lg max-w-[1440px] mx-auto flex-1">
          {children}
        </main>
      </div>
    </div>
  );
};
