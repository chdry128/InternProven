import React, { useState } from 'react';
import { Link, useForm, router } from '@inertiajs/react';
import {
  ArrowLeft,
  ChevronRight,
  Edit3,
  Plus,
  Send,
  Lock,
  CheckCircle2,
  AlertCircle,
  ClipboardList,
  ShieldCheck,
  X,
} from 'lucide-react';
import { AdminLayout } from '../../layouts/admin-layout';

interface TaskItem {
  id: string;
  taskNumber: number;
  title: string;
  shortDescription: string;
  instructions: string;
  backgroundContext?: string;
  estimatedHours: string;
  submissionType: string;
  submissionConfig: any;
  deliverables: any[];
  rubric: Array<{
    criterion?: string;
    title?: string;
    points?: number;
    maxScore?: number;
    description?: string;
  }>;
  totalRubricPoints: number;
  passingScore: number;
}

interface CurriculumVersionDetailProps {
  program: {
    id: string;
    slug: string;
    title: string;
    discipline: string;
  };
  version: {
    id: string;
    batchNumber: number;
    batchName: string;
    versionNumber: string;
    versionTitle: string;
    versionDescription?: string;
    changeSummary?: string;
    status: 'draft' | 'published' | 'archived';
    enrollmentStatus: 'open' | 'closed';
    isCurrent: boolean;
    creatorName: string;
    publishedAt?: string;
    createdAt: string;
    enrollmentsCount: number;
  };
  tasks: TaskItem[];
  validation: {
    valid: boolean;
    errors: string[];
    warnings: string[];
  };
  otherVersions: Array<{
    id: string;
    versionNumber: string;
    versionTitle: string;
    status: string;
  }>;
}

