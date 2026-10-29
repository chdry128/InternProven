import React, { useState } from 'react';
import { router, Link } from '@inertiajs/react';
import { mockTasks } from '../../data/mock-tasks';
import { mockInternships } from '../../data/mock-internships';
import { InternshipTask } from '../../types/task';
import { SubmissionFormGithub } from '../../components/tasks/submission-form-github';
import { SubmissionFormCode } from '../../components/tasks/submission-form-code';
import { SubmissionFormCyber } from '../../components/tasks/submission-form-cyber';
import { SubmissionFormSpreadsheet } from '../../components/tasks/submission-form-spreadsheet';
import { SubmissionFormWritten } from '../../components/tasks/submission-form-written';
import { SubmissionFormFile } from '../../components/tasks/submission-form-file';
import { navigateTo } from '../../lib/navigation';

export interface TaskWorkspacePageProps {
  activeTask?: InternshipTask;
  activeProgram?: { id: string; slug: string; title: string; discipline: string; totalTasks?: number };
  programTasks?: Array<any>;
  existingSubmission?: { id: string; status: string; payload: any; submittedAt: string; generalNotes?: string; revisionInstructions?: string } | null;
  isReadOnlyPreview?: boolean;
  onNavigate?: (path: string, slug?: string) => void;
}

