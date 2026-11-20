import React from 'react';
import { Award, Sparkles } from 'lucide-react';
import type { VerifiedSkill } from '../../types/skill-passport';

interface PassportSkillsProps {
  skills?: VerifiedSkill[];
}

export const PassportSkills: React.FC<PassportSkillsProps> = ({ skills }) => {
  if (!skills || skills.length === 0) {
    return null;
  }

  return (
    <div className="bg-white rounded-3xl p-6 sm:p-8 shadow-xs border border-slate-200/90 flex flex-col gap-4">
      <div className="flex items-center justify-between border-b border-slate-100 pb-4">
        <h2 className="text-lg font-bold text-[#142B4A] flex items-center gap-2">
          <Sparkles className="w-4 h-4 text-[#187A63]" />
          Verified Skills
        </h2>
        <span className="text-xs font-semibold text-slate-400">
          {skills.length} verified
        </span>
      </div>

      <div className="flex flex-wrap gap-2.5 pt-1">
        {skills.map((skill, idx) => (
          <div
            key={idx}
            className="inline-flex items-center gap-2 bg-slate-50 border border-slate-200/80 rounded-xl px-3.5 py-2 text-xs font-semibold text-slate-700 hover:border-[#187A63]/50 transition-colors shadow-2xs"
          >
            <span className="w-1.5 h-1.5 rounded-full bg-[#187A63] shrink-0" />
            <span>{skill.name}</span>
            {skill.certificates_count > 1 && (
              <span
                className="text-[10px] font-mono font-bold bg-slate-200/80 text-slate-600 px-1.5 py-0.5 rounded"
                title={`Verified by ${skill.certificates_count} certificates`}
              >
                ×{skill.certificates_count}
              </span>
            )}
          </div>
        ))}
      </div>

      <div className="pt-2 text-xs text-slate-400 flex items-center gap-1.5">
        <Award className="w-3.5 h-3.5 text-[#187A63]" />
        <span>Demonstrated & independently verified through InternProven curriculum tasks.</span>
      </div>
    </div>
  );
};

