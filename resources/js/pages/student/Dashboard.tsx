import React from 'react';
import { router } from '@inertiajs/react';
import { InternshipProgram } from '../../types/internship';
import { InternshipTask } from '../../types/task';
import { UserProfile } from '../../types/user';
import { mockCurrentUser } from '../../data/mock-user';
import { mockInternships } from '../../data/mock-internships';
import { mockTasks } from '../../data/mock-tasks';
import { mockNotifications } from '../../data/mock-notifications';
import { DashboardHeroCard } from '../../components/dashboard/hero-card';
import { NextTaskCard } from '../../components/dashboard/next-task-card';
import { RecommendedInternships } from '../../components/dashboard/recommended-internships';
import { DashboardStatsGrid } from '../../components/dashboard/stats-grid';
import { UpcomingDeadlines, DeadlineItem } from '../../components/dashboard/upcoming-deadlines';
import { RecentActivity } from '../../components/dashboard/recent-activity';
import { navigateTo } from '../../lib/navigation';

export interface DashboardPageProps {
  user?: UserProfile;
  featuredProgram?: InternshipProgram | null;
  enrolledPrograms?: InternshipProgram[];
  selectedProgramSlug?: string;
  nextTask?: InternshipTask | null;
  recommendedPrograms?: InternshipProgram[];
  deadlines?: DeadlineItem[];
  stats?: {
    activeCount: number;
    completedCount: number;
    awaitingReviewCount?: number;
    needsRevisionCount?: number;
    hoursLearned: number;
    certificatesCount: number;
  };
  notifications?: any[];
  isAdminViewing?: boolean;
  onNavigate?: (path: string, slug?: string) => void;
}

