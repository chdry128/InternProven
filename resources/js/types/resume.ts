export type ResumeTemplate = 'modern' | 'classic' | 'minimal';

export interface PersonalInfo {
  full_name?: string;
  email?: string;
  phone?: string;
  location?: string;
  website?: string;
  linkedin?: string;
  github?: string;
  summary_headline?: string;
  photo_url?: string | null;
}

/**
 * Normalize optional user-entered URLs on blur / save:
 * trims whitespace, leaves empty strings empty, auto-prepends https:// to
 * scheme-less domains (e.g. github.com/user), and leaves explicit schemes intact.
 */
export function normalizeOptionalUrl(raw?: string | null): string {
  if (!raw) return '';
  const trimmed = raw.trim();
  if (!trimmed) return '';
  if (/^[a-z][a-z0-9+.-]*:/i.test(trimmed)) {
    return trimmed;
  }
  if (/^[^\s/]+\.[^\s]+$/i.test(trimmed)) {
    return `https://${trimmed.replace(/^\/+/, '')}`;
  }
  return trimmed;
}

export interface EducationEntry {
  id: string;
  institution: string;
  degree: string;
  field?: string;
  start_date?: string;
  end_date?: string;
  description?: string;
  order: number;
}

export interface ExperienceEntry {
  id: string;
  company: string;
  position: string;
  start_date?: string;
  end_date?: string;
  current: boolean;
  description?: string;
  order: number;
}

export interface SkillEntry {
  id: string;
  name: string;
  category: string;
  order: number;
}

export interface ProjectEntry {
  id: string;
  title: string;
  description?: string;
  url?: string;
  technologies: string[];
  date?: string;
  order: number;
}

export interface CertificationEntry {
  id: string;
  name: string;
  issuer: string;
  date?: string;
  credential_id?: string;
  url?: string;
  order: number;
}

export interface Resume {
  id: number;
  user_id: number;
  title: string;
  template: ResumeTemplate;
  personal_info: PersonalInfo | null;
  summary: string | null;
  education: EducationEntry[] | null;
  experience: ExperienceEntry[] | null;
  skills: SkillEntry[] | null;
  projects: ProjectEntry[] | null;
  certifications: CertificationEntry[] | null;
  last_auto_fill_at: string | null;
  download_count?: number;
  last_downloaded_at?: string | null;
  created_at: string;
  updated_at: string;
}

export interface AutoFillPreview {
  personal_info: PersonalInfo | null;
  summary: string | null;
  education: EducationEntry[];
  experience: ExperienceEntry[];
  skills: SkillEntry[];
  projects: ProjectEntry[];
  certifications: CertificationEntry[];
}

export const AVAILABLE_TEMPLATES: { value: ResumeTemplate; label: string; description: string }[] = [
  {
    value: 'modern',
    label: 'Modern',
    description: 'Clean, sans-serif, accent color',
  },
  {
    value: 'classic',
    label: 'Classic',
    description: 'Traditional, serif, black and white',
  },
  {
    value: 'minimal',
    label: 'Minimal',
    description: 'Lots of whitespace, single column',
  },
];

export interface ResumeSectionsSummary {
  education_count: number;
  experience_count: number;
  skills_count: number;
  projects_count: number;
  certifications_count: number;
}

export interface ResumeListItem {
  id: number;
  title: string;
  template: ResumeTemplate;
  updated_at?: string;
  created_at?: string;
  last_auto_fill_at?: string | null;
  download_count?: number;
  last_downloaded_at?: string | null;
  sections_summary?: ResumeSectionsSummary;
}

export function generateEntryId(): string {
  if (typeof crypto !== 'undefined' && typeof crypto.randomUUID === 'function') {
    return crypto.randomUUID();
  }
  return 'xxxxxxxx-xxxx-4xxx-yxxx-xxxxxxxxxxxx'.replace(/[xy]/g, function (c) {
    const r = (Math.random() * 16) | 0;
    const v = c === 'x' ? r : (r & 0x3) | 0x8;
    return v.toString(16);
  });
}


