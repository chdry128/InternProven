import React, { useState } from 'react';
import { Link } from '@inertiajs/react';
import { AdminLayout } from '../../layouts/admin-layout';

interface SubmissionItem {
  id: string;
  studentName: string;
  studentEmail: string;
  studentAvatar: string | null;
  programTitle: string;
  discipline: string;
  taskNumber: number;
  taskTitle: string;
  submissionType: string;
  status: string;
  submittedAt: string;
  reviewedAt?: string;
  reviewerName?: string;
  revisionRequired: boolean;
}

interface ReviewQueueProps {
  submissions?: SubmissionItem[];
  counts?: {
    all: number;
    pending: number;
    revision_requested: number;
    approved: number;
  };
  filters?: {
    status: string;
    search: string;
  };
}

export const ReviewQueuePage: React.FC<ReviewQueueProps> = ({
  submissions = [],
  counts = { all: 3, pending: 1, revision_requested: 1, approved: 1 },
  filters = { status: 'all', search: '' },
}) => {
  const [activeTab, setActiveTab] = useState(filters.status || 'all');
  const [searchQuery, setSearchQuery] = useState(filters.search || '');

  const filtered = submissions.filter((sub) => {
    let matchesTab = true;
    if (activeTab === 'pending') {
      matchesTab = sub.status === 'submitted' || sub.status === 'under_review';
    } else if (activeTab !== 'all') {
      matchesTab = sub.status === activeTab;
    }

    const matchesSearch =
      !searchQuery ||
      sub.studentName.toLowerCase().includes(searchQuery.toLowerCase()) ||
      sub.taskTitle.toLowerCase().includes(searchQuery.toLowerCase()) ||
      sub.programTitle.toLowerCase().includes(searchQuery.toLowerCase());

    return matchesTab && matchesSearch;
  });

  const getStatusBadge = (status: string) => {
    switch (status) {
      case 'approved':
        return (
          <span className="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-primary-fixed/30 text-primary text-[11px] font-bold">
            <span className="material-symbols-outlined text-[13px]">check_circle</span>
            <span>Approved</span>
          </span>
        );
      case 'revision_requested':
        return (
          <span className="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-tertiary-fixed/40 text-tertiary text-[11px] font-bold">
            <span className="material-symbols-outlined text-[13px]">published_with_changes</span>
            <span>Revision Requested</span>
          </span>
        );
      case 'under_review':
        return (
          <span className="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-secondary-container/30 text-on-secondary-container text-[11px] font-bold">
            <span className="material-symbols-outlined text-[13px]">pending</span>
            <span>Under Review</span>
          </span>
        );
      default:
        return (
          <span className="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-surface-container text-on-surface-variant text-[11px] font-bold">
            <span className="material-symbols-outlined text-[13px]">mark_email_unread</span>
            <span>Submitted</span>
          </span>
        );
    }
  };

  const getFormatIcon = (type: string) => {
    switch (type) {
      case 'code':
        return 'terminal';
      case 'github_url':
        return 'code';
      case 'spreadsheet':
        return 'table_chart';
      case 'written_answer':
        return 'edit_note';
      case 'cybersecurity_report':
        return 'security';
      default:
        return 'description';
    }
  };

  return (
    <div className="flex flex-col gap-6">
      {/* Page Header */}
      <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
          <h1 className="font-headline-lg text-headline-lg font-bold text-on-surface tracking-tight">
            Submission Review Queue
          </h1>
          <p className="font-body-md text-body-md text-on-surface-variant">
            Evaluate student deliverables, score rubrics, and deliver actionable mentor feedback.
          </p>
        </div>
      </div>

      {/* Tabs & Search Bar */}
      <div className="flex flex-col md:flex-row md:items-center justify-between gap-4 bg-surface-container-lowest p-4 rounded-xl border border-outline-variant/30 shadow-xs">
        {/* Status Filter Tabs */}
        <div className="flex items-center gap-2 overflow-x-auto pb-1 md:pb-0 scrollbar-none">
          {[
            { id: 'all', label: 'All Submissions', count: counts.all },
            { id: 'pending', label: 'Pending Review', count: counts.pending },
            { id: 'revision_requested', label: 'Needs Revision', count: counts.revision_requested },
            { id: 'approved', label: 'Approved', count: counts.approved },
          ].map((tab) => (
            <button
              key={tab.id}
              type="button"
              onClick={() => setActiveTab(tab.id)}
              className={`flex items-center gap-2 px-3 py-1.5 rounded-lg text-label-sm font-semibold whitespace-nowrap transition-colors cursor-pointer ${
                activeTab === tab.id
                  ? 'bg-primary text-on-primary shadow-xs'
                  : 'bg-surface-container-low text-on-surface-variant hover:text-on-surface hover:bg-surface-container'
              }`}
            >
              <span>{tab.label}</span>
              <span
                className={`px-1.5 py-0.2 rounded-full text-[10px] font-bold ${
                  activeTab === tab.id ? 'bg-on-primary/20 text-on-primary' : 'bg-surface-container text-on-surface-variant'
                }`}
              >
                {tab.count}
              </span>
            </button>
          ))}
        </div>

        {/* Search */}
        <div className="relative min-w-[240px]">
          <span className="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline text-[18px]">
            search
          </span>
          <input
            type="text"
            placeholder="Search by student or task..."
            value={searchQuery}
            onChange={(e) => setSearchQuery(e.target.value)}
            className="w-full pl-9 pr-3 py-2 bg-surface-container-low border border-outline-variant/30 rounded-lg text-body-sm text-on-surface placeholder:text-outline focus:outline-none focus:border-primary transition-colors"
          />
        </div>
      </div>

      {/* Submissions Queue Table */}
      <div className="bg-surface-container-lowest rounded-xl border border-outline-variant/30 shadow-xs overflow-hidden">
        <div className="overflow-x-auto">
          <table className="w-full text-left border-collapse">
            <thead>
              <tr className="border-b border-outline-variant/20 bg-surface-container-low text-on-surface-variant text-[11px] font-bold uppercase tracking-wider">
                <th className="py-3 px-4">Student</th>
                <th className="py-3 px-4">Task & Program</th>
                <th className="py-3 px-4">Deliverable Format</th>
                <th className="py-3 px-4">Submitted</th>
                <th className="py-3 px-4">Evaluation Status</th>
                <th className="py-3 px-4 text-right">Action</th>
              </tr>
            </thead>
            <tbody className="divide-y divide-outline-variant/15 text-body-sm">
              {filtered.length === 0 ? (
                <tr>
                  <td colSpan={6} className="text-center py-10 text-on-surface-variant">
                    No submissions found matching this view.
                  </td>
                </tr>
              ) : (
                filtered.map((sub) => (
                  <tr key={sub.id} className="hover:bg-surface-container-low/50 transition-colors">
                    <td className="py-3.5 px-4">
                      <div className="flex items-center gap-2.5">
                        <div className="w-8 h-8 rounded-full bg-primary-container text-on-primary-container flex items-center justify-center font-bold text-[12px] shrink-0">
                          {sub.studentName.slice(0, 2).toUpperCase()}
                        </div>
                        <div className="flex flex-col">
                          <span className="font-semibold text-on-surface">{sub.studentName}</span>
                          <span className="text-[11px] text-on-surface-variant">{sub.studentEmail}</span>
                        </div>
                      </div>
                    </td>

                    <td className="py-3.5 px-4">
                      <div className="flex flex-col">
                        <span className="font-semibold text-on-surface">
                          Task {sub.taskNumber}: {sub.taskTitle}
                        </span>
                        <span className="text-[11px] text-on-surface-variant">
                          {sub.programTitle} · {sub.discipline}
                        </span>
                      </div>
                    </td>

                    <td className="py-3.5 px-4">
                      <div className="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-surface-container text-on-surface font-label-sm text-label-sm">
                        <span className="material-symbols-outlined text-[16px] text-primary">
                          {getFormatIcon(sub.submissionType)}
                        </span>
                        <span className="capitalize">{sub.submissionType.replace('_', ' ')}</span>
                      </div>
                    </td>

                    <td className="py-3.5 px-4 text-on-surface-variant text-[12px]">
                      {sub.submittedAt}
                    </td>

                    <td className="py-3.5 px-4">
                      {getStatusBadge(sub.status)}
                    </td>

                    <td className="py-3.5 px-4 text-right">
                      <Link
                        href={`/admin/submissions/${sub.id}`}
                        className="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-primary text-on-primary font-label-sm text-label-sm font-semibold hover:bg-primary/90 transition-colors shadow-xs"
                      >
                        <span className="material-symbols-outlined text-[16px]">rate_review</span>
                        <span>Evaluate</span>
                      </Link>
                    </td>
                  </tr>
                ))
              )}
            </tbody>
          </table>
        </div>
      </div>
    </div>
  );
};

(ReviewQueuePage as any).layout = (page: React.ReactNode) => (
  <AdminLayout currentPath="submissions">{page}</AdminLayout>
);

export default ReviewQueuePage;
