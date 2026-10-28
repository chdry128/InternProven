import { StudentNotification } from '../types/notification';

export const mockNotifications: StudentNotification[] = [
  {
    id: 'notif_1',
    type: 'submission_approved',
    title: 'Submission approved — Task 4',
    message: 'Rohan Shrestha approved your interactive navigation submission with 97/100 score.',
    timestamp: '2h ago',
    isRead: false,
    linkPath: 'submission_detail_and_feedback',
    actionText: 'View Feedback',
  },
  {
    id: 'notif_2',
    type: 'revision_requested',
    title: 'Revision requested — SEO audit',
    message: 'Sunita Maharjan requested adjustments on keyword intent classification for Task 2.',
    timestamp: '1d ago',
    isRead: false,
    linkPath: 'submission_detail_and_feedback',
    actionText: 'Revise Submission',
  },
  {
    id: 'notif_3',
    type: 'certificate_issued',
    title: 'Certificate issued — Excel Basics',
    message: 'Congratulations! Your certificate of completion for Business Strategy & Modeling is ready.',
    timestamp: '3d ago',
    isRead: false,
    linkPath: 'certificates',
    actionText: 'View Certificate',
  },
  {
    id: 'notif_4',
    type: 'deadline_reminder',
    title: 'Upcoming Deadline — Task 6',
    message: 'Landing page build assignment is due in 4 days (Nov 2, 2026).',
    timestamp: '4d ago',
    isRead: true,
    linkPath: 'task_workspace',
    actionText: 'Go to Workspace',
  },
];
