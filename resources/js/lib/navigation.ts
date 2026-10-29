import { router } from '@inertiajs/react';

export const routeMap: Record<string, string> = {
  dashboard: '/dashboard',
  explore_internships: '/explore',
  internship_detail: '/internships',
  my_internships: '/my-internships',
  task_workspace: '/tasks',
  my_submissions: '/submissions',
  submission_detail_and_feedback: '/submissions',
  certificates: '/certificates',
  notifications: '/notifications',
  my_profile: '/profile',
  sign_in: '/login',
  registration: '/register',
  email_verification: '/verify-email',
  password_reset_request: '/forgot-password',
  password_reset_confirmation: '/reset-password',
};

export const navigateTo = (target: string, param?: string) => {
  let url = routeMap[target] || (target.startsWith('/') ? target : `/${target}`);
  if (param) {
    // If target has a slug/id parameter
    url = url.endsWith('/') ? `${url}${param}` : `${url}/${param}`;
  }
  router.visit(url);
};

export const getBreadcrumbsForPath = (path: string) => {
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

