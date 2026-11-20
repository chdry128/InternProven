import { Head, Link } from '@inertiajs/react';
import { Lock, ArrowRight, Compass, Sparkles } from 'lucide-react';

export default function ResumeLockedPage() {
  const steps = [
    { number: '1', title: 'Enroll in any internship', desc: 'Choose from software, marketing, finance, or data tracks.' },
    { number: '2', title: 'Complete your first task', desc: 'Submit real deliverables reviewed against industry rubrics.' },
    { number: '3', title: 'Unlock the Resume Builder', desc: 'Instant access to ATS-friendly resume generation.' },
    { number: '4', title: 'Auto-fill from your InternProven data', desc: 'Verified credentials, tech stack, and projects populate automatically.' },
    { number: '5', title: 'Download a professional PDF', desc: 'Export polished resumes tailored to every job application.' },
  ];

  return (
    <>
      <Head title="Resume Builder Locked — InternProven Student Portal" />

      <div className="flex flex-col items-center justify-center min-h-[75vh] py-10 px-4 text-center max-w-xl mx-auto">
        {/* Lock Icon */}
        <div className="w-20 h-20 rounded-3xl bg-slate-100 border border-slate-200 flex items-center justify-center text-[#142B4A] shadow-xs mb-6 relative">
          <Lock className="w-9 h-9 text-[#142B4A]" aria-hidden="true" />
          <div className="absolute -top-1.5 -right-1.5 w-6 h-6 rounded-full bg-amber-500 border-2 border-white flex items-center justify-center">
            <Sparkles className="w-3.5 h-3.5 text-white" />
          </div>
        </div>

        {/* Heading & Subheading */}
        <h1 className="text-2xl sm:text-3xl font-extrabold text-[#142B4A] tracking-tight mb-3">
          Resume Builder is Locked
        </h1>

        <p className="text-sm sm:text-base text-slate-600 leading-relaxed max-w-md mx-auto mb-6">
          Enroll in an internship to unlock the Resume Builder. Once you complete your first task,
          we&rsquo;ll auto-fill your resume with real, verified experience.
        </p>

        {/* CTA Button */}
        <Link
          href="/explore"
          className="inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl bg-[#187A63] hover:bg-[#13614F] text-white font-bold text-sm shadow-sm hover:shadow-md transition-all cursor-pointer min-h-[44px] focus:outline-hidden focus:ring-2 focus:ring-[#187A63] focus:ring-offset-2"
        >
          <Compass className="w-4 h-4" />
          <span>Browse Internships</span>
          <ArrowRight className="w-4 h-4" />
        </Link>

        {/* How it Works Card */}
        <div className="w-full mt-10 p-6 rounded-2xl bg-white border border-slate-200/90 shadow-xs text-left">
          <div className="flex items-center gap-2 pb-3 mb-4 border-b border-slate-100">
            <span className="text-xs font-bold uppercase tracking-wider text-slate-500">
              How It Works
            </span>
          </div>

          <ol className="space-y-3.5">
            {steps.map((step) => (
              <li key={step.number} className="flex items-start gap-3">
                <span className="flex-shrink-0 w-6 h-6 rounded-full bg-slate-100 text-[#142B4A] text-xs font-extrabold flex items-center justify-center border border-slate-200">
                  {step.number}
                </span>
                <div className="flex-1">
                  <span className="text-xs sm:text-sm font-semibold text-[#142B4A] block">
                    {step.title}
                  </span>
                  <span className="text-xs text-slate-500 leading-relaxed">
                    {step.desc}
                  </span>
                </div>
              </li>
            ))}
          </ol>
        </div>
      </div>
    </>
  );
}
