import { navigateTo } from '../../lib/navigation';
import React, { useState } from 'react';
import { MarkdownContent } from '../../components/ui/MarkdownContent';

export interface SubmissionDetailAndFeedbackPageProps {
  onNavigate?: (path: string, slug?: string) => void;
  id?: string;
  submission?: any;
}

export const SubmissionDetailAndFeedbackPage: React.FC<SubmissionDetailAndFeedbackPageProps> = ({
  onNavigate,
  submission,
}) => {
  const nav = onNavigate || navigateTo;
  const [showResubmitDropzone, setShowResubmitDropzone] = useState(false);
  const [previewModalOpen, setPreviewModalOpen] = useState(false);
  const [resubmitSuccessNotice, setResubmitSuccessNotice] = useState<string | null>(null);
  const [mentorSyncNotice, setMentorSyncNotice] = useState(false);

  const sub = submission || {
    id: 'SUB-2024-184',
    taskId: 'task_fe_04',
    taskNumber: 4,
    taskTitle: 'SEO audit report',
    programTitle: 'Digital Marketing Internship',
    discipline: 'Marketing & Digital Media',
    submittedAt: 'Oct 22, 4:32 PM · Attempt 2',
    status: 'revision_requested',
    submissionType: 'file_upload',
    submissionPayload: { fileName: 'seo-audit-report.pdf', fileSize: '2.4 MB' },
    feedback: {
      reviewerName: 'Ramesh M.',
      reviewerRole: 'Mentor',
      generalNotes: 'Good structure overall. Please add keyword difficulty scores for your top 10 keywords and fix the missing meta descriptions on pages 4–6. See rubric scores below.',
      rubricScores: [
        { criterion: 'Keyword research & competitive gap', score: 3, maxScore: 5 },
        { criterion: 'On-page technical & tag audit', score: 4, maxScore: 5 },
        { criterion: 'Action plan & prioritized recommendations', score: 2, maxScore: 5 },
      ],
      revisionRequired: true,
      revisionInstructions: 'Add keyword difficulty scores and meta description audit table.',
    },
  };

  const rubricItems = sub.feedback?.rubricScores || [
    { criterion: 'Keyword research & competitive gap', score: 3, maxScore: 5 },
    { criterion: 'On-page technical & tag audit', score: 4, maxScore: 5 },
    { criterion: 'Action plan & prioritized recommendations', score: 2, maxScore: 5 },
  ];

  const totalScore = rubricItems.reduce((acc: number, curr: any) => acc + (Number(curr.score) || 0), 0);
  const maxScore = rubricItems.reduce((acc: number, curr: any) => acc + (Number(curr.maxScore) || 5), 0);

  const isApproved = sub.status === 'approved';
  const isRevisionRequested = sub.status === 'revision_requested';

  const handleMockResubmit = () => {
    setResubmitSuccessNotice('Revision successfully submitted! Your mentor has been notified.');
    setShowResubmitDropzone(false);
  };

  return (
    <div className="flex flex-col w-full pb-12">
      {/* Breadcrumb and Sub-Header Bar */}
      <div className="flex flex-col gap-space-xs pb-space-lg">
        <nav className="flex items-center gap-space-xs text-on-surface-variant font-label-md text-label-md flex-wrap">
          <button
            type="button"
            onClick={() => nav('my_submissions')}
            className="hover:text-on-surface transition-colors cursor-pointer"
          >
            Submissions
          </button>
          <span className="material-symbols-outlined text-outline text-[14px]">chevron_right</span>
          <span className="text-on-surface-variant">{sub.id}</span>
          <span className="material-symbols-outlined text-outline text-[14px]">chevron_right</span>
          <span className="text-on-surface font-semibold">Task {sub.taskNumber}</span>
        </nav>

        {/* Main Title with Status Pill */}
        <div className="flex flex-wrap items-center gap-space-md pt-space-xs">
          <h1 className="font-headline-lg text-headline-lg text-on-surface tracking-tight font-bold">
            Task {sub.taskNumber} — {sub.taskTitle}
          </h1>
          <span
            className={`inline-flex items-center px-3 py-1 rounded-full font-label-sm text-label-sm font-semibold tracking-wide ${
              isApproved
                ? 'bg-primary-fixed text-primary'
                : isRevisionRequested
                ? 'bg-tertiary-fixed text-tertiary'
                : 'bg-surface-container text-on-surface-variant'
            }`}
          >
            {isApproved ? 'Approved' : isRevisionRequested ? 'Revision requested' : 'Under Review'}
          </span>
        </div>

        {/* Metadata Details */}
        <p className="font-body-md text-body-md text-on-surface-variant">
          {sub.programTitle} · <span className="text-on-surface font-medium">{sub.id}</span> · Submitted {sub.submittedAt}
        </p>
      </div>

      {resubmitSuccessNotice && (
        <div className="mb-6 p-4 rounded-xl bg-primary-fixed text-on-primary-fixed border border-primary/30 flex items-center justify-between shadow-sm">
          <div className="flex items-center gap-3">
            <span className="material-symbols-outlined text-[24px]">verified</span>
            <span className="font-label-md text-label-md font-semibold">{resubmitSuccessNotice}</span>
          </div>
          <button
            type="button"
            onClick={() => setResubmitSuccessNotice(null)}
            className="text-on-primary-fixed hover:opacity-75"
          >
            <span className="material-symbols-outlined text-[18px]">close</span>
          </button>
        </div>
      )}

      {/* 2-Column Responsive Workspace Grid */}
      <div className="grid grid-cols-1 lg:grid-cols-12 gap-space-xl items-start">
        {/* Left Column: Submitted Artifacts & Review Feedback (8 cols) */}
        <div className="lg:col-span-8 flex flex-col gap-space-lg">
          {/* Card: What you submitted */}
          <section className="bg-surface-container-lowest rounded-xl shadow-sm border border-outline-variant/30 p-space-lg flex flex-col gap-space-md">
            <div className="flex items-center justify-between pb-space-xs">
              <h2 className="font-headline-sm text-headline-sm text-on-surface font-semibold flex items-center gap-2">
                What you submitted
              </h2>
              <span className="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider font-semibold">
                Format: {sub.submissionType.replace('_', ' ')}
              </span>
            </div>

            {/* File Asset Card */}
            <div className="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 p-space-md bg-surface-container-low rounded-lg transition-all hover:bg-surface-container border border-outline-variant/20">
              <div className="flex items-center gap-space-md min-w-0 w-full sm:w-auto">
                <div className="w-12 h-12 rounded-lg bg-surface-container-highest text-primary flex items-center justify-center shrink-0">
                  <span className="material-symbols-outlined text-[28px]">description</span>
                </div>
                <div className="flex flex-col min-w-0 flex-1">
                  <span className="font-label-lg text-label-lg text-on-surface font-semibold truncate">
                    {sub.submissionPayload?.fileName || sub.submissionPayload?.repoUrl || `${sub.taskTitle}_deliverable`}
                  </span>
                  <span className="font-body-sm text-body-sm text-on-surface-variant">
                    {sub.submissionPayload?.fileSize || 'Standard deliverable'} · Submitted {sub.submittedAt}
                  </span>
                </div>
              </div>
              <button
                type="button"
                onClick={() => setPreviewModalOpen(true)}
                className="inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-lg bg-surface-container-lowest text-primary font-label-md text-label-md font-semibold hover:bg-primary hover:text-on-primary transition-colors shadow-sm cursor-pointer border border-outline-variant/30 w-full sm:w-auto self-end sm:self-auto min-h-[44px]"
              >
                <span className="material-symbols-outlined text-[18px]">visibility</span>
                <span>Preview</span>
              </button>
            </div>
          </section>

          {/* Card: Reviewer feedback */}
          {sub.feedback ? (
            <section className="relative bg-surface-container-lowest rounded-xl shadow-sm border border-outline-variant/30 p-space-lg flex flex-col gap-space-md overflow-hidden">
              <div
                className={`absolute left-0 top-0 bottom-0 w-1.5 ${
                  isApproved ? 'bg-primary' : 'bg-tertiary-container'
                }`}
              />

              <div className="flex items-center justify-between pl-1">
                <div className="flex items-center gap-2 text-on-surface">
                  <span
                    className={`material-symbols-outlined text-[22px] ${
                      isApproved ? 'text-primary' : 'text-tertiary'
                    }`}
                  >
                    rate_review
                  </span>
                  <h2 className="font-headline-sm text-headline-sm text-on-surface font-semibold">
                    Reviewer feedback
                  </h2>
                </div>
                <div className="flex items-center gap-2">
                  <div className="w-7 h-7 rounded-full bg-secondary-container text-on-secondary-container flex items-center justify-center font-label-sm text-label-sm font-bold">
                    {(sub.feedback.reviewerName || 'RM').slice(0, 2).toUpperCase()}
                  </div>
                  <span className="font-label-md text-label-md text-on-surface-variant font-medium">
                    {sub.feedback.reviewerName} ({sub.feedback.reviewerRole || 'Mentor'})
                  </span>
                </div>
              </div>

              {/* Feedback commentary */}
              <div className="pl-1 text-on-surface font-body-lg text-body-lg leading-relaxed bg-surface-container-lowest py-1 font-medium">
                {sub.feedback.generalNotes ? (
                  <MarkdownContent content={sub.feedback.generalNotes} />
                ) : (
                  <span className="italic text-on-surface-variant">No general notes provided.</span>
                )}
              </div>

              {/* Revision Instructions box if applicable */}
              {isRevisionRequested && sub.feedback.revisionInstructions && (
                <div className="p-3.5 bg-tertiary-fixed/20 rounded-xl border border-tertiary/30 text-body-sm text-on-surface flex flex-col gap-1">
                  <strong className="text-on-tertiary-fixed font-bold flex items-center gap-1.5">
                    <span className="material-symbols-outlined text-[18px]">build</span>
                    <span>Action Required:</span>
                  </strong>
                  <MarkdownContent content={sub.feedback.revisionInstructions} />
                </div>
              )}

              {/* Rubric assessment breakdown */}
              <div className="mt-space-xs pl-1 flex flex-col gap-space-sm bg-surface-container-low p-space-md rounded-lg border border-outline-variant/20">
                <div className="flex items-center justify-between pb-space-xs">
                  <span className="font-label-md text-label-md text-on-surface-variant uppercase tracking-wider font-semibold">
                    Evaluation Rubric
                  </span>
                  <span className="font-label-sm text-label-sm text-outline font-medium">
                    Passing Threshold: 80%
                  </span>
                </div>

                {rubricItems.map((item: any, idx: number) => {
                  const itemScore = Number(item.score) || 0;
                  const itemMax = Number(item.maxScore) || 5;
                  const pct = Math.round((itemScore / itemMax) * 100);
                  return (
                    <div
                      key={idx}
                      className="flex flex-col gap-1.5 bg-surface-container-lowest p-3 rounded-lg border border-outline-variant/20"
                    >
                      <div className="flex items-center justify-between text-on-surface font-label-md text-label-md">
                        <span className="font-medium">{item.criterion}</span>
                        <span className="font-bold text-on-surface">
                          {itemScore} / {itemMax}
                        </span>
                      </div>
                      <div className="w-full bg-surface-container rounded-full h-2 overflow-hidden">
                        <div
                          className={`h-2 rounded-full ${
                            pct >= 80 ? 'bg-primary-container' : pct >= 60 ? 'bg-tertiary-container' : 'bg-error'
                          }`}
                          style={{ width: `${pct}%` }}
                        />
                      </div>
                    </div>
                  );
                })}

                {/* Total Score Summary Banner */}
                <div className="flex items-center justify-between pt-space-xs px-2">
                  <span className="font-label-lg text-label-lg text-on-surface font-bold">
                    Total Rubric Score
                  </span>
                  <span
                    className={`font-headline-sm text-headline-sm font-bold ${
                      isApproved ? 'text-primary' : 'text-tertiary'
                    }`}
                  >
                    {totalScore} / {maxScore}
                  </span>
                </div>
              </div>
            </section>
          ) : (
            <section className="bg-surface-container-lowest rounded-xl shadow-sm border border-outline-variant/30 p-space-lg flex flex-col items-center justify-center py-10 gap-2 text-center text-on-surface-variant">
              <span className="material-symbols-outlined text-[36px] text-outline">hourglass_empty</span>
              <p className="font-label-lg text-label-lg font-semibold text-on-surface">
                Evaluation In Progress
              </p>
              <p className="text-body-sm max-w-md">
                Your deliverable is currently in the reviewer queue. You will receive an automated notification as soon as the mentor scorecard is published.
              </p>
            </section>
          )}
        </div>

        {/* Right Column: Next Steps & Action History (4 cols) */}
        <div className="lg:col-span-4 flex flex-col gap-space-lg">
          {/* Card: Next steps CTA */}
          <section className="bg-surface-container-lowest rounded-xl shadow-sm border border-outline-variant/30 p-space-lg flex flex-col gap-space-md">
            <div className="flex items-center gap-2">
              <span className="material-symbols-outlined text-primary text-[22px]">checklist</span>
              <h2 className="font-headline-sm text-headline-sm text-on-surface font-semibold">
                {isApproved ? 'Task Completed' : isRevisionRequested ? 'Next Steps' : 'Evaluation Status'}
              </h2>
            </div>

            {isApproved ? (
              <div className="flex flex-col gap-3">
                <div className="p-3 bg-primary-fixed/20 rounded-xl border border-primary/20 text-body-sm text-on-surface leading-relaxed">
                  Congratulations! This task milestone has been approved and recorded in your program transcript.
                </div>
                <button
                  type="button"
                  onClick={() => nav('dashboard')}
                  className="w-full py-2.5 bg-primary text-on-primary font-label-md text-label-md font-bold rounded-xl shadow-xs hover:bg-primary/90 transition-all cursor-pointer"
                >
                  Return to Dashboard
                </button>
              </div>
            ) : isRevisionRequested ? (
              <div className="flex flex-col gap-3">
                <ol className="flex flex-col gap-space-sm pl-1">
                  <li className="flex items-start gap-3">
                    <span className="w-6 h-6 rounded-full bg-surface-container text-on-surface font-label-sm text-label-sm font-bold flex items-center justify-center shrink-0 mt-0.5">
                      1
                    </span>
                    <span className="font-body-md text-body-md text-on-surface">
                      Address the feedback noted by your mentor above.
                    </span>
                  </li>
                  <li className="flex items-start gap-3">
                    <span className="w-6 h-6 rounded-full bg-surface-container text-on-surface font-label-sm text-label-sm font-bold flex items-center justify-center shrink-0 mt-0.5">
                      2
                    </span>
                    <span className="font-body-md text-body-md text-on-surface">
                      Upload or push your revised deliverable.
                    </span>
                  </li>
                </ol>

                <div className="pt-space-xs">
                  <button
                    type="button"
                    onClick={() => {
                      if (sub.taskId && typeof window !== 'undefined' && window.location.pathname.startsWith('/submissions')) {
                        window.location.href = `/tasks/${sub.taskId}`;
                      } else {
                        setShowResubmitDropzone(!showResubmitDropzone);
                      }
                    }}
                    className="w-full py-3 px-space-md bg-primary-container text-on-primary font-label-lg text-label-lg font-bold rounded-xl shadow-sm hover:opacity-95 active:scale-[0.99] transition-all flex items-center justify-center gap-2 cursor-pointer"
                  >
                    <span className="material-symbols-outlined text-[20px]">cloud_upload</span>
                    <span>Revise and Resubmit</span>
                  </button>

                  {showResubmitDropzone && (
                    <div className="mt-3 p-3 bg-surface-container-low rounded-xl border border-primary/20 flex flex-col gap-2">
                      <span className="text-label-sm font-semibold text-on-surface">Upload Revised Deliverable:</span>
                      <button
                        type="button"
                        onClick={handleMockResubmit}
                        className="py-2 px-3 bg-primary text-on-primary rounded-lg text-label-sm font-semibold hover:bg-primary/90 transition-colors cursor-pointer"
                      >
                        Confirm Revision Upload
                      </button>
                    </div>
                  )}
                </div>
              </div>
            ) : (
              <p className="text-body-sm text-on-surface-variant">
                Your submission is currently in the evaluation queue. No action is required from you at this time.
              </p>
            )}
          </section>

          {/* Guidance / Support Card */}
          <section className="bg-surface-container rounded-xl p-space-md flex flex-col gap-2 border border-outline-variant/20">
            <div className="flex items-center gap-2 text-on-surface">
              <span className="material-symbols-outlined text-[20px] text-primary">contact_support</span>
              <span className="font-label-lg text-label-lg font-semibold">
                Have doubts on feedback?
              </span>
            </div>
            <p className="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
              You can request a 15-minute 1-on-1 office hour sync with your evaluator to clarify technical rubric criteria.
            </p>
            <div className="pt-1">
              <button
                type="button"
                onClick={() => setMentorSyncNotice(true)}
                className="text-primary hover:text-on-surface font-label-md text-label-md font-semibold inline-flex items-center gap-1 transition-colors cursor-pointer"
              >
                <span>Book mentor session</span>
                <span className="material-symbols-outlined text-[16px]">arrow_forward</span>
              </button>
            </div>
            {mentorSyncNotice && (
              <span className="text-body-sm text-primary font-medium mt-1">
                Office hour slot reserved for Tomorrow at 3:15 PM NPT. Confirmation sent.
              </span>
            )}
          </section>
        </div>
      </div>

      {/* Preview Modal */}
      {previewModalOpen && (
        <div className="fixed inset-0 z-50 bg-inverse-surface/40 backdrop-blur-xs flex items-center justify-center p-4">
          <div
            role="dialog"
            aria-modal="true"
            aria-label="Deliverable Preview"
            className="bg-surface-container-lowest rounded-2xl shadow-xl w-full max-w-2xl p-6 flex flex-col gap-4 border border-outline-variant/30 max-h-[85vh] overflow-y-auto"
          >
            <div className="flex items-center justify-between border-b border-outline-variant/20 pb-3">
              <div className="flex items-center gap-2 font-semibold text-headline-sm">
                <span className="material-symbols-outlined text-primary">description</span>
                <span>{sub.taskTitle} Deliverable Preview</span>
              </div>
              <button
                type="button"
                onClick={() => setPreviewModalOpen(false)}
                className="text-secondary hover:text-on-surface"
              >
                <span className="material-symbols-outlined">close</span>
              </button>
            </div>
            <div className="bg-slate-900 text-slate-100 p-6 rounded-xl font-mono text-xs leading-relaxed">
              <p className="text-primary-fixed font-bold mb-2">--- DELIVERABLE ARTIFACT DETAILS ---</p>
              <p className="text-white font-bold text-sm mb-1">{sub.taskTitle}</p>
              <p className="text-slate-400 mb-4">Program: {sub.programTitle} | Format: {sub.submissionType}</p>
              <pre className="text-slate-200 whitespace-pre-wrap">
                {JSON.stringify(sub.submissionPayload, null, 2)}
              </pre>
            </div>
            <div className="flex justify-end">
              <button
                type="button"
                onClick={() => setPreviewModalOpen(false)}
                className="px-4 py-2 bg-primary text-on-primary rounded-lg font-semibold text-label-md cursor-pointer"
              >
                Close Preview
              </button>
            </div>
          </div>
        </div>
      )}
    </div>
  );
};

export default SubmissionDetailAndFeedbackPage;
