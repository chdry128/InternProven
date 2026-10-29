import React, { useState } from 'react';
import { createRoot } from 'react-dom/client';
import { createInertiaApp } from '@inertiajs/react';
import { StudentLayout } from './layouts/student-layout';
import { AdminLayout } from './layouts/admin-layout';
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

// Admin Portal Pages
import { ProgramsListPage } from './pages/admin/ProgramsList';
import { ReviewQueuePage } from './pages/admin/ReviewQueue';
import { ReviewDetailPage } from './pages/admin/ReviewDetail';
import { CertificatesLedgerPage } from './pages/admin/CertificatesLedger';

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
  { id: 'admin_programs', label: 'Programs Management', group: 'Admin Portal', icon: 'layers' },
  { id: 'admin_review_queue', label: 'Submission Review Queue', group: 'Admin Portal', icon: 'rate_review' },
  { id: 'admin_review_detail', label: 'Evaluation Console', group: 'Admin Portal', icon: 'grade' },
  { id: 'admin_certificates', label: 'Certificates Ledger', group: 'Admin Portal', icon: 'workspace_premium' },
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

  const isAdminPath = [
    'admin_programs',
    'admin_review_queue',
    'admin_review_detail',
    'admin_certificates',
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

  const renderAdminContent = () => {
    switch (currentPath) {
      case 'admin_programs':
        return <ProgramsListPage />;
      case 'admin_review_queue':
        return <ReviewQueuePage />;
      case 'admin_review_detail':
        return (
          <ReviewDetailPage
            submission={{
              id: 'sub_mock_01',
              status: 'under_review',
              submissionType: 'file_upload',
              submissionPayload: { fileName: 'seo-audit-report.pdf', fileSize: '2.4 MB' },
              submittedAt: 'Today at 09:30 AM',
              reviewerName: 'Dr. Aruna Shakya',
              reviewerRole: 'Academic Supervisor',
              revisionRequired: false,
              rubricScores: [
                { criterion: 'Requirements & Completeness', score: 4, maxScore: 5 },
                { criterion: 'Technical Execution & Accuracy', score: 4, maxScore: 5 },
                { criterion: 'Documentation & Structure', score: 4, maxScore: 5 },
              ],
              student: {
                id: 1,
                name: 'Abhay Sharma',
                email: 'abhay.sharma@example.com',
                institution: 'Tribhuvan University',
                degree: 'BBA - 7th Semester',
              },
              task: {
                id: 'task_fe_04',
                taskNumber: 4,
                title: 'Technical SEO & Content Strategy Audit',
                shortDescription: 'Conduct comprehensive on-page and keyword gap analysis.',
                instructions: 'Audit the target eCommerce platform for crawling errors and keyword opportunities.',
                submissionType: 'file_upload',
                deliverables: ['Detailed SEO Audit Report (PDF)', 'Top 10 Keywords Matrix'],
                rubric: [
                  { criterion: 'Requirements & Completeness', points: 5 },
                  { criterion: 'Technical Execution & Accuracy', points: 5 },
                  { criterion: 'Documentation & Structure', points: 5 },
                ],
              },
              internship: {
                id: 'int_fe_04',
                title: 'Digital Marketing & Growth Strategy',
                discipline: 'Marketing & Digital Media',
                totalTasks: 4,
              },
            }}
          />
        );
      case 'admin_certificates':
        return <CertificatesLedgerPage />;
      default:
        return <ProgramsListPage />;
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
      {/* Floating Quick Switcher Pill */}
      <div className="fixed bottom-4 right-4 z-[999]">
        <button
          onClick={() => setSwitcherOpen(!switcherOpen)}
          className="flex items-center gap-2 bg-[#142B4A] hover:bg-[#0A1C2E] text-white text-xs font-semibold px-4 py-2.5 rounded-full shadow-2xl border border-white/20 transition-all hover:scale-105"
          title="Jump to any screen"
        >
          <span className="material-symbols-outlined text-[16px] text-[#187A63]">grid_view</span>
          <span>Screen Switcher</span>
          <span className="text-[10px] bg-white/20 px-1.5 py-0.5 rounded-full">{allScreens.length}</span>
        </button>

        {switcherOpen && (
          <>
            <div
              className="fixed inset-0 bg-black/40 backdrop-blur-xs z-[998]"
              onClick={() => setSwitcherOpen(false)}
            />
            <div className="absolute bottom-12 right-0 w-80 bg-white dark:bg-slate-900 rounded-2xl shadow-2xl border border-slate-200 dark:border-slate-800 p-4 z-[999] max-h-[75vh] flex flex-col">
              <div className="flex items-center justify-between pb-3 border-b border-slate-100 dark:border-slate-800">
                <div className="flex items-center gap-2">
                  <span className="w-2.5 h-2.5 rounded-full bg-[#187A63]" />
                  <span className="font-bold text-xs uppercase tracking-wider text-slate-700 dark:text-slate-200">
                    Pathway Navigator
                  </span>
                </div>
                <button
                  onClick={() => setSwitcherOpen(false)}
                  className="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200"
                >
                  <span className="material-symbols-outlined text-[18px]">close</span>
                </button>
              </div>

              <div className="overflow-y-auto flex-1 divide-y divide-slate-100 dark:divide-slate-800/60 pr-1 mt-2">
                {/* Student Portal Group */}
                <div className="py-2">
                  <div className="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider px-2 pb-1.5">
                    Student Portal
                  </div>
                  {allScreens
                    .filter((s) => s.group === 'Student Portal')
                    .map((screen) => {
                      const isActive = currentPath === screen.id;
                      return (
                        <button
                          key={screen.id}
                          onClick={() => handleNavigate(screen.id)}
                          className={`w-full flex items-center gap-2.5 px-2.5 py-1.5 rounded-lg text-xs font-medium transition-all text-left ${
                            isActive
                              ? 'bg-[#187A63]/10 text-[#187A63] font-bold'
                              : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800'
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

                {/* Admin Portal Group */}
                <div className="py-2">
                  <div className="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider px-2 pb-1.5">
                    Admin Portal
                  </div>
                  {allScreens
                    .filter((s) => s.group === 'Admin Portal')
                    .map((screen) => {
                      const isActive = currentPath === screen.id;
                      return (
                        <button
                          key={screen.id}
                          onClick={() => handleNavigate(screen.id)}
                          className={`w-full flex items-center gap-2.5 px-2.5 py-1.5 rounded-lg text-xs font-medium transition-all text-left ${
                            isActive
                              ? 'bg-primary/10 text-primary font-bold'
                              : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800'
                          }`}
                        >
                          <span
                            className={`material-symbols-outlined text-[16px] ${
                              isActive ? 'text-primary' : 'text-slate-400'
                            }`}
                          >
                            {screen.icon}
                          </span>
                          <span className="truncate">{screen.label}</span>
                        </button>
                      );
                    })}
                </div>

                {/* Authentication Group */}
                <div className="py-2">
                  <div className="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider px-2 pb-1.5">
                    Authentication
                  </div>
                  {allScreens
                    .filter((s) => s.group === 'Authentication')
                    .map((screen) => {
                      const isActive = currentPath === screen.id;
                      return (
                        <button
                          key={screen.id}
                          onClick={() => handleNavigate(screen.id)}
                          className={`w-full flex items-center gap-2.5 px-2.5 py-1.5 rounded-lg text-xs font-medium transition-all text-left ${
                            isActive
                              ? 'bg-[#187A63]/10 text-[#187A63] font-bold'
                              : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800'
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
      ) : isAdminPath ? (
        <AdminLayout currentPath={currentPath.replace('admin_', '')}>
          {renderAdminContent()}
        </AdminLayout>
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
    title: (title) => (title ? `${title} — Pathway` : 'Pathway — Virtual Internship Platform'),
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
