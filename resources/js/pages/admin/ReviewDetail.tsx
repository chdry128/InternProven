import React, { useState } from 'react';
import { Link, useForm, usePage } from '@inertiajs/react';
import { AdminLayout } from '../../layouts/admin-layout';
import { MarkdownContent } from '../../components/ui/MarkdownContent';

interface ReviewDetailProps {
  submission: {
    id: string;
    status: string;
    submissionType: string;
    submissionPayload: any;
    downloadUrl?: string | null;
    submittedAt: string;
    reviewedAt?: string;
    reviewerName: string;
    reviewerRole: string;
    generalNotes?: string;
    revisionRequired: boolean;
    revisionInstructions?: string;
    rubricScores: Array<{ criterion: string; score: number; maxScore: number; comment?: string }>;
    student: {
      id: number;
      name: string;
      email: string;
      institution: string;
      degree: string;
    };
    task: {
      id: string;
      taskNumber: number;
      title: string;
      shortDescription: string;
      instructions: string;
      submissionType: string;
      deliverables: string[];
      rubric: Array<{ criterion: string; points: number }>;
    };
    internship: {
      id: string;
      slug?: string;
      title: string;
      discipline: string;
      totalTasks: number;
    };
  };
}

export const ReviewDetailPage: React.FC<ReviewDetailProps> = ({ submission }) => {
  const { props } = usePage<any>();
  const authUser = props?.auth?.user;

  const defaultRubric = (submission.task.rubric || [
    { criterion: 'Requirements & Completeness', points: 5 },
    { criterion: 'Technical Execution & Accuracy', points: 5 },
    { criterion: 'Documentation & Structure', points: 5 },
  ]).map((r: any) => {
    const criterionTitle = r.criterion || r.title || 'Evaluation Criterion';
    const maxScore = Number(r.points || r.maxScore || 5);
    const existing = (submission.rubricScores || []).find(
      (s: any) => (s.criterion || s.title) === criterionTitle
    );
    return {
      criterion: criterionTitle,
      maxScore: maxScore,
      score: existing ? Number(existing.score) : Math.round(maxScore * 0.8),
      comment: existing ? existing.comment || '' : '',
    };
  });

  const [decision, setDecision] = useState<'approved' | 'revision_requested'>(
    submission.status === 'revision_requested' ? 'revision_requested' : 'approved'
  );

  const [rubricScores, setRubricScores] = useState(defaultRubric);
  const [copiedCode, setCopiedCode] = useState(false);

  const totalScore = rubricScores.reduce((acc, curr) => acc + (Number(curr.score) || 0), 0);
  const maxPossibleScore = rubricScores.reduce((acc, curr) => acc + (Number(curr.maxScore) || 5), 0);

  // Form handler
  const { data, setData, post, processing } = useForm({
    decision: decision,
    reviewer_name: submission.reviewerName || authUser?.name || 'Academic Evaluator',
    reviewer_role: submission.reviewerRole || 'Senior Academic Evaluator',
    general_notes: submission.generalNotes || 'Solid technical work and clean implementation. Well structured submission.',
    revision_instructions: submission.revisionInstructions || '',
    rubric_scores: rubricScores,
  });

  const handleScoreChange = (index: number, newScore: number) => {
    const updated = [...rubricScores];
    updated[index].score = newScore;
    setRubricScores(updated);
    setData('rubric_scores', updated);
  };

  const handleDecisionToggle = (newDecision: 'approved' | 'revision_requested') => {
    setDecision(newDecision);
    setData('decision', newDecision);
    if (newDecision === 'revision_requested' && !data.revision_instructions) {
      setData('revision_instructions', 'Please address the rubric items marked below and update your deliverable.');
    }
  };

  const handleSubmitEvaluation = (e: React.FormEvent) => {
    e.preventDefault();
    post(`/admin/submissions/${submission.id}/evaluate`);
  };

  const payload = submission.submissionPayload || {};
  const downloadUrl = submission.downloadUrl || (payload.filePath ? `/admin/submissions/${submission.id}/download` : null);

  const copyToClipboard = (text: string) => {
    navigator.clipboard.writeText(text);
    setCopiedCode(true);
    setTimeout(() => setCopiedCode(false), 2000);
  };

  // Helper to render student submission deliverables
  const renderSubmissionArtifact = () => {
    const githubUrl = payload.githubUrl || payload.repoUrl || payload.repositoryUrl;
    const fileName = payload.fileName || payload.reportFileName || 'deliverable-document';
    const fileSize = payload.fileSize || 'Standard Deliverable';
    const code = payload.code || payload.sourceCode;
    const writtenAnswer = payload.writtenContent || payload.content || payload.answerText;
    const notes = payload.notes || payload.studentNotes || payload.explanation || payload.summary || payload.commitNotes;

    switch (submission.submissionType) {
      case 'code':
        return (
          <div className="flex flex-col gap-3">
            <div className="flex items-center justify-between text-label-sm font-semibold text-on-surface-variant bg-surface-container-high px-4 py-2.5 rounded-t-xl border border-b-0 border-outline-variant/30">
              <div className="flex items-center gap-2">
                <span className="material-symbols-outlined text-[18px] text-primary">terminal</span>
                <span>Language: <strong className="text-on-surface font-mono">{payload.language || 'TypeScript / JavaScript'}</strong></span>
              </div>
              <div className="flex items-center gap-3">
                <span className="text-[12px]">{code ? `${code.split('\n').length} lines` : '0 lines'}</span>
                {code && (
                  <button
                    type="button"
                    onClick={() => copyToClipboard(code)}
                    className="inline-flex items-center gap-1 text-[11px] px-2 py-0.5 rounded bg-surface-container-lowest hover:bg-surface-container text-on-surface border border-outline-variant/30 transition-colors cursor-pointer"
                  >
                    <span className="material-symbols-outlined text-[13px]">
                      {copiedCode ? 'check' : 'content_copy'}
                    </span>
                    <span>{copiedCode ? 'Copied!' : 'Copy Code'}</span>
                  </button>
                )}
              </div>
            </div>

            {code ? (
              <pre className="p-4 bg-slate-950 text-slate-100 rounded-b-xl font-mono text-body-sm overflow-x-auto leading-relaxed border border-outline-variant/30 max-h-[420px] scrollbar-thin">
                <code>{code}</code>
              </pre>
            ) : (
              <div className="p-6 bg-surface-container-low text-on-surface-variant text-body-sm rounded-b-xl border border-outline-variant/30 italic text-center">
                No raw code content provided.
              </div>
            )}

            {notes && (
              <div className="p-4 bg-surface-container-low rounded-xl border border-outline-variant/20 text-body-sm text-on-surface">
                <strong className="text-primary block mb-1">Student Implementation Notes:</strong>
                <p className="whitespace-pre-wrap">{notes}</p>
              </div>
            )}
          </div>
        );

      case 'github_url':
        return (
          <div className="p-5 rounded-xl bg-surface-container-low border border-outline-variant/30 flex flex-col gap-4">
            <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
              <div className="flex items-center gap-3 min-w-0">
                <div className="w-12 h-12 rounded-xl bg-surface-container-highest flex items-center justify-center text-primary shrink-0 shadow-xs">
                  <span className="material-symbols-outlined text-[28px]">code</span>
                </div>
                <div className="flex flex-col min-w-0">
                  <span className="font-semibold text-on-surface truncate text-body-md">
                    {githubUrl || 'No GitHub repository link provided'}
                  </span>
                  <div className="flex items-center gap-2 mt-0.5">
                    <span className="px-2 py-0.5 rounded bg-surface-container-high text-[11px] font-mono text-on-surface-variant">
                      Branch: {payload.branch || 'main'}
                    </span>
                    {payload.commitHash && (
                      <span className="text-[11px] text-on-surface-variant font-mono">
                        Commit: {payload.commitHash.slice(0, 7)}
                      </span>
                    )}
                  </div>
                </div>
              </div>

              {githubUrl && (
                <a
                  href={githubUrl}
                  target="_blank"
                  rel="noopener noreferrer"
                  className="inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-xl bg-primary text-on-primary font-label-md text-label-md font-semibold hover:bg-primary/90 transition-all shadow-xs shrink-0 cursor-pointer"
                >
                  <span className="material-symbols-outlined text-[18px]">open_in_new</span>
                  <span>Inspect GitHub Repo</span>
                </a>
              )}
            </div>

            {notes && (
              <div className="p-4 bg-surface-container-lowest rounded-xl border border-outline-variant/20 text-body-sm text-on-surface">
                <strong className="text-primary block mb-1">Implementation & Architecture Notes:</strong>
                <p className="whitespace-pre-wrap text-body-sm text-on-surface leading-relaxed">{notes}</p>
              </div>
            )}
          </div>
        );

      case 'spreadsheet':
        return (
          <div className="p-5 rounded-xl bg-surface-container-low border border-outline-variant/30 flex flex-col gap-4">
            <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
              <div className="flex items-center gap-3 min-w-0">
                <div className="w-12 h-12 rounded-xl bg-emerald-500/10 text-emerald-600 flex items-center justify-center shrink-0 border border-emerald-500/20">
                  <span className="material-symbols-outlined text-[28px]">table_chart</span>
                </div>
                <div className="flex flex-col min-w-0">
                  <h4 className="font-semibold text-on-surface text-body-md truncate">
                    {fileName}
                  </h4>
                  <p className="text-[12px] text-on-surface-variant">
                    {fileSize} · Financial Model & Data Workbook
                  </p>
                </div>
              </div>

              {downloadUrl ? (
                <a
                  href={downloadUrl}
                  download
                  className="inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-xl bg-primary text-on-primary font-label-md text-label-md font-semibold hover:bg-primary/90 transition-all shadow-xs shrink-0 cursor-pointer"
                >
                  <span className="material-symbols-outlined text-[18px]">download</span>
                  <span>Download Workbook</span>
                </a>
              ) : (
                <span className="px-3 py-1.5 rounded-lg bg-surface-container text-on-surface-variant text-[12px] italic">
                  File available in storage
                </span>
              )}
            </div>

            {notes && (
              <div className="bg-surface-container-lowest p-4 rounded-xl border border-outline-variant/20 text-body-sm text-on-surface leading-relaxed">
                <strong className="text-primary block mb-1">Executive Financial Summary:</strong>
                <p className="whitespace-pre-wrap">{notes}</p>
              </div>
            )}
          </div>
        );

      case 'cybersecurity_report':
        return (
          <div className="p-5 rounded-xl bg-surface-container-low border border-outline-variant/30 flex flex-col gap-4">
            <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
              <div className="flex items-center gap-3 min-w-0">
                <div className="w-12 h-12 rounded-xl bg-rose-500/10 text-rose-600 flex items-center justify-center shrink-0 border border-rose-500/20">
                  <span className="material-symbols-outlined text-[28px]">security</span>
                </div>
                <div className="flex flex-col min-w-0">
                  <span className="font-semibold text-on-surface text-body-md truncate">
                    {fileName}
                  </span>
                  <div className="flex items-center gap-2 mt-0.5">
                    <span className="px-2 py-0.5 rounded-full bg-rose-500/15 text-rose-700 text-[10px] font-bold uppercase">
                      Security Audit Deliverable
                    </span>
                    <span className="text-[12px] text-on-surface-variant">{fileSize}</span>
                  </div>
                </div>
              </div>

              {downloadUrl && (
                <a
                  href={downloadUrl}
                  download
                  className="inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-xl bg-primary text-on-primary font-label-md text-label-md font-semibold hover:bg-primary/90 transition-all shadow-xs shrink-0 cursor-pointer"
                >
                  <span className="material-symbols-outlined text-[18px]">download</span>
                  <span>Download Report</span>
                </a>
              )}
            </div>

            {notes ? (
              <div className="bg-surface-container-lowest p-4 rounded-xl border border-outline-variant/20 text-body-sm text-on-surface leading-relaxed">
                <strong className="text-primary block mb-1">Executive Vulnerability Summary:</strong>
                <p className="whitespace-pre-wrap">{notes}</p>
              </div>
            ) : (
              <p className="text-body-sm text-on-surface-variant italic p-3 bg-surface-container-lowest rounded-xl">
                No additional written commentary provided with report.
              </p>
            )}
          </div>
        );

      case 'written_answer':
        return (
          <div className="p-5 rounded-xl bg-surface-container-low border border-outline-variant/30 flex flex-col gap-3">
            <div className="flex items-center justify-between pb-2 border-b border-outline-variant/20">
              <div className="flex items-center gap-2 text-on-surface font-semibold text-label-md">
                <span className="material-symbols-outlined text-primary text-[20px]">edit_note</span>
                <span>Executive Written Answer</span>
              </div>
              <span className="text-[11px] px-2 py-0.5 rounded bg-surface-container-high text-on-surface-variant font-medium">
                {writtenAnswer ? `${writtenAnswer.split(/\s+/).filter(Boolean).length} words` : '0 words'}
              </span>
            </div>

            {writtenAnswer ? (
              <div className="text-body-sm text-on-surface leading-relaxed whitespace-pre-wrap bg-surface-container-lowest p-4 rounded-xl border border-outline-variant/20">
                {writtenAnswer}
              </div>
            ) : (
              <p className="text-body-sm text-on-surface-variant italic p-4 bg-surface-container-lowest rounded-xl">
                No written text provided.
              </p>
            )}

            {notes && notes !== writtenAnswer && (
              <div className="p-3 bg-surface-container-lowest rounded-xl border border-outline-variant/20 text-body-sm text-on-surface">
                <strong className="text-primary block mb-0.5">Supplementary Notes:</strong>
                <p className="whitespace-pre-wrap">{notes}</p>
              </div>
            )}
          </div>
        );

      default:
        // File Upload or Standard Document Deliverable
        return (
          <div className="p-5 rounded-xl bg-surface-container-low border border-outline-variant/30 flex flex-col gap-4">
            <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
              <div className="flex items-center gap-3 min-w-0">
                <div className="w-12 h-12 rounded-xl bg-surface-container-highest flex items-center justify-center text-primary shrink-0 shadow-xs">
                  <span className="material-symbols-outlined text-[28px]">
                    {fileName.endsWith('.pdf') ? 'picture_as_pdf' : 'description'}
                  </span>
                </div>
                <div className="flex flex-col min-w-0">
                  <span className="font-semibold text-on-surface text-body-md truncate">
                    {fileName}
                  </span>
                  <p className="text-[12px] text-on-surface-variant">
                    {fileSize} · Uploaded Deliverable Artifact
                  </p>
                </div>
              </div>

              {downloadUrl ? (
                <a
                  href={downloadUrl}
                  download
                  className="inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-xl bg-primary text-on-primary font-label-md text-label-md font-semibold hover:bg-primary/90 transition-all shadow-xs shrink-0 cursor-pointer"
                >
                  <span className="material-symbols-outlined text-[18px]">download</span>
                  <span>Download Deliverable</span>
                </a>
              ) : (
                <a
                  href={`/admin/submissions/${submission.id}/download`}
                  download
                  className="inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-xl bg-primary text-on-primary font-label-md text-label-md font-semibold hover:bg-primary/90 transition-all shadow-xs shrink-0 cursor-pointer"
                >
                  <span className="material-symbols-outlined text-[18px]">download</span>
                  <span>Download Deliverable</span>
                </a>
              )}
            </div>

            {notes && (
              <div className="p-4 bg-surface-container-lowest rounded-xl border border-outline-variant/20 text-body-sm text-on-surface">
                <strong className="text-primary block mb-1">Student Submission Notes:</strong>
                <p className="whitespace-pre-wrap">{notes}</p>
              </div>
            )}
          </div>
        );
    }
  };

  return (
    <div className="flex flex-col gap-6">
      {/* 4-Level Breadcrumb Navigation */}
      <div className="flex items-center gap-2 text-on-surface-variant font-label-md text-label-md flex-wrap">
        <Link href="/admin/submissions" className="hover:text-on-surface transition-colors flex items-center gap-1">
          <span className="material-symbols-outlined text-[16px]">arrow_back</span>
          <span>Review Queue</span>
        </Link>
        <span className="material-symbols-outlined text-outline text-[14px]">chevron_right</span>
        <Link
          href={`/admin/submissions?student=${submission.student.id}`}
          className="hover:text-on-surface transition-colors font-medium"
        >
          {submission.student.name}
        </Link>
        <span className="material-symbols-outlined text-outline text-[14px]">chevron_right</span>
        <Link
          href={`/admin/submissions?student=${submission.student.id}&internship=${submission.internship.id}`}
          className="hover:text-on-surface transition-colors font-medium"
        >
          {submission.internship.title}
        </Link>
        <span className="material-symbols-outlined text-outline text-[14px]">chevron_right</span>
        <span className="text-on-surface font-semibold truncate">
          Task {submission.task.taskNumber} — {submission.task.title}
        </span>
      </div>

      {/* Header Banner */}
      <div className="bg-surface-container-lowest rounded-2xl border border-outline-variant/30 p-6 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
          <div className="flex items-center gap-2 flex-wrap mb-1">
            <span className="px-2.5 py-0.5 rounded-full bg-primary-container text-on-primary-container text-[11px] font-bold">
              {submission.internship.discipline}
            </span>
            <span className="text-[12px] text-on-surface-variant">
              {submission.internship.title}
            </span>
            <span className="text-outline">·</span>
            <span className="text-[12px] text-on-surface-variant">
              Submitted: <strong>{submission.submittedAt}</strong>
            </span>
          </div>

          <h1 className="font-headline-lg text-headline-lg font-bold text-on-surface tracking-tight">
            Task {submission.task.taskNumber} — {submission.task.title}
          </h1>
        </div>

        {/* Student Profile Pill */}
        <Link
          href={`/admin/submissions?student=${submission.student.id}`}
          className="p-3 bg-surface-container-low hover:bg-surface-container rounded-xl border border-outline-variant/20 flex items-center gap-3 transition-colors cursor-pointer group"
          title="View Student Portfolio & Enrollments"
        >
          <div className="w-10 h-10 rounded-full bg-primary-container text-on-primary-container flex items-center justify-center font-bold text-label-md shrink-0 group-hover:scale-105 transition-transform">
            {submission.student.name.slice(0, 2).toUpperCase()}
          </div>
          <div className="flex flex-col">
            <span className="font-semibold text-on-surface flex items-center gap-1">
              <span>{submission.student.name}</span>
              <span className="material-symbols-outlined text-[14px] text-primary">open_in_new</span>
            </span>
            <span className="text-[11px] text-on-surface-variant">
              {submission.student.institution} · {submission.student.degree}
            </span>
          </div>
        </Link>
      </div>

      {/* 2-Column Evaluation Console */}
      <div className="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        {/* Left Column: Student Deliverable Artifact & Instructions (7 cols) */}
        <div className="lg:col-span-7 flex flex-col gap-6">
          {/* Card: Student Deliverable */}
          <div className="p-5 bg-surface-container-lowest rounded-xl border border-outline-variant/30 shadow-xs flex flex-col gap-4">
            <div className="flex items-center justify-between border-b border-outline-variant/20 pb-3">
              <h2 className="font-headline-sm text-headline-sm font-bold text-on-surface flex items-center gap-2">
                <span className="material-symbols-outlined text-primary text-[22px]">folder</span>
                <span>Submitted Deliverable</span>
              </h2>
              <span className="px-2.5 py-0.5 rounded-md bg-surface-container text-on-surface-variant text-[11px] font-semibold uppercase">
                {submission.submissionType.replace('_', ' ')}
              </span>
            </div>

            {renderSubmissionArtifact()}
          </div>

          {/* Card: Task Instructions & Deliverables */}
          <div className="p-5 bg-surface-container-lowest rounded-xl border border-outline-variant/30 shadow-xs flex flex-col gap-3">
            <h3 className="font-label-lg text-label-lg font-bold text-on-surface flex items-center gap-2">
              <span className="material-symbols-outlined text-secondary text-[20px]">assignment</span>
              <span>Task Assignment Brief</span>
            </h3>
            <MarkdownContent content={submission.task.instructions} />

            {submission.task.deliverables && submission.task.deliverables.length > 0 && (
              <div className="bg-surface-container-low p-4 rounded-xl border border-outline-variant/20 flex flex-col gap-2 mt-2">
                <span className="text-[11px] font-bold uppercase tracking-wider text-on-surface-variant">
                  Expected Deliverables
                </span>
                <ul className="list-disc list-inside text-body-sm text-on-surface flex flex-col gap-1.5">
                  {submission.task.deliverables.map((item: any, idx: number) => {
                    const title = typeof item === 'object' && item !== null ? (item.title || item.name || item.description || '') : String(item);
                    const desc = typeof item === 'object' && item !== null && item.description && item.title ? item.description : null;
                    return (
                      <li key={idx} className="leading-snug">
                        <strong className="text-on-surface">{title}</strong>
                        {desc && <span className="text-on-surface-variant text-[12px] block ml-4 mt-0.5">{desc}</span>}
                      </li>
                    );
                  })}
                </ul>
              </div>
            )}
          </div>
        </div>

        {/* Right Column: Evaluator Rubric Form & Actions (5 cols) */}
        <div className="lg:col-span-5 flex flex-col gap-6">
          <form onSubmit={handleSubmitEvaluation} className="p-6 bg-surface-container-lowest rounded-xl border border-outline-variant/30 shadow-xs flex flex-col gap-5">
            <div className="flex items-center justify-between border-b border-outline-variant/20 pb-3">
              <h2 className="font-headline-sm text-headline-sm font-bold text-on-surface flex items-center gap-2">
                <span className="material-symbols-outlined text-tertiary text-[22px]">grade</span>
                <span>Evaluation & Rubric</span>
              </h2>
              <div className="flex items-center gap-1">
                <span className="text-headline-sm font-bold text-primary">
                  {totalScore}
                </span>
                <span className="text-body-sm text-on-surface-variant font-medium">
                  / {maxPossibleScore}
                </span>
              </div>
            </div>

            {/* Rubric Criteria Scoring Inputs */}
            <div className="flex flex-col gap-3">
              <span className="text-label-md font-semibold text-on-surface">
                Rubric Criteria Scoring
              </span>

              {rubricScores.map((criterion, idx) => (
                <div
                  key={idx}
                  className="p-3 bg-surface-container-low rounded-lg border border-outline-variant/20 flex flex-col gap-2"
                >
                  <div className="flex items-center justify-between text-label-sm">
                    <span className="font-semibold text-on-surface">{criterion.criterion}</span>
                    <div className="flex items-center gap-1.5">
                      <input
                        type="number"
                        min="0"
                        max={criterion.maxScore}
                        value={criterion.score}
                        onChange={(e) => handleScoreChange(idx, Number(e.target.value))}
                        className="w-14 px-2 py-1 bg-surface-container-lowest border border-outline-variant/40 rounded text-center font-bold text-on-surface focus:border-primary focus:outline-none"
                      />
                      <span className="text-on-surface-variant">/ {criterion.maxScore}</span>
                    </div>
                  </div>

                  {/* Progress bar visual indicator */}
                  <div className="w-full bg-surface-container-high rounded-full h-1.5 overflow-hidden">
                    <div
                      className="bg-primary h-1.5 rounded-full transition-all"
                      style={{ width: `${Math.min(100, ((criterion.score || 0) / criterion.maxScore) * 100)}%` }}
                    />
                  </div>
                </div>
              ))}
            </div>

            {/* General Feedback Comments */}
            <div>
              <label className="block text-label-md font-semibold text-on-surface mb-1.5">
                Reviewer Feedback Commentary *
              </label>
              <textarea
                required
                rows={3}
                placeholder="Constructive feedback for the student..."
                value={data.general_notes}
                onChange={(e) => setData('general_notes', e.target.value)}
                className="w-full px-3 py-2 rounded-lg bg-surface-container-low border border-outline-variant/40 text-on-surface text-body-sm focus:border-primary focus:outline-none"
              />
            </div>

            {/* Decision Toggle */}
            <div className="flex flex-col gap-2">
              <label className="block text-label-md font-semibold text-on-surface">
                Evaluation Decision *
              </label>
              <div className="grid grid-cols-2 gap-3">
                <button
                  type="button"
                  onClick={() => handleDecisionToggle('approved')}
                  className={`flex items-center justify-center gap-2 p-3 rounded-xl border font-label-md text-label-md font-bold transition-all cursor-pointer ${
                    decision === 'approved'
                      ? 'bg-primary text-on-primary border-primary shadow-xs'
                      : 'bg-surface-container-low text-on-surface-variant border-outline-variant/30 hover:bg-surface-container'
                  }`}
                >
                  <span className="material-symbols-outlined text-[20px]">check_circle</span>
                  <span>Approve</span>
                </button>

                <button
                  type="button"
                  onClick={() => handleDecisionToggle('revision_requested')}
                  className={`flex items-center justify-center gap-2 p-3 rounded-xl border font-label-md text-label-md font-bold transition-all cursor-pointer ${
                    decision === 'revision_requested'
                      ? 'bg-tertiary-fixed text-on-tertiary-fixed border-tertiary/50 shadow-xs'
                      : 'bg-surface-container-low text-on-surface-variant border-outline-variant/30 hover:bg-surface-container'
                  }`}
                >
                  <span className="material-symbols-outlined text-[20px]">published_with_changes</span>
                  <span>Request Revision</span>
                </button>
              </div>
            </div>

            {/* Revision Instructions conditional box */}
            {decision === 'revision_requested' && (
              <div className="flex flex-col gap-2 p-3.5 bg-tertiary-fixed/20 rounded-xl border border-tertiary/30">
                <div className="flex flex-col">
                  <label className="block text-label-sm font-bold text-on-tertiary-fixed">
                    Specific Revision Instructions for Student *
                  </label>
                  <span className="text-[12px] text-on-surface-variant">
                    Please detail: (1) What is wrong, (2) Which criterion needs improvement, and (3) What the student should change.
                  </span>
                </div>
                <textarea
                  required
                  rows={4}
                  placeholder={"1. What is wrong: \n2. Criterion needing improvement: \n3. What the student should change: "}
                  value={data.revision_instructions}
                  onChange={(e) => setData('revision_instructions', e.target.value)}
                  className="w-full px-3 py-2 rounded-lg bg-surface-container-lowest border border-outline-variant/40 text-on-surface text-body-sm focus:border-primary focus:outline-none"
                />
              </div>
            )}

            {/* Evaluator Identity */}
            <div className="grid grid-cols-2 gap-3 pt-2 border-t border-outline-variant/20">
              <div>
                <label className="block text-[11px] font-semibold text-on-surface-variant mb-1">
                  Evaluator Name
                </label>
                <input
                  type="text"
                  required
                  value={data.reviewer_name}
                  onChange={(e) => setData('reviewer_name', e.target.value)}
                  className="w-full px-2.5 py-1.5 rounded-lg bg-surface-container-low border border-outline-variant/40 text-on-surface text-label-sm focus:border-primary focus:outline-none"
                />
              </div>
              <div>
                <label className="block text-[11px] font-semibold text-on-surface-variant mb-1">
                  Evaluator Title
                </label>
                <input
                  type="text"
                  required
                  value={data.reviewer_role}
                  onChange={(e) => setData('reviewer_role', e.target.value)}
                  className="w-full px-2.5 py-1.5 rounded-lg bg-surface-container-low border border-outline-variant/40 text-on-surface text-label-sm focus:border-primary focus:outline-none"
                />
              </div>
            </div>

            {/* Submit Button */}
            <button
              type="submit"
              disabled={processing}
              className={`w-full py-3 rounded-xl font-label-lg text-label-lg font-bold text-on-primary shadow-sm transition-all cursor-pointer disabled:opacity-50 flex items-center justify-center gap-2 ${
                decision === 'approved'
                  ? 'bg-primary hover:bg-primary/90'
                  : 'bg-tertiary-container text-on-tertiary-container hover:opacity-90'
              }`}
            >
              <span className="material-symbols-outlined text-[20px]">
                {decision === 'approved' ? 'verified' : 'send'}
              </span>
              <span>
                {processing
                  ? 'Submitting Evaluation...'
                  : decision === 'approved'
                  ? 'Confirm Approval & Record Grade'
                  : 'Submit Revision Request'}
              </span>
            </button>
          </form>
        </div>
      </div>
    </div>
  );
};

(ReviewDetailPage as any).layout = (page: React.ReactNode) => (
  <AdminLayout currentPath="submissions">{page}</AdminLayout>
);

export default ReviewDetailPage;
