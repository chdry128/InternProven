import React, { useState } from 'react';
import { Head, Link, router } from '@inertiajs/react';
import PublicLayout from '../../layouts/PublicLayout';
import { StudentLayout } from '../../layouts/student-layout';
import {
  CheckCircle2,
  Clock,
  Lock,
  ArrowRight,
  ShieldCheck,
  FileText,
  GraduationCap,
  Check,
  ExternalLink,
  AlertCircle,
  School,
  ChevronRight,
  Download,
  BookOpen,
} from 'lucide-react';
import type { InternshipProgram } from '../../types/internship';
import { trackEvent } from '../../lib/analytics';

export interface TaskItem {
  id: string;
  number: number;
  taskNumber?: number;
  title: string;
  brief_description?: string;
  short_description?: string;
  shortDescription?: string;
  estimatedHours?: string;
  estimated_hours?: string;
  submissionType: string;
  icon?: string;
  status: string;
  isLocked?: boolean;
}

export interface InternshipDetailPageProps {
  slug?: string;
  program?: InternshipProgram | any;
  internship?: any;
  tasks?: TaskItem[];
  taskTitles?: TaskItem[];
  fullTasks?: any[] | null;
  userSubmissions?: Record<string, any> | null;
  userState?: 'guest' | 'student_not_enrolled' | 'student_enrolled';
  enrollment?: any;
  enrollmentStatus?: string;
  isEnrolled?: boolean;
  enrollmentFee?: number | string;
  currency?: string;
  isFree?: boolean;
  studentPayment?: {
    id?: number | string;
    reference?: string;
    paymentReference?: string;
    payment_reference?: string;
    status: 'pending' | 'under_review' | 'approved' | 'rejected';
    amount: number;
    currency: string;
    transactionId?: string | null;
    submittedAt?: string | null;
    adminNote?: string | null;
  } | null;
  seo?: {
    title: string;
    description: string;
    ogTitle: string;
    ogDescription: string;
    ogType: string;
    ogUrl: string;
    ogImage?: string;
    canonical: string;
    twitterCard?: string;
    twitterTitle?: string;
    twitterDescription?: string;
    twitterImage?: string;
  };
  schemaJson?: any;
  onNavigate?: (path: string, slug?: string) => void;
}

