import React from 'react';
import { InternshipTask } from '../../types/task';

export interface NextTaskCardProps {
  task: InternshipTask;
  onStartTask: (taskId: string) => void;
}

export const NextTaskCard: React.FC<NextTaskCardProps> = ({ task, onStartTask }) => {
  return (
    <div className="rounded-xl bg-surface-container-lowest p-space-lg shadow-sm border border-outline-variant/30 flex flex-col gap-4">
      <div className="flex items-center justify-between">
        <span className="font-label-md text-label-md uppercase tracking-wider text-secondary font-semibold">
          Your next task
        </span>
        <span className="px-2.5 py-0.5 rounded-full bg-tertiary-fixed text-on-tertiary-fixed-variant font-label-sm text-label-sm font-medium">
          {task.dueInDays ? `Due in ${task.dueInDays} days` : 'Upcoming'}
        </span>
      </div>

      <div className="flex flex-col md:flex-row md:items-center justify-between gap-4 pt-1">
        <div className="flex items-start gap-3.5">
          <div className="w-10 h-10 rounded-lg bg-surface-container flex items-center justify-center text-primary shrink-0">
            <span className="material-symbols-outlined text-[22px]">space_dashboard</span>
          </div>
          <div className="space-y-1 max-w-xl">
            <h3 className="font-headline-sm text-headline-sm text-on-surface font-semibold">
              {task.title}
            </h3>
            <p className="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
              {task.shortDescription}
            </p>
          </div>
        </div>

        <div className="flex items-center self-start md:self-center shrink-0">
          <button
            type="button"
            onClick={() => onStartTask(task.id)}
            className="px-5 py-2.5 rounded-lg bg-primary-container text-on-primary hover:bg-primary font-label-lg text-label-lg transition-colors shadow-sm cursor-pointer"
          >
            Start task
          </button>
        </div>
      </div>

      {/* Task Metadata Badges Footer */}
      <div className="flex flex-wrap items-center gap-y-2 gap-x-4 pt-3 text-secondary font-label-sm text-label-sm bg-surface-container-low/50 -mx-space-lg -mb-space-lg px-space-lg py-2.5 rounded-b-xl border-t border-outline-variant/15">
        <div className="flex items-center gap-1.5">
          <span className="material-symbols-outlined text-[16px]">terminal</span>
          <span>GitHub / Project</span>
        </div>
        <span className="text-outline-variant">•</span>
        <div className="flex items-center gap-1.5">
          <span className="material-symbols-outlined text-[16px]">schedule</span>
          <span>{task.estimatedHours}</span>
        </div>
        <span className="text-outline-variant">•</span>
        <div className="flex items-center gap-1.5">
          <span className="material-symbols-outlined text-[16px]">checklist</span>
          <span>{task.deliverables.length} deliverables · Rubric attached</span>
        </div>
      </div>
    </div>
  );
};
