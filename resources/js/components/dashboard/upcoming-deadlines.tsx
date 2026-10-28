import React from 'react';

export interface DeadlineItem {
  id: string;
  title: string;
  dueDate: string;
  daysLeftText: string;
  isUrgent?: boolean;
}

export interface UpcomingDeadlinesProps {
  deadlines: DeadlineItem[];
  onSelectDeadline?: (id: string) => void;
}

export const UpcomingDeadlines: React.FC<UpcomingDeadlinesProps> = ({
  deadlines,
  onSelectDeadline,
}) => {
  return (
    <div className="rounded-xl bg-surface-container-lowest p-space-lg shadow-sm border border-outline-variant/30 flex flex-col gap-3.5">
      <div className="flex items-center justify-between mb-1">
        <h2 className="font-headline-sm text-headline-sm text-on-surface font-semibold">
          Upcoming deadlines
        </h2>
        <span className="material-symbols-outlined text-[20px] text-secondary">
          calendar_today
        </span>
      </div>

      {deadlines.map((item) => (
        <div
          key={item.id}
          onClick={() => onSelectDeadline && onSelectDeadline(item.id)}
          className={`p-3.5 rounded-lg flex items-start gap-3 transition-colors ${
            item.isUrgent
              ? 'bg-tertiary-fixed/40 hover:bg-tertiary-fixed/60 cursor-pointer'
              : 'bg-surface-container-low hover:bg-surface-container cursor-pointer'
          }`}
        >
          <span
            className={`material-symbols-outlined text-[20px] mt-0.5 ${
              item.isUrgent ? 'text-tertiary' : 'text-secondary'
            }`}
          >
            {item.isUrgent ? 'schedule' : 'description'}
          </span>
          <div className="flex flex-col">
            <span className="font-label-lg text-label-lg text-on-surface font-semibold">
              {item.title}
            </span>
            <span
              className={`font-body-sm text-body-sm ${
                item.isUrgent ? 'text-tertiary font-medium' : 'text-secondary'
              }`}
            >
              {item.dueDate} · {item.daysLeftText}
            </span>
          </div>
        </div>
      ))}
    </div>
  );
};
