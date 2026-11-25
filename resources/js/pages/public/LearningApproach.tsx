import React from 'react';
import { Link } from '@inertiajs/react';
import PublicContentLayout, { SeoProps } from '../../layouts/PublicContentLayout';
import {
  BookOpen,
  FileCheck,
  Award,
  Layers,
  ArrowRight,
  TrendingUp,
} from 'lucide-react';

interface LearningApproachProps {
  seo?: SeoProps;
}

export const LearningApproach: React.FC<LearningApproachProps> = ({ seo }) => {
  return (
    <PublicContentLayout
      title="Our Learning Approach"
      subtitle="The pedagogical principles behind InternProven: structured curricula, realistic assignments, transparent rubrics, and evidence-based reviews."
      badge="Pedagogical Methodology"
      breadcrumbs={[{ label: 'About', href: '/about' }, { label: 'Learning Approach' }]}
      seo={seo}
      maxWidth="wide"
    >
      <div className="space-y-12">
        {/* Core Philosophy Banner */}
        <div className="bg-white rounded-3xl p-8 sm:p-10 border border-slate-200/90 shadow-xs space-y-6">
          <div className="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-50 text-[#187A63] border border-emerald-200/60 text-xs font-semibold">
            <BookOpen className="w-3.5 h-3.5" />
            <span>Mastery-Based Education</span>
          </div>

          <h2 className="text-2xl sm:text-3xl font-extrabold text-[#142B4A] tracking-tight">
            How InternProven Teaches Practical Competence
          </h2>

          <p className="text-base sm:text-lg text-slate-700 leading-relaxed">
            Many online courses test knowledge through passive video completion or automated multiple-choice quizzes. While convenient, multiple-choice questions cannot evaluate a student’s ability to clean a flawed dataset, architect a normalized SQL schema, balance a journal entry, write an executive market memo, or troubleshoot an API endpoint.
          </p>

          <p className="text-base text-slate-600 leading-relaxed">
            InternProven is designed from the ground up around four foundational pedagogical pillars: sequential curriculum structuring, realistic workplace artifacts, transparent 100-point rubrics, and evidence-based human evaluation.
          </p>
        </div>

        {/* The 4 Pedagogical Pillars */}
        <div className="grid grid-cols-1 md:grid-cols-2 gap-6 sm:gap-8">
          {/* Pillar 1 */}
          <div className="bg-white rounded-3xl p-7 sm:p-8 border border-slate-200/90 shadow-xs space-y-4">
            <div className="w-12 h-12 rounded-2xl bg-emerald-50 text-[#187A63] border border-emerald-200/60 flex items-center justify-center font-bold">
              <Layers className="w-6 h-6" />
            </div>
            <h3 className="text-xl font-bold text-[#142B4A]">
              1. Sequential Curricula & Milestone Pacing
            </h3>
            <p className="text-sm text-slate-600 leading-relaxed">
              Programs are not overwhelming information dumps. They are structured into 8 to 10 sequential milestones that build directly upon each other. Milestone 1 introduces foundational domain concepts and scoping; subsequent milestones develop analytical depth; and the final milestone synthesizes earlier work into an executive capstone portfolio deliverable.
            </p>
            <ul className="text-xs text-slate-600 space-y-1.5 list-disc list-inside bg-slate-50 p-4 rounded-xl border border-slate-200/60">
              <li>Predictable time investment: 5–8 hours per milestone</li>
              <li>Prerequisites and learning outcomes stated explicitly upfront</li>
              <li>Official downloadable multi-page Syllabus PDF for every program</li>
            </ul>
          </div>

          {/* Pillar 2 */}
          <div className="bg-white rounded-3xl p-7 sm:p-8 border border-slate-200/90 shadow-xs space-y-4">
            <div className="w-12 h-12 rounded-2xl bg-blue-50 text-blue-700 border border-blue-200/60 flex items-center justify-center font-bold">
              <FileCheck className="w-6 h-6" />
            </div>
            <h3 className="text-xl font-bold text-[#142B4A]">
              2. Authentic Starter Kits & Real Data
            </h3>
            <p className="text-sm text-slate-600 leading-relaxed">
              Students do not begin with blank pages. For each milestone, students download realistic scenario briefs, synthetic organizational datasets (.csv, .xlsx), network packet captures (.pcap), wireframe grids, or starter templates. Students encounter the same messy realities professionals face: missing values, unstandardized dates, competing user requirements, and formatting bugs.
            </p>
            <ul className="text-xs text-slate-600 space-y-1.5 list-disc list-inside bg-slate-50 p-4 rounded-xl border border-slate-200/60">
              <li>Pre-seeded starter files across all 12 programs</li>
              <li>Realistic company dossiers (e.g. SwasthaBite Nepal, Everest Traders)</li>
              <li>Standard industry file formats (DOCX, XLSX, PDF, code repositories)</li>
            </ul>
          </div>

          {/* Pillar 3 */}
          <div className="bg-white rounded-3xl p-7 sm:p-8 border border-slate-200/90 shadow-xs space-y-4">
            <div className="w-12 h-12 rounded-2xl bg-amber-50 text-amber-700 border border-amber-200/60 flex items-center justify-center font-bold">
              <TrendingUp className="w-6 h-6" />
            </div>
            <h3 className="text-xl font-bold text-[#142B4A]">
              3. Transparent 100-Point Assessment Rubrics
            </h3>
            <p className="text-sm text-slate-600 leading-relaxed">
              Subjective grading causes anxiety and confusion. On InternProven, every single assignment published in our catalog includes an explicit, transparent rubric totaling strictly 100 points, visible to the student before they submit. Rubrics evaluate specific dimensions such as Technical Execution, Requirement Completeness, Documentation Quality, and Professional Presentation.
            </p>
            <ul className="text-xs text-slate-600 space-y-1.5 list-disc list-inside bg-slate-50 p-4 rounded-xl border border-slate-200/60">
              <li>100% mathematically normalized rubrics across all 114 tasks</li>
              <li>Clear point distribution (e.g. 30 pts Execution, 30 pts Accuracy, 20 pts Docs, 20 pts Presentation)</li>
              <li>Students know the evaluation criteria before starting work</li>
            </ul>
          </div>

          {/* Pillar 4 */}
          <div className="bg-white rounded-3xl p-7 sm:p-8 border border-slate-200/90 shadow-xs space-y-4">
            <div className="w-12 h-12 rounded-2xl bg-rose-50 text-rose-700 border border-rose-200/60 flex items-center justify-center font-bold">
              <Award className="w-6 h-6" />
            </div>
            <h3 className="text-xl font-bold text-[#142B4A]">
              4. Evidence-Based Review & Revision Model
            </h3>
            <p className="text-sm text-slate-600 leading-relaxed">
              Our review queue connects students to real evaluators who inspect the uploaded work. To pass a milestone, a student must achieve at least 60 points. Submissions scoring below 60 receive actionable feedback outlining what was missing or incorrect, and the student may revise their deliverable and resubmit without punitive limits.
            </p>
            <ul className="text-xs text-slate-600 space-y-1.5 list-disc list-inside bg-slate-50 p-4 rounded-xl border border-slate-200/60">
              <li>Platform-wide passing standard: 60 / 100 points</li>
              <li>Encourages iterative revision and genuine mastery</li>
              <li>Prevents certificate inflation by requiring verified milestone deliverables</li>
            </ul>
          </div>
        </div>

        {/* Academic Tier Differentiation */}
        <div className="bg-white rounded-3xl p-8 sm:p-10 border border-slate-200/90 shadow-xs space-y-6">
          <h2 className="text-2xl sm:text-3xl font-extrabold text-[#142B4A] tracking-tight">
            Academic Tiers: Tailored for Your Level
          </h2>
          <p className="text-base text-slate-600 leading-relaxed">
            We recognize that high school students and university graduates have different foundations and goals. Our curriculum is partitioned into two specialized tiers:
          </p>

          <div className="grid grid-cols-1 md:grid-cols-2 gap-6 pt-2">
            <div className="p-6 rounded-2xl bg-emerald-50/50 border border-emerald-200/70 space-y-3">
              <span className="text-xs font-bold uppercase tracking-wider text-[#187A63] bg-emerald-100/60 px-2.5 py-1 rounded-md inline-block">
                Junior Research Tier (+2 High School)
              </span>
              <h4 className="text-lg font-bold text-slate-900">
                Grade 11, Grade 12 & Secondary Students
              </h4>
              <p className="text-xs sm:text-sm text-slate-600 leading-relaxed">
                Focused on introducing scientific inquiry, field observation, biological calculations (Simpson's index), environmental waste audits, and descriptive statistics using spreadsheets. Designed to complement Nepal's +2 Science curriculum and CBSE/State boards.
              </p>
              <div className="text-xs font-semibold text-[#187A63]">
                Available programs: Biology Research, Environmental Science, Applied Mathematics.
              </div>
            </div>

            <div className="p-6 rounded-2xl bg-blue-50/50 border border-blue-200/70 space-y-3">
              <span className="text-xs font-bold uppercase tracking-wider text-blue-800 bg-blue-100/60 px-2.5 py-1 rounded-md inline-block">
                Bachelor / Career Track Tier
              </span>
              <h4 className="text-lg font-bold text-slate-900">
                Undergraduate, Diploma & Graduate Students
              </h4>
              <p className="text-xs sm:text-sm text-slate-600 leading-relaxed">
                Focused on industry-standard engineering, analytics, and business practices. Tasks include full-stack React and Laravel development, SQL cohort analysis, double-entry financial reporting, cybersecurity vulnerability remediation, and UI/UX developer handoffs.
              </p>
              <div className="text-xs font-semibold text-blue-700">
                Available programs: Web Dev, Data Analysis, Cybersecurity, Accounting, AI Automation, Robotics, etc.
              </div>
            </div>
          </div>
        </div>

        {/* Bottom CTA */}
        <div className="bg-gradient-to-r from-[#142B4A] to-[#187A63] rounded-3xl p-8 sm:p-10 text-white flex flex-col sm:flex-row items-center justify-between gap-6 shadow-md">
          <div className="space-y-2 text-center sm:text-left">
            <h3 className="text-2xl font-bold">Inspect Our Full Catalog</h3>
            <p className="text-emerald-100 text-sm max-w-xl">
              See the 12 canonical programs, complete with prerequisites, estimated hours, and detailed milestone syllabi.
            </p>
          </div>
          <div className="flex items-center gap-3 shrink-0">
            <Link
              href="/programs"
              className="px-6 py-3 bg-white text-[#142B4A] hover:bg-emerald-50 rounded-xl font-bold text-sm shadow-xs transition-colors flex items-center gap-2"
            >
              <span>Explore Programs</span>
              <ArrowRight className="w-4 h-4" />
            </Link>
          </div>
        </div>
      </div>
    </PublicContentLayout>
  );
};

export default LearningApproach;
