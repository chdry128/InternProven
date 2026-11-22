import { navigateTo } from '../../lib/navigation';
import React, { useState, useMemo } from 'react';
import { router } from '@inertiajs/react';
import { MarkdownContent } from '../../components/ui/MarkdownContent';

export interface EnrolledProgramSummary {
  id: string;
  slug: string;
  title: string;
  discipline: string;
  firstTaskId?: string;
  totalTasks: number;
  totalSubmissions: number;
  approvedCount: number;
  awaitingReviewCount: number;
  revisionRequestedCount: number;
}

export interface SubmissionRecord {
  id: string;
  uid: string;
  taskId: string;
  taskNumber: number;
  taskTitle: string;
  programId: string;
  programSlug: string;
  program: string;
  programKey: string;
  submittedAt: string;
  status: 'approved' | 'review' | 'revision' | 'draft';
  statusRaw?: string;
  statusLabel: string;
  submissionType?: string;
  icon: string;
  deliverableName?: string | null;
  downloadUrl?: string | null;
  githubUrl?: string | null;
  feedbackNotes?: string | null;
  revisionInstructions?: string | null;
  evaluation: string;
  reviewer: string;
}

export interface MySubmissionsPageProps {
  enrolledPrograms?: EnrolledProgramSummary[];
  submissions?: SubmissionRecord[];
  initialProgramSlug?: string;
  onNavigate?: (path: string, slug?: string) => void;
}

