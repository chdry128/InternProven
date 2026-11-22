import React from 'react';
import { Link } from '@inertiajs/react';
import { ArrowRight, ShieldCheck, CheckCircle2, Award, Sparkles } from 'lucide-react';

interface HeroSectionProps {
  onBrowseClick: () => void;
}

export const HeroSection: React.FC<HeroSectionProps> = ({ onBrowseClick }) => {
  return (
    <section className="relative overflow-hidden bg-gradient-to-b from-slate-50 via-white to-[#F5F7FA] pt-12 pb-16 sm:pt-20 sm:pb-24 lg:pt-24 lg:pb-32 border-b border-slate-200/60">
      {/* Subtle Background Accent Orbs */}
      <div className="absolute top-0 right-1/4 -mt-16 w-96 h-96 bg-emerald-100/40 rounded-full blur-3xl pointer-events-none" />
      <div className="absolute -top-10 -left-10 w-80 h-80 bg-blue-100/30 rounded-full blur-3xl pointer-events-none" />

      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div className="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-8 items-center">
          {/* Left Column (60% desktop = 7 cols) */}
          <div className="lg:col-span-7 space-y-6 sm:space-y-8 text-center lg:text-left">
            {/* Pill Badge */}
            <div className="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-emerald-50 border border-emerald-200/80 text-emerald-800 text-xs sm:text-sm font-semibold tracking-wide shadow-2xs">
              <span className="w-2 h-2 rounded-full bg-[#187A63] animate-pulse" />
              <span>Real Experience. Verified Skills.</span>
            </div>

            {/* Main Headline */}
            <h1 className="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-[#142B4A] tracking-tight leading-[1.1]">
              Your skills deserve more than a{' '}
              <span className="text-[#187A63] block sm:inline">certificate.</span>
            </h1>

            {/* Subhead */}
            <p className="text-lg sm:text-xl text-slate-600 max-w-2xl mx-auto lg:mx-0 font-normal leading-relaxed">
              Turn what you know into what you can prove. Work on practical assignments, gain real-world experience and build a professional portfolio that shows what you&apos;re capable of.
            </p>

            {/* Call-to-Actions */}
            <div className="pt-2 flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-3.5 sm:gap-4">
              <button
                type="button"
                onClick={onBrowseClick}
                className="w-full sm:w-auto px-7 py-3.5 text-base font-bold text-white bg-[#187A63] hover:bg-[#13614F] rounded-xl shadow-sm hover:shadow-md transition-all duration-150 flex items-center justify-center gap-2 cursor-pointer"
              >
                <span>Explore Internships</span>
                <ArrowRight className="w-4 h-4" />
              </button>

              <Link
                href="/register"
                className="w-full sm:w-auto px-7 py-3.5 text-base font-bold text-[#142B4A] bg-white hover:bg-slate-50 border border-slate-300 rounded-xl shadow-xs hover:shadow-sm transition-all duration-150 flex items-center justify-center gap-2 text-center"
              >
                <span>Get Started Free</span>
              </Link>
            </div>

            {/* Reassurance text */}
            <p className="text-xs sm:text-sm text-slate-500 font-medium">
              Free forever for students. No credit card. No company gatekeepers.
            </p>
          </div>

          {/* Right Column (40% desktop = 5 cols): Professional Certificate Mockup */}
          <div className="lg:col-span-5 flex justify-center lg:justify-end">
            <div className="relative w-full max-w-md sm:max-w-lg">
              {/* Floating verified badge */}
              <div className="absolute -top-4 right-0 sm:-right-4 z-20 bg-white px-3 sm:px-3.5 py-1.5 sm:py-2 rounded-2xl shadow-lg border border-emerald-200 flex items-center gap-2 text-xs font-bold text-[#187A63]">
                <ShieldCheck className="w-4 h-4 text-[#187A63]" />
                <span>Public Verification URL</span>
              </div>

              {/* Certificate Document Card */}
              <div className="bg-white rounded-2xl border-2 border-slate-200/90 p-6 sm:p-7 shadow-xl shadow-slate-200/60 relative overflow-hidden transition-all duration-300 hover:shadow-2xl hover:border-[#187A63]/30">
                {/* Decorative border line inside card */}
                <div className="absolute inset-2 sm:inset-3 rounded-xl border border-slate-100 pointer-events-none" />

                {/* Certificate Header */}
                <div className="flex items-center justify-between pb-4 border-b border-slate-100 relative z-10">
                  <div className="flex items-center space-x-2.5">
                    <div className="w-8 h-8 rounded-lg bg-[#142B4A] flex items-center justify-center text-white font-bold shadow-xs">
                      <Award className="w-4 h-4 text-emerald-400" />
                    </div>
                    <div>
                      <span className="font-extrabold text-sm tracking-tight text-[#142B4A] block">InternProven</span>
                      <span className="text-[9px] uppercase tracking-widest text-[#187A63] font-bold block">
                        Verifiable Credential
                      </span>
                    </div>
                  </div>
                  <span className="text-[10px] font-mono text-slate-400 bg-slate-50 px-2 py-0.5 rounded border border-slate-100">
                    IP-2026-WEB-0123
                  </span>
                </div>

                {/* Certificate Body */}
                <div className="py-6 text-center space-y-2 relative z-10">
                  <span className="text-[11px] uppercase tracking-wider text-slate-400 font-semibold">
                    Certificate of Internship Completion
                  </span>
                  <div className="text-xl sm:text-2xl font-bold text-[#142B4A]">
                    Bikram Shah
                  </div>
                  <p className="text-xs text-slate-500 max-w-xs mx-auto leading-relaxed">
                    has successfully completed all 24 industry milestone tasks in
                  </p>
                  <div className="inline-block px-3 py-1 rounded-lg bg-emerald-50 text-[#187A63] font-bold text-xs sm:text-sm border border-emerald-200/60">
                    Web Development Internship
                  </div>
                </div>

                {/* Skills Row */}
                <div className="pt-3 pb-4 border-t border-slate-100 flex items-center justify-center gap-1.5 flex-wrap relative z-10">
                  <span className="text-[10px] font-semibold text-slate-400 uppercase mr-1">Verified:</span>
                  <span className="px-2 py-0.5 rounded-md bg-slate-100 text-slate-700 text-[11px] font-medium">HTML5 & CSS3</span>
                  <span className="px-2 py-0.5 rounded-md bg-slate-100 text-slate-700 text-[11px] font-medium">JavaScript</span>
                  <span className="px-2 py-0.5 rounded-md bg-slate-100 text-slate-700 text-[11px] font-medium">PHP / MySQL</span>
                </div>

                {/* Certificate Footer Stamp */}
                <div className="pt-3 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-500 relative z-10">
                  <div className="flex items-center gap-1 text-emerald-700 font-semibold">
                    <CheckCircle2 className="w-3.5 h-3.5" />
                    <span>Cryptographically Signed</span>
                  </div>
                  <span className="text-slate-400 font-mono text-[10px]">Kathmandu, Nepal</span>
                </div>
              </div>

              {/* Decorative Subtle Accent Tag */}
              <div className="mt-3 flex items-center justify-center gap-2 text-xs text-slate-500">
                <Sparkles className="w-3.5 h-3.5 text-amber-500" />
                <span>Employers verify credentials instantly without logins</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  );
};

