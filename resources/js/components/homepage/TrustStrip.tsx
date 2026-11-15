import React from 'react';
import { ShieldCheck, Layers, UserCheck, HeartHandshake } from 'lucide-react';

export const TrustStrip: React.FC = () => {
  const trustPoints = [
    {
      icon: ShieldCheck,
      text: 'Verified certificates with public verification URLs',
      color: 'text-[#187A63]',
      bg: 'bg-emerald-50',
    },
    {
      icon: Layers,
      text: 'Practical tasks across web, cybersecurity, business, commerce, and more',
      color: 'text-[#142B4A]',
      bg: 'bg-slate-100',
    },
    {
      icon: UserCheck,
      text: 'Built and reviewed by humans, not auto-graded by AI',
      color: 'text-indigo-700',
      bg: 'bg-indigo-50',
    },
    {
      icon: HeartHandshake,
      text: 'Free for Nepali students, forever',
      color: 'text-emerald-700',
      bg: 'bg-emerald-50',
    },
  ];

  return (
    <section className="bg-slate-50/80 border-b border-slate-200/80 py-8 sm:py-10">
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 sm:gap-8">
          {trustPoints.map((item, index) => {
            const Icon = item.icon;
            return (
              <div
                key={index}
                className="flex items-start space-x-3.5 p-3 rounded-xl hover:bg-white transition-colors"
              >
                <div
                  className={`w-10 h-10 rounded-xl ${item.bg} flex items-center justify-center shrink-0 border border-slate-200/60`}
                >
                  <Icon className={`w-5 h-5 ${item.color}`} />
                </div>
                <p className="text-sm font-semibold text-slate-800 leading-snug pt-0.5">
                  {item.text}
                </p>
              </div>
            );
          })}
        </div>
      </div>
    </section>
  );
};

