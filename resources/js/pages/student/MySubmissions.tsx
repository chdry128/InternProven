import { navigateTo } from '../../lib/navigation';
import React, { useState, useMemo } from 'react';

export interface MySubmissionsPageProps {
  onNavigate?: (path: string, slug?: string) => void;
}

interface SubmissionRecord {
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

export const MySubmissionsPage: React.FC<MySubmissionsPageProps> = ({ onNavigate }) => {
  const nav = onNavigate || navigateTo;
  const [searchQuery, setSearchQuery] = useState('');
  const [selectedProgram, setSelectedProgram] = useState('all');
  const [selectedStatus, setSelectedStatus] = useState('all');
  const [activeModalItem, setActiveModalItem] = useState<SubmissionRecord | null>(null);

  const submissions: SubmissionRecord[] = [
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
      statusLabel: 'Under review',
      icon: 'query_stats',
      feedbackNotes:
        'Your assessment draft is currently in queue with the academic mentor team. Standard turnaround time is 24-48 hours.',
      evaluation: 'Pending Evaluation',
      reviewer: 'Mentor Review Queue',
    },
    {
      id: 'sub_3',
      uid: '#DM-04-18',
      taskTitle: 'Task 4 — SEO audit report',
      program: 'Digital Marketing',
      programKey: 'marketing',
      submittedAt: 'Oct 22 · v2',
      status: 'revision',
      statusLabel: 'Revision requested',
      icon: 'campaign',
      feedbackNotes:
        'Missing canonical tag checklist and the Core Web Vitals assessment section needs metrics for mobile layout shift (CLS). Please re-submit v3 before Friday.',
      evaluation: 'Needs Revision',
      reviewer: 'Sarita Thapa (Supervisor)',
    },
    {
      id: 'sub_4',
      uid: '#AC-02-05',
      taskTitle: 'Task 2 — Ledger setup',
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
  }, [searchQuery, selectedProgram, selectedStatus]);

  const approvedCount = submissions.filter((s) => s.status === 'approved').length;
  const reviewCount = submissions.filter((s) => s.status === 'review').length;
  const revisionCount = submissions.filter((s) => s.status === 'revision').length;
  const draftCount = submissions.filter((s) => s.status === 'draft').length;

  const getStatusBadge = (status: string, label: string) => {
    switch (status) {
      case 'approved':
        return (
          <span className="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-primary-fixed text-primary font-label-sm text-label-sm font-semibold">
            <span className="w-1.5 h-1.5 rounded-full bg-primary" />
            {label}
          </span>
        );
      case 'review':
        return (
          <span className="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-secondary-fixed text-secondary font-label-sm text-label-sm font-semibold">
            <span className="w-1.5 h-1.5 rounded-full bg-secondary" />
            {label}
          </span>
        );
      case 'revision':
        return (
          <span className="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-tertiary-fixed text-tertiary font-label-sm text-label-sm font-semibold">
            <span className="w-1.5 h-1.5 rounded-full bg-tertiary" />
            {label}
          </span>
        );
      default:
        return (
          <span className="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-surface-container-high text-on-surface-variant font-label-sm text-label-sm font-semibold">
            <span className="w-1.5 h-1.5 rounded-full bg-outline" />
            {label}
          </span>
        );
    }
  };

