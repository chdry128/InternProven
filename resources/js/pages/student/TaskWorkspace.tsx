import React, { useState } from 'react';
import { router, Link } from '@inertiajs/react';
import { MarkdownContent } from '../../components/ui/MarkdownContent';
import { mockTasks } from '../../data/mock-tasks';
import { mockInternships } from '../../data/mock-internships';
import { InternshipTask } from '../../types/task';
import { SubmissionFormGithub } from '../../components/tasks/submission-form-github';
import { SubmissionFormCode } from '../../components/tasks/submission-form-code';
import { SubmissionFormCyber } from '../../components/tasks/submission-form-cyber';
import { SubmissionFormSpreadsheet } from '../../components/tasks/submission-form-spreadsheet';
import { SubmissionFormWritten } from '../../components/tasks/submission-form-written';
import { SubmissionFormFile } from '../../components/tasks/submission-form-file';
import { SubmissionFormUniversal } from '../../components/tasks/submission-form-universal';
import { navigateTo } from '../../lib/navigation';
import { trackEvent } from '../../lib/analytics';

export interface TaskWorkspacePageProps {
  activeTask?: (InternshipTask & { isLocked?: boolean }) | null;
  activeProgram?: { id: string; slug: string; title: string; discipline: string; totalTasks?: number } | null;
  enrolledPrograms?: Array<{ id: string; slug: string; title: string; discipline: string }>;
  programTasks?: Array<any>;
  existingSubmission?: {
    id: string;
    status: string;
    payload: any;
    submittedAt: string;
    generalNotes?: string;
    revisionInstructions?: string;
    score?: number;
    rubricScores?: any;
    reviewerName?: string;
    reviewedAt?: string;
  } | null;
  isReadOnlyPreview?: boolean;
  isAllCompleted?: boolean;
  emptyState?: { title: string; message: string } | null;
  onNavigate?: (path: string, slug?: string) => void;
}