export const TaskWorkspacePage: React.FC<TaskWorkspacePageProps> = ({
  activeTask: propActiveTask,
  activeProgram: propActiveProgram,
  programTasks: propProgramTasks,
  existingSubmission,
  isReadOnlyPreview = false,
  onNavigate,
}) => {
  const nav = onNavigate || navigateTo;
  const [draftNotice, setDraftNotice] = useState<string | null>(null);
  const [submittedNotice, setSubmittedNotice] = useState<string | null>(null);

  const isInertia = typeof document !== 'undefined' && !!document.getElementById('app')?.hasAttribute('data-page');

  // Active task object
  const activeTask: InternshipTask = propActiveTask || mockTasks[0];

  // Associated program
  const activeProgram =
    propActiveProgram ||
    mockInternships.find((p) => p.id === activeTask.programId) ||
    mockInternships[0];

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

    if (isInertia) {
      router.post(`/tasks/${activeTask.id}/submit`, { payload: data } as any, {
        preserveScroll: true,
        onSuccess: () => {
          setSubmittedNotice(
            `Task submitted successfully! Your deliverable has been saved and queued for mentor review.`
          );
        },
      });
    } else {
      setSubmittedNotice(
        `Task submitted successfully! Your submission has been queued for mentor review.`
      );
    }
  };

  return (
    <div className="flex flex-col w-full gap-space-lg pb-12">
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
      <div className="flex flex-col gap-2">
        <nav className="flex items-center gap-1.5 font-label-md text-label-md text-on-surface-variant flex-wrap">
          <button
            type="button"
            onClick={() => nav('my_internships')}
            className="hover:text-primary transition-colors cursor-pointer"
          >
            My internships
          </button>
          <span>/</span>
          <button
            type="button"
            onClick={() => nav('internship_detail', activeProgram.slug)}
            className="hover:text-primary transition-colors cursor-pointer"
          >
            {activeProgram.title}
          </button>
          <span>/</span>
          <span className="text-on-surface font-label-lg font-semibold">
            Task {activeTask.taskNumber}
          </span>
        </nav>

        <div className="flex flex-wrap items-center justify-between gap-4 mt-1">
          <div className="flex flex-wrap items-center gap-3">
            <h1 className="font-headline-lg text-headline-lg text-on-surface tracking-tight font-bold">
              {activeTask.title}
            </h1>
            <span
              className={`inline-flex items-center px-3 py-1 rounded-full font-label-sm text-label-sm font-semibold ${
                existingSubmission?.status === 'approved'
                  ? 'bg-primary-fixed text-primary'
                  : existingSubmission?.status === 'revision_requested'
                  ? 'bg-tertiary-fixed text-tertiary'
                  : existingSubmission
                  ? 'bg-surface-container text-on-surface-variant'
                  : 'bg-secondary-container text-on-secondary-fixed-variant'
              }`}
            >
              {existingSubmission ? `Status: ${existingSubmission.status.replace('_', ' ')}` : 'In progress'}
            </span>
          </div>

          {/* Program Tasks Switcher (Real tasks in this enrolled internship) */}
          {programTasks.length > 1 && (
            <div className="flex items-center gap-2 bg-surface-container-low px-3 py-1.5 rounded-lg border border-outline-variant/30">
              <span className="material-symbols-outlined text-secondary text-[18px]">format_list_numbered</span>
              <label htmlFor="taskSwitcher" className="text-label-sm text-secondary font-medium">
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
                className="bg-transparent text-label-sm text-on-surface font-semibold focus:outline-none cursor-pointer"
              >
                {programTasks.map((t) => (
                  <option key={t.id} value={t.id}>
                    Task {t.taskNumber}: {t.title} ({t.status})
                  </option>
                ))}
              </select>
            </div>
          )}
        </div>
      </div>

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

      {/* 2-Column Responsive Workspace Grid */}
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
                <p className="font-body-md text-body-md text-on-surface-variant leading-relaxed">
                  {activeTask.backgroundContext}
                </p>
              </div>
            )}

            {/* Detailed Instructions */}
            <div className="flex flex-col gap-2">
              <h2 className="font-headline-sm text-headline-sm text-on-surface font-semibold">
                Instructions
              </h2>
              <div className="font-body-md text-body-md text-on-surface-variant leading-relaxed whitespace-pre-line">
                {activeTask.instructions}
              </div>
            </div>

            {/* Expected Deliverables */}
            <div className="flex flex-col gap-3 pt-2">
              <h3 className="font-label-lg text-label-lg text-on-surface font-semibold">
                Expected Deliverables
              </h3>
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

          {/* Card 2: Evaluation Rubric */}
          <div className="bg-surface-container-lowest rounded-2xl p-6 shadow-sm border border-outline-variant/30 flex flex-col gap-4">
            <div className="flex items-center justify-between pb-3 border-b border-outline-variant/20">
              <div className="flex items-center gap-2">
                <span className="material-symbols-outlined text-primary text-[20px]">grading</span>
                <span className="font-headline-sm text-headline-sm text-on-surface font-semibold">
                  Evaluation Rubric
                </span>
              </div>
              <span className="font-label-sm text-label-sm text-secondary">
                Evaluator Standard
              </span>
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

        {/* Right Column: Dynamic Submission Handler (5 cols) */}
        <div className="lg:col-span-5 flex flex-col gap-space-lg">
          <div className="bg-surface-container-lowest rounded-2xl p-6 shadow-sm border border-outline-variant/30 flex flex-col gap-5">
            <div className="flex items-center justify-between pb-3 border-b border-outline-variant/20">
              <div className="flex items-center gap-2">
                <span className="material-symbols-outlined text-primary text-[20px]">send</span>
                <span className="font-headline-sm text-headline-sm text-on-surface font-semibold">
                  Submit Work
                </span>
              </div>
              <span className="font-label-sm text-label-sm text-secondary uppercase font-semibold">
                {activeTask.submissionType.replace('_', ' ')}
              </span>
            </div>

            {/* Render submission form according to discriminated submissionType */}
            {activeTask.submissionType === 'github_url' && (
              <SubmissionFormGithub
                initialRepoUrl="https://github.com/username/pathway-project"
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
                allowedFormats={['.pdf', '.docx', '.xlsx', '.zip']}
                maxSizeMB={15}
                onSubmit={(data) => handleSubmit({ ...data, fileName: data.fileName, fileSize: data.fileSize, notes: data.notes })}
                onSaveDraft={handleSaveDraft}
              />
            )}
          </div>
        </div>
      </div>
    </div>
  );
};

export default TaskWorkspacePage;
