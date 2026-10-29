import React from 'react';
import { mockCurrentUser } from '../../data/mock-user';
import { mockInternships } from '../../data/mock-internships';
import { mockTasks } from '../../data/mock-tasks';
import { mockNotifications } from '../../data/mock-notifications';
import { UserProfile } from '../../types/user';
import { InternshipProgram } from '../../types/internship';
import { InternshipTask } from '../../types/task';
import { DashboardHeroCard } from '../../components/dashboard/hero-card';
import { NextTaskCard } from '../../components/dashboard/next-task-card';
import { RecommendedInternships } from '../../components/dashboard/recommended-internships';
import { DashboardStatsGrid } from '../../components/dashboard/stats-grid';
import { UpcomingDeadlines, DeadlineItem } from '../../components/dashboard/upcoming-deadlines';
import { RecentActivity } from '../../components/dashboard/recent-activity';
import { navigateTo } from '../../lib/navigation';

export interface DashboardPageProps {
  user?: UserProfile;
  featuredProgram?: InternshipProgram;
  nextTask?: InternshipTask;
  recommendedPrograms?: InternshipProgram[];
  deadlines?: DeadlineItem[];
  stats?: {
    activeCount: number;
    completedCount: number;
    hoursLearned: number;
    certificatesCount: number;
  };
  onNavigate?: (path: string, slug?: string) => void;
}

export const DashboardPage: React.FC<DashboardPageProps> = ({
  user,
  featuredProgram: propFeaturedProgram,
  nextTask: propNextTask,
  recommendedPrograms: propRecommendedPrograms,
  deadlines: propDeadlines,
  stats,
  onNavigate,
}) => {
  const nav = onNavigate || navigateTo;
  const currentUser = user || mockCurrentUser;

  // Active featured program: Frontend Development
  const featuredProgram = propFeaturedProgram || mockInternships.find((i) => i.featured) || mockInternships[0];

  // Next task: Task 6 (Frontend)
  const nextTask = propNextTask || mockTasks.find((t) => t.id === 'task_fe_06') || mockTasks[0];

  // Recommended programs (Cybersecurity, Accounting, Digital Marketing)
  const recommendedPrograms = propRecommendedPrograms || mockInternships.filter((i) => i.recommended);

  // Deadlines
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
  const deadlines = propDeadlines || defaultDeadlines;

  return (
    <div className="flex flex-col w-full gap-space-lg pb-10">
      {/* Header Welcome Row */}
      <div className="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
          <h1 className="font-headline-lg text-headline-lg text-on-surface tracking-tight">
            Welcome back, {currentUser.name.split(' ')[0]} 👋
          </h1>
          <p className="font-body-md text-body-md text-on-surface-variant mt-0.5">
            You are enrolled in {stats?.activeCount ?? 2} active internships. Keep up the consistent progress!
          </p>
        </div>

        <div className="flex items-center gap-space-sm shrink-0">
          <button
            type="button"
            onClick={() => nav('explore_internships')}
            className="inline-flex items-center gap-2 px-space-md py-2.5 rounded-lg bg-primary-container text-on-primary hover:bg-primary font-label-lg text-label-lg transition-all shadow-sm cursor-pointer"
          >
            <span className="material-symbols-outlined text-[18px]">add</span>
            <span>Explore internships</span>
          </button>
        </div>
      </div>

      {/* Primary Dashboard Grid: 65% / 35% Asymmetric Split */}
      <div className="grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-start">
        {/* Left Column (approx 65% / 8 of 12 cols) */}
        <div className="lg:col-span-8 flex flex-col gap-space-lg">
          {/* Active Journey Featured Hero Card (Dark Navy) */}
          <DashboardHeroCard
            program={featuredProgram}
            onContinue={() => nav('task_workspace')}
            onViewDetails={() => nav('internship_detail')}
          />

          {/* Your Next Task Card */}
          <NextTaskCard
            task={nextTask}
            onStartTask={() => nav('task_workspace')}
          />

          {/* Recommended Internships Section */}
          <RecommendedInternships
            programs={recommendedPrograms}
            onViewAll={() => nav('explore_internships')}
            onSelectProgram={() => nav('internship_detail')}
          />
        </div>

        {/* Right Column (approx 35% / 4 of 12 cols) */}
        <div className="lg:col-span-4 flex flex-col gap-space-lg">
          {/* Internship Progress 2x2 Grid */}
          <DashboardStatsGrid
            activeCount={stats?.activeCount ?? 2}
            awaitingReviewCount={1}
            needsRevisionCount={1}
            completedCount={stats?.completedCount ?? 0}
          />

          {/* Upcoming Deadlines Widget */}
          <UpcomingDeadlines deadlines={deadlines} />

          {/* Recent Activity Feed */}
          <RecentActivity
            activities={mockNotifications}
            onViewAll={() => nav('notifications')}
            onSelectActivity={(path) => nav(path || 'notifications')}
          />
        </div>
      </div>
    </div>
  );
};

export default DashboardPage;
