export type Discipline =
  | 'Technology & Development'
  | 'AI & Data Science'
  | 'Cybersecurity'
  | 'Commerce & Finance'
  | 'Marketing & Content'
  | 'Business & Strategy'
  | 'Research & Analytics';

export type InternshipLevel = 'Beginner' | 'Intermediate' | 'Advanced';

export type EnrollmentStatus =
  | 'available'
  | 'enrolled'
  | 'in_progress'
  | 'completed';

export interface InternshipProgram {
  id: string;
  slug: string;
  title: string;
  discipline: Discipline;
  level: InternshipLevel;
  totalTasks: number;
  completedTasks: number;
  estimatedDuration: string; // e.g. "4-6 weeks"
  weeklyEffort: string; // e.g. "6-8 hrs/week"
  status: EnrollmentStatus;
  progressPercent: number;
  description: string;
  learningOutcomes: string[];
  prerequisites: string[];
  instructor: {
    name: string;
    title: string;
    organization: string;
  };
  featured?: boolean;
  is_featured?: boolean;
  short_description?: string;
  shortDescription?: string;
  recommended?: boolean;
  nextTaskTitle?: string;
  nextTaskId?: string;
  enrollment_fee?: number | string;
  enrollmentFee?: number | string;
  currency?: string;
  isFree?: boolean;
  is_free?: boolean;
}

export interface PublicInternship {
  id: string;
  slug: string;
  title: string;
  discipline: string;
  level: InternshipLevel;
  total_tasks: number;
  estimated_duration?: string;
  weekly_effort?: string;
  description: string;
  short_description?: string | null;
  is_featured: boolean;
  instructor_name?: string;
  instructor_title?: string;
  instructor_organization?: string;
  created_at?: string;
  enrollment_fee?: number | string;
  enrollmentFee?: number | string;
  currency?: string;
  is_free?: boolean;
  isFree?: boolean;
}
