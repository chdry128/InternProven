import React from 'react';
import { Sparkles } from 'lucide-react';
import { InternshipCardPublic } from './internship-card-public';
import type { PublicInternship } from '../../types/internship';

interface FeaturedProgramsProps {
  internships: PublicInternship[];
}

export const FeaturedPrograms: React.FC<FeaturedProgramsProps> = ({ internships }) => {
  // If zero internships are featured, hide this section entirely
  if (!internships || internships.length === 0) {
    return null;
  }

  return (
    <section className="py-16 sm:py-20 bg-white border-b border-slate-200/80">
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        {/* Section Header */}
        <div className="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10 sm:mb-12">
          <div>
            <div className="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-50 border border-amber-200 text-amber-900 text-xs font-semibold mb-3">
              <Sparkles className="w-3.5 h-3.5 text-amber-600" />
              <span>Curated Selection</span>
            </div>
            <h2 className="text-2xl sm:text-3xl font-extrabold text-[#142B4A] tracking-tight">
              Featured Internships
            </h2>
            <p className="mt-2 text-base text-slate-600 max-w-2xl">
              High-demand practical simulations handpicked for career readiness.
            </p>
          </div>
        </div>

        {/* 3-Column Grid on Desktop, 2 on tablet, 1 on mobile */}
        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8 items-stretch">
          {internships.map((internship) => (
            <InternshipCardPublic key={internship.id} internship={internship} />
          ))}
        </div>
      </div>
    </section>
  );
};

