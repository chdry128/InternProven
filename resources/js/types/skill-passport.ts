export interface SkillPassportSetting {
  id: number;
  user_id: number;
  public_profile_enabled: boolean;
  featured_on_homepage: boolean;
  public_slug: string | null;
  public_bio: string | null;
  show_profile_picture: boolean;
  show_full_name: boolean;
  show_education: boolean;
  show_projects: boolean;
  show_skills: boolean;
  show_certificates: boolean;
  show_contact_links: boolean;
  contact_links: {
    github?: string;
    linkedin?: string;
    portfolio?: string;
    email?: string;
  } | null;
  created_at: string;
  updated_at: string;
}

export interface VerifiedSkill {
  name: string;
  certificates_count: number;
}

export interface PortfolioProject {
  id: number | string;
  title: string;
  description: string;
  type: 'code' | 'github_url' | 'file_upload' | 'written_answer' | 'spreadsheet' | 'cybersecurity_report' | string;
  submitted_at: string | null;
  approved_at: string | null;
  repo_url: string | null;
  demo_url: string | null;
}

export interface PublicCertificate {
  credential_id: string;
  program_title: string;
  discipline: string;
  issued_date: string | null;
  verification_url: string;
}

export interface PublicSkillPassport {
  display_name: string;
  bio: string | null;
  avatar_url: string | null;
  skills: VerifiedSkill[];
  projects: PortfolioProject[];
  certificates: PublicCertificate[];
  education: {
    institution?: string;
    degree?: string;
    field?: string;
  } | null;
  contact_links: {
    github?: string;
    linkedin?: string;
    portfolio?: string;
    email?: string;
  };
  stats: {
    certificates_count: number;
    projects_count: number;
    skills_count: number;
  };
  verification_url: string;
  slug: string;
}

export interface SkillPassportEditorData {
  setting: SkillPassportSetting;
  suggested_slug: string;
  slug_validation_errors: string[];
}

