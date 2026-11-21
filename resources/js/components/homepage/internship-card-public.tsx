import React from 'react';
import { Link } from '@inertiajs/react';
import {
  Code2,
  ShieldCheck,
  LineChart,
  Briefcase,
  BrainCircuit,
  Megaphone,
  GraduationCap,
  Clock,
  CheckCircle2,
  ArrowRight,
} from 'lucide-react';
import type { PublicInternship } from '../../types/internship';

interface InternshipCardPublicProps {
  internship: PublicInternship | any;
  compact?: boolean;
}

export const getCategoryIcon = (discipline: string = '') => {
  const normalized = discipline.toLowerCase();
  if (normalized.includes('tech') || normalized.includes('web') || normalized.includes('dev')) {
    return <Code2 className="w-5 h-5 text-[#187A63]" />;
  }
  if (normalized.includes('cyber') || normalized.includes('security')) {
    return <ShieldCheck className="w-5 h-5 text-[#142B4A]" />;
  }
  if (normalized.includes('finance') || normalized.includes('commerce') || normalized.includes('accounting')) {
    return <LineChart className="w-5 h-5 text-amber-700" />;
  }
  if (normalized.includes('business') || normalized.includes('strategy') || normalized.includes('consult')) {
    return <Briefcase className="w-5 h-5 text-indigo-700" />;
  }
  if (normalized.includes('data') || normalized.includes('ai') || normalized.includes('science')) {
    return <BrainCircuit className="w-5 h-5 text-cyan-700" />;
  }
  if (normalized.includes('market') || normalized.includes('content') || normalized.includes('digital')) {
    return <Megaphone className="w-5 h-5 text-rose-700" />;
  }
  return <GraduationCap className="w-5 h-5 text-[#187A63]" />;
};

export const getCategoryBadgeStyle = (discipline: string = '') => {
  const normalized = discipline.toLowerCase();
  if (normalized.includes('cyber')) {
    return 'bg-blue-50 text-blue-800 border-blue-200';
  }
  if (normalized.includes('finance') || normalized.includes('commerce')) {
    return 'bg-amber-50 text-amber-800 border-amber-200';
  }
  if (normalized.includes('business') || normalized.includes('strategy')) {
    return 'bg-indigo-50 text-indigo-800 border-indigo-200';
  }
  if (normalized.includes('data') || normalized.includes('ai')) {
    return 'bg-cyan-50 text-cyan-800 border-cyan-200';
  }
  if (normalized.includes('market')) {
    return 'bg-rose-50 text-rose-800 border-rose-200';
  }
  return 'bg-emerald-50 text-emerald-800 border-emerald-200';
};

export const getLevelBadgeStyle = (level: string = 'Beginner') => {
  switch (level) {
    case 'Advanced':
      return 'bg-purple-50 text-purple-700 border-purple-200';
    case 'Intermediate':
      return 'bg-slate-100 text-slate-700 border-slate-200';
    default:
      return 'bg-emerald-50 text-emerald-700 border-emerald-200';
  }
};

export const InternshipCardPublic: React.FC<InternshipCardPublicProps> = ({
  internship,
}) => {
  const title = internship.title;
  const discipline = internship.discipline || 'Technology & Development';
  const level = internship.level || 'Beginner';
  const totalTasks = internship.total_tasks ?? internship.totalTasks ?? 0;
  const duration = internship.estimated_duration || internship.estimatedDuration || '4-6 weeks';
  const slug = internship.slug;
  const isJunior = (internship.academicTier || internship.academic_tier) === 'junior';
  const fee = Number(internship.enrollmentFee ?? internship.enrollment_fee ?? 0);
  const isFree = fee <= 0;

  const shortDesc =
    internship.short_description ||
    internship.shortDescription ||
    (internship.description
      ? internship.description.length > 115
        ? `${internship.description.substring(0, 112)}...`
        : internship.description
      : 'Structured practical milestone tasks and verified certificate.');

  return (
    <div className="group bg-white rounded-2xl border border-slate-200/90 p-5 sm:p-6 shadow-xs hover:shadow-md hover:border-[#187A63]/40 transition-all duration-200 flex flex-col justify-between h-full">
      <div className="space-y-4">
        {/* Top Badges & Icon */}
        <div className="flex items-center justify-between gap-2">
          <div className="w-10 h-10 rounded-xl bg-slate-50 border border-slate-200/80 flex items-center justify-center shrink-0 group-hover:scale-105 transition-transform">
            {getCategoryIcon(discipline)}
          </div>
          <div className="flex items-center gap-1.5 flex-wrap justify-end">
            {isJunior && (
              <span className="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-900 border border-emerald-300">
                <GraduationCap className="w-3 h-3 text-emerald-700" />
                Junior
              </span>
            )}
            {!isFree ? (
              <span className="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-indigo-50 text-indigo-700 border border-indigo-200">
                {internship.currency || 'NPR'} {fee.toLocaleString()}
              </span>
            ) : (
              <span className="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                Free
              </span>
            )}
            <span
              className={`text-[11px] font-semibold px-2.5 py-0.5 rounded-full border ${getCategoryBadgeStyle(
                discipline
              )}`}
            >
              {discipline}
            </span>
            <span
              className={`text-[11px] font-medium px-2 py-0.5 rounded-full border ${getLevelBadgeStyle(
                level
              )}`}
            >
              {level}
            </span>
          </div>
        </div>

        {/* Title */}
        <div>
          <h3 className="text-lg font-bold text-[#142B4A] tracking-tight leading-snug group-hover:text-[#187A63] transition-colors">
            {title}
          </h3>
          <p className="mt-2 text-sm text-slate-600 line-clamp-2 leading-relaxed">
            {shortDesc}
          </p>
        </div>
      </div>

      {/* Meta Specs & CTA */}
      <div className="pt-5 mt-4 border-t border-slate-100 flex items-center justify-between gap-3 text-xs text-slate-500">
        <div className="flex items-center gap-3">
          <div className="flex items-center gap-1 font-medium text-slate-700">
            <CheckCircle2 className="w-3.5 h-3.5 text-[#187A63]" />
            <span>{totalTasks} tasks</span>
          </div>
          <div className="flex items-center gap-1 text-slate-500">
            <Clock className="w-3.5 h-3.5" />
            <span>{duration}</span>
          </div>
        </div>

        <Link
          href={`/internships/${slug}`}
          className="inline-flex items-center gap-1 font-semibold text-[#187A63] hover:text-[#13614F] hover:underline transition-colors shrink-0"
        >
          <span>View details</span>
          <ArrowRight className="w-3.5 h-3.5" />
        </Link>
      </div>
    </div>
  );
};
