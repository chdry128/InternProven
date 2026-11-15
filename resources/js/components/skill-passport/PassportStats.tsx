import React from 'react';

interface PassportStatsProps {
  stats: {
    certificates_count: number;
    projects_count: number;
    skills_count: number;
  };
}

export const PassportStats: React.FC<PassportStatsProps> = ({ stats }) => {
  return (
    <div className="w-full max-w-lg mx-auto my-6 py-4 px-6 bg-slate-50 border border-slate-200/80 rounded-2xl">
      <div className="grid grid-cols-3 divide-x divide-slate-200/90 text-center">
        <div className="flex flex-col items-center px-2">
          <span className="text-xl sm:text-2xl font-black text-[#142B4A]">
            {stats.certificates_count}
          </span>
          <span className="text-[11px] sm:text-xs font-semibold text-slate-500 uppercase tracking-wider mt-0.5">
            Certificates
          </span>
        </div>

        <div className="flex flex-col items-center px-2">
          <span className="text-xl sm:text-2xl font-black text-[#142B4A]">
            {stats.projects_count}
          </span>
          <span className="text-[11px] sm:text-xs font-semibold text-slate-500 uppercase tracking-wider mt-0.5">
            Projects
          </span>
        </div>

        <div className="flex flex-col items-center px-2">
          <span className="text-xl sm:text-2xl font-black text-[#142B4A]">
            {stats.skills_count}
          </span>
          <span className="text-[11px] sm:text-xs font-semibold text-slate-500 uppercase tracking-wider mt-0.5">
            Skills
          </span>
        </div>
      </div>
    </div>
  );
};

