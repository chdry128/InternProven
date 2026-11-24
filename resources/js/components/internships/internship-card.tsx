import React from 'react';
import { InternshipProgram } from '../../types/internship';

export interface InternshipCardProps {
  program: InternshipProgram;
  onSelect: (slug: string) => void;
  onContinue?: (slug: string) => void;
}

export const InternshipCard: React.FC<InternshipCardProps> = ({
  program,
  onSelect,
  onContinue,
}) => {
  const getDisciplineIcon = (discipline: string = '') => {
    const d = (discipline || '').toLowerCase().trim();
    if (d.includes('tech') || d.includes('dev') || d.includes('code')) return 'code';
    if (d.includes('cyber') || d.includes('security')) return 'shield';
    if (d.includes('business') || d.includes('strategy')) return 'business_center';
    if (d.includes('finance') || d.includes('commerce') || d.includes('account') || d.includes('calculate')) return 'calculate';
    if (d.includes('market') || d.includes('content') || d.includes('campaign')) return 'campaign';
    if (d.includes('data') || d.includes('ai') || d.includes('chart')) return 'bar_chart';
    if (d.includes('science') || d.includes('bio') || d.includes('environment')) return 'science';
    return 'work';
  };

  const isEnrolled = program.status === 'enrolled';
  const isInProgress = program.status === 'in_progress';
  const isJunior = (program.academicTier || program.academic_tier) === 'junior';
  const targetAudience = program.targetAudience || program.target_audience;

  return (
    <div className="bg-surface-container-lowest rounded-xl p-space-lg flex flex-col justify-between shadow-sm hover:shadow-md transition-shadow border border-outline-variant/30">
      <div>
        {/* Top Header: Icon and Status Badge */}
        <div className="flex items-start justify-between mb-4">
          <div
            className={`w-12 h-12 rounded-xl bg-surface-container-low flex items-center justify-center shrink-0 ${
              isJunior
                ? 'text-emerald-700 bg-emerald-50'
                : isEnrolled || isInProgress
                ? 'text-primary'
                : 'text-secondary'
            }`}
          >
            <span className="material-symbols-outlined text-[24px] select-none" style={{ textTransform: 'none' }}>
              {getDisciplineIcon(program.discipline)}
            </span>
          </div>

          <div className="flex items-center gap-1.5 flex-wrap justify-end">
            {isJunior && (
              <span className="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-900 border border-emerald-300">
                <span className="material-symbols-outlined text-[13px]">school</span>
                InternProven Junior
              </span>
            )}

            {(() => {
              const fee = Number(program.enrollmentFee ?? program.enrollment_fee ?? 0);
              const isFreeProgram = fee <= 0;
              return !isFreeProgram ? (
                <span className="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-indigo-50 text-indigo-700 border border-indigo-200">
                  {program.currency || 'NPR'} {fee.toLocaleString()}
                </span>
              ) : (
                <span className="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                  Free
                </span>
              );
            })()}

            {isEnrolled && (
              <span className="inline-flex items-center px-3 py-0.5 rounded-full text-label-sm font-label-sm bg-primary-fixed/50 text-on-primary-fixed-variant font-medium">
                Enrolled
              </span>
            )}
            {isInProgress && (
              <span className="inline-flex items-center px-3 py-0.5 rounded-full text-label-sm font-label-sm bg-primary-fixed/50 text-on-primary-fixed-variant font-medium">
                Continue
              </span>
            )}
            {!isEnrolled && !isInProgress && (
              <span className="inline-flex items-center px-3 py-0.5 rounded-full text-label-sm font-label-sm bg-surface-container-low text-secondary font-medium">
                Open
              </span>
            )}
          </div>
        </div>

        {/* Discipline & Title */}
        <div className="flex items-center gap-2 mb-1 flex-wrap">
          <span className="text-primary font-label-sm text-label-sm tracking-wide font-semibold">
            {program.discipline}
          </span>
          {targetAudience && (
            <span className="text-xs text-slate-500 font-medium">· {targetAudience}</span>
          )}
        </div>
        <h3 className="font-headline-sm text-headline-sm text-on-surface mb-2 tracking-tight line-clamp-1 font-semibold">
          {program.title}
        </h3>
        <p className="font-body-md text-body-md text-on-surface-variant line-clamp-2 mb-4 leading-relaxed">
          {program.description}
        </p>
      </div>

      <div>
        {/* Metadata Footer */}
        <div className="flex items-center gap-1.5 text-secondary font-label-sm text-label-sm mb-5">
          <span>{program.totalTasks} tasks</span>
          <span>·</span>
          <span>{program.estimatedDuration}</span>
          <span>·</span>
          <span>{program.level}</span>
        </div>

        {/* Action Button */}
        {isEnrolled ? (
          <button
            type="button"
            disabled
            className="w-full py-2.5 px-4 rounded-lg bg-surface-container-low text-secondary font-label-lg text-label-lg cursor-not-allowed text-center transition-colors font-semibold"
          >
            Enrolled
          </button>
        ) : isInProgress ? (
          <button
            type="button"
            onClick={() => (onContinue ? onContinue(program.slug) : onSelect(program.slug))}
            className="w-full py-2.5 px-4 rounded-lg bg-surface-container-lowest text-primary hover:bg-surface-container-low font-label-lg text-label-lg shadow-sm border border-outline-variant/30 transition-colors text-center font-semibold cursor-pointer"
          >
            Continue
          </button>
        ) : (
          <button
            type="button"
            onClick={() => onSelect(program.slug)}
            className="w-full py-2.5 px-4 rounded-lg bg-primary text-on-primary hover:bg-primary-container font-label-lg text-label-lg transition-colors text-center shadow-sm font-semibold cursor-pointer"
          >
            View internship
          </button>
        )}
      </div>
    </div>
  );
};
