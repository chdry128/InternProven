import React from 'react';
import { Link } from '@inertiajs/react';
import { Check, ShieldCheck, ArrowRight, ExternalLink, BadgeCheck, FileText, Sparkles, AlertCircle } from 'lucide-react';
import { PassportCard } from './PassportCard';
import type { PublicSkillPassport } from '../../types/skill-passport';

export interface SampleSkillPassportProps {
  featuredPassports?: PublicSkillPassport[];
  hasRealFeaturedPassports?: boolean;
}

export const SampleSkillPassport: React.FC<SampleSkillPassportProps> = ({
  featuredPassports = [],
  hasRealFeaturedPassports = false,
}) => {
  const showRealPassports = hasRealFeaturedPassports && featuredPassports.length > 0;

  if (showRealPassports) {
    return (
      <section className="py-16 sm:py-24 bg-[#F8F9FA] border-b border-slate-200/80">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
          {/* Header */}
          <div className="max-w-3xl space-y-4">
            <div className="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold">
              <Sparkles className="w-3.5 h-3.5 text-[#187A63]" />
              <span>Verified Portfolios</span>
            </div>

            <h2 className="text-3xl sm:text-4xl font-extrabold text-[#142B4A] tracking-tight leading-tight">
              Real Skill Passports
            </h2>

            <p className="text-base sm:text-lg text-slate-600 leading-relaxed">
              See what students have built and verified through hands-on practical internships on InternProven.
            </p>
          </div>

          {/* Real Featured Passports Grid (Up to 3 cards) */}
          <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            {featuredPassports.slice(0, 3).map((passport) => (
              <PassportCard key={passport.slug} passport={passport} />
            ))}
          </div>

          {/* Social Proof CTA */}
          <div className="p-4 sm:p-5 rounded-2xl bg-white border border-slate-200/80 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <p className="text-xs sm:text-sm text-slate-600">
              <strong className="text-[#142B4A]">Become a featured student:</strong> Complete an internship, enable your Skill Passport, and opt in to homepage featuring in your passport editor.
            </p>
            <Link
              href="/register"
              className="inline-flex items-center justify-center gap-1.5 px-5 py-2.5 rounded-xl bg-[#187A63] hover:bg-[#13614F] text-white text-xs sm:text-sm font-bold shrink-0 transition-colors shadow-xs"
            >
              <span>Start an Internship</span>
              <ArrowRight className="w-4 h-4" />
            </Link>
          </div>
        </div>
      </section>
    );
  }

  // Fallback: Clearly-labeled Demo Preview
  return (
    <section className="py-16 sm:py-24 bg-[#F8F9FA] border-b border-slate-200/80">
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div className="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-8 items-center">
          {/* Left Column (Content & Feature list) */}
          <div className="lg:col-span-6 space-y-6">
            <div className="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold">
              <BadgeCheck className="w-3.5 h-3.5 text-[#187A63]" />
              <span>Public Skill Passport</span>
            </div>

            <h2 className="text-3xl sm:text-4xl font-extrabold text-[#142B4A] tracking-tight leading-tight">
              Your skills, verified and shareable.
            </h2>

            <p className="text-base sm:text-lg text-slate-600 leading-relaxed">
              Every student gets a public Skill Passport — a shareable URL that proves what you can actually do.
            </p>

            {/* Checklist */}
            <div className="space-y-3.5 pt-2">
              {[
                'Verified skills from completed internships',
                'Project portfolio (auto-pulled from your submissions)',
                'Certificates with public verification URLs',
                'A shareable Skill Card for LinkedIn and social media',
              ].map((bullet, idx) => (
                <div key={idx} className="flex items-start gap-3">
                  <div className="w-5 h-5 rounded-full bg-emerald-100 text-[#187A63] flex items-center justify-center shrink-0 mt-0.5">
                    <Check className="w-3.5 h-3.5 stroke-[3]" />
                  </div>
                  <span className="text-sm sm:text-base font-medium text-slate-700">
                    {bullet}
                  </span>
                </div>
              ))}
            </div>

            <p className="text-xs sm:text-sm text-slate-500 italic pt-1">
              You control what&apos;s visible. Opt out anytime.
            </p>
          </div>

          {/* Right Column: Visual Mockup (clearly labeled Demo Preview) */}
          <div className="lg:col-span-6 flex flex-col items-center lg:items-end">
            <div className="w-full max-w-md space-y-4">
              {/* Marketing Demo Notice Pill */}
              <div className="flex items-center justify-between text-xs text-slate-400 px-1">
                <span className="font-mono uppercase tracking-wider text-[10px] text-amber-700 font-bold bg-amber-50 px-2 py-0.5 rounded border border-amber-200">
                  Demo Preview
                </span>
                <span className="text-[11px] text-[#187A63] font-medium flex items-center gap-1">
                  <ExternalLink className="w-3 h-3" />
                  <span>internproven.in/student/bikram-s</span>
                </span>
              </div>

              {/* Sample Passport Card */}
              <div className="bg-white rounded-2xl border-2 border-slate-200/90 p-6 sm:p-7 shadow-lg shadow-slate-200/50 space-y-6 relative overflow-hidden">
                {/* Profile header */}
                <div className="flex items-center gap-4">
                  <div className="w-14 h-14 rounded-full bg-[#142B4A] text-white font-extrabold text-lg flex items-center justify-center shadow-xs border-2 border-emerald-400">
                    BS
                  </div>
                  <div>
                    <div className="flex items-center gap-1.5">
                      <h3 className="text-lg font-bold text-[#142B4A]">Bikram S.</h3>
                      <ShieldCheck className="w-4 h-4 text-[#187A63]" />
                    </div>
                    <p className="text-xs text-slate-500 font-medium">Web Development Intern</p>
                    <span className="text-[10px] text-slate-400">Kathmandu, Nepal</span>
                  </div>
                </div>

                {/* Verified Skills Pills */}
                <div className="space-y-2">
                  <span className="text-[11px] font-bold uppercase tracking-wider text-slate-400 block">
                    Verified Competencies
                  </span>
                  <div className="flex flex-wrap gap-2">
                    {['HTML/CSS', 'JavaScript', 'Responsive Design', 'Git Workflow', 'API Integration'].map(
                      (skill, i) => (
                        <span
                          key={i}
                          className="px-2.5 py-1 rounded-lg bg-emerald-50 text-[#187A63] border border-emerald-200/70 text-xs font-semibold flex items-center gap-1"
                        >
                          <Check className="w-3.5 h-3.5 text-[#187A63]" />
                          {skill}
                        </span>
                      )
                    )}
                  </div>
                </div>

                {/* Verified Credentials Status */}
                <div className="p-3.5 rounded-xl bg-slate-50 border border-slate-200/70 flex items-center justify-between">
                  <div className="flex items-center gap-2.5">
                    <div className="w-8 h-8 rounded-lg bg-white border border-slate-200 flex items-center justify-center text-[#187A63]">
                      <FileText className="w-4 h-4" />
                    </div>
                    <div>
                      <span className="text-xs font-bold text-slate-800 block">2 certificates verified</span>
                      <span className="text-[10px] text-slate-500">GreenLeaf Business Solutions Project</span>
                    </div>
                  </div>
                  <span className="text-[10px] font-bold text-emerald-800 bg-emerald-100 px-2 py-0.5 rounded-full">
                    Active
                  </span>
                </div>

                {/* Card Footer: Verified by Pathway */}
                <div className="pt-4 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                  <div className="flex items-center gap-1.5">
                    <span className="w-2 h-2 rounded-full bg-[#187A63]" />
                    <span className="font-semibold text-[#142B4A]">Verified by InternProven</span>
                  </div>
                  <span className="text-[10px] font-mono text-slate-400">ID: PASS-89421</span>
                </div>
              </div>

              {/* Demo Notice Banner */}
              <div className="p-3.5 bg-amber-50 border border-amber-200 rounded-xl flex items-start gap-2.5 text-xs text-amber-900">
                <AlertCircle className="w-4 h-4 text-amber-600 shrink-0 mt-0.5" />
                <p>
                  <strong>Demo Preview:</strong> This is sample data. Real student passports will appear here once students complete internships and enable their public Skill Passport.
                </p>
              </div>

              {/* Call to Action Link */}
              <div className="pt-1 text-center lg:text-right">
                <Link
                  href="/register"
                  className="inline-flex items-center gap-1.5 text-sm font-bold text-[#187A63] hover:text-[#13614F] hover:underline transition-colors"
                >
                  <span>Sign up to create your own Skill Passport</span>
                  <ArrowRight className="w-4 h-4" />
                </Link>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  );
};
