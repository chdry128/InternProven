import { StudentCertificate } from '../types/certificate';

export const mockCertificates: StudentCertificate[] = [
  {
    id: 'cert_biz_01',
    credentialId: 'PW-2026-BIZ-89421',
    programId: 'int_biz_06',
    programTitle: 'Business Strategy & Entrepreneurship',
    discipline: 'Business & Strategy',
    studentName: 'Abhay Sharma',
    issuedDate: 'October 24, 2026',
    totalHoursCompleted: 24,
    skillsDemonstrated: [
      'Business Model Canvas Development',
      'Market Sizing & TAM/SAM/SOM Calculation',
      'Startup Unit Economics',
      'Investor Pitch Deck Preparation',
    ],
    instructorName: 'Aayush Rijal',
    instructorTitle: 'Venture Partner, Himalayan Seed Fund',
    verificationUrl: 'https://internproven.in/verify/PW-2026-BIZ-89421',
  },
];
