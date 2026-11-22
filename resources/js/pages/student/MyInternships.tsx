import { navigateTo } from '../../lib/navigation';
import React, { useState } from 'react';

export interface EnrolledProgram {
  id: string;
  slug: string;
  discipline: string;
  title: string;
  subtitle: string;
  progressPercent: number;
  completedTasks: number;
  totalTasks: number;
  status: 'in-progress' | 'awaiting' | 'completed';
  statusLabel: string;
  statusColorClass: string;
  nextNote: string;
  nextTaskId?: string | null;
  isCertificateIssued?: boolean;
  offerLetter?: {
    id: string;
    letterNumber: string;
    status: 'active' | 'revoked';
    downloadUrl: string;
  } | null;
}

export interface MyInternshipsPageProps {
  enrolledPrograms?: EnrolledProgram[];
  onNavigate?: (path: string, slug?: string) => void;
}

type TabFilter = 'all' | 'in-progress' | 'awaiting' | 'completed';

export const MyInternshipsPage: React.FC<MyInternshipsPageProps> = ({
  enrolledPrograms,
  onNavigate,
}) => {
  const nav = onNavigate || navigateTo;
  const [activeTab, setActiveTab] = useState<TabFilter>('all');
  const [contactMentorNotice, setContactMentorNotice] = useState(false);

  const defaultPrograms: EnrolledProgram[] = [
    {
      id: 'enr_1',
      slug: 'frontend-development-internship',
      discipline: 'Technology & Development',
      title: 'Frontend Development Internship',
      subtitle: 'Acquire responsive web engineering & component state skills',
      progressPercent: 62.5,
      completedTasks: 5,
      totalTasks: 8,
      status: 'in-progress',
      statusLabel: 'In progress',
      statusColorClass: 'bg-surface-container text-on-secondary-container',
      nextNote: 'Next: Responsive landing page',
    },
    {
      id: 'enr_2',
      slug: 'business-market-research',
      discipline: 'Business & Management',
      title: 'Business & Market Research',
      subtitle: 'Analyze market dynamics, consumer segmentation & SWOT',
      progressPercent: 40,
      completedTasks: 2,
      totalTasks: 5,
      status: 'awaiting',
      statusLabel: 'Awaiting review',
      statusColorClass: 'bg-tertiary-fixed text-on-tertiary-fixed-variant',
      nextNote: 'Task 3 under review',
    },
    {
      id: 'enr_3',
      slug: 'business-strategy-entrepreneurship',
      discipline: 'Commerce & Finance',
      title: 'Excel for Business Basics',
      subtitle: 'Master financial tables, lookup models, and pivot dashboards',
      progressPercent: 100,
      completedTasks: 6,
      totalTasks: 6,
      status: 'completed',
      statusLabel: 'Completed',
      statusColorClass: 'bg-primary-fixed text-on-primary-fixed-variant',
      nextNote: 'Certificate issued · Nov 12',
      isCertificateIssued: true,
    },
  ];

  const isInertia = typeof document !== 'undefined' && !!document.getElementById('app')?.hasAttribute('data-page');
  const programs: EnrolledProgram[] = enrolledPrograms !== undefined ? enrolledPrograms : (isInertia ? [] : defaultPrograms);

  const avgProgress = programs.length > 0
    ? Math.round(programs.reduce((acc, p) => acc + (p.progressPercent || 0), 0) / programs.length)
    : 0;

  const filteredPrograms = programs.filter((p) => {
    if (activeTab === 'all') return true;
    if (activeTab === 'in-progress') return p.status === 'in-progress';
    if (activeTab === 'awaiting') return p.status === 'awaiting';
    if (activeTab === 'completed') return p.status === 'completed';
    return true;
  });

  const inProgressCount = programs.filter((p) => p.status === 'in-progress').length;
  const awaitingCount = programs.filter((p) => p.status === 'awaiting').length;
  const completedCount = programs.filter((p) => p.status === 'completed').length;

  return (
    <div className="flex flex-col w-full min-w-0 gap-space-lg pb-12">
      {/* Header and Progress Badge */}
      <div className="flex flex-col gap-space-sm min-w-0 w-full">
        <div className="flex flex-col md:flex-row md:items-end justify-between gap-space-md min-w-0">
          <div className="min-w-0">
            <h1 className="font-headline-lg text-headline-lg text-on-surface tracking-tight font-bold break-words">
              My internships
            </h1>
            <p className="font-body-md text-body-md text-secondary mt-1">
              Track enrolled programs, continue tasks, and see what needs review.
            </p>
          </div>

          <div className="flex items-center gap-space-sm bg-surface-container-lowest px-space-md py-2.5 rounded-xl shadow-sm border border-outline-variant/30 self-start md:self-auto shrink-0">
            <span className="material-symbols-outlined text-primary text-[22px]">school</span>
            <div className="flex flex-col">
              <span className="font-label-sm text-[10px] text-secondary uppercase tracking-wider font-semibold">
                Overall Progress
              </span>
              <span className="font-label-lg text-label-lg text-on-surface font-semibold">
                {avgProgress}% Completed
              </span>
            </div>
          </div>
        </div>

        {/* Filter Tab Pills */}
        <div className="flex items-center gap-2 pt-space-sm overflow-x-auto pb-1 scrollbar-none w-full min-w-0 max-w-full">
          <button
            type="button"
            onClick={() => setActiveTab('all')}
            className={`px-4 py-2 rounded-full font-label-md text-label-md shadow-sm transition-all cursor-pointer font-medium shrink-0 ${activeTab === 'all'
              ? 'bg-inverse-surface text-inverse-on-surface'
              : 'bg-surface-container-lowest text-secondary hover:text-on-surface hover:bg-surface-container-low border border-outline-variant/30'
              }`}
          >
            All ({programs.length})
          </button>
          <button
            type="button"
            onClick={() => setActiveTab('in-progress')}
            className={`px-4 py-2 rounded-full font-label-md text-label-md shadow-sm transition-all cursor-pointer font-medium shrink-0 ${activeTab === 'in-progress'
              ? 'bg-inverse-surface text-inverse-on-surface'
              : 'bg-surface-container-lowest text-secondary hover:text-on-surface hover:bg-surface-container-low border border-outline-variant/30'
              }`}
          >
            In Progress ({inProgressCount})
          </button>
          <button
            type="button"
            onClick={() => setActiveTab('awaiting')}
            className={`px-4 py-2 rounded-full font-label-md text-label-md shadow-sm transition-all cursor-pointer font-medium shrink-0 ${activeTab === 'awaiting'
              ? 'bg-inverse-surface text-inverse-on-surface'
              : 'bg-surface-container-lowest text-secondary hover:text-on-surface hover:bg-surface-container-low border border-outline-variant/30'
              }`}
          >
            Awaiting Review ({awaitingCount})
          </button>
          <button
            type="button"
            onClick={() => setActiveTab('completed')}
            className={`px-4 py-2 rounded-full font-label-md text-label-md shadow-sm transition-all cursor-pointer font-medium shrink-0 ${activeTab === 'completed'
              ? 'bg-inverse-surface text-inverse-on-surface'
              : 'bg-surface-container-lowest text-secondary hover:text-on-surface hover:bg-surface-container-low border border-outline-variant/30'
              }`}
          >
            Completed ({completedCount})
          </button>
        </div>
      </div>

      {/* Internships Cards Grid */}
      {filteredPrograms.length > 0 ? (
        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-space-lg w-full">
          {filteredPrograms.map((prog) => (
            <div
              key={prog.id}
              className="flex flex-col justify-between bg-surface-container-lowest rounded-2xl p-5 sm:p-6 shadow-sm hover:shadow-md transition-shadow border border-outline-variant/30"
            >
              <div className="flex flex-col gap-4">
                <div className="flex items-center justify-between gap-2">
                  <span className="font-label-sm text-label-sm uppercase tracking-wider text-primary font-semibold">
                    {prog.discipline}
                  </span>
                  <span
                    className={`inline-flex items-center px-2.5 py-0.5 rounded-full font-label-sm text-label-sm font-medium ${prog.statusColorClass}`}
                  >
                    {prog.statusLabel}
                  </span>
                </div>

                <div>
                  <h2 className="font-headline-sm text-headline-sm text-on-surface tracking-tight font-semibold">
                    {prog.title}
                  </h2>
                  <p className="font-body-sm text-body-sm text-secondary mt-1">{prog.subtitle}</p>
                </div>

                <div className="flex flex-col gap-2 pt-2">
                  <div className="w-full bg-surface-container-high h-2 rounded-full overflow-hidden">
                    <div
                      className="bg-primary h-full rounded-full transition-all duration-500"
                      style={{ width: `${prog.progressPercent}%` }}
                    />
                  </div>
                  <div className="flex items-center justify-between text-secondary font-body-sm text-body-sm">
                    <span>
                      {prog.completedTasks} of {prog.totalTasks} tasks
                    </span>
                    {prog.isCertificateIssued ? (
                      <div className="flex items-center gap-1 text-primary font-medium">
                        <span className="material-symbols-outlined text-[16px]">workspace_premium</span>
                        <span>{prog.nextNote}</span>
                      </div>
                    ) : (
                      <span
                        className={`font-medium truncate max-w-[170px] text-right ${prog.status === 'awaiting' ? 'text-tertiary' : 'text-on-surface'
                          }`}
                      >
                        {prog.nextNote}
                      </span>
                    )}
                  </div>
                </div>
              </div>

              {/* Action Buttons */}
              <div className="flex flex-col gap-2.5 pt-6 mt-4">
                {prog.status === 'in-progress' && (
                  <div className="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5">
                    <button
                      type="button"
                      onClick={() => {
                        if (prog.nextTaskId) {
                          nav('task_workspace', prog.nextTaskId);
                        } else {
                          if (isInertia) {
                            window.location.href = `/tasks?internship=${prog.slug}`;
                          } else {
                            nav('task_workspace');
                          }
                        }
                      }}
                      className="flex-1 py-2.5 px-4 rounded-lg bg-primary text-on-primary font-label-md text-label-md hover:bg-primary-container transition-colors text-center shadow-sm cursor-pointer font-semibold min-h-[44px] flex items-center justify-center"
                    >
                      Continue
                    </button>
                    <button
                      type="button"
                      onClick={() => nav('internship_detail', prog.slug)}
                      className="py-2.5 px-4 rounded-lg bg-surface-container-low text-on-surface font-label-md text-label-md hover:bg-surface-container transition-colors text-center cursor-pointer font-medium min-h-[44px] flex items-center justify-center"
                    >
                      View program
                    </button>
                  </div>
                )}

                {prog.status === 'awaiting' && (
                  <button
                    type="button"
                    onClick={() => {
                      if (isInertia) {
                        window.location.href = `/submissions?internship=${prog.slug}`;
                      } else {
                        nav('my_submissions');
                      }
                    }}
                    className="w-full py-2.5 px-4 rounded-lg bg-surface-container-low text-on-surface font-label-md text-label-md hover:bg-surface-container transition-colors text-center cursor-pointer font-medium min-h-[44px] flex items-center justify-center"
                  >
                    View status
                  </button>
                )}

                {prog.status === 'completed' && (
                  <button
                    type="button"
                    onClick={() => nav('certificates')}
                    className="w-full py-2.5 px-4 rounded-lg bg-surface-container-low text-on-surface font-label-md text-label-md hover:bg-surface-container transition-colors flex items-center justify-center gap-2 cursor-pointer font-medium min-h-[44px]"
                  >
                    <span className="material-symbols-outlined text-[18px]">download</span>
                    <span>View certificate</span>
                  </button>
                )}

                {prog.offerLetter && prog.offerLetter.status === 'active' && (
                  <a
                    href={prog.offerLetter.downloadUrl}
                    target="_blank"
                    rel="noopener noreferrer"
                    className="w-full py-2.5 px-3 rounded-lg bg-surface-container-lowest border border-outline-variant/60 text-primary hover:bg-surface-container-low font-label-sm text-xs transition-colors flex items-center justify-between font-semibold group min-h-[40px]"
                    title={`Download Official Offer Letter (${prog.offerLetter.letterNumber})`}
                  >
                    <div className="flex items-center gap-1.5 min-w-0">
                      <span className="material-symbols-outlined text-[17px] text-primary shrink-0">description</span>
                      <span className="truncate">Offer Letter: {prog.offerLetter.letterNumber}</span>
                    </div>
                    <span className="material-symbols-outlined text-[15px] text-secondary group-hover:text-primary shrink-0 transition-colors">download</span>
                  </a>
                )}
              </div>
            </div>
          ))}
        </div>
      ) : (
        <div className="bg-surface-container-lowest rounded-2xl p-12 text-center border border-outline-variant/30 flex flex-col items-center justify-center gap-4">
          <div className="w-16 h-16 rounded-2xl bg-surface-container-low flex items-center justify-center text-outline">
            <span className="material-symbols-outlined text-[36px]">school</span>
          </div>
          <div className="max-w-md">
            <h3 className="font-headline-sm text-headline-sm text-on-surface font-bold">
              No Internships Found
            </h3>
            <p className="font-body-md text-body-md text-secondary mt-2">
              You do not have any enrollments matching this filter. Explore available programs to get started.
            </p>
          </div>
          <button
            type="button"
            onClick={() => nav('explore_internships')}
            className="mt-2 inline-flex items-center gap-2 px-5 py-2.5 bg-primary text-on-primary rounded-xl font-label-md text-label-md font-semibold hover:bg-primary-hover transition-colors shadow-sm cursor-pointer"
          >
            <span>Explore Programs</span>
            <span className="material-symbols-outlined text-[16px]">arrow_forward</span>
          </button>
        </div>
      )}

      {/* Weekly Digest and Quick Support Row */}
      <div className="grid grid-cols-1 lg:grid-cols-3 gap-space-lg mt-4">
        {/* Ready for your next milestone banner */}
        <div className="lg:col-span-2 bg-surface-container-low/60 rounded-2xl p-5 sm:p-6 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 sm:gap-6 shadow-sm border border-outline-variant/30">
          <div className="flex items-start gap-3.5 sm:gap-4">
            <div className="w-11 h-11 sm:w-12 sm:h-12 rounded-xl bg-primary-container text-on-primary flex items-center justify-center shrink-0">
              <span className="material-symbols-outlined text-[24px]">verified</span>
            </div>
            <div className="flex flex-col min-w-0">
              <span className="font-label-lg text-label-lg text-on-surface font-semibold">
                Ready for your next learning milestone?
              </span>
              <p className="font-body-sm text-body-sm text-secondary mt-0.5">
                Explore over 40+ curated industry micro-internships built with university accredited
                partners.
              </p>
            </div>
          </div>
          <button
            type="button"
            onClick={() => nav('explore_internships')}
            className="w-full sm:w-auto px-5 py-2.5 bg-primary text-on-primary rounded-lg font-label-md text-label-md hover:bg-primary-container transition-colors text-center shadow-sm cursor-pointer font-semibold shrink-0"
          >
            Explore Internships
          </button>
        </div>

        {/* Academic Mentor card */}
        <div className="bg-surface-container-lowest rounded-2xl p-5 sm:p-6 flex items-center justify-between shadow-sm border border-outline-variant/30">
          <div className="flex items-center gap-3.5">
            <div className="w-10 h-10 rounded-full bg-secondary-container text-on-secondary-container flex items-center justify-center">
              <span className="material-symbols-outlined text-[20px]">support_agent</span>
            </div>
            <div className="flex flex-col">
              <span className="font-label-md text-label-md text-on-surface font-semibold">
                Academic Mentor
              </span>
              <span className="font-body-sm text-body-sm text-secondary">Office hours: 2PM - 5PM</span>
            </div>
          </div>
          <button
            type="button"
            onClick={() => setContactMentorNotice(true)}
            className="p-2 rounded-lg bg-surface-container hover:bg-surface-container-high text-on-surface transition-colors cursor-pointer"
            title="Chat with Mentor"
          >
            <span className="material-symbols-outlined text-[20px]">chat_bubble_outline</span>
          </button>
        </div>
      </div>

      {contactMentorNotice && (
        <div className="p-4 rounded-xl bg-surface-container-low border border-primary/20 flex items-center justify-between text-on-surface">
          <div className="flex items-center gap-2.5">
            <span className="material-symbols-outlined text-primary">chat</span>
            <span className="text-body-sm font-medium">
              Connecting with Academic Mentor Rohan Shrestha during active office hours (2:00 PM – 5:00 PM NPT).
            </span>
          </div>
          <button
            type="button"
            onClick={() => setContactMentorNotice(false)}
            className="text-secondary hover:text-on-surface"
          >
            <span className="material-symbols-outlined text-[18px]">close</span>
          </button>
        </div>
      )}
    </div>
  );
};

export default MyInternshipsPage;
