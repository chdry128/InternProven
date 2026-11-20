import { useMemo } from 'react';
import { CardQRCode } from './CardQRCode';
import type { PublicSkillPassport } from '../../types/skill-passport';
import {
  GraduationCap,
  ShieldCheck,
  Award,
  FolderGit2,
  CheckCircle2,
  Sparkles,
} from 'lucide-react';

export interface SkillCardProps {
  passport: PublicSkillPassport;
  format: 'square' | 'landscape';
}

function getInitials(name: string): string {
  if (!name) return 'PW';
  const parts = name.trim().split(/\s+/);
  if (parts.length === 1) {
    return parts[0].substring(0, 2).toUpperCase();
  }
  const first = parts[0][0] || '';
  const last = parts[parts.length - 1][0] || '';
  return (first + last).toUpperCase();
}

function formatDisplayUrl(verificationUrl: string, slug: string): string {
  if (!verificationUrl) {
    return `internproven.in/student/${slug}`;
  }
  // Try to clean up local hostnames for a professional card appearance
  try {
    const urlObj = new URL(verificationUrl);
    if (urlObj.hostname === 'localhost' || urlObj.hostname === '127.0.0.1') {
      return `internproven.in/student/${slug}`;
    }
    return `${urlObj.host}/student/${slug}`;
  } catch {
    return `internproven.in/student/${slug}`;
  }
}