export const MySubmissionsPage: React.FC<MySubmissionsPageProps> = ({
  enrolledPrograms: propEnrolledPrograms,
  submissions: propSubmissions,
  initialProgramSlug,
  onNavigate,
}) => {
  const nav = onNavigate || navigateTo;
  const isInertia = typeof document !== 'undefined' && !!document.getElementById('app')?.hasAttribute('data-page');

  const enrolledPrograms = propEnrolledPrograms || [];
  const submissions = propSubmissions || [];

  const [selectedProgramSlug, setSelectedProgramSlug] = useState<string | null>(initialProgramSlug || null);
  const [searchQuery, setSearchQuery] = useState('');
  const [selectedStatus, setSelectedStatus] = useState('all');
  const [activeModalItem, setActiveModalItem] = useState<SubmissionRecord | null>(null);

  const selectedProgram = useMemo(() => {
    return enrolledPrograms.find((p) => p.slug === selectedProgramSlug) || null;
  }, [enrolledPrograms, selectedProgramSlug]);

  const programSubmissions = useMemo(() => {
    if (!selectedProgramSlug) return submissions;
    return submissions.filter((s) => s.programSlug === selectedProgramSlug || s.programKey === selectedProgramSlug);
  }, [submissions, selectedProgramSlug]);

  const filteredSubmissions = useMemo(() => {
    return programSubmissions.filter((sub) => {
      const matchesSearch =
        searchQuery.trim() === '' ||
        sub.taskTitle.toLowerCase().includes(searchQuery.toLowerCase()) ||
        sub.program.toLowerCase().includes(searchQuery.toLowerCase()) ||
        sub.uid.toLowerCase().includes(searchQuery.toLowerCase()) ||
        (sub.deliverableName && sub.deliverableName.toLowerCase().includes(searchQuery.toLowerCase()));

      const matchesStatus = selectedStatus === 'all' || sub.status === selectedStatus;

      return matchesSearch && matchesStatus;
    });
  }, [programSubmissions, searchQuery, selectedStatus]);

  const totalSubsCount = submissions.length;
  const totalApprovedCount = submissions.filter((s) => s.status === 'approved').length;
  const totalReviewCount = submissions.filter((s) => s.status === 'review').length;
  const totalRevisionCount = submissions.filter((s) => s.status === 'revision').length;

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

  const handleOpenWorkspace = (taskId: string) => {
    if (isInertia) {
      router.visit(`/tasks/${taskId}`);
    } else {
      nav('task_workspace', taskId);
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
          Complete audit trail of all assignment deliverables, evaluator remarks, and active revision requests.
        </p>
      </div>

      {/* KPI Overview Strip */}
      <div className="grid grid-cols-2 md:grid-cols-4 gap-space-md mb-space-lg">
        <div className="bg-surface-container-lowest p-space-md rounded-xl border border-outline-variant/30 flex flex-col gap-1 shadow-sm">
          <span className="font-label-sm text-label-sm text-outline uppercase font-semibold">
            Total Submissions
          </span>
          <span className="font-headline-md text-headline-md text-on-surface font-bold">
            {totalSubsCount}
          </span>
        </div>

        <div className="bg-surface-container-lowest p-space-md rounded-xl border border-outline-variant/30 flex flex-col gap-1 shadow-sm">
          <span className="font-label-sm text-label-sm text-primary uppercase font-semibold">
            Approved & Passed
          </span>
          <span className="font-headline-md text-headline-md text-primary font-bold">
            {totalApprovedCount}
          </span>
        </div>

        <div className="bg-surface-container-lowest p-space-md rounded-xl border border-outline-variant/30 flex flex-col gap-1 shadow-sm">
          <span className="font-label-sm text-label-sm text-secondary uppercase font-semibold">
            Under Evaluation
          </span>
          <span className="font-headline-md text-headline-md text-secondary font-bold">
            {totalReviewCount}
          </span>
        </div>

        <div className="bg-surface-container-lowest p-space-md rounded-xl border border-outline-variant/30 flex flex-col gap-1 shadow-sm">
          <span className="font-label-sm text-label-sm text-tertiary uppercase font-semibold">
            Action Required
          </span>
          <span className="font-headline-md text-headline-md text-tertiary font-bold">
            {totalRevisionCount}
          </span>
        </div>
      </div>

      {/* STEP A: Enrolled Internships Overview Cards (When no program is selected) */}
      {!selectedProgramSlug ? (
        <div className="flex flex-col gap-space-md mb-space-lg">
          <div className="flex items-center justify-between">
            <h2 className="font-headline-sm text-headline-sm text-on-surface font-bold">
              Submissions by Internship Program
            </h2>
            <span className="font-label-sm text-label-sm text-secondary">
              Select an internship to view its submissions and review status
            </span>
          </div>

          {enrolledPrograms.length > 0 ? (
            <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-space-md">
              {enrolledPrograms.map((prog) => (
                <div
                  key={prog.id}
                  className="bg-surface-container-lowest p-space-lg rounded-xl border border-outline-variant/30 shadow-sm flex flex-col justify-between hover:border-primary/40 transition-all group"
                >
                  <div className="flex flex-col gap-2">
                    <div className="flex items-center justify-between">
                      <span className="px-2.5 py-0.5 rounded-full bg-surface-container text-xs font-semibold text-secondary">
                        {prog.discipline}
                      </span>
                      {prog.revisionRequestedCount > 0 && (
                        <span className="px-2.5 py-0.5 rounded-full bg-tertiary-fixed text-on-tertiary-fixed text-xs font-bold animate-pulse">
                          Revision needed
                        </span>
                      )}
                    </div>
                    <h3 className="font-headline-sm text-headline-sm text-on-surface font-semibold group-hover:text-primary transition-colors">
                      {prog.title}
                    </h3>
                    <p className="font-body-sm text-body-sm text-secondary">
                      {prog.totalSubmissions} of {prog.totalTasks} milestones submitted
                    </p>
                  </div>

                  <div className="pt-4 border-t border-outline-variant/20 mt-4 flex flex-col gap-3">
                    <div className="flex items-center justify-between text-label-sm text-label-sm">
                      <span className="text-primary font-semibold">
                        {prog.approvedCount} Approved
                      </span>
                      <span className="text-secondary font-medium">
                        {prog.awaitingReviewCount} In Review
                      </span>
                      <span className={prog.revisionRequestedCount > 0 ? 'text-tertiary font-bold' : 'text-outline'}>
                        {prog.revisionRequestedCount} Revisions
                      </span>
                    </div>

                    <button
                      type="button"
                      onClick={() => setSelectedProgramSlug(prog.slug)}
                      className="w-full py-2.5 px-4 rounded-lg bg-surface-container hover:bg-primary hover:text-on-primary text-on-surface font-label-md text-label-md font-semibold transition-all flex items-center justify-center gap-2 cursor-pointer"
                    >
                      <span>View Submissions</span>
                      <span className="material-symbols-outlined text-[18px]">arrow_forward</span>
                    </button>
                  </div>
                </div>
              ))}
            </div>
          ) : (
            <div className="p-12 text-center bg-surface-container-lowest rounded-2xl border border-outline-variant/30 flex flex-col items-center justify-center gap-3">
              <div className="w-14 h-14 rounded-full bg-surface-container flex items-center justify-center text-outline">
                <span className="material-symbols-outlined text-[32px]">school</span>
              </div>
              <h3 className="font-headline-sm text-headline-sm text-on-surface font-bold">
                You are not enrolled in any internships
              </h3>
              <p className="font-body-md text-body-md text-on-surface-variant max-w-sm">
                Enroll in an internship from our multi-disciplinary catalog to start completing milestones and submitting work.
              </p>
              <button
                type="button"
                onClick={() => nav('explore_internships')}
                className="mt-2 px-5 py-2.5 rounded-xl bg-primary text-on-primary font-label-md text-label-md font-semibold hover:bg-primary/90 transition-all cursor-pointer"
              >
                Explore Programs
              </button>
            </div>
          )}
        </div>
      ) : (
        /* STEP B: Selected Internship Submissions Drilldown */
        <div className="flex flex-col gap-space-md">
          {/* Back button and program banner */}
          <div className="bg-surface-container-lowest p-space-md rounded-xl border border-outline-variant/30 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div className="flex items-center gap-3">
              <button
                type="button"
                onClick={() => setSelectedProgramSlug(null)}
                className="p-2 rounded-lg bg-surface-container hover:bg-surface-container-high text-on-surface transition-colors cursor-pointer"
                title="Back to all enrolled internships"
              >
                <span className="material-symbols-outlined text-[20px]">arrow_back</span>
              </button>
              <div>
                <div className="flex items-center gap-2">
                  <span className="text-xs font-semibold uppercase tracking-wider text-primary">
                    {selectedProgram?.discipline || 'Internship'}
                  </span>
                  <span className="text-secondary/40">·</span>
                  <span className="text-xs text-secondary">
                    {programSubmissions.length} submissions recorded
                  </span>
                </div>
                <h2 className="font-headline-md text-headline-md text-on-surface font-bold">
                  {selectedProgram?.title || selectedProgramSlug}
                </h2>
              </div>
            </div>

            {/* Quick program switcher dropdown if multi-enrolled */}
            {enrolledPrograms.length > 1 && (
              <div className="flex items-center gap-2">
                <span className="text-label-sm text-secondary font-medium">Program:</span>
                <select
                  value={selectedProgramSlug}
                  onChange={(e) => setSelectedProgramSlug(e.target.value)}
                  className="bg-surface-container-low border border-outline-variant/40 rounded-lg px-3 py-1.5 text-label-sm font-semibold text-on-surface focus:outline-none cursor-pointer"
                >
                  {enrolledPrograms.map((p) => (
                    <option key={p.id} value={p.slug}>
                      {p.title}
                    </option>
                  ))}
                </select>
              </div>
            )}
          </div>

          {/* Filter and Search Bar Section */}
          <div className="bg-surface-container-lowest p-space-md rounded-xl border border-outline-variant/30 flex flex-col md:flex-row items-center justify-between gap-space-md shadow-sm">
            {/* Search input */}
            <div className="relative w-full md:w-80">
              <span className="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline text-[20px]">
                search
              </span>
              <input
                type="text"
                value={searchQuery}
                onChange={(e) => setSearchQuery(e.target.value)}
                placeholder="Search tasks, deliverables, ID..."
                className="w-full pl-10 pr-4 py-2 bg-surface-container-low border border-outline-variant/40 rounded-lg text-body-md text-on-surface placeholder:text-outline focus:outline-none focus:ring-2 focus:ring-primary/40 focus:border-primary transition-all font-body-md"
              />
            </div>

            {/* Filter tabs */}
            <div className="flex items-center gap-1.5 w-full md:w-auto overflow-x-auto pb-1 md:pb-0">
              {[
                { id: 'all', label: `All (${programSubmissions.length})` },
                { id: 'approved', label: `Approved (${programSubmissions.filter((s) => s.status === 'approved').length})` },
                { id: 'review', label: `In Review (${programSubmissions.filter((s) => s.status === 'review').length})` },
                { id: 'revision', label: `Revisions (${programSubmissions.filter((s) => s.status === 'revision').length})` },
              ].map((tab) => (
                <button
                  key={tab.id}
                  type="button"
                  onClick={() => setSelectedStatus(tab.id)}
                  className={`px-3 py-1.5 rounded-lg text-label-sm font-semibold transition-colors cursor-pointer shrink-0 ${
                    selectedStatus === tab.id
                      ? 'bg-primary text-on-primary'
                      : 'bg-surface-container-low text-on-surface hover:bg-surface-container'
                  }`}
                >
                  {tab.label}
                </button>
              ))}
            </div>
          </div>

          {/* Submissions Table Canvas */}
          <div className="bg-surface-container-lowest rounded-xl border border-outline-variant/30 shadow-sm overflow-hidden">
            <div className="responsive-table-container">
              <table className="min-w-[700px] w-full text-left border-collapse">
                <thead>
                  <tr className="border-b border-outline-variant/20 bg-surface-container-low/50">
                    <th className="py-3 px-space-md font-label-sm text-label-sm text-outline uppercase font-semibold">
                      Identifier
                    </th>
                    <th className="py-3 px-space-md font-label-sm text-label-sm text-outline uppercase font-semibold">
                      Task Milestone
                    </th>
                    <th className="py-3 px-space-md font-label-sm text-label-sm text-outline uppercase font-semibold">
                      Deliverable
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
                      Actions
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

                        {/* Real Deliverable Details */}
                        <td className="py-3.5 px-space-md">
                          {sub.downloadUrl ? (
                            <a
                              href={sub.downloadUrl}
                              target="_blank"
                              rel="noopener noreferrer"
                              className="inline-flex items-center gap-1.5 text-primary hover:underline font-medium"
                            >
                              <span className="material-symbols-outlined text-[16px]">download</span>
                              <span className="truncate max-w-[150px]">{sub.deliverableName || 'Download File'}</span>
                            </a>
                          ) : sub.githubUrl ? (
                            <a
                              href={sub.githubUrl}
                              target="_blank"
                              rel="noopener noreferrer"
                              className="inline-flex items-center gap-1.5 text-secondary hover:text-primary font-medium"
                            >
                              <span className="material-symbols-outlined text-[16px]">open_in_new</span>
                              <span className="truncate max-w-[150px]">{sub.deliverableName || 'GitHub Repo'}</span>
                            </a>
                          ) : (
                            <span className="text-secondary truncate max-w-[150px]">
                              {sub.deliverableName || 'Text / Config'}
                            </span>
                          )}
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
                                ? 'text-tertiary font-bold'
                                : 'text-outline'
                            }
                          >
                            {sub.evaluation}
                          </span>
                        </td>

                        <td className="py-3.5 px-space-md text-right">
                          <div className="inline-flex items-center gap-1.5 justify-end">
                            {sub.status === 'revision' ? (
                              <button
                                type="button"
                                onClick={() => handleOpenWorkspace(sub.taskId)}
                                className="px-3 py-1.5 rounded-lg bg-tertiary text-on-tertiary font-label-sm text-label-sm font-semibold hover:bg-tertiary/90 transition-colors shadow-xs cursor-pointer flex items-center gap-1"
                              >
                                <span className="material-symbols-outlined text-[15px]">edit</span>
                                <span>Revise</span>
                              </button>
                            ) : (
                              <button
                                type="button"
                                onClick={() => handleOpenWorkspace(sub.taskId)}
                                className="px-3 py-1.5 rounded-lg border border-outline-variant/40 hover:bg-surface-container font-label-sm text-label-sm text-on-surface transition-colors cursor-pointer"
                              >
                                Workspace
                              </button>
                            )}

                            <button
                              type="button"
                              onClick={() => setActiveModalItem(sub)}
                              className="px-2.5 py-1.5 rounded-lg hover:bg-surface-container text-outline hover:text-on-surface transition-colors cursor-pointer"
                              title="View details & feedback"
                            >
                              <span className="material-symbols-outlined text-[18px]">info</span>
                            </button>
                          </div>
                        </td>
                      </tr>
                    ))
                  ) : (
                    <tr>
                      <td colSpan={7} className="py-12 text-center text-outline">
                        <div className="flex flex-col items-center gap-3">
                          <span className="material-symbols-outlined text-[36px] text-outline">
                            inbox
                          </span>
                          <span className="font-label-lg text-label-lg font-medium text-on-surface">
                            {programSubmissions.length === 0
                              ? `No deliverables submitted yet for ${selectedProgram?.title || 'this program'}.`
                              : 'No submissions match the selected filters.'}
                          </span>
                          {programSubmissions.length === 0 && selectedProgram?.firstTaskId && (
                            <button
                              type="button"
                              onClick={() => handleOpenWorkspace(selectedProgram.firstTaskId!)}
                              className="mt-1 px-4 py-2 rounded-lg bg-primary text-on-primary font-label-md text-label-md font-semibold hover:bg-primary/90 transition-all cursor-pointer"
                            >
                              Open First Milestone
                            </button>
                          )}
                        </div>
                      </td>
                    </tr>
                  )}
                </tbody>
              </table>
            </div>
          </div>
        </div>
      )}

      {/* Review Modal Dialog */}
      {activeModalItem && (
        <div className="fixed inset-0 z-50 bg-black/40 backdrop-blur-xs flex items-center justify-center p-4">
          <div
            role="dialog"
            aria-modal="true"
            aria-label="Submission Review Details"
            className="bg-surface-container-lowest max-w-lg w-full rounded-2xl shadow-xl border border-outline-variant/30 p-space-lg flex flex-col gap-space-md animate-in fade-in zoom-in-95 duration-150 modal-responsive-card max-h-[90vh] overflow-y-auto"
          >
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

            {activeModalItem.revisionInstructions && (
              <div className="bg-tertiary-fixed/20 border border-tertiary/30 p-space-md rounded-xl flex flex-col gap-1.5">
                <span className="font-label-sm text-label-sm uppercase tracking-wider text-on-tertiary-fixed font-bold flex items-center gap-1.5">
                  <span className="material-symbols-outlined text-[16px]">warning</span>
                  Revision Instructions
                </span>
                <div className="font-body-md text-body-md text-on-surface">
                  <MarkdownContent content={activeModalItem.revisionInstructions} />
                </div>
              </div>
            )}

            <div className="bg-surface-container-low p-space-md rounded-xl flex flex-col gap-1.5">
              <span className="font-label-sm text-label-sm uppercase tracking-wider text-outline font-semibold">
                Mentor Feedback & Notes
              </span>
              <div className="font-body-md text-body-md text-on-surface">
                {activeModalItem.feedbackNotes ? (
                  <MarkdownContent content={activeModalItem.feedbackNotes} />
                ) : (
                  <span className="italic text-on-surface-variant">No additional mentor notes recorded.</span>
                )}
              </div>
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
                    handleOpenWorkspace(activeModalItem.taskId);
                  }}
                  className="px-4 py-2 rounded-lg bg-primary text-on-primary font-label-md text-label-md hover:bg-primary/90 transition-colors cursor-pointer font-semibold shadow-sm"
                >
                  Open in Workspace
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
