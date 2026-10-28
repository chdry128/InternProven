import React from 'react';

export interface ProgressStatsProps {
  activeCount: number;
  awaitingReviewCount: number;
  needsRevisionCount: number;
  completedCount: number;
}

export const DashboardStatsGrid: React.FC<ProgressStatsProps> = ({
  activeCount,
  awaitingReviewCount,
  needsRevisionCount,
  completedCount,
}) => {
  return (
    <div className="rounded-xl bg-surface-container-lowest p-space-lg shadow-sm border border-outline-variant/30">
      <h2 className="font-headline-sm text-headline-sm text-on-surface font-semibold mb-space-md">
        My internship progress
      </h2>
      <div className="grid grid-cols-2 gap-3">
        {/* Stat 1: Active programs */}
        <div className="p-3.5 rounded-lg bg-surface-container-low flex flex-col">
          <span className="font-headline-lg text-headline-lg text-on-surface leading-none mb-1 font-semibold">
            {activeCount}
          </span>
          <span className="font-body-sm text-body-sm text-secondary">Active programs</span>
        </div>

        {/* Stat 2: Awaiting review */}
        <div className="p-3.5 rounded-lg bg-surface-container-low flex flex-col">
          <span className="font-headline-lg text-headline-lg text-on-surface leading-none mb-1 font-semibold">
            {awaitingReviewCount}
          </span>
          <span className="font-body-sm text-secondary text-body-sm">Awaiting review</span>
        </div>

        {/* Stat 3: Needs revision (Amber accented) */}
        <div className="p-3.5 rounded-lg bg-surface-container-low flex flex-col">
          <span className="font-headline-lg text-headline-lg text-tertiary-container leading-none mb-1 font-semibold">
            {needsRevisionCount}
          </span>
          <span className="font-body-sm text-body-sm text-secondary">Needs revision</span>
        </div>

        {/* Stat 4: Completed (Green accented) */}
        <div className="p-3.5 rounded-lg bg-surface-container-low flex flex-col">
          <span className="font-headline-lg text-headline-lg text-primary leading-none mb-1 font-semibold">
            {completedCount}
          </span>
          <span className="font-body-sm text-body-sm text-secondary">Completed</span>
        </div>
      </div>
    </div>
  );
};
