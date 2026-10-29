import { navigateTo } from '../../lib/navigation';
import React, { useState } from 'react';
import { router } from '@inertiajs/react';
import { mockInternships } from '../../data/mock-internships';
import { InternshipProgram } from '../../types/internship';

export interface TaskItem {
  number: number;
  title: string;
  submissionType: string;
  icon: string;
  status: string;
}

export interface InternshipDetailPageProps {
  slug?: string;
  program?: InternshipProgram;
  tasks?: TaskItem[];
  isEnrolled?: boolean;
  onNavigate?: (path: string, slug?: string) => void;
}

export const InternshipDetailPage: React.FC<InternshipDetailPageProps> = ({
  slug,
  program: propProgram,
  tasks: propTasks,
  isEnrolled = false,
  onNavigate,
}) => {
  const nav = onNavigate || navigateTo;
  const [isEnrolledLocal, setIsEnrolledLocal] = useState<boolean>(isEnrolled);
  const [downloadNotice, setDownloadNotice] = useState<string | null>(null);

  // Find program by slug or fallback to Frontend Development
  const program =
    propProgram ||
    mockInternships.find((p) => p.slug === slug) ||
    mockInternships.find((p) => p.slug === 'frontend-development-internship') ||
    mockInternships[0];

  const handleDownloadSyllabus = () => {
    setDownloadNotice('Syllabus PDF download initiated.');
    setTimeout(() => setDownloadNotice(null), 3500);
  };

  const handleEnrollToggle = () => {
    const isInertia = typeof document !== 'undefined' && !!document.getElementById('app')?.hasAttribute('data-page');
    if (isInertia && !isEnrolledLocal) {
      router.post(`/internships/${program.id}/enroll`, {}, {
        preserveScroll: true,
        onSuccess: () => setIsEnrolledLocal(true),
      });
    } else {
      setIsEnrolledLocal(!isEnrolledLocal);
    }
  };

  const defaultTasks: TaskItem[] = [
    {
      number: 1,
      title: 'Portfolio page with semantic HTML',
      submissionType: 'File upload',
      icon: 'upload_file',
      status: 'approved',
    },
    {
      number: 2,
      title: 'CSS layout — flexbox & grid',
      submissionType: 'GitHub URL',
      icon: 'link',
      status: 'approved',
    },
    {
      number: 3,
      title: 'Responsive landing page',
      submissionType: 'GitHub URL',
      icon: 'link',
      status: 'in_progress',
    },
    {
      number: 4,
      title: 'JavaScript interactions',
      submissionType: 'Code + demo',
      icon: 'code_blocks',
      status: 'locked',
    },
    {
      number: 5,
      title: 'Interactive dashboard widget',
      submissionType: 'GitHub repository + preview',
      icon: 'widgets',
      status: 'locked',
    },
    {
      number: 6,
      title: 'API consumption & state handling',
      submissionType: 'Live deployment',
      icon: 'api',
      status: 'locked',
    },
    {
      number: 7,
      title: 'Performance & accessibility audit',
      submissionType: 'Lighthouse audit PDF',
      icon: 'speed',
      status: 'locked',
    },
    {
      number: 8,
      title: 'Capstone deployment & presentation',
      submissionType: 'Full project + video walkthrough',
      icon: 'rocket_launch',
      status: 'locked',
    },
  ];

  const tasksList = propTasks || defaultTasks;

  return (
    <div className="flex flex-col w-full pb-12">
      {/* Sub-Header / Breadcrumb Path */}
      <div className="flex items-center gap-space-xs text-on-surface-variant font-label-md text-label-md mb-space-md flex-wrap">
        <button
          type="button"
          onClick={() => nav('explore_internships')}
          className="hover:text-primary transition-colors cursor-pointer"
        >
          Explore internships
        </button>
        <span className="material-symbols-outlined text-outline text-[14px]">chevron_right</span>
        <span className="text-secondary">{program.discipline}</span>
        <span className="material-symbols-outlined text-outline text-[14px]">chevron_right</span>
        <span className="text-on-surface font-semibold truncate max-w-xs">{program.title}</span>
      </div>

      {/* Header Banner Section */}
      <section className="flex flex-col gap-space-sm mb-space-xl">
        <div className="flex flex-wrap items-center gap-space-sm">
          <span className="px-3 py-1 rounded-full bg-primary-fixed text-on-primary-fixed font-label-sm text-label-sm tracking-wide font-medium">
            {program.discipline}
          </span>
          <span className="px-3 py-1 rounded-full bg-surface-container text-on-surface-variant font-label-sm text-label-sm font-medium">
            {program.level}
          </span>
          <span className="font-body-sm text-body-sm text-on-surface-variant flex items-center gap-1.5 ml-1">
            <span className="inline-block w-1.5 h-1.5 rounded-full bg-outline-variant" />
            {program.totalTasks} tasks · {program.estimatedDuration} · English / Nepali support
          </span>
        </div>
        <h1 className="font-headline-lg text-headline-lg text-on-surface tracking-tight mt-1 font-bold">
          {program.title}
        </h1>
        <p className="font-body-lg text-body-lg text-on-surface-variant max-w-3xl leading-relaxed">
          {program.description}
        </p>
      </section>

      {/* Feedback Alert if Action Triggered */}
      {downloadNotice && (
        <div className="mb-6 p-4 rounded-xl bg-surface-container-high border border-primary/20 text-on-surface flex items-center gap-3">
          <span className="material-symbols-outlined text-primary">info</span>
          <span className="text-body-md font-medium">{downloadNotice}</span>
        </div>
      )}

      {/* Two-Column Layout Grid */}
      <div className="grid grid-cols-1 lg:grid-cols-12 gap-space-xl items-start">
        {/* Left Column: Syllabus & Learning Architecture (8 cols) */}
        <div className="lg:col-span-8 flex flex-col gap-space-lg">
          {/* Card: What you will practice */}
          <section className="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm border border-outline-variant/30">
            <div className="flex items-center gap-space-sm mb-space-md">
              <span className="material-symbols-outlined text-primary text-[22px]">code</span>
              <h2 className="font-headline-sm text-headline-sm text-on-surface font-semibold">
                What you will practice
              </h2>
            </div>
            <div className="flex flex-wrap gap-2.5">
              {program.learningOutcomes.map((item, idx) => (
                <span
                  key={idx}
                  className="px-3.5 py-1.5 rounded-full bg-surface-container-low text-on-surface font-label-md text-label-md font-medium"
                >
                  {item}
                </span>
              ))}
            </div>
          </section>

          {/* Card: Program Structure / 8-task Roadmap */}
          <section className="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm border border-outline-variant/30">
            <div className="flex items-center justify-between mb-space-lg flex-wrap gap-2">
              <div>
                <h2 className="font-headline-sm text-headline-sm text-on-surface font-semibold">
                  Program structure
                </h2>
                <p className="font-body-sm text-body-sm text-on-surface-variant mt-0.5">
                  {program.totalTasks} sequential milestones reviewed by technical mentors
                </p>
              </div>
              <span className="font-label-md text-label-md text-primary font-semibold bg-surface-container px-2.5 py-1 rounded-lg">
                2 of {program.totalTasks} Completed
              </span>
            </div>

            <div className="flex flex-col gap-space-sm">
              {tasksList.map((task) => (
                <div
                  key={task.number}
                  className={`flex items-center justify-between p-space-md rounded-xl transition-colors ${
                    task.status === 'approved'
                      ? 'bg-surface-container-lowest hover:bg-surface-container-low border border-outline-variant/20'
                      : task.status === 'in_progress'
                      ? 'bg-surface-container shadow-xs border border-primary/20 cursor-pointer'
                      : 'bg-surface-container-lowest opacity-75 border border-outline-variant/20'
                  }`}
                  onClick={() => {
                    if (task.status === 'in_progress' || task.status === 'approved') {
                      nav('task_workspace');
                    }
                  }}
                >
                  <div className="flex items-center gap-space-md">
                    {task.status === 'approved' ? (
                      <div className="w-9 h-9 rounded-full bg-primary-fixed text-on-primary-fixed flex items-center justify-center font-label-md text-label-md font-bold shrink-0">
                        <span className="material-symbols-outlined text-[20px]">check</span>
                      </div>
                    ) : task.status === 'in_progress' ? (
                      <div className="w-9 h-9 rounded-full bg-primary text-on-primary flex items-center justify-center font-label-md text-label-md font-bold shrink-0">
                        {task.number}
                      </div>
                    ) : (
                      <div className="w-9 h-9 rounded-full bg-surface-container text-on-surface-variant flex items-center justify-center font-label-md text-label-md shrink-0">
                        {task.number}
                      </div>
                    )}

                    <div className="flex flex-col">
                      <span
                        className={`font-label-lg text-label-lg text-on-surface font-semibold ${
                          task.status === 'locked' ? 'opacity-70' : ''
                        }`}
                      >
                        {task.number}. {task.title}
                      </span>
                      <span className="font-body-sm text-body-sm text-on-surface-variant flex items-center gap-1 mt-0.5">
                        <span className="material-symbols-outlined text-[15px] text-outline">
                          {task.icon}
                        </span>{' '}
                        {task.submissionType}
                      </span>
                    </div>
                  </div>

                  <div className="flex items-center gap-space-sm">
                    {task.status === 'approved' && (
                      <span className="px-2.5 py-1 rounded-full bg-primary-fixed-dim text-on-primary-fixed font-label-sm text-label-sm font-medium">
                        Approved
                      </span>
                    )}
                    {task.status === 'in_progress' && (
                      <span className="px-2.5 py-1 rounded-full bg-tertiary-fixed text-on-tertiary-fixed font-label-sm text-label-sm flex items-center gap-1 font-medium">
                        <span className="w-1.5 h-1.5 rounded-full bg-tertiary animate-pulse" /> In
                        progress
                      </span>
                    )}
                    {task.status === 'locked' && (
                      <div className="flex items-center gap-1 text-outline font-label-sm text-label-sm">
                        <span className="material-symbols-outlined text-[16px]">lock</span> Locked
                      </div>
                    )}
                  </div>
                </div>
              ))}
            </div>
          </section>

          {/* Card: How evaluation works */}
          <section className="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm border border-outline-variant/30">
            <div className="flex items-start gap-space-md">
              <div className="w-10 h-10 rounded-xl bg-surface-container flex items-center justify-center text-primary shrink-0">
                <span className="material-symbols-outlined text-[24px]">fact_check</span>
              </div>
              <div className="flex flex-col gap-1">
                <h3 className="font-headline-sm text-headline-sm text-on-surface font-semibold">
                  How evaluation works
                </h3>
                <p className="font-body-md text-body-md text-on-surface-variant leading-relaxed">
                  An administrator reviews each submission against the published rubric, then
                  approves it or requests revision with written feedback. Complete all required
                  tasks to become eligible for a verified certificate of completion.
                </p>
              </div>
            </div>
          </section>
        </div>

        {/* Right Column: Sticky Enrollment & Meta Card (4 cols) */}
        <div className="lg:col-span-4 lg:sticky lg:top-20">
          <div className="bg-surface-container-lowest rounded-xl p-space-lg shadow-md border border-outline-variant/30 flex flex-col gap-space-md">
            {/* Pricing Banner */}
            <div className="flex flex-col">
              <div className="flex items-baseline justify-between">
                <span className="font-headline-lg text-headline-lg text-on-surface font-bold">
                  Free
                </span>
                {isEnrolledLocal ? (
                  <span className="px-3 py-1 rounded-full bg-primary-fixed text-on-primary-fixed font-label-sm text-label-sm font-semibold flex items-center gap-1">
                    <span className="material-symbols-outlined text-[14px]">check_circle</span>
                    Enrolled
                  </span>
                ) : (
                  <span className="px-3 py-1 rounded-full bg-surface-container text-on-surface-variant font-label-sm text-label-sm">
                    Open for Nepali Students
                  </span>
                )}
              </div>
              <span className="font-body-sm text-body-sm text-on-surface-variant mt-1">
                Funded by partner academic initiatives.
              </span>
            </div>

            {/* Main Action Buttons */}
            <div className="flex flex-col gap-space-sm pt-2">
              {isEnrolledLocal ? (
                <button
                  type="button"
                  onClick={() => nav('task_workspace')}
                  className="w-full py-3 px-space-md rounded-lg bg-primary hover:bg-primary-container text-on-primary font-label-lg text-label-lg font-semibold flex items-center justify-center gap-2 transition-all shadow-sm cursor-pointer"
                >
                  <span>Continue to Task Workspace</span>
                  <span className="material-symbols-outlined text-[18px]">arrow_forward</span>
                </button>
              ) : (
                <button
                  type="button"
                  onClick={handleEnrollToggle}
                  className="w-full py-3 px-space-md rounded-lg bg-primary hover:bg-primary-container text-on-primary font-label-lg text-label-lg font-semibold flex items-center justify-center gap-2 transition-all shadow-sm cursor-pointer"
                >
                  <span>Enroll in Program</span>
                  <span className="material-symbols-outlined text-[18px]">school</span>
                </button>
              )}

              <button
                type="button"
                onClick={handleDownloadSyllabus}
                className="w-full py-2.5 px-space-md rounded-lg border border-outline-variant text-on-surface hover:bg-surface-container font-label-md text-label-md flex items-center justify-center gap-2 transition-colors cursor-pointer"
              >
                <span className="material-symbols-outlined text-[18px] text-outline">download</span>
                <span>Download syllabus (PDF)</span>
              </button>
            </div>

            {/* Quick Meta Stats List */}
            <div className="flex flex-col gap-space-sm pt-space-sm border-t border-outline-variant/30 text-on-surface">
              <div className="flex items-start gap-space-sm">
                <span className="material-symbols-outlined text-outline text-[20px] mt-0.5">
                  schedule
                </span>
                <div className="flex flex-col">
                  <span className="font-label-md text-label-md text-on-surface font-semibold">
                    Duration & effort
                  </span>
                  <span className="font-body-sm text-body-sm text-on-surface-variant">
                    {program.estimatedDuration} · {program.weeklyEffort}
                  </span>
                </div>
              </div>

              <div className="flex items-start gap-space-sm">
                <span className="material-symbols-outlined text-outline text-[20px] mt-0.5">
                  terminal
                </span>
                <div className="flex flex-col">
                  <span className="font-label-md text-label-md text-on-surface font-semibold">
                    Format
                  </span>
                  <span className="font-body-sm text-body-sm text-on-surface-variant">
                    100% self-paced virtual internship
                  </span>
                </div>
              </div>

              <div className="flex items-start gap-space-sm">
                <span className="material-symbols-outlined text-outline text-[20px] mt-0.5">
                  military_tech
                </span>
                <div className="flex flex-col">
                  <span className="font-label-md text-label-md text-on-surface font-semibold">
                    Certificate
                  </span>
                  <span className="font-body-sm text-body-sm text-on-surface-variant">
                    On completing all {program.totalTasks} tasks
                  </span>
                </div>
              </div>

              <div className="flex items-start gap-space-sm">
                <span className="material-symbols-outlined text-outline text-[20px] mt-0.5">
                  psychology
                </span>
                <div className="flex flex-col">
                  <span className="font-label-md text-label-md text-on-surface font-semibold">
                    Prerequisites
                  </span>
                  <span className="font-body-sm text-body-sm text-on-surface-variant">
                    {program.prerequisites.join(', ')}
                  </span>
                </div>
              </div>
            </div>

            {/* Mentor Support Callout */}
            <div className="bg-surface-container rounded-lg p-space-sm flex items-center gap-space-sm mt-2">
              <div className="w-8 h-8 rounded-full bg-primary-container text-on-primary flex items-center justify-center shrink-0">
                <span className="material-symbols-outlined text-[16px]">support_agent</span>
              </div>
              <div className="flex flex-col min-w-0">
                <span className="font-label-sm text-label-sm text-on-surface font-semibold truncate">
                  Mentor Support Available
                </span>
                <span className="font-body-sm text-body-sm text-on-surface-variant text-[11px] truncate">
                  Lead: {program.instructor.name} ({program.instructor.title})
                </span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  );
};

export default InternshipDetailPage;
