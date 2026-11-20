import React from 'react';
import { ArrowRight } from 'lucide-react';
import { Link } from '@inertiajs/react';

export const PassportFooter: React.FC = () => {
  return (
    <footer className="mt-8 bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/90 shadow-2xs text-center flex flex-col items-center gap-4">
      <div className="w-10 h-10 rounded-2xl bg-[#142B4A] flex items-center justify-center text-white shadow-2xs">
        <span className="material-symbols-outlined text-[22px]">school</span>
      </div>

      <div className="max-w-md">
        <h3 className="text-base font-bold text-[#142B4A]">
          Verified by InternProven Platform
        </h3>
        <p className="text-xs text-slate-500 mt-1 leading-relaxed">
          This Skill Passport serves as an official verifiable record of completed industry-standard practical milestones and earned competencies.
        </p>
      </div>

      <div className="flex flex-wrap items-center justify-center gap-4 pt-2 border-t border-slate-100 text-xs font-semibold">
        <Link
          href="/"
          className="text-slate-600 hover:text-[#142B4A] transition-colors"
        >
          InternProven Homepage
        </Link>
        <span className="text-slate-300">•</span>
        <Link
          href="/internships"
          className="text-slate-600 hover:text-[#142B4A] transition-colors"
        >
          Explore Internships
        </Link>
        <span className="text-slate-300">•</span>
        <Link
          href="/verify/PW-2026-BIZ-89421"
          className="text-[#187A63] hover:text-[#13614F] inline-flex items-center gap-1 transition-colors"
        >
          Verify a Certificate <ArrowRight className="w-3 h-3" />
        </Link>
      </div>
    </footer>
  );
};
