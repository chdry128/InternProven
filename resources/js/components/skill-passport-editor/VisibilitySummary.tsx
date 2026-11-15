import React from 'react';
import { Check, X, ShieldAlert } from 'lucide-react';
import type { VisibilitySettingsState } from './VisibilityToggles';

interface VisibilitySummaryProps {
  settings: VisibilitySettingsState;
  stats: {
    certificates_count: number;
    projects_count: number;
    skills_count: number;
  };
  studentName: string;
}

export const VisibilitySummary: React.FC<VisibilitySummaryProps> = ({
  settings,
  stats,
  studentName,
}) => {
  const getInitialsMask = (name: string) => {
    const parts = name.trim().split(/\s+/);
    const first = parts[0] || 'Student';
    const last = parts.length > 1 ? parts[parts.length - 1][0] + '.' : '';
    return `${first} ${last}`.trim();
  };

  const hasAnyData = stats.certificates_count > 0 || stats.projects_count > 0 || stats.skills_count > 0;

  return (
    <div className="bg-white rounded-2xl p-5 sm:p-6 border border-slate-200/90 shadow-2xs flex flex-col gap-3">
      <h3 className="text-xs font-bold text-[#142B4A] uppercase tracking-wider">
        Live Visibility Audit (What Visitors See)
      </h3>

      <div className="space-y-2 text-xs sm:text-sm pt-1">
        {/* Full Name vs Masked */}
        <div className="flex items-center gap-2">
          {settings.show_full_name ? (
            <>
              <Check className="w-4 h-4 text-emerald-600 shrink-0" />
              <span className="text-slate-800 font-medium">
                Full legal name: <strong>{studentName}</strong>
              </span>
            </>
          ) : (
            <>
              <Check className="w-4 h-4 text-emerald-600 shrink-0" />
              <span className="text-slate-800 font-medium">
                Protected display name: <strong>{getInitialsMask(studentName)}</strong>
              </span>
            </>
          )}
        </div>

        {/* Certificates */}
        <div className="flex items-center gap-2">
          {settings.show_certificates && stats.certificates_count > 0 ? (
            <>
              <Check className="w-4 h-4 text-emerald-600 shrink-0" />
              <span className="text-slate-800 font-medium">
                {stats.certificates_count} earned certificate{stats.certificates_count === 1 ? '' : 's'} visible
              </span>
            </>
          ) : (
            <>
              <X className="w-4 h-4 text-slate-400 shrink-0" />
              <span className="text-slate-400 font-medium">
                Certificates section hidden
              </span>
            </>
          )}
        </div>

        {/* Projects */}
        <div className="flex items-center gap-2">
          {settings.show_projects && stats.projects_count > 0 ? (
            <>
              <Check className="w-4 h-4 text-emerald-600 shrink-0" />
              <span className="text-slate-800 font-medium">
                {stats.projects_count} evaluated portfolio project{stats.projects_count === 1 ? '' : 's'} visible
              </span>
            </>
          ) : (
            <>
              <X className="w-4 h-4 text-slate-400 shrink-0" />
              <span className="text-slate-400 font-medium">
                Projects section hidden
              </span>
            </>
          )}
        </div>

        {/* Skills */}
        <div className="flex items-center gap-2">
          {settings.show_skills && stats.skills_count > 0 ? (
            <>
              <Check className="w-4 h-4 text-emerald-600 shrink-0" />
              <span className="text-slate-800 font-medium">
                {stats.skills_count} verified skill{stats.skills_count === 1 ? '' : 's'} visible
              </span>
            </>
          ) : (
            <>
              <X className="w-4 h-4 text-slate-400 shrink-0" />
              <span className="text-slate-400 font-medium">
                Skills section hidden
              </span>
            </>
          )}
        </div>

        {/* Education */}
        <div className="flex items-center gap-2">
          {settings.show_education ? (
            <>
              <Check className="w-4 h-4 text-emerald-600 shrink-0" />
              <span className="text-slate-800 font-medium">
                Academic institution and degree visible
              </span>
            </>
          ) : (
            <>
              <X className="w-4 h-4 text-slate-400 shrink-0" />
              <span className="text-slate-400 font-medium">
                Academic background hidden
              </span>
            </>
          )}
        </div>

        {/* Contact Links */}
        <div className="flex items-center gap-2">
          {settings.show_contact_links ? (
            <>
              <Check className="w-4 h-4 text-emerald-600 shrink-0" />
              <span className="text-slate-800 font-medium">
                Professional contact links visible
              </span>
            </>
          ) : (
            <>
              <X className="w-4 h-4 text-slate-400 shrink-0" />
              <span className="text-slate-400 font-medium">
                Contact links hidden
              </span>
            </>
          )}
        </div>
      </div>

      {!hasAnyData && (
        <div className="mt-2 p-3 bg-slate-50 border border-slate-200 rounded-xl flex items-center gap-2 text-xs text-slate-500">
          <ShieldAlert className="w-4 h-4 text-slate-400 shrink-0" />
          <span>
            Complete internship milestones and submit tasks to automatically populate your portfolio and verified skills.
          </span>
        </div>
      )}
    </div>
  );
};