export const CurriculumVersionDetailPage: React.FC<CurriculumVersionDetailProps> = ({
  program,
  version,
  tasks,
  validation,
}) => {
  const isDraft = version.status === 'draft';
  const [showPublishModal, setShowPublishModal] = useState(false);
  const [showEditMetadataModal, setShowEditMetadataModal] = useState(false);
  const [showTaskModal, setShowTaskModal] = useState(false);
  const [editingTask, setEditingTask] = useState<TaskItem | null>(null);

  // Metadata Form
  const { data: metaData, setData: setMetaData, patch: patchMeta, processing: metaProcessing } = useForm({
    version_title: version.versionTitle,
    version_description: version.versionDescription || '',
    change_summary: version.changeSummary || '',
  });

  const handleMetadataSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    patchMeta(`/admin/programs/${program.id}/versions/${version.id}`, {
      onSuccess: () => setShowEditMetadataModal(false),
    });
  };

  // Task Form (Add or Edit)
  const [taskTitle, setTaskTitle] = useState('');
  const [taskShortDesc, setTaskShortDesc] = useState('');
  const [taskInstructions, setTaskInstructions] = useState('');
  const [taskHours, setTaskHours] = useState('4-6 hours');
  const [taskSubType, setTaskSubType] = useState('file_upload');
  const [taskRubric, setTaskRubric] = useState<Array<{ criterion: string; points: number }>>([
    { criterion: 'Requirements & Completeness', points: 30 },
    { criterion: 'Technical Execution & Accuracy', points: 30 },
    { criterion: 'Documentation & Structure', points: 25 },
    { criterion: 'Professional Presentation', points: 15 },
  ]);

  const openAddTask = () => {
    setEditingTask(null);
    setTaskTitle('');
    setTaskShortDesc('');
    setTaskInstructions('');
    setTaskHours('4-6 hours');
    setTaskSubType('file_upload');
    setTaskRubric([
      { criterion: 'Requirements & Completeness', points: 30 },
      { criterion: 'Technical Execution & Accuracy', points: 30 },
      { criterion: 'Documentation & Structure', points: 25 },
      { criterion: 'Professional Presentation', points: 15 },
    ]);
    setShowTaskModal(true);
  };

  const openEditTask = (t: TaskItem) => {
    setEditingTask(t);
    setTaskTitle(t.title);
    setTaskShortDesc(t.shortDescription);
    setTaskInstructions(t.instructions);
    setTaskHours(t.estimatedHours || '4-6 hours');
    setTaskSubType(t.submissionType || 'file_upload');
    const rubricParsed = (t.rubric || []).map((r: any) => ({
      criterion: r.criterion || r.title || 'Evaluation Criterion',
      points: Number(r.points ?? (r.maxScore ?? 25)),
    }));
    setTaskRubric(rubricParsed.length > 0 ? rubricParsed : [
      { criterion: 'Requirements & Completeness', points: 30 },
      { criterion: 'Technical Execution & Accuracy', points: 30 },
      { criterion: 'Documentation & Structure', points: 25 },
      { criterion: 'Professional Presentation', points: 15 },
    ]);
    setShowTaskModal(true);
  };

  const currentRubricTotal = taskRubric.reduce((sum, r) => sum + (Number(r.points) || 0), 0);

  const handleTaskSubmit = (e: React.FormEvent) => {
    e.preventDefault();

    const payload = {
      title: taskTitle,
      short_description: taskShortDesc,
      instructions: taskInstructions,
      estimated_hours: taskHours,
      submission_type: taskSubType,
      submission_config: {
        type: taskSubType,
        passing_score: 60,
        requires_file: taskSubType === 'file_upload',
        requires_link: taskSubType === 'github_url',
      },
      deliverables: [
        { id: 'd1', title: 'Completed Project Deliverable', required: true },
      ],
      rubric: taskRubric,
    };

    if (editingTask) {
      router.patch(`/admin/programs/${program.id}/versions/${version.id}/tasks/${editingTask.id}`, payload, {
        onSuccess: () => setShowTaskModal(false),
      });
    } else {
      router.post(`/admin/programs/${program.id}/versions/${version.id}/tasks`, payload, {
        onSuccess: () => setShowTaskModal(false),
      });
    }
  };

  const handleDeleteTask = (t: TaskItem) => {
    if (!isDraft) return;
    if (confirm(`Remove Task #${t.taskNumber}: "${t.title}" from this draft version? Remaining draft tasks will be automatically re-sequenced.`)) {
      router.delete(`/admin/programs/${program.id}/versions/${version.id}/tasks/${t.id}`);
    }
  };

  const handlePublishConfirm = () => {
    router.post(`/admin/programs/${program.id}/versions/${version.id}/publish`, {}, {
      onSuccess: () => setShowPublishModal(false),
    });
  };

  return (
    <div className="flex flex-col gap-6">
      {/* Breadcrumb Header */}
      <div className="flex items-center gap-2 text-on-surface-variant font-label-md text-label-md">
        <Link href="/admin/programs" className="hover:text-on-surface transition-colors flex items-center gap-1">
          <ArrowLeft className="w-4 h-4" />
          <span>Programs</span>
        </Link>
        <ChevronRight className="w-3.5 h-3.5 text-outline" />
        <Link href={`/admin/programs/${program.id}`} className="hover:text-on-surface transition-colors">
          {program.title}
        </Link>
        <ChevronRight className="w-3.5 h-3.5 text-outline" />
        <Link href={`/admin/programs/${program.id}/versions`} className="hover:text-on-surface transition-colors">
          Batches & Curriculum
        </Link>
        <ChevronRight className="w-3.5 h-3.5 text-outline" />
        <span className="text-on-surface font-semibold">{version.batchName} ({version.versionNumber})</span>
      </div>

      {/* Hero Banner & Actions */}
      <div className="bg-surface-container-lowest rounded-2xl border border-outline-variant/30 p-6 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div className="flex flex-col gap-2 max-w-3xl">
          <div className="flex items-center gap-2 flex-wrap">
            <span className="px-2.5 py-0.5 rounded-full bg-primary-container text-on-primary-container text-[12px] font-bold">
              {version.batchName}
            </span>
            <span className="font-mono text-sm font-bold text-on-surface bg-surface-container px-2 py-0.5 rounded-md">
              Syllabus: {version.versionNumber}
            </span>
            <span
              className={`px-2.5 py-0.5 rounded-full text-[11px] font-bold uppercase tracking-wider ${version.status === 'published'
                  ? 'bg-emerald-50 text-emerald-700 border border-emerald-200'
                  : version.status === 'draft'
                    ? 'bg-amber-50 text-amber-700 border border-amber-200'
                    : 'bg-surface-container text-on-surface-variant border border-outline-variant/30'
                }`}
            >
              {version.status}
            </span>
            {version.status === 'published' && (
              <span
                className={`px-2.5 py-0.5 rounded-full text-[11px] font-bold uppercase tracking-wider ${version.enrollmentStatus === 'open'
                    ? 'bg-emerald-100 text-emerald-800 border border-emerald-300'
                    : 'bg-surface-container text-on-surface-variant border border-outline-variant/30'
                  }`}
              >
                {version.enrollmentStatus === 'open' ? 'Enrollment Open' : 'Enrollment Closed'}
              </span>
            )}
            {version.isCurrent && (
              <span className="px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-[11px] font-bold border border-emerald-300">
                Default for New Students
              </span>
            )}
            {version.isCurrent && (
              <span className="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-[10px] font-bold border border-emerald-300">
                Active for New Enrollments
              </span>
            )}
            <span className="text-body-sm text-on-surface-variant">
              Tasks: {tasks.length} · Enrolled Students: {version.enrollmentsCount}
            </span>
          </div>

          <h1 className="font-headline-lg text-headline-lg font-bold text-on-surface tracking-tight">
            {version.versionTitle}
          </h1>

          {version.changeSummary && (
            <p className="text-sm font-medium text-on-surface-variant bg-surface-container-low px-3 py-1.5 rounded-lg border border-outline-variant/20">
              <strong>Revision Notes:</strong> {version.changeSummary}
            </p>
          )}

          {version.versionDescription && (
            <p className="text-body-sm text-on-surface-variant">
              {version.versionDescription}
            </p>
          )}
        </div>

        <div className="flex flex-wrap items-center gap-3">
          {isDraft && (
            <>
              <button
                type="button"
                onClick={() => setShowEditMetadataModal(true)}
                className="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-surface-container hover:bg-surface-container-high text-on-surface font-label-md font-semibold transition-colors border border-outline-variant/30 cursor-pointer"
              >
                <Edit3 className="w-4 h-4 text-primary shrink-0" />
                <span>Edit Metadata</span>
              </button>
              <button
                type="button"
                onClick={openAddTask}
                className="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-surface-container hover:bg-surface-container-high text-on-surface font-label-md font-semibold transition-colors border border-outline-variant/30 cursor-pointer"
              >
                <Plus className="w-4 h-4 text-primary shrink-0" />
                <span>Add Task</span>
              </button>
              <button
                type="button"
                disabled={!validation.valid}
                onClick={() => setShowPublishModal(true)}
                className="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-label-md font-semibold transition-colors shadow-xs cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed"
              >
                <Send className="w-4 h-4 shrink-0" />
                <span>Publish Version</span>
              </button>
            </>
          )}

          {!isDraft && (
            <div className="flex items-center gap-2 text-xs text-on-surface-variant bg-surface-container-low px-3 py-2 rounded-xl border border-outline-variant/20">
              <Lock className="w-4 h-4 text-emerald-600 shrink-0" />
              <span>Published versions are immutable. Create a new draft to edit tasks.</span>
            </div>
          )}
        </div>
      </div>

      {/* Validation Banner for Drafts */}
      {isDraft && (
        <div
          className={`p-4 rounded-xl border ${validation.valid
              ? 'bg-emerald-50 border-emerald-200 text-emerald-900'
              : 'bg-red-50 border-red-200 text-red-900'
            }`}
        >
          <div className="flex items-start gap-3">
            {validation.valid ? (
              <CheckCircle2 className="w-5 h-5 text-emerald-600 shrink-0 mt-0.5" />
            ) : (
              <AlertCircle className="w-5 h-5 text-red-600 shrink-0 mt-0.5" />
            )}
            <div className="flex flex-col gap-1 text-sm">
              <span className="font-bold">
                {validation.valid
                  ? 'Curriculum Version Ready for Publication'
                  : 'Publication Blocked: Validation Errors Detected'}
              </span>
              {validation.valid ? (
                <p className="text-xs">
                  All {tasks.length} assignments have validated 100-point rubrics, passing scores of 60, and contiguous milestone ordering.
                </p>
              ) : (
                <ul className="list-disc pl-5 text-xs flex flex-col gap-0.5 mt-1">
                  {validation.errors.map((err, idx) => (
                    <li key={idx} className="font-medium text-red-800">{err}</li>
                  ))}
                </ul>
              )}
            </div>
          </div>
        </div>
      )}

      {/* Tasks Table */}
      <div className="bg-surface-container-lowest rounded-2xl border border-outline-variant/30 overflow-hidden shadow-xs">
        <div className="px-6 py-4 border-b border-outline-variant/20 flex items-center justify-between">
          <div className="flex items-center gap-2">
            <ClipboardList className="w-5 h-5 text-primary shrink-0" />
            <h2 className="font-title-md font-bold text-on-surface">
              Curriculum Assignments ({tasks.length})
            </h2>
          </div>
          {isDraft && (
            <button
              type="button"
              onClick={openAddTask}
              className="text-xs font-bold text-primary hover:underline flex items-center gap-1 cursor-pointer"
            >
              <Plus className="w-4 h-4 shrink-0" />
              <span>Add Milestone Task</span>
            </button>
          )}
        </div>

        <div className="overflow-x-auto">
          <table className="w-full text-left border-collapse">
            <thead>
              <tr className="bg-surface-container-low text-on-surface-variant font-label-sm text-label-sm uppercase tracking-wider border-b border-outline-variant/20">
                <th className="py-3 px-4 w-16 text-center">#</th>
                <th className="py-3 px-6">Milestone Title</th>
                <th className="py-3 px-4">Submission Format</th>
                <th className="py-3 px-4 text-center">Passing Score</th>
                <th className="py-3 px-4 text-center">Rubric Total</th>
                {isDraft && <th className="py-3 px-6 text-right">Actions</th>}
              </tr>
            </thead>
            <tbody className="divide-y divide-outline-variant/10 font-body-sm text-body-sm text-on-surface">
              {tasks.map((t) => (
                <tr key={t.id} className="hover:bg-surface-container-low/40 transition-colors">
                  <td className="py-4 px-4 text-center font-mono font-bold text-primary">
                    {t.taskNumber}
                  </td>
                  <td className="py-4 px-6 max-w-lg">
                    <div className="font-bold text-on-surface">{t.title}</div>
                    <p className="text-xs text-on-surface-variant line-clamp-2 mt-0.5">
                      {t.shortDescription}
                    </p>
                  </td>
                  <td className="py-4 px-4">
                    <span className="px-2.5 py-1 rounded-lg bg-surface-container font-mono text-xs text-on-surface capitalize">
                      {t.submissionType.replace(/_/g, ' ')}
                    </span>
                  </td>
                  <td className="py-4 px-4 text-center">
                    <span className="px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 text-xs font-bold border border-emerald-200">
                      {t.passingScore} / 100
                    </span>
                  </td>
                  <td className="py-4 px-4 text-center">
                    <span
                      className={`px-2 py-0.5 rounded-full text-xs font-bold border ${t.totalRubricPoints === 100
                          ? 'bg-emerald-50 text-emerald-800 border-emerald-300'
                          : 'bg-red-50 text-red-800 border-red-300'
                        }`}
                    >
                      {t.totalRubricPoints} pts
                    </span>
                  </td>
                  {isDraft && (
                    <td className="py-4 px-6 text-right">
                      <div className="flex items-center justify-end gap-2">
                        <button
                          type="button"
                          onClick={() => openEditTask(t)}
                          className="px-2.5 py-1 rounded-lg bg-surface-container hover:bg-surface-container-high text-xs font-semibold text-primary"
                        >
                          Edit
                        </button>
                        <button
                          type="button"
                          onClick={() => handleDeleteTask(t)}
                          className="px-2 py-1 rounded-lg hover:bg-red-50 text-xs font-semibold text-red-600"
                        >
                          Delete
                        </button>
                      </div>
                    </td>
                  )}
                </tr>
              ))}
            </tbody>
          </table>
        </div>
      </div>

      {/* Modal: Publish Confirmation */}
      {showPublishModal && (
        <div className="fixed inset-0 z-50 bg-black/60 backdrop-blur-xs flex items-center justify-center p-4">
          <div className="bg-surface-container-lowest rounded-2xl border border-outline-variant/30 shadow-2xl max-w-lg w-full p-6 flex flex-col gap-4">
            <div className="flex items-center gap-3 text-emerald-700">
              <Send className="w-6 h-6 shrink-0" />
              <h3 className="font-title-lg font-bold text-on-surface">Publish Curriculum & Activate Batch?</h3>
            </div>

            <p className="text-body-sm text-on-surface">
              You are about to publish <strong>{version.batchName}</strong> (Syllabus {version.versionNumber}: {version.versionTitle}) containing <strong>{tasks.length} milestone assignments</strong>.
            </p>

            <div className="bg-surface-container-low p-4 rounded-xl border border-outline-variant/20 flex flex-col gap-2 text-xs text-on-surface-variant">
              <div className="flex items-center gap-2 font-bold text-on-surface">
                <ShieldCheck className="w-4 h-4 text-emerald-600 shrink-0" />
                <span>Batch Enrollment & Student Protection Guarantees:</span>
              </div>
              <ul className="list-disc pl-5 flex flex-col gap-1">
                <li><strong>{version.batchName}</strong> will become the active batch for upcoming student enrollments.</li>
                <li>All historical students will remain safely pinned to their existing batch and curriculum.</li>
                <li>Previous batches will transition to closed/archived status without deleting submissions or certificates.</li>
                <li>No automatic student migration or progress transfer will occur.</li>
              </ul>
            </div>

            <div className="flex items-center justify-end gap-2 pt-2 border-t border-outline-variant/20">
              <button
                type="button"
                onClick={() => setShowPublishModal(false)}
                className="px-4 py-2 rounded-xl text-on-surface-variant hover:text-on-surface font-label-md"
              >
                Cancel
              </button>
              <button
                type="button"
                onClick={handlePublishConfirm}
                className="px-5 py-2 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-label-md font-semibold shadow-xs cursor-pointer"
              >
                Confirm & Activate Batch
              </button>
            </div>
          </div>
        </div>
      )}

      {/* Modal: Add/Edit Task */}
      {showTaskModal && (
        <div className="fixed inset-0 z-50 bg-black/60 backdrop-blur-xs flex items-center justify-center p-4">
          <div className="bg-surface-container-lowest rounded-2xl border border-outline-variant/30 shadow-2xl max-w-2xl w-full max-h-[90vh] overflow-hidden flex flex-col">
            <div className="px-6 py-4 border-b border-outline-variant/20 flex items-center justify-between bg-surface-container-low">
              <h3 className="font-title-md font-bold text-on-surface">
                {editingTask ? `Edit Milestone #${editingTask.taskNumber}` : 'Add New Milestone Task'}
              </h3>
              <button
                type="button"
                onClick={() => setShowTaskModal(false)}
                className="text-on-surface-variant hover:text-on-surface p-1 rounded-lg cursor-pointer"
              >
                <X className="w-5 h-5 shrink-0" />
              </button>
            </div>

            <form onSubmit={handleTaskSubmit} className="p-6 flex flex-col gap-4 overflow-y-auto">
              <div>
                <label className="block text-label-sm font-bold text-on-surface mb-1">
                  Milestone Title *
                </label>
                <input
                  type="text"
                  required
                  placeholder="e.g. Conduct Exploratory Data Analysis"
                  value={taskTitle}
                  onChange={(e) => setTaskTitle(e.target.value)}
                  className="w-full px-3 py-2 rounded-xl bg-surface-container-lowest border border-outline-variant/40 text-on-surface text-body-sm"
                />
              </div>

              <div>
                <label className="block text-label-sm font-bold text-on-surface mb-1">
                  Short Description *
                </label>
                <textarea
                  rows={2}
                  required
                  placeholder="Summary of milestone goals and learning expectations..."
                  value={taskShortDesc}
                  onChange={(e) => setTaskShortDesc(e.target.value)}
                  className="w-full px-3 py-2 rounded-xl bg-surface-container-lowest border border-outline-variant/40 text-on-surface text-body-sm"
                />
              </div>

              <div>
                <label className="block text-label-sm font-bold text-on-surface mb-1">
                  Detailed Instructions *
                </label>
                <textarea
                  rows={4}
                  required
                  placeholder="Step-by-step instructions for the student deliverable..."
                  value={taskInstructions}
                  onChange={(e) => setTaskInstructions(e.target.value)}
                  className="w-full px-3 py-2 rounded-xl bg-surface-container-lowest border border-outline-variant/40 text-on-surface text-body-sm"
                />
              </div>

              <div className="grid grid-cols-2 gap-4">
                <div>
                  <label className="block text-label-sm font-bold text-on-surface mb-1">
                    Submission Format *
                  </label>
                  <select
                    value={taskSubType}
                    onChange={(e) => setTaskSubType(e.target.value)}
                    className="w-full px-3 py-2 rounded-xl bg-surface-container-lowest border border-outline-variant/40 text-on-surface text-body-sm"
                  >
                    <option value="file_upload">File Upload (Universal)</option>
                    <option value="github_url">GitHub URL</option>
                    <option value="code">Source Code</option>
                    <option value="spreadsheet">Spreadsheet (.xlsx)</option>
                    <option value="written_answer">Written Answer</option>
                    <option value="cybersecurity_report">Security Report</option>
                  </select>
                </div>
                <div>
                  <label className="block text-label-sm font-bold text-on-surface mb-1">
                    Estimated Hours
                  </label>
                  <input
                    type="text"
                    value={taskHours}
                    onChange={(e) => setTaskHours(e.target.value)}
                    className="w-full px-3 py-2 rounded-xl bg-surface-container-lowest border border-outline-variant/40 text-on-surface text-body-sm"
                  />
                </div>
              </div>

              {/* Rubric Criteria Builder */}
              <div className="pt-2 border-t border-outline-variant/20">
                <div className="flex items-center justify-between mb-2">
                  <label className="text-label-sm font-bold text-on-surface">
                    Grading Rubric Criteria (Must Equal Exactly 100 Points)
                  </label>
                  <span
                    className={`font-mono text-xs font-bold px-2 py-0.5 rounded-full border ${currentRubricTotal === 100
                        ? 'bg-emerald-50 text-emerald-800 border-emerald-300'
                        : 'bg-red-50 text-red-800 border-red-300'
                      }`}
                  >
                    Total: {currentRubricTotal} / 100
                  </span>
                </div>

                <div className="flex flex-col gap-2">
                  {taskRubric.map((r, i) => (
                    <div key={i} className="flex items-center gap-2">
                      <input
                        type="text"
                        placeholder="Criterion title"
                        value={r.criterion}
                        onChange={(e) => {
                          const updated = [...taskRubric];
                          updated[i].criterion = e.target.value;
                          setTaskRubric(updated);
                        }}
                        className="flex-1 px-3 py-1.5 rounded-lg border border-outline-variant/40 text-xs"
                      />
                      <input
                        type="number"
                        min="1"
                        max="100"
                        placeholder="Points"
                        value={r.points}
                        onChange={(e) => {
                          const updated = [...taskRubric];
                          updated[i].points = Number(e.target.value);
                          setTaskRubric(updated);
                        }}
                        className="w-20 px-3 py-1.5 rounded-lg border border-outline-variant/40 text-xs text-center font-mono font-bold"
                      />
                      {taskRubric.length > 2 && (
                        <button
                          type="button"
                          onClick={() => setTaskRubric(taskRubric.filter((_, idx) => idx !== i))}
                          className="text-red-500 hover:text-red-700 p-1 cursor-pointer"
                        >
                          <X className="w-4 h-4 shrink-0" />
                        </button>
                      )}
                    </div>
                  ))}
                  <button
                    type="button"
                    onClick={() => setTaskRubric([...taskRubric, { criterion: 'New Criterion', points: 10 }])}
                    className="text-xs text-primary font-semibold hover:underline w-fit mt-1"
                  >
                    + Add Criterion
                  </button>
                </div>
              </div>

              <div className="flex items-center justify-end gap-2 pt-4 border-t border-outline-variant/20">
                <button
                  type="button"
                  onClick={() => setShowTaskModal(false)}
                  className="px-4 py-2 rounded-xl text-on-surface-variant hover:text-on-surface font-label-md"
                >
                  Cancel
                </button>
                <button
                  type="submit"
                  disabled={currentRubricTotal !== 100}
                  className="px-5 py-2 rounded-xl bg-primary hover:bg-primary/90 text-on-primary font-label-md font-semibold disabled:opacity-50"
                >
                  {editingTask ? 'Save Changes' : 'Add Milestone'}
                </button>
              </div>
            </form>
          </div>
        </div>
      )}

      {/* Modal: Edit Metadata */}
      {showEditMetadataModal && (
        <div className="fixed inset-0 z-50 bg-black/60 backdrop-blur-xs flex items-center justify-center p-4">
          <div className="bg-surface-container-lowest rounded-2xl border border-outline-variant/30 shadow-2xl max-w-lg w-full p-6 flex flex-col gap-4">
            <h3 className="font-title-md font-bold text-on-surface">Edit Draft Version Metadata</h3>
            <form onSubmit={handleMetadataSubmit} className="flex flex-col gap-4">
              <div>
                <label className="block text-label-sm font-bold text-on-surface mb-1">
                  Version Title
                </label>
                <input
                  type="text"
                  required
                  value={metaData.version_title}
                  onChange={(e) => setMetaData('version_title', e.target.value)}
                  className="w-full px-3 py-2 rounded-xl border border-outline-variant/40 text-sm"
                />
              </div>
              <div>
                <label className="block text-label-sm font-bold text-on-surface mb-1">
                  Change Summary / Rationale
                </label>
                <textarea
                  rows={3}
                  value={metaData.change_summary}
                  onChange={(e) => setMetaData('change_summary', e.target.value)}
                  className="w-full px-3 py-2 rounded-xl border border-outline-variant/40 text-sm"
                />
              </div>
              <div>
                <label className="block text-label-sm font-bold text-on-surface mb-1">
                  Description
                </label>
                <textarea
                  rows={2}
                  value={metaData.version_description}
                  onChange={(e) => setMetaData('version_description', e.target.value)}
                  className="w-full px-3 py-2 rounded-xl border border-outline-variant/40 text-sm"
                />
              </div>
              <div className="flex justify-end gap-2 pt-2 border-t border-outline-variant/20">
                <button
                  type="button"
                  onClick={() => setShowEditMetadataModal(false)}
                  className="px-4 py-2 rounded-xl text-on-surface-variant font-label-md"
                >
                  Cancel
                </button>
                <button
                  type="submit"
                  disabled={metaProcessing}
                  className="px-5 py-2 rounded-xl bg-primary text-on-primary font-semibold text-sm"
                >
                  Save Metadata
                </button>
              </div>
            </form>
          </div>
        </div>
      )}
    </div>
  );
};

(CurriculumVersionDetailPage as any).layout = (page: React.ReactNode) => (
  <AdminLayout>{page}</AdminLayout>
);

export default CurriculumVersionDetailPage;
