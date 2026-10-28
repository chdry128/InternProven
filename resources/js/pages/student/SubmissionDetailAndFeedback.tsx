import { navigateTo } from '../../lib/navigation';
import React, { useState } from 'react';

export interface SubmissionDetailAndFeedbackPageProps {
  onNavigate?: (path: string, slug?: string) => void;
}

export const SubmissionDetailAndFeedbackPage: React.FC<SubmissionDetailAndFeedbackPageProps> = ({
  onNavigate,
}) => {
  const nav = onNavigate || navigateTo;
  const [showResubmitDropzone, setShowResubmitDropzone] = useState(false);
  const [previewModalOpen, setPreviewModalOpen] = useState(false);
  const [resubmitSuccessNotice, setResubmitSuccessNotice] = useState<string | null>(null);
  const [mentorSyncNotice, setMentorSyncNotice] = useState(false);

  const handleMockResubmit = () => {
    setResubmitSuccessNotice('Revision v3 successfully submitted! Your mentor has been notified.');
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
          <span className="text-on-surface-variant">SUB-2024-184</span>
          <span className="material-symbols-outlined text-outline text-[14px]">chevron_right</span>
          <span className="text-on-surface font-semibold">Task 4</span>
        </nav>

        {/* Main Title with Status Pill */}
        <div className="flex flex-wrap items-center gap-space-md pt-space-xs">
          <h1 className="font-headline-lg text-headline-lg text-on-surface tracking-tight font-bold">
            Task 4 — SEO audit report
          </h1>
          <span className="inline-flex items-center px-3 py-1 rounded-full bg-tertiary-fixed text-tertiary font-label-sm text-label-sm font-semibold tracking-wide">
            Revision requested
          </span>
        </div>

        {/* Metadata Details */}
        <p className="font-body-md text-body-md text-on-surface-variant">
          Digital Marketing Internship · <span className="text-on-surface font-medium">SUB-2024-184</span> · Submitted Oct 22, 4:32 PM · Attempt 2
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
                Attempt #2
              </span>
            </div>

            {/* File Asset Card */}
            <div className="flex items-center justify-between p-space-md bg-surface-container-low rounded-lg transition-all hover:bg-surface-container border border-outline-variant/20">
              <div className="flex items-center gap-space-md min-w-0">
                <div className="w-12 h-12 rounded-lg bg-surface-container-highest text-primary flex items-center justify-center shrink-0">
                  <span className="material-symbols-outlined text-[28px]">description</span>
                </div>
                <div className="flex flex-col min-w-0">
                  <span className="font-label-lg text-label-lg text-on-surface font-semibold truncate">
                    seo-audit-report.pdf
                  </span>
                  <span className="font-body-sm text-body-sm text-on-surface-variant">
                    2.4 MB · Uploaded Oct 22, 4:32 PM
                  </span>
                </div>
              </div>
              <button
                type="button"
                onClick={() => setPreviewModalOpen(true)}
                className="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-surface-container-lowest text-primary font-label-md text-label-md font-semibold hover:bg-primary hover:text-on-primary transition-colors shadow-sm cursor-pointer border border-outline-variant/30"
              >
                <span className="material-symbols-outlined text-[18px]">visibility</span>
                <span>Preview</span>
              </button>
            </div>

            {/* Repository Box */}
            <div className="p-space-md bg-surface-container-low rounded-lg flex items-center gap-3 text-on-surface-variant border border-outline-variant/20">
              <span className="material-symbols-outlined text-[20px] text-outline">code</span>
              <span className="font-body-md text-body-md">
                <strong className="text-on-surface font-medium">Repository:</strong> — (file task, no repository link required)
              </span>
            </div>
          </section>

          {/* Card: Reviewer feedback */}
          <section className="relative bg-surface-container-lowest rounded-xl shadow-sm border border-outline-variant/30 p-space-lg flex flex-col gap-space-md overflow-hidden">
            {/* Left Accent Strip */}
            <div className="absolute left-0 top-0 bottom-0 w-1.5 bg-tertiary-container" />

            <div className="flex items-center justify-between pl-1">
              <div className="flex items-center gap-2 text-on-surface">
                <span className="material-symbols-outlined text-tertiary text-[22px]">rate_review</span>
                <h2 className="font-headline-sm text-headline-sm text-on-surface font-semibold">
                  Reviewer feedback
                </h2>
              </div>
              <div className="flex items-center gap-2">
                <div className="w-7 h-7 rounded-full bg-secondary-container text-on-secondary-container flex items-center justify-center font-label-sm text-label-sm font-bold">
                  RM
                </div>
                <span className="font-label-md text-label-md text-on-surface-variant font-medium">
                  Ramesh M. (Mentor)
                </span>
              </div>
            </div>

            {/* Feedback commentary */}
            <div className="pl-1 text-on-surface font-body-lg text-body-lg leading-relaxed bg-surface-container-lowest py-1 font-medium">
              "Good structure overall. Please add keyword difficulty scores for your top 10 keywords and fix the missing meta descriptions on pages 4–6. See rubric scores below."
            </div>

            {/* Rubric assessment breakdown */}
            <div className="mt-space-xs pl-1 flex flex-col gap-space-sm bg-surface-container-low p-space-md rounded-lg border border-outline-variant/20">
              <div className="flex items-center justify-between pb-space-xs">
                <span className="font-label-md text-label-md text-on-surface-variant uppercase tracking-wider font-semibold">
                  Evaluation Rubric
                </span>
                <span className="font-label-sm text-label-sm text-outline font-medium">
                  Threshold: 12 / 15
                </span>
              </div>

              {/* Metric 1 */}
              <div className="flex flex-col gap-1.5 bg-surface-container-lowest p-3 rounded-lg border border-outline-variant/20">
                <div className="flex items-center justify-between text-on-surface font-label-md text-label-md">
                  <span className="font-medium">Keyword research & competitive gap</span>
                  <span className="font-bold text-on-surface">3 / 5</span>
                </div>
                <div className="w-full bg-surface-container rounded-full h-2 overflow-hidden">
                  <div className="bg-tertiary-container h-2 rounded-full" style={{ width: '60%' }} />
                </div>
              </div>

              {/* Metric 2 */}
              <div className="flex flex-col gap-1.5 bg-surface-container-lowest p-3 rounded-lg border border-outline-variant/20">
                <div className="flex items-center justify-between text-on-surface font-label-md text-label-md">
                  <span className="font-medium">On-page technical & tag audit</span>
                  <span className="font-bold text-primary">4 / 5</span>
                </div>
                <div className="w-full bg-surface-container rounded-full h-2 overflow-hidden">
                  <div className="bg-primary-container h-2 rounded-full" style={{ width: '80%' }} />
                </div>
              </div>

              {/* Metric 3 */}
              <div className="flex flex-col gap-1.5 bg-surface-container-lowest p-3 rounded-lg border border-outline-variant/20">
                <div className="flex items-center justify-between text-on-surface font-label-md text-label-md">
                  <span className="font-medium">Action plan & prioritized recommendations</span>
                  <span className="font-bold text-error">2 / 5</span>
                </div>
                <div className="w-full bg-surface-container rounded-full h-2 overflow-hidden">
                  <div className="bg-error h-2 rounded-full" style={{ width: '40%' }} />
                </div>
              </div>

              {/* Total Score Summary Banner */}
              <div className="flex items-center justify-between pt-space-xs px-2">
                <div className="flex items-center gap-2">
                  <span className="font-label-lg text-label-lg text-on-surface font-bold">
                    Total Score
                  </span>
                  <span className="font-body-sm text-body-sm text-on-surface-variant">
                    (Needs +3 to pass)
                  </span>
                </div>
                <span className="font-headline-sm text-headline-sm text-tertiary font-bold">
                  9 / 15
                </span>
              </div>
            </div>

            {/* Instructor Advice Tip */}
            <div className="pl-1 pt-1 flex items-start gap-2.5 text-on-surface-variant font-body-sm text-body-sm">
              <span className="material-symbols-outlined text-[18px] text-tertiary-container mt-0.5 shrink-0">
                lightbulb
              </span>
              <p>
                Tip: Review the Task 4 SEO benchmark rubric from Module 3 for exact competitive analysis templates.
              </p>
            </div>
          </section>

          {/* Previous Submission Preview / Quick Compare Toggle */}
          <section className="bg-surface-container-low rounded-xl p-space-md flex items-center justify-between border border-outline-variant/20">
            <div className="flex items-center gap-space-sm">
              <span className="material-symbols-outlined text-secondary text-[22px]">history_edu</span>
              <div>
                <p className="font-label-md text-label-md text-on-surface font-semibold">
                  Comparing against Attempt #1?
                </p>
                <p className="font-body-sm text-body-sm text-on-surface-variant">
                  Original submission made on Oct 19 was evaluated with 7/15 score.
                </p>
              </div>
            </div>
            <button
              type="button"
              onClick={() => alert('Diff viewer: Comparison between v1 and v2 loaded locally.')}
              className="px-3 py-1.5 rounded-lg bg-surface-container-lowest text-on-surface hover:bg-surface-container font-label-sm text-label-sm font-semibold transition-colors shadow-sm cursor-pointer border border-outline-variant/30"
            >
              View Diff
            </button>
          </section>
        </div>

        {/* Right Column: Next Steps & Action History (4 cols) */}
        <div className="lg:col-span-4 flex flex-col gap-space-lg">
          {/* Card: Next steps CTA */}
          <section className="bg-surface-container-lowest rounded-xl shadow-sm border border-outline-variant/30 p-space-lg flex flex-col gap-space-md">
            <div className="flex items-center gap-2">
              <span className="material-symbols-outlined text-primary text-[22px]">checklist</span>
              <h2 className="font-headline-sm text-headline-sm text-on-surface font-semibold">
                Next steps
              </h2>
            </div>

            {/* Numbered Checklist */}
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
                  Upload a revised file{' '}
                  <code className="px-1.5 py-0.5 bg-surface-container-low rounded text-on-surface font-mono text-[12px] font-semibold">
                    (v3)
                  </code>.
                </span>
              </li>
              <li className="flex items-start gap-3">
                <span className="w-6 h-6 rounded-full bg-surface-container text-on-surface font-label-sm text-label-sm font-bold flex items-center justify-center shrink-0 mt-0.5">
                  3
                </span>
                <span className="font-body-md text-body-md text-on-surface">
                  Resubmit for evaluation before cutoff.
                </span>
              </li>
            </ol>

            {/* Primary Action Button */}
            <div className="pt-space-xs">
              <button
                type="button"
                onClick={() => setShowResubmitDropzone(!showResubmitDropzone)}
                className="w-full py-3 px-space-md bg-primary-container text-on-primary font-label-lg text-label-lg font-bold rounded-xl shadow-sm hover:opacity-95 active:scale-[0.99] transition-all flex items-center justify-center gap-2 cursor-pointer"
              >
                <span className="material-symbols-outlined text-[20px]">
                  {showResubmitDropzone ? 'close' : 'cloud_upload'}
                </span>
                <span>{showResubmitDropzone ? 'Cancel revision' : 'Revise and resubmit'}</span>
              </button>
              <p className="font-body-sm text-body-sm text-outline text-center mt-2.5 leading-snug">
                No fixed review time — you will be notified via email when evaluation is complete.
              </p>
            </div>

            {/* Quick Resubmit Dropzone */}
            {showResubmitDropzone && (
              <div className="flex flex-col gap-3 p-3.5 bg-surface-container-low rounded-lg transition-all border border-primary/20">
                <span className="font-label-sm text-label-sm font-semibold text-on-surface">
                  Select v3 Revision File:
                </span>
                <div
                  onClick={handleMockResubmit}
                  className="flex flex-col items-center justify-center p-4 bg-surface-container-lowest rounded-lg cursor-pointer hover:bg-surface-container transition-colors border border-dashed border-outline-variant/60 text-center"
                >
                  <span className="material-symbols-outlined text-primary text-[28px]">file_upload</span>
                  <span className="font-label-md text-label-md text-on-surface font-medium mt-1">
                    Click to browse or drop PDF here
                  </span>
                  <span className="font-body-sm text-body-sm text-outline text-[11px]">
                    Maximum file size: 25MB (.pdf, .docx)
                  </span>
                </div>
                <button
                  type="button"
                  onClick={handleMockResubmit}
                  className="w-full py-2 bg-primary text-on-primary rounded-lg text-label-md font-semibold hover:bg-primary-hover shadow-sm"
                >
                  Confirm & Upload v3
                </button>
              </div>
            )}
          </section>

          {/* Card: Version history */}
          <section className="bg-surface-container-lowest rounded-xl shadow-sm border border-outline-variant/30 p-space-lg flex flex-col gap-space-md">
            <div className="flex items-center justify-between">
              <div className="flex items-center gap-2">
                <span className="material-symbols-outlined text-secondary text-[22px]">schedule</span>
                <h2 className="font-headline-sm text-headline-sm text-on-surface font-semibold">
                  Version history
                </h2>
              </div>
              <span className="font-label-sm text-label-sm text-on-surface-variant font-medium">
                2 attempts
              </span>
            </div>

            {/* Timeline Items */}
            <div className="flex flex-col gap-space-sm">
              {/* Version 2 */}
              <div className="flex items-center justify-between p-space-sm bg-surface-container-low rounded-lg transition-colors hover:bg-surface-container border border-outline-variant/20">
                <div className="flex items-center gap-2.5">
                  <span className="w-2.5 h-2.5 rounded-full bg-tertiary-container" />
                  <div className="flex flex-col">
                    <span className="font-label-md text-label-md text-on-surface font-semibold">
                      v2 — Oct 22, 4:32 PM
                    </span>
                    <span className="font-body-sm text-body-sm text-on-surface-variant">
                      Score: 9/15 · Evaluated
                    </span>
                  </div>
                </div>
                <span className="px-2.5 py-0.5 rounded-full bg-tertiary-fixed text-tertiary font-label-sm text-label-sm font-medium">
                  Revision requested
                </span>
              </div>

              {/* Version 1 */}
              <div className="flex items-center justify-between p-space-sm bg-surface-container-low rounded-lg opacity-85 hover:opacity-100 transition-opacity border border-outline-variant/20">
                <div className="flex items-center gap-2.5">
                  <span className="w-2.5 h-2.5 rounded-full bg-outline" />
                  <div className="flex flex-col">
                    <span className="font-label-md text-label-md text-on-surface font-semibold">
                      v1 — Oct 19, 11:15 AM
                    </span>
                    <span className="font-body-sm text-body-sm text-on-surface-variant">
                      Score: 7/15 · Evaluated
                    </span>
                  </div>
                </div>
                <span className="px-2.5 py-0.5 rounded-full bg-tertiary-fixed text-tertiary font-label-sm text-label-sm font-medium">
                  Revision requested
                </span>
              </div>
            </div>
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
              You can request a 15-minute 1-on-1 office hour sync with mentor Ramesh to clarify technical keyword difficulty criteria.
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
          <div className="bg-surface-container-lowest rounded-2xl shadow-xl w-full max-w-2xl p-6 flex flex-col gap-4 border border-outline-variant/30 max-h-[85vh] overflow-y-auto">
            <div className="flex items-center justify-between border-b border-outline-variant/20 pb-3">
              <div className="flex items-center gap-2 font-semibold text-headline-sm">
                <span className="material-symbols-outlined text-primary">description</span>
                <span>seo-audit-report.pdf (Attempt #2)</span>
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
              <p className="text-primary-fixed font-bold mb-2">--- PDF DOCUMENT PREVIEW ---</p>
              <p className="text-white font-bold text-sm mb-1">Himalayan Handicrafts — Technical SEO Audit Report</p>
              <p className="text-slate-400 mb-4">Author: Abhay Sharma | Date: Oct 22, 2026</p>
              <p className="mb-2">1. CRAWLABILITY ISSUES: Detected 42 duplicate product URLs.</p>
              <p className="mb-2">2. CORE WEB VITALS: LCP is currently 4.2s (target: &lt;2.5s).</p>
              <p className="mb-2">3. KEYWORDS: Identified 10 primary targets across Nepal eCommerce.</p>
              <p className="text-tertiary-fixed font-semibold mt-4">[Mentor Annotation on Page 4]: Missing search volume and keyword difficulty metrics. Please revise.</p>
            </div>
            <div className="flex justify-end">
              <button
                type="button"
                onClick={() => setPreviewModalOpen(false)}
                className="px-4 py-2 bg-primary text-on-primary rounded-lg font-semibold text-label-md"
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

