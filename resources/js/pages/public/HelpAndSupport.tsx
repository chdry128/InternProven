import React, { useState } from 'react';
import { Link } from '@inertiajs/react';
import PublicContentLayout, { SeoProps } from '../../layouts/PublicContentLayout';
import {
  Mail,
  ShieldCheck,
  ChevronDown,
  ChevronUp,
  HelpCircle,
  Clock,
} from 'lucide-react';

interface HelpAndSupportProps {
  seo?: SeoProps;
  supportEmailPlaceholder?: string;
  contactEmailPlaceholder?: string;
}

interface FaqItem {
  question: string;
  category: 'General' | 'Enrollment' | 'Submissions' | 'Certificates' | 'Policies';
  answer: string;
}

export const HelpAndSupport: React.FC<HelpAndSupportProps> = ({
  seo,
  supportEmailPlaceholder = 'support@internproven.in',
  contactEmailPlaceholder = 'contact@internproven.in',
}) => {
  const [openIndex, setOpenIndex] = useState<number | null>(0);
  const [selectedCategory, setSelectedCategory] = useState<string>('All');

  const faqs: FaqItem[] = [
    {
      category: 'General',
      question: 'What is InternProven?',
      answer:
        'InternProven is an independent practical-learning and skill-development platform. We provide structured, project-based virtual internship simulations where students solve authentic workplace problems, receive rubric-based evaluations, and earn verifiable credentials.',
    },
    {
      category: 'General',
      question: 'Are InternProven certificates equivalent to a university degree?',
      answer:
        'No. InternProven certificates are verifiable records of practical project completion and rubric-evaluated milestone work. They certify competency on specific deliverables, but they do not constitute accredited academic university degrees or government qualifications.',
    },
    {
      category: 'General',
      question: 'Does InternProven guarantee jobs, salaries, or placements?',
      answer:
        'No. InternProven does not guarantee employment, placements, interviews, or specific salaries. Our role is to provide rigorous, structured practical learning that enables you to build demonstration projects, a verified portfolio, and authentic skills to showcase to prospective employers.',
    },
    {
      category: 'Enrollment',
      question: 'Who is eligible to enroll in InternProven programs?',
      answer:
        'Any motivated student can enroll. We offer Junior Research programs tailored for Grade 11 and Grade 12 students (+2 Science / High School), as well as Career Track programs tailored for undergraduate and diploma students (BTech, BSc CSIT, BBA, BCA, etc.). We primarily serve students in Nepal and India, and welcome students internationally.',
    },
    {
      category: 'Enrollment',
      question: 'What is a curriculum version or batch?',
      answer:
        'When you enroll in a program, you join a specific batch (e.g., Batch 01) linked to a fixed, pinned curriculum version. This ensures that the milestones, rubrics, and deliverables required for your program remain consistent and predictable while you complete your coursework.',
    },
    {
      category: 'Submissions',
      question: 'How are my assignments graded?',
      answer:
        'Every milestone task has an explicit 100-point rubric with four criteria (such as Technical Execution, Completeness, Documentation, and Professional Presentation). Human evaluators grade your work against these rubrics. A total score of 60 out of 100 is required to pass.',
    },
    {
      category: 'Submissions',
      question: 'What happens if my submission scores below 60 points?',
      answer:
        'If a submission scores below 60 points, it is returned with constructive remarks from the evaluator identifying specific areas needing improvement. You can revise your deliverable and resubmit it through the student workspace without penalty or additional fees.',
    },
    {
      category: 'Submissions',
      question: 'Can I skip ahead to future milestone tasks?',
      answer:
        'No. Milestones are structured sequentially to promote deep learning. Milestone 1 is unlocked immediately upon enrollment; Milestone 2 unlocks as soon as your Milestone 1 submission is approved, and so forth through to the capstone deliverable.',
    },
    {
      category: 'Certificates',
      question: 'How can employers or universities verify my certificate?',
      answer:
        'Anyone can verify an InternProven certificate instantly without logging in. Every certificate includes an immutable credential ID (e.g., IP-2026-BIZ-89421) and a dynamic QR code that links directly to its public verification page at /verify/[credential-id].',
    },
    {
      category: 'Certificates',
      question: 'What is the Skill Passport?',
      answer:
        'The Skill Passport is a shareable digital profile created for students upon earning certificates. It displays your verified skills, program completions, and capstone assets with cryptographic verification badges.',
    },
    {
      category: 'Policies',
      question: 'How do refunds work at InternProven?',
      answer:
        'Refund requests are reviewed individually on a case-by-case basis. Students can email support@internproven.in with their account email, program name, and reason for the request. Determinations depend on relevant circumstances, services provided, assignment status, and applicable legal requirements.',
    },
    {
      category: 'Policies',
      question: 'Will I receive WhatsApp marketing messages if I provide my phone number?',
      answer:
        'No. Providing your phone number is required for account identification and essential administrative security. Promotional opportunity updates via WhatsApp are only sent if you explicitly check the opt-in consent box during registration or in your profile, and consent can be withdrawn at any time.',
    },
  ];

  const categories = ['All', 'General', 'Enrollment', 'Submissions', 'Certificates', 'Policies'];

  const filteredFaqs =
    selectedCategory === 'All'
      ? faqs
      : faqs.filter((faq) => faq.category === selectedCategory);

  const toggleFaq = (index: number) => {
    setOpenIndex(openIndex === index ? null : index);
  };

  return (
    <PublicContentLayout
      title="Help & Support"
      subtitle="Frequently asked questions, student guidance, and official contact channels for InternProven."
      badge="Support Center"
      breadcrumbs={[{ label: 'Help & Support' }]}
      seo={seo}
      maxWidth="wide"
    >
      <div className="space-y-12">
        {/* Quick Topics Filter */}
        <div className="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/90 shadow-xs space-y-4">
          <div className="flex flex-wrap items-center justify-between gap-4">
            <div>
              <h2 className="text-xl font-bold text-[#142B4A]">
                Frequently Asked Questions
              </h2>
              <p className="text-xs sm:text-sm text-slate-500 mt-0.5">
                Select a category to filter common questions.
              </p>
            </div>

            <div className="flex flex-wrap gap-1.5">
              {categories.map((cat) => (
                <button
                  key={cat}
                  type="button"
                  onClick={() => setSelectedCategory(cat)}
                  className={`px-3.5 py-1.5 rounded-xl text-xs font-semibold transition-all cursor-pointer ${
                    selectedCategory === cat
                      ? 'bg-[#187A63] text-white shadow-xs'
                      : 'bg-slate-100 text-slate-600 hover:bg-slate-200'
                  }`}
                >
                  {cat}
                </button>
              ))}
            </div>
          </div>

          {/* Accordion List */}
          <div className="space-y-3 pt-4 border-t border-slate-100">
            {filteredFaqs.map((faq, index) => {
              const isOpen = openIndex === index;
              return (
                <div
                  key={index}
                  className="rounded-2xl border border-slate-200/80 overflow-hidden transition-all bg-white"
                >
                  <button
                    type="button"
                    onClick={() => toggleFaq(index)}
                    className="w-full px-5 py-4 text-left flex items-center justify-between gap-4 hover:bg-slate-50 transition-colors cursor-pointer"
                    aria-expanded={isOpen}
                  >
                    <span className="font-bold text-sm sm:text-base text-[#142B4A]">
                      {faq.question}
                    </span>
                    <span className="p-1 rounded-lg text-slate-400 shrink-0">
                      {isOpen ? (
                        <ChevronUp className="w-5 h-5 text-[#187A63]" />
                      ) : (
                        <ChevronDown className="w-5 h-5" />
                      )}
                    </span>
                  </button>

                  {isOpen && (
                    <div className="px-5 pb-5 pt-1 text-sm text-slate-600 leading-relaxed border-t border-slate-100 bg-slate-50/50">
                      {faq.answer}
                    </div>
                  )}
                </div>
              );
            })}
          </div>
        </div>

        {/* Contact Information Section */}
        <div id="contact" className="bg-white rounded-3xl p-8 sm:p-10 border border-slate-200/90 shadow-xs space-y-6 scroll-mt-20">
          <div className="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-50 text-blue-700 border border-blue-200/60 text-xs font-semibold">
            <Mail className="w-3.5 h-3.5" />
            <span>Contact & Inquiries</span>
          </div>

          <h2 className="text-2xl sm:text-3xl font-extrabold text-[#142B4A] tracking-tight">
            How to Reach the InternProven Team
          </h2>

          <p className="text-sm sm:text-base text-slate-600 leading-relaxed max-w-3xl">
            Have questions about student accounts, submission evaluations, refunds, or general institutional matters? We are here to help. InternProven operates as an online educational platform serving learners in Nepal, India, and internationally. Dedicated official email inboxes ensure that your requests are documented and handled promptly.
          </p>

          {/* Response Target Notice */}
          <div className="flex items-center gap-2.5 px-4 py-3 rounded-2xl bg-emerald-50/80 border border-emerald-200/80 text-xs sm:text-sm text-[#187A63] font-semibold w-fit">
            <Clock className="w-4 h-4 shrink-0" />
            <span>We aim to respond to support enquiries within 24 hours.</span>
          </div>

          <div className="grid grid-cols-1 md:grid-cols-2 gap-6 pt-2">
            {/* Student Support Box */}
            <div className="p-6 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-3">
              <span className="text-xs font-bold uppercase tracking-wider text-slate-500">
                Student Support, Refunds & Privacy
              </span>
              <div className="flex items-center gap-2.5">
                <div className="w-10 h-10 rounded-xl bg-emerald-50 text-[#187A63] flex items-center justify-center font-bold shrink-0">
                  <Mail className="w-5 h-5" />
                </div>
                <div>
                  <a
                    href={`mailto:${supportEmailPlaceholder}`}
                    className="text-base font-bold text-[#187A63] hover:underline break-all"
                  >
                    {supportEmailPlaceholder}
                  </a>
                  <p className="text-xs text-slate-500">
                    Student accounts, submissions, refunds, and data requests
                  </p>
                </div>
              </div>
              <p className="text-xs text-slate-500 leading-relaxed pt-2 border-t border-slate-200/60">
                Please write from your registered account email and include your program title or credential ID for faster resolution.
              </p>
            </div>

            {/* General Enquiries Box */}
            <div className="p-6 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-3">
              <span className="text-xs font-bold uppercase tracking-wider text-slate-500">
                General Enquiries & Institutional Relations
              </span>
              <div className="flex items-center gap-2.5">
                <div className="w-10 h-10 rounded-xl bg-blue-50 text-blue-700 flex items-center justify-center font-bold shrink-0">
                  <HelpCircle className="w-5 h-5" />
                </div>
                <div>
                  <a
                    href={`mailto:${contactEmailPlaceholder}`}
                    className="text-base font-bold text-slate-900 hover:text-[#187A63] hover:underline break-all"
                  >
                    {contactEmailPlaceholder}
                  </a>
                  <p className="text-xs text-slate-500">
                    General questions, partnerships, and legal correspondence
                  </p>
                </div>
              </div>
              <p className="text-xs text-slate-500 leading-relaxed pt-2 border-t border-slate-200/60">
                For certificate verification inquiries, third-party institutions can verify credentials directly at <Link href="/verify" className="text-[#187A63] underline font-semibold">/verify</Link> without requesting manual confirmation.
              </p>
            </div>
          </div>
        </div>

        {/* Verification Fast Access */}
        <div className="bg-gradient-to-r from-[#142B4A] to-[#187A63] rounded-3xl p-8 sm:p-10 text-white flex flex-col sm:flex-row items-center justify-between gap-6 shadow-md">
          <div className="space-y-2 text-center sm:text-left">
            <h3 className="text-2xl font-bold">Looking to verify a student certificate?</h3>
            <p className="text-emerald-100 text-sm max-w-xl">
              Use our public verification tool to inspect any issued credential ID against the official registry.
            </p>
          </div>
          <div className="flex items-center gap-3 shrink-0">
            <Link
              href="/verify"
              className="px-6 py-3 bg-white text-[#142B4A] hover:bg-emerald-50 rounded-xl font-bold text-sm shadow-xs transition-colors flex items-center gap-2"
            >
              <ShieldCheck className="w-4 h-4 text-[#187A63]" />
              <span>Verify Certificate</span>
            </Link>
          </div>
        </div>
      </div>
    </PublicContentLayout>
  );
};

export default HelpAndSupport;
