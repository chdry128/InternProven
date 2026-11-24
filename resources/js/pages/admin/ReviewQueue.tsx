import React, { useState } from 'react';
import { Link } from '@inertiajs/react';
import { AdminLayout } from '../../layouts/admin-layout';
import { MessageSquare, Phone, MapPin, Terminal } from 'lucide-react';

interface StudentDirectoryItem {
  id: number;
  name: string;
  email: string;
  institution: string;
  degree: string;
  currentYear?: string;
  phone?: string;
  whatsapp?: string;
  country?: string;
  stateProvince?: string;
  city?: string;
  whatsappConsent?: boolean;
  whatsappConsentAt?: string;
  github?: string;
  avatar: string | null;
  enrolledCount: number;
  pendingCount: number;
  revisionsCount: number;
  approvedCount: number;
  completedCount: number;
  lastSubmission: string;
}

interface EnrolledProgramItem {
  enrollmentId: number;
  internshipId: string;
  slug: string;
  title: string;
  discipline: string;
  level: string;
  totalTasks: number;
  completedTasks: number;
  progressPercent: number;
  status: string;
  pendingCount: number;
  revisionsCount: number;
  approvedCount: number;
  enrolledAt: string;
  completedAt?: string | null;
}

interface TaskMatrixItem {
  taskId: string;
  taskNumber: number;
  title: string;
  shortDescription: string;
  submissionType: string;
  estimatedHours: string;
  deliverables: string[];
  status: string;
  submission?: {
    id: string;
    status: string;
    submittedAt: string;
    reviewedAt?: string;
    reviewerName?: string;
    revisionRequired: boolean;
    generalNotes?: string;
    revisionInstructions?: string;
    deliverableName?: string;
  } | null;
}

interface SubmissionFeedItem {
  id: string;
  studentId: number;
  studentName: string;
  studentEmail: string;
  studentAvatar: string | null;
  programId: string;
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
  viewLevel?: number;
  viewMode?: 'directory' | 'feed';
  students?: StudentDirectoryItem[];
  student?: {
    id: number;
    name: string;
    email: string;
    institution: string;
    degree: string;
    currentYear?: string;
    phone?: string;
    whatsapp?: string;
    country?: string;
    stateProvince?: string;
    city?: string;
    whatsappConsent?: boolean;
    whatsappConsentAt?: string;
    github?: string;
    avatar?: string | null;
    totalPrograms?: number;
    totalApprovedTasks?: number;
    totalPendingReviews?: number;
    totalRevisions?: number;
  };
  internship?: {
    id: string;
    slug?: string;
    title: string;
    discipline: string;
    level: string;
    totalTasks: number;
    completedTasks: number;
    progressPercent: number;
    enrollmentStatus: string;
  };
  programs?: EnrolledProgramItem[];
  tasksMatrix?: TaskMatrixItem[];
  submissions?: SubmissionFeedItem[];
  counts?: {
    all: number;
    pending: number;
    revision_requested: number;
    approved: number;
    completed?: number;
  };
  filters?: {
    status: string;
    search: string;
  };
}

