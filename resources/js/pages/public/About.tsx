import React from 'react';
import { Link } from '@inertiajs/react';
import PublicContentLayout, { SeoProps } from '../../layouts/PublicContentLayout';
import {
  Compass,
  CheckCircle2,
  FileCheck,
  ShieldCheck,
  Award,
  ArrowRight,
} from 'lucide-react';

interface AboutProps {
  seo?: SeoProps;
}

export const About: React.FC<AboutProps> = ({ seo }) => {
  return (
    <PublicContentLayout
      title="About InternProven"
      subtitle="An independent practical-learning and skill-development platform connecting classroom theory to real-world execution."
      badge="Platform Overview"
      breadcrumbs={[{ label: 'About' }]}
      seo={seo}
      maxWidth="wide"
    >
      <div className="space-y-12">
        {/* Core Overview Card */}
        <div className="bg-white rounded-3xl p-8 sm:p-10 border border-slate-200/90 shadow-xs space-y-6">
          <div className="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-50 text-[#187A63] border border-emerald-200/60 text-xs font-semibold">
            <CheckCircle2 className="w-3.5 h-3.5" />
            <span>Independent Practical Learning Platform</span>
          </div>

          <h2 className="text-2xl sm:text-3xl font-extrabold text-[#142B4A] tracking-tight">
            Bridging Theory and Practice for Motivated Students
          </h2>

          <p className="text-base sm:text-lg text-slate-700 leading-relaxed">
            InternProven is an educational platform designed for students who want to build real, verifiable competencies before entering the workforce. Traditional coursework often emphasizes memorization and written exams over hands-on execution. InternProven provides structured virtual internship simulations that replicate the exact problem-solving, documentation, and reporting requirements found in modern organizations.
          </p>

          <p className="text-base text-slate-600 leading-relaxed">
            Our platform serves students at two distinct stages of their academic journey: high school and +2 students (+2 Science, Management, Humanities) seeking foundational research and quantitative experience, and university undergraduates (Bachelor of Science, Engineering, Business Administration, Computer Applications) working on career-track technical and analytical projects.
          </p>
        </div>

        {/* 3 Pillars Grid */}
        <div className="grid grid-cols-1 md:grid-cols-3 gap-6 sm:gap-8">
          <div className="bg-white rounded-2xl p-7 border border-slate-200/90 shadow-xs space-y-3">
            <div className="w-12 h-12 rounded-xl bg-emerald-50 text-[#187A63] flex items-center justify-center font-bold">
              <Compass className="w-6 h-6" />
            </div>
            <h3 className="text-xl font-bold text-[#142B4A]">Structured Curricula</h3>
            <p className="text-sm text-slate-600 leading-relaxed">
              Every program follows a sequential, accredited milestone syllabus. Students receive realistic scenario dossiers, datasets, and starter templates instead of passive video lectures.
            </p>
          </div>

          <div className="bg-white rounded-2xl p-7 border border-slate-200/90 shadow-xs space-y-3">
            <div className="w-12 h-12 rounded-xl bg-blue-50 text-blue-700 flex items-center justify-center font-bold">
              <FileCheck className="w-6 h-6" />
            </div>
            <h3 className="text-xl font-bold text-[#142B4A]">Objective Rubric Grading</h3>
            <p className="text-sm text-slate-600 leading-relaxed">
              Assignments are evaluated against transparent 100-point rubrics. Submissions scoring 60% or higher advance; work that requires improvement receives constructive, criteria-based feedback.
            </p>
          </div>

          <div className="bg-white rounded-2xl p-7 border border-slate-200/90 shadow-xs space-y-3">
            <div className="w-12 h-12 rounded-xl bg-indigo-50 text-indigo-700 flex items-center justify-center font-bold">
              <Award className="w-6 h-6" />
            </div>
            <h3 className="text-xl font-bold text-[#142B4A]">Verifiable Proof of Work</h3>
            <p className="text-sm text-slate-600 leading-relaxed">
              Graduates receive verifiable certificates with immutable credential IDs, cryptographic QR codes, and a shareable Skill Passport detailing verified milestones and deliverables.
            </p>
          </div>
        </div>

        {/* What We Are vs What We Are Not (Trust & Transparency) */}
        <div className="bg-white rounded-3xl p-8 sm:p-10 border border-slate-200/90 shadow-xs space-y-6">
          <h2 className="text-2xl sm:text-3xl font-extrabold text-[#142B4A] tracking-tight">
            Our Commitment to Transparency & Academic Integrity
          </h2>
          <p className="text-base text-slate-600 leading-relaxed">
            We believe trust is built on absolute clarity. Here is what you can and cannot expect from InternProven:
          </p>

          <div className="grid grid-cols-1 md:grid-cols-2 gap-6 pt-2">
            <div className="p-6 rounded-2xl bg-emerald-50/50 border border-emerald-200/70 space-y-3">
              <div className="flex items-center gap-2 text-sm font-bold text-[#187A63] uppercase tracking-wider">
                <CheckCircle2 className="w-4 h-4 shrink-0" />
                <span>What InternProven Is</span>
              </div>
              <ul className="text-sm text-slate-700 space-y-2 list-disc list-inside">
                <li>An independent practical-learning and skill-development platform.</li>
                <li>A provider of realistic, milestone-based internship simulations.</li>
                <li>A rigorous evaluation system using objective grading rubrics.</li>
                <li>A verifiable record of completed coursework and submitted projects.</li>
                <li>A tool for building employer-ready portfolios and demonstration code.</li>
              </ul>
            </div>

            <div className="p-6 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-3">
              <div className="flex items-center gap-2 text-sm font-bold text-slate-700 uppercase tracking-wider">
                <ShieldCheck className="w-4 h-4 shrink-0 text-slate-500" />
                <span>What InternProven Is Not</span>
              </div>
              <ul className="text-sm text-slate-600 space-y-2 list-disc list-inside">
                <li>Not an accredited degree-granting college or university.</li>
                <li>Not a provider of government-recognized academic qualifications.</li>
                <li>Not a job placement agency or employment guarantee service.</li>
                <li>Does not guarantee salaries, hiring, or recruitment outcomes.</li>
                <li>Does not issue certificates without verified rubric-evaluated submissions.</li>
              </ul>
            </div>
          </div>
        </div>

        {/* Call to Action Bar */}
        <div className="bg-gradient-to-r from-[#142B4A] to-[#187A63] rounded-3xl p-8 sm:p-10 text-white flex flex-col sm:flex-row items-center justify-between gap-6 shadow-md">
          <div className="space-y-2 text-center sm:text-left">
            <h3 className="text-2xl font-bold">Ready to explore our curricula?</h3>
            <p className="text-emerald-100 text-sm max-w-xl">
              Inspect our 12 structured programs, download official syllabi, and see the practical milestones waiting for you.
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

export default About;