export function SkillCard({ passport, format }: SkillCardProps) {
  const isSquare = format === 'square';
  const width = isSquare ? 1080 : 1200;
  const height = isSquare ? 1080 : 630;

  const initials = useMemo(() => getInitials(passport.display_name), [passport.display_name]);
  const displayUrl = useMemo(
    () => formatDisplayUrl(passport.verification_url, passport.slug),
    [passport.verification_url, passport.slug]
  );

  // Top 3-5 verified skills, sorted by certificates_count descending
  const topSkills = useMemo(() => {
    if (!passport.skills || passport.skills.length === 0) return [];
    return [...passport.skills]
      .sort((a, b) => (b.certificates_count || 0) - (a.certificates_count || 0))
      .slice(0, 5);
  }, [passport.skills]);

  const certsCount = passport.certificates?.length ?? passport.stats?.certificates_count ?? 0;
  const projectsCount = passport.projects?.length ?? passport.stats?.projects_count ?? 0;

  const hasSkills = topSkills.length > 0;
  const hasAchievements = certsCount > 0 || projectsCount > 0;

  return (
    <div
      data-skill-card-format={format}
      className="relative overflow-hidden font-sans text-white select-none box-border flex flex-col justify-between"
      style={{
        width: `${width}px`,
        height: `${height}px`,
        background: 'linear-gradient(140deg, #0D1C30 0%, #142B4A 45%, #183C66 100%)',
        padding: isSquare ? '64px' : '48px 56px',
        boxSizing: 'border-box',
      }}
    >
      {/* Background ambient lighting & radial glow */}
      <div
        className="absolute top-0 right-0 w-[550px] h-[550px] pointer-events-none rounded-full"
        style={{
          background: 'radial-gradient(circle, rgba(24, 122, 99, 0.22) 0%, rgba(20, 43, 74, 0) 70%)',
          filter: 'blur(40px)',
          transform: 'translate(20%, -20%)',
        }}
      />
      <div
        className="absolute bottom-0 left-0 w-[450px] h-[450px] pointer-events-none rounded-full"
        style={{
          background: 'radial-gradient(circle, rgba(14, 165, 233, 0.12) 0%, rgba(20, 43, 74, 0) 70%)',
          filter: 'blur(50px)',
          transform: 'translate(-20%, 20%)',
        }}
      />

      {/* Decorative subtle border outline */}
      <div
        className="absolute inset-4 rounded-3xl pointer-events-none"
        style={{
          border: '1px solid rgba(255, 255, 255, 0.08)',
          boxShadow: 'inset 0 0 40px rgba(255, 255, 255, 0.02)',
        }}
      />

      {/* ─────────────────────────────────────────────────────────────
          1. CARD HEADER: InternProven Logo (Left) + Verified Badge (Right)
         ───────────────────────────────────────────────────────────── */}
      <div className="relative z-10 flex items-center justify-between">
        {/* InternProven Brand Mark */}
        <div className="flex items-center gap-4">
          <div className="w-14 h-14 rounded-2xl bg-gradient-to-br from-[#187A63] to-[#13614F] flex items-center justify-center shadow-lg shadow-[#187A63]/30 border border-emerald-400/30">
            <GraduationCap className="w-8 h-8 text-white" />
          </div>
          <div className="flex flex-col">
            <span className="font-extrabold text-2xl tracking-wider text-white leading-tight uppercase font-mono">
              INTERNPROVEN
            </span>
            <span className="text-xs font-bold text-emerald-400 tracking-widest uppercase">
              Real Experience. Verified Skills.
            </span>
          </div>
        </div>

        {/* Verified Badge */}
        <div className="inline-flex items-center gap-2.5 px-5 py-2.5 rounded-full bg-[#187A63]/25 border border-[#187A63]/70 backdrop-blur-md shadow-md shadow-[#187A63]/10">
          <ShieldCheck className="w-5 h-5 text-emerald-400" />
          <span className="text-xs font-bold uppercase tracking-widest text-emerald-300">
            VERIFIED PASSPORT
          </span>
          <CheckCircle2 className="w-4 h-4 text-emerald-400" />
        </div>
      </div>

      {/* ─────────────────────────────────────────────────────────────
          2. CARD BODY: Layout adapts to Square vs Landscape
         ───────────────────────────────────────────────────────────── */}
      {isSquare ? (
        /* SQUARE (1080x1080) LAYOUT */
        <div className="relative z-10 flex-1 flex flex-col justify-center py-6 gap-8">
          {/* Student Profile Block */}
          <div className="flex items-center gap-7 bg-white/[0.04] p-7 rounded-3xl border border-white/10 backdrop-blur-sm">
            {/* Avatar or Initials */}
            <div className="w-28 h-28 shrink-0 rounded-2xl overflow-hidden bg-gradient-to-br from-[#187A63] to-[#0E4739] flex items-center justify-center shadow-xl border-2 border-emerald-400/40">
              {passport.avatar_url ? (
                <img
                  src={passport.avatar_url}
                  alt={passport.display_name}
                  crossOrigin="anonymous"
                  className="w-full h-full object-cover"
                />
              ) : (
                <span className="text-4xl font-extrabold text-white tracking-wider">
                  {initials}
                </span>
              )}
            </div>

            {/* Name + Title/Bio */}
            <div className="flex flex-col min-w-0 flex-1">
              <h1 className="text-4xl font-black text-white tracking-tight leading-tight truncate">
                {passport.display_name}
              </h1>
              <div className="h-1 w-20 bg-emerald-400 rounded-full my-2.5" />
              <p className="text-slate-300 text-lg line-clamp-2 leading-relaxed">
                {passport.bio || 'Verified InternProven Scholar · Hands-on Practical Experience'}
              </p>
            </div>
          </div>

          {/* Verified Skills Section (if any skills verified) */}
          {hasSkills && (
            <div className="flex flex-col gap-3">
              <div className="flex items-center gap-3">
                <span className="text-xs font-bold uppercase tracking-widest text-emerald-400 flex items-center gap-1.5">
                  <Sparkles className="w-4 h-4" /> VERIFIED COMPETENCIES
                </span>
                <div className="h-[1px] flex-1 bg-white/10" />
              </div>

              <div className="flex flex-wrap gap-3">
                {topSkills.map((skill) => (
                  <div
                    key={skill.name}
                    className="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-emerald-500/15 border border-emerald-500/30 text-emerald-200 text-base font-semibold shadow-xs"
                  >
                    <CheckCircle2 className="w-4 h-4 text-emerald-400 shrink-0" />
                    <span>{skill.name}</span>
                  </div>
                ))}
              </div>
            </div>
          )}

          {/* Achievements Stats Row (if certificates or projects visible) */}
          {hasAchievements && (
            <div className="flex flex-col gap-3">
              <div className="flex items-center gap-3">
                <span className="text-xs font-bold uppercase tracking-widest text-slate-400">
                  VERIFIED ACHIEVEMENTS
                </span>
                <div className="h-[1px] flex-1 bg-white/10" />
              </div>

              <div className="grid grid-cols-2 gap-4">
                {certsCount > 0 && (
                  <div className="flex items-center gap-4 px-5 py-3.5 rounded-2xl bg-white/[0.04] border border-white/10">
                    <div className="w-12 h-12 rounded-xl bg-emerald-500/20 flex items-center justify-center text-emerald-300 shrink-0 border border-emerald-500/30">
                      <Award className="w-6 h-6" />
                    </div>
                    <div>
                      <div className="text-2xl font-black text-white">{certsCount}</div>
                      <div className="text-xs font-medium text-slate-300 uppercase tracking-wide">
                        Certificates Verified
                      </div>
                    </div>
                  </div>
                )}

                {projectsCount > 0 && (
                  <div className="flex items-center gap-4 px-5 py-3.5 rounded-2xl bg-white/[0.04] border border-white/10">
                    <div className="w-12 h-12 rounded-xl bg-sky-500/20 flex items-center justify-center text-sky-300 shrink-0 border border-sky-500/30">
                      <FolderGit2 className="w-6 h-6" />
                    </div>
                    <div>
                      <div className="text-2xl font-black text-white">{projectsCount}</div>
                      <div className="text-xs font-medium text-slate-300 uppercase tracking-wide">
                        Projects Completed
                      </div>
                    </div>
                  </div>
                )}
              </div>
            </div>
          )}

          {/* Verification Footer Block (QR + Direct Link) */}
          <div className="flex items-center justify-between p-6 rounded-3xl bg-white/[0.05] border border-white/10 backdrop-blur-sm">
            <div className="flex items-center gap-6">
              <CardQRCode url={passport.verification_url} size={110} />
              <div className="flex flex-col justify-center">
                <span className="text-xs font-bold uppercase tracking-widest text-emerald-400">
                  VERIFY PASSPORT
                </span>
                <span className="text-xl font-bold text-white tracking-tight mt-1 font-mono">
                  {displayUrl}
                </span>
                <span className="text-xs text-slate-300 mt-1">
                  Scan QR code with your mobile camera to verify credentials
                </span>
              </div>
            </div>
          </div>
        </div>
      ) : (
        /* LANDSCAPE (1200x630) LAYOUT */
        <div className="relative z-10 flex-1 grid grid-cols-12 gap-8 items-center py-4">
          {/* Left Column (8 cols): Profile + Skills + Stats */}
          <div className="col-span-8 flex flex-col justify-center gap-4">
            {/* Student Avatar + Name + Headline */}
            <div className="flex items-center gap-5">
              <div className="w-20 h-20 shrink-0 rounded-2xl overflow-hidden bg-gradient-to-br from-[#187A63] to-[#0E4739] flex items-center justify-center shadow-lg border-2 border-emerald-400/40">
                {passport.avatar_url ? (
                  <img
                    src={passport.avatar_url}
                    alt={passport.display_name}
                    crossOrigin="anonymous"
                    className="w-full h-full object-cover"
                  />
                ) : (
                  <span className="text-3xl font-extrabold text-white tracking-wider">
                    {initials}
                  </span>
                )}
              </div>

              <div className="flex flex-col min-w-0">
                <h1 className="text-3xl font-black text-white tracking-tight leading-tight truncate">
                  {passport.display_name}
                </h1>
                <p className="text-slate-300 text-sm line-clamp-1 mt-1">
                  {passport.bio || 'Verified InternProven Scholar · Practical Internship Experience'}
                </p>
              </div>
            </div>

            {/* Top Skills Badges (if any) */}
            {hasSkills && (
              <div className="flex flex-wrap gap-2.5 pt-1">
                {topSkills.map((skill) => (
                  <div
                    key={skill.name}
                    className="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg bg-emerald-500/15 border border-emerald-500/30 text-emerald-200 text-sm font-semibold shadow-xs"
                  >
                    <CheckCircle2 className="w-3.5 h-3.5 text-emerald-400 shrink-0" />
                    <span>{skill.name}</span>
                  </div>
                ))}
              </div>
            )}

            {/* Achievements row */}
            {hasAchievements && (
              <div className="flex items-center gap-6 pt-1 text-sm font-semibold text-slate-200">
                {certsCount > 0 && (
                  <div className="flex items-center gap-2">
                    <Award className="w-4 h-4 text-emerald-400" />
                    <span>{certsCount} Certificates Verified</span>
                  </div>
                )}
                {certsCount > 0 && projectsCount > 0 && (
                  <span className="text-white/20">·</span>
                )}
                {projectsCount > 0 && (
                  <div className="flex items-center gap-2">
                    <FolderGit2 className="w-4 h-4 text-sky-400" />
                    <span>{projectsCount} Projects Completed</span>
                  </div>
                )}
              </div>
            )}
          </div>

          {/* Right Column (4 cols): QR Code + URL Verification Box */}
          <div className="col-span-4 flex flex-col items-center justify-center p-5 rounded-2xl bg-white/[0.05] border border-white/10 backdrop-blur-sm text-center">
            <CardQRCode url={passport.verification_url} size={110} />
            <div className="text-xs font-bold uppercase tracking-widest text-emerald-400 mt-3">
              SCAN TO VERIFY
            </div>
            <div className="text-xs font-medium text-slate-200 tracking-tight font-mono mt-1 break-all line-clamp-1">
              {displayUrl}
            </div>
          </div>
        </div>
      )}

      {/* ─────────────────────────────────────────────────────────────
          3. CARD FOOTER: Thin divider + Platform Attribution
         ───────────────────────────────────────────────────────────── */}
      <div className="relative z-10 pt-4 border-t border-white/10 flex items-center justify-between text-xs text-slate-400">
        <span>Issued by InternProven · Real Experience. Verified Skills.</span>
        <span className="font-mono text-slate-400">internproven.in</span>
      </div>
    </div>
  );
}