export const ReviewQueuePage: React.FC<ReviewQueueProps> = ({
  viewLevel = 1,
  viewMode = 'directory',
  students = [],
  student,
  internship,
  programs = [],
  tasksMatrix = [],
  submissions = [],
  counts = { all: 0, pending: 0, revision_requested: 0, approved: 0, completed: 0 },
  filters = { status: 'all', search: '' },
}) => {
  const [searchQuery, setSearchQuery] = useState(filters.search || '');
  const [activeTab, setActiveTab] = useState(filters.status || 'all');

  // Status Badge Component
  const renderStatusBadge = (status: string) => {
    switch (status) {
      case 'approved':
        return (
          <span className="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-emerald-500/10 text-emerald-700 text-[11px] font-bold border border-emerald-500/20">
            <span className="material-symbols-outlined text-[13px]">check_circle</span>
            <span>Approved</span>
          </span>
        );
      case 'revision_requested':
        return (
          <span className="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-rose-500/10 text-rose-700 text-[11px] font-bold border border-rose-500/20">
            <span className="material-symbols-outlined text-[13px]">published_with_changes</span>
            <span>Revision Requested</span>
          </span>
        );
      case 'under_review':
        return (
          <span className="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-amber-500/10 text-amber-700 text-[11px] font-bold border border-amber-500/20">
            <span className="material-symbols-outlined text-[13px]">hourglass_top</span>
            <span>Under Review</span>
          </span>
        );
      case 'submitted':
        return (
          <span className="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-blue-500/10 text-blue-700 text-[11px] font-bold border border-blue-500/20">
            <span className="material-symbols-outlined text-[13px]">mark_email_unread</span>
            <span>Submitted</span>
          </span>
        );
      default:
        return (
          <span className="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-surface-container text-on-surface-variant text-[11px] font-medium border border-outline-variant/30">
            <span className="material-symbols-outlined text-[13px]">pending</span>
            <span>Not Started</span>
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

  // LEVEL 3: SELECTED INTERNSHIP TASK STATUS MATRIX
  if (viewLevel === 3 && student && internship) {
    const totalTasks = tasksMatrix.length;
    const approvedTasks = tasksMatrix.filter((t) => t.status === 'approved').length;
    const pendingTasks = tasksMatrix.filter((t) => t.status === 'submitted' || t.status === 'under_review').length;
    const revisionTasks = tasksMatrix.filter((t) => t.status === 'revision_requested').length;

    return (
      <div className="flex flex-col gap-6">
        {/* Breadcrumb Navigation */}
        <div className="flex items-center gap-2 text-on-surface-variant font-label-md text-label-md flex-wrap">
          <Link href="/admin/submissions" className="hover:text-on-surface transition-colors flex items-center gap-1">
            <span className="material-symbols-outlined text-[16px]">arrow_back</span>
            <span>Review Queue</span>
          </Link>
          <span className="material-symbols-outlined text-outline text-[14px]">chevron_right</span>
          <Link
            href={`/admin/submissions?student=${student.id}`}
            className="hover:text-on-surface transition-colors font-medium"
          >
            {student.name}
          </Link>
          <span className="material-symbols-outlined text-outline text-[14px]">chevron_right</span>
          <span className="text-on-surface font-semibold">{internship.title}</span>
        </div>

        {/* Program Matrix Header Banner */}
        <div className="bg-surface-container-lowest rounded-2xl border border-outline-variant/30 p-6 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-6">
          <div className="flex flex-col gap-2">
            <div className="flex items-center gap-2 flex-wrap">
              <span className="px-2.5 py-0.5 rounded-full bg-primary-container text-on-primary-container text-[11px] font-bold">
                {internship.discipline}
              </span>
              <span className="px-2.5 py-0.5 rounded-full bg-secondary-container text-on-secondary-container text-[11px] font-semibold">
                {internship.level}
              </span>
              <span className="text-[12px] text-on-surface-variant font-medium">
                Student: <strong className="text-on-surface">{student.name}</strong> ({student.email})
              </span>
            </div>
            <h1 className="font-headline-lg text-headline-lg font-bold text-on-surface tracking-tight">
              {internship.title} — Task Matrix
            </h1>
            <p className="font-body-md text-body-md text-on-surface-variant">
              Comprehensive milestone tracking, submission statuses, and direct access to student deliverables.
            </p>
          </div>

          {/* Quick Metrics Badge Card */}
          <div className="p-4 bg-surface-container-low rounded-xl border border-outline-variant/20 flex items-center gap-4 shrink-0">
            <div className="flex flex-col items-center">
              <span className="text-[11px] font-bold text-on-surface-variant uppercase">Completed</span>
              <span className="text-headline-sm font-bold text-emerald-600">{approvedTasks}/{totalTasks}</span>
            </div>
            <div className="h-8 w-px bg-outline-variant/30" />
            <div className="flex flex-col items-center">
              <span className="text-[11px] font-bold text-on-surface-variant uppercase">Pending</span>
              <span className="text-headline-sm font-bold text-amber-600">{pendingTasks}</span>
            </div>
            {revisionTasks > 0 && (
              <>
                <div className="h-8 w-px bg-outline-variant/30" />
                <div className="flex flex-col items-center">
                  <span className="text-[11px] font-bold text-on-surface-variant uppercase">Revisions</span>
                  <span className="text-headline-sm font-bold text-rose-600">{revisionTasks}</span>
                </div>
              </>
            )}
            <div className="h-8 w-px bg-outline-variant/30" />
            <div className="flex flex-col items-center">
              <span className="text-[11px] font-bold text-on-surface-variant uppercase">Progress</span>
              <span className="text-headline-sm font-bold text-primary">{internship.progressPercent}%</span>
            </div>
          </div>
        </div>

        {/* Task Matrix Table */}
        <div className="bg-surface-container-lowest rounded-xl border border-outline-variant/30 shadow-xs overflow-hidden">
          <div className="p-4 border-b border-outline-variant/20 bg-surface-container-low/50 flex items-center justify-between">
            <h2 className="font-headline-sm text-headline-sm font-bold text-on-surface flex items-center gap-2">
              <span className="material-symbols-outlined text-primary text-[22px]">checklist</span>
              <span>Curriculum Milestone Progression</span>
            </h2>
            <span className="text-body-sm text-on-surface-variant font-medium">
              {totalTasks} Total Tasks in Curriculum
            </span>
          </div>

          <div className="responsive-table-container">
            <table className="min-w-[700px] w-full text-left border-collapse">
              <thead>
                <tr className="border-b border-outline-variant/20 bg-surface-container-low text-on-surface-variant text-[11px] font-bold uppercase tracking-wider">
                  <th className="py-3 px-4 w-14">#</th>
                  <th className="py-3 px-4">Task Milestone</th>
                  <th className="py-3 px-4">Submission Format</th>
                  <th className="py-3 px-4">Student Status</th>
                  <th className="py-3 px-4">Submission Details</th>
                  <th className="py-3 px-4 text-right">Action</th>
                </tr>
              </thead>
              <tbody className="divide-y divide-outline-variant/15 text-body-sm">
                {tasksMatrix.map((task) => {
                  const hasSubmission = Boolean(task.submission);
                  return (
                    <tr
                      key={task.taskId}
                      className={`hover:bg-surface-container-low/50 transition-colors ${
                        task.status === 'submitted' || task.status === 'under_review'
                          ? 'bg-amber-500/5'
                          : task.status === 'revision_requested'
                          ? 'bg-rose-500/5'
                          : ''
                      }`}
                    >
                      <td className="py-4 px-4 font-bold text-on-surface-variant">
                        {task.taskNumber}
                      </td>

                      <td className="py-4 px-4">
                        <div className="flex flex-col">
                          <span className="font-semibold text-on-surface">
                            {task.title}
                          </span>
                          <span className="text-[12px] text-on-surface-variant line-clamp-1">
                            {task.shortDescription}
                          </span>
                        </div>
                      </td>

                      <td className="py-4 px-4">
                        <div className="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-surface-container text-on-surface font-label-sm text-label-sm">
                          <span className="material-symbols-outlined text-[16px] text-primary">
                            {getFormatIcon(task.submissionType)}
                          </span>
                          <span className="capitalize">{task.submissionType.replace('_', ' ')}</span>
                        </div>
                      </td>

                      <td className="py-4 px-4">
                        {renderStatusBadge(task.status)}
                      </td>

                      <td className="py-4 px-4">
                        {hasSubmission ? (
                          <div className="flex flex-col text-[12px]">
                            <span className="font-medium text-on-surface">
                              Submitted: {task.submission?.submittedAt}
                            </span>
                            {task.submission?.reviewedAt && (
                              <span className="text-on-surface-variant">
                                Evaluated by {task.submission.reviewerName || 'Mentor'}
                              </span>
                            )}
                            {task.submission?.deliverableName && (
                              <span className="text-primary truncate max-w-[200px] font-mono text-[11px]">
                                {task.submission.deliverableName}
                              </span>
                            )}
                          </div>
                        ) : (
                          <span className="text-on-surface-variant text-[12px] italic">
                            Awaiting student submission
                          </span>
                        )}
                      </td>

                      <td className="py-4 px-4 text-right">
                        {hasSubmission ? (
                          <Link
                            href={`/admin/submissions/${task.submission!.id}`}
                            className="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg bg-primary text-on-primary font-label-sm text-label-sm font-semibold hover:bg-primary/90 transition-all shadow-xs"
                          >
                            <span className="material-symbols-outlined text-[16px]">rate_review</span>
                            <span>{task.status === 'approved' ? 'View Review' : 'Evaluate'}</span>
                          </Link>
                        ) : (
                          <button
                            disabled
                            className="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-surface-container text-outline font-label-sm text-label-sm cursor-not-allowed opacity-60"
                          >
                            <span>Not Submitted</span>
                          </button>
                        )}
                      </td>
                    </tr>
                  );
                })}
              </tbody>
            </table>
          </div>
        </div>
      </div>
    );
  }

  // LEVEL 2: SELECTED STUDENT PROFILE & ENROLLED PROGRAMS
  if (viewLevel === 2 && student) {
    return (
      <div className="flex flex-col gap-6">
        {/* Breadcrumb Navigation */}
        <div className="flex items-center gap-2 text-on-surface-variant font-label-md text-label-md">
          <Link href="/admin/submissions" className="hover:text-on-surface transition-colors flex items-center gap-1">
            <span className="material-symbols-outlined text-[16px]">arrow_back</span>
            <span>Review Queue</span>
          </Link>
          <span className="material-symbols-outlined text-outline text-[14px]">chevron_right</span>
          <span className="text-on-surface font-semibold">{student.name}</span>
        </div>

        {/* Student Profile Card Header */}
        <div className="bg-surface-container-lowest rounded-2xl border border-outline-variant/30 p-6 shadow-xs flex flex-col md:flex-row md:items-start justify-between gap-6">
          <div className="flex items-start gap-4">
            <div className="w-16 h-16 rounded-2xl bg-primary-container text-on-primary-container flex items-center justify-center font-bold text-headline-md shadow-xs shrink-0">
              {student.name.slice(0, 2).toUpperCase()}
            </div>
            <div className="flex flex-col gap-1.5">
              <div className="flex items-center gap-2 flex-wrap">
                <h1 className="font-headline-lg text-headline-lg font-bold text-on-surface tracking-tight">
                  {student.name}
                </h1>
                {student.currentYear && (
                  <span className="text-[12px] px-2.5 py-0.5 rounded-full bg-surface-container text-on-surface-variant font-semibold">
                    {student.currentYear}
                  </span>
                )}
                {student.whatsappConsent ? (
                  <span className="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-emerald-500/10 text-emerald-800 text-[11px] font-semibold border border-emerald-500/20">
                    <MessageSquare className="w-3 h-3 shrink-0 text-emerald-600" />
                    <span>WhatsApp Marketing Opt-in ({student.whatsappConsentAt || 'Active'})</span>
                  </span>
                ) : (
                  <span className="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-surface-container text-on-surface-variant text-[11px] font-medium">
                    <MessageSquare className="w-3 h-3 shrink-0 text-outline" />
                    <span>No WhatsApp Promo Consent</span>
                  </span>
                )}
              </div>
              <p className="font-body-md text-body-md text-on-surface-variant">
                {student.email} · {student.institution} · {student.degree}
              </p>
              <div className="flex items-center gap-3 text-body-sm text-on-surface-variant flex-wrap pt-0.5">
                {(student.city || student.country) && (
                  <span className="flex items-center gap-1">
                    <MapPin className="w-3.5 h-3.5 text-outline shrink-0" />
                    <span>{[student.city, student.stateProvince, student.country].filter(Boolean).join(', ')}</span>
                  </span>
                )}
                {student.phone && (
                  <span className="flex items-center gap-1">
                    <Phone className="w-3.5 h-3.5 text-outline shrink-0" />
                    <span>{student.phone}</span>
                  </span>
                )}
                {student.whatsapp && (
                  <span className="flex items-center gap-1 text-emerald-700">
                    <MessageSquare className="w-3.5 h-3.5 shrink-0" />
                    <span>WA: {student.whatsapp}</span>
                  </span>
                )}
                {student.github && (
                  <span className="flex items-center gap-1 font-mono text-[12px]">
                    <Terminal className="w-3.5 h-3.5 text-outline shrink-0" />
                    <span>{student.github}</span>
                  </span>
                )}
              </div>
            </div>
          </div>

          {/* Aggregate Student Metrics */}
          <div className="grid grid-cols-3 gap-3 p-3 bg-surface-container-low rounded-xl border border-outline-variant/20 shrink-0">
            <div className="flex flex-col items-center px-3">
              <span className="text-[11px] font-bold text-on-surface-variant uppercase">Programs</span>
              <span className="text-headline-sm font-bold text-on-surface">{student.totalPrograms || programs.length}</span>
            </div>
            <div className="flex flex-col items-center px-3 border-x border-outline-variant/30">
              <span className="text-[11px] font-bold text-on-surface-variant uppercase">Pending</span>
              <span className="text-headline-sm font-bold text-amber-600">{student.totalPendingReviews || 0}</span>
            </div>
            <div className="flex flex-col items-center px-3">
              <span className="text-[11px] font-bold text-on-surface-variant uppercase">Approved</span>
              <span className="text-headline-sm font-bold text-emerald-600">{student.totalApprovedTasks || 0}</span>
            </div>
          </div>
        </div>

        {/* Enrolled Programs Section */}
        <div className="flex flex-col gap-4">
          <div className="flex items-center justify-between">
            <h2 className="font-headline-sm text-headline-sm font-bold text-on-surface">
              Enrolled Virtual Internships ({programs.length})
            </h2>
            <span className="text-body-sm text-on-surface-variant">
              Select an internship program to inspect milestone submissions
            </span>
          </div>

          {programs.length === 0 ? (
            <div className="p-12 bg-surface-container-lowest rounded-xl border border-outline-variant/30 text-center flex flex-col items-center justify-center gap-2">
              <span className="material-symbols-outlined text-[48px] text-outline">school</span>
              <p className="text-body-md text-on-surface-variant font-medium">
                This student is not currently enrolled in any virtual internship programs.
              </p>
            </div>
          ) : (
            <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
              {programs.map((prog) => (
                <div
                  key={prog.enrollmentId}
                  className="bg-surface-container-lowest p-5 rounded-xl border border-outline-variant/30 shadow-xs flex flex-col justify-between gap-4 hover:border-primary/50 transition-all"
                >
                  <div className="flex flex-col gap-2">
                    <div className="flex items-center justify-between gap-2">
                      <span className="px-2.5 py-0.5 rounded-full bg-primary-container text-on-primary-container text-[11px] font-bold">
                        {prog.discipline}
                      </span>
                      <span className="text-[11px] text-on-surface-variant">
                        Enrolled: {prog.enrolledAt}
                      </span>
                    </div>

                    <h3 className="font-headline-sm text-headline-sm font-bold text-on-surface">
                      {prog.title}
                    </h3>

                    {/* Progress Bar */}
                    <div className="flex flex-col gap-1.5 mt-2">
                      <div className="flex items-center justify-between text-body-sm">
                        <span className="text-on-surface-variant font-medium">
                          Curriculum Progress ({prog.completedTasks} of {prog.totalTasks} tasks)
                        </span>
                        <span className="font-bold text-primary">{prog.progressPercent}%</span>
                      </div>
                      <div className="w-full bg-surface-container-high rounded-full h-2 overflow-hidden">
                        <div
                          className="bg-primary h-2 rounded-full transition-all"
                          style={{ width: `${Math.min(100, prog.progressPercent)}%` }}
                        />
                      </div>
                    </div>

                    {/* Submissions Badges */}
                    <div className="flex items-center gap-2 mt-2 flex-wrap text-[11px]">
                      {prog.pendingCount > 0 && (
                        <span className="px-2 py-0.5 rounded bg-amber-500/15 text-amber-800 font-bold flex items-center gap-1">
                          <span className="material-symbols-outlined text-[13px]">hourglass_top</span>
                          <span>{prog.pendingCount} Pending Review</span>
                        </span>
                      )}
                      {prog.revisionsCount > 0 && (
                        <span className="px-2 py-0.5 rounded bg-rose-500/15 text-rose-800 font-bold flex items-center gap-1">
                          <span className="material-symbols-outlined text-[13px]">published_with_changes</span>
                          <span>{prog.revisionsCount} Needs Revision</span>
                        </span>
                      )}
                      {prog.approvedCount > 0 && (
                        <span className="px-2 py-0.5 rounded bg-emerald-500/15 text-emerald-800 font-bold flex items-center gap-1">
                          <span className="material-symbols-outlined text-[13px]">check_circle</span>
                          <span>{prog.approvedCount} Approved</span>
                        </span>
                      )}
                    </div>
                  </div>

                  {/* Action Link to Level 3 */}
                  <div className="pt-3 border-t border-outline-variant/20 flex items-center justify-between">
                    <span className="text-[12px] text-on-surface-variant capitalize">
                      Status: <strong>{prog.status.replace('_', ' ')}</strong>
                    </span>

                    <Link
                      href={`/admin/submissions?student=${student.id}&internship=${prog.internshipId}`}
                      className="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-primary text-on-primary font-label-md text-label-md font-semibold hover:bg-primary/90 transition-all shadow-xs cursor-pointer"
                    >
                      <span>Open Task Matrix</span>
                      <span className="material-symbols-outlined text-[16px]">arrow_forward</span>
                    </Link>
                  </div>
                </div>
              ))}
            </div>
          )}
        </div>
      </div>
    );
  }

  // GLOBAL FEED VIEW (Optional flat submission stream)
  if (viewMode === 'feed') {
    const filteredSubmissions = submissions.filter((sub) => {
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

    return (
      <div className="flex flex-col gap-6">
        {/* Header */}
        <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
          <div>
            <h1 className="font-headline-lg text-headline-lg font-bold text-on-surface tracking-tight">
              Global Submissions Stream
            </h1>
            <p className="font-body-md text-body-md text-on-surface-variant">
              Live chronological stream of deliverables submitted across all programs.
            </p>
          </div>

          <div className="flex items-center gap-2">
            <Link
              href="/admin/submissions"
              className="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-surface-container-high hover:bg-surface-container-highest text-on-surface font-label-md text-label-md font-semibold transition-colors"
            >
              <span className="material-symbols-outlined text-[18px]">group</span>
              <span>Student Directory View</span>
            </Link>
          </div>
        </div>

        {/* Filter Tabs & Search */}
        <div className="flex flex-col md:flex-row md:items-center justify-between gap-4 bg-surface-container-lowest p-4 rounded-xl border border-outline-variant/30 shadow-xs">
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
                <span className={`px-1.5 py-0.2 rounded-full text-[10px] font-bold ${activeTab === tab.id ? 'bg-on-primary/20 text-on-primary' : 'bg-surface-container text-on-surface-variant'}`}>
                  {tab.count}
                </span>
              </button>
            ))}
          </div>

          <div className="relative min-w-[240px]">
            <span className="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline text-[18px]">
              search
            </span>
            <input
              type="text"
              placeholder="Search submissions..."
              value={searchQuery}
              onChange={(e) => setSearchQuery(e.target.value)}
              className="w-full pl-9 pr-3 py-2 bg-surface-container-low border border-outline-variant/30 rounded-lg text-body-sm text-on-surface placeholder:text-outline focus:outline-none focus:border-primary transition-colors"
            />
          </div>
        </div>

        {/* Table */}
        <div className="bg-surface-container-lowest rounded-xl border border-outline-variant/30 shadow-xs overflow-hidden">
          <div className="responsive-table-container">
            <table className="min-w-[700px] w-full text-left border-collapse">
              <thead>
                <tr className="border-b border-outline-variant/20 bg-surface-container-low text-on-surface-variant text-[11px] font-bold uppercase tracking-wider">
                  <th className="py-3 px-4">Student</th>
                  <th className="py-3 px-4">Task & Program</th>
                  <th className="py-3 px-4">Deliverable Format</th>
                  <th className="py-3 px-4">Submitted</th>
                  <th className="py-3 px-4">Status</th>
                  <th className="py-3 px-4 text-right">Action</th>
                </tr>
              </thead>
              <tbody className="divide-y divide-outline-variant/15 text-body-sm">
                {filteredSubmissions.length === 0 ? (
                  <tr>
                    <td colSpan={6} className="text-center py-10 text-on-surface-variant">
                      No submissions found matching this view.
                    </td>
                  </tr>
                ) : (
                  filteredSubmissions.map((sub) => (
                    <tr key={sub.id} className="hover:bg-surface-container-low/50 transition-colors">
                      <td className="py-3.5 px-4">
                        <Link
                          href={`/admin/submissions?student=${sub.studentId}`}
                          className="flex items-center gap-2.5 hover:text-primary transition-colors"
                        >
                          <div className="w-8 h-8 rounded-full bg-primary-container text-on-primary-container flex items-center justify-center font-bold text-[12px] shrink-0">
                            {sub.studentName.slice(0, 2).toUpperCase()}
                          </div>
                          <div className="flex flex-col">
                            <span className="font-semibold text-on-surface">{sub.studentName}</span>
                            <span className="text-[11px] text-on-surface-variant">{sub.studentEmail}</span>
                          </div>
                        </Link>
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
                        {renderStatusBadge(sub.status)}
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
  }

  // LEVEL 1: STUDENT DIRECTORY (DEFAULT REVIEW QUEUE EXPERIENCE)
  const filteredStudents = students.filter((s) => {
    let matchesTab = true;
    if (activeTab === 'pending') {
      matchesTab = s.pendingCount > 0;
    } else if (activeTab === 'revision_requested') {
      matchesTab = s.revisionsCount > 0;
    } else if (activeTab === 'approved') {
      matchesTab = s.approvedCount > 0;
    } else if (activeTab === 'completed') {
      matchesTab = s.completedCount > 0;
    }

    const matchesSearch =
      !searchQuery ||
      s.name.toLowerCase().includes(searchQuery.toLowerCase()) ||
      s.email.toLowerCase().includes(searchQuery.toLowerCase()) ||
      s.institution.toLowerCase().includes(searchQuery.toLowerCase()) ||
      (s.city && s.city.toLowerCase().includes(searchQuery.toLowerCase())) ||
      (s.country && s.country.toLowerCase().includes(searchQuery.toLowerCase())) ||
      (s.phone && s.phone.includes(searchQuery));

    return matchesTab && matchesSearch;
  });

  return (
    <div className="flex flex-col gap-6">
      {/* Page Header */}
      <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
          <h1 className="font-headline-lg text-headline-lg font-bold text-on-surface tracking-tight">
            Student Submission Review Directory
          </h1>
          <p className="font-body-md text-body-md text-on-surface-variant">
            Explore enrolled students, inspect portfolio milestone submissions, and evaluate deliverables.
          </p>
        </div>

        <div className="flex items-center gap-2">
          <Link
            href="/admin/submissions?view=feed"
            className="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-surface-container-high hover:bg-surface-container-highest text-on-surface font-label-md text-label-md font-semibold transition-colors"
          >
            <span className="material-symbols-outlined text-[18px]">dynamic_feed</span>
            <span>All Submissions Feed</span>
          </Link>
        </div>
      </div>

      {/* Tabs & Search Bar */}
      <div className="flex flex-col md:flex-row md:items-center justify-between gap-4 bg-surface-container-lowest p-4 rounded-xl border border-outline-variant/30 shadow-xs">
        {/* Status Filter Tabs */}
        <div className="flex items-center gap-2 overflow-x-auto pb-1 md:pb-0 scrollbar-none">
          {[
            { id: 'all', label: 'All Students', count: counts.all },
            { id: 'pending', label: 'Pending Reviews', count: counts.pending },
            { id: 'revision_requested', label: 'Needs Revision', count: counts.revision_requested },
            { id: 'approved', label: 'Has Approved Tasks', count: counts.approved },
          ].map((tab) => (
            <button
              key={tab.id}
              type="button"
              onClick={() => setActiveTab(tab.id)}
              className={`flex items-center gap-2 px-3.5 py-2 rounded-lg text-label-sm font-semibold whitespace-nowrap transition-colors cursor-pointer ${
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
        <div className="relative min-w-[260px]">
          <span className="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline text-[18px]">
            search
          </span>
          <input
            type="text"
            placeholder="Search student by name or email..."
            value={searchQuery}
            onChange={(e) => setSearchQuery(e.target.value)}
            className="w-full pl-9 pr-3 py-2 bg-surface-container-low border border-outline-variant/30 rounded-lg text-body-sm text-on-surface placeholder:text-outline focus:outline-none focus:border-primary transition-colors"
          />
        </div>
      </div>

      {/* Student Directory Table */}
      <div className="bg-surface-container-lowest rounded-xl border border-outline-variant/30 shadow-xs overflow-hidden">
        <div className="responsive-table-container">
          <table className="min-w-[700px] w-full text-left border-collapse">
            <thead>
              <tr className="border-b border-outline-variant/20 bg-surface-container-low text-on-surface-variant text-[11px] font-bold uppercase tracking-wider">
                <th className="py-3 px-4">Student Profile</th>
                <th className="py-3 px-4 text-center">Enrolled Programs</th>
                <th className="py-3 px-4 text-center">Pending Reviews</th>
                <th className="py-3 px-4 text-center">Needs Revision</th>
                <th className="py-3 px-4 text-center">Approved Milestones</th>
                <th className="py-3 px-4 text-right">Action</th>
              </tr>
            </thead>
            <tbody className="divide-y divide-outline-variant/15 text-body-sm">
              {filteredStudents.length === 0 ? (
                <tr>
                  <td colSpan={6} className="text-center py-12 text-on-surface-variant">
                    No students found matching this criteria.
                  </td>
                </tr>
              ) : (
                filteredStudents.map((s) => (
                  <tr key={s.id} className="hover:bg-surface-container-low/50 transition-colors">
                    <td className="py-4 px-4">
                      <div className="flex items-start gap-3">
                        <div className="w-10 h-10 rounded-full bg-primary-container text-on-primary-container flex items-center justify-center font-bold text-label-md shrink-0 mt-0.5">
                          {s.name.slice(0, 2).toUpperCase()}
                        </div>
                        <div className="flex flex-col gap-1">
                          <div className="flex items-center gap-2 flex-wrap">
                            <Link
                              href={`/admin/submissions?student=${s.id}`}
                              className="font-semibold text-on-surface hover:text-primary transition-colors text-body-md"
                            >
                              {s.name}
                            </Link>
                            {s.currentYear && (
                              <span className="text-[11px] px-2 py-0.5 rounded bg-surface-container text-on-surface-variant font-medium">
                                {s.currentYear}
                              </span>
                            )}
                            {s.whatsappConsent ? (
                              <span className="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-emerald-500/10 text-emerald-800 text-[10px] font-semibold border border-emerald-500/20">
                                <MessageSquare className="w-2.5 h-2.5 text-emerald-600 shrink-0" />
                                <span>WhatsApp Opt-in</span>
                              </span>
                            ) : (
                              <span className="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-surface-container text-on-surface-variant text-[10px] font-medium">
                                <span>No promo consent</span>
                              </span>
                            )}
                          </div>
                          <span className="text-[12px] text-on-surface-variant">
                            {s.email} · {s.institution} · {s.degree}
                          </span>
                          <div className="flex items-center gap-3 text-[11px] text-on-surface-variant flex-wrap">
                            {(s.city || s.country) && (
                              <span className="flex items-center gap-1">
                                <MapPin className="w-3 h-3 text-outline shrink-0" />
                                <span>{[s.city, s.country].filter(Boolean).join(', ')}</span>
                              </span>
                            )}
                            {s.phone && (
                              <span className="flex items-center gap-1">
                                <Phone className="w-3 h-3 text-outline shrink-0" />
                                <span>{s.phone}</span>
                              </span>
                            )}
                            {s.whatsapp && s.whatsapp !== s.phone && (
                              <span className="flex items-center gap-1 text-emerald-700">
                                <MessageSquare className="w-3 h-3 shrink-0" />
                                <span>WA: {s.whatsapp}</span>
                              </span>
                            )}
                          </div>
                        </div>
                      </div>
                    </td>

                    <td className="py-4 px-4 text-center font-semibold text-on-surface">
                      <span className="px-2.5 py-1 rounded-md bg-surface-container text-on-surface text-[12px] font-bold">
                        {s.enrolledCount} {s.enrolledCount === 1 ? 'Program' : 'Programs'}
                      </span>
                    </td>

                    <td className="py-4 px-4 text-center">
                      {s.pendingCount > 0 ? (
                        <span className="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-amber-500/15 text-amber-800 text-[11px] font-bold">
                          <span className="material-symbols-outlined text-[13px]">hourglass_top</span>
                          <span>{s.pendingCount} Pending</span>
                        </span>
                      ) : (
                        <span className="text-on-surface-variant text-[12px]">—</span>
                      )}
                    </td>

                    <td className="py-4 px-4 text-center">
                      {s.revisionsCount > 0 ? (
                        <span className="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-rose-500/15 text-rose-800 text-[11px] font-bold">
                          <span className="material-symbols-outlined text-[13px]">published_with_changes</span>
                          <span>{s.revisionsCount} Needs Work</span>
                        </span>
                      ) : (
                        <span className="text-on-surface-variant text-[12px]">—</span>
                      )}
                    </td>

                    <td className="py-4 px-4 text-center">
                      {s.approvedCount > 0 ? (
                        <span className="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-emerald-500/15 text-emerald-800 text-[11px] font-bold">
                          <span className="material-symbols-outlined text-[13px]">check_circle</span>
                          <span>{s.approvedCount} Passed</span>
                        </span>
                      ) : (
                        <span className="text-on-surface-variant text-[12px]">0</span>
                      )}
                    </td>

                    <td className="py-4 px-4 text-right">
                      <Link
                        href={`/admin/submissions?student=${s.id}`}
                        className="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg bg-surface-container-high hover:bg-primary hover:text-on-primary text-on-surface font-label-sm text-label-sm font-semibold transition-all shadow-xs cursor-pointer"
                      >
                        <span>View Portfolio</span>
                        <span className="material-symbols-outlined text-[16px]">chevron_right</span>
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