  return (
    <div className="flex flex-col w-full gap-space-lg pb-12">
      {/* Header Title & Filters */}
      <div className="flex flex-col md:flex-row md:items-end justify-between gap-space-md">
        <div>
          <h1 className="font-headline-lg text-headline-lg text-on-surface tracking-tight font-bold">
            My submissions
          </h1>
          <p className="font-body-md text-body-md text-on-surface-variant mt-1">
            History, status and reviewer feedback for every task.
          </p>
        </div>

        {/* Filter & Search Controls */}
        <div className="flex flex-wrap items-center gap-space-sm">
          {/* Search Input */}
          <div className="relative w-72 md:w-80">
            <span className="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline text-[18px]">
              search
            </span>
            <input
              type="text"
              id="submissionSearch"
              value={searchQuery}
              onChange={(e) => setSearchQuery(e.target.value)}
              placeholder="Search task or program..."
              className="w-full h-10 pl-9 pr-3 rounded-lg bg-surface-container-lowest text-on-surface placeholder:text-outline font-body-sm text-body-sm shadow-sm outline-none border border-outline-variant/30 focus:bg-surface-container-low transition-all"
            />
          </div>

          {/* Program Dropdown */}
          <div className="relative">
            <select
              id="programFilter"
              value={selectedProgram}
              onChange={(e) => setSelectedProgram(e.target.value)}
              className="appearance-none h-10 pl-3.5 pr-8 rounded-lg bg-surface-container-lowest text-on-surface font-label-md text-label-md shadow-sm outline-none cursor-pointer border border-outline-variant/30 focus:bg-surface-container-low transition-all"
            >
              <option value="all">All programs</option>
              <option value="frontend">Frontend Development</option>
              <option value="market">Market Research</option>
              <option value="marketing">Digital Marketing</option>
              <option value="accounting">Accounting Basics</option>
            </select>
            <span className="material-symbols-outlined pointer-events-none absolute right-2.5 top-1/2 -translate-y-1/2 text-outline text-[18px]">
              expand_more
            </span>
          </div>

          {/* Status Dropdown */}
          <div className="relative">
            <select
              id="statusFilter"
              value={selectedStatus}
              onChange={(e) => setSelectedStatus(e.target.value)}
              className="appearance-none h-10 pl-3.5 pr-8 rounded-lg bg-surface-container-lowest text-on-surface font-label-md text-label-md shadow-sm outline-none cursor-pointer border border-outline-variant/30 focus:bg-surface-container-low transition-all"
            >
              <option value="all">All statuses</option>
              <option value="approved">Approved</option>
              <option value="review">Under review</option>
              <option value="revision">Revision requested</option>
              <option value="draft">Draft</option>
            </select>
            <span className="material-symbols-outlined pointer-events-none absolute right-2.5 top-1/2 -translate-y-1/2 text-outline text-[18px]">
              expand_more
            </span>
          </div>
        </div>
      </div>

      {/* Key Metric Overview Chips */}
      <div className="grid grid-cols-2 md:grid-cols-4 gap-space-md">
        <div className="bg-surface-container-lowest rounded-xl p-space-md shadow-sm border border-outline-variant/30 flex items-center gap-space-md">
          <div className="w-10 h-10 rounded-lg bg-primary-fixed flex items-center justify-center text-primary">
            <span className="material-symbols-outlined text-[20px]">task_alt</span>
          </div>
          <div>
            <p className="font-label-sm text-label-sm uppercase tracking-wider text-outline font-semibold">
              Approved
            </p>
            <p className="font-headline-sm text-headline-sm text-on-surface font-bold">
              {approvedCount}
            </p>
          </div>
        </div>

        <div className="bg-surface-container-lowest rounded-xl p-space-md shadow-sm border border-outline-variant/30 flex items-center gap-space-md">
          <div className="w-10 h-10 rounded-lg bg-secondary-fixed flex items-center justify-center text-secondary">
            <span className="material-symbols-outlined text-[20px]">hourglass_top</span>
          </div>
          <div>
            <p className="font-label-sm text-label-sm uppercase tracking-wider text-outline font-semibold">
              Under Review
            </p>
            <p className="font-headline-sm text-headline-sm text-on-surface font-bold">{reviewCount}</p>
          </div>
        </div>

        <div className="bg-surface-container-lowest rounded-xl p-space-md shadow-sm border border-outline-variant/30 flex items-center gap-space-md">
          <div className="w-10 h-10 rounded-lg bg-tertiary-fixed flex items-center justify-center text-tertiary">
            <span className="material-symbols-outlined text-[20px]">rate_review</span>
          </div>
          <div>
            <p className="font-label-sm text-label-sm uppercase tracking-wider text-outline font-semibold">
              Revisions
            </p>
            <p className="font-headline-sm text-headline-sm text-on-surface font-bold">
              {revisionCount}
            </p>
          </div>
        </div>

        <div className="bg-surface-container-lowest rounded-xl p-space-md shadow-sm border border-outline-variant/30 flex items-center gap-space-md">
          <div className="w-10 h-10 rounded-lg bg-surface-container-high flex items-center justify-center text-on-surface-variant">
            <span className="material-symbols-outlined text-[20px]">edit_note</span>
          </div>
          <div>
            <p className="font-label-sm text-label-sm uppercase tracking-wider text-outline font-semibold">
              Drafts
            </p>
            <p className="font-headline-sm text-headline-sm text-on-surface font-bold">{draftCount}</p>
          </div>
        </div>
      </div>

      {/* Main Submissions Table Card */}
      <div className="bg-surface-container-lowest rounded-2xl shadow-sm border border-outline-variant/30 overflow-hidden flex flex-col">
        <div className="overflow-x-auto">
          <table className="w-full text-left" id="submissionsTable">
            <thead>
              <tr className="bg-surface-container-low text-on-surface-variant font-label-sm text-label-sm uppercase tracking-wider">
                <th className="py-3.5 px-6 font-semibold">Task</th>
                <th className="py-3.5 px-6 font-semibold">Program</th>
                <th className="py-3.5 px-6 font-semibold">Submitted</th>
                <th className="py-3.5 px-6 font-semibold">Status</th>
                <th className="py-3.5 px-6 font-semibold text-right">Action</th>
              </tr>
            </thead>
            <tbody className="font-body-md text-body-md text-on-surface divide-y divide-outline-variant/20">
              {filteredSubmissions.length > 0 ? (
                filteredSubmissions.map((sub) => (
                  <tr
                    key={sub.id}
                    className="transition-colors hover:bg-surface-container-low"
                  >
                    <td className="py-4 px-6">
                      <div className="flex items-center gap-space-sm">
                        <div
                          className={`w-8 h-8 rounded-lg flex items-center justify-center shrink-0 ${
                            sub.status === 'approved'
                              ? 'bg-primary-fixed text-primary'
                              : sub.status === 'review'
                              ? 'bg-secondary-fixed text-secondary'
                              : sub.status === 'revision'
                              ? 'bg-tertiary-fixed text-tertiary'
                              : 'bg-surface-container-high text-on-surface-variant'
                          }`}
                        >
                          <span className="material-symbols-outlined text-[18px]">
                            {sub.icon}
                          </span>
                        </div>
                        <div className="min-w-0">
                          <span className="font-label-lg text-label-lg text-on-surface font-semibold block truncate">
                            {sub.taskTitle}
                          </span>
                          <span className="font-body-sm text-body-sm text-outline">
                            UID: {sub.uid}
                          </span>
                        </div>
                      </div>
                    </td>
                    <td className="py-4 px-6 text-on-surface-variant font-medium">
                      {sub.program}
                    </td>
                    <td className="py-4 px-6 text-outline whitespace-nowrap">{sub.submittedAt}</td>
                    <td className="py-4 px-6 whitespace-nowrap">
                      {getStatusBadge(sub.status, sub.statusLabel)}
                    </td>
                    <td className="py-4 px-6 text-right whitespace-nowrap">
                      {sub.status === 'draft' ? (
                        <button
                          type="button"
                          onClick={() => nav('task_workspace')}
                          className="font-label-lg text-label-lg text-on-surface font-semibold hover:text-primary transition-colors cursor-pointer"
                        >
                          Continue
                        </button>
                      ) : sub.status === 'revision' ? (
                        <button
                          type="button"
                          onClick={() => nav('submission_detail_and_feedback')}
                          className="font-label-lg text-label-lg text-tertiary hover:text-tertiary-container font-semibold transition-colors cursor-pointer"
                        >
                          View feedback
                        </button>
                      ) : (
                        <button
                          type="button"
                          onClick={() => setActiveModalItem(sub)}
                          className={`font-label-lg text-label-lg font-semibold transition-colors cursor-pointer ${
                            sub.status === 'approved'
                              ? 'text-primary hover:text-primary-container'
                              : 'text-secondary hover:text-on-secondary-container'
                          }`}
                        >
                          View
                        </button>
                      )}
                    </td>
                  </tr>
                ))
              ) : (
                <tr>
                  <td colSpan={5} className="py-8 text-center text-secondary">
                    No submissions found matching your filters.
                  </td>
                </tr>
              )}
            </tbody>
          </table>
        </div>

        {/* Table Footer */}
        <div className="py-3 px-6 bg-surface-container-lowest border-t border-outline-variant/20 flex items-center justify-between font-body-sm text-body-sm text-outline">
          <span>
            Showing <strong className="text-on-surface font-semibold">{filteredSubmissions.length}</strong> of{' '}
            {submissions.length} total submissions
          </span>
          <div className="flex items-center gap-space-xs">
            <button
              disabled
              className="p-1 rounded text-outline opacity-40 cursor-not-allowed"
            >
              <span className="material-symbols-outlined text-[18px]">chevron_left</span>
            </button>
            <span className="px-2 font-label-sm text-label-sm text-on-surface font-bold">1</span>
            <button
              disabled
              className="p-1 rounded text-outline opacity-40 cursor-not-allowed"
            >
              <span className="material-symbols-outlined text-[18px]">chevron_right</span>
            </button>
          </div>
        </div>
      </div>

      {/* Reviewer Feedback Modal */}
      {activeModalItem && (
        <div className="fixed inset-0 z-50 bg-inverse-surface/40 backdrop-blur-xs flex items-center justify-center p-space-md transition-opacity duration-200">
          <div className="bg-surface-container-lowest rounded-2xl shadow-xl w-full max-w-lg p-space-lg flex flex-col gap-space-md border border-outline-variant/30">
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


