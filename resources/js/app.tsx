import React, { useState } from 'react';
import { createRoot } from 'react-dom/client';
import { createInertiaApp } from '@inertiajs/react';
import { StudentLayout } from './layouts/student-layout';
import { DashboardPage } from './pages/student/Dashboard';
import { ExploreInternshipsPage } from './pages/student/ExploreInternships';
import { InternshipDetailPage } from './pages/student/InternshipDetail';
import { MyInternshipsPage } from './pages/student/MyInternships';
import { TaskWorkspacePage } from './pages/student/TaskWorkspace';
import { MySubmissionsPage } from './pages/student/MySubmissions';
import { SubmissionDetailAndFeedbackPage } from './pages/student/SubmissionDetailAndFeedback';
import { CertificatesPage } from './pages/student/Certificates';
import { NotificationsPage } from './pages/student/Notifications';
import { MyProfilePage } from './pages/student/MyProfile';
import { SignInPage } from './pages/auth/SignIn';
import { RegistrationPage } from './pages/auth/Registration';
import { EmailVerificationPage } from './pages/auth/EmailVerification';
import { PasswordResetRequestPage } from './pages/auth/PasswordResetRequest';
import { PasswordResetConfirmationPage } from './pages/auth/PasswordResetConfirmation';
import '../css/app.css';

const allScreens = [
  { id: 'dashboard', label: 'Dashboard', group: 'Student Portal', icon: 'dashboard' },
  { id: 'explore_internships', label: 'Explore Internships', group: 'Student Portal', icon: 'travel_explore' },
  { id: 'internship_detail', label: 'Internship Detail', group: 'Student Portal', icon: 'menu_book' },
  { id: 'my_internships', label: 'My Internships', group: 'Student Portal', icon: 'work' },
  { id: 'task_workspace', label: 'Task Workspace', group: 'Student Portal', icon: 'terminal' },
  { id: 'my_submissions', label: 'My Submissions', group: 'Student Portal', icon: 'task_alt' },
  { id: 'submission_detail_and_feedback', label: 'Submission Feedback', group: 'Student Portal', icon: 'rate_review' },
  { id: 'certificates', label: 'Certificates', group: 'Student Portal', icon: 'workspace_premium' },
  { id: 'notifications', label: 'Notifications', group: 'Student Portal', icon: 'notifications' },
  { id: 'my_profile', label: 'My Profile & Settings', group: 'Student Portal', icon: 'person' },
  { id: 'sign_in', label: 'Sign In', group: 'Authentication', icon: 'login' },
  { id: 'registration', label: 'Create Account', group: 'Authentication', icon: 'person_add' },
  { id: 'email_verification', label: 'Email Verification', group: 'Authentication', icon: 'mark_email_read' },
  { id: 'password_reset_request', label: 'Password Reset Request', group: 'Authentication', icon: 'lock_reset' },
  { id: 'password_reset_confirmation', label: 'Set New Password', group: 'Authentication', icon: 'password' },
];

/**
 * Standalone Showcase App: used in Vite preview or static mode when not served via Laravel Inertia.
 */
