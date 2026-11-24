import React, { useState } from 'react';
import { Link, useForm } from '@inertiajs/react';
import { Plus, Search, GitBranch, BookOpen, X } from 'lucide-react';
import { AdminLayout } from '../../layouts/admin-layout';

interface ProgramItem {
  id: string;
  slug: string;
  title: string;
  discipline: string;
  level: string;
  totalTasks: number;
  estimatedDuration: string;
  weeklyEffort: string;
  description: string;
  instructorName: string;
  instructorTitle: string;
  featured: boolean;
  recommended: boolean;
  enrollmentFee?: number | string;
  currency?: string;
  enrollmentsCount: number;
  completedCount: number;
}

interface ProgramsListProps {
  programs?: ProgramItem[];
  stats?: {
    totalPrograms: number;
    totalEnrollments: number;
    totalCompleted: number;
    activeDisciplines: number;
  };
  disciplines?: string[];
  filters?: {
    discipline: string;
    search: string;
  };
}

export const ProgramsListPage: React.FC<ProgramsListProps> = ({
  programs = [],
  stats = { totalPrograms: 6, totalEnrollments: 4, totalCompleted: 1, activeDisciplines: 5 },
  disciplines = ['Technology & Development', 'AI & Data Science', 'Cybersecurity', 'Commerce & Finance', 'Marketing & Digital Media', 'Strategy & Management'],
  filters = { discipline: 'All', search: '' },
}) => {
  const [activeDiscipline, setActiveDiscipline] = useState(filters.discipline || 'All');
  const [searchQuery, setSearchQuery] = useState(filters.search || '');
  const [showCreateModal, setShowCreateModal] = useState(false);

  // Inertia form for creating new program
  const { data, setData, post, processing, errors, reset } = useForm({
    title: '',
    discipline: disciplines[0] || 'Technology & Development',
    level: 'Beginner',
    description: '',
    short_description: '',
    is_featured: false,
    enrollment_fee: 0,
    currency: 'NPR',
    estimated_duration: '4-6 weeks',
    weekly_effort: '6-8 hrs/week',
    instructor_name: 'Dr. Aruna Shakya',
    instructor_title: 'Platform Academic Lead',
    instructor_organization: 'InternProven Academic Network',
  });

  const handleCreateProgram = (e: React.FormEvent) => {
    e.preventDefault();
    post('/admin/programs', {
      onSuccess: () => {
        setShowCreateModal(false);
        reset();
      },
    });
  };

  const filteredPrograms = programs.filter((p) => {
    const matchesDiscipline = activeDiscipline === 'All' || p.discipline === activeDiscipline;
    const matchesSearch =
      !searchQuery ||
      p.title.toLowerCase().includes(searchQuery.toLowerCase()) ||
      p.description.toLowerCase().includes(searchQuery.toLowerCase());
    return matchesDiscipline && matchesSearch;
  });

  return (
    <div className="flex flex-col gap-6">
      {/* Page Header */}
      <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
          <h1 className="font-headline-lg text-headline-lg font-bold text-on-surface tracking-tight">
            Internship Programs
          </h1>
          <p className="font-body-md text-body-md text-on-surface-variant">
            Manage multi-disciplinary virtual internship curriculums, milestone tasks, and student enrollment pipelines.
          </p>
        </div>
        <button
          type="button"
          onClick={() => setShowCreateModal(true)}
          className="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-primary text-on-primary font-label-md text-label-md font-semibold hover:bg-primary/90 transition-all shadow-sm cursor-pointer self-start sm:self-auto"
        >
          <Plus className="w-4 h-4" />
          <span>Create Program</span>
        </button>
      </div>

      {/* Stats Grid */}
      <div className="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div className="p-4 rounded-xl bg-surface-container-lowest border border-outline-variant/30 shadow-xs flex flex-col gap-1">
          <span className="text-body-sm text-on-surface-variant font-medium">Total Programs</span>
          <span className="text-headline-md font-bold text-on-surface">{stats.totalPrograms}</span>
        </div>
        <div className="p-4 rounded-xl bg-surface-container-lowest border border-outline-variant/30 shadow-xs flex flex-col gap-1">
          <span className="text-body-sm text-on-surface-variant font-medium">Active Enrollments</span>
          <span className="text-headline-md font-bold text-primary">{stats.totalEnrollments}</span>
        </div>
        <div className="p-4 rounded-xl bg-surface-container-lowest border border-outline-variant/30 shadow-xs flex flex-col gap-1">
          <span className="text-body-sm text-on-surface-variant font-medium">Completed Graduates</span>
          <span className="text-headline-md font-bold text-tertiary">{stats.totalCompleted}</span>
        </div>
        <div className="p-4 rounded-xl bg-surface-container-lowest border border-outline-variant/30 shadow-xs flex flex-col gap-1">
          <span className="text-body-sm text-on-surface-variant font-medium">Disciplines Covered</span>
          <span className="text-headline-md font-bold text-secondary">{stats.activeDisciplines}</span>
        </div>
      </div>

      {/* Filter and Search Bar */}
      <div className="flex flex-col md:flex-row md:items-center justify-between gap-4 bg-surface-container-lowest p-4 rounded-xl border border-outline-variant/30 shadow-xs">
        {/* Discipline Pills */}
        <div className="flex items-center gap-2 overflow-x-auto pb-1 md:pb-0 scrollbar-none">
          {['All', ...disciplines].map((d) => (
            <button
              key={d}
              type="button"
              onClick={() => setActiveDiscipline(d)}
              className={`px-3 py-1.5 rounded-lg text-label-sm font-semibold whitespace-nowrap transition-colors cursor-pointer ${
                activeDiscipline === d
                  ? 'bg-primary text-on-primary shadow-xs'
                  : 'bg-surface-container-low text-on-surface-variant hover:text-on-surface hover:bg-surface-container'
              }`}
            >
              {d}
            </button>
          ))}
        </div>

        {/* Search Input */}
        <div className="relative min-w-[240px]">
          <Search className="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-outline" />
          <input
            type="text"
            placeholder="Search programs..."
            value={searchQuery}
            onChange={(e) => setSearchQuery(e.target.value)}
            className="w-full pl-9 pr-3 py-2 bg-surface-container-low border border-outline-variant/30 rounded-lg text-body-sm text-on-surface placeholder:text-outline focus:outline-none focus:border-primary transition-colors"
          />
        </div>
      </div>

      {/* Programs List Table */}
      <div className="bg-surface-container-lowest rounded-xl border border-outline-variant/30 shadow-xs overflow-hidden">
        <div className="responsive-table-container">
          <table className="min-w-[750px] w-full text-left border-collapse">
            <thead>
              <tr className="border-b border-outline-variant/20 bg-surface-container-low text-on-surface-variant text-[11px] font-bold uppercase tracking-wider">
                <th className="py-3 px-4">Program Title</th>
                <th className="py-3 px-4">Discipline & Level</th>
                <th className="py-3 px-4 text-center">Milestones</th>
                <th className="py-3 px-4 text-center">Enrolled</th>
                <th className="py-3 px-4 text-center">Completed</th>
                <th className="py-3 px-4 text-right">Actions</th>
              </tr>
            </thead>
            <tbody className="divide-y divide-outline-variant/15 text-body-sm">
              {filteredPrograms.length === 0 ? (
                <tr>
                  <td colSpan={6} className="text-center py-10 text-on-surface-variant">
                    No programs found matching the filters.
                  </td>
                </tr>
              ) : (
                filteredPrograms.map((program) => (
                  <tr key={program.id} className="hover:bg-surface-container-low/50 transition-colors">
                    <td className="py-3.5 px-4 font-medium text-on-surface">
                      <Link
                        href={`/admin/programs/${program.id}`}
                        className="hover:text-primary transition-colors font-semibold flex flex-col"
                      >
                        <span>{program.title}</span>
                        <span className="text-[11px] text-on-surface-variant font-normal">
                          {program.estimatedDuration} · {program.weeklyEffort}
                        </span>
                      </Link>
                    </td>
                    <td className="py-3.5 px-4">
                      <div className="flex items-center gap-1.5 flex-wrap">
                        <span className="px-2 py-0.5 rounded-md bg-surface-container text-on-surface-variant text-[11px] font-semibold">
                          {program.discipline}
                        </span>
                        <span className="px-2 py-0.5 rounded-md bg-secondary-container/30 text-on-secondary-container text-[11px] font-medium">
                          {program.level}
                        </span>
                      </div>
                    </td>
                    <td className="py-3.5 px-4 text-center font-semibold text-on-surface">
                      {program.totalTasks} tasks
                    </td>
                    <td className="py-3.5 px-4 text-center font-medium text-primary">
                      {program.enrollmentsCount} students
                    </td>
                    <td className="py-3.5 px-4 text-center font-medium text-tertiary">
                      {program.completedCount}
                    </td>
                    <td className="py-3.5 px-4 text-right">
                      <div className="inline-flex items-center gap-1.5 justify-end">
                        <Link
                          href={`/admin/programs/${program.id}/versions`}
                          className="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg bg-surface-container-high hover:bg-secondary-container hover:text-on-secondary-container text-on-surface-variant font-label-sm text-label-sm font-semibold transition-colors shrink-0"
                          title="Manage Curriculum Versions & Batches"
                        >
                          <GitBranch className="w-3.5 h-3.5 text-primary shrink-0" />
                          <span>Versions</span>
                        </Link>
                        <Link
                          href={`/admin/programs/${program.id}`}
                          className="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-surface-container hover:bg-primary hover:text-on-primary text-on-surface font-label-sm text-label-sm font-semibold transition-colors shrink-0"
                        >
                          <BookOpen className="w-3.5 h-3.5 shrink-0" />
                          <span>Manage</span>
                        </Link>
                      </div>
                    </td>
                  </tr>
                ))
              )}
            </tbody>
          </table>
        </div>
      </div>

      {/* Create Program Modal */}
      {showCreateModal && (
        <div className="fixed inset-0 z-50 bg-black/50 backdrop-blur-xs flex items-center justify-center p-4">
          <div
            role="dialog"
            aria-modal="true"
            aria-label="Create New Program"
            className="bg-surface-container-lowest rounded-2xl border border-outline-variant/30 shadow-xl max-w-xl w-full p-6 flex flex-col gap-4 modal-responsive-card max-h-[90vh] overflow-y-auto"
          >
            <div className="flex items-center justify-between pb-2 border-b border-outline-variant/20">
              <h2 className="font-headline-sm text-headline-sm font-bold text-on-surface">
                Create New Program
              </h2>
              <button
                type="button"
                onClick={() => setShowCreateModal(false)}
                className="text-on-surface-variant hover:text-on-surface p-1 cursor-pointer"
              >
                <X className="w-5 h-5" />
              </button>
            </div>

            <form onSubmit={handleCreateProgram} className="flex flex-col gap-4">
              <div>
                <label className="block text-label-md font-semibold text-on-surface mb-1">
                  Program Title *
                </label>
                <input
                  type="text"
                  required
                  placeholder="e.g. AI-Powered Quantitative Finance"
                  value={data.title}
                  onChange={(e) => setData('title', e.target.value)}
                  className="w-full px-3 py-2 rounded-lg bg-surface-container-low border border-outline-variant/40 text-on-surface focus:border-primary focus:outline-none"
                />
                {errors.title && <span className="text-error text-xs">{errors.title}</span>}
              </div>

              <div className="grid grid-cols-2 gap-3">
                <div>
                  <label className="block text-label-md font-semibold text-on-surface mb-1">
                    Discipline *
                  </label>
                  <select
                    value={data.discipline}
                    onChange={(e) => setData('discipline', e.target.value)}
                    className="w-full px-3 py-2 rounded-lg bg-surface-container-low border border-outline-variant/40 text-on-surface focus:border-primary focus:outline-none"
                  >
                    {disciplines.map((d) => (
                      <option key={d} value={d}>
                        {d}
                      </option>
                    ))}
                  </select>
                </div>
                <div>
                  <label className="block text-label-md font-semibold text-on-surface mb-1">
                    Level *
                  </label>
                  <select
                    value={data.level}
                    onChange={(e) => setData('level', e.target.value)}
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
                  Program Description *
                </label>
                <textarea
                  required
                  rows={3}
                  placeholder="Overview of the program, industry context, and objectives..."
                  value={data.description}
                  onChange={(e) => setData('description', e.target.value)}
                  className="w-full px-3 py-2 rounded-lg bg-surface-container-low border border-outline-variant/40 text-on-surface focus:border-primary focus:outline-none"
                />
              </div>

              <div>
                <div className="flex items-center justify-between mb-1">
                  <label className="block text-label-md font-semibold text-on-surface">
                    Short Description (max 120 chars, shown on homepage cards)
                  </label>
                  <span className="text-[11px] text-on-surface-variant">
                    {data.short_description.length}/120
                  </span>
                </div>
                <input
                  type="text"
                  maxLength={120}
                  placeholder="e.g., Build responsive frontends and APIs with modern web standards."
                  value={data.short_description}
                  onChange={(e) => setData('short_description', e.target.value)}
                  className="w-full px-3 py-2 rounded-lg bg-surface-container-low border border-outline-variant/40 text-on-surface focus:border-primary focus:outline-none text-sm"
                />
              </div>

              <div className="p-3 rounded-xl bg-surface-container-low/60 border border-outline-variant/30 flex items-start gap-3">
                <input
                  type="checkbox"
                  id="create_is_featured_checkbox"
                  checked={data.is_featured}
                  onChange={(e) => setData('is_featured', e.target.checked)}
                  className="mt-1 h-4 w-4 rounded text-primary focus:ring-primary border-outline-variant cursor-pointer"
                />
                <label htmlFor="create_is_featured_checkbox" className="text-body-sm text-on-surface cursor-pointer select-none">
                  <span className="font-semibold block text-on-surface">Feature this internship on the homepage</span>
                  <span className="text-[12px] text-on-surface-variant">
                    Display in the top curated showcase on the public homepage.
                  </span>
                </label>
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
                    value={data.enrollment_fee}
                    onChange={(e) => setData('enrollment_fee', parseFloat(e.target.value) || 0)}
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
                    value={data.currency}
                    disabled
                    className="w-full px-3 py-2 rounded-lg bg-surface-container-low border border-outline-variant/40 text-on-surface-variant font-mono"
                  />
                  <span className="text-[11px] text-on-surface-variant">Fixed to NPR</span>
                </div>
              </div>

              <div className="grid grid-cols-2 gap-3">
                <div>
                  <label className="block text-label-md font-semibold text-on-surface mb-1">
                    Duration
                  </label>
                  <input
                    type="text"
                    value={data.estimated_duration}
                    onChange={(e) => setData('estimated_duration', e.target.value)}
                    className="w-full px-3 py-2 rounded-lg bg-surface-container-low border border-outline-variant/40 text-on-surface focus:border-primary focus:outline-none"
                  />
                </div>
                <div>
                  <label className="block text-label-md font-semibold text-on-surface mb-1">
                    Weekly Effort
                  </label>
                  <input
                    type="text"
                    value={data.weekly_effort}
                    onChange={(e) => setData('weekly_effort', e.target.value)}
                    className="w-full px-3 py-2 rounded-lg bg-surface-container-low border border-outline-variant/40 text-on-surface focus:border-primary focus:outline-none"
                  />
                </div>
              </div>

              <div className="flex items-center justify-end gap-3 pt-3 border-t border-outline-variant/20">
                <button
                  type="button"
                  onClick={() => setShowCreateModal(false)}
                  className="px-4 py-2 rounded-xl text-on-surface-variant hover:text-on-surface font-label-md text-label-md font-medium"
                >
                  Cancel
                </button>
                <button
                  type="submit"
                  disabled={processing}
                  className="px-5 py-2 rounded-xl bg-primary text-on-primary font-label-md text-label-md font-semibold hover:bg-primary/90 transition-all shadow-sm disabled:opacity-50"
                >
                  {processing ? 'Creating...' : 'Save Program'}
                </button>
              </div>
            </form>
          </div>
        </div>
      )}
    </div>
  );
};

(ProgramsListPage as any).layout = (page: React.ReactNode) => (
  <AdminLayout currentPath="programs">{page}</AdminLayout>
);

export default ProgramsListPage;
