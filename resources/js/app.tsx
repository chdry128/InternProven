import React, { useState } from 'react';
import { createRoot } from 'react-dom/client';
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
import '../css/app.css';

const App: React.FC = () => {
  const [currentPath, setCurrentPath] = useState<string>('dashboard');
  const [selectedSlug, setSelectedSlug] = useState<string | undefined>(undefined);

  const handleNavigate = (path: string, slug?: string) => {
    setCurrentPath(path);
    if (slug) {
      setSelectedSlug(slug);
    }
  };

  const getBreadcrumbs = (path: string) => {
    switch (path) {
      case 'dashboard':
        return [{ label: 'Student Portal' }, { label: 'Workspace' }];
      case 'explore_internships':
        return [{ label: 'Student Portal', path: 'dashboard' }, { label: 'Explore Internships' }];
      case 'internship_detail':
        return [
          { label: 'Student Portal', path: 'dashboard' },
          { label: 'Explore', path: 'explore_internships' },
          { label: 'Frontend Development Internship' },
        ];
      case 'my_internships':
        return [{ label: 'Student Portal', path: 'dashboard' }, { label: 'My Internships' }];
      case 'task_workspace':
        return [
          { label: 'My Internships', path: 'my_internships' },
          { label: 'Frontend Development', path: 'internship_detail' },
          { label: 'Task 6 — Build a landing page' },
        ];
      case 'my_submissions':
        return [{ label: 'Student Portal', path: 'dashboard' }, { label: 'My Submissions' }];
      case 'submission_detail_and_feedback':
        return [
          { label: 'My Submissions', path: 'my_submissions' },
          { label: 'Submission Feedback' },
        ];
      case 'certificates':
        return [{ label: 'Student Portal', path: 'dashboard' }, { label: 'Certificates' }];
      case 'notifications':
        return [{ label: 'Student Portal', path: 'dashboard' }, { label: 'Notifications' }];
      case 'my_profile':
        return [{ label: 'Student Portal', path: 'dashboard' }, { label: 'My Profile' }];
      case 'sign_in':
      case 'registration':
      case 'email_verification':
      case 'password_reset_request':
      case 'password_reset_confirmation':
        return [{ label: 'Authentication' }, { label: path.replace(/_/g, ' ') }];
      default:
        return [{ label: 'Student Portal' }, { label: path }];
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
        return (
          <div className="flex flex-col items-center justify-center min-h-[50vh] p-8 text-center bg-surface-container-lowest rounded-xl border border-outline-variant/30">
            <span className="material-symbols-outlined text-[48px] text-secondary mb-3">
              pending
            </span>
            <h2 className="text-headline-md font-semibold text-on-surface capitalize">
              {currentPath.replace(/_/g, ' ')}
            </h2>
            <p className="text-secondary max-w-md mt-1 mb-6">
              This screen is queued in Stage 3 of our conversion roadmap. You can return to the
              Dashboard or select another implemented screen.
            </p>
            <button
              onClick={() => setCurrentPath('dashboard')}
              className="px-5 py-2.5 rounded-lg bg-primary-container text-on-primary hover:bg-primary font-label-md transition-colors shadow-sm"
            >
              Return to Dashboard
            </button>
          </div>
        );
    }
  };

  // If in auth screen preview, render standalone or within layout
  return (
    <StudentLayout
      currentPath={currentPath}
      onNavigate={handleNavigate}
      breadcrumbs={getBreadcrumbs(currentPath)}
    >
      {renderContent()}
    </StudentLayout>
  );
};

const container = document.getElementById('app');
if (container) {
  const root = createRoot(container);
  root.render(
    <React.StrictMode>
      <App />
    </React.StrictMode>
  );
}
