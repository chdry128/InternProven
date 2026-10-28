export type NotificationType =
  | 'submission_approved'
  | 'revision_requested'
  | 'certificate_issued'
  | 'new_task_available'
  | 'deadline_reminder';

export interface StudentNotification {
  id: string;
  type: NotificationType;
  title: string;
  message: string;
  timestamp: string;
  isRead: boolean;
  linkPath?: string;
  actionText?: string;
}
