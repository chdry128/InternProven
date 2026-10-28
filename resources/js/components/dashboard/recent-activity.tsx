import React from 'react';
import { StudentNotification } from '../../types/notification';

export interface RecentActivityProps {
  activities: StudentNotification[];
  onViewAll: () => void;
  onSelectActivity: (linkPath?: string) => void;
}

export const RecentActivity: React.FC<RecentActivityProps> = ({
  activities,
  onViewAll,
  onSelectActivity,
}) => {
  const getActivityIcon = (type: string) => {
    switch (type) {
      case 'submission_approved':
        return {
          icon: 'check_circle',
          bgClass: 'bg-primary-fixed/40',
          textClass: 'text-primary',
        };
      case 'revision_requested':
        return {
          icon: 'rate_review',
          bgClass: 'bg-tertiary-fixed/50',
          textClass: 'text-tertiary',
        };
      case 'certificate_issued':
        return {
          icon: 'workspace_premium',
          bgClass: 'bg-secondary-fixed',
          textClass: 'text-secondary',
        };
      default:
        return {
          icon: 'notifications',
          bgClass: 'bg-surface-container',
          textClass: 'text-secondary',
        };
    }
  };

  return (
    <div className="rounded-xl bg-surface-container-lowest p-space-lg shadow-sm border border-outline-variant/30 flex flex-col gap-3">
      <div className="flex items-center justify-between mb-1">
        <h2 className="font-headline-sm text-headline-sm text-on-surface font-semibold">
          Recent activity
        </h2>
        <button
          type="button"
          onClick={onViewAll}
          className="font-label-md text-label-md text-primary hover:text-primary-container font-semibold transition-colors cursor-pointer"
        >
          View all
        </button>
      </div>

      <div className="flex flex-col gap-4 pt-1">
        {activities.slice(0, 3).map((activity) => {
          const config = getActivityIcon(activity.type);
          return (
            <div
              key={activity.id}
              onClick={() => onSelectActivity(activity.linkPath)}
              className="flex items-start gap-3 p-1 rounded-lg hover:bg-surface-container-low transition-colors cursor-pointer"
            >
              <div
                className={`w-8 h-8 rounded-full ${config.bgClass} flex items-center justify-center ${config.textClass} shrink-0 mt-0.5`}
              >
                <span className="material-symbols-outlined text-[18px]">
                  {config.icon}
                </span>
              </div>
              <div className="flex flex-col min-w-0">
                <span className="font-body-md text-body-md text-on-surface font-medium leading-snug truncate">
                  {activity.title}
                </span>
                <span className="font-label-sm text-label-sm text-secondary">
                  {activity.timestamp}
                </span>
              </div>
            </div>
          );
        })}
      </div>
    </div>
  );
};
