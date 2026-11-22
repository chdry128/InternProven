import { StudentSubmission } from '../types/submission';

export const mockSubmissions: StudentSubmission[] = [
  {
    id: 'sub_001',
    taskId: 'task_fe_04',
    taskNumber: 4,
    taskTitle: 'Task 4 — Interactive Navigation & Dropdown States',
    programId: 'int_fe_01',
    programTitle: 'Frontend Development Internship',
    discipline: 'Technology & Development',
    submittedAt: 'Today at 09:30 AM',
    status: 'approved',
    submissionType: 'github_url',
    submissionPayload: {
      githubUrl: 'https://github.com/bikramshah-tu/internproven-interactive-nav',
      notes: 'Implemented with semantic nav, aria-expanded attributes, and keyboard Escape listener for mobile drawer dismissal.',
    },
    feedback: {
      reviewerName: 'Rohan Shrestha',
      reviewerRole: 'Principal UI Architect',
      reviewedAt: '2 hours ago',
      generalNotes:
        'Excellent work on the keyboard accessibility features! The drawer transitions smoothly and focus trapping works properly on mobile viewports.',
      revisionRequired: false,
      rubricScores: [
        { criterionId: 'r1', criterionTitle: 'Keyboard Navigation & ARIA', score: 25, maxScore: 25, comments: 'Exemplary focus control.' },
        { criterionId: 'r2', criterionTitle: 'Visual Polish & Micro-interactions', score: 24, maxScore: 25, comments: 'Clean transitions.' },
        { criterionId: 'r3', criterionTitle: 'Clean Modular JavaScript', score: 23, maxScore: 25, comments: 'Well separated event listeners.' },
        { criterionId: 'r4', criterionTitle: 'Git Commit History', score: 25, maxScore: 25, comments: 'Descriptive conventional commits.' },
      ],
    },
  },
  {
    id: 'sub_002',
    taskId: 'task_mkt_02',
    taskNumber: 2,
    taskTitle: 'Task 2 — Technical SEO Audit & Keyword Strategy',
    programId: 'int_mkt_04',
    programTitle: 'Digital Marketing Internship',
    discipline: 'Marketing & Content',
    submittedAt: 'Yesterday at 04:15 PM',
    status: 'revision_requested',
    submissionType: 'written_answer',
    submissionPayload: {
      writtenContent:
        'The technical SEO audit for Himalayan Handicrafts revealed three main issues: 1. Broken canonical tags on category pages. 2. Heavy uncompressed banner images causing LCP over 4.2 seconds. 3. Missing Open Graph social meta tags...',
      notes: 'Initial draft covering 10 primary keywords and technical crawling bottlenecks.',
    },
    feedback: {
      reviewerName: 'Sunita Maharjan',
      reviewerRole: 'Growth Marketing Lead',
      reviewedAt: '1 day ago',
      generalNotes:
        'Good start identifying the LCP and canonical issues. However, the keyword cluster lacks search intent classification (informational vs transactional) and search volume estimates for Nepal. Please expand section 2 with intent tags and resubmit.',
      revisionRequired: true,
      revisionInstructions:
        '1. Add search volume estimates and difficulty scores for all 15 keywords.\n2. Label each keyword with intent: Informational, Commercial, or Transactional.\n3. Include 2 long-tail Nepali search query variants.',
      rubricScores: [
        { criterionId: 'mr1', criterionTitle: 'Technical Problem Identification', score: 26, maxScore: 30, comments: 'LCP diagnostic is accurate.' },
        { criterionId: 'mr2', criterionTitle: 'Keyword Intent Alignment', score: 20, maxScore: 40, comments: 'Needs search intent classification and volume data.' },
        { criterionId: 'mr3', criterionTitle: 'Implementation Feasibility', score: 22, maxScore: 30, comments: 'Add more specific recommendations for product schema.' },
      ],
    },
  },
  {
    id: 'sub_003',
    taskId: 'task_acc_01',
    taskNumber: 1,
    taskTitle: 'Task 1 — General Ledger & Trial Balance Preparation',
    programId: 'int_acc_03',
    programTitle: 'Accounting & Financial Analysis',
    discipline: 'Commerce & Finance',
    submittedAt: '2 days ago',
    status: 'under_review',
    submissionType: 'spreadsheet',
    submissionPayload: {
      fileName: 'Kathmandu_Retailers_Trial_Balance_Bikram.xlsx',
      fileSize: '1.4 MB',
      notes: 'All 48 transactions recorded in the journal. Trial balance debits equal credits ($452,000).',
    },
  },
];
