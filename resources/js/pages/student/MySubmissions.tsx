import { navigateTo } from '../../lib/navigation';
import React, { useState, useMemo } from 'react';

export interface SubmissionRecord {
  id: string;
  uid: string;
  taskTitle: string;
  program: string;
  programKey: string;
  submittedAt: string;
  status: 'approved' | 'review' | 'revision' | 'draft';
  statusLabel: string;
  icon: string;
  feedbackNotes: string;
  evaluation: string;
  reviewer: string;
}

export interface MySubmissionsPageProps {
  submissions?: SubmissionRecord[];
  onNavigate?: (path: string, slug?: string) => void;
}

export const MySubmissionsPage: React.FC<MySubmissionsPageProps> = ({
  submissions: propSubmissions,
  onNavigate,
}) => {
  const nav = onNavigate || navigateTo;
  const [searchQuery, setSearchQuery] = useState('');
  const [selectedProgram, setSelectedProgram] = useState('all');
  const [selectedStatus, setSelectedStatus] = useState('all');
  const [activeModalItem, setActiveModalItem] = useState<SubmissionRecord | null>(null);

  const defaultSubmissions: SubmissionRecord[] = [
    {
      id: 'sub_1',
      uid: '#FE-05-92',
      taskTitle: 'Task 5 — Flexbox gallery',
      program: 'Frontend Development',
      programKey: 'frontend',
      submittedAt: 'Oct 26 · v3',
      status: 'approved',
      statusLabel: 'Approved',
      icon: 'code',
      feedbackNotes:
        'Outstanding layout adherence and clean CSS code structure. Meets responsive criteria with standard flexbox properties.',
      evaluation: '100% (Passed)',
      reviewer: 'Prof. Rajesh Karki',
    },
    {
      id: 'sub_2',
      uid: '#MR-03-41',
      taskTitle: 'Task 3 — Competitor map',
      program: 'Market Research',
      programKey: 'market',
      submittedAt: 'Oct 24 · v2',
      status: 'review',
      statusLabel: 'In review',
      icon: 'bar_chart',
      feedbackNotes:
        'Submission received and dispatched to evaluation panel. Estimated completion within 24 business hours.',
      evaluation: 'Pending Review',
      reviewer: 'Dr. Aarav Sharma',
    },
    {
      id: 'sub_3',
      uid: '#WD-04-18',
      taskTitle: 'Task 4 — SEO audit report',
      program: 'Digital Marketing',
      programKey: 'marketing',
      submittedAt: 'Oct 22 · v2',
      status: 'revision',
      statusLabel: 'Revision requested',
      icon: 'search',
      feedbackNotes:
        'Re-inspect meta tag density calculations and expand competitor keyword overlap section. Review rubric guidelines.',
      evaluation: 'Needs Revision (2/4 Criteria)',
      reviewer: 'Er. Sandhya Adhikari',
    },
    {
      id: 'sub_4',
      uid: '#DS-02-09',
      taskTitle: 'Task 2 — Exploratory pandas',
      program: 'Data Science',
      programKey: 'data',
      submittedAt: 'Oct 20 · v1',
      status: 'approved',
      statusLabel: 'Approved',
      icon: 'data_object',
      feedbackNotes:
        'Data cleaning routines are vectorized cleanly without imperative loops. Summary charts have clear axis labels.',
      evaluation: '98% (Passed)',
      reviewer: 'Prof. Rajesh Karki',
    },
    {
      id: 'sub_5',
      uid: '#AC-01-55',
      taskTitle: 'Task 1 — Ledger double entry',
      program: 'Accounting Basics',
      programKey: 'accounting',
      submittedAt: 'Oct 18 · v1',
      status: 'draft',
      statusLabel: 'Draft',
      icon: 'account_balance_wallet',
      feedbackNotes:
        'Unsubmitted local draft saved. Double-entry trial sheet is incomplete for Section 3 reconciliation.',
      evaluation: 'Unsubmitted',
      reviewer: 'Local Work-in-Progress',
    },
  ];

  const isInertia = typeof document !== 'undefined' && !!document.getElementById('app')?.hasAttribute('data-page');
  const submissions = propSubmissions !== undefined ? propSubmissions : (isInertia ? [] : defaultSubmissions);

  const filteredSubmissions = useMemo(() => {
    return submissions.filter((sub) => {
      const matchesSearch =
        searchQuery.trim() === '' ||
        sub.taskTitle.toLowerCase().includes(searchQuery.toLowerCase()) ||
        sub.program.toLowerCase().includes(searchQuery.toLowerCase()) ||
        sub.uid.toLowerCase().includes(searchQuery.toLowerCase());

      const matchesProgram =
        selectedProgram === 'all' || sub.programKey === selectedProgram;

      const matchesStatus =
        selectedStatus === 'all' || sub.status === selectedStatus;

      return matchesSearch && matchesProgram && matchesStatus;
    });
  }, [submissions, searchQuery, selectedProgram, selectedStatus]);

  const approvedCount = submissions.filter((s) => s.status === 'approved').length;
  const reviewCount = submissions.filter((s) => s.status === 'review').length;
  const revisionCount = submissions.filter((s) => s.status === 'revision').length;

  const getStatusBadge = (status: SubmissionRecord['status'], label: string) => {
    switch (status) {
      case 'approved':
        return (
          <span className="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-primary-fixed-dim text-on-primary-fixed font-label-sm text-label-sm font-semibold">
            <span className="material-symbols-outlined text-[14px]">check_circle</span>
            {label}
          </span>
        );
      case 'review':
        return (
          <span className="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-sm text-label-sm font-semibold">
            <span className="material-symbols-outlined text-[14px]">schedule</span>
            {label}
          </span>
        );
      case 'revision':
        return (
          <span className="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-tertiary-fixed text-on-tertiary-fixed font-label-sm text-label-sm font-semibold">
            <span className="material-symbols-outlined text-[14px]">error</span>
            {label}
          </span>
        );
      case 'draft':
      default:
        return (
          <span className="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-surface-container-high text-outline font-label-sm text-label-sm font-semibold">
            <span className="material-symbols-outlined text-[14px]">edit_note</span>
            {label}
          </span>
        );
    }
  };

  return (
    <div className="flex flex-col w-full pb-12">
      {/* Top Header */}
      <div className="flex flex-col gap-1 mb-space-lg">
        <h1 className="font-headline-lg text-headline-lg text-on-surface tracking-tight font-bold">
          My submissions
        </h1>
        <p className="font-body-md text-body-md text-on-surface-variant">
          Complete audit trail of all assignment uploads, evaluator remarks, and active revision requests.
        </p>
      </div>

      {/* KPI Overview Strip */}
      <div className="grid grid-cols-2 md:grid-cols-4 gap-space-md mb-space-lg">
        <div className="bg-surface-container-lowest p-space-md rounded-xl border border-outline-variant/30 flex flex-col gap-1 shadow-sm">
          <span className="font-label-sm text-label-sm text-outline uppercase font-semibold">
            Total Submissions
          </span>
          <span className="font-headline-md text-headline-md text-on-surface font-bold">
            {submissions.length}
          </span>
        </div>

        <div className="bg-surface-container-lowest p-space-md rounded-xl border border-outline-variant/30 flex flex-col gap-1 shadow-sm">
          <span className="font-label-sm text-label-sm text-primary uppercase font-semibold">
            Approved & Passed
          </span>
          <span className="font-headline-md text-headline-md text-primary font-bold">
            {approvedCount}
          </span>
        </div>

        <div className="bg-surface-container-lowest p-space-md rounded-xl border border-outline-variant/30 flex flex-col gap-1 shadow-sm">
          <span className="font-label-sm text-label-sm text-secondary uppercase font-semibold">
            Under Evaluation
          </span>
          <span className="font-headline-md text-headline-md text-secondary font-bold">
            {reviewCount}
          </span>
        </div>

        <div className="bg-surface-container-lowest p-space-md rounded-xl border border-outline-variant/30 flex flex-col gap-1 shadow-sm">
          <span className="font-label-sm text-label-sm text-tertiary uppercase font-semibold">
            Action Required
          </span>
          <span className="font-headline-md text-headline-md text-tertiary font-bold">
            {revisionCount}
          </span>
        </div>
      </div>

      {/* Filter and Search Bar Section */}
      <div className="bg-surface-container-lowest p-space-md rounded-xl border border-outline-variant/30 flex flex-col md:flex-row items-center justify-between gap-space-md mb-space-md shadow-sm">
        {/* Search input */}
        <div className="relative w-full md:w-80">
          <span className="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline text-[20px]">
            search
          </span>
          <input
            type="text"
            value={searchQuery}
            onChange={(e) => setSearchQuery(e.target.value)}
            placeholder="Search tasks, ID or keywords..."
            className="w-full pl-10 pr-4 py-2 bg-surface-container-low border border-outline-variant/40 rounded-lg text-body-md text-on-surface placeholder:text-outline focus:outline-none focus:ring-2 focus:ring-primary/40 focus:border-primary transition-all font-body-md"
          />
        </div>

        {/* Filter dropdowns */}
        <div className="flex items-center gap-space-sm w-full md:w-auto flex-wrap">
          {/* Program filter */}
          <div className="relative flex-1 md:flex-initial">
            <select
              value={selectedProgram}
              onChange={(e) => setSelectedProgram(e.target.value)}
              className="w-full md:w-auto appearance-none bg-surface-container-low border border-outline-variant/40 rounded-lg pl-3 pr-8 py-2 font-label-md text-label-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/40 cursor-pointer"
            >
              <option value="all">All Programs</option>
              <option value="frontend">Frontend Development</option>
              <option value="market">Market Research</option>
              <option value="marketing">Digital Marketing</option>
              <option value="data">Data Science</option>
              <option value="accounting">Accounting Basics</option>
            </select>
            <span className="material-symbols-outlined absolute right-2.5 top-1/2 -translate-y-1/2 text-outline text-[16px] pointer-events-none">
              expand_more
            </span>
          </div>

          {/* Status filter */}
          <div className="relative flex-1 md:flex-initial">
            <select
              value={selectedStatus}
              onChange={(e) => setSelectedStatus(e.target.value)}
              className="w-full md:w-auto appearance-none bg-surface-container-low border border-outline-variant/40 rounded-lg pl-3 pr-8 py-2 font-label-md text-label-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/40 cursor-pointer"
            >
              <option value="all">All Statuses</option>
              <option value="approved">Approved</option>
              <option value="review">In Review</option>
              <option value="revision">Revision Requested</option>
              <option value="draft">Drafts</option>
            </select>
            <span className="material-symbols-outlined absolute right-2.5 top-1/2 -translate-y-1/2 text-outline text-[16px] pointer-events-none">
              expand_more
            </span>
          </div>
        </div>
      </div>

      {/* Submissions Table Canvas */}
      <div className="bg-surface-container-lowest rounded-xl border border-outline-variant/30 shadow-sm overflow-hidden">
        <div className="overflow-x-auto">
          <table className="w-full text-left border-collapse">
            <thead>
              <tr className="border-b border-outline-variant/20 bg-surface-container-low/50">
                <th className="py-3 px-space-md font-label-sm text-label-sm text-outline uppercase font-semibold">
                  Identifier
                </th>
                <th className="py-3 px-space-md font-label-sm text-label-sm text-outline uppercase font-semibold">
                  Task Milestone
                </th>
                <th className="py-3 px-space-md font-label-sm text-label-sm text-outline uppercase font-semibold">
                  Internship
                </th>
                <th className="py-3 px-space-md font-label-sm text-label-sm text-outline uppercase font-semibold">
                  Submitted
                </th>
                <th className="py-3 px-space-md font-label-sm text-label-sm text-outline uppercase font-semibold">
                  Status
                </th>
                <th className="py-3 px-space-md font-label-sm text-label-sm text-outline uppercase font-semibold">
                  Evaluation
                </th>
                <th className="py-3 px-space-md font-label-sm text-label-sm text-outline uppercase font-semibold text-right">
                  Action
                </th>
              </tr>
            </thead>
            <tbody className="divide-y divide-outline-variant/20 text-on-surface font-body-sm text-body-sm">
              {filteredSubmissions.length > 0 ? (
                filteredSubmissions.map((sub) => (
                  <tr
                    key={sub.id}
                    className="hover:bg-surface-container-low/60 transition-colors group"
                  >
                    <td className="py-3.5 px-space-md font-mono text-outline font-medium text-[13px]">
                      {sub.uid}
                    </td>

                    <td className="py-3.5 px-space-md">
                      <div className="flex items-center gap-2.5">
                        <div className="w-7 h-7 rounded-lg bg-surface-container flex items-center justify-center text-outline group-hover:text-primary transition-colors">
                          <span className="material-symbols-outlined text-[16px]">{sub.icon}</span>
                        </div>
                        <span className="font-label-md text-label-md text-on-surface font-semibold">
                          {sub.taskTitle}
                        </span>
                      </div>
                    </td>

                    <td className="py-3.5 px-space-md text-outline font-medium">
                      {sub.program}
                    </td>

                    <td className="py-3.5 px-space-md text-outline">
                      {sub.submittedAt}
                    </td>

                    <td className="py-3.5 px-space-md">
                      {getStatusBadge(sub.status, sub.statusLabel)}
                    </td>

                    <td className="py-3.5 px-space-md font-medium">
                      <span
                        className={
                          sub.status === 'approved'
                            ? 'text-primary'
                            : sub.status === 'revision'
                            ? 'text-tertiary'
                            : 'text-outline'
                        }
                      >
                        {sub.evaluation}
                      </span>
                    </td>

                    <td className="py-3.5 px-space-md text-right">
                      <button
                        type="button"
                        onClick={() => setActiveModalItem(sub)}
                        className="px-3 py-1.5 rounded-lg border border-outline-variant/40 hover:bg-surface-container font-label-sm text-label-sm text-on-surface transition-colors cursor-pointer"
                      >
                        Details
                      </button>
                    </td>
                  </tr>
                ))
              ) : (
                <tr>
                  <td colSpan={7} className="py-12 text-center text-outline">
                    <div className="flex flex-col items-center gap-2">
                      <span className="material-symbols-outlined text-[32px] text-outline">
                        inbox
                      </span>
                      <span className="font-label-md text-label-md">
                        No submissions match the selected filters.
                      </span>
                    </div>
                  </td>
                </tr>
              )}
            </tbody>
          </table>
        </div>
      </div>

      {/* Review Modal Dialog */}
      {activeModalItem && (
        <div className="fixed inset-0 z-50 bg-black/40 backdrop-blur-xs flex items-center justify-center p-4">
          <div className="bg-surface-container-lowest max-w-lg w-full rounded-2xl shadow-xl border border-outline-variant/30 p-space-lg flex flex-col gap-space-md animate-in fade-in zoom-in-95 duration-150">
            <div className="flex items-start justify-between">
              <div>
                <span className="mb-2 block">
                  {getStatusBadge(activeModalItem.status, activeModalItem.statusLabel)}
                </span>
                <h2 className="font-headline-sm text-headline-sm text-on-surface font-bold">
                  {activeModalItem.taskTitle}
                </h2>
                <p className="font-body-sm text-body-sm text-outline mt-0.5">
                  Reviewer: {activeModalItem.reviewer}
                </p>
              </div>
              <button
                type="button"
                onClick={() => setActiveModalItem(null)}
                className="p-1 rounded-lg text-outline hover:text-on-surface hover:bg-surface-container-low transition-colors cursor-pointer"
              >
                <span className="material-symbols-outlined text-[20px]">close</span>
              </button>
            </div>

            <div className="bg-surface-container-low p-space-md rounded-xl flex flex-col gap-1.5">
              <span className="font-label-sm text-label-sm uppercase tracking-wider text-outline font-semibold">
                Mentor Feedback & Notes
              </span>
              <p className="font-body-md text-body-md text-on-surface">
                {activeModalItem.feedbackNotes}
              </p>
            </div>

            <div className="flex items-center justify-between pt-2">
              <div>
                <span className="font-label-sm text-label-sm text-outline block">Evaluation</span>
                <span className="font-label-lg text-label-lg text-on-surface font-bold">
                  {activeModalItem.evaluation}
                </span>
              </div>
              <div className="flex gap-space-sm">
                <button
                  type="button"
                  onClick={() => setActiveModalItem(null)}
                  className="px-4 py-2 rounded-lg bg-surface-container-high text-on-surface font-label-md text-label-md hover:bg-surface-container transition-colors cursor-pointer font-medium"
                >
                  Close
                </button>
                <button
                  type="button"
                  onClick={() => {
                    setActiveModalItem(null);
                    nav('submission_detail_and_feedback');
                  }}
                  className="px-4 py-2 rounded-lg bg-primary-container text-on-primary font-label-md text-label-md hover:bg-primary transition-colors cursor-pointer font-semibold shadow-sm"
                >
                  Detailed Review
                </button>
              </div>
            </div>
          </div>
        </div>
      )}
    </div>
  );
};

export default MySubmissionsPage;