const StandaloneShowcaseApp: React.FC = () => {
  const [currentPath, setCurrentPath] = useState<string>('dashboard');
  const [selectedSlug, setSelectedSlug] = useState<string | undefined>(undefined);
  const [switcherOpen, setSwitcherOpen] = useState(false);

  const handleNavigate = (path: string, slug?: string) => {
    setCurrentPath(path);
    if (slug) {
      setSelectedSlug(slug);
    }
    setSwitcherOpen(false);
  };

  const isAuthPath = [
    'sign_in',
    'registration',
    'email_verification',
    'password_reset_request',
    'password_reset_confirmation',
  ].includes(currentPath);

  const renderAuthContent = () => {
    switch (currentPath) {
      case 'sign_in':
        return <SignInPage onNavigate={handleNavigate} />;
      case 'registration':
        return <RegistrationPage onNavigate={handleNavigate} />;
      case 'email_verification':
        return <EmailVerificationPage onNavigate={handleNavigate} />;
      case 'password_reset_request':
        return <PasswordResetRequestPage onNavigate={handleNavigate} />;
      case 'password_reset_confirmation':
        return <PasswordResetConfirmationPage onNavigate={handleNavigate} />;
      default:
        return <SignInPage onNavigate={handleNavigate} />;
    }
  };

  const renderContent = () => {
    switch (currentPath) {
      case 'dashboard':
        return <DashboardPage onNavigate={handleNavigate} />;
      case 'explore_internships':
        return <ExploreInternshipsPage onNavigate={handleNavigate} />;
      case 'internship_detail':
        return <InternshipDetailPage slug={selectedSlug} onNavigate={handleNavigate} />;
      case 'my_internships':
        return <MyInternshipsPage onNavigate={handleNavigate} />;
      case 'task_workspace':
        return <TaskWorkspacePage onNavigate={handleNavigate} />;
      case 'my_submissions':
        return <MySubmissionsPage onNavigate={handleNavigate} />;
      case 'submission_detail_and_feedback':
        return <SubmissionDetailAndFeedbackPage onNavigate={handleNavigate} />;
      case 'certificates':
        return <CertificatesPage onNavigate={handleNavigate} />;
      case 'notifications':
        return <NotificationsPage onNavigate={handleNavigate} />;
      case 'my_profile':
        return <MyProfilePage onNavigate={handleNavigate} />;
      default:
        return <DashboardPage onNavigate={handleNavigate} />;
    }
  };

  return (
    <>
      {/* Floating 15-Screen Quick Switcher Pill (Dev / Review Helper) */}
      <div className="fixed bottom-4 right-4 z-[999]">
        <button
          onClick={() => setSwitcherOpen(!switcherOpen)}
          className="flex items-center gap-2 bg-[#142B4A] hover:bg-[#0A1C2E] text-white text-xs font-semibold px-4 py-2.5 rounded-full shadow-2xl border border-white/20 transition-all hover:scale-105"
          title="Jump to any screen"
        >
          <span className="material-symbols-outlined text-[16px] text-[#187A63]">grid_view</span>
          <span>15 Screens Switcher</span>
          <span className="text-[10px] bg-white/20 px-1.5 py-0.5 rounded-full">15/15</span>
        </button>

        {switcherOpen && (
          <>
            <div
              className="fixed inset-0 bg-black/40 backdrop-blur-xs z-[998]"
              onClick={() => setSwitcherOpen(false)}
            />
            <div className="absolute bottom-12 right-0 w-[360px] sm:w-[420px] max-h-[80vh] overflow-y-auto bg-white rounded-2xl shadow-2xl border border-slate-200 p-5 z-[999] text-slate-900">
              <div className="flex items-center justify-between pb-3 border-b border-slate-100 mb-3">
                <div className="flex items-center gap-2">
                  <span className="material-symbols-outlined text-[#187A63] text-[20px]">
                    widgets
                  </span>
                  <h3 className="font-bold text-sm text-[#142B4A]">Pathway Screens Showcase</h3>
                </div>
                <button
                  onClick={() => setSwitcherOpen(false)}
                  className="text-slate-400 hover:text-slate-700"
                >
                  <span className="material-symbols-outlined text-[18px]">close</span>
                </button>
              </div>

              {/* Student Portal Group */}
              <div className="mb-4">
                <span className="text-[11px] font-bold uppercase tracking-wider text-slate-400 block mb-2">
                  Student Portal (10 Screens)
                </span>
                <div className="grid grid-cols-2 gap-1.5">
                  {allScreens
                    .filter((s) => s.group === 'Student Portal')
                    .map((screen) => {
                      const isActive = currentPath === screen.id;
                      return (
                        <button
                          key={screen.id}
                          onClick={() => handleNavigate(screen.id)}
                          className={`flex items-center gap-2 text-left p-2 rounded-lg text-xs font-medium transition-colors ${
                            isActive
                              ? 'bg-emerald-50 text-emerald-800 font-semibold ring-1 ring-emerald-300'
                              : 'hover:bg-slate-50 text-slate-700'
                          }`}
                        >
                          <span
                            className={`material-symbols-outlined text-[16px] ${
                              isActive ? 'text-[#187A63]' : 'text-slate-400'
                            }`}
                          >
                            {screen.icon}
                          </span>
                          <span className="truncate">{screen.label}</span>
                        </button>
                      );
                    })}
                </div>
              </div>

              {/* Authentication Suite Group */}
              <div>
                <span className="text-[11px] font-bold uppercase tracking-wider text-slate-400 block mb-2">
                  Authentication Suite (5 Screens)
                </span>
                <div className="grid grid-cols-2 gap-1.5">
                  {allScreens
                    .filter((s) => s.group === 'Authentication')
                    .map((screen) => {
                      const isActive = currentPath === screen.id;
                      return (
                        <button
                          key={screen.id}
                          onClick={() => handleNavigate(screen.id)}
                          className={`flex items-center gap-2 text-left p-2 rounded-lg text-xs font-medium transition-colors ${
                            isActive
                              ? 'bg-emerald-50 text-emerald-800 font-semibold ring-1 ring-emerald-300'
                              : 'hover:bg-slate-50 text-slate-700'
                          }`}
                        >
                          <span
                            className={`material-symbols-outlined text-[16px] ${
                              isActive ? 'text-[#187A63]' : 'text-slate-400'
                            }`}
                          >
                            {screen.icon}
                          </span>
                          <span className="truncate">{screen.label}</span>
                        </button>
                      );
                    })}
                </div>
              </div>
            </div>
          </>
        )}
      </div>

      {/* Main View Router */}
      {isAuthPath ? (
        renderAuthContent()
      ) : (
        <StudentLayout currentPath={currentPath} onNavigate={handleNavigate}>
          {renderContent()}
        </StudentLayout>
      )}
    </>
  );
};

// Check mounting environment
const appElement = document.getElementById('app');

if (appElement?.hasAttribute('data-page')) {
  // 1. Initialized by Laravel Inertia
  createInertiaApp({
    title: (title) => (title ? `${title} — Pathway` : 'Pathway — Student Portal'),
    resolve: (name) => {
      const pages = import.meta.glob<any>('./pages/**/*.tsx', { eager: true });
      const pageModule = pages[`./pages/${name}.tsx`];
      if (!pageModule) {
        throw new Error(`Inertia page not found: ./pages/${name}.tsx`);
      }
      const page = pageModule.default || Object.values(pageModule)[0];

      // Auto-wrap student portal pages in StudentLayout if not already wrapped
      if (name.startsWith('student/') && page.layout === undefined) {
        const screenId = name
          .replace('student/', '')
          .replace(/([A-Z])/g, '_$1')
          .toLowerCase()
          .replace(/^_/, '');

        page.layout = (children: React.ReactNode) => (
          <StudentLayout currentPath={screenId}>
            {children}
          </StudentLayout>
        );
      }

      return page;
    },
    setup({ el, App, props }) {
      createRoot(el).render(<App {...props} />);
    },
    progress: {
      color: '#187A63',
      showSpinner: true,
    },
  });
} else if (appElement) {
  // 2. Fallback standalone showcase mode (for static preview without Laravel backend)
  const root = createRoot(appElement);
  root.render(
    <React.StrictMode>
      <StandaloneShowcaseApp />
    </React.StrictMode>
  );
}
