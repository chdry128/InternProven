import React, { useState } from 'react';
import { Link, useForm, router } from '@inertiajs/react';
import { GitBranch } from 'lucide-react';
import { AdminLayout } from '../../layouts/admin-layout';

interface TaskItem {
  id: string;
  taskNumber: number;
  title: string;
  shortDescription: string;
  instructions: string;
  estimatedHours: string;
  submissionType: string;
  rubric: any[];
  deliverables: any[];
}

interface EnrolledStudentItem {
  id: number;
  studentName: string;
  studentEmail: string;
  status: string;
  completedTasks: number;
  progressPercent: number;
  enrolledAt: string;
}

interface ProgramDetailProps {
  program: {
    id: string;
    slug: string;
    title: string;
    discipline: string;
    level: string;
    totalTasks: number;
    estimatedDuration: string;
    weeklyEffort: string;
    description: string;
    shortDescription?: string;
    isFeatured?: boolean;
    enrollmentFee?: number | string;
    currency?: string;
    learningOutcomes: string[];
    prerequisites: string[];
    instructorName: string;
    instructorTitle: string;
    instructorOrganization: string;
    tasks: TaskItem[];
    enrolledStudents: EnrolledStudentItem[];
  };
}

export const ProgramDetailPage: React.FC<ProgramDetailProps> = ({ program }) => {
  const [showAddTaskModal, setShowAddTaskModal] = useState(false);
  const [showEditProgramModal, setShowEditProgramModal] = useState(false);
  const [editingTask, setEditingTask] = useState<TaskItem | null>(null);

  // Form for editing program metadata (is_featured, short_description, etc.)
  const {
    data: editProgramData,
    setData: setEditProgramData,
    patch: patchProgram,
    processing: editProgramProcessing,
  } = useForm({
    title: program.title,
    discipline: program.discipline,
    level: program.level,
    description: program.description,
    short_description: program.shortDescription || '',
    is_featured: !!program.isFeatured,
    enrollment_fee: (program as any).enrollmentFee ?? (program as any).enrollment_fee ?? 0,
    currency: (program as any).currency || 'NPR',
    academic_tier: (program as any).academicTier ?? (program as any).academic_tier ?? 'bachelor',
    estimated_duration: program.estimatedDuration,
    weekly_effort: program.weeklyEffort,
  });

  const handleUpdateProgram = (e: React.FormEvent) => {
    e.preventDefault();
    patchProgram(`/admin/programs/${program.id}`, {
      onSuccess: () => {
        setShowEditProgramModal(false);
      },
    });
  };

  // Form for adding task
  const { data: addData, setData: setAddData, post, processing: addProcessing, reset: resetAdd } = useForm({
    title: '',
    short_description: '',
    instructions: '',
    submission_type: 'file_upload',
    estimated_hours: '4-6 hours',
  });

  // State for editing task
  const [editFormData, setEditFormData] = useState({
    title: '',
    short_description: '',
    instructions: '',
    submission_type: 'file_upload',
    estimated_hours: '4-6 hours',
  });
  const [editProcessing, setEditProcessing] = useState(false);

  const handleAddTask = (e: React.FormEvent) => {
    e.preventDefault();
    post(`/admin/programs/${program.id}/tasks`, {
      onSuccess: () => {
        setShowAddTaskModal(false);
        resetAdd();
      },
    });
  };

  const handleOpenEditModal = (task: TaskItem) => {
    setEditingTask(task);
    setEditFormData({
      title: task.title,
      short_description: task.shortDescription || '',
      instructions: task.instructions || '',
      submission_type: task.submissionType || 'file_upload',
      estimated_hours: task.estimatedHours || '4-6 hours',
    });
  };

  const handleUpdateTask = (e: React.FormEvent) => {
    e.preventDefault();
    if (!editingTask) return;

    setEditProcessing(true);
    router.patch(
      `/admin/tasks/${editingTask.id}`,
      editFormData,
      {
        onSuccess: () => {
          setEditingTask(null);
          setEditProcessing(false);
        },
        onError: () => {
          setEditProcessing(false);
        },
      }
    );
  };

  const handleDeleteTask = (task: TaskItem) => {
    if (
      confirm(
        `Are you sure you want to delete Milestone Task ${task.taskNumber}: "${task.title}"?\n\nThis will permanently delete the task and any related student submissions.`
      )
    ) {
      router.delete(`/admin/tasks/${task.id}`);
    }
  };

  return (
    <div className="flex flex-col gap-6">
      {/* Breadcrumb & Navigation */}
      <div className="flex items-center gap-2 text-on-surface-variant font-label-md text-label-md">
        <Link href="/admin/programs" className="hover:text-on-surface transition-colors flex items-center gap-1">
          <span className="material-symbols-outlined text-[16px]">arrow_back</span>
          <span>Programs</span>
        </Link>
        <span className="material-symbols-outlined text-outline text-[14px]">chevron_right</span>
        <span className="text-on-surface font-semibold truncate">{program.title}</span>
      </div>

      {/* Program Hero Banner */}
      <div className="bg-surface-container-lowest rounded-2xl border border-outline-variant/30 p-6 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div className="flex flex-col gap-2 max-w-3xl">
          <div className="flex items-center gap-2 flex-wrap">
            <span className="px-2.5 py-0.5 rounded-full bg-primary-container text-on-primary-container text-[11px] font-bold">
              {program.discipline}
            </span>
            <span className="px-2.5 py-0.5 rounded-full bg-secondary-container text-on-secondary-container text-[11px] font-semibold">
              {program.level}
            </span>
            {program.isFeatured && (
              <span className="px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800 border border-emerald-300 text-[11px] font-bold flex items-center gap-1">
                <span className="material-symbols-outlined text-[13px] text-emerald-600">star</span>
                Featured on Homepage
              </span>
            )}
            <span className="text-body-sm text-on-surface-variant">
              {program.estimatedDuration} · {program.weeklyEffort}
            </span>
          </div>

          <h1 className="font-headline-lg text-headline-lg font-bold text-on-surface tracking-tight">
            {program.title}
          </h1>

          {program.shortDescription && (
            <p className="text-sm font-medium text-emerald-800 bg-emerald-50 px-3 py-1.5 rounded-lg border border-emerald-200/60 inline-block w-fit">
              Homepage Pitch: {program.shortDescription}
            </p>
          )}

          <p className="font-body-md text-body-md text-on-surface-variant">
            {program.description}
          </p>

          <div className="flex items-center gap-2 pt-2 text-label-md text-on-surface-variant">
            <span className="material-symbols-outlined text-[18px] text-primary">person</span>
            <span>
              Instructor: <strong className="text-on-surface">{program.instructorName}</strong> ({program.instructorTitle}, {program.instructorOrganization})
            </span>
          </div>
        </div>

        <div className="flex flex-col sm:flex-row md:flex-col gap-3 shrink-0">
          <Link
            href={`/admin/programs/${program.id}/versions`}
            className="inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl bg-secondary-container/50 hover:bg-secondary-container text-on-secondary-container font-label-md text-label-md font-semibold transition-colors border border-outline-variant/30 text-center cursor-pointer shadow-xs"
          >
            <GitBranch className="w-4 h-4 text-primary shrink-0" />
            <span>Curriculum Versions & Releases</span>
          </Link>
          <button
            type="button"
            onClick={() => setShowEditProgramModal(true)}
            className="inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-xl bg-surface-container hover:bg-surface-container-high text-on-surface font-label-md text-label-md font-semibold transition-colors border border-outline-variant/30 text-center cursor-pointer shadow-xs"
          >
            <span className="material-symbols-outlined text-[18px] text-primary">tune</span>
            <span>Edit Program Settings</span>
          </button>
          <button
            type="button"
            onClick={() => setShowAddTaskModal(true)}
            className="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-primary text-on-primary font-label-md text-label-md font-semibold hover:bg-primary/90 transition-all shadow-sm cursor-pointer"
          >
            <span className="material-symbols-outlined text-[20px]">add_task</span>
            <span>Add Milestone Task</span>
          </button>
          <Link
            href={`/internships/${program.slug}`}
            className="inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-xl bg-surface-container-low hover:bg-surface-container text-on-surface font-label-md text-label-md font-medium transition-colors border border-outline-variant/30 text-center"
          >
            <span className="material-symbols-outlined text-[18px]">visibility</span>
            <span>View Public Catalog</span>
          </Link>
        </div>
      </div>

      {/* 2-Column Content: Tasks & Enrolled Students */}
      <div className="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        {/* Left Column: Tasks / Syllabus (7 cols) */}
        <div className="lg:col-span-7 flex flex-col gap-4">
          <div className="flex items-center justify-between">
            <h2 className="font-headline-sm text-headline-sm font-bold text-on-surface flex items-center gap-2">
              <span className="material-symbols-outlined text-primary text-[24px]">assignment</span>
              <span>Milestone Tasks ({program.tasks.length})</span>
            </h2>
            <button
              type="button"
              onClick={() => setShowAddTaskModal(true)}
              className="text-primary hover:text-primary/80 font-label-md text-label-md font-semibold flex items-center gap-1 cursor-pointer"
            >
              <span className="material-symbols-outlined text-[18px]">add</span>
              <span>New Task</span>
            </button>
          </div>

          <div className="flex flex-col gap-3">
            {program.tasks.length === 0 ? (
              <div className="p-8 text-center bg-surface-container-lowest rounded-xl border border-outline-variant/30 text-on-surface-variant">
                No tasks created for this program yet. Click "Add Milestone Task" to get started.
              </div>
            ) : (
              program.tasks.map((task) => (
                <div
                  key={task.id}
                  className="p-5 rounded-xl bg-surface-container-lowest border border-outline-variant/30 shadow-xs flex flex-col gap-3 hover:border-outline-variant transition-colors"
                >
                  <div className="flex items-start justify-between gap-3">
                    <div className="flex items-center gap-3">
                      <div className="w-8 h-8 rounded-lg bg-surface-container-high text-primary flex items-center justify-center font-bold text-label-md shrink-0">
                        {task.taskNumber}
                      </div>
                      <div>
                        <h3 className="font-label-lg text-label-lg font-bold text-on-surface">
                          {task.title}
                        </h3>
                        <span className="text-[11px] text-on-surface-variant">
                          Est. Duration: {task.estimatedHours}
                        </span>
                      </div>
                    </div>

                    <span className="px-2.5 py-0.5 rounded-md bg-surface-container text-on-surface-variant text-[11px] font-semibold uppercase tracking-wider">
                      {task.submissionType.replace('_', ' ')}
                    </span>
                  </div>

                  <p className="text-body-sm text-on-surface-variant leading-relaxed">
                    {task.shortDescription}
                  </p>

                  {/* Rubric Criteria Summary */}
                  {task.rubric && task.rubric.length > 0 && (
                    <div className="bg-surface-container-low p-3 rounded-lg border border-outline-variant/20 flex flex-col gap-1.5">
                      <span className="text-[11px] font-bold uppercase tracking-wider text-on-surface-variant">
                        Evaluation Rubric
                      </span>
                      <div className="flex flex-wrap gap-2">
                        {task.rubric.map((r: any, i: number) => {
                          const criterion = r.criterion || r.title || 'Criterion';
                          const points = r.points || r.maxScore || 5;
                          return (
                            <span
                              key={i}
                              className="px-2 py-0.5 bg-surface-container-lowest rounded text-[11px] text-on-surface font-medium border border-outline-variant/20"
                            >
                              {criterion}: <strong>{points} pts</strong>
                            </span>
                          );
                        })}
                      </div>
                    </div>
                  )}

                  {/* Action Toolbar: Edit & Delete */}
                  <div className="flex items-center gap-2 pt-3 border-t border-outline-variant/15 justify-end">
                    <button
                      type="button"
                      onClick={() => handleOpenEditModal(task)}
                      className="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-surface-container hover:bg-surface-container-high text-on-surface text-label-sm font-semibold transition-colors cursor-pointer border border-outline-variant/20"
                      title="Edit Task Details"
                    >
                      <span className="material-symbols-outlined text-[16px] text-primary">edit</span>
                      <span>Edit Task</span>
                    </button>

                    <button
                      type="button"
                      onClick={() => handleDeleteTask(task)}
                      className="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-rose-500/10 hover:bg-rose-500/20 text-rose-700 text-label-sm font-semibold border border-rose-500/20 transition-colors cursor-pointer"
                      title="Delete this milestone task"
                    >
                      <span className="material-symbols-outlined text-[16px]">delete</span>
                      <span>Delete</span>
                    </button>
                  </div>
                </div>
              ))
            )}
          </div>
        </div>

        {/* Right Column: Enrolled Students & Progress (5 cols) */}
        <div className="lg:col-span-5 flex flex-col gap-4">
          <h2 className="font-headline-sm text-headline-sm font-bold text-on-surface flex items-center gap-2">
            <span className="material-symbols-outlined text-secondary text-[24px]">group</span>
            <span>Enrolled Students ({program.enrolledStudents.length})</span>
          </h2>

          <div className="bg-surface-container-lowest rounded-xl border border-outline-variant/30 shadow-xs overflow-hidden">
            {program.enrolledStudents.length === 0 ? (
              <div className="p-8 text-center text-on-surface-variant text-body-sm">
                No students enrolled in this program yet.
              </div>
            ) : (
              <div className="divide-y divide-outline-variant/15">
                {program.enrolledStudents.map((student) => (
                  <div key={student.id} className="p-4 flex flex-col gap-2 hover:bg-surface-container-low/40 transition-colors">
                    <div className="flex items-center justify-between">
                      <div className="flex flex-col">
                        <span className="font-label-md text-label-md font-semibold text-on-surface">
                          {student.studentName}
                        </span>
                        <span className="text-[11px] text-on-surface-variant">
                          {student.studentEmail}
                        </span>
                      </div>
                      <span
                        className={`px-2 py-0.5 rounded-full text-[11px] font-bold ${
                          student.status === 'completed'
                            ? 'bg-primary-fixed/30 text-primary'
                            : 'bg-secondary-container/30 text-on-secondary-container'
                        }`}
                      >
                        {student.status}
                      </span>
                    </div>

                    <div className="flex items-center justify-between text-body-sm text-on-surface-variant">
                      <span>Tasks: {student.completedTasks}/{program.totalTasks}</span>
                      <span className="font-semibold text-primary">{student.progressPercent}%</span>
                    </div>

                    <div className="w-full bg-surface-container-high rounded-full h-1.5 overflow-hidden">
                      <div
                        className="bg-primary h-1.5 rounded-full transition-all"
                        style={{ width: `${Math.min(100, student.progressPercent)}%` }}
                      />
                    </div>
                  </div>
                ))}
              </div>
            )}
          </div>
        </div>
      </div>

      {/* Edit Program Settings Modal */}
      {showEditProgramModal && (
        <div className="fixed inset-0 z-50 bg-black/50 backdrop-blur-xs flex items-center justify-center p-4">
          <div
            role="dialog"
            aria-modal="true"
            aria-label="Edit Program Settings"
            className="bg-surface-container-lowest rounded-2xl border border-outline-variant/30 shadow-xl max-w-xl w-full p-6 flex flex-col gap-4 max-h-[90vh] overflow-y-auto"
          >
            <div className="flex items-center justify-between pb-2 border-b border-outline-variant/20">
              <h2 className="font-headline-sm text-headline-sm font-bold text-on-surface flex items-center gap-2">
                <span className="material-symbols-outlined text-primary">tune</span>
                <span>Edit Program Settings</span>
              </h2>
              <button
                type="button"
                onClick={() => setShowEditProgramModal(false)}
                className="p-1 rounded-lg text-on-surface-variant hover:bg-surface-container transition-colors cursor-pointer"
              >
                <span className="material-symbols-outlined text-[20px]">close</span>
              </button>
            </div>

            <form onSubmit={handleUpdateProgram} className="flex flex-col gap-4">
              <div>
                <label className="block text-label-md font-semibold text-on-surface mb-1">
                  Program Title *
                </label>
                <input
                  type="text"
                  required
                  value={editProgramData.title}
                  onChange={(e) => setEditProgramData('title', e.target.value)}
                  className="w-full px-3 py-2 rounded-lg bg-surface-container-low border border-outline-variant/40 text-on-surface focus:border-primary focus:outline-none"
                />
              </div>

              {/* Homepage Feature Toggle */}
              <div className="p-3.5 rounded-xl bg-surface-container-low/60 border border-outline-variant/30 flex items-start gap-3">
                <input
                  type="checkbox"
                  id="is_featured_checkbox"
                  checked={editProgramData.is_featured}
                  onChange={(e) => setEditProgramData('is_featured', e.target.checked)}
                  className="mt-1 h-4 w-4 rounded text-primary focus:ring-primary border-outline-variant cursor-pointer"
                />
                <label htmlFor="is_featured_checkbox" className="text-body-sm text-on-surface cursor-pointer select-none">
                  <span className="font-semibold block text-on-surface">Feature this internship on the homepage</span>
                  <span className="text-[12px] text-on-surface-variant">
                    When checked, this program will appear in the curated "Featured Programs" grid on the public landing page.
                  </span>
                </label>
              </div>

              {/* Short Description */}
              <div>
                <div className="flex items-center justify-between mb-1">
                  <label className="block text-label-md font-semibold text-on-surface">
                    Short Description (max 120 chars, shown on homepage cards)
                  </label>
                  <span className={`text-[11px] ${editProgramData.short_description.length > 120 ? 'text-error font-bold' : 'text-on-surface-variant'}`}>
                    {editProgramData.short_description.length}/120
                  </span>
                </div>
                <input
                  type="text"
                  maxLength={120}
                  placeholder="e.g., Build responsive frontends and APIs with modern web standards."
                  value={editProgramData.short_description}
                  onChange={(e) => setEditProgramData('short_description', e.target.value)}
                  className="w-full px-3 py-2 rounded-lg bg-surface-container-low border border-outline-variant/40 text-on-surface focus:border-primary focus:outline-none text-sm"
                />
              </div>

              <div className="grid grid-cols-2 gap-3">
                <div>
                  <label className="block text-label-md font-semibold text-on-surface mb-1">
                    Discipline *
                  </label>
                  <input
                    type="text"
                    required
                    value={editProgramData.discipline}
                    onChange={(e) => setEditProgramData('discipline', e.target.value)}
                    className="w-full px-3 py-2 rounded-lg bg-surface-container-low border border-outline-variant/40 text-on-surface focus:border-primary focus:outline-none"
                  />
                </div>
                <div>
                  <label className="block text-label-md font-semibold text-on-surface mb-1">
                    Level *
                  </label>
                  <select
                    value={editProgramData.level}
                    onChange={(e) => setEditProgramData('level', e.target.value)}
                    className="w-full px-3 py-2 rounded-lg bg-surface-container-low border border-outline-variant/40 text-on-surface focus:border-primary focus:outline-none"
                  >
                    <option value="Beginner">Beginner</option>
                    <option value="Intermediate">Intermediate</option>
                    <option value="Advanced">Advanced</option>
                  </select>
                </div>
              </div>

              <div>
                <label className="block text-label-md font-semibold text-on-surface mb-1">
                  Full Program Description *
                </label>
                <textarea
                  required
                  rows={4}
                  value={editProgramData.description}
                  onChange={(e) => setEditProgramData('description', e.target.value)}
                  className="w-full px-3 py-2 rounded-lg bg-surface-container-low border border-outline-variant/40 text-on-surface focus:border-primary focus:outline-none"
                />
              </div>

              <div className="grid grid-cols-2 gap-3">
                <div>
                  <label className="block text-label-md font-semibold text-on-surface mb-1">
                    Duration
                  </label>
                  <input
                    type="text"
                    value={editProgramData.estimated_duration}
                    onChange={(e) => setEditProgramData('estimated_duration', e.target.value)}
                    className="w-full px-3 py-2 rounded-lg bg-surface-container-low border border-outline-variant/40 text-on-surface focus:border-primary focus:outline-none"
                  />
                </div>
                <div>
                  <label className="block text-label-md font-semibold text-on-surface mb-1">
                    Weekly Effort
                  </label>
                  <input
                    type="text"
                    value={editProgramData.weekly_effort}
                    onChange={(e) => setEditProgramData('weekly_effort', e.target.value)}
                    className="w-full px-3 py-2 rounded-lg bg-surface-container-low border border-outline-variant/40 text-on-surface focus:border-primary focus:outline-none"
                  />
                </div>
              </div>

              <div className="grid grid-cols-2 gap-3">
                <div>
                  <label className="block text-label-md font-semibold text-on-surface mb-1">
                    Enrollment Fee (NPR)
                  </label>
                  <input
                    type="number"
                    min="0"
                    step="50"
                    value={editProgramData.enrollment_fee}
                    onChange={(e) => setEditProgramData('enrollment_fee', parseFloat(e.target.value) || 0)}
                    placeholder="0.00 for Free"
                    className="w-full px-3 py-2 rounded-lg bg-surface-container-low border border-outline-variant/40 text-on-surface focus:border-primary focus:outline-none"
                  />
                  <span className="text-[11px] text-on-surface-variant">0.00 = Instant free enrollment</span>
                </div>
                <div>
                  <label className="block text-label-md font-semibold text-on-surface mb-1">
                    Currency
                  </label>
                  <input
                    type="text"
                    value={editProgramData.currency}
                    disabled
                    className="w-full px-3 py-2 rounded-lg bg-surface-container-low border border-outline-variant/40 text-on-surface-variant font-mono"
                  />
                  <span className="text-[11px] text-on-surface-variant">Fixed to NPR</span>
                </div>
              </div>

              <div>
                <label className="block text-label-md font-semibold text-on-surface mb-1">
                  Educational Tier
                </label>
                <select
                  value={editProgramData.academic_tier}
                  onChange={(e) => setEditProgramData('academic_tier', e.target.value)}
                  className="w-full px-3 py-2 rounded-lg bg-surface-container-low border border-outline-variant/40 text-on-surface focus:border-primary focus:outline-none"
                >
                  <option value="bachelor">Bachelor & Professional</option>
                  <option value="junior">+2 / InternProven Junior</option>
                </select>
                <span className="text-[11px] text-on-surface-variant">Determines educational positioning and curriculum connection displays</span>
              </div>

              <div className="flex items-center justify-end gap-3 pt-3 border-t border-outline-variant/20">
                <button
                  type="button"
                  onClick={() => setShowEditProgramModal(false)}
                  className="px-4 py-2 rounded-xl text-on-surface-variant hover:text-on-surface font-label-md text-label-md font-medium cursor-pointer"
                >
                  Cancel
                </button>
                <button
                  type="submit"
                  disabled={editProgramProcessing}
                  className="px-5 py-2 rounded-xl bg-primary text-on-primary font-label-md text-label-md font-semibold hover:bg-primary/90 transition-all shadow-sm disabled:opacity-50 cursor-pointer"
                >
                  {editProgramProcessing ? 'Saving...' : 'Save Settings'}
                </button>
              </div>
            </form>
          </div>
        </div>
      )}

      {/* Add Task Modal */}
      {showAddTaskModal && (
        <div className="fixed inset-0 z-50 bg-black/50 backdrop-blur-xs flex items-center justify-center p-4">
          <div
            role="dialog"
            aria-modal="true"
            aria-label="Add Milestone Task"
            className="bg-surface-container-lowest rounded-2xl border border-outline-variant/30 shadow-xl max-w-xl w-full p-6 flex flex-col gap-4 max-h-[90vh] overflow-y-auto"
          >
            <div className="flex items-center justify-between pb-2 border-b border-outline-variant/20">
              <h2 className="font-headline-sm text-headline-sm font-bold text-on-surface">
                Add Milestone Task
              </h2>
              <button
                type="button"
                onClick={() => setShowAddTaskModal(false)}
                className="text-on-surface-variant hover:text-on-surface p-1 cursor-pointer"
              >
                <span className="material-symbols-outlined text-[20px]">close</span>
              </button>
            </div>

            <form onSubmit={handleAddTask} className="flex flex-col gap-4">
              <div>
                <label className="block text-label-md font-semibold text-on-surface mb-1">
                  Task Title *
                </label>
                <input
                  type="text"
                  required
                  placeholder="e.g. DCF Valuation Model & Sensitivity Table"
                  value={addData.title}
                  onChange={(e) => setAddData('title', e.target.value)}
                  className="w-full px-3 py-2 rounded-lg bg-surface-container-low border border-outline-variant/40 text-on-surface focus:border-primary focus:outline-none"
                />
              </div>

              <div>
                <label className="block text-label-md font-semibold text-on-surface mb-1">
                  Short Description *
                </label>
                <input
                  type="text"
                  required
                  placeholder="Brief summary of expected deliverable..."
                  value={addData.short_description}
                  onChange={(e) => setAddData('short_description', e.target.value)}
                  className="w-full px-3 py-2 rounded-lg bg-surface-container-low border border-outline-variant/40 text-on-surface focus:border-primary focus:outline-none"
                />
              </div>

              <div className="grid grid-cols-2 gap-3">
                <div>
                  <label className="block text-label-md font-semibold text-on-surface mb-1">
                    Submission Format *
                  </label>
                  <select
                    value={addData.submission_type}
                    onChange={(e) => setAddData('submission_type', e.target.value)}
                    className="w-full px-3 py-2 rounded-lg bg-surface-container-low border border-outline-variant/40 text-on-surface focus:border-primary focus:outline-none"
                  >
                    <option value="code">In-browser Code</option>
                    <option value="github_url">GitHub Repository Link</option>
                    <option value="file_upload">PDF / File Document</option>
                    <option value="spreadsheet">Financial Spreadsheet</option>
                    <option value="written_answer">Executive Written Brief</option>
                    <option value="cybersecurity_report">Vulnerability Audit Report</option>
                  </select>
                </div>
                <div>
                  <label className="block text-label-md font-semibold text-on-surface mb-1">
                    Estimated Time
                  </label>
                  <input
                    type="text"
                    value={addData.estimated_hours}
                    onChange={(e) => setAddData('estimated_hours', e.target.value)}
                    className="w-full px-3 py-2 rounded-lg bg-surface-container-low border border-outline-variant/40 text-on-surface focus:border-primary focus:outline-none"
                  />
                </div>
              </div>

              <div>
                <label className="block text-label-md font-semibold text-on-surface mb-1">
                  Full Instructions & Deliverable Guidance *
                </label>
                <textarea
                  required
                  rows={4}
                  placeholder="Detailed step-by-step instructions for the student..."
                  value={addData.instructions}
                  onChange={(e) => setAddData('instructions', e.target.value)}
                  className="w-full px-3 py-2 rounded-lg bg-surface-container-low border border-outline-variant/40 text-on-surface focus:border-primary focus:outline-none"
                />
              </div>

              <div className="flex items-center justify-end gap-3 pt-3 border-t border-outline-variant/20">
                <button
                  type="button"
                  onClick={() => setShowAddTaskModal(false)}
                  className="px-4 py-2 rounded-xl text-on-surface-variant hover:text-on-surface font-label-md text-label-md font-medium cursor-pointer"
                >
                  Cancel
                </button>
                <button
                  type="submit"
                  disabled={addProcessing}
                  className="px-5 py-2 rounded-xl bg-primary text-on-primary font-label-md text-label-md font-semibold hover:bg-primary/90 transition-all shadow-sm disabled:opacity-50 cursor-pointer"
                >
                  {addProcessing ? 'Saving...' : 'Add Task'}
                </button>
              </div>
            </form>
          </div>
        </div>
      )}

      {/* Edit Task Modal */}
      {editingTask && (
        <div className="fixed inset-0 z-50 bg-black/50 backdrop-blur-xs flex items-center justify-center p-4">
          <div
            role="dialog"
            aria-modal="true"
            aria-label={`Edit Task ${editingTask.taskNumber}`}
            className="bg-surface-container-lowest rounded-2xl border border-outline-variant/30 shadow-xl max-w-xl w-full p-6 flex flex-col gap-4 max-h-[90vh] overflow-y-auto"
          >
            <div className="flex items-center justify-between pb-2 border-b border-outline-variant/20">
              <div className="flex items-center gap-2">
                <span className="material-symbols-outlined text-primary text-[22px]">edit_note</span>
                <h2 className="font-headline-sm text-headline-sm font-bold text-on-surface">
                  Edit Task {editingTask.taskNumber}
                </h2>
              </div>
              <button
                type="button"
                onClick={() => setEditingTask(null)}
                className="text-on-surface-variant hover:text-on-surface p-1 cursor-pointer"
              >
                <span className="material-symbols-outlined text-[20px]">close</span>
              </button>
            </div>

            <form onSubmit={handleUpdateTask} className="flex flex-col gap-4">
              <div>
                <label className="block text-label-md font-semibold text-on-surface mb-1">
                  Task Title *
                </label>
                <input
                  type="text"
                  required
                  value={editFormData.title}
                  onChange={(e) => setEditFormData({ ...editFormData, title: e.target.value })}
                  className="w-full px-3 py-2 rounded-lg bg-surface-container-low border border-outline-variant/40 text-on-surface focus:border-primary focus:outline-none"
                />
              </div>

              <div>
                <label className="block text-label-md font-semibold text-on-surface mb-1">
                  Short Description *
                </label>
                <input
                  type="text"
                  required
                  value={editFormData.short_description}
                  onChange={(e) => setEditFormData({ ...editFormData, short_description: e.target.value })}
                  className="w-full px-3 py-2 rounded-lg bg-surface-container-low border border-outline-variant/40 text-on-surface focus:border-primary focus:outline-none"
                />
              </div>

              <div className="grid grid-cols-2 gap-3">
                <div>
                  <label className="block text-label-md font-semibold text-on-surface mb-1">
                    Submission Format *
                  </label>
                  <select
                    value={editFormData.submission_type}
                    onChange={(e) => setEditFormData({ ...editFormData, submission_type: e.target.value })}
                    className="w-full px-3 py-2 rounded-lg bg-surface-container-low border border-outline-variant/40 text-on-surface focus:border-primary focus:outline-none"
                  >
                    <option value="code">In-browser Code</option>
                    <option value="github_url">GitHub Repository Link</option>
                    <option value="file_upload">PDF / File Document</option>
                    <option value="spreadsheet">Financial Spreadsheet</option>
                    <option value="written_answer">Executive Written Brief</option>
                    <option value="cybersecurity_report">Vulnerability Audit Report</option>
                  </select>
                </div>
                <div>
                  <label className="block text-label-md font-semibold text-on-surface mb-1">
                    Estimated Time
                  </label>
                  <input
                    type="text"
                    value={editFormData.estimated_hours}
                    onChange={(e) => setEditFormData({ ...editFormData, estimated_hours: e.target.value })}
                    className="w-full px-3 py-2 rounded-lg bg-surface-container-low border border-outline-variant/40 text-on-surface focus:border-primary focus:outline-none"
                  />
                </div>
              </div>

              <div>
                <label className="block text-label-md font-semibold text-on-surface mb-1">
                  Full Instructions & Deliverable Guidance *
                </label>
                <textarea
                  required
                  rows={4}
                  value={editFormData.instructions}
                  onChange={(e) => setEditFormData({ ...editFormData, instructions: e.target.value })}
                  className="w-full px-3 py-2 rounded-lg bg-surface-container-low border border-outline-variant/40 text-on-surface focus:border-primary focus:outline-none"
                />
              </div>

              <div className="flex items-center justify-end gap-3 pt-3 border-t border-outline-variant/20">
                <button
                  type="button"
                  onClick={() => setEditingTask(null)}
                  className="px-4 py-2 rounded-xl text-on-surface-variant hover:text-on-surface font-label-md text-label-md font-medium cursor-pointer"
                >
                  Cancel
                </button>
                <button
                  type="submit"
                  disabled={editProcessing}
                  className="px-5 py-2 rounded-xl bg-primary text-on-primary font-label-md text-label-md font-semibold hover:bg-primary/90 transition-all shadow-sm disabled:opacity-50 cursor-pointer"
                >
                  {editProcessing ? 'Updating...' : 'Save Changes'}
                </button>
              </div>
            </form>
          </div>
        </div>
      )}
    </div>
  );
};

(ProgramDetailPage as any).layout = (page: React.ReactNode) => (
  <AdminLayout currentPath="programs">{page}</AdminLayout>
);

export default ProgramDetailPage;
