export interface StudentCertificate {
  id: string;
  credentialId: string;
  programId: string;
  programTitle: string;
  discipline: string;
  studentName: string;
  issuedDate: string;
  totalHoursCompleted: number;
  skillsDemonstrated: string[];
  instructorName: string;
  instructorTitle: string;
  verificationUrl: string;
}
