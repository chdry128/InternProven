export type SubmissionType =
  | 'code'
  | 'github_url'
  | 'file_upload'
  | 'written_answer'
  | 'spreadsheet'
  | 'cybersecurity_report';

export type TaskStatus =
  | 'locked'
  | 'not_started'
  | 'in_progress'
  | 'submitted'
  | 'under_review'
  | 'revision_requested'
  | 'approved';

export interface CodeSubmissionConfig {
  type: 'code';
  language: 'javascript' | 'typescript' | 'python' | 'html_css' | 'sql';
  starterCode?: string;
  testCasesDescription?: string;
}

export interface GithubUrlSubmissionConfig {
  type: 'github_url';
  repositoryNamePrompt: string;
  branchName?: string;
  requiredFilesNotice?: string;
}

export interface FileUploadSubmissionConfig {
  type: 'file_upload';
  acceptedFormats: string[]; // e.g. ['.pdf', '.zip', '.docx']
  maxFileSizeMb: number;
}

export interface WrittenAnswerSubmissionConfig {
  type: 'written_answer';
  minWords?: number;
  maxWords?: number;
  guidingQuestions?: string[];
}

export interface SpreadsheetSubmissionConfig {
  type: 'spreadsheet';
  templateDownloadUrl?: string;
  requiredSheets?: string[];
}

export interface CybersecurityReportSubmissionConfig {
  type: 'cybersecurity_report';
  scopeNotice: string;
  evidenceChecklist: string[];
}

export type TaskSubmissionConfig =
  | CodeSubmissionConfig
  | GithubUrlSubmissionConfig
  | FileUploadSubmissionConfig
  | WrittenAnswerSubmissionConfig
  | SpreadsheetSubmissionConfig
  | CybersecurityReportSubmissionConfig;

export interface TaskDeliverable {
  id: string;
  title: string;
  description: string;
  required: boolean;
}

export interface RubricCriterion {
  id: string;
  title: string;
  maxScore: number;
  description: string;
}

export interface InternshipTask {
  id: string;
  programId: string;
  taskNumber: number;
  title: string;
  shortDescription: string;
  instructions: string;
  backgroundContext?: string;
  estimatedHours: string;
  dueInDays?: number;
  dueDate?: string;
  submissionType: SubmissionType;
  submissionConfig: TaskSubmissionConfig;
  deliverables: TaskDeliverable[];
  rubric: RubricCriterion[];
  status: TaskStatus;
  isLocked?: boolean;
}
