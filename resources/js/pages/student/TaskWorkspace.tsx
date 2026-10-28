import { navigateTo } from '../../lib/navigation';
import React, { useState } from 'react';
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
  onNavigate?: (path: string, slug?: string) => void;
}

export const TaskWorkspacePage: React.FC<TaskWorkspacePageProps> = ({
  taskId = 'task_fe_06',
  onNavigate,
}) => {
  const nav = onNavigate || navigateTo;
  const [selectedTaskId, setSelectedTaskId] = useState<string>(taskId);
  const [runStatus, setRunStatus] = useState<'idle' | 'running' | 'passed'>('idle');
  const [draftNotice, setDraftNotice] = useState<string | null>(null);
  const [submittedNotice, setSubmittedNotice] = useState<string | null>(null);

  // Active task object
  const activeTask: InternshipTask =
    mockTasks.find((t) => t.id === selectedTaskId) || mockTasks[0];

  // Associated program
  const activeProgram =
    mockInternships.find((p) => p.id === activeTask.programId) || mockInternships[0];

  // Handle mock code preview run
  const handleRunPreview = () => {
    setRunStatus('running');
    setTimeout(() => {
      setRunStatus('passed');
      setTimeout(() => setRunStatus('idle'), 3000);
    }, 1000);
  };

  const handleSaveDraft = () => {
    setDraftNotice('Draft saved locally at ' + new Date().toLocaleTimeString());
    setTimeout(() => setDraftNotice(null), 3000);
  };

  const handleSubmit = (data: unknown) => {
    console.log('Mock submission data:', data);
    setSubmittedNotice(
      `Task submitted successfully! Your submission has been queued for mentor review.`
    );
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
              In progress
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
              <option value="task_acc_02">Finance: 3-Statement Model (Spreadsheet)</option>
              <option value="task_mkt_02">Marketing: Technical SEO (Written)</option>
            </select>
          </div>
        </div>

        {/* Meta badges row */}
        <div className="flex flex-wrap items-center gap-4 text-on-surface-variant font-body-sm text-body-sm mt-1">
          <div className="flex items-center gap-1.5">
            <span className="material-symbols-outlined text-[18px] text-secondary">terminal</span>
            <span>
              {activeTask.submissionType === 'github_url'
                ? 'GitHub / Project'
                : activeTask.submissionType === 'code'
                ? 'Code / Sandbox'
                : activeTask.submissionType === 'cybersecurity_report'
                ? 'Security Lab / Report'
                : activeTask.submissionType === 'spreadsheet'
                ? 'Spreadsheet / Workbook'
                : 'Written Report / Analysis'}
            </span>
          </div>
          <span className="text-outline-variant">·</span>
          <div className="flex items-center gap-1.5">
            <span className="material-symbols-outlined text-[18px] text-secondary">schedule</span>
            <span>{activeTask.estimatedHours}</span>
          </div>
          <span className="text-outline-variant">·</span>
          <div className="flex items-center gap-1.5 text-primary font-label-md font-semibold">
            <span className="material-symbols-outlined text-[18px]">calendar_today</span>
            <span>
              Due {activeTask.dueDate || 'Nov 2'} ({activeTask.dueInDays || 4} days left)
            </span>
          </div>
        </div>
      </div>

      {/* Submission Success Notice */}
      {submittedNotice && (
        <div className="p-4 rounded-xl bg-primary-fixed text-on-primary-fixed border border-primary/30 flex items-center justify-between shadow-sm">
          <div className="flex items-center gap-3">
            <span className="material-symbols-outlined text-[24px]">verified</span>
            <span className="font-label-md text-label-md font-semibold">{submittedNotice}</span>
          </div>
          <button
            type="button"
            onClick={() => nav('my_submissions')}
            className="px-3 py-1.5 rounded-lg bg-surface-container-lowest text-on-surface font-label-sm text-label-sm hover:bg-surface-container-low transition-colors font-semibold"
          >
            View in Submissions
          </button>
        </div>
      )}

      {/* Draft Save Notice */}
      {draftNotice && (
        <div className="p-3 rounded-lg bg-surface-container-low border border-primary/20 text-on-surface flex items-center gap-2">
          <span className="material-symbols-outlined text-primary text-[18px]">check_circle</span>
          <span className="text-body-sm font-medium">{draftNotice}</span>
        </div>
      )}

      {/* Workspace Grid Layout: Left 60%, Right 40% */}
      <div className="grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-start">
        {/* Left Column: Content & Centerpiece Sandbox (7 of 12 ~ 58-60%) */}
        <div className="lg:col-span-7 flex flex-col gap-space-lg">
          {/* Primary Brief Card */}
          <div className="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm border border-outline-variant/30 flex flex-col gap-space-md">
            {/* Objective */}
            <div className="flex flex-col gap-1.5">
              <h2 className="font-headline-sm text-headline-sm text-on-surface font-semibold">
                Objective
              </h2>
              <p className="font-body-md text-body-md text-on-surface-variant leading-relaxed">
                {activeTask.instructions}
              </p>
            </div>

            <div className="h-[1px] w-full bg-surface-container" />

            {/* Deliverables Checklist */}
            <div className="flex flex-col gap-2.5">
              <h2 className="font-headline-sm text-headline-sm text-on-surface font-semibold">
                Deliverables & Acceptance Criteria
              </h2>
              <ul className="flex flex-col gap-2 font-body-md text-body-md text-on-surface-variant list-none pl-0">
                {activeTask.deliverables.map((deliv, idx) => (
                  <li key={deliv.id} className="flex items-start gap-2.5">
                    <span className="font-label-lg text-primary text-label-md mt-0.5 font-bold">
                      {idx + 1}.
                    </span>
                    <div className="flex flex-col">
                      <span className="font-semibold text-on-surface">{deliv.title}</span>
                      <span className="text-body-sm text-secondary">{deliv.description}</span>
                    </div>
                  </li>
                ))}
              </ul>
            </div>

            <div className="h-[1px] w-full bg-surface-container" />

            {/* Grading Rubric */}
            <div className="flex flex-col gap-3">
              <div className="flex items-center justify-between">
                <h2 className="font-headline-sm text-headline-sm text-on-surface font-semibold">
                  Grading Rubric
                </h2>
                <span className="font-label-sm text-label-sm text-secondary uppercase tracking-wider font-semibold">
                  Total: 100%
                </span>
              </div>

              <div className="flex flex-col rounded-lg bg-surface-container-low/60 border border-outline-variant/30 overflow-hidden">
                {activeTask.rubric.map((item, idx) => (
                  <React.Fragment key={item.id}>
                    {idx > 0 && <div className="h-[1px] bg-surface-container" />}
                    <div className="flex items-center justify-between px-4 py-3 bg-surface-container-low">
                      <div className="flex items-center gap-2">
                        <span className="material-symbols-outlined text-[18px] text-primary">
                          check_circle
                        </span>
                        <div className="flex flex-col">
                          <span className="font-label-md text-label-md text-on-surface font-medium">
                            {item.title}
                          </span>
                          <span className="text-[12px] text-secondary">{item.description}</span>
                        </div>
                      </div>
                      <span className="font-label-md text-label-md text-primary font-bold ml-4 shrink-0">
                        {item.maxScore}%
                      </span>
                    </div>
                  </React.Fragment>
                ))}
              </div>
            </div>
          </div>

          {/* Interactive Centerpiece (Dynamic per submission type) */}
          {activeTask.submissionType === 'github_url' || activeTask.submissionType === 'code' ? (
            /* Code / Web Preview Sandbox */
            <div className="bg-surface-container-lowest rounded-xl shadow-sm border border-outline-variant/30 overflow-hidden flex flex-col">
              <div className="bg-inverse-surface text-inverse-on-surface px-4 py-3 flex items-center justify-between">
                <div className="flex items-center gap-2.5">
                  <div className="flex items-center gap-1.5">
                    <div className="w-3 h-3 rounded-full bg-error/80" />
                    <div className="w-3 h-3 rounded-full bg-tertiary-fixed-dim/80" />
                    <div className="w-3 h-3 rounded-full bg-primary-fixed-dim/80" />
                  </div>
                  <span className="font-label-sm text-label-sm text-surface-dim font-mono ml-2">
                    {activeTask.submissionType === 'code' ? 'script.py — code editor' : 'index.html — editor preview'}
                  </span>
                </div>
                <span className="font-label-sm text-label-sm text-surface-variant font-mono">
                  {activeTask.submissionType === 'code' ? 'Python 3.11' : 'HTML · CSS · JS'}
                </span>
              </div>

              <div className="bg-[#0b1c30] p-space-md font-mono text-[13px] leading-relaxed text-[#d1e4ff] overflow-x-auto">
                <div className="flex gap-4">
                  <div className="flex flex-col text-[#4b637e] select-none text-right font-label-sm">
                    <span>01</span>
                    <span>02</span>
                    <span>03</span>
                    <span>04</span>
                    <span>05</span>
                    <span>06</span>
                  </div>
                  <div className="flex flex-col">
                    {activeTask.submissionType === 'code' ? (
                      <>
                        <div>
                          <span className="text-[#8ad6b5]">import</span> pandas{' '}
                          <span className="text-[#8ad6b5]">as</span> pd
                        </div>
                        <div>
                          <span className="text-[#8ad6b5]">import</span> numpy{' '}
                          <span className="text-[#8ad6b5]">as</span> np
                        </div>
                        <div>
                          <span className="text-[#ffd29e]">def</span>{' '}
                          <span className="text-[#ffddb8]">clean_transactions</span>(df):
                        </div>
                        <div className="pl-4">
                          cleaned = df.drop_duplicates(subset=[<span className="text-[#8ad6b5]">'invoice_id'</span>])
                        </div>
                        <div className="pl-4">
                          <span className="text-[#8ad6b5]">return</span> cleaned
                        </div>
                      </>
                    ) : (
                      <>
                        <div>
                          <span className="text-[#8ad6b5]">&lt;section</span>{' '}
                          <span className="text-[#ffd29e]">class</span>=
                          <span className="text-[#ffddb8]">"hero max-w-6xl mx-auto py-16 px-4"</span>
                          <span className="text-[#8ad6b5]">&gt;</span>
                        </div>
                        <div className="pl-4">
                          <span className="text-[#8ad6b5]">&lt;h1</span>{' '}
                          <span className="text-[#ffd29e]">class</span>=
                          <span className="text-[#ffddb8]">"text-headline-lg font-bold"</span>
                          <span className="text-[#8ad6b5]">&gt;</span>Ship your first page
                          <span className="text-[#8ad6b5]">&lt;/h1&gt;</span>
                        </div>
                        <div className="pl-4">
                          <span className="text-[#8ad6b5]">&lt;p</span>{' '}
                          <span className="text-[#ffd29e]">class</span>=
                          <span className="text-[#ffddb8]">"text-body-md text-slate-300"</span>
                          <span className="text-[#8ad6b5]">&gt;</span>Responsive modern layout
                          <span className="text-[#8ad6b5]">&lt;/p&gt;</span>
                        </div>
                        <div className="pl-4">
                          <span className="text-[#8ad6b5]">&lt;button</span>{' '}
                          <span className="text-[#ffd29e]">class</span>=
                          <span className="text-[#ffddb8]">"btn-primary"</span>
                          <span className="text-[#8ad6b5]">&gt;</span>Get started
                          <span className="text-[#8ad6b5]">&lt;/button&gt;</span>
                        </div>
                        <div>
                          <span className="text-[#8ad6b5]">&lt;/section&gt;</span>
                        </div>
                      </>
                    )}
                  </div>
                </div>
              </div>

              {/* Console preview toolbar */}
              <div className="p-3 bg-surface-container-low flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-t border-outline-variant/20">
                <div className="flex items-center gap-2 text-on-surface-variant font-body-sm text-body-sm px-2">
                  <span className="w-2 h-2 rounded-full bg-primary-container animate-pulse" />
                  <span>Console ready — press Run to check output. Running is not submitting.</span>
                </div>
                <button
                  type="button"
                  onClick={handleRunPreview}
                  className="inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-lg bg-surface-container-lowest text-on-surface hover:bg-surface-container font-label-md text-label-md shadow-sm transition-all active:scale-95 cursor-pointer font-semibold border border-outline-variant/30"
                >
                  {runStatus === 'running' ? (
                    <>
                      <span className="material-symbols-outlined text-[18px] animate-spin">
                        progress_activity
                      </span>
                      <span>Compiling...</span>
                    </>
                  ) : runStatus === 'passed' ? (
                    <>
                      <span className="material-symbols-outlined text-[18px] text-primary">
                        check_circle
                      </span>
                      <span>Passed (0 errors)</span>
                    </>
                  ) : (
                    <>
                      <span className="material-symbols-outlined text-[18px] text-primary">
                        play_arrow
                      </span>
                      <span>Run Preview</span>
                    </>
                  )}
                </button>
              </div>
            </div>
          ) : activeTask.submissionType === 'cybersecurity_report' ? (
            /* Cyber Lab Sandbox View */
            <div className="bg-surface-container-lowest rounded-xl shadow-sm border border-outline-variant/30 p-space-lg flex flex-col gap-3">
              <div className="flex items-center gap-2 text-primary font-semibold">
                <span className="material-symbols-outlined">terminal</span>
                <span>Sandbox Target Reconnaissance</span>
              </div>
              <div className="bg-navy-dark text-slate-100 p-4 rounded-lg font-mono text-[13px] leading-relaxed">
                <div>$ nmap -sV -sC -Pn 10.10.14.22</div>
                <div className="text-secondary mt-1">Starting Nmap 7.94 scan at 2026-10-28 22:00 NPT</div>
                <div className="text-primary-fixed mt-1">Nmap scan report for sandbox.pathway.edu.np (10.10.14.22)</div>
                <div>PORT   STATE SERVICE VERSION</div>
                <div>22/tcp open  ssh     OpenSSH 7.2p2 Ubuntu</div>
                <div>80/tcp open  http    Apache httpd 2.4.18 ((Ubuntu))</div>
                <div>8080/tcp open http-proxy Apache Tomcat 8.5.2</div>
              </div>
            </div>
          ) : (
            /* Spreadsheet / Analysis Summary View */
            <div className="bg-surface-container-lowest rounded-xl shadow-sm border border-outline-variant/30 p-space-lg flex flex-col gap-3">
              <div className="flex items-center gap-2 text-primary font-semibold">
                <span className="material-symbols-outlined">table_view</span>
                <span>Model Architecture Preview</span>
              </div>
              <p className="text-body-sm text-secondary">
                Ensure assumptions reflect conservative growth scenarios and dynamic balance sheet reconciliation.
              </p>
            </div>
          )}
        </div>

        {/* Right Column: Submission Panel (5 of 12 ~ 40-42%) */}
        <div className="lg:col-span-5 flex flex-col gap-space-md lg:sticky lg:top-20">
          <div className="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm border border-outline-variant/30 flex flex-col gap-5">
            <div className="flex items-center justify-between">
              <h2 className="font-headline-sm text-headline-sm text-on-surface font-semibold">
                Submit your work
              </h2>
              <span className="flex items-center gap-1 text-primary-container font-label-sm text-label-sm font-semibold">
                <span className="material-symbols-outlined text-[14px]">cloud_done</span>
                <span>Draft saved</span>
              </span>
            </div>

            {/* Dynamic Submission Form based on Discriminated Union */}
            {activeTask.submissionType === 'github_url' && (
              <SubmissionFormGithub
                initialRepoUrl="https://github.com/abhaysharma-tu/pathway-landing-page"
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
                scopeNotice="Strictly authorized lab network 10.10.14.0/24 only. Never scan unauthorized public endpoints."
                evidenceChecklist={[
                  'Nmap or service discovery command output log',
                  'Service version identification table',
                  'CVE cross-reference for outdated daemons',
                  'Executive remediation recommendations',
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

