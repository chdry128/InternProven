import { SubmissionType } from './task';

export type SubmissionStatus =
  | 'submitted'
  | 'under_review'
  | 'revision_requested'
  | 'approved';

export interface RubricScore {
  criterionId: string;
  criterionTitle: string;
  score: number;
  maxScore: number;
  comments?: string;
}

export interface ReviewerFeedback {
  reviewerName: string;
  reviewerRole: string;
  reviewedAt: string;
  generalNotes: string;
  revisionRequired: boolean;
  revisionInstructions?: string;
  rubricScores: RubricScore[];
}

export interface StudentSubmission {
  id: string;
  taskId: string;
  taskNumber: number;
  taskTitle: string;
  programId: string;
  programTitle: string;
  discipline: string;
  submittedAt: string;
  status: SubmissionStatus;
  submissionType: SubmissionType;
  submissionPayload: {
    githubUrl?: string;
    codeContent?: string;
    writtenContent?: string;
    fileName?: string;
    fileSize?: string;
    notes?: string;
  };
  feedback?: ReviewerFeedback;
}
