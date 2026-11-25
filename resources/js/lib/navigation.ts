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
  skill_passport: '/skill-passport/editor',
  skill_passport_editor: '/skill-passport/editor',
  resume: '/resume',
  resume_list: '/resume',
  resume_create: '/resume/create',
  resume_editor: '/resume',
  resume_locked: '/resume/locked',
  payments: '/payments',
  payment_history: '/payments',
  payment_checkout: '/payments/checkout',
  notifications: '/notifications',
  support: '/support',
  support_index: '/support',
  support_create: '/support/create',
  support_show: '/support',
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
        { label: 'Internship Syllabus' },
      ];
    case 'my_internships':
      return [{ label: 'Student Portal', path: 'dashboard' }, { label: 'My Internships' }];
    case 'task_workspace':
      return [
        { label: 'My Internships', path: 'my_internships' },
        { label: 'Task Workspace' },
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
    case 'skill_passport':
    case 'skill_passport_editor':
      return [{ label: 'Student Portal', path: 'dashboard' }, { label: 'Skill Passport' }];
    case 'resume':
    case 'resume_list':
      return [{ label: 'Student Portal', path: 'dashboard' }, { label: 'Resume Builder' }];
    case 'resume_create':
      return [{ label: 'Student Portal', path: 'dashboard' }, { label: 'Resume Builder', path: 'resume' }, { label: 'Create' }];
    case 'resume_editor':
      return [{ label: 'Student Portal', path: 'dashboard' }, { label: 'Resume Builder', path: 'resume' }, { label: 'Editor' }];
    case 'resume_locked':
      return [{ label: 'Student Portal', path: 'dashboard' }, { label: 'Resume Builder (Locked)' }];
    case 'payments':
    case 'payment_history':
      return [{ label: 'Student Portal', path: 'dashboard' }, { label: 'My Payments' }];
    case 'payment_checkout':
      return [
        { label: 'Student Portal', path: 'dashboard' },
        { label: 'Explore Internships', path: 'explore_internships' },
        { label: 'Payment Checkout' },
      ];
    case 'notifications':
      return [{ label: 'Student Portal', path: 'dashboard' }, { label: 'Notifications' }];
    case 'support':
    case 'support_index':
      return [{ label: 'Student Portal', path: 'dashboard' }, { label: 'Support & Helpdesk' }];
    case 'support_create':
      return [
        { label: 'Student Portal', path: 'dashboard' },
        { label: 'Support & Helpdesk', path: 'support' },
        { label: 'New Ticket' },
      ];
    case 'support_show':
      return [
        { label: 'Student Portal', path: 'dashboard' },
        { label: 'Support & Helpdesk', path: 'support' },
        { label: 'Ticket Conversation' },
      ];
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

