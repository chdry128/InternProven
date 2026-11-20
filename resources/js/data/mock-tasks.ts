import { InternshipTask } from '../types/task';

export const mockTasks: InternshipTask[] = [
  {
    id: 'task_fe_06',
    programId: 'int_fe_01',
    taskNumber: 6,
    title: 'Task 6 — Build a responsive landing page',
    shortDescription:
      'Convert the provided Figma wireframe into a responsive page using HTML & CSS. Include mobile breakpoint at 768px and submit your GitHub repository URL.',
    instructions:
      'In this assignment, you will convert a professional SaaS landing page design into clean, semantic HTML5 and CSS. Ensure that the navigation collapses cleanly on mobile viewports (<768px), forms include accessible labels and focus styles, and images are lazy loaded.',
    backgroundContext:
      'Modern web developers must faithfully recreate design specs while optimizing for cross-device responsiveness, accessibility, and clean markup hierarchy.',
    estimatedHours: '~6 hrs',
    dueInDays: 4,
    dueDate: 'Nov 2, 2026',
    submissionType: 'github_url',
    submissionConfig: {
      type: 'github_url',
      repositoryNamePrompt: 'https://github.com/your-username/internproven-landing-page',
      branchName: 'main',
      requiredFilesNotice: 'Ensure index.html, style.css or tailwind config, and README.md are at the repository root.',
    },
    deliverables: [
      { id: 'd1', title: 'GitHub Repository URL', description: 'Public GitHub repo link with commit history', required: true },
      { id: 'd2', title: 'Live Preview Link', description: 'Deployed on GitHub Pages, Vercel, or Netlify', required: true },
      { id: 'd3', title: 'README Documentation', description: 'Brief explanation of architectural choices and breakpoint setup', required: true },
      { id: 'd4', title: 'Lighthouse Audit Score', description: 'Performance & Accessibility score above 90', required: false },
    ],
    rubric: [
      { id: 'r1', title: 'Semantic HTML Hierarchy', maxScore: 25, description: 'Correct usage of header, main, nav, section, article, and accessible labels.' },
      { id: 'r2', title: 'Responsive Breakpoint Execution', maxScore: 30, description: 'Flawless behavior on mobile (<768px), tablet, and desktop (1440px).' },
      { id: 'r3', title: 'Code Cleanliness & Conventions', maxScore: 25, description: 'Organized CSS rules, clean variable usage, absence of unnecessary inline styles.' },
      { id: 'r4', title: 'Git Commit Quality', maxScore: 20, description: 'Meaningful commit messages tracking incremental development.' },
    ],
    status: 'in_progress',
  },
  {
    id: 'task_cyber_01',
    programId: 'int_cyber_02',
    taskNumber: 1,
    title: 'Task 1 — Network Reconnaissance & Port Scanning',
    shortDescription:
      'Execute authorized port scanning against the sandbox target IP, identify open service versions, and compile a vulnerability triage report.',
    instructions:
      'Using the provided safe lab environment (target IP: 10.10.14.22), perform service identification and banner grabbing. Document all open ports, detected daemon versions, potential known vulnerabilities (CVEs), and remediation steps.',
    backgroundContext:
      'Authorized reconnaissance is the initial phase of security assessment. Precision, methodical logging, and strict adherence to rules of engagement are required.',
    estimatedHours: '~4 hrs',
    dueInDays: 7,
    dueDate: 'Nov 5, 2026',
    submissionType: 'cybersecurity_report',
    submissionConfig: {
      type: 'cybersecurity_report',
      scopeNotice: 'Strictly authorized lab network 10.10.14.0/24 only. Never scan unauthorized public endpoints.',
      evidenceChecklist: [
        'Nmap or service discovery command output log',
        'Service version identification table',
        'CVE cross-reference for outdated daemons',
        'Executive remediation recommendations',
      ],
    },
    deliverables: [
      { id: 'cd1', title: 'Executive Summary Report (PDF)', description: 'Formal vulnerability triage report formatted as PDF', required: true },
      { id: 'cd2', title: 'Command Log Evidence', description: 'Terminal log or text file showing exact scan commands and flags', required: true },
    ],
    rubric: [
      { id: 'cr1', title: 'Accuracy of Service Enumeration', maxScore: 35, description: 'Correctly identifying open ports and protocol versions.' },
      { id: 'cr2', title: 'Risk Assessment & CVE Identification', maxScore: 35, description: 'Accurate severity ratings and CVE references.' },
      { id: 'cr3', title: 'Remediation Clarity', maxScore: 30, description: 'Actionable patching and firewall rule instructions.' },
    ],
    status: 'not_started',
  },
  {
    id: 'task_acc_02',
    programId: 'int_acc_03',
    taskNumber: 2,
    title: 'Task 2 — Three-Statement Financial Forecast Model',
    shortDescription:
      'Build an integrated 3-year financial model in Excel/Google Sheets connecting Income Statement, Balance Sheet, and Cash Flow Statement.',
    instructions:
      'Download the provided quarterly historical financial statements for Kathmandu Retailers Ltd. Project revenue growth over the next 3 years under Base, Conservative, and Aggressive scenarios. Dynamically link the statements so that cash on the balance sheet ties out to ending cash on the statement of cash flows.',
    backgroundContext:
      'Integrated financial statement modeling is the cornerstone of corporate financial planning, valuation, and advisory services.',
    estimatedHours: '~5 hrs',
    dueInDays: 12,
    dueDate: 'Nov 10, 2026',
    submissionType: 'spreadsheet',
    submissionConfig: {
      type: 'spreadsheet',
      templateDownloadUrl: '/downloads/financial-model-template.xlsx',
      requiredSheets: ['Assumptions', 'Income Statement', 'Balance Sheet', 'Cash Flow', 'Ratios & Charts'],
    },
    deliverables: [
      { id: 'ad1', title: 'Completed Financial Model (.xlsx)', description: 'Fully formulated Excel workbook with dynamic linkages', required: true },
      { id: 'ad2', title: 'Scenario Analysis Summary Memo', description: '1-page commentary on liquidity constraints under the conservative scenario', required: true },
    ],
    rubric: [
      { id: 'ar1', title: 'Three-Statement Dynamic Linkage', maxScore: 40, description: 'Balance sheet balances with zero plug error across all 3 projected years.' },
      { id: 'ar2', title: 'Formulas & Auditing Hygiene', maxScore: 30, description: 'No hardcoded numbers inside formulas; clean color coding conventions.' },
      { id: 'ar3', title: 'Scenario Stress-Testing', maxScore: 30, description: 'Realistic sensitivity and scenario switch implementation.' },
    ],
    status: 'not_started',
  },
  {
    id: 'task_mkt_02',
    programId: 'int_mkt_04',
    taskNumber: 2,
    title: 'Task 2 — Technical SEO Audit & Keyword Strategy',
    shortDescription:
      'Conduct a full on-page and technical SEO audit of the case study e-commerce store and draft an actionable keyword ranking strategy.',
    instructions:
      'Review the provided client domain. Analyze crawlability, metadata, core web vitals, and internal linking structure. Identify 15 high-intent target keywords for the Nepal market and provide recommended title tag, meta description, and H1/H2 structures.',
    backgroundContext:
      'Technical SEO provides the organic foundation for web traffic growth by ensuring search engines can discover, index, and rank content effectively.',
    estimatedHours: '~4 hrs',
    dueInDays: 1,
    dueDate: 'Oct 29, 2026',
    submissionType: 'written_answer',
    submissionConfig: {
      type: 'written_answer',
      minWords: 800,
      maxWords: 1500,
      guidingQuestions: [
        'What are the primary technical crawl roadblocks discovered on the site?',
        'How does your chosen keyword cluster align with user search intent in Nepal?',
        'What specific meta optimizations do you recommend for the top 5 product category pages?',
      ],
    },
    deliverables: [
      { id: 'md1', title: 'SEO Audit Report', description: 'Comprehensive written audit answering all guiding questions', required: true },
      { id: 'md2', title: 'Keyword Mapping Table', description: 'Table mapping 15 keywords to specific URL targets with search volume', required: true },
    ],
    rubric: [
      { id: 'mr1', title: 'Technical Problem Identification', maxScore: 30, description: 'Thorough diagnosis of indexing and performance issues.' },
      { id: 'mr2', title: 'Keyword Intent Alignment', maxScore: 40, description: 'Relevance and competitiveness of suggested keyword clusters.' },
      { id: 'mr3', title: 'Implementation Feasibility', maxScore: 30, description: 'Clarity and actionability of proposed technical changes.' },
    ],
    status: 'revision_requested',
  },
  {
    id: 'task_data_01',
    programId: 'int_data_05',
    taskNumber: 1,
    title: 'Task 1 — Data Cleaning and Exploratory Data Analysis (EDA)',
    shortDescription:
      'Write Python code with Pandas to clean an untidy consumer transactions dataset and generate summary distribution plots.',
    instructions:
      'Load the raw transaction CSV file. Handle missing values, parse date formats, remove outlier anomalies, and compute monthly active user statistics. Write your code in the provided workspace or submit your clean Jupyter Notebook script.',
    backgroundContext:
      'Data preparation and exploratory analysis typically consume 70% of an applied data scientist time. Clean pipelines are critical for reliable insights.',
    estimatedHours: '~5 hrs',
    dueInDays: 14,
    dueDate: 'Nov 12, 2026',
    submissionType: 'code',
    submissionConfig: {
      type: 'code',
      language: 'python',
      starterCode: `# InternProven AI & Data Science Internship
# Task 1: Data Cleaning & Exploratory Analysis

import pandas as pd
import numpy as np

def clean_transactions(raw_df: pd.DataFrame) -> pd.DataFrame:
    """
    Clean raw transactions dataframe:
    - Drop duplicate invoice IDs
    - Fill missing customer IDs with placeholder
    - Convert transaction_date to datetime
    """
    # TODO: Implement cleaning steps
    cleaned_df = raw_df.copy()
    return cleaned_df
`,
      testCasesDescription: 'Script should execute without exceptions and output cleaned shape matching validation spec (14,200 rows x 8 columns).',
    },
    deliverables: [
      { id: 'dd1', title: 'Python Cleaning Script', description: 'Clean Python script or Jupyter Notebook (.ipynb)', required: true },
      { id: 'dd2', title: 'EDA Summary Findings Memo', description: 'Brief written takeaway summarizing seasonal purchasing patterns', required: true },
    ],
    rubric: [
      { id: 'dr1', title: 'Handling Missing & Outlier Data', maxScore: 35, description: 'Appropriate imputation and filtering logic.' },
      { id: 'dr2', title: 'Vectorized Pandas Performance', maxScore: 35, description: 'Use of idiomatic Pandas operations avoiding slow iterative loops.' },
      { id: 'dr3', title: 'Insightful EDA Visualizations', maxScore: 30, description: 'Clear charts with informative labels and titles.' },
    ],
    status: 'not_started',
  },
];
