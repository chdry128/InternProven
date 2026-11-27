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

export interface CertificateSettingsData {
  id?: number;
  issuerName: string;
  taglineText: string;
  mottoText: string;
  footerMotto: string;
  signatoryName: string;
  signatoryDesignation: string;
  signatureImagePath?: string | null;
  signatureImageUrl?: string | null;
  signatureScale?: number;
  signatureInk?: 'navy' | 'original' | string;
  verifyDisplayUrl: string;
  useGlobalSignatory: boolean;
  updatedAt?: string | null;
}
