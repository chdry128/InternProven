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
  recommended?: boolean;
  nextTaskTitle?: string;
  nextTaskId?: string;
}
