import React from 'react';
import { GraduationCap } from 'lucide-react';

interface PassportEducationProps {
  education: {
    institution?: string;
    degree?: string;
    field?: string;
  } | null;
}

export const PassportEducation: React.FC<PassportEducationProps> = ({ education }) => {
  if (!education || (!education.institution && !education.degree)) {
    return null;
  }

  return (
    <div className="bg-white rounded-3xl p-6 sm:p-8 shadow-xs border border-slate-200/90 flex flex-col gap-4">
      <div className="border-b border-slate-100 pb-3 flex items-center gap-2">
        <GraduationCap className="w-5 h-5 text-[#187A63]" />
        <h2 className="text-lg font-bold text-[#142B4A]">
          Academic Background
        </h2>
      </div>

      <div className="p-4 rounded-2xl bg-slate-50 border border-slate-200/70 flex items-start gap-3.5">
        <div className="w-10 h-10 rounded-xl bg-white border border-slate-200 flex items-center justify-center text-[#142B4A] shrink-0 shadow-2xs">
          <GraduationCap className="w-5 h-5 text-[#187A63]" />
        </div>

        <div className="flex flex-col">
          {education.institution && (
            <h3 className="text-base font-bold text-[#142B4A]">
              {education.institution}
            </h3>
          )}
          {education.degree && (
            <p className="text-xs sm:text-sm text-slate-600 mt-0.5 font-medium">
              {education.degree}
            </p>
          )}
        </div>
      </div>
    </div>
  );
};