export const TaskWorkspacePage: React.FC<TaskWorkspacePageProps> = ({
  activeTask: propActiveTask,
  activeProgram: propActiveProgram,
  enrolledPrograms,
  programTasks: propProgramTasks,
  existingSubmission,
  isReadOnlyPreview = false,
  isAllCompleted = false,
  emptyState,
  onNavigate,
}) => {
  const nav = onNavigate || navigateTo;
  const [draftNotice, setDraftNotice] = useState<string | null>(null);
  const [submittedNotice, setSubmittedNotice] = useState<string | null>(null);

  const isInertia = typeof document !== 'undefined' && !!document.getElementById('app')?.hasAttribute('data-page');

  // Active task object (Strict null-safety: do not fabricate tasks when prop is null)
  const activeTask = propActiveTask !== undefined ? propActiveTask : (isInertia ? null : mockTasks[0]);
  const submissionConfig = (activeTask?.submissionConfig || {}) as any;

  // Associated program
  const activeProgram =
    propActiveProgram !== undefined
      ? propActiveProgram
      : (!isInertia && activeTask ? mockInternships.find((p) => p.id === activeTask.programId) : null) ||
      (!isInertia ? mockInternships[0] : null);

  const programTasks = propProgramTasks || [];

  const handleSaveDraft = () => {
    setDraftNotice('Draft saved locally at ' + new Date().toLocaleTimeString());
    setTimeout(() => setDraftNotice(null), 3000);
  };

  const handleSubmit = (data: any) => {
    if (isReadOnlyPreview) {
      alert('Administrator Preview Mode: submissions are disabled.');
      return;
    }

    if (!activeTask) {
      alert('No active milestone is available for submission.');
      return;
    }

    if (activeTask.status === 'locked' || (activeTask as any).isLocked) {
      alert('This milestone is locked. Complete preceding milestones first.');
      return;
    }

    if (existingSubmission && (existingSubmission.status === 'submitted' || existingSubmission.status === 'under_review')) {
      alert('This task is currently under mentor review. Please wait for evaluation feedback.');
      return;
    }

    if (existingSubmission && existingSubmission.status === 'approved') {
      alert('This milestone is already approved and complete.');
      return;
    }

    if (isInertia) {
      const formData = new FormData();
      if (data?.file instanceof File) {
        formData.append('file', data.file);
      }
      if (data?.screenshot instanceof File) {
        formData.append('screenshot', data.screenshot);
      }
      if (data?.repoUrl) {
        formData.append('repoUrl', data.repoUrl);
        formData.append('repo_url', data.repoUrl);
      }
      if (data?.liveUrl) {
        formData.append('liveUrl', data.liveUrl);
        formData.append('live_url', data.liveUrl);
      }
      if (data?.notes) {
        formData.append('notes', data.notes);
        formData.append('studentNotes', data.notes);
      }
      if (data?.originalityDeclared) {
        formData.append('originality_declared', '1');
      }
      if (data?.fileName) {
        formData.append('fileName', data.fileName);
      }
      if (data?.fileSize) {
        formData.append('fileSize', data.fileSize);
      }
      if (data?.writtenContent || data?.content) {
        formData.append('content', data.writtenContent || data.content);
      }
      if (data?.code) {
        formData.append('code', data.code);
      }

      router.post(`/tasks/${activeTask.id}/submit`, formData as any, {
        preserveScroll: true,
        forceFormData: true,
        onSuccess: () => {
          trackEvent('task_submit', { taskId: activeTask.id });
          setSubmittedNotice(
            `Assignment deliverable submitted successfully! Your submission has been placed in the supervisor evaluation queue.`
          );
        },
      });
    } else {
      setSubmittedNotice(
        `Assignment deliverable submitted successfully! Your submission has been queued for supervisor review.`
      );
    }
  };

  return (
    <div className="flex flex-col w-full min-w-0 gap-space-lg pb-12">
      {/* Read-Only Admin Notice */}
      {isReadOnlyPreview && (
        <div className="p-4 bg-tertiary-fixed/30 border border-tertiary/40 rounded-xl flex items-center justify-between text-on-tertiary-fixed">
          <div className="flex items-center gap-2.5">
            <span className="material-symbols-outlined text-[22px]">visibility</span>
            <span className="font-semibold text-label-md">
              Administrator Preview Mode: Viewing task as an evaluator. Submission actions are disabled.
            </span>
          </div>
          <Link
            href="/admin/programs"
            className="text-xs font-bold underline hover:text-on-surface"
          >
            Back to Programs
          </Link>
        </div>
      )}

      {/* Top Breadcrumb & Task Header */}
      <div className="flex flex-col gap-2 min-w-0 w-full">
        <nav className="flex items-center gap-1.5 font-label-md text-label-md text-on-surface-variant flex-wrap min-w-0">
          <button
            type="button"
            onClick={() => nav('my_internships')}
            className="hover:text-primary transition-colors cursor-pointer shrink-0"
          >
            My internships
          </button>
          {activeProgram && (
            <>
              <span>/</span>
              <button
                type="button"
                onClick={() => {
                  if (isInertia) {
                    router.visit(`/internships/${activeProgram.slug}`);
                  } else {
                    nav('internship_detail', activeProgram.slug);
                  }
                }}
                className="hover:text-primary transition-colors cursor-pointer truncate max-w-[140px] sm:max-w-xs"
              >
                {activeProgram.title}
              </button>
            </>
          )}
          {activeTask && (
            <>
              <span>/</span>
              <span className="text-on-surface font-label-lg font-semibold shrink-0">
                Task {activeTask.taskNumber}
              </span>
            </>
          )}
        </nav>

        <div className="flex flex-wrap items-center justify-between gap-4 mt-1 min-w-0 w-full">
          <div className="flex flex-wrap items-center gap-3 min-w-0">
            <h1 className="font-headline-lg text-headline-lg text-on-surface tracking-tight font-bold break-words min-w-0">
              {activeTask ? activeTask.title : (activeProgram?.title || 'Program Workspace')}
            </h1>
            <span
              className={`inline-flex items-center px-3 py-1 rounded-full font-label-sm text-label-sm font-semibold shrink-0 ${existingSubmission?.status === 'approved'
                ? 'bg-primary-fixed text-primary'
                : existingSubmission?.status === 'revision_requested'
                  ? 'bg-tertiary-fixed text-tertiary'
                  : existingSubmission
                    ? 'bg-surface-container text-on-surface-variant'
                    : activeTask
                      ? 'bg-secondary-container text-on-secondary-fixed-variant'
                      : 'bg-surface-container text-secondary'
                }`}
            >
              {existingSubmission
                ? `Status: ${existingSubmission.status.replace('_', ' ')}`
                : activeTask
                  ? 'In progress'
                  : 'In preparation'}
            </span>
          </div>

          <div className="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5 sm:gap-3 w-full lg:w-auto min-w-0">
            {/* Internship Switcher if multi-enrolled */}
            {enrolledPrograms && enrolledPrograms.length > 1 && (
              <div className="flex items-center gap-2 bg-surface-container-low px-3 py-1.5 rounded-lg border border-outline-variant/30 min-w-0 w-full sm:w-auto">
                <span className="material-symbols-outlined text-primary text-[18px] shrink-0">school</span>
                <label htmlFor="internshipSwitcher" className="text-label-sm text-secondary font-medium shrink-0">
                  Program:
                </label>
                <select
                  id="internshipSwitcher"
                  value={activeProgram?.slug || ''}
                  onChange={(e) => {
                    if (isInertia) {
                      window.location.href = `/tasks?internship=${e.target.value}`;
                    }
                  }}
                  className="bg-transparent text-label-sm text-on-surface font-semibold focus:outline-none cursor-pointer flex-1 min-w-0 max-w-full sm:max-w-[180px] truncate"
                >
                  {enrolledPrograms.map((p) => (
                    <option key={p.id} value={p.slug}>
                      {p.title}
                    </option>
                  ))}
                </select>
              </div>
            )}

            {/* Program Tasks Switcher (Real tasks in this enrolled internship) */}
            {programTasks.length > 1 && activeTask && (
              <div className="flex items-center gap-2 bg-surface-container-low px-3 py-1.5 rounded-lg border border-outline-variant/30 min-w-0 w-full sm:w-auto">
                <span className="material-symbols-outlined text-secondary text-[18px] shrink-0">format_list_numbered</span>
                <label htmlFor="taskSwitcher" className="text-label-sm text-secondary font-medium shrink-0">
                  Milestone:
                </label>
                <select
                  id="taskSwitcher"
                  value={activeTask.id}
                  onChange={(e) => {
                    if (isInertia) {
                      window.location.href = `/tasks/${e.target.value}`;
                    }
                  }}
                  className="bg-transparent text-label-sm text-on-surface font-semibold focus:outline-none cursor-pointer flex-1 min-w-0 max-w-full sm:max-w-[160px] truncate"
                >
                  {programTasks.map((t) => (
                    <option key={t.id} value={t.id} disabled={t.status === 'locked'}>
                      Task {t.taskNumber}: {t.title} {t.status === 'locked' ? '🔒 (Locked)' : `(${t.status.replace('_', ' ')})`}
                    </option>
                  ))}
                </select>
              </div>
            )}
          </div>
        </div>
      </div>

      {/* Completion Celebration Banner */}
      {isAllCompleted && (
        <div className="p-4 rounded-2xl bg-evergreen/10 border border-evergreen/30 flex items-center justify-between gap-4 text-on-surface flex-wrap sm:flex-nowrap">
          <div className="flex items-center gap-3">
            <div className="w-10 h-10 rounded-full bg-evergreen text-white flex items-center justify-center shrink-0 font-bold shadow-xs">
              <span className="material-symbols-outlined text-[22px]">military_tech</span>
            </div>
            <div>
              <span className="font-bold text-label-lg text-evergreen block">
                Milestone Curriculum Completed!
              </span>
              <span className="text-body-sm text-on-surface-variant">
                You have received mentor approval for all required deliverables in {activeProgram?.title}. Your official certificate is ready.
              </span>
            </div>
          </div>
          <Link
            href="/certificates"
            className="px-5 py-2.5 bg-evergreen text-white rounded-xl text-xs font-bold hover:opacity-90 shrink-0 transition-opacity flex items-center gap-1.5 shadow-xs"
          >
            <span>View Certificate</span>
            <span className="material-symbols-outlined text-[16px]">arrow_forward</span>
          </Link>
        </div>
      )}

      {/* Status Notifications */}
      {submittedNotice && (
        <div className="p-4 rounded-xl bg-primary-fixed text-on-primary-fixed-variant flex items-center justify-between border border-primary/20">
          <div className="flex items-center gap-2.5">
            <span className="material-symbols-outlined text-[20px] text-primary">check_circle</span>
            <span className="font-label-md text-label-md font-semibold">{submittedNotice}</span>
          </div>
          <button
            type="button"
            onClick={() => setSubmittedNotice(null)}
            className="text-on-primary-fixed-variant hover:opacity-75"
          >
            <span className="material-symbols-outlined text-[18px]">close</span>
          </button>
        </div>
      )}

      {draftNotice && (
        <div className="p-3 rounded-lg bg-surface-container-low text-on-surface border border-outline-variant/40 text-body-sm font-medium flex items-center gap-2">
          <span className="material-symbols-outlined text-[18px] text-primary">save</span>
          <span>{draftNotice}</span>
        </div>
      )}

      {/* Revision Notice Banner if revision was requested */}
      {existingSubmission?.status === 'revision_requested' && existingSubmission.revisionInstructions && (
        <div className="p-4 rounded-xl bg-tertiary-fixed/30 border border-tertiary/40 flex flex-col gap-1.5 text-on-surface">
          <div className="flex items-center gap-2 text-on-tertiary-fixed font-bold text-label-md">
            <span className="material-symbols-outlined text-[20px]">warning</span>
            <span>Revision Requested by Mentor:</span>
          </div>
          <p className="text-body-sm leading-relaxed pl-7">
            {existingSubmission.revisionInstructions}
          </p>
        </div>
      )}

      {/* Empty State when Program has no tasks */}
      {!activeTask || programTasks.length === 0 ? (
        <div className="bg-surface-container-lowest rounded-2xl p-10 border border-outline-variant/30 text-center flex flex-col items-center justify-center max-w-2xl mx-auto my-8 shadow-sm">
          <div className="w-16 h-16 rounded-full bg-secondary-container/50 text-secondary flex items-center justify-center mb-4">
            <span className="material-symbols-outlined text-[32px]">architecture</span>
          </div>
          <h2 className="font-headline-sm text-headline-sm text-on-surface font-bold mb-2">
            {emptyState?.title || 'Curriculum In Preparation'}
          </h2>
          <p className="font-body-md text-body-md text-on-surface-variant max-w-md mb-6 leading-relaxed">
            {emptyState?.message ||
              `The milestone curriculum for ${activeProgram?.title || 'this internship'} is currently being prepared by the mentor team. Check back shortly or continue with another enrolled program.`}
          </p>
          <div className="flex items-center gap-3 flex-wrap justify-center">
            <Link
              href="/my-internships"
              className="px-5 py-2.5 bg-primary text-on-primary rounded-xl font-label-md font-semibold hover:opacity-90 transition-opacity"
            >
              My Internships
            </Link>
            <Link
              href="/explore"
              className="px-5 py-2.5 bg-surface-container-low text-on-surface rounded-xl font-label-md font-semibold hover:bg-surface-container transition-colors border border-outline-variant/30"
            >
              Explore Other Tracks
            </Link>
          </div>
        </div>
      ) : (
        /* 2-Column Responsive Workspace Grid */
        <div className="grid grid-cols-1 lg:grid-cols-12 gap-space-xl items-start">
          {/* Left Column: Brief, Background & Deliverables (7 cols) */}
          <div className="lg:col-span-7 flex flex-col gap-space-lg">
            {/* Card 1: Context & Instructions */}
            <div className="bg-surface-container-lowest rounded-2xl p-6 shadow-sm border border-outline-variant/30 flex flex-col gap-5">
              <div className="flex items-center justify-between pb-3 border-b border-outline-variant/20">
                <span className="font-label-sm text-label-sm text-secondary uppercase font-semibold">
                  Assignment Brief
                </span>
                <span className="font-label-sm text-label-sm text-secondary">
                  Est. Duration: {activeTask.estimatedHours}
                </span>
              </div>

              {/* Background Context */}
              {activeTask.backgroundContext && (
                <div className="flex flex-col gap-2">
                  <h2 className="font-headline-sm text-headline-sm text-on-surface font-semibold">
                    Background Context
                  </h2>
                  <MarkdownContent content={activeTask.backgroundContext} />
                </div>
              )}

              {/* Detailed Instructions */}
              <div className="flex flex-col gap-2">
                <h2 className="font-headline-sm text-headline-sm text-on-surface font-semibold">
                  Instructions
                </h2>
                <MarkdownContent content={activeTask.instructions} />
              </div>

              {/* Expected Deliverables */}
              <div className="flex flex-col gap-3 pt-2">
                <div className="flex items-center justify-between">
                  <h3 className="font-label-lg text-label-lg text-on-surface font-semibold">
                    Expected Deliverables
                  </h3>
                  {submissionConfig?.portfolio_eligible && (
                    <span className="px-2.5 py-0.5 rounded-full bg-primary/10 text-primary text-xs font-bold border border-primary/20 flex items-center gap-1">
                      <span className="material-symbols-outlined text-[14px]">workspace_premium</span>
                      <span>Skill Passport Verified</span>
                    </span>
                  )}
                </div>
                <div className="flex flex-col gap-2.5">
                  {(activeTask.deliverables || ['Completed practical deliverable according to instructions']).map((del: any, idx: number) => {
                    const title = typeof del === 'string' ? del : del.title;
                    const desc = typeof del === 'string' ? '' : del.description;
                    return (
                      <div
                        key={idx}
                        className="p-3.5 rounded-xl bg-surface-container-low border border-outline-variant/20 flex items-start gap-3"
                      >
                        <span className="material-symbols-outlined text-primary text-[20px] mt-0.5 shrink-0">
                          check_circle
                        </span>
                        <div className="flex flex-col">
                          <span className="font-label-md text-label-md text-on-surface font-semibold">
                            {title}
                          </span>
                          {desc && (
                            <span className="font-body-sm text-body-sm text-on-surface-variant">
                              {desc}
                            </span>
                          )}
                        </div>
                      </div>
                    );
                  })}
                </div>
              </div>
            </div>

            {/* Card 2: Downloadable Reference Templates */}
            {submissionConfig?.downloadable_templates && submissionConfig.downloadable_templates.length > 0 && (
              <div className="bg-surface-container-lowest rounded-2xl p-6 shadow-sm border border-outline-variant/30 flex flex-col gap-4">
                <div className="flex items-center justify-between pb-3 border-b border-outline-variant/20">
                  <div className="flex items-center gap-2">
                    <span className="material-symbols-outlined text-primary text-[20px]">download</span>
                    <span className="font-headline-sm text-headline-sm text-on-surface font-semibold">
                      Downloadable Reference Templates
                    </span>
                  </div>
                  <span className="font-label-sm text-label-sm text-secondary">Starter Assets</span>
                </div>
                <div className="grid grid-cols-1 sm:grid-cols-2 gap-3">
                  {submissionConfig.downloadable_templates.map((tpl: any, idx: number) => (
                    <a
                      key={idx}
                      href={`/tasks/templates/${tpl.filename}`}
                      download
                      className="p-3.5 rounded-xl bg-surface-container-low border border-outline-variant/20 hover:border-primary/40 hover:bg-surface-container transition-all flex items-center justify-between gap-3 group"
                    >
                      <div className="flex items-center gap-3 min-w-0">
                        <div className="w-9 h-9 rounded-lg bg-primary/10 flex items-center justify-center text-primary shrink-0 group-hover:bg-primary group-hover:text-on-primary transition-colors">
                          <span className="material-symbols-outlined text-[20px]">description</span>
                        </div>
                        <div className="flex flex-col min-w-0">
                          <span className="font-label-md text-label-md text-on-surface font-semibold truncate">
                            {tpl.title}
                          </span>
                          <span className="font-body-sm text-xs text-on-surface-variant font-mono">
                            {tpl.filename} • {tpl.size}
                          </span>
                        </div>
                      </div>
                      <span className="material-symbols-outlined text-secondary group-hover:text-primary text-[20px] shrink-0">
                        download
                      </span>
                    </a>
                  ))}
                </div>
              </div>
            )}

            {/* Card 3: Learning Resources & Guides */}
            {submissionConfig?.learning_resources && submissionConfig.learning_resources.length > 0 && (
              <div className="bg-surface-container-lowest rounded-2xl p-6 shadow-sm border border-outline-variant/30 flex flex-col gap-4">
                <div className="flex items-center justify-between pb-3 border-b border-outline-variant/20">
                  <div className="flex items-center gap-2">
                    <span className="material-symbols-outlined text-secondary text-[20px]">menu_book</span>
                    <span className="font-headline-sm text-headline-sm text-on-surface font-semibold">
                      Learning Resources & Guidance
                    </span>
                  </div>
                  <span className="font-label-sm text-label-sm text-secondary">Recommended Reading</span>
                </div>
                <div className="flex flex-col gap-2.5">
                  {submissionConfig.learning_resources.map((res: any, idx: number) => (
                    <a
                      key={idx}
                      href={res.url}
                      target="_blank"
                      rel="noopener noreferrer"
                      className="p-3 rounded-xl bg-surface-container-low border border-outline-variant/20 hover:border-primary/30 hover:bg-surface-container transition-all flex items-center justify-between gap-3 text-on-surface group"
                    >
                      <div className="flex items-center gap-2.5 min-w-0">
                        <span className="material-symbols-outlined text-secondary group-hover:text-primary text-[18px]">
                          open_in_new
                        </span>
                        <span className="font-label-md text-label-md font-semibold truncate group-hover:text-primary transition-colors">
                          {res.title}
                        </span>
                      </div>
                      <span className="px-2 py-0.5 rounded text-[11px] font-bold uppercase tracking-wider bg-surface-container-high text-on-surface-variant shrink-0">
                        {res.type || 'guide'}
                      </span>
                    </a>
                  ))}
                </div>
              </div>
            )}

            {/* Card 4: Evaluation Rubric */}
            <div className="bg-surface-container-lowest rounded-2xl p-6 shadow-sm border border-outline-variant/30 flex flex-col gap-4">
              <div className="flex items-center justify-between pb-3 border-b border-outline-variant/20 flex-wrap gap-2">
                <div className="flex items-center gap-2">
                  <span className="material-symbols-outlined text-primary text-[20px]">grading</span>
                  <span className="font-headline-sm text-headline-sm text-on-surface font-semibold">
                    Evaluation Rubric
                  </span>
                </div>
                <div className="flex items-center gap-2">
                  <span className="px-2.5 py-1 rounded-full bg-evergreen/10 text-evergreen font-label-sm text-label-sm font-bold border border-evergreen/20">
                    Passing Score: {submissionConfig?.passing_score ?? 60} / {(activeTask.rubric || []).reduce((acc: number, curr: any) => acc + (Number(curr.points || curr.maxScore || 5)), 0) || 100} marks
                  </span>
                </div>
              </div>

              <div className="flex flex-col gap-3">
                {(activeTask.rubric || [
                  { id: '1', title: 'Requirements & Completeness', description: 'Meets all core criteria', maxScore: 5 },
                  { id: '2', title: 'Technical Execution & Accuracy', description: 'Correct syntax and methodologies', maxScore: 5 },
                  { id: '3', title: 'Documentation & Structure', description: 'Clean presentation and clarity', maxScore: 5 },
                ]).map((crit: any, idx: number) => {
                  const title = crit.title || crit.criterion;
                  const score = crit.maxScore || crit.points || 5;
                  return (
                    <div
                      key={idx}
                      className="flex flex-col sm:flex-row sm:items-center justify-between p-3.5 rounded-xl bg-surface-container-low border border-outline-variant/20 gap-2"
                    >
                      <div className="flex flex-col">
                        <span className="font-label-md text-label-md text-on-surface font-semibold">
                          {title}
                        </span>
                        {crit.description && (
                          <span className="font-body-sm text-body-sm text-on-surface-variant">
                            {crit.description}
                          </span>
                        )}
                      </div>
                      <span className="px-3 py-1 rounded-full bg-surface-container-high text-on-surface font-label-md text-label-md font-bold self-start sm:self-center shrink-0">
                        {score} pts
                      </span>
                    </div>
                  );
                })}
              </div>
            </div>
          </div>

          {/* Right Column: Dynamic Submission Handler or Status Card (5 cols) */}
          <div className="lg:col-span-5 flex flex-col gap-space-lg">
            {activeTask.isLocked || activeTask.status === 'locked' ? (
              <div className="bg-surface-container-lowest rounded-2xl p-8 shadow-sm border border-outline-variant/30 flex flex-col gap-5 items-center text-center">
                <div className="w-14 h-14 rounded-full bg-surface-container flex items-center justify-center text-outline">
                  <span className="material-symbols-outlined text-[32px]">lock</span>
                </div>
                <div className="flex flex-col gap-1.5">
                  <h3 className="font-headline-sm text-headline-sm text-on-surface font-bold">
                    Milestone Locked
                  </h3>
                  <p className="font-body-md text-body-md text-on-surface-variant max-w-sm">
                    Milestone {activeTask.taskNumber} unlocks automatically once your technical mentor reviews and approves preceding milestones.
                  </p>
                </div>
                <Link
                  href={activeProgram ? `/internships/${activeProgram.slug}` : '/my-internships'}
                  className="px-5 py-2.5 bg-primary text-on-primary rounded-xl font-label-md text-label-md font-semibold hover:opacity-90 transition-opacity"
                >
                  View Program Roadmap
                </Link>
              </div>
            ) : existingSubmission?.status === 'approved' ? (
              <div className="bg-surface-container-lowest rounded-2xl p-6 shadow-sm border border-evergreen/30 flex flex-col gap-5">
                <div className="flex items-center justify-between pb-3 border-b border-outline-variant/20">
                  <div className="flex items-center gap-2 text-evergreen">
                    <span className="material-symbols-outlined text-[24px]">verified</span>
                    <span className="font-headline-sm text-headline-sm font-bold">
                      Milestone Approved
                    </span>
                  </div>
                  <span className="px-3 py-1 rounded-full bg-evergreen/10 text-evergreen font-label-sm text-label-sm font-bold">
                    Complete
                  </span>
                </div>

                <div className="bg-surface-container-low rounded-xl p-4 flex flex-col gap-3 border border-outline-variant/20">
                  <div className="flex justify-between items-center text-body-sm">
                    <span className="text-secondary font-medium">Evaluation Status:</span>
                    <span className="font-bold text-evergreen">Approved by Mentor</span>
                  </div>
                  {existingSubmission.score !== undefined && existingSubmission.score !== null && (
                    <div className="flex justify-between items-center text-body-sm">
                      <span className="text-secondary font-medium">Evaluation Score:</span>
                      <span className="font-bold text-on-surface">{existingSubmission.score}%</span>
                    </div>
                  )}
                  {existingSubmission.reviewedAt && (
                    <div className="flex justify-between items-center text-body-sm">
                      <span className="text-secondary font-medium">Approved Date:</span>
                      <span className="text-on-surface">{existingSubmission.reviewedAt}</span>
                    </div>
                  )}
                  {existingSubmission.reviewerName && (
                    <div className="flex justify-between items-center text-body-sm">
                      <span className="text-secondary font-medium">Evaluator:</span>
                      <span className="text-on-surface">{existingSubmission.reviewerName}</span>
                    </div>
                  )}
                </div>

                {existingSubmission.generalNotes && (
                  <div className="flex flex-col gap-1.5 bg-primary-container/10 p-4 rounded-xl border border-primary/20">
                    <span className="text-label-sm font-bold text-primary flex items-center gap-1.5">
                      <span className="material-symbols-outlined text-[16px]">comment</span>
                      Mentor Feedback:
                    </span>
                    <p className="text-body-sm text-on-surface leading-relaxed">
                      {existingSubmission.generalNotes}
                    </p>
                  </div>
                )}

                <div className="p-3 bg-surface-container-low rounded-xl text-center text-xs text-secondary border border-outline-variant/20 flex items-center justify-center gap-1.5">
                  <span className="material-symbols-outlined text-[16px] text-evergreen">lock</span>
                  <span>Milestone finalized. Resubmission is permanently disabled.</span>
                </div>

                {/* Next Milestone Action if available */}
                {(() => {
                  const currentIndex = programTasks.findIndex((t) => t.id === activeTask.id);
                  const nextTask = currentIndex >= 0 && currentIndex < programTasks.length - 1 ? programTasks[currentIndex + 1] : null;
                  if (nextTask) {
                    return (
                      <Link
                        href={`/tasks/${nextTask.id}`}
                        className="w-full py-3 bg-primary text-on-primary rounded-xl font-label-lg font-bold text-center hover:opacity-95 transition-opacity flex items-center justify-center gap-2 shadow-sm"
                      >
                        <span>Proceed to Task {nextTask.taskNumber}: {nextTask.title}</span>
                        <span className="material-symbols-outlined text-[20px]">arrow_forward</span>
                      </Link>
                    );
                  }
                  return (
                    <Link
                      href="/certificates"
                      className="w-full py-3 bg-primary text-on-primary rounded-xl font-label-lg font-bold text-center hover:opacity-95 transition-opacity flex items-center justify-center gap-2 shadow-sm"
                    >
                      <span>View Certificates</span>
                      <span className="material-symbols-outlined text-[20px]">military_tech</span>
                    </Link>
                  );
                })()}
              </div>
            ) : existingSubmission && (existingSubmission.status === 'submitted' || existingSubmission.status === 'under_review') ? (
              <div className="bg-surface-container-lowest rounded-2xl p-6 shadow-sm border border-outline-variant/30 flex flex-col gap-5">
                <div className="flex items-center justify-between pb-3 border-b border-outline-variant/20">
                  <div className="flex items-center gap-2 text-tertiary">
                    <span className="material-symbols-outlined text-[24px]">pending_actions</span>
                    <span className="font-headline-sm text-headline-sm font-bold">
                      Awaiting Evaluation
                    </span>
                  </div>
                  <span className="px-3 py-1 rounded-full bg-tertiary-fixed text-on-tertiary-fixed font-label-sm text-label-sm font-bold">
                    {existingSubmission.status === 'under_review' ? 'Under Review' : 'Submitted'}
                  </span>
                </div>

                <div className="bg-surface-container-low rounded-xl p-4 flex flex-col gap-3 border border-outline-variant/20">
                  <div className="flex justify-between items-center text-body-sm">
                    <span className="text-secondary font-medium">Submitted:</span>
                    <span className="font-semibold text-on-surface">{existingSubmission.submittedAt}</span>
                  </div>
                  <div className="flex justify-between items-center text-body-sm">
                    <span className="text-secondary font-medium">Queue Status:</span>
                    <span className="font-semibold text-tertiary">In Mentor Review Queue</span>
                  </div>
                  {existingSubmission.payload?.fileName && (
                    <div className="flex justify-between items-center text-body-sm">
                      <span className="text-secondary font-medium">Deliverable:</span>
                      <span className="font-mono text-xs text-primary font-semibold truncate max-w-[200px]">
                        {existingSubmission.payload.fileName}
                      </span>
                    </div>
                  )}
                  {existingSubmission.payload?.repoUrl && (
                    <div className="flex justify-between items-center text-body-sm">
                      <span className="text-secondary font-medium">GitHub Repo:</span>
                      <span className="font-mono text-xs text-primary font-semibold truncate max-w-[200px]">
                        {existingSubmission.payload.repoUrl}
                      </span>
                    </div>
                  )}
                </div>

                <div className="p-3.5 bg-tertiary-fixed/20 text-on-tertiary-fixed-variant rounded-xl text-body-sm leading-relaxed border border-tertiary/30">
                  Your deliverable has been safely received. The submission form is locked while technical mentors review your work. You will be notified as soon as feedback is posted.
                </div>

                <Link
                  href={`/submissions/${existingSubmission.id}`}
                  className="w-full py-2.5 rounded-xl border border-outline-variant/40 hover:bg-surface-container-low font-label-md text-label-md text-center text-on-surface font-semibold transition-colors flex items-center justify-center gap-2"
                >
                  <span className="material-symbols-outlined text-[18px]">visibility</span>
                  <span>View Submission & Feedback</span>
                </Link>
              </div>
            ) : (
              /* Unlocked: initial attempt or revision_requested */
              <div className="bg-surface-container-lowest rounded-2xl p-6 shadow-sm border border-outline-variant/30 flex flex-col gap-5">
                <div className="flex items-center justify-between pb-3 border-b border-outline-variant/20">
                  <div className="flex items-center gap-2">
                    <span className="material-symbols-outlined text-primary text-[20px]">send</span>
                    <span className="font-headline-sm text-headline-sm text-on-surface font-semibold">
                      {existingSubmission?.status === 'revision_requested' ? 'Resubmit Deliverable' : 'Submit Work'}
                    </span>
                  </div>
                  <span className="font-label-sm text-label-sm text-secondary uppercase font-semibold">
                    {activeTask.submissionType.replace('_', ' ')}
                  </span>
                </div>

                {existingSubmission?.status === 'revision_requested' && (
                  <div className="p-3 bg-tertiary-fixed/30 border border-tertiary/50 rounded-xl text-xs font-semibold text-on-tertiary-fixed flex items-center gap-2">
                    <span className="material-symbols-outlined text-[18px]">edit_document</span>
                    <span>Revision mode: upload or revise your work per the mentor instructions above.</span>
                  </div>
                )}

                {/* Modern Universal Flexible Submission Handler */}
                {activeTask.submissionConfig ? (
                  <SubmissionFormUniversal
                    submissionType={activeTask.submissionType}
                    submissionConfig={submissionConfig}
                    initialPayload={existingSubmission?.payload}
                    isRevision={existingSubmission?.status === 'revision_requested'}
                    revisionInstructions={existingSubmission?.revisionInstructions || existingSubmission?.generalNotes}
                    onSubmit={(data) => handleSubmit(data)}
                    onSaveDraft={handleSaveDraft}
                  />
                ) : (
                  <>
                    {activeTask.submissionType === 'github_url' && (
                      <SubmissionFormGithub
                        initialRepoUrl="https://github.com/username/internproven-project"
                        onSubmit={(data) => handleSubmit({ ...data, repoUrl: data.repoUrl, commitNotes: data.explanation })}
                        onSaveDraft={handleSaveDraft}
                      />
                    )}

                    {activeTask.submissionType === 'code' && (
                      <SubmissionFormCode
                        language="python"
                        onSubmit={(data) => handleSubmit({ ...data, code: data.notes, language: data.language || 'python' })}
                        onSaveDraft={handleSaveDraft}
                      />
                    )}

                    {activeTask.submissionType === 'cybersecurity_report' && (
                      <SubmissionFormCyber
                        scopeNotice="Strictly authorized test environment: 10.10.14.0/24 only."
                        evidenceChecklist={[
                          'Port scan log attached',
                          'Service version enumeration table',
                          'CVE cross-references included',
                          'Remediation steps drafted',
                        ]}
                        onSubmit={(data) => handleSubmit({ ...data, reportFileName: data.reportFileName, executiveSummary: data.notes, notes: data.notes })}
                        onSaveDraft={handleSaveDraft}
                      />
                    )}

                    {activeTask.submissionType === 'spreadsheet' && (
                      <SubmissionFormSpreadsheet
                        requiredSheets={['Assumptions', 'Income Statement', 'Balance Sheet', 'Cash Flow', 'Ratios']}
                        onSubmit={(data) => handleSubmit({ ...data, fileName: data.fileName, summary: data.notes, notes: data.notes })}
                        onSaveDraft={handleSaveDraft}
                      />
                    )}

                    {activeTask.submissionType === 'written_answer' && (
                      <SubmissionFormWritten
                        minWords={200}
                        maxWords={1500}
                        onSubmit={(data) => handleSubmit({ ...data, content: data.writtenContent, answerText: data.writtenContent, wordCount: data.writtenContent.split(/\s+/).filter(Boolean).length })}
                        onSaveDraft={handleSaveDraft}
                      />
                    )}

                    {activeTask.submissionType === 'file_upload' && (
                      <SubmissionFormFile
                        allowedFormats={['.pdf', '.docx', '.xlsx', '.zip', '.txt', '.png', '.jpg', '.jpeg']}
                        maxSizeMB={15}
                        onSubmit={(data) => handleSubmit(data)}
                        onSaveDraft={handleSaveDraft}
                      />
                    )}
                  </>
                )}
              </div>
            )}
          </div>
        </div>
      )}
    </div>
  );
};

export default TaskWorkspacePage;
