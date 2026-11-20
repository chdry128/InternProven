import { Link } from '@inertiajs/react';
import { Award, Briefcase, CheckCircle2, ArrowRight } from 'lucide-react';
import type { PublicSkillPassport } from '../../types/skill-passport';

export interface PassportCardProps {
  passport: PublicSkillPassport;
}

export function PassportCard({ passport }: PassportCardProps) {
  const getInitials = (name: string): string => {
    const parts = name.trim().split(/\s+/);
    if (parts.length >= 2) {
      return (parts[0][0] + parts[parts.length - 1][0]).toUpperCase();
    }
    return parts[0].substring(0, 2).toUpperCase();
  };

  const passportUrl = `/student/${passport.slug}`;

  return (
    <div className="bg-white border border-slate-200/90 rounded-2xl p-6 shadow-xs hover:shadow-md transition-all flex flex-col justify-between group">
      <div>
        {/* Avatar + Name + Verification Badge */}
        <div className="flex items-center gap-4 mb-4">
          {passport.avatar_url ? (
            <img
              src={passport.avatar_url}
              alt={passport.display_name}
              className="w-14 h-14 rounded-full object-cover border-2 border-[#187A63]/30 shrink-0"
              crossOrigin="anonymous"
            />
          ) : (
            <div className="w-14 h-14 rounded-full bg-[#142B4A] flex items-center justify-center text-white font-bold text-lg border-2 border-emerald-400 shrink-0">
              {getInitials(passport.display_name)}
            </div>
          )}

          <div className="min-w-0 flex-1">
            <h3 className="font-bold text-[#142B4A] text-lg leading-tight truncate">
              {passport.display_name}
            </h3>
            <p className="text-xs text-[#187A63] font-semibold flex items-center gap-1 mt-0.5">
              <CheckCircle2 className="w-3.5 h-3.5" />
              <span>Verified by InternProven</span>
            </p>
          </div>
        </div>

        {/* Bio (optional) */}
        {passport.bio && (
          <p className="text-slate-600 text-sm mb-4 line-clamp-2 italic leading-relaxed">
            &ldquo;{passport.bio}&rdquo;
          </p>
        )}

        {/* Top Skills (max 3) */}
        {passport.skills && passport.skills.length > 0 && (
          <div className="mb-4">
            <p className="text-[11px] text-slate-400 uppercase font-bold tracking-wider mb-2">
              Top Skills
            </p>
            <div className="flex flex-wrap gap-1.5">
              {passport.skills.slice(0, 3).map((skill) => (
                <span
                  key={skill.name}
                  className="px-2.5 py-1 bg-emerald-50 text-[#187A63] border border-emerald-200/70 text-xs rounded-lg font-semibold"
                >
                  {skill.name}
                </span>
              ))}
            </div>
          </div>
        )}
      </div>

      <div>
        {/* Stats */}
        <div className="flex items-center gap-4 text-xs font-semibold text-slate-600 mb-4 pt-3 pb-3 border-t border-b border-slate-100">
          <span className="flex items-center gap-1.5">
            <Award className="w-4 h-4 text-[#187A63]" />
            {passport.stats?.certificates_count ?? passport.certificates?.length ?? 0} certificates
          </span>
          <span className="flex items-center gap-1.5">
            <Briefcase className="w-4 h-4 text-[#142B4A]" />
            {passport.stats?.projects_count ?? passport.projects?.length ?? 0} projects
          </span>
        </div>

        {/* View Passport Link */}
        <Link
          href={passportUrl}
          className="text-[#187A63] group-hover:text-[#13614F] text-sm font-bold flex items-center gap-1.5 transition-colors"
        >
          <span>View Passport</span>
          <ArrowRight className="w-4 h-4 transition-transform group-hover:translate-x-1" />
        </Link>
      </div>
    </div>
  );
}