export const DashboardPage: React.FC<DashboardPageProps> = ({
  user,
  featuredProgram: propFeaturedProgram,
  enrolledPrograms,
  nextTask: propNextTask,
  recommendedPrograms: propRecommendedPrograms,
  deadlines: propDeadlines,
  stats,
  notifications,
  onNavigate,
}) => {
  const nav = onNavigate || navigateTo;
  const currentUser = user || mockCurrentUser;

  // In live Inertia mode, propFeaturedProgram will be explicitly provided (or null if 0 enrollments)
  // In standalone showcase mode, fallback to mock data
  const hasExplicitProgram = propFeaturedProgram !== undefined;
  const featuredProgram = hasExplicitProgram
    ? propFeaturedProgram
    : mockInternships.find((i) => i.featured) || mockInternships[0];

  const hasExplicitTask = propNextTask !== undefined;
  const nextTask = hasExplicitTask
    ? propNextTask
    : mockTasks.find((t) => t.id === 'task_fe_06') || mockTasks[0];

  const recommendedPrograms =
    propRecommendedPrograms !== undefined
      ? propRecommendedPrograms
      : mockInternships.filter((i) => i.recommended);

  const defaultDeadlines: DeadlineItem[] = [
    {
      id: 'task_fe_06',
      title: 'Landing page build',
      dueDate: 'Due Nov 2',
      daysLeftText: '4 days left',
      isUrgent: true,
    },
    {
      id: 'task_acc_02',
      title: 'Market research report',
      dueDate: 'Due Nov 10',
      daysLeftText: 'No rush',
      isUrgent: false,
    },
  ];

  const deadlines = propDeadlines !== undefined ? propDeadlines : defaultDeadlines;
  const activityList = notifications !== undefined ? notifications : mockNotifications;
  const isInertia = typeof document !== 'undefined' && !!document.getElementById('app')?.hasAttribute('data-page');

  const handleContinue = () => {
    if (nextTask?.id) {
      if (isInertia) {
        router.visit(`/tasks/${nextTask.id}`);
      } else {
        nav('task_workspace', nextTask.id);
      }
    } else if (featuredProgram?.nextTaskId) {
      if (isInertia) {
        router.visit(`/tasks/${featuredProgram.nextTaskId}`);
      } else {
        nav('task_workspace', featuredProgram.nextTaskId);
      }
    } else if (featuredProgram?.slug) {
      if (isInertia) {
        router.visit(`/tasks?internship=${featuredProgram.slug}`);
      } else {
        nav('task_workspace');
      }
    } else {
      nav('task_workspace');
    }
  };

  return (
    <div className="flex flex-col gap-space-lg w-full min-w-0 pb-12">
      {/* Welcome Sub-Header with CTA Button */}
      <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-2 min-w-0">
        <div className="flex flex-col gap-1 min-w-0">
          <div className="flex items-center gap-2 flex-wrap">
            <h1 className="font-headline-lg text-headline-lg text-on-surface tracking-tight font-bold truncate">
              Welcome back, {currentUser.name}
            </h1>
            <span className="inline-flex items-center px-2.5 py-0.5 rounded-full bg-primary-container text-on-primary-container text-xs font-semibold shrink-0">
              Fall 2026 Cohort
            </span>
          </div>
          <p className="font-body-md text-body-md text-on-surface-variant truncate">
            {currentUser.institution} · {currentUser.degree}
          </p>
        </div>

        <div className="flex items-center gap-3 shrink-0">
          <button
            type="button"
            onClick={() => nav('explore_internships')}
            className="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-primary text-on-primary font-label-md text-label-md font-semibold hover:bg-primary/90 transition-all shadow-xs cursor-pointer"
          >
            <span className="material-symbols-outlined text-[18px]">add</span>
            <span>Explore internships</span>
          </button>
        </div>
      </div>

      {/* Primary Dashboard Grid: 65% / 35% Asymmetric Split */}
      <div className="grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-start min-w-0 w-full">
        {/* Left Column (approx 65% / 8 of 12 cols) */}
        <div className="lg:col-span-8 flex flex-col gap-space-lg min-w-0 w-full">
          {/* Active Journey Featured Hero Card or Onboarding Empty State */}
          {featuredProgram ? (
            <>
              {enrolledPrograms && enrolledPrograms.length > 1 && (
                <div className="flex items-center gap-2 overflow-x-auto pb-1 max-w-full min-w-0">
                  <span className="text-xs font-semibold text-secondary uppercase tracking-wider shrink-0">
                    Switch Program:
                  </span>
                  {enrolledPrograms.map((prog) => {
                    const isSelected = prog.slug === featuredProgram?.slug;
                    return (
                      <button
                        key={prog.id}
                        type="button"
                        onClick={() => {
                          if (isInertia) {
                            router.visit(`/dashboard?program=${prog.slug}`, { preserveScroll: true });
                          }
                        }}
                        className={`px-3 py-1 rounded-full text-xs font-semibold transition-all shrink-0 cursor-pointer ${
                          isSelected
                            ? 'bg-primary text-on-primary shadow-xs'
                            : 'bg-surface-container text-on-surface hover:bg-surface-container-high'
                        }`}
                      >
                        {prog.title}
                      </button>
                    );
                  })}
                </div>
              )}

              <DashboardHeroCard
                program={featuredProgram}
                onContinue={handleContinue}
                onViewDetails={() => {
                  if (isInertia) {
                    router.visit(`/internships/${featuredProgram.slug}`);
                  } else {
                    nav('internship_detail', featuredProgram.slug);
                  }
                }}
              />

              {/* Your Next Task Card */}
              {nextTask && (
                <NextTaskCard
                  task={nextTask}
                  onStartTask={() => {
                    if (isInertia) {
                      router.visit(`/tasks/${nextTask.id}`);
                    } else {
                      nav('task_workspace', nextTask.id);
                    }
                  }}
                />
              )}
            </>
          ) : (
            <div className="rounded-2xl p-8 bg-surface-container-lowest border border-outline-variant/30 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-6">
              <div className="flex flex-col gap-2 max-w-lg">
                <div className="flex items-center gap-2 text-primary font-bold text-xs uppercase tracking-wider">
                  <span className="material-symbols-outlined text-[18px]">rocket_launch</span>
                  <span>Get Started on InternProven</span>
                </div>
                <h2 className="font-headline-md text-headline-md font-bold text-on-surface">
                  Ready to build your career portfolio?
                </h2>
                <p className="text-body-md text-on-surface-variant leading-relaxed">
                  You are not currently enrolled in any virtual internships. Browse our multi-disciplinary catalog across Technology, AI, Cybersecurity, Finance, and Marketing to start your journey.
                </p>
              </div>
              <button
                type="button"
                onClick={() => nav('explore_internships')}
                className="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-primary text-on-primary font-label-lg text-label-lg font-bold hover:bg-primary/90 transition-all shadow-sm shrink-0 cursor-pointer self-start sm:self-center"
              >
                <span className="material-symbols-outlined text-[20px]">travel_explore</span>
                <span>Browse Programs</span>
              </button>
            </div>
          )}

          {/* Recommended Internships Section */}
          <RecommendedInternships
            programs={recommendedPrograms}
            onViewAll={() => nav('explore_internships')}
            onSelectProgram={(slug) => nav('internship_detail', slug)}
          />
        </div>

        {/* Right Column (approx 35% / 4 of 12 cols) */}
        <div className="lg:col-span-4 flex flex-col gap-space-lg min-w-0 w-full">
          {/* Internship Progress 2x2 Grid with Real Live Stats */}
          <DashboardStatsGrid
            activeCount={stats?.activeCount ?? 0}
            awaitingReviewCount={stats?.awaitingReviewCount ?? 0}
            needsRevisionCount={stats?.needsRevisionCount ?? 0}
            completedCount={stats?.completedCount ?? 0}
          />

          {/* Upcoming Deadlines Widget */}
          <UpcomingDeadlines deadlines={deadlines} />

          {/* Recent Activity Feed */}
          <RecentActivity
            activities={activityList}
            onViewAll={() => nav('notifications')}
            onSelectActivity={(path) => nav(path || 'notifications')}
          />
        </div>
      </div>
    </div>
  );
};

export default DashboardPage;
