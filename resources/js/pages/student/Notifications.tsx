import { navigateTo } from '../../lib/navigation';
import React, { useState, useEffect } from 'react';
import { router } from '@inertiajs/react';

export interface NotificationItemData {
  id: string;
  type?: string;
  title: string;
  message?: string;
  description?: string;
  timestamp: string;
  isRead?: boolean;
  isUnread?: boolean;
  icon?: string;
  linkPath?: string;
  targetPath?: string;
  actionText?: string;
}

export interface NotificationsPageProps {
  notifications?: NotificationItemData[];
  onNavigate?: (path: string, slug?: string) => void;
}

export const NotificationsPage: React.FC<NotificationsPageProps> = ({
  notifications: propNotifications,
  onNavigate,
}) => {
  const nav = onNavigate || navigateTo;

  const normalizeItem = (item: NotificationItemData) => ({
    id: item.id,
    type: item.type,
    title: item.title,
    description: item.description || item.message || '',
    timestamp: item.timestamp,
    isUnread: item.isUnread !== undefined ? item.isUnread : !item.isRead,
    icon:
      item.icon ||
      (item.type === 'submission_approved'
        ? 'check_circle'
        : item.type === 'revision_requested'
        ? 'chat_bubble'
        : item.type === 'certificate_issued'
        ? 'military_tech'
        : item.type === 'deadline_reminder'
        ? 'schedule'
        : 'notifications'),
    targetPath: item.targetPath || item.linkPath || '/dashboard',
    actionText: item.actionText,
  });

  const [items, setItems] = useState<ReturnType<typeof normalizeItem>[]>(
    (propNotifications || []).map(normalizeItem)
  );

  useEffect(() => {
    if (propNotifications) {
      setItems(propNotifications.map(normalizeItem));
    }
  }, [propNotifications]);

  const handleMarkAllRead = () => {
    setItems((prev) => prev.map((item) => ({ ...item, isUnread: false })));
    router.post('/notifications/mark-all-read', {}, { preserveScroll: true });
  };

  const handleItemClick = (item: ReturnType<typeof normalizeItem>) => {
    setItems((prev) =>
      prev.map((i) => (i.id === item.id ? { ...i, isUnread: false } : i))
    );

    router.post(`/notifications/${item.id}/read`, {}, {
      preserveScroll: true,
      onFinish: () => {
        if (item.targetPath.startsWith('/')) {
          router.visit(item.targetPath);
        } else {
          nav(item.targetPath);
        }
      },
    });
  };

  const unreadCount = items.filter((i) => i.isUnread).length;

  return (
    <div className="flex flex-col w-full min-w-0 pb-12">
      <div className="p-0 sm:p-space-md lg:p-space-xl max-w-5xl mx-auto w-full min-w-0">
        {/* Header Block */}
        <div className="flex flex-col sm:flex-row sm:items-end justify-between gap-space-md mb-space-lg min-w-0 w-full">
          <div className="min-w-0">
            <h1 className="font-headline-lg text-headline-lg text-on-surface tracking-tight font-bold">
              Notifications
            </h1>
            <p className="font-body-md text-body-md text-on-surface-variant mt-1">
              Reviews, deadlines and certificates — newest first.
            </p>
          </div>

          <button
            type="button"
            onClick={handleMarkAllRead}
            disabled={unreadCount === 0}
            className={`self-start sm:self-auto inline-flex items-center gap-space-xs px-space-md py-2.5 rounded-lg font-label-md text-label-md shadow-sm transition-colors border border-outline-variant/30 shrink-0 ${
              unreadCount === 0
                ? 'bg-surface-container-low text-secondary opacity-60 cursor-not-allowed'
                : 'bg-surface-container-lowest text-on-surface hover:bg-surface-container cursor-pointer'
            }`}
          >
            <span className="material-symbols-outlined text-[18px] text-on-surface-variant">
              done_all
            </span>
            <span>{unreadCount === 0 ? 'All read' : 'Mark all as read'}</span>
          </button>
        </div>

        {/* Notification Container Card */}
        <div className="bg-surface-container-lowest rounded-xl shadow-sm border border-outline-variant/30 overflow-hidden flex flex-col w-full min-w-0">
          {items.length > 0 ? (
            items.map((item, idx) => (
              <React.Fragment key={item.id}>
                {idx > 0 && <div className="h-[1px] bg-surface-container mx-space-md" />}
                <div
                  onClick={() => handleItemClick(item)}
                  className="group relative flex items-start gap-space-md p-space-md hover:bg-surface-container-low transition-colors cursor-pointer w-full min-w-0"
                >
                  {/* Read/Unread indicator pip */}
                  <div className="pt-2 shrink-0">
                    <div
                      className={`w-2 h-2 rounded-full transition-colors ${
                        item.isUnread ? 'bg-primary' : 'bg-transparent'
                      }`}
                    />
                  </div>

                  {/* Icon Frame */}
                  <div
                    className={`w-10 h-10 rounded-xl flex items-center justify-center shrink-0 ${
                      item.isUnread
                        ? 'bg-primary/10 text-primary'
                        : 'bg-surface-container text-on-surface-variant'
                    }`}
                  >
                    <span className="material-symbols-outlined text-[20px]">{item.icon}</span>
                  </div>

                  {/* Notification Content */}
                  <div className="flex-1 flex flex-col gap-0.5 min-w-0 overflow-hidden">
                    <div className="flex items-center justify-between gap-space-sm min-w-0 w-full">
                      <h3
                        className={`font-label-lg text-label-lg text-on-surface truncate min-w-0 ${
                          item.isUnread ? 'font-bold' : 'font-medium'
                        }`}
                      >
                        {item.title}
                      </h3>
                      <span className="font-label-sm text-label-sm text-secondary shrink-0">
                        {item.timestamp}
                      </span>
                    </div>
                    <p className="font-body-md text-body-md text-on-surface-variant line-clamp-2 break-words">
                      {item.description}
                    </p>
                  </div>

                  {/* Forward Arrow */}
                  <div className="pt-2 text-outline group-hover:text-primary transition-colors shrink-0">
                    <span className="material-symbols-outlined text-[18px]">chevron_right</span>
                  </div>
                </div>
              </React.Fragment>
            ))
          ) : (
            <div className="p-12 text-center flex flex-col items-center justify-center gap-3">
              <div className="w-14 h-14 rounded-full bg-surface-container-low flex items-center justify-center text-outline">
                <span className="material-symbols-outlined text-[28px]">notifications_paused</span>
              </div>
              <h4 className="font-headline-sm text-headline-sm text-on-surface font-semibold">
                You're all caught up
              </h4>
              <p className="font-body-md text-body-md text-on-surface-variant max-w-sm">
                No notifications right now. When mentors evaluate your deliverables or announce deadlines, you'll see them here.
              </p>
            </div>
          )}
        </div>
      </div>
    </div>
  );
};

export default NotificationsPage;
