import React from 'react';
import { Link } from '@inertiajs/react';
import PublicContentLayout, { SeoProps } from '../../layouts/PublicContentLayout';
import {
  Globe,
  BookOpen,
  Target,
  GraduationCap,
  Sparkles,
  ArrowRight,
} from 'lucide-react';

interface MissionProps {
  seo?: SeoProps;
}

export const Mission: React.FC<MissionProps> = ({ seo }) => {
  return (
    <PublicContentLayout
      title="Our Mission & Purpose"
      subtitle="Making structured, practical learning accessible, rigorous, and verifiable for motivated students in Nepal, India, and beyond."
      badge="Our Mission"
      breadcrumbs={[{ label: 'About', href: '/about' }, { label: 'Our Mission' }]}
      seo={seo}
      maxWidth="wide"
    >
      <div className="space-y-12">
        {/* Core Mission Banner */}
        <div className="bg-white rounded-3xl p-8 sm:p-10 border border-slate-200/90 shadow-xs space-y-6">
          <div className="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-50 text-[#187A63] border border-emerald-200/60 text-xs font-semibold">
            <Target className="w-3.5 h-3.5" />
            <span>Educational Access & Practical Rigor</span>
          </div>

          <h2 className="text-2xl sm:text-3xl font-extrabold text-[#142B4A] tracking-tight">
            Democratizing Real Practical Experience for South Asian Students
          </h2>

          <p className="text-base sm:text-lg text-slate-700 leading-relaxed">
            Across Nepal, India, and the broader South Asian region, millions of ambitious students complete high school and university coursework with strong theoretical understanding, but encounter an immediate barrier when seeking their first professional opportunity: the expectation of prior experience.
          </p>

          <p className="text-base text-slate-600 leading-relaxed">
            InternProven was created to address this fundamental structural challenge. Our mission is to make structured, authentic practical learning widely accessible regardless of whether a student studies in Kathmandu, Pokhara, Biratnagar, Delhi, Bangalore, or a regional institution. We provide high-fidelity project simulations where students tackle real-world assignments, receive rigorous feedback, and build tangible proof of their capabilities.
          </p>
        </div>

        {/* 4 Mission Commitments Grid */}
        <div className="grid grid-cols-1 md:grid-cols-2 gap-6 sm:gap-8">
          <div className="bg-white rounded-2xl p-7 border border-slate-200/90 shadow-xs space-y-3">
            <div className="w-12 h-12 rounded-xl bg-emerald-50 text-[#187A63] flex items-center justify-center font-bold">
              <Globe className="w-6 h-6" />
            </div>
            <h3 className="text-xl font-bold text-[#142B4A]">Regional Context & Relevance</h3>
            <p className="text-sm text-slate-600 leading-relaxed">
              Our assignments incorporate authentic regional data, case studies, and scenarios — such as urban waste auditing in Nepal, Himalayan retail market analytics, and South Asian business strategy models — ensuring learning is directly grounded in local economic and technological contexts.
            </p>
          </div>

          <div className="bg-white rounded-2xl p-7 border border-slate-200/90 shadow-xs space-y-3">
            <div className="w-12 h-12 rounded-xl bg-blue-50 text-blue-700 flex items-center justify-center font-bold">
              <GraduationCap className="w-6 h-6" />
            </div>
            <h3 className="text-xl font-bold text-[#142B4A]">Supporting Multiple Education Levels</h3>
            <p className="text-sm text-slate-600 leading-relaxed">
              We design specialized pathways for both secondary (+2 Science, Junior Research) and undergraduate/graduate students (BSc CSIT, BBA, BTech, BCA). Each tier has carefully calibrated difficulty and learning objectives matched to the student's academic background.
            </p>
          </div>

          <div className="bg-white rounded-2xl p-7 border border-slate-200/90 shadow-xs space-y-3">
            <div className="w-12 h-12 rounded-xl bg-amber-50 text-amber-700 flex items-center justify-center font-bold">
              <BookOpen className="w-6 h-6" />
            </div>
            <h3 className="text-xl font-bold text-[#142B4A]">Evidence-Based Evaluation</h3>
            <p className="text-sm text-slate-600 leading-relaxed">
              We reject automated certificate generation without review. Every task must be completed, uploaded, and graded against an objective 100-point rubric. Mastery requires meeting the 60% standard, ensuring every certificate represents genuine accomplishment.
            </p>
          </div>

          <div className="bg-white rounded-2xl p-7 border border-slate-200/90 shadow-xs space-y-3">
            <div className="w-12 h-12 rounded-xl bg-purple-50 text-purple-700 flex items-center justify-center font-bold">
              <Sparkles className="w-6 h-6" />
            </div>
            <h3 className="text-xl font-bold text-[#142B4A]">Honest, Transparent Representation</h3>
            <p className="text-sm text-slate-600 leading-relaxed">
              We maintain absolute honesty with students. We do not claim to replace traditional higher education, nor do we promise guaranteed employment or instant salaries. We provide a rigorous, supportive environment where students cultivate genuine problem-solving ability.
            </p>
          </div>
        </div>

        {/* Our Approach to Geographic Accessibility */}
        <div className="bg-white rounded-3xl p-8 sm:p-10 border border-slate-200/90 shadow-xs space-y-5">
          <h2 className="text-2xl font-bold text-[#142B4A]">
            Geographic Focus: Nepal & India First
          </h2>
          <p className="text-slate-600 leading-relaxed text-sm sm:text-base">
            InternProven is designed specifically with the infrastructure and academic calendars of students in Nepal and India in mind:
          </p>

          <div className="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
            <div className="p-5 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-2">
              <h4 className="font-bold text-slate-900 text-sm">Focus on Nepal (+977)</h4>
              <p className="text-xs sm:text-sm text-slate-600 leading-relaxed">
                Tailored for students from Tribhuvan University, Kathmandu University, Pokhara University, Purbanchal University, IOE, and +2 colleges across Bagmati, Gandaki, Lumbini, and other provinces.
              </p>
            </div>

            <div className="p-5 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-2">
              <h4 className="font-bold text-slate-900 text-sm">Serving Students Across India (+91)</h4>
              <p className="text-xs sm:text-sm text-slate-600 leading-relaxed">
                Open to engineering, commerce, science, and management students from state and central universities seeking standardized virtual practical internships.
              </p>
            </div>
          </div>
        </div>

        {/* Call to Action */}
        <div className="bg-gradient-to-r from-[#142B4A] to-[#187A63] rounded-3xl p-8 sm:p-10 text-white flex flex-col sm:flex-row items-center justify-between gap-6 shadow-md">
          <div className="space-y-2 text-center sm:text-left">
            <h3 className="text-2xl font-bold">See How the Platform Works</h3>
            <p className="text-emerald-100 text-sm max-w-xl">
              Learn about our 7-step learning progression from registration to certificate issuance.
            </p>
          </div>
          <div className="flex items-center gap-3 shrink-0">
            <Link
              href="/how-it-works"
              className="px-6 py-3 bg-white text-[#142B4A] hover:bg-emerald-50 rounded-xl font-bold text-sm shadow-xs transition-colors flex items-center gap-2"
            >
              <span>How It Works</span>
              <ArrowRight className="w-4 h-4" />
            </Link>
          </div>
        </div>
      </div>
    </PublicContentLayout>
  );
};

export default Mission;
