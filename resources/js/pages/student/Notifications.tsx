import { navigateTo } from '../../lib/navigation';
import React, { useState } from 'react';

export interface NotificationsPageProps {
  onNavigate?: (path: string, slug?: string) => void;
}

interface NotificationItemData {
  id: string;
  title: string;
  description: string;
  timestamp: string;
  isUnread: boolean;
  icon: string;
  targetPath: string;
}

export const NotificationsPage: React.FC<NotificationsPageProps> = ({ onNavigate }) => {
  const nav = onNavigate || navigateTo;
  const [items, setItems] = useState<NotificationItemData[]>([
    {
      id: 'n_1',
      title: 'Revision requested — SEO audit report',
      description: 'Please add keyword difficulty scores and fix meta descriptions.',
      timestamp: '2 hours ago',
      isUnread: true,
      icon: 'chat_bubble',
      targetPath: 'submission_detail_and_feedback',
    },
    {
      id: 'n_2',
      title: 'Submission approved — Flexbox gallery',
      description: 'Task 5 approved. Your progress has been updated.',
      timestamp: 'Yesterday',
      isUnread: true,
      icon: 'check_circle',
      targetPath: 'my_submissions',
    },
    {
      id: 'n_3',
      title: 'Certificate issued — Excel for Business Basics',
      description: 'Your certificate is ready to view and download.',
      timestamp: '3 days ago',
      isUnread: true,
      icon: 'military_tech',
      targetPath: 'certificates',
    },
    {
      id: 'n_4',
      title: 'Upcoming deadline — Landing page build due Nov 2',
      description: '4 days remaining. Keep going.',
      timestamp: '4 days ago',
      isUnread: false,
      icon: 'schedule',
      targetPath: 'task_workspace',
    },
    {
      id: 'n_5',
      title: 'Submission received — Competitor map',
      description: 'Task 3 is now under review. We will notify you.',
      timestamp: '5 days ago',
      isUnread: false,
      icon: 'inbox',
      targetPath: 'my_submissions',
    },
  ]);

  const handleMarkAllRead = () => {
    setItems((prev) => prev.map((item) => ({ ...item, isUnread: false })));
  };

  const handleItemClick = (item: NotificationItemData) => {
    setItems((prev) =>
      prev.map((i) => (i.id === item.id ? { ...i, isUnread: false } : i))
    );
    nav(item.targetPath);
  };

  const unreadCount = items.filter((i) => i.isUnread).length;

  return (
    <div className="flex flex-col w-full pb-12">
      <div className="p-space-xl max-w-5xl mx-auto w-full">
        {/* Header Block */}
        <div className="flex flex-col sm:flex-row sm:items-end justify-between gap-space-md mb-space-lg">
          <div>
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
            className={`self-start sm:self-auto inline-flex items-center gap-space-xs px-space-md py-2.5 rounded-lg font-label-md text-label-md shadow-sm transition-colors border border-outline-variant/30 ${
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
        <div className="bg-surface-container-lowest rounded-xl shadow-sm border border-outline-variant/30 overflow-hidden flex flex-col">
          {items.map((item, idx) => (
            <React.Fragment key={item.id}>
              {idx > 0 && <div className="h-[1px] bg-surface-container mx-space-md" />}
              <div
                onClick={() => handleItemClick(item)}
                className="group relative flex items-start gap-space-md p-space-md hover:bg-surface-container-low transition-colors cursor-pointer"
              >
                <div
                  className={`w-10 h-10 rounded-full flex items-center justify-center shrink-0 mt-0.5 ${
                    item.isUnread
                      ? 'bg-primary-fixed text-primary'
                      : 'bg-surface-container text-on-surface-variant'
                  }`}
                >
                  <span className="material-symbols-outlined text-[20px]">{item.icon}</span>
                </div>

                <div className="flex-1 min-w-0 pr-space-md">
                  <div className="flex items-center gap-2">
                    <span className="font-label-lg text-label-lg text-on-surface font-semibold">
                      {item.title}
                    </span>
                    {item.isUnread && (
                      <span className="w-2 h-2 rounded-full bg-primary shrink-0 animate-pulse" />
                    )}
                  </div>
                  <p className="font-body-md text-body-md text-on-surface-variant mt-0.5">
                    {item.description}
                  </p>
                </div>

                <div className="flex flex-col items-end shrink-0 pl-2">
                  <span className="font-body-sm text-body-sm text-outline">{item.timestamp}</span>
                  <span className="font-label-md text-label-md text-primary font-semibold mt-1 group-hover:underline">
                    View
                  </span>
                </div>
              </div>
            </React.Fragment>
          ))}
        </div>

        {/* Supplementary Insights Card Row */}
        <div className="mt-space-lg grid grid-cols-1 md:grid-cols-3 gap-space-md">
          <div className="bg-surface-container-lowest p-space-md rounded-xl shadow-sm border border-outline-variant/30 flex items-center gap-space-md">
            <div className="w-10 h-10 rounded-lg bg-surface-container flex items-center justify-center text-primary shrink-0">
              <span className="material-symbols-outlined text-[22px]">assignment_turned_in</span>
            </div>
            <div>
              <span className="font-body-sm text-body-sm text-on-surface-variant font-medium">
                Completed Reviews
              </span>
              <p className="font-headline-sm text-headline-sm text-on-surface font-bold">14 Tasks</p>
            </div>
          </div>

          <div className="bg-surface-container-lowest p-space-md rounded-xl shadow-sm border border-outline-variant/30 flex items-center gap-space-md">
            <div className="w-10 h-10 rounded-lg bg-surface-container flex items-center justify-center text-secondary shrink-0">
              <span className="material-symbols-outlined text-[22px]">history_toggle_off</span>
            </div>
            <div>
              <span className="font-body-sm text-body-sm text-on-surface-variant font-medium">
                Average Turnaround
              </span>
              <p className="font-headline-sm text-headline-sm text-on-surface font-bold">18 Hours</p>
            </div>
          </div>

          <div className="bg-surface-container-lowest p-space-md rounded-xl shadow-sm border border-outline-variant/30 flex items-center gap-space-md">
            <div className="w-10 h-10 rounded-lg bg-surface-container flex items-center justify-center text-primary-container shrink-0">
              <span className="material-symbols-outlined text-[22px]">verified</span>
            </div>
            <div>
              <span className="font-body-sm text-body-sm text-on-surface-variant font-medium">
                Credentials Earned
              </span>
              <p className="font-headline-sm text-headline-sm text-on-surface font-bold">3 Certified</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  );
};

export default NotificationsPage;


