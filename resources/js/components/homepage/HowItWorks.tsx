import React from 'react';
import { Compass, FileCode2, Award } from 'lucide-react';

export const HowItWorks: React.FC = () => {
  const steps = [
    {
      number: '1',
      title: 'Choose your internship',
      description:
        'Browse programs across web, cybersecurity, business, commerce, marketing, and more. Enroll in the one that fits your goals.',
      icon: Compass,
    },
    {
      number: '2',
      title: 'Complete practical tasks',
      description:
        'Each task is a real project. Write code, build reports, design campaigns — and submit your work for human review and rubric grading.',
      icon: FileCode2,
    },
    {
      number: '3',
      title: 'Earn verified certificates',
      description:
        'Get approved, receive a certificate with a public verification URL, and build a Skill Passport you can share with employers.',
      icon: Award,
    },
  ];

  return (
    <section id="how-it-works" className="py-16 sm:py-24 bg-[#F8F9FA] border-b border-slate-200/80 scroll-mt-16">
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        {/* Section Header */}
        <div className="text-center max-w-3xl mx-auto mb-14 sm:mb-16">
          <div className="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-slate-200/60 text-slate-700 text-xs font-semibold mb-3">
            <span>Simple 3-Step Process</span>
          </div>
          <h2 className="text-3xl sm:text-4xl font-extrabold text-[#142B4A] tracking-tight">
            How InternProven Works
          </h2>
          <p className="mt-3 text-base sm:text-lg text-slate-600">
            A structured progression from practical milestone assignments to employer-ready verifiable credentials.
          </p>
        </div>

        {/* 3-Step Grid with Connecting Line on Desktop */}
        <div className="relative">
          {/* Connecting line on desktop */}
          <div className="hidden lg:block absolute top-1/4 left-1/6 right-1/6 h-0.5 bg-emerald-200/70 -z-0" />

          <div className="grid grid-cols-1 lg:grid-cols-3 gap-8 sm:gap-10 relative z-10">
            {steps.map((step, idx) => {
              const Icon = step.icon;
              return (
                <div
                  key={idx}
                  className="bg-white rounded-2xl border border-slate-200/90 p-7 shadow-xs hover:shadow-md hover:border-[#187A63]/30 transition-all duration-200 flex flex-col items-center text-center space-y-4"
                >
                  {/* Number Pill / Icon Container */}
                  <div className="relative">
                    <div className="w-14 h-14 rounded-2xl bg-emerald-50 border border-emerald-200/80 flex items-center justify-center text-[#187A63] shadow-xs">
                      <Icon className="w-7 h-7" />
                    </div>
                    <span className="absolute -top-2 -right-2 w-6 h-6 rounded-full bg-[#187A63] text-white font-bold text-xs flex items-center justify-center shadow-xs">
                      {step.number}
                    </span>
                  </div>

                  <h3 className="text-xl font-bold text-[#142B4A] tracking-tight">
                    Step {step.number}: {step.title}
                  </h3>

                  <p className="text-sm text-slate-600 leading-relaxed">
                    {step.description}
                  </p>
                </div>
              );
            })}
          </div>
        </div>
      </div>
    </section>
  );
};

