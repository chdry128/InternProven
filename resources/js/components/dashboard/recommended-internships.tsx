import React from 'react';
import { InternshipProgram } from '../../types/internship';

export interface RecommendedInternshipsProps {
  programs: InternshipProgram[];
  onViewAll: () => void;
  onSelectProgram: (slug: string) => void;
}

export const RecommendedInternships: React.FC<RecommendedInternshipsProps> = ({
  programs,
  onViewAll,
  onSelectProgram,
}) => {
  const getDisciplineIcon = (discipline: string = '') => {
    const d = (discipline || '').toLowerCase().trim();
    if (d.includes('cyber') || d.includes('security')) return 'security';
    if (d.includes('finance') || d.includes('commerce') || d.includes('account')) return 'insights';
    if (d.includes('market') || d.includes('content') || d.includes('campaign')) return 'campaign';
    if (d.includes('data') || d.includes('ai')) return 'database';
    if (d.includes('science') || d.includes('bio')) return 'science';
    if (d.includes('business') || d.includes('strategy')) return 'business_center';
    return 'code';
  };

  return (
    <div className="flex flex-col gap-space-sm pt-2">
      <div className="flex items-center justify-between">
        <h2 className="font-headline-sm text-headline-sm text-on-surface font-semibold">
          Recommended internships
        </h2>
        <button
          type="button"
          onClick={onViewAll}
          className="font-label-md text-label-md text-primary hover:text-primary-container font-semibold transition-colors cursor-pointer"
        >
          View all
        </button>
      </div>

      <div className="grid grid-cols-1 md:grid-cols-3 gap-space-md pt-2">
        {programs.map((prog) => (
          <div
            key={prog.id}
            className="rounded-xl bg-surface-container-lowest p-space-md shadow-sm border border-outline-variant/30 flex flex-col justify-between hover:shadow-md transition-shadow group"
          >
            <div className="flex flex-col">
              <div className="w-10 h-10 rounded-lg bg-surface-container flex items-center justify-center text-primary mb-3.5">
                <span className="material-symbols-outlined text-[20px]">
                  {getDisciplineIcon(prog.discipline)}
                </span>
              </div>
              <span className="font-label-sm text-label-sm text-secondary uppercase tracking-wider mb-1">
                {prog.discipline}
              </span>
              <h3 className="font-label-lg text-label-lg text-on-surface font-semibold line-clamp-2 group-hover:text-primary transition-colors">
                {prog.title}
              </h3>
              <p className="font-body-sm text-body-sm text-on-surface-variant mt-1.5">
                {prog.totalTasks} tasks · {prog.level}
              </p>
            </div>
            <button
              type="button"
              onClick={() => onSelectProgram(prog.slug)}
              className="mt-5 w-full py-2 px-3 rounded-lg bg-surface-container-low hover:bg-surface-container text-on-surface font-label-md text-label-md text-center transition-colors cursor-pointer"
            >
              View internship
            </button>
          </div>
        ))}
      </div>
    </div>
  );
};
