import React from 'react';
import { ShieldCheck, Award } from 'lucide-react';
import { PassportStats } from './PassportStats';
import { PassportContactLinks } from './PassportContactLinks';

interface PassportHeroProps {
  displayName: string;
  bio: string | null;
  avatarUrl: string | null;
  stats: {
    certificates_count: number;
    projects_count: number;
    skills_count: number;
  };
  contactLinks?: {
    github?: string;
    linkedin?: string;
    portfolio?: string;
    email?: string;
  };
}

export const PassportHero: React.FC<PassportHeroProps> = ({
  displayName,
  bio,
  avatarUrl,
  stats,
  contactLinks,
}) => {
  const getInitials = (name: string): string => {
    const parts = name.trim().split(/\s+/);
    if (parts.length >= 2) {
      return (parts[0][0] + parts[parts.length - 1][0]).toUpperCase();
    }
    return (parts[0] ? parts[0].substring(0, 2) : 'ST').toUpperCase();
  };

  return (
    <div className="bg-white rounded-3xl shadow-xs border border-slate-200/90 overflow-hidden text-center flex flex-col items-center">
      {/* Decorative top accent strip */}
      <div className="w-full h-2.5 bg-gradient-to-r from-[#142B4A] via-[#187A63] to-[#142B4A]" />

      <div className="p-6 sm:p-10 w-full flex flex-col items-center">
        {/* Avatar / Monogram */}
        <div className="relative mb-4">
          {avatarUrl ? (
            <img
              src={avatarUrl}
              alt={displayName}
              width={96}
              height={96}
              loading="lazy"
              className="w-24 h-24 rounded-full object-cover shadow-xs border-4 border-slate-50"
            />
          ) : (
            <div
              className="w-24 h-24 rounded-full bg-[#142B4A] text-white flex items-center justify-center text-2xl font-black tracking-wider shadow-xs border-4 border-slate-100/80"
              aria-label={`Initials of ${displayName}`}
            >
              {getInitials(displayName)}
            </div>
          )}

          <div
            className="absolute -bottom-1 -right-1 bg-emerald-600 text-white rounded-full p-1.5 shadow-sm border-2 border-white"
            title="Verified by InternProven"
          >
            <ShieldCheck className="w-4 h-4" />
          </div>
        </div>

        {/* Display Name and Verified Pill */}
        <div className="flex flex-col items-center gap-2">
          <div className="flex items-center justify-center gap-2.5 flex-wrap">
            <h1 className="text-2xl sm:text-3xl font-extrabold text-[#142B4A] tracking-tight">
              {displayName}
            </h1>
            <span className="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold bg-[#187A63]/10 text-[#187A63] border border-[#187A63]/25">
              <ShieldCheck className="w-3.5 h-3.5 text-[#187A63]" />
              Verified Candidate
            </span>
          </div>

          {bio && (
            <p className="text-sm sm:text-base text-slate-600 max-w-xl mt-1 leading-relaxed">
              {bio}
            </p>
          )}
        </div>

        {/* Stats Row */}
        <PassportStats stats={stats} />

        {/* Contact Links Row (if enabled and present) */}
        <PassportContactLinks links={contactLinks} />

        {/* Card Trust Sub-Footer */}
        <div className="w-full pt-4 mt-2 border-t border-slate-100 flex flex-wrap items-center justify-center gap-2 text-xs font-medium text-slate-400">
          <Award className="w-3.5 h-3.5 text-[#187A63]" />
          <span>Official InternProven Skill Passport</span>
          <span>•</span>
          <span>Public Verified Candidate Record</span>
        </div>
      </div>
    </div>
  );
};

