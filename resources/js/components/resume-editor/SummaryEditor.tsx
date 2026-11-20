import React from 'react';
import { AlignLeft } from 'lucide-react';

interface SummaryEditorProps {
  summary: string | null;
  onChange: (updated: string) => void;
}

export const SummaryEditor: React.FC<SummaryEditorProps> = ({ summary, onChange }) => {
  const current = summary || '';
  const isOverLimit = current.length > 2000;

  return (
    <div className="space-y-2">
      <div className="flex items-center justify-between">
        <label
          htmlFor="resume-summary"
          className="text-xs font-bold uppercase tracking-wider text-slate-700 flex items-center gap-1.5"
        >
          <AlignLeft className="w-3.5 h-3.5 text-slate-400" />
          <span>Professional Summary</span>
        </label>
        <span
          className={`text-xs font-mono font-medium ${
            isOverLimit ? 'text-rose-600 font-bold' : 'text-slate-400'
          }`}
        >
          {current.length} / 2000
        </span>
      </div>

      <textarea
        id="resume-summary"
        rows={6}
        maxLength={2000}
        value={current}
        onChange={(e) => onChange(e.target.value)}
        placeholder="A 2-3 sentence overview of your background, core strengths, and what you aim to achieve. E.g., Dynamic Full-Stack Developer with hands-on experience in building scalable Laravel and React applications through InternProven practical internships..."
        className={`w-full p-3.5 rounded-xl border text-sm leading-relaxed transition-all focus:outline-hidden focus:ring-2 focus:ring-[#187A63] ${
          isOverLimit
            ? 'border-rose-400 bg-rose-50/20 text-rose-900 focus:ring-rose-500'
            : 'border-slate-300 bg-white text-slate-900 focus:border-[#187A63]'
        }`}
      />

      <p className="text-xs text-slate-500 leading-normal">
        A concise 2-3 sentence overview of your skills and experience. Leave blank to omit the summary section on your resume.
      </p>
    </div>
  );
};

