import React, { useEffect, useState } from 'react';
import { InternshipProgram } from '../../types/internship';

export interface DashboardHeroCardProps {
  program: InternshipProgram;
  onContinue: () => void;
  onViewDetails: () => void;
}

export const DashboardHeroCard: React.FC<DashboardHeroCardProps> = ({
  program,
  onContinue,
  onViewDetails,
}) => {
  const [animatedWidth, setAnimatedWidth] = useState(0);

  useEffect(() => {
    const timer = setTimeout(() => {
      setAnimatedWidth(program.progressPercent);
    }, 150);
    return () => clearTimeout(timer);
  }, [program.progressPercent]);

  return (
    <div className="relative overflow-hidden rounded-xl bg-inverse-surface text-inverse-on-surface p-space-lg shadow-md transition-all">
      {/* Ambient decorative backdrop pattern */}
      <div className="absolute -right-12 -top-12 w-64 h-64 rounded-full bg-primary-fixed/5 blur-3xl pointer-events-none" />

      <div className="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div className="flex-1 min-w-0">
          <div className="flex items-center gap-2 text-primary-fixed font-label-sm text-label-sm uppercase tracking-wider mb-2">
            <span className="material-symbols-outlined text-[16px] text-primary-fixed">
              play_circle
            </span>
            <span>Continue your journey</span>
            <span className="text-secondary/60">·</span>
            <span className="text-secondary-fixed-dim normal-case">{program.discipline}</span>
          </div>

          <h2 className="font-headline-md text-headline-md text-surface-container-lowest tracking-tight truncate">
            {program.title}
          </h2>

          <p className="font-body-sm text-body-sm text-surface-container-high mt-1 mb-5">
            {program.completedTasks} of {program.totalTasks} tasks completed ·{' '}
            <span className="text-surface-bright font-medium">
              Next: {program.nextTaskTitle?.replace(/^Task \d+ — /, '') || 'Next assignment'}
            </span>
          </p>

          {/* Progress Meter */}
          <div className="w-full max-w-md bg-secondary/30 h-2 rounded-full overflow-hidden mb-6">
            <div
              className="bg-primary-fixed h-full rounded-full transition-all duration-700 ease-out"
              style={{ width: `${animatedWidth}%` }}
            />
          </div>

          {/* Action buttons */}
          <div className="flex flex-wrap items-center gap-3">
            <button
              type="button"
              onClick={onContinue}
              className="px-5 py-2.5 rounded-lg bg-surface-container-lowest text-on-surface font-label-lg text-label-lg hover:bg-surface-container-low transition-colors shadow-sm cursor-pointer"
            >
              Continue internship
            </button>
            <button
              type="button"
              onClick={onViewDetails}
              className="px-4 py-2.5 rounded-lg text-surface-container-high hover:text-surface-container-lowest hover:bg-surface-container-high/10 font-label-md text-label-md underline underline-offset-4 transition-colors cursor-pointer"
            >
              View details
            </button>
          </div>
        </div>

        {/* Dynamic Graphic Box Matching Program Discipline */}
        <div className="hidden sm:flex flex-col w-56 bg-[#0d1d2f] rounded-lg p-3.5 shadow-sm text-surface-container-low select-none shrink-0 border border-slate-700/40">
          <div className="flex items-center gap-1.5 mb-3">
            <div className="w-2.5 h-2.5 rounded-full bg-error/70" />
            <div className="w-2.5 h-2.5 rounded-full bg-tertiary-fixed-dim/70" />
            <div className="w-2.5 h-2.5 rounded-full bg-primary-fixed/70" />
          </div>

          {program.discipline?.toLowerCase().includes('cyber') || program.title?.toLowerCase().includes('cyber') ? (
            <>
              <div className="font-mono text-xs text-primary-fixed/90 mb-1">
                $ sec-audit --network
              </div>
              <div className="font-mono text-[11px] text-surface-container-high mb-2">
                Status: Encrypted (TLS 1.3)
              </div>
              <div className="flex items-center gap-1.5 mt-auto pt-2">
                <span className="material-symbols-outlined text-[16px] text-primary-fixed">verified_user</span>
                <span className="text-[11px] font-semibold text-primary-fixed">Shield Active</span>
              </div>
            </>
          ) : program.discipline?.toLowerCase().includes('finance') || program.discipline?.toLowerCase().includes('data') || program.title?.toLowerCase().includes('excel') ? (
            <>
              <div className="font-mono text-xs text-primary-fixed/90 mb-1">
                SELECT * FROM metrics
              </div>
              <div className="font-mono text-[11px] text-surface-container-high mb-2">
                Total Variance: ±0.00%
              </div>
              <div className="flex items-center gap-1.5 mt-auto pt-2">
                <span className="material-symbols-outlined text-[16px] text-tertiary-fixed">table_chart</span>
                <span className="text-[11px] font-semibold text-tertiary-fixed">Validated Ledger</span>
              </div>
            </>
          ) : program.discipline?.toLowerCase().includes('market') || program.discipline?.toLowerCase().includes('business') ? (
            <>
              <div className="font-mono text-xs text-primary-fixed/90 mb-1">
                Campaign: Target Cohort
              </div>
              <div className="font-mono text-[11px] text-surface-container-high mb-2">
                Conversion CTR: 4.82%
              </div>
              <div className="flex items-center gap-1.5 mt-auto pt-2">
                <span className="material-symbols-outlined text-[16px] text-primary-fixed">insights</span>
                <span className="text-[11px] font-semibold text-primary-fixed">Audit Complete</span>
              </div>
            </>
          ) : (
            <>
              <div className="font-mono text-label-sm text-primary-fixed/90 mb-2">
                &lt;section class="hero"&gt;
              </div>
              <div className="w-24 h-2 rounded bg-secondary/40 mb-3" />
              <div className="flex items-center gap-2 mt-auto pt-2">
                <div className="h-6 w-14 rounded bg-surface-container-lowest text-[10px] text-on-surface font-bold flex items-center justify-center">
                  CTA
                </div>
                <div className="h-6 w-14 rounded bg-secondary/30" />
              </div>
            </>
          )}
        </div>
      </div>
    </div>
  );
};
