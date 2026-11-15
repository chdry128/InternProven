import React from 'react';
import { FileText } from 'lucide-react';

interface BioEditorProps {
  bio: string;
  onChange: (newBio: string) => void;
}

export const BioEditor: React.FC<BioEditorProps> = ({ bio, onChange }) => {
  const maxLength = 500;
  const currentLength = (bio || '').length;
  const isOverLimit = currentLength > maxLength;

  return (
    <div className="bg-white rounded-2xl p-5 sm:p-6 border border-slate-200/90 shadow-2xs flex flex-col gap-3">
      <div className="flex items-center justify-between">
        <label
          htmlFor="passport-bio-textarea"
          className="text-xs font-bold text-[#142B4A] uppercase tracking-wider flex items-center gap-1.5"
        >
          <FileText className="w-4 h-4 text-[#187A63]" />
          Professional Bio / Headline
        </label>

        <span
          className={`text-xs font-mono font-semibold ${
            isOverLimit ? 'text-rose-600' : 'text-slate-400'
          }`}
        >
          {currentLength} / {maxLength}
        </span>
      </div>

      <div className="flex flex-col gap-1.5">
        <textarea
          id="passport-bio-textarea"
          rows={3}
          value={bio || ''}
          onChange={(e) => onChange(e.target.value)}
          placeholder="e.g. Junior Web Development Intern passionate about building accessible web interfaces and financial dashboards."
          className={`w-full p-3.5 text-xs sm:text-sm text-slate-800 bg-slate-50 border rounded-xl focus:bg-white focus:outline-hidden focus:ring-2 transition-all leading-relaxed ${
            isOverLimit
              ? 'border-rose-400 focus:ring-rose-400'
              : 'border-slate-300 focus:ring-[#187A63]'
          }`}
        />

        <p className="text-xs text-slate-500">
          A short headline or summary shown prominently at the top of your public Skill Passport.
        </p>
      </div>
    </div>
  );
};

