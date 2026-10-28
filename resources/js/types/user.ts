export interface UserProfile {
  id: string;
  name: string;
  email: string;
  avatarInitials: string;
  role: 'student' | 'admin';
  institution: string; // e.g. "Tribhuvan University (TU)"
  degree: string; // e.g. "Bachelor of Business Administration (BBA)"
  location: string; // e.g. "Kathmandu, Nepal"
  bio: string;
  skills: string[];
  joinedDate: string;
  contactNumber?: string;
  githubUsername?: string;
  linkedinUrl?: string;
}
