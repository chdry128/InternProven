import { navigateTo } from '../../lib/navigation';
import React, { useState } from 'react';
import { router } from '@inertiajs/react';
import { mockTasks } from '../../data/mock-tasks';
import { mockInternships } from '../../data/mock-internships';
import { InternshipTask } from '../../types/task';
import { SubmissionFormGithub } from '../../components/tasks/submission-form-github';
import { SubmissionFormCode } from '../../components/tasks/submission-form-code';
import { SubmissionFormCyber } from '../../components/tasks/submission-form-cyber';
import { SubmissionFormSpreadsheet } from '../../components/tasks/submission-form-spreadsheet';
import { SubmissionFormWritten } from '../../components/tasks/submission-form-written';

export interface TaskWorkspacePageProps {
  taskId?: string;
  task?: InternshipTask;
  program?: { id: string; slug: string; title: string; discipline: string };
  allTasks?: Array<Partial<InternshipTask>>;
  existingSubmission?: { id: string; status: string; payload: any; submittedAt: string } | null;
  onNavigate?: (path: string, slug?: string) => void;
}

export const TaskWorkspacePage: React.FC<TaskWorkspacePageProps> = ({
  taskId = 'task_fe_06',
  task: propTask,
  program: propProgram,
  existingSubmission,
  onNavigate,
}) => {
  const nav = onNavigate || navigateTo;
  const [selectedTaskId, setSelectedTaskId] = useState<string>(propTask?.id || taskId);
  const [draftNotice, setDraftNotice] = useState<string | null>(null);
  const [submittedNotice, setSubmittedNotice] = useState<string | null>(null);

  // Active task object
  const activeTask: InternshipTask =
    (selectedTaskId === propTask?.id ? propTask : null) ||
    mockTasks.find((t) => t.id === selectedTaskId) ||
    propTask ||
    mockTasks[0];

  // Associated program
  const activeProgram =
    propProgram ||
    mockInternships.find((p) => p.id === activeTask.programId) ||
    mockInternships[0];

  const handleSaveDraft = () => {
    setDraftNotice('Draft saved locally at ' + new Date().toLocaleTimeString());
    setTimeout(() => setDraftNotice(null), 3000);
  };

  const handleSubmit = (data: any) => {
    const isInertia = typeof document !== 'undefined' && !!document.getElementById('app')?.hasAttribute('data-page');

    if (isInertia) {
      router.post(`/tasks/${activeTask.id}/submit`, { payload: data } as any, {
        preserveScroll: true,
        onSuccess: () => {
          setSubmittedNotice(
            `Task submitted successfully! Your submission has been saved to the database and queued for mentor review.`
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
            <span className="inline-flex items-center px-3 py-1 rounded-full bg-secondary-container text-on-secondary-fixed-variant font-label-sm text-label-sm font-semibold">
              {existingSubmission ? `Status: ${existingSubmission.status}` : 'In progress'}
            </span>
          </div>

          {/* Discipline Task Switcher (Phase 1 interactive showcase) */}
          <div className="flex items-center gap-2 bg-surface-container-low px-3 py-1.5 rounded-lg border border-outline-variant/30">
            <span className="material-symbols-outlined text-secondary text-[18px]">tune</span>
            <label htmlFor="taskSwitcher" className="text-label-sm text-secondary font-medium">
              Demo Discipline:
            </label>
            <select
              id="taskSwitcher"
              value={selectedTaskId}
              onChange={(e) => {
                setSelectedTaskId(e.target.value);
                setSubmittedNotice(null);
                setDraftNotice(null);
              }}
              className="bg-transparent text-label-sm text-on-surface font-semibold focus:outline-none cursor-pointer"
            >
              <option value="task_fe_06">Web Dev: Landing Page (GitHub URL)</option>
              <option value="task_data_01">Data Science: Pandas Cleaning (Code)</option>
              <option value="task_cyber_01">Cybersecurity: Port Scan (Report)</option>
              <option value="task_acc_02">Finance: 3-Statement Model (Excel)</option>
              <option value="task_mkt_02">Marketing: SEO Keyword Audit (Written)</option>
            </select>
          </div>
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
            onClick={() => nav('my_submissions')}
            className="text-primary hover:underline font-label-sm text-label-sm font-bold"
          >
            View in Submissions →
          </button>
        </div>
      )}

      {draftNotice && (
        <div className="p-3.5 rounded-xl bg-surface-container border border-outline-variant/30 text-on-surface flex items-center gap-2">
          <span className="material-symbols-outlined text-[18px] text-secondary">save</span>
          <span className="text-body-sm font-medium">{draftNotice}</span>
        </div>
      )}

      {/* Main Two-Column Layout Grid */}
      <div className="grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-start">
        {/* Left Column: Task Brief, Instructions, Rubric (7 cols) */}
        <div className="lg:col-span-7 flex flex-col gap-space-lg">
          {/* Card 1: Task Instructions */}
          <div className="bg-surface-container-lowest rounded-2xl p-6 shadow-sm border border-outline-variant/30 flex flex-col gap-4">
            <div className="flex items-center justify-between pb-3 border-b border-outline-variant/20">
              <span className="font-label-md text-label-md text-primary uppercase font-bold tracking-wider">
                Assignment Instructions
              </span>
              <span className="font-label-sm text-label-sm text-secondary flex items-center gap-1">
                <span className="material-symbols-outlined text-[16px]">schedule</span>
                Est. {activeTask.estimatedHours}
              </span>
            </div>

            <p className="font-body-md text-body-md text-on-surface leading-relaxed">
              {activeTask.instructions}
            </p>

            {activeTask.backgroundContext && (
              <div className="bg-surface-container-low rounded-xl p-4 text-on-surface-variant font-body-sm text-body-sm border-l-4 border-primary">
                <strong className="block text-on-surface font-semibold mb-1">
                  Why this assignment matters:
                </strong>
                {activeTask.backgroundContext}
              </div>
            )}

            {/* Deliverables Checklist */}
            <div className="flex flex-col gap-2 pt-2">
              <span className="font-label-md text-label-md text-on-surface font-semibold">
                Required Deliverables:
              </span>
              <div className="flex flex-col gap-2">
                {activeTask.deliverables.map((del) => (
                  <div
                    key={del.id}
                    className="flex items-start gap-3 p-3 rounded-xl bg-surface-container-low border border-outline-variant/20"
                  >
                    <span className="material-symbols-outlined text-primary text-[20px] mt-0.5">
                      {del.required ? 'check_circle' : 'radio_button_unchecked'}
                    </span>
                    <div className="flex flex-col">
                      <span className="font-label-md text-label-md text-on-surface font-semibold">
                        {del.title} {del.required && <span className="text-error">*</span>}
                      </span>
                      <span className="font-body-sm text-body-sm text-on-surface-variant">
                        {del.description}
                      </span>
                    </div>
                  </div>
                ))}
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
                Total: 100 Points
              </span>
            </div>

            <div className="flex flex-col gap-3">
              {activeTask.rubric.map((crit) => (
                <div
                  key={crit.id}
                  className="flex flex-col sm:flex-row sm:items-center justify-between p-3.5 rounded-xl bg-surface-container-low border border-outline-variant/20 gap-2"
                >
                  <div className="flex flex-col">
                    <span className="font-label-md text-label-md text-on-surface font-semibold">
                      {crit.title}
                    </span>
                    <span className="font-body-sm text-body-sm text-on-surface-variant">
                      {crit.description}
                    </span>
                  </div>
                  <span className="px-3 py-1 rounded-full bg-surface-container-high text-on-surface font-label-md text-label-md font-bold self-start sm:self-center shrink-0">
                    {crit.maxScore} pts
                  </span>
                </div>
              ))}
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
                onSubmit={handleSubmit}
                onSaveDraft={handleSaveDraft}
              />
            )}

            {activeTask.submissionType === 'code' && (
              <SubmissionFormCode
                language="python"
                onSubmit={handleSubmit}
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
                onSubmit={handleSubmit}
                onSaveDraft={handleSaveDraft}
              />
            )}

            {activeTask.submissionType === 'spreadsheet' && (
              <SubmissionFormSpreadsheet
                requiredSheets={['Assumptions', 'Income Statement', 'Balance Sheet', 'Cash Flow', 'Ratios']}
                onSubmit={handleSubmit}
                onSaveDraft={handleSaveDraft}
              />
            )}

            {activeTask.submissionType === 'written_answer' && (
              <SubmissionFormWritten
                minWords={500}
                maxWords={1500}
                onSubmit={handleSubmit}
                onSaveDraft={handleSaveDraft}
              />
            )}

            {/* Autosave Tracker Footer */}
            <div className="flex items-center justify-center gap-1.5 text-center text-on-surface-variant font-label-sm text-label-sm pt-1">
              <span className="material-symbols-outlined text-[14px] text-primary">history</span>
              <span>Draft autosaved 10 min ago · v3</span>
            </div>
          </div>

          {/* Quick Mentor Tip Card */}
          <div className="bg-surface-container-low rounded-xl p-4 flex items-start gap-3 border border-outline-variant/20">
            <div className="w-8 h-8 rounded-full bg-secondary-container flex items-center justify-center text-on-secondary-fixed-variant shrink-0 mt-0.5">
              <span className="material-symbols-outlined text-[18px]">lightbulb</span>
            </div>
            <div className="flex flex-col gap-0.5">
              <span className="font-label-md text-label-md text-on-surface font-semibold">
                Pro tip from Academic Advisor
              </span>
              <span className="font-body-sm text-body-sm text-on-surface-variant">
                Reviewers check for horizontal scrollbars on iPhone SE screens (375px width). Verify meta
                viewport tags and test all touch targets.
              </span>
            </div>
          </div>
        </div>
      </div>
    </div>
  );
};

export default TaskWorkspacePage;
