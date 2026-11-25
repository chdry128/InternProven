import React from 'react';
import { Link } from '@inertiajs/react';
import PublicContentLayout, { SeoProps } from '../../layouts/PublicContentLayout';
import {
  UserPlus,
  Compass,
  FolderGit2,
  FileCode2,
  UploadCloud,
  CheckCircle2,
  Award,
  ArrowRight,
  ShieldCheck,
  RotateCcw,
} from 'lucide-react';

interface HowItWorksProps {
  seo?: SeoProps;
}

export const HowItWorks: React.FC<HowItWorksProps> = ({ seo }) => {
  const steps = [
    {
      step: '01',
      title: 'Create an Account',
      subtitle: 'Free registration with academic and contact details',
      icon: UserPlus,
      color: 'emerald',
      description:
        'Register with your name, verified email, university or high school institution, degree program, and contact number. Choose whether to receive opportunity updates via WhatsApp.',
      details: [
        'Secure password protection and account creation',
        'Academic level selection: +2 Junior Research or Bachelor Career Track',
        'Country selection supporting Nepal, India, and international students',
      ],
    },
    {
      step: '02',
      title: 'Explore Available Programs',
      subtitle: 'Browse 12 structured multi-disciplinary programs',
      icon: Compass,
      color: 'blue',
      description:
        'Explore our diverse curriculum catalog spanning software engineering, data analytics, business consulting, accounting, cybersecurity, life sciences, environmental auditing, mathematics, and product design.',
      details: [
        'Filter by academic tier (+2 Science / Junior vs. Bachelor Career Track)',
        'Inspect prerequisites, estimated weekly effort, and capstone deliverables',
        'Download the official, multi-page Syllabus PDF for any program before enrolling',
      ],
    },
    {
      step: '03',
      title: 'Enroll in an Active Batch',
      subtitle: 'Structured cohort schedules with immutable curriculum versions',
      icon: FolderGit2,
      color: 'indigo',
      description:
        'Enroll in an open cohort (e.g., Batch 01). Each batch follows a pinned curriculum version, ensuring that assignment requirements remain stable and predictable throughout your learning period.',
      details: [
        'Instant enrollment confirmation and task unlock',
        'Access to official verifiable offer letters',
        'Clear milestone timeline and completion roadmap',
      ],
    },
    {
      step: '04',
      title: 'Complete Practical Assignments',
      subtitle: 'Hands-on problem solving using real starter kits',
      icon: FileCode2,
      color: 'teal',
      description:
        'Work sequentially through 8 to 10 milestone tasks. Each assignment presents a realistic workplace scenario (e.g. analyzing Himalayan retail sales, conducting vulnerability assessments, or building responsive web apps).',
      details: [
        'Downloadable client briefs, datasets (.csv, .xlsx), and starter templates',
        'Sequential unlocking: Milestone 1 is open immediately; subsequent tasks unlock upon approval',
        'Curated textbook references and step-by-step supervisor guidance',
      ],
    },
    {
      step: '05',
      title: 'Submit Work for Evaluation',
      subtitle: 'Upload files and project repository links',
      icon: UploadCloud,
      color: 'amber',
      description:
        'Submit completed deliverables through the student workspace. Depending on the task, you can upload reports, spreadsheets, code files, and provide GitHub repository or live demonstration URLs.',
      details: [
        'Accepted file formats: PDF, DOCX, XLSX, CSV, ZIP, and code files',
        'Optional notes and GitHub repository submission links',
        'Submission confirmation and review queue tracking',
      ],
    },
    {
      step: '06',
      title: 'Receive Feedback & Revisions',
      subtitle: 'Transparent 100-point rubric evaluation',
      icon: RotateCcw,
      color: 'rose',
      description:
        'Human evaluators grade each submission against an explicit 100-point rubric. Submissions scoring 60 points or higher pass and immediately unlock the next milestone. If a submission requires improvements, evaluators provide criteria-based feedback so you can revise and resubmit without penalty.',
      details: [
        'Detailed breakdown across 4 explicit grading criteria',
        'Constructive feedback notes from lead evaluators',
        'Unlimited revisions until the passing score (60/100) is achieved',
      ],
    },
    {
      step: '07',
      title: 'Complete Program & Access Credentials',
      subtitle: 'Verifiable certificate, QR verification, and Skill Passport',
      icon: Award,
      color: 'emerald',
      description:
        'Upon completing all milestones, you graduate! Access your official completion certificate featuring a unique immutable credential ID, embedded verification QR code, and your public Skill Passport.',
      details: [
        'Instant public verification at /verify/[credential-id] with zero login required',
        'High-resolution PDF certificate with cryptographic security elements',
        'Publicly shareable Skill Passport showcasing verified competency badges',
      ],
    },
  ];

  return (
    <PublicContentLayout
      title="How InternProven Works"
      subtitle="A step-by-step guide to our real, transparent practical-learning and evaluation process."
      badge="The 7-Step Workflow"
      breadcrumbs={[{ label: 'How It Works' }]}
      seo={seo}
      maxWidth="wide"
    >
      <div className="space-y-12">
        {/* Intro Card */}
        <div className="bg-white rounded-3xl p-8 sm:p-10 border border-slate-200/90 shadow-xs space-y-4">
          <h2 className="text-2xl sm:text-3xl font-extrabold text-[#142B4A] tracking-tight">
            Real Work. Real Feedback. Real Verification.
          </h2>
          <p className="text-base sm:text-lg text-slate-700 leading-relaxed">
            InternProven is built around an honest, practical workflow. There are no automated instant badges, no passive multiple-choice shortcuts, and no unearned credentials. From your first assignment to your final capstone deliverable, you execute real work, receive structured evaluator feedback, and build a portfolio backed by verified milestones.
          </p>
        </div>

        {/* 7-Step Vertical Sequence */}
        <div className="space-y-6">
          {steps.map((item) => {
            const Icon = item.icon;
            return (
              <div
                key={item.step}
                className="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/90 shadow-xs hover:border-[#187A63]/40 transition-all flex flex-col md:flex-row items-start gap-6"
              >
                {/* Step Number & Icon */}
                <div className="flex md:flex-col items-center gap-3 shrink-0">
                  <div className="w-14 h-14 rounded-2xl bg-emerald-50 border border-emerald-200/80 text-[#187A63] flex items-center justify-center font-bold text-xl shadow-xs">
                    <Icon className="w-7 h-7" />
                  </div>
                  <span className="font-mono text-xs font-bold px-2.5 py-1 rounded-md bg-slate-100 text-slate-700">
                    STEP {item.step}
                  </span>
                </div>

                {/* Content */}
                <div className="flex-1 space-y-3">
                  <div>
                    <h3 className="text-xl sm:text-2xl font-bold text-[#142B4A]">
                      {item.title}
                    </h3>
                    <p className="text-xs sm:text-sm font-semibold text-[#187A63] mt-0.5">
                      {item.subtitle}
                    </p>
                  </div>

                  <p className="text-sm sm:text-base text-slate-700 leading-relaxed">
                    {item.description}
                  </p>

                  {/* Highlights Bullet List */}
                  <div className="bg-slate-50 rounded-2xl p-4 border border-slate-200/70">
                    <ul className="text-xs sm:text-sm text-slate-600 space-y-1.5">
                      {item.details.map((detail, idx) => (
                        <li key={idx} className="flex items-start gap-2">
                          <CheckCircle2 className="w-4 h-4 text-[#187A63] shrink-0 mt-0.5" />
                          <span>{detail}</span>
                        </li>
                      ))}
                    </ul>
                  </div>
                </div>
              </div>
            );
          })}
        </div>

        {/* Evaluation Summary Banner */}
        <div className="bg-white rounded-3xl p-8 sm:p-10 border border-slate-200/90 shadow-xs space-y-4">
          <div className="flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-[#187A63]">
            <ShieldCheck className="w-4 h-4" />
            <span>Pedagogical Standard</span>
          </div>
          <h3 className="text-2xl font-bold text-[#142B4A]">
            The 60% Passing Standard: Why It Matters
          </h3>
          <p className="text-sm sm:text-base text-slate-600 leading-relaxed">
            In our platform, each task requires a minimum score of 60 out of 100 on its rubric to unlock the next assignment. If a submission falls below 60, it is not marked as failed; instead, the student receives clear, specific remarks on what needs improvement and may resubmit. This mastery-based learning model ensures that every completed certificate reflects genuine competence.
          </p>
          <div className="pt-2">
            <Link
              href="/learning-approach"
              className="inline-flex items-center gap-1.5 text-sm font-semibold text-[#187A63] hover:underline"
            >
              <span>Read more about our Learning Approach & Rubric Architecture</span>
              <ArrowRight className="w-4 h-4" />
            </Link>
          </div>
        </div>

        {/* Call to Action */}
        <div className="bg-gradient-to-r from-[#142B4A] to-[#187A63] rounded-3xl p-8 sm:p-10 text-white flex flex-col sm:flex-row items-center justify-between gap-6 shadow-md">
          <div className="space-y-2 text-center sm:text-left">
            <h3 className="text-2xl font-bold">Start Your First Milestone</h3>
            <p className="text-emerald-100 text-sm max-w-xl">
              Create your account in 2 minutes and inspect the milestone requirements for all 12 programs.
            </p>
          </div>
          <div className="flex items-center gap-3 shrink-0">
            <Link
              href="/register"
              className="px-6 py-3 bg-white text-[#142B4A] hover:bg-emerald-50 rounded-xl font-bold text-sm shadow-xs transition-colors flex items-center gap-2"
            >
              <span>Sign Up Free</span>
              <ArrowRight className="w-4 h-4" />
            </Link>
          </div>
        </div>
      </div>
    </PublicContentLayout>
  );
};

export default HowItWorks;