export const InternshipDetailPage: React.FC<InternshipDetailPageProps> = ({
  slug: _slug,
  program: propProgram,
  internship: propInternship,
  tasks: propTasks,
  taskTitles = [],
  userState = 'guest',
  isEnrolled: _isEnrolled = false,
  enrollmentFee: propFee,
  currency: propCurrency = 'NPR',
  isFree: propIsFree,
  studentPayment,
  seo,
  schemaJson: propSchemaJson,
}) => {
  const [downloadNotice, setDownloadNotice] = useState<string | null>(null);
  const [enrolling, setEnrolling] = useState<boolean>(false);
  const [enrollError, setEnrollError] = useState<string | null>(null);

  // Normalise program metadata
  const program = propProgram || propInternship;
  const enrollmentFee = propFee !== undefined ? Number(propFee) : Number(program?.enrollment_fee || program?.enrollmentFee || 0);
  const currency = propCurrency || program?.currency || 'NPR';
  const isFree = propIsFree !== undefined ? propIsFree : enrollmentFee <= 0;
  const isJunior = (program?.academicTier || program?.academic_tier) === 'junior';
  const targetAudience = program?.targetAudience || program?.target_audience;
  const finalProjectTitle = program?.finalProjectTitle || program?.final_project_title;
  const curriculumConnections = program?.curriculumConnections || program?.curriculum_connections;

  // Resolve payment reference safely across snake_case and camelCase
  const paymentRef = studentPayment?.paymentReference || studentPayment?.reference || studentPayment?.payment_reference || '';

  // Use full tasks if enrolled, otherwise safe task titles
  const effectiveTasks: TaskItem[] =
    userState === 'student_enrolled' && propTasks && propTasks.length > 0
      ? propTasks
      : taskTitles && taskTitles.length > 0
      ? taskTitles
      : propTasks || [];

  const handleDownloadSyllabus = () => {
    if (program?.slug || program?.id) {
      window.location.href = `/internships/${program.slug || program.id}/syllabus`;
      setDownloadNotice('Syllabus PDF download initiated.');
      setTimeout(() => setDownloadNotice(null), 3500);
    }
  };

  const handleEnroll = () => {
    if (userState === 'guest') {
      router.visit('/register');
      return;
    }
    if (studentPayment && studentPayment.status !== 'approved' && paymentRef) {
      router.visit(`/payments/checkout/${paymentRef}`);
      return;
    }
    if (program?.id) {
      setEnrolling(true);
      setEnrollError(null);
      router.post(
        `/internships/${program.id}/enroll`,
        {},
        {
          preserveScroll: true,
          onSuccess: () => {
            setEnrolling(false);
            trackEvent('enroll', { programId: program.id, title: program.title });
          },
          onError: () => {
            setEnrolling(false);
            setEnrollError('Failed to enroll. Please try again.');
          },
        }
      );
    }
  };

  const handleContinueTask = () => {
    if (program?.nextTaskId) {
      router.visit(`/tasks/${program.nextTaskId}`);
    } else if (program?.slug) {
      router.visit(`/tasks?internship=${program.slug}`);
    } else {
      router.visit('/tasks');
    }
  };

  if (!program) {
    const notFoundContent = (
      <div className="flex flex-col items-center justify-center py-20 px-4 text-center max-w-lg mx-auto">
        <div className="w-16 h-16 rounded-2xl bg-slate-100 flex items-center justify-center text-slate-400 mb-4">
          <BookOpen className="w-8 h-8" />
        </div>
        <h1 className="text-2xl font-extrabold text-[#142B4A]">Program Not Found</h1>
        <p className="text-sm text-slate-600 mt-2 mb-6">
          The requested internship could not be found or has not been published yet.
        </p>
        <Link
          href="/#catalog"
          className="px-6 py-2.5 rounded-xl bg-[#187A63] text-white font-semibold hover:bg-[#13614F] transition-all shadow-xs"
        >
          Browse All Internships
        </Link>
      </div>
    );

    return userState === 'guest' ? (
      <PublicLayout>{notFoundContent}</PublicLayout>
    ) : (
      <StudentLayout currentPath="explore_internships">{notFoundContent}</StudentLayout>
    );
  }

  // SEO & Course Structured Data
  const jsonLdData = propSchemaJson || program.schemaJson || {
    '@context': 'https://schema.org',
    '@type': 'Course',
    name: program.title,
    description: program.tagline || program.short_description || program.description,
    url: seo?.canonical || (typeof window !== 'undefined' ? window.location.href : `https://internproven.in/internships/${program.slug}`),
    provider: {
      '@type': 'Organization',
      name: 'InternProven',
      sameAs: 'https://internproven.in',
      logo: 'https://internproven.in/favicon.ico',
    },
    educationalCredentialAwarded: 'InternProven Certificate of Completion',
    hasCourseInstance: {
      '@type': 'CourseInstance',
      courseMode: 'Online',
      courseWorkload: program.weeklyEffort || '6–8 hours per week',
    },
    inLanguage: 'en',
    isAccessibleForFree: isFree,
  };

  const pageContent = (
    <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12 w-full">
      <Head>
        <title>{seo?.title || `${program.title} — InternProven Internship`}</title>
        <meta
          head-key="description"
          name="description"
          content={seo?.description || program.short_description || program.description}
        />
        <link head-key="canonical" rel="canonical" href={seo?.canonical || (typeof window !== 'undefined' ? window.location.href : `https://internproven.in/internships/${program.slug}`)} />
        <meta head-key="og:title" property="og:title" content={seo?.ogTitle || program.title} />
        <meta
          head-key="og:description"
          property="og:description"
          content={seo?.ogDescription || program.short_description || program.description}
        />
        <meta head-key="og:type" property="og:type" content={seo?.ogType || 'article'} />
        <meta head-key="og:url" property="og:url" content={seo?.ogUrl || (typeof window !== 'undefined' ? window.location.href : `https://internproven.in/internships/${program.slug}`)} />
        <meta head-key="og:image" property="og:image" content={seo?.ogImage || '/og-image.png'} />
        <meta head-key="twitter:card" name="twitter:card" content={seo?.twitterCard || 'summary_large_image'} />
        <meta head-key="twitter:title" name="twitter:title" content={seo?.twitterTitle || seo?.ogTitle || program.title} />
        <meta head-key="twitter:description" name="twitter:description" content={seo?.twitterDescription || seo?.ogDescription || program.short_description || program.description} />
        <meta head-key="twitter:image" name="twitter:image" content={seo?.twitterImage || seo?.ogImage || '/og-image.png'} />
        <script head-key="ld-json" type="application/ld+json">{JSON.stringify(jsonLdData)}</script>
      </Head>

      {/* Task 1.6: Breadcrumb Navigation */}
      <nav
        aria-label="Breadcrumb"
        className="flex items-center gap-2 text-xs sm:text-sm text-slate-500 mb-6 sm:mb-8 flex-wrap"
      >
        <Link href="/" className="hover:text-[#187A63] transition-colors font-medium">
          Home
        </Link>
        <ChevronRight className="w-3.5 h-3.5 text-slate-400 shrink-0" />
        <Link
          href="/programs"
          className="hover:text-[#187A63] transition-colors font-medium text-slate-600"
        >
          Programs
        </Link>
        <ChevronRight className="w-3.5 h-3.5 text-slate-400 shrink-0" />
        <span className="font-semibold text-slate-900 truncate max-w-[150px] sm:max-w-md">
          {program.title}
        </span>
      </nav>

      {/* Feedback Alert if Action Triggered */}
      {downloadNotice && (
        <div className="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900 flex items-center gap-3">
          <CheckCircle2 className="w-5 h-5 text-[#187A63] shrink-0" />
          <span className="text-sm font-medium">{downloadNotice}</span>
        </div>
      )}

      {enrollError && (
        <div className="mb-6 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-900 flex items-center gap-3">
          <AlertCircle className="w-5 h-5 text-rose-600 shrink-0" />
          <span className="text-sm font-medium">{enrollError}</span>
        </div>
      )}

      {/* Hero Section */}
      <section className="bg-white rounded-3xl border border-slate-200/90 p-5 sm:p-10 shadow-xs mb-8 sm:mb-12">
        <div className="max-w-4xl space-y-4">
          <div className="flex flex-wrap items-center gap-2">
            {isJunior && (
              <span className="px-3.5 py-1 rounded-full bg-[#187A63] text-white text-xs font-bold shadow-xs flex items-center gap-1.5">
                <School className="w-3.5 h-3.5" />
                InternProven Junior
              </span>
            )}
            <span className="px-3 py-1 rounded-full bg-emerald-50 text-emerald-800 border border-emerald-200/80 text-xs font-semibold">
              {program.discipline}
            </span>
            {targetAudience && (
              <span className="px-3 py-1 rounded-full bg-slate-100 text-[#142B4A] text-xs font-bold border border-slate-200">
                {targetAudience}
              </span>
            )}
            <span className="px-3 py-1 rounded-full bg-slate-100 text-slate-700 text-xs font-medium border border-slate-200">
              {program.level}
            </span>
            {isFree ? (
              <span className="px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 text-xs font-bold border border-emerald-300">
                Free Program
              </span>
            ) : (
              <span className="px-3 py-1 rounded-full bg-indigo-50 text-indigo-800 text-xs font-bold border border-indigo-200">
                {currency} {enrollmentFee.toLocaleString()}
              </span>
            )}
            <span className="text-xs text-slate-500 font-medium flex items-center gap-1.5 ml-1">
              <span className="w-1.5 h-1.5 rounded-full bg-slate-300" />
              {program.totalTasks} milestone tasks · {program.estimatedDuration} · English &amp; Nepali
            </span>
          </div>

          <h1 className="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-[#142B4A] tracking-tight leading-tight">
            {program.title}
          </h1>

          {finalProjectTitle && (
            <div className="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-xl bg-slate-100 text-slate-800 text-xs sm:text-sm font-semibold border border-slate-200 w-fit max-w-full">
              <FileText className="w-4 h-4 text-[#187A63] shrink-0" />
              <span className="truncate">Capstone Project: <strong className="text-[#142B4A]">{finalProjectTitle}</strong></span>
            </div>
          )}

          {program.short_description && (
            <p className="text-base sm:text-lg font-medium text-[#187A63] leading-relaxed">
              {program.short_description}
            </p>
          )}

          <p className="text-sm sm:text-base text-slate-600 leading-relaxed max-w-3xl">
            {program.description}
          </p>

          {/* Hero CTAs varying by user state */}
          <div className="pt-4 flex flex-col sm:flex-row items-stretch sm:items-center gap-3.5">
            {userState === 'guest' ? (
              <Link
                href="/register"
                className="px-7 py-3.5 text-sm sm:text-base font-bold text-white bg-[#187A63] hover:bg-[#13614F] rounded-xl shadow-xs hover:shadow-sm transition-all flex items-center justify-center gap-2 text-center"
              >
                <span>Sign up to start</span>
                <ArrowRight className="w-4 h-4" />
              </Link>
            ) : userState === 'student_not_enrolled' ? (
              studentPayment && studentPayment.status === 'under_review' ? (
                <Link
                  href={paymentRef ? `/payments/checkout/${paymentRef}` : '#'}
                  className="px-7 py-3.5 text-sm sm:text-base font-bold text-white bg-blue-600 hover:bg-blue-700 rounded-xl shadow-xs transition-all flex items-center justify-center gap-2"
                >
                  <Clock className="w-4 h-4" />
                  <span>Payment Under Review</span>
                </Link>
              ) : studentPayment && studentPayment.status === 'rejected' ? (
                <Link
                  href={paymentRef ? `/payments/checkout/${paymentRef}` : '#'}
                  className="px-7 py-3.5 text-sm sm:text-base font-bold text-white bg-red-600 hover:bg-red-700 rounded-xl shadow-xs transition-all flex items-center justify-center gap-2"
                >
                  <AlertCircle className="w-4 h-4" />
                  <span>Resubmit Payment Proof</span>
                </Link>
              ) : studentPayment && studentPayment.status === 'pending' ? (
                <Link
                  href={paymentRef ? `/payments/checkout/${paymentRef}` : '#'}
                  className="px-7 py-3.5 text-sm sm:text-base font-bold text-white bg-amber-600 hover:bg-amber-700 rounded-xl shadow-xs transition-all flex items-center justify-center gap-2"
                >
                  <Clock className="w-4 h-4" />
                  <span>Complete Payment Proof</span>
                </Link>
              ) : (
                <button
                  type="button"
                  onClick={handleEnroll}
                  disabled={enrolling}
                  className="px-7 py-3.5 text-sm sm:text-base font-bold text-white bg-[#187A63] hover:bg-[#13614F] rounded-xl shadow-xs hover:shadow-sm transition-all flex items-center justify-center gap-2 cursor-pointer disabled:opacity-50"
                >
                  <School className="w-4 h-4" />
                  <span>
                    {enrolling
                      ? 'Processing...'
                      : isFree
                      ? 'Enroll now'
                      : `Enroll & Pay ${currency} ${enrollmentFee.toLocaleString()}`}
                  </span>
                </button>
              )
            ) : (
              <button
                type="button"
                onClick={handleContinueTask}
                className="px-7 py-3.5 text-sm sm:text-base font-bold text-white bg-[#142B4A] hover:bg-[#0F2038] rounded-xl shadow-xs hover:shadow-sm transition-all flex items-center justify-center gap-2 cursor-pointer"
              >
                <span>Continue to next task</span>
                <ArrowRight className="w-4 h-4" />
              </button>
            )}

            <button
              type="button"
              onClick={handleDownloadSyllabus}
              className="px-5 py-3 text-sm font-semibold text-slate-700 bg-slate-50 hover:bg-slate-100 border border-slate-200 rounded-xl transition-all flex items-center justify-center gap-2 cursor-pointer"
            >
              <Download className="w-4 h-4 text-slate-500" />
              <span>Download syllabus (PDF)</span>
            </button>
          </div>
        </div>
      </section>

      {/* Main Two-Column Responsive Layout Grid (70% main / 30% sticky sidebar) */}
      <div className="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-start">
        {/* Left Column: Overview & Tasks (8 cols desktop) */}
        <div className="lg:col-span-8 space-y-8 sm:space-y-10">
          {/* Section: +2 Safety Notice (for Junior Programs) */}
          {isJunior && (
            <section className="bg-amber-50/90 rounded-2xl border border-amber-200/90 p-5 sm:p-6 shadow-xs flex items-start gap-3.5">
              <ShieldCheck className="w-5 h-5 text-amber-700 shrink-0 mt-0.5" />
              <div className="space-y-1">
                <h2 className="text-xs sm:text-sm font-bold text-amber-950 uppercase tracking-wider">
                  +2 Secondary School Safety &amp; Educational Simulation Notice
                </h2>
                <p className="text-xs sm:text-sm text-amber-800 leading-relaxed">
                  All tasks in this InternProven Junior program are structured exclusively as educational simulations and non-hazardous observational inquiries. Fieldwork is strictly limited to safe public areas or domestic verges with no hazardous chemicals, high-voltage mains, or live wildlife handling.
                </p>
              </div>
            </section>
          )}

          {/* Section: +2 Curriculum Connections (for Junior Programs) */}
          {isJunior && curriculumConnections && Object.keys(curriculumConnections).length > 0 && (
            <section className="bg-white rounded-2xl border border-slate-200/90 p-6 sm:p-7 shadow-xs space-y-4">
              <div className="flex items-center gap-2.5">
                <div className="w-8 h-8 rounded-lg bg-indigo-50 text-indigo-700 flex items-center justify-center">
                  <BookOpen className="w-5 h-5" />
                </div>
                <div>
                  <h2 className="text-lg sm:text-xl font-bold text-[#142B4A] tracking-tight">
                    +2 Science Curriculum Connections
                  </h2>
                  <p className="text-xs text-slate-500">How this program connects with Grade 11 &amp; 12 concepts in Nepal</p>
                </div>
              </div>
              <div className="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1">
                {Object.entries(curriculumConnections).map(([subject, topics]) => (
                  <div key={subject} className="p-3.5 rounded-xl bg-slate-50 border border-slate-200/70 space-y-1">
                    <span className="text-xs font-bold text-[#187A63] uppercase tracking-wider">{subject}</span>
                    <p className="text-xs text-slate-700 leading-relaxed">{String(topics)}</p>
                  </div>
                ))}
              </div>
            </section>
          )}

          {/* Section: Learning Outcomes */}
          {program.learningOutcomes && program.learningOutcomes.length > 0 && (
            <section className="bg-white rounded-2xl border border-slate-200/90 p-6 sm:p-7 shadow-xs space-y-4">
              <div className="flex items-center gap-2.5">
                <div className="w-8 h-8 rounded-lg bg-emerald-50 text-[#187A63] flex items-center justify-center">
                  <Check className="w-5 h-5 stroke-[2.5]" />
                </div>
                <h2 className="text-lg sm:text-xl font-bold text-[#142B4A] tracking-tight">
                  What you will practice &amp; master
                </h2>
              </div>
              <div className="grid grid-cols-1 sm:grid-cols-2 gap-2.5 pt-1">
                {program.learningOutcomes.map((item: string, idx: number) => (
                  <div
                    key={idx}
                    className="flex items-start gap-2.5 p-3 rounded-xl bg-slate-50 border border-slate-200/60"
                  >
                    <CheckCircle2 className="w-4 h-4 text-[#187A63] shrink-0 mt-0.5" />
                    <span className="text-xs sm:text-sm font-medium text-slate-700 leading-snug">
                      {item}
                    </span>
                  </div>
                ))}
              </div>
            </section>
          )}

          {/* Section: Prerequisites / Competencies */}
          {program.prerequisites && program.prerequisites.length > 0 && (
            <section className="bg-white rounded-2xl border border-slate-200/90 p-6 sm:p-7 shadow-xs space-y-3">
              <h2 className="text-base sm:text-lg font-bold text-[#142B4A] tracking-tight">
                Recommended Prerequisites
              </h2>
              <div className="flex flex-wrap gap-2">
                {program.prerequisites.map((prereq: string, idx: number) => (
                  <span
                    key={idx}
                    className="px-3 py-1.5 rounded-lg bg-slate-100 text-slate-700 text-xs font-semibold border border-slate-200"
                  >
                    {prereq}
                  </span>
                ))}
              </div>
            </section>
          )}

          {/* Section: Weekly Curriculum Structure */}
          {program.weeklyBreakdown && program.weeklyBreakdown.length > 0 && (
            <section className="bg-white rounded-2xl border border-slate-200/90 p-6 sm:p-7 shadow-xs space-y-4">
              <div className="flex items-center gap-2.5">
                <div className="w-8 h-8 rounded-lg bg-emerald-50 text-[#187A63] flex items-center justify-center">
                  <Clock className="w-5 h-5 stroke-[2.5]" />
                </div>
                <div>
                  <h2 className="text-lg sm:text-xl font-bold text-[#142B4A] tracking-tight">
                    Weekly Curriculum &amp; Learning Schedule
                  </h2>
                  <p className="text-xs text-slate-500">
                    Structured multi-week progression balancing theory review, hands-on tasks, and capstone delivery.
                  </p>
                </div>
              </div>

              <div className="grid grid-cols-1 md:grid-cols-2 gap-3 pt-1">
                {program.weeklyBreakdown.map((item: any, idx: number) => (
                  <div
                    key={idx}
                    className="p-4 rounded-xl bg-slate-50 border border-slate-200/70 space-y-1.5"
                  >
                    <div className="flex items-center justify-between text-xs">
                      <span className="font-bold text-[#187A63] uppercase tracking-wider">
                        {item.week}
                      </span>
                      <span className="font-medium text-slate-600 bg-white px-2 py-0.5 rounded border border-slate-200/60">
                        {item.focus}
                      </span>
                    </div>
                    <p className="text-xs text-slate-700 leading-relaxed font-normal">
                      {item.tasks}
                    </p>
                  </div>
                ))}
              </div>
            </section>
          )}

          {/* Section: Milestone Tasks */}
          <section className="bg-white rounded-2xl border border-slate-200/90 p-6 sm:p-7 shadow-xs space-y-6">
            <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-2 border-b border-slate-100">
              <div>
                <h2 className="text-xl sm:text-2xl font-bold text-[#142B4A] tracking-tight">
                  Milestone Tasks ({program.totalTasks})
                </h2>
                <p className="text-xs sm:text-sm text-slate-500 mt-0.5">
                  Sequential industry tasks reviewed against rigorous rubric standards
                </p>
              </div>

              {userState === 'student_enrolled' && (
                <span className="text-xs font-bold text-[#187A63] bg-emerald-50 border border-emerald-200 px-3 py-1 rounded-full w-fit">
                  {program.completedTasks || 0} of {program.totalTasks} Completed
                </span>
              )}
            </div>

            {/* Task Cards List */}
            {effectiveTasks.length === 0 ? (
              <div className="p-8 text-center bg-slate-50 rounded-2xl text-slate-500 text-sm border border-slate-200">
                Tasks coming soon. Curriculum milestones are being finalized by technical supervisors.
              </div>
            ) : (
              <div className="space-y-3.5">
                {effectiveTasks.map((task, idx) => {
                  const taskNum = task.taskNumber || task.number || idx + 1;
                  const brief =
                    task.brief_description ||
                    task.short_description ||
                    task.shortDescription ||
                    'Practical deliverable project evaluated against standard rubrics.';
                  const estTime = task.estimatedHours || task.estimated_hours || '4-6 hours';
                  const isUnlocked = userState === 'student_enrolled' && !task.isLocked;

                  return (
                    <div
                      key={task.id || taskNum}
                      className={`p-4 sm:p-5 rounded-2xl border transition-all duration-150 flex flex-col sm:flex-row sm:items-center justify-between gap-4 ${
                        task.status === 'approved'
                          ? 'bg-emerald-50/40 border-emerald-200'
                          : task.status === 'revision_requested'
                          ? 'bg-amber-50/50 border-amber-300'
                          : task.status === 'in_progress'
                          ? 'bg-slate-50 border-slate-300 shadow-2xs'
                          : 'bg-white border-slate-200/80 hover:border-slate-300'
                      }`}
                    >
                      {/* Left: Number + Title + Brief */}
                      <div className="flex items-start gap-3.5 min-w-0">
                        <div
                          className={`w-9 h-9 rounded-xl flex items-center justify-center font-bold text-xs shrink-0 mt-0.5 ${
                            task.status === 'approved'
                              ? 'bg-emerald-600 text-white'
                              : task.status === 'revision_requested'
                              ? 'bg-amber-500 text-white'
                              : isUnlocked
                              ? 'bg-[#142B4A] text-white'
                              : 'bg-slate-100 text-slate-500 border border-slate-200'
                          }`}
                        >
                          {task.status === 'approved' ? (
                            <Check className="w-4 h-4 stroke-[3]" />
                          ) : (
                            taskNum
                          )}
                        </div>

                        <div className="space-y-1 min-w-0">
                          <h3 className="text-sm sm:text-base font-bold text-[#142B4A] leading-snug">
                            {taskNum}. {task.title}
                          </h3>

                          {/* Brief description safe for public & enrolled */}
                          <p className="text-xs text-slate-600 leading-relaxed line-clamp-2">
                            {brief}
                          </p>

                          <div className="flex items-center gap-3 text-[11px] text-slate-500 pt-0.5">
                            <span className="flex items-center gap-1 font-medium text-slate-700">
                              <FileText className="w-3.5 h-3.5 text-slate-400" />
                              {task.submissionType}
                            </span>
                            <span>·</span>
                            <span className="flex items-center gap-1">
                              <Clock className="w-3.5 h-3.5 text-slate-400" />
                              {estTime}
                            </span>
                          </div>
                        </div>
                      </div>

                      {/* Right: State-Specific Action Button */}
                      <div className="shrink-0 flex items-center justify-end sm:pl-3">
                        {userState === 'student_enrolled' ? (
                          task.status === 'approved' ? (
                            <span className="px-3 py-1.5 rounded-xl bg-emerald-100 text-emerald-800 text-xs font-bold flex items-center gap-1.5">
                              <CheckCircle2 className="w-4 h-4 text-emerald-700" />
                              <span>Completed ✓</span>
                            </span>
                          ) : task.status === 'revision_requested' ? (
                            <Link
                              href={`/tasks/${task.id}`}
                              className="px-4 py-2 rounded-xl bg-amber-500 hover:bg-amber-600 text-white text-xs font-bold flex items-center gap-1.5 shadow-xs transition-all"
                            >
                              <span>Revise &amp; resubmit</span>
                              <ArrowRight className="w-3.5 h-3.5" />
                            </Link>
                          ) : task.status === 'under_review' || task.status === 'submitted' ? (
                            <span className="px-3 py-1.5 rounded-xl bg-blue-50 text-blue-700 border border-blue-200 text-xs font-semibold flex items-center gap-1.5">
                              <Clock className="w-4 h-4 text-blue-600" />
                              <span>Under review</span>
                            </span>
                          ) : isUnlocked ? (
                            <Link
                              href={`/tasks/${task.id}`}
                              className={`px-4 py-2 rounded-xl text-xs font-bold flex items-center gap-1.5 transition-all shadow-xs ${
                                task.status === 'in_progress'
                                  ? 'bg-[#142B4A] hover:bg-[#0F2038] text-white'
                                  : 'bg-[#187A63] hover:bg-[#13614F] text-white'
                              }`}
                            >
                              <span>{task.status === 'in_progress' ? 'Continue' : 'Start task'}</span>
                              <ArrowRight className="w-3.5 h-3.5" />
                            </Link>
                          ) : (
                            <span className="px-3 py-1.5 rounded-xl bg-slate-100 text-slate-400 text-xs font-semibold flex items-center gap-1.5">
                              <Lock className="w-3.5 h-3.5" />
                              <span>Locked</span>
                            </span>
                          )
                        ) : (
                          /* Locked state for guest or non-enrolled */
                          <span
                            className="px-3 py-1.5 rounded-xl bg-slate-100 text-slate-400 text-xs font-semibold flex items-center gap-1.5"
                            title="Enroll in this program to view task rubrics and instructions"
                          >
                            <Lock className="w-3.5 h-3.5" />
                            <span>Locked</span>
                          </span>
                        )}
                      </div>
                    </div>
                  );
                })}
              </div>
            )}

            {/* Notice at bottom for non-enrolled / guests */}
            {userState === 'guest' && (
              <div className="p-5 sm:p-6 rounded-2xl bg-slate-50 border border-slate-200 text-center space-y-3">
                <div className="w-10 h-10 rounded-full bg-emerald-100 text-[#187A63] flex items-center justify-center mx-auto">
                  <Lock className="w-5 h-5" />
                </div>
                <div>
                  <h3 className="text-base font-bold text-[#142B4A]">
                    Sign up to view full task details and start working
                  </h3>
                  <p className="text-xs text-slate-500 mt-1">
                    Free forever for Nepali students. Submit milestone deliverables, receive expert rubric feedback, and earn verified credentials.
                  </p>
                </div>
                <Link
                  href="/register"
                  className="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl bg-[#187A63] text-white text-xs sm:text-sm font-bold hover:bg-[#13614F] transition-all shadow-xs"
                >
                  <span>Sign up free</span>
                  <ArrowRight className="w-4 h-4" />
                </Link>
              </div>
            )}

            {userState === 'student_not_enrolled' && (
              <div className="p-5 sm:p-6 rounded-2xl bg-emerald-50/60 border border-emerald-200 text-center space-y-3">
                <div className="w-10 h-10 rounded-full bg-emerald-100 text-[#187A63] flex items-center justify-center mx-auto">
                  <School className="w-5 h-5" />
                </div>
                <div>
                  <h3 className="text-base font-bold text-[#142B4A]">
                    Enroll in this program to start working on tasks
                  </h3>
                  <p className="text-xs text-slate-600 mt-1">
                    {isFree
                      ? 'You are logged in! Click below to enroll with one click and unlock Task 1 immediately.'
                      : `Complete the one-time enrollment fee of ${currency} ${enrollmentFee.toLocaleString()} via QR payment to unlock this internship.`}
                  </p>
                </div>
                {studentPayment && studentPayment.status !== 'approved' && paymentRef ? (
                  <Link
                    href={`/payments/checkout/${paymentRef}`}
                    className="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl bg-[#187A63] text-white text-xs sm:text-sm font-bold hover:bg-[#13614F] transition-all shadow-xs"
                  >
                    <span>
                      {studentPayment.status === 'under_review'
                        ? 'View Payment Verification Status'
                        : 'Complete QR Payment'}
                    </span>
                    <ArrowRight className="w-4 h-4" />
                  </Link>
                ) : (
                  <button
                    type="button"
                    onClick={handleEnroll}
                    disabled={enrolling}
                    className="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl bg-[#187A63] text-white text-xs sm:text-sm font-bold hover:bg-[#13614F] transition-all shadow-xs cursor-pointer disabled:opacity-50"
                  >
                    <School className="w-4 h-4" />
                    <span>
                      {enrolling
                        ? 'Processing...'
                        : isFree
                        ? 'Enroll now'
                        : `Enroll & Pay ${currency} ${enrollmentFee.toLocaleString()}`}
                    </span>
                  </button>
                )}
              </div>
            )}
          </section>

          {/* Card: Evaluation Policy */}
          <section className="bg-slate-50 rounded-2xl border border-slate-200/80 p-6 sm:p-7 space-y-2">
            <h3 className="text-sm font-bold text-[#142B4A] flex items-center gap-2">
              <ShieldCheck className="w-4 h-4 text-[#187A63]" />
              <span>How Evaluation &amp; Certification Work</span>
            </h3>
            <p className="text-xs sm:text-sm text-slate-600 leading-relaxed">
              Every deliverable is evaluated against our 100-point rubric with a 60-point passing score.
              If improvements are required, you receive concrete reviewer feedback and can resubmit with unlimited constructive revisions.
              On completing all {program.totalTasks} tasks, your cryptographically signed verifiable certificate is issued with a public verification URL.
            </p>
          </section>

          {/* Card: Independent Practical Learning Notice */}
          <section className="bg-amber-50/70 rounded-2xl border border-amber-200/80 p-5 space-y-1.5 text-xs text-amber-900 leading-relaxed">
            <h4 className="font-bold text-amber-950 flex items-center gap-1.5">
              <span>Notice on Independent Practical Learning</span>
            </h4>
            <p>
              InternProven provides independent, simulated practical experience designed to develop workplace competency. Programs are educational simulations and do not confer accredited academic university degrees, college credits, or job guarantees.
            </p>
          </section>
        </div>

        {/* Right Column: Sticky Sidebar (4 cols desktop, stacks below on mobile) */}
        <aside className="lg:col-span-4 lg:sticky lg:top-24 space-y-6">
          {/* Main Action & Pricing Card */}
          <div className="bg-white rounded-3xl border border-slate-200/90 p-6 sm:p-7 shadow-xs space-y-5">
            <div className="flex items-baseline justify-between border-b border-slate-100 pb-4">
              <div>
                {isFree ? (
                  <>
                    <span className="text-3xl font-extrabold text-[#142B4A]">Free</span>
                    <span className="text-xs text-slate-500 block">Open for Nepali Students</span>
                  </>
                ) : (
                  <>
                    <span className="text-3xl font-extrabold text-[#142B4A]">
                      {currency} {enrollmentFee.toLocaleString()}
                    </span>
                    <span className="text-xs text-slate-500 block">One-time Enrollment Fee</span>
                  </>
                )}
              </div>
              <span
                className={`px-3 py-1 rounded-full text-xs font-bold ${
                  userState === 'student_enrolled'
                    ? 'bg-emerald-100 text-emerald-800'
                    : 'bg-slate-100 text-slate-700'
                }`}
              >
                {userState === 'student_enrolled'
                  ? 'Enrolled'
                  : userState === 'student_not_enrolled'
                  ? 'Ready to Enroll'
                  : 'Public Syllabus'}
              </span>
            </div>

            {/* Progress Bar if Enrolled */}
            {userState === 'student_enrolled' && (
              <div className="space-y-2 p-3.5 rounded-2xl bg-slate-50 border border-slate-200/70">
                <div className="flex items-center justify-between text-xs">
                  <span className="font-semibold text-slate-700">Internship Progress</span>
                  <span className="font-bold text-[#187A63]">{program.progressPercent}%</span>
                </div>
                <div className="w-full bg-slate-200 rounded-full h-2 overflow-hidden">
                  <div
                    className="bg-[#187A63] h-2 rounded-full transition-all duration-300"
                    style={{ width: `${Math.min(100, Math.max(0, program.progressPercent))}%` }}
                  />
                </div>
                <span className="text-[11px] text-slate-500 block text-right">
                  {program.completedTasks || 0} of {program.totalTasks} milestones approved
                </span>
              </div>
            )}

            {/* Action Buttons */}
            <div className="space-y-3">
              {userState === 'guest' ? (
                <Link
                  href="/register"
                  className="w-full py-3.5 px-4 rounded-xl bg-[#187A63] hover:bg-[#13614F] text-white text-sm font-bold flex items-center justify-center gap-2 shadow-xs transition-all text-center"
                >
                  <span>Sign up to start</span>
                  <ArrowRight className="w-4 h-4" />
                </Link>
              ) : userState === 'student_not_enrolled' ? (
                studentPayment && studentPayment.status === 'under_review' ? (
                  <Link
                    href={paymentRef ? `/payments/checkout/${paymentRef}` : '#'}
                    className="w-full py-3.5 px-4 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold flex items-center justify-center gap-2 shadow-xs transition-all text-center"
                  >
                    <Clock className="w-4 h-4" />
                    <span>Payment Under Review</span>
                  </Link>
                ) : studentPayment && studentPayment.status === 'rejected' ? (
                  <Link
                    href={paymentRef ? `/payments/checkout/${paymentRef}` : '#'}
                    className="w-full py-3.5 px-4 rounded-xl bg-red-600 hover:bg-red-700 text-white text-sm font-bold flex items-center justify-center gap-2 shadow-xs transition-all text-center"
                  >
                    <AlertCircle className="w-4 h-4" />
                    <span>Resubmit Payment Proof</span>
                  </Link>
                ) : studentPayment && studentPayment.status === 'pending' ? (
                  <Link
                    href={paymentRef ? `/payments/checkout/${paymentRef}` : '#'}
                    className="w-full py-3.5 px-4 rounded-xl bg-amber-600 hover:bg-amber-700 text-white text-sm font-bold flex items-center justify-center gap-2 shadow-xs transition-all text-center"
                  >
                    <Clock className="w-4 h-4" />
                    <span>Complete Payment Proof</span>
                  </Link>
                ) : (
                  <button
                    type="button"
                    onClick={handleEnroll}
                    disabled={enrolling}
                    className="w-full py-3.5 px-4 rounded-xl bg-[#187A63] hover:bg-[#13614F] text-white text-sm font-bold flex items-center justify-center gap-2 shadow-xs transition-all cursor-pointer disabled:opacity-50"
                  >
                    <School className="w-4 h-4" />
                    <span>
                      {enrolling
                        ? 'Processing...'
                        : isFree
                        ? 'Enroll now'
                        : `Enroll & Pay ${currency} ${enrollmentFee.toLocaleString()}`}
                    </span>
                  </button>
                )
              ) : (
                <button
                  type="button"
                  onClick={handleContinueTask}
                  className="w-full py-3.5 px-4 rounded-xl bg-[#142B4A] hover:bg-[#0F2038] text-white text-sm font-bold flex items-center justify-center gap-2 shadow-xs transition-all cursor-pointer"
                >
                  <span>Continue to Task Workspace</span>
                  <ArrowRight className="w-4 h-4" />
                </button>
              )}

              <button
                type="button"
                onClick={handleDownloadSyllabus}
                className="w-full py-2.5 px-4 rounded-xl border border-slate-200 text-slate-700 hover:bg-slate-50 text-xs font-semibold flex items-center justify-center gap-2 transition-colors cursor-pointer"
              >
                <Download className="w-3.5 h-3.5 text-slate-500" />
                <span>Download syllabus (PDF)</span>
              </button>
            </div>

            {/* Program Specs List */}
            <div className="space-y-3 pt-3 border-t border-slate-100 text-xs text-slate-600">
              <div className="flex items-center justify-between">
                <span className="text-slate-500">Duration</span>
                <span className="font-semibold text-slate-800">{program.estimatedDuration}</span>
              </div>
              <div className="flex items-center justify-between">
                <span className="text-slate-500">Commitment</span>
                <span className="font-semibold text-slate-800">{program.weeklyEffort}</span>
              </div>
              <div className="flex items-center justify-between">
                <span className="text-slate-500">Learning Model</span>
                <span className="font-semibold text-slate-800">100% Remote simulation</span>
              </div>
              <div className="flex items-center justify-between">
                <span className="text-slate-500">Verifiable Credential</span>
                <span className="font-semibold text-[#187A63]">Included on completion</span>
              </div>
            </div>

            {/* Certificate Verification Link */}
            <div className="pt-2 border-t border-slate-100">
              <Link
                href="/#verify"
                className="text-xs font-semibold text-[#187A63] hover:underline flex items-center gap-1.5"
              >
                <ShieldCheck className="w-4 h-4 text-[#187A63]" />
                <span>Verify credentials earned in this program</span>
                <ExternalLink className="w-3 h-3 ml-auto text-slate-400" />
              </Link>
            </div>
          </div>

          {/* Instructor & Supervision Card */}
          {program.instructor && (
            <div className="bg-white rounded-3xl border border-slate-200/90 p-6 shadow-xs space-y-3">
              <span className="text-[11px] font-bold uppercase tracking-wider text-slate-400 block">
                Academic Supervision
              </span>
              <div className="flex items-center gap-3">
                <div className="w-10 h-10 rounded-xl bg-[#142B4A] text-white font-bold flex items-center justify-center shadow-xs">
                  <GraduationCap className="w-5 h-5 text-emerald-400" />
                </div>
                <div className="min-w-0">
                  <h4 className="text-sm font-bold text-[#142B4A] truncate">
                    {program.instructor.name}
                  </h4>
                  <p className="text-xs text-slate-500 truncate">
                    {program.instructor.title} · {program.instructor.organization}
                  </p>
                </div>
              </div>
            </div>
          )}
        </aside>
      </div>
    </div>
  );

  // Wrap conditionally based on user authentication state
  return userState === 'guest' ? (
    <PublicLayout>{pageContent}</PublicLayout>
  ) : (
    <StudentLayout currentPath="internship_detail">{pageContent}</StudentLayout>
  );
};

// Set layout to identity function so app.tsx does NOT auto-wrap with StudentLayout for guests
(InternshipDetailPage as any).layout = (page: React.ReactNode) => page;

export default InternshipDetailPage;
