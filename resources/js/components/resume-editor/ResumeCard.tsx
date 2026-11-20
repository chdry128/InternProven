import React from 'react';
import { Link } from '@inertiajs/react';
import { Edit3, Download, Trash2, Clock, Layers, Sparkles } from 'lucide-react';
import { trackEvent } from '../../lib/analytics';
import type { ResumeListItem } from '../../types/resume';

interface ResumeCardProps {
  resume: ResumeListItem;
  onDelete: (resume: ResumeListItem) => void;
}

export const ResumeCard: React.FC<ResumeCardProps> = ({ resume, onDelete }) => {
  // Format relative date or clean fallback
  const formatUpdatedDate = (isoString?: string) => {
    if (!isoString) return 'Recently';
    const date = new Date(isoString);
    if (isNaN(date.getTime())) return 'Recently';

    const now = new Date();
    const diffMs = now.getTime() - date.getTime();
    const diffHours = Math.floor(diffMs / (1000 * 60 * 60));
    const diffDays = Math.floor(diffHours / 24);

    if (diffHours < 1) return 'Just now';
    if (diffHours < 24) return `${diffHours} hour${diffHours > 1 ? 's' : ''} ago`;
    if (diffDays === 1) return 'Yesterday';
    if (diffDays < 30) return `${diffDays} days ago`;
    return date.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
  };

  // Build section summary text
  const summary = resume.sections_summary;
  const summaryParts: string[] = [];
  if (summary) {
    if (summary.education_count > 0) summaryParts.push(`${summary.education_count} education`);
    if (summary.experience_count > 0) summaryParts.push(`${summary.experience_count} experience`);
    if (summary.skills_count > 0) summaryParts.push(`${summary.skills_count} skills`);
    if (summary.projects_count > 0) summaryParts.push(`${summary.projects_count} projects`);
    if (summary.certifications_count > 0) summaryParts.push(`${summary.certifications_count} certs`);
  }
  const summaryString = summaryParts.length > 0 ? summaryParts.join(' · ') : 'Empty resume — ready for editing';

  // Template badge styling
  const templateBadgeStyles: Record<string, string> = {
    modern: 'bg-emerald-50 text-emerald-800 border-emerald-200',
    classic: 'bg-indigo-50 text-indigo-800 border-indigo-200',
    minimal: 'bg-slate-100 text-slate-800 border-slate-200',
  };

  return (
    <div className="bg-white rounded-2xl border border-slate-200 p-5 sm:p-6 shadow-xs hover:shadow-md hover:border-slate-300 transition-all flex flex-col justify-between gap-4">
      {/* Top Header & Metadata */}
      <div>
        <div className="flex flex-wrap items-center justify-between gap-2 mb-2">
          <span
            className={`inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold border capitalize ${
              templateBadgeStyles[resume.template] || 'bg-slate-50 text-slate-700 border-slate-200'
            }`}
          >
            <Layers className="w-3 h-3" />
            {resume.template} Template
          </span>

          <div className="flex items-center gap-1 text-xs text-slate-500 font-medium">
            <Clock className="w-3.5 h-3.5 text-slate-400" />
            <span>Updated {formatUpdatedDate(resume.updated_at)}</span>
          </div>
        </div>

        <h3 className="text-lg font-bold text-[#142B4A] tracking-tight group-hover:text-[#187A63] transition-colors mb-1.5">
          {resume.title}
        </h3>

        <p className="text-xs sm:text-sm text-slate-500 line-clamp-1">
          {summaryString}
        </p>

        <div className="flex flex-wrap items-center gap-2 mt-2">
          {resume.last_auto_fill_at && (
            <div className="inline-flex items-center gap-1 text-[11px] text-[#187A63] font-medium bg-[#187A63]/5 px-2 py-0.5 rounded-md">
              <Sparkles className="w-3 h-3" />
              <span>Synced with InternProven</span>
            </div>
          )}
          {Boolean(resume.download_count && resume.download_count > 0) && (
            <span className="text-xs text-slate-500">
              Downloaded {resume.download_count} time{resume.download_count === 1 ? '' : 's'}
            </span>
          )}
        </div>
      </div>

      {/* Actions */}
      <div className="pt-4 border-t border-slate-100 flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-2.5">
        <div className="flex items-center gap-2">
          {/* Edit Button */}
          <Link
            href={`/resume/${resume.id}/edit`}
            className="flex-1 sm:flex-initial inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl bg-[#187A63] hover:bg-[#13614F] text-white text-xs sm:text-sm font-bold shadow-xs hover:shadow-sm transition-all min-h-[44px] cursor-pointer"
          >
            <Edit3 className="w-4 h-4" />
            <span>Edit Resume</span>
          </Link>

          {/* Download PDF Button */}
          <a
            href={`/resume/${resume.id}/download?template=${resume.template}`}
            onClick={() => trackEvent('resume_downloaded', { template: resume.template })}
            className="flex-1 sm:flex-initial inline-flex items-center justify-center gap-1.5 px-3.5 py-2.5 rounded-xl border border-slate-200 hover:border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-xs sm:text-sm font-semibold shadow-2xs hover:shadow-xs transition-all min-h-[44px] cursor-pointer"
            title="Download Resume as PDF"
          >
            <Download className="w-4 h-4 text-[#187A63]" />
            <span>Download PDF</span>
          </a>
        </div>

        {/* Delete Button */}
        <button
          type="button"
          onClick={() => onDelete(resume)}
          className="inline-flex items-center justify-center gap-1 px-3 py-2 rounded-xl text-rose-600 hover:text-rose-700 hover:bg-rose-50 text-xs font-semibold transition-colors min-h-[44px] cursor-pointer"
          aria-label={`Delete resume ${resume.title}`}
        >
          <Trash2 className="w-4 h-4" />
          <span>Delete</span>
        </button>
      </div>
    </div>
  );
};

