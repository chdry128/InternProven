import React, { useState } from 'react';
import { Link, useForm } from '@inertiajs/react';
import { AdminLayout } from '../../layouts/admin-layout';

interface TaskItem {
  id: string;
  taskNumber: number;
  title: string;
  shortDescription: string;
  instructions: string;
  estimatedHours: string;
  submissionType: string;
  rubric: Array<{ criterion: string; points: number }>;
  deliverables: string[];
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

  // Form for adding task
  const { data, setData, post, processing, reset } = useForm({
    title: '',
    short_description: '',
    instructions: '',
    submission_type: 'file_upload',
    estimated_hours: '4-6 hours',
  });

  const handleAddTask = (e: React.FormEvent) => {
    e.preventDefault();
    post(`/admin/programs/${program.id}/tasks`, {
      onSuccess: () => {
        setShowAddTaskModal(false);
        reset();
      },
    });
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
            <span className="text-body-sm text-on-surface-variant">
              {program.estimatedDuration} · {program.weeklyEffort}
            </span>
          </div>

          <h1 className="font-headline-lg text-headline-lg font-bold text-on-surface tracking-tight">
            {program.title}
          </h1>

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
                        {task.rubric.map((r, i) => (
                          <span
                            key={i}
                            className="px-2 py-0.5 bg-surface-container-lowest rounded text-[11px] text-on-surface font-medium border border-outline-variant/20"
                          >
                            {r.criterion}: <strong>{r.points} pts</strong>
                          </span>
                        ))}
                      </div>
                    </div>
                  )}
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
                        {student.status === 'completed' ? 'Completed' : 'In Progress'}
                      </span>
                    </div>

                    <div className="flex items-center justify-between text-[11px] text-on-surface-variant font-medium pt-1">
                      <span>Completed {student.completedTasks} of {program.totalTasks} tasks</span>
                      <span className="font-bold text-on-surface">{student.progressPercent}%</span>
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

      {/* Add Task Modal */}
      {showAddTaskModal && (
        <div className="fixed inset-0 z-50 bg-black/50 backdrop-blur-xs flex items-center justify-center p-4">
          <div className="bg-surface-container-lowest rounded-2xl border border-outline-variant/30 shadow-xl max-w-xl w-full p-6 flex flex-col gap-4">
            <div className="flex items-center justify-between pb-2 border-b border-outline-variant/20">
              <h2 className="font-headline-sm text-headline-sm font-bold text-on-surface">
                Add Milestone Task
              </h2>
              <button
                type="button"
                onClick={() => setShowAddTaskModal(false)}
                className="text-on-surface-variant hover:text-on-surface p-1"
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
                  value={data.title}
                  onChange={(e) => setData('title', e.target.value)}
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
                  value={data.short_description}
                  onChange={(e) => setData('short_description', e.target.value)}
                  className="w-full px-3 py-2 rounded-lg bg-surface-container-low border border-outline-variant/40 text-on-surface focus:border-primary focus:outline-none"
                />
              </div>

              <div className="grid grid-cols-2 gap-3">
                <div>
                  <label className="block text-label-md font-semibold text-on-surface mb-1">
                    Submission Format *
                  </label>
                  <select
                    value={data.submission_type}
                    onChange={(e) => setData('submission_type', e.target.value)}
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
                    value={data.estimated_hours}
                    onChange={(e) => setData('estimated_hours', e.target.value)}
                    className="w-full px-3 py-2 rounded-lg bg-surface-container-low border border-outline-variant/40 text-on-surface focus:border-primary focus:outline-none"
                  />
                </div>
              </div>

              <div>
                <label className="block text-label-md font-semibold text-on-surface mb-1">
                  Full Instructions & Rubric Guidance *
                </label>
                <textarea
                  required
                  rows={4}
                  placeholder="Detailed step-by-step instructions for the student..."
                  value={data.instructions}
                  onChange={(e) => setData('instructions', e.target.value)}
                  className="w-full px-3 py-2 rounded-lg bg-surface-container-low border border-outline-variant/40 text-on-surface focus:border-primary focus:outline-none"
                />
              </div>

              <div className="flex items-center justify-end gap-3 pt-3 border-t border-outline-variant/20">
                <button
                  type="button"
                  onClick={() => setShowAddTaskModal(false)}
                  className="px-4 py-2 rounded-xl text-on-surface-variant hover:text-on-surface font-label-md text-label-md font-medium"
                >
                  Cancel
                </button>
                <button
                  type="submit"
                  disabled={processing}
                  className="px-5 py-2 rounded-xl bg-primary text-on-primary font-label-md text-label-md font-semibold hover:bg-primary/90 transition-all shadow-sm disabled:opacity-50"
                >
                  {processing ? 'Saving...' : 'Add Task'}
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
